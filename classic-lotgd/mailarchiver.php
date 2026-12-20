<?php

// this is a module that presents a user's mail archive in mboxrd format

// credit goes to jt traub for significant help with the code

// note:  this module requires the "mailfunctions" hook,
//        which is first included in version 1.0.3 of the core code

function mailarchiver_getmoduleinfo()
{
	$info = array(
		"name"=>"Mail Archiver",
		"category"=>"Mail",
		"author"=>"dying",
		"version"=>"0.1",
		"download"=>"http://www.dragonprime.net/users/dying",
		"settings"=>array(
			"Mail Archiver Settings, title",
			"header"=>"Use text/plain or application/mbox header, enum, 0, text/plain, 1, application/mbox | 0",
		),
		"override_forced_nav"=>true
	);
   return $info;
}

function mailarchiver_install()
{
   module_addhook("mailfunctions");

   return true;
}

function mailarchiver_uninstall()
{
   return true;
}

function mailarchiver_dohook($hookname, $args)
{
	switch ($hookname) {
	case "mailfunctions":
		array_push($args, array("runmodule.php?module=mailarchiver",
					translate_inline("Archive")));
		break;
	}
	return $args;
}

function mailarchiver_run()
{
	global $session;

	$op = httpget("op");

	popup_header("Ye Olde Poste Office");

	// rebuild mail navs

	tlschema("mail");
	$inbox = translate_inline("Inbox");
	$write = translate_inline("Write");

	$args = array();
	array_push($args, array("mail.php", $inbox));
	array_push($args, array("mail.php?op=address", $write));
	$mailfunctions = modulehook("mailfunctions", $args);

	rawoutput("<table width='50%' border='0' cellpadding='0' cellspacing='2'>");
	rawoutput("<tr>");
	for($i=0;$i<count($mailfunctions);$i++) {
		if (is_array($mailfunctions[$i])) {
			if (count($mailfunctions[$i])==2) {
				$page = $mailfunctions[$i][0];
				$name = $mailfunctions[$i][1];   // already translated
				rawoutput("<td><a href='$page' class='motd'>$name</a></td>");
			}
		}
	}
	rawoutput("</tr></table>");
	output_notl("`n`n");
	tlschema();

	if ($op==""){
		$sql = "SELECT messageid FROM " . db_prefix("mail") . " WHERE msgto=\"" . $session['user']['acctid'] . "\" ORDER BY sent ASC";
		$result = db_query($sql);
		if (db_num_rows($result)>0) {
			output("`^Please save the following link into the directory containing your mail folders.`0");

			$maf = translate_inline("Mail Archive File");
			rawoutput("<blockquote>");
			rawoutput("<a href='runmodule.php?module=mailarchiver&op=archivefile' target='_blank'>");
			output_notl($maf);
			rawoutput("</a>");
			rawoutput("</blockquote>");
			rawoutput("<hr>");

			output("`7`iThe archive of your mail is presented in an mbox format, which is easily readable by many popular mail clients.`i`0");
			rawoutput("<!-- note that, technically, the archive is presented in the mboxrd format, as it has reversible quoting. -->");
			output_notl("`n");
			output("`7`iMore information on the mbox format can be found on the");
			rawoutput("<a href='http://en.wikipedia.org/wiki/Mbox' target='_blank'>");
			output_notl("Wikipedia");
			rawoutput("</a>");
			output("and");
			rawoutput("<a href='http://qmail.org/qmail-manual-html/man5/mbox.html' target='_blank'>");
			output_notl("qmail.org");
			rawoutput("</a>");
			output("sites.`i`0`n");
			output("`&`iNote, however, that since there are no real e-mail addresses in Ye Olde Mail, you won't be able to reply to these messages from your mail client.`i`0");
		} else {
			output("`iAww, you have no mail, how sad.`i");
		}
	} elseif ($op == "archivefile") {
		// the first header allows one to easily view the archive as plain text
		// before saving it, and also allows one to cut and paste the file more
		// easily into another mbox file, if one knows what one is doing.
		// the second header should automagically make some browser prompt pop up,
		// asking one what one wants to do with the file.

		if (get_module_setting("header")==0) {
			header("Content-Type: text/plain");
		} else {
				// this content-type header was chosen in accordance with 
				// http://www.iana.org/assignments/media-types/application/
			header("Content-Type: application/mbox");
		}

		$idlist = array();

		$sql = "SELECT messageid FROM " . db_prefix("mail") . " WHERE msgto=\"" . $session['user']['acctid'] . "\" ORDER BY sent ASC";
		$result = db_query($sql);
		if (db_num_rows($result)>0) {
			for ($i=0;$i<db_num_rows($result);$i++) {
				$row = db_fetch_assoc($result);
				array_push($idlist, $row['messageid']);
			}

			foreach ($idlist as $iditer){
				$sql = "SELECT " . db_prefix("mail") . ".*," . db_prefix("accounts") . ".name FROM " . db_prefix("mail") . " LEFT JOIN " . db_prefix("accounts") . " ON " . db_prefix("accounts") . ".acctid=" . db_prefix("mail") . ".msgfrom WHERE msgto=\"" . $session['user']['acctid'] . "\" AND messageid=\"" . $iditer . "\"";
				$result = db_query($sql);
				if (db_num_rows($result)>0) {
					$row = db_fetch_assoc($result);
					if ((int)$row['msgfrom']==0) {
						$row['name']=translate_inline("System");

							// force translation_namespace to be "mail" when
							// translating system mail subjects and bodies
						tlschema("mail");

							// no translation for subject if it's not an array
						if (is_array(@unserialize($row['subject']))) {
							$row['subject'] = unserialize($row['subject']);
							$row['subject'] =
								call_user_func_array("sprintf_translate", $row['subject']);
						}
							// no translation for body if it's not an array
						if (is_array(@unserialize($row['body']))) {
							$row['body'] = unserialize($row['body']);
							$row['body'] =
								call_user_func_array("sprintf_translate", $row['body']);
						}

							// restore former translation_namespace
						tlschema();
					}

					// mail is put into mbox format, specifically, that of mboxrd
					// reference:	http://qmail.org/qmail-manual-html/man5/mbox.html

					// messages are formatted to roughly conform to rfc 2822
					// reference:	http://www.ietf.org/rfc/rfc2822.txt

					// note that rfc 2822 places a limit of 998 characters per line,
					// and recommends a limit of 78 characters per line, neither
					// of which is enforced here currently

						// "r" gives the date in the format specified in rfc 2822
					$daterfc2822 = date("r", strtotime($row['sent']));

						// the asctime format is required by the mbox format for the 
						// From_ line, but unfortunately, since asctime does not use a
						// leading zero in its format of the day of the month, but a 
						// leading space instead, php's date function cannot directly
						// convert $row['sent'] to asctime format, hence the mess here
					$datestring = strtotime($row['sent']);
					$dateasctime = date("D M ", $datestring)
								. ( ( date("j", $datestring) < 10 ) ? " " : "" )
								. date("j H:i:s Y", $datestring);

					$from_line = "From " . $_SERVER['SERVER_NAME'] . " " . $dateasctime . "\n";
					$dateline = "Date: " . $daterfc2822 . "\n";
					$fromline = "From: " . mailarchiver_sanitize($row['name']) . "\n";
					$toline = "To: " . mailarchiver_sanitize($session['user']['name']) . "\n";
					$subjectline = "Subject: " . mailarchiver_sanitize($row['subject']) . "\n";

					echo $from_line;
					echo $dateline;
					echo $fromline;
					echo $toline;
					echo $subjectline;
					echo "\n";

						// this line replaces all occurrences of "`n" before calling
						// mailarchiver_sanitize, which, due to the new lines being
						// stored as "`n" in the database, probably gives an output more
						// accurate to the writer's intention than the method used when
						// the mail is being read.  this line should be changed
						// appropriately should the method of mail storage change.
					echo mailarchiver_sanitize(str_replace("`n","\n",preg_replace("/^(>*)From /m", ">$1From ", $row['body'])));
					echo "\n\n";
				} else {
					// suppress errors, so they don't accidentally end up in someone's archive
				}
			}
		}

		die();
	}

	popup_footer();
}

	// it is assumed that "`n"'s will be dealt with before calling this function
function mailarchiver_sanitize($in){
	global $session;

	$out = preg_replace("/[`][1234567890!@#\$%^&)Qqbict<>H`]/", "", $in);
	if (!isset($session['user']['weapon'])) $session['user']['weapon']="";
	$out = preg_replace("/`w/", $session['user']['weapon'], $out);
	return $out;
}

?>