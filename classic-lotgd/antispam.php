<?php


function antispam_getmoduleinfo(){
    $info = array(
        "name"=>"Antispam",
        "version"=>"1.2",
        "author"=>"Qwyxzl",
        "category"=>"Administrative",
        "download"=>"http://www.geocities.com/qwyxzl/antispam.zip",
        "settings"=>array(
        	"allowmod"=>"Allow moderators to mail mute a player from bio?,bool|1",
        	"modlength"=>"How long do moerators mut for? 0 or less for infinite.,int|3",
        	"title"=>"What is in the subject line of the mute notification?,text|Your Mail Privileges",
        	"message"=>"What message to send when notifying a player of their mute?,text|Your mail sending privileges have been suspended. If you have any questions please petition.",
        	"note1"=>"Please note that setting this to No will NOT unmute those that were already muted!,note",
        	"newbiemute"=>"Automatically flag new characters for mail mute?,bool|0",
        	"note2"=>"Please note that players will only be notified for the new character mute.,note",
        	"newbienotify"=>"Automatically notify new players that they have been muted?,bool|0",
        	"newbie length"=>"How many days to keep new players muted? 0 or less for infinite.,int|3",
        	"login"=>"What is the actual login of the devnull character?,viewonly|devnull",
        	"id"=>"What is the account id of the devnull character?,viewonly|0"
        ),
        "prefs"=>array(
        	"Antispam - Settings,title",
        	"muted"=>"Is the player mail muted?,bool|0",
        	"notified"=>"Has the player been notified of their mute?.bool|1",
        	"numdays"=>"How many days has the player been muted?,int|-1",
        	"length"=>"How long will the mute last?,int|0"
        )
    );
    return $info;
}


function antispam_install(){
	module_addhook("bioinfo");
	module_addhook("footer-popup");	
	module_addhook("mailfunctions");
	module_addhook("newday");
	module_addhook("process-create");
	module_addhook("superuser");

	if(get_module_setting("id") == "0"){
		$sql = "SELECT acctid FROM " . db_prefix("accounts") . " WHERE title='Farmboy' AND specialty='' AND password='nomailforyou!' AND superuser=2097152";
		$result = db_query($sql);

		if(db_num_rows($result) > 0){
			$sql = "DELETE FROM " . db_prefix("accounts") . " WHERE title='Farmboy' AND specialty='' AND password='nomailforyou!' AND superuser=2097152";
			db_query($sql);
		}
		$base = get_module_setting("login");
		$login = $base;
		$i = 0;
		$howmany = how_many_names($login);
		while($howmany != 0){
			$login = $base . $i++;
			$howmany = how_many_names($login);
		}
		$name = "Farmboy " . $login . "`0";
		$sql = "INSERT INTO " . db_prefix("accounts") . " (title, name, login, password, superuser) VALUES ('Farmboy', '$name', '$login', 'nomailforyou!', 2097152)";
		db_query($sql);
		$id = db_insert_id();
		set_module_setting("id", $id);
		set_module_setting("login", $login);
	}
    return true;
}


function antispam_uninstall(){
	$id = get_module_setting("id");
	$sql = "DELETE FROM " . db_prefix("accounts") . " WHERE acctid='$id'";
	db_query($sql);
    return true;
}


function antispam_dohook($hookname,$args){
	global $session;
	$op = httpget('op');

    switch($hookname){
	    case "bioinfo":
			if($session['user']['superuser'] & SU_EDIT_COMMENTS && get_module_setting("allowmod")){
				$id = $args['acctid'];
				$char = httpget('char');
				$ret = httpget('ret');
				switch($op){
					case "mute":
						$length = get_module_setting("modlength");
						set_module_pref("muted", 1, false, $id);
						set_module_pref("notified", 0, false, $id);
						set_module_pref("length", $length, false, $id);
						if($length > 0){
							set_module_pref("numdays", 0, false, $id);
							if($length == 1){
								$s = "";
							}else{
								$s = "s";
							}
							$s = translate_inline($s);
							output("`n`!The player has been muted for `&%s`! day%s.`n`0", $length, $s);
						}else{
							set_module_pref("numdays", -1, false, $id);
							output("`n`!The player has been muted permanently!.`n`0");
						}
					break;
					case "unmute":
						set_module_pref("muted", 0, false, $id);
						set_module_pref("numdays", -1, false, $id);
						output("`n`!The player has been unmuted.`n`0");
					break;
					case "notify":
						set_module_pref("notified", 1, false, $id);
						require_once("lib/systemmail.php");
						systemmail($id, get_module_setting("title"), get_module_pref("numdays", false, $id));
						output("`n`!The player has been notified of their mute.`n`0");
					break;
				}
				addnav("Antispam");
				if(get_module_pref("muted", false, $id)){
					addnav("Unmute player", "bio.php?char=$char&ret=".rawurlencode($ret)."&op=unmute");
				}else{
					addnav("Mute player", "bio.php?char=$char&ret=".rawurlencode($ret)."&op=mute");
				}
				if(!get_module_pref("notified", false, $id) && get_module_pref("muted", false, $id)){
					addnav("Notify player", "bio.php?char=$char&ret=".rawurlencode($ret)."&op=notify");
				}
			}
		break;
		case "footer-popup":
			if(get_module_pref("muted") && $op == "send"){
				$to = get_module_setting("id");
				$sql = "DELETE FROM " . db_prefix("mail") . " WHERE msgto='$to'";                                                             
				db_query($sql);
			}
		break;
	    case "mailfunctions":
			if(get_module_pref("muted") && $op == "send"){				
				httppostset('to', get_module_setting("login"));				
			}
		break;
		case "newday":
			$numdays = get_module_pref("numdays");
			if($numdays >= 0){
				$length = get_module_pref("length");
				if($length > 0){
					if($numdays < $length){
						increment_module_pref("numdays", 1);
					}else{
						set_module_pref("muted", 0);
						set_module_pref("numdays", -1);
					}
				}
			}
		break;
		case "process-create":
			if(get_module_setting("newbiemute")){
				$id = $args['acctid'];
				set_module_pref("muted", 1, false, $id);
				set_module_pref("numdays", 0, false, $id);
				set_module_pref("length", get_module_setting("newbielength"), false, $id);
				if(get_module_setting("newbienotify")){
					set_module_pref("notified", 1, false, $id);
					require_once("lib/systemmail.php");
					systemmail($id, get_module_setting("title"), get_module_pref("numdays", false, $id));
				}else{
					set_module_pref("notified", 0, false, $id);
				}
			}
		break;
    	case "superuser":
			if($session['user']['superuser'] & SU_EDIT_USERS){
				addnav("Antispam");
				addnav("Mail Mute someone","runmodule.php?module=antispam&op=mute");
				addnav("UnMail Mute someone","runmodule.php?module=antispam&op=unmute");
				addnav("Delete Spam","runmodule.php?module=antispam&op=spam");
				addnav("Notify a muted player","runmodule.php?module=antispam&op=notify");
			}
		break;
	}
	return $args;
}


function antispam_run(){
	$op = httpget('op');

	switch($op){
		case "mute":
			page_header("Mail Mute");
			addnav("Antispam");
			addnav("Mail Unmute someone","runmodule.php?module=antispam&op=unmute");
			addnav("Delete Spam","runmodule.php?module=antispam&op=spam");
			addnav("Notify a muted player","runmodule.php?module=antispam&op=notify");
			rawoutput("<form action='runmodule.php?module=antispam&op=mute&subop=length' method='POST'>");
			addnav("","runmodule.php?module=antispam&op=mute&subop=length");
		break;
		case "unmute":
			page_header("Mail Unmute");
			addnav("Antispam");
			addnav("Mail Mute someone","runmodule.php?module=antispam&op=mute");
			addnav("Delete Spam","runmodule.php?module=antispam&op=spam");
			addnav("Notify a muted player","runmodule.php?module=antispam&op=notify");
			rawoutput("<form action='runmodule.php?module=antispam&op=unmute' method='POST'>");
			addnav("","runmodule.php?module=antispam&op=unmute");
		break;
		case "spam":
			page_header("Remove Spam");
			addnav("Antispam");
			addnav("Mail Mute someone","runmodule.php?module=antispam&op=mute");
			addnav("UnMail Mute someone","runmodule.php?module=antispam&op=unmute");
			addnav("Notify a muted player","runmodule.php?module=antispam&op=notify");
			rawoutput("<form action='runmodule.php?module=antispam&op=spam' method='POST'>");
			addnav("","runmodule.php?module=antispam&op=spam");
		break;
		case "notify":
			page_header("Remove Spam");
			addnav("Antispam");
			addnav("Mail Mute someone","runmodule.php?module=antispam&op=mute");
			addnav("UnMail Mute someone","runmodule.php?module=antispam&op=unmute");
			addnav("Delete Spam","runmodule.php?module=antispam&op=spam");
			rawoutput("<form action='runmodule.php?module=antispam&op=notify' method='POST'>");
			addnav("","runmodule.php?module=antispam&op=notify");
		break;
		default :
			page_header("OOOOOOOOOOOPS!");
		break;
	}
	output("`!Character Login: ");
	rawoutput("<input name='login' value=\"".htmlentities(stripslashes(httppost("login")), ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"><br>");	
	$submit = translate_inline("submit");
	rawoutput("<input type='submit' value='$submit' class='button'>");
	rawoutput("</form>");
	$login = httppost("login");	
	$who = stripslashes(rawurldecode(httpget('who')));
	if($who != ""){
		$login = $who;
	}
	if($login != ""){
		$sql = "SELECT acctid FROM " . db_prefix("accounts") . " WHERE login='$login'";
		$result = db_query($sql);
		$result = db_fetch_assoc($result);
		$id = $result['acctid'];
		if($id == ""){
			output("`!There is no player with that login! Please try again.`0");
		}else{
			switch($op){
				case "mute":
					if(get_module_pref("muted", false, $id)){
						output("`n`!This player is already muted!`n`0");
					}else{
						if(httpget('subop') == "length"){
							output_notl("`n`n`n");
							rawoutput("<form action='runmodule.php?module=antispam&op=mute&subop=length&who=$login' method='POST'>");
							addnav("","runmodule.php?module=antispam&op=mute&subop=length&who=$login");
							output("`!Length of Mail mute (`&0`! or less for permanent): ");
							rawoutput("<input name='length' value=\"".htmlentities(stripslashes(httppost("length")), ENT_COMPAT, getsetting("charset", "ISO-8859-1"))."\"><br>");
							$submit = translate_inline("submit");
							rawoutput("<input type='submit' value='$submit' class='button'>");
							rawoutput("</form>");
							$lengthstr = httppost('length');
							$length = intval($lengthstr);
							$goodinput = false;
							if($length != 0){
								$goodinput = true;
							}else{
								if($lengthstr[0] == "0"){
									$goodinput = true;	
								}
							}
							if($goodinput){
								set_module_pref("muted", 1, false, $id);
								set_module_pref("notified", 0, false, $id);
								set_module_pref("length", $length, false, $id);
								if($length > 0){
									set_module_pref("numdays", 0, false, $id);
									if($length == 1){
										$s = "";
									}else{
										$s = "s";
									}
									$s = translate_inline($s);
									output("`n`&%s`! has been muted for `&%s`! day%s.`n`0", $login, $length, $s);
								}else{
									set_module_pref("numdays", -1, false, $id);
									output("`n`&%s`! has been muted permanently!.`n`0", $login);
								}
								addnav(array("Delete %s`0's spam", $login) ,"runmodule.php?module=antispam&op=spam&who=".rawurlencode($login));
								addnav(array("Notify %s`0", $login) ,"runmodule.php?module=antispam&op=notify&who=".rawurlencode($login));
							}else{
								output("`n`!Please enter an integer value.`0");
							}
						}
						
					}
					
				break;
				case "unmute":
					if(get_module_pref("muted", false, $id)){
						set_module_pref("muted", 0, false, $id);
						set_module_pref("numdays" -1, false, $id);
						output("`n`&%s`! has been unmuted.`n`0", $login);
					}else{
						output("`n`!This player was not muted!`n`0");
					}
				break;
				case "spam":
					$unread = how_many_mails($id, 0);
					$read = how_many_mails($id, 1);	
					if(!get_module_pref("muted", false, $id)){
						addnav(array("Mute %s`0", $login) ,"runmodule.php?module=antispam&op=mute&who=".rawurlencode($login));
					}
					if($unread == 1){
						$unreadtext = "`n`!There was `&1`! unread mail sent by `&" . $login . "`! to delete.`n";
					}else{
						$unreadtext = "`n`!There were `&" . $unread . "`! unread mails sent by `&" . $login . "`! to delete.`n";
					}
					if($unread != 0){
						$sql = "DELETE FROM " . db_prefix("mail") . " WHERE msgfrom='$id' AND seen=0";                                                                   
						db_query($sql);
					}
					output(translate_inline($unreadtext));
					if($read == 1){
						$readtext = "`&" . $login . "`! has sent `&1`! mail that has been read.`n";
					}else{
						$readtext = "`&" . $login . "`! has sent `&" . $read . "`! mails that have been read.`n";
					}
					output(translate_inline($readtext));
					if(get_module_pref("muted", false, $id)&& !get_module_pref("notified", false, $id)){
						addnav(array("Notify %s`0", $login) ,"runmodule.php?module=antispam&op=notify&who=".rawurlencode($login));
					}
				break;
				case "notify":
					if(!get_module_pref("muted", false, $id)){
						output("`n`&%s`! is not muted!`n`0", $login);
					}else if(get_module_pref("notified", false, $id)){
						output("`n`&%s`! has already been notified!`n`0", $login);
					}else{
						set_module_pref("notified", 1, false, $id);
						require_once("lib/systemmail.php");
						systemmail($id, get_module_setting("title"), get_module_setting("message"));
						output("`n`&%s`! has been notified of their mute.`n`0", $login);
						addnav(array("Delete %s`0's spam", $login) ,"runmodule.php?module=antispam&op=spam&who=".rawurlencode($login));
					}
					
				break;
			}
		}
	}
	require_once 'lib/superusernav.php';
	superusernav();
	page_footer();
}


function how_many_names($login){
	$sql = "SELECT COUNT(acctid) AS num FROM " . db_prefix("accounts") . " WHERE login='$login'";
	$result = db_query($sql);
	$result = db_fetch_assoc($result);
	return $result['num'];	
}


function how_many_mails($id, $which){
	$sql = "SELECT COUNT(messageid) AS num FROM " . db_prefix("mail") . " WHERE msgfrom='$id' AND seen='$which'";
	$result = db_query($sql);
	$result = db_fetch_assoc($result);
	return $result['num'];
}



?>