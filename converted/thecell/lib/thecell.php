<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
	global $session;
	require_once("lib/content_editor.php");
	$op = (string)httpget('op');
	$cellurl = "runmodule.php?module=thecell";
	if ($op == "nonono"){
		popup_header("Restricted!");
		output("Access Restriced from the Cell!");
		popup_footer();
	}else{
	$ops = array("", "enter", "send2", "send3", "village", "grotto", "letout", "restrict");
	if (!in_array($op, $ops, true)) {
		resurrection_refuse_page(400, 'Nothing was changed.', 'The Cell', 'Nothing was changed.', array('Return to the Cell', $cellurl));
	}
	$ispost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
	// 1.1.2 changed the cell on GET links (entering, sending, letting out, leaving). Each is now a POST form with the
	// game's one-use action token; the cell's own page only shows it. Sending, letting out and the search are for
	// staff with the cell's access preference only (1.1.2 relied on forced navigation for that).
	if (in_array($op, array("enter", "send2", "send3", "village", "grotto", "letout"), true)) {
		if (!$ispost) {
			resurrection_refuse_page(405, 'Nothing was changed.', 'The Cell', 'Nothing was changed.', array('Return to the Cell', $cellurl));
		}
		if (in_array($op, array("send2", "send3", "letout", "grotto"), true) && !get_module_pref('thecell')) {
			resurrection_refuse_page(403, 'Only staff with access to the Cell can do that. Nothing was changed.', 'The Cell',
				'Only staff with access to the Cell can do that. Nothing was changed.', array('Return to the Cell', $cellurl));
		}
		if ($op == "village" && get_module_pref('incell')) {
			// A jailed player was never offered this way out.
			resurrection_refuse_page(403, 'You cannot leave the Cell. Nothing was changed.', 'The Cell',
				'You cannot leave the Cell. Nothing was changed.', array('Return to the Cell', $cellurl));
		}
		if ($op == "send2") {
			resurrection_require_post();
		} elseif ($op == "send3" || $op == "letout") {
			resurrection_consume_action('thecell-user', (string)$session['user']['acctid'].":user");
		} else {
			resurrection_consume_action('thecell-'.$op, (string)$session['user']['acctid'].":".$op);
		}
	}
	$user = (int)httpget('user');
	$whom = (string)($_POST['whom'] ?? '');
	require_once("lib/commentary.php");
	if ($op == "enter"){
		thecell_enter();
		redirect($cellurl);
	}
	if ($op == "send3" || $op == "letout"){
		$exists = db_query("SELECT acctid FROM ".db_prefix("accounts")." WHERE acctid=?", true, array($user));
		if ($user < 1 || count($exists) !== 1) {
			resurrection_refuse_page(404, 'That player no longer exists. Nothing was changed.', 'The Cell',
				'That player no longer exists. Nothing was changed.', array('Return to the Cell', $cellurl));
		}
		set_module_pref('incell',($op == "send3" ? 1 : 0),'thecell',$user);
		redirect($cellurl);
	}
	if ($op == "village" || $op == "grotto"){
		set_module_pref('commons',0);
		$session['user']['location'] = (string)get_module_pref('location');
		set_module_pref('location',"");
		redirect($op == "village" ? "village.php" : "superuser.php");
	}
	if ($op == "restrict" ){
		redirect($cellurl);
	}
	page_header("The Cell");
	output("`c`b`&Interogation Room`0`b`c`n`n");
	if ($op == ""){
	$inroom = (int)get_module_pref('commons') == 1 && (string)$session['user']['location'] === "";
	if (!$inroom && !get_module_pref('incell')){
		// 1.1.2 entered the room (saved and blanked the location) when this page loaded.
		rawoutput(resurrection_content_form("runmodule.php?module=thecell&op=enter", 'thecell-enter', (string)$session['user']['acctid'].":enter")
			."<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Enter the Interrogation Room"), ENT_QUOTES, 'UTF-8')."</button></form>");
		if (get_module_pref('thecell')){
			addnav("Return to the Grotto","superuser.php");
		}
		require_once("lib/villagenav.php");
		villagenav();
		page_footer();
	}
	if (get_module_pref('incell')) output("`4You have done something wrong or you wouldn't be here!`n`#");
	if (get_module_pref('thecell')){
		output("`3Who have we here.`n`#");
		$j = 0;
		$since = date("Y-m-d H:i:s",strtotime("-".(int)getsetting("LOGINTIMEOUT",300)." seconds"));
		$result1 = db_query("SELECT userid FROM ".db_prefix("module_userprefs")." WHERE value=? AND modulename=? AND setting=? AND userid<>?",
			true, array((string)get_module_pref('commons'), 'thecell', 'commons', (int)$session['user']['acctid']));
		$userform = (string)$session['user']['acctid'].":user";
		foreach ($result1 as $row1){
			$result = db_query("SELECT name,acctid,location FROM ".db_prefix("accounts")." WHERE loggedin=1 AND acctid=? AND name<>? AND laston>? LIMIT 1",
				true, array((int)$row1['userid'], (string)$session['user']['name'], $since));
			$row = db_fetch_assoc($result);
			// 1.1.2 read the name of a row that was not there (a player in the room but no longer online) and listed a blank.
			if (!$row) continue;
			if ($row['name'] <> $session['user']['name']){
				$inchat = $row['name'];
				$j+=1;
				if (get_module_pref('incell','thecell',$row['acctid'])){
					output_notl("`&[");
					rawoutput(resurrection_content_form("runmodule.php?module=thecell&op=letout&user=".(int)$row['acctid'], 'thecell-user', $userform, resurrection_presentation('inline-form'))
						."<button".resurrection_presentation('link-button').">".htmlspecialchars(translate_inline("Let Out"), ENT_QUOTES, 'UTF-8')."</button></form>");
					output_notl("`&]`2-%s`7`n", $inchat);
				}else{
					output_notl("%s`7`n",$inchat);
				}
			}
		}
	if ($j==0) output("`2No one`7..`6");
	output("`n`2-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-`n");
	}
	addcommentary();
	viewcommentary("thecell","Talk",20,"says");
	addnav("Refresh",$cellurl);
	if (get_module_pref('thecell')){
		output("`n`nSearch for Name of user to put in cell`n");
		addnav("","runmodule.php?module=thecell&op=send2");
		rawoutput("<form action='runmodule.php?module=thecell&amp;op=send2' method='POST'>".resurrection_csrf_field()."<p>");
		resurrection_label_open("thecell-whom");
		output("Name");
		resurrection_label_close();
		rawoutput(" <input type=\"text\" name=\"whom\"".resurrection_control_id("thecell-whom")." size=\"37\"></p>");
		rawoutput("<p><input type=\"submit\" class=\"button\" value=\"".htmlspecialchars(translate_inline("Submit"), ENT_QUOTES, 'UTF-8')."\" name=\"B1\"><input type=\"reset\" class=\"button\" value=\"".htmlspecialchars(translate_inline("Reset"), ENT_QUOTES, 'UTF-8')."\" name=\"B2\"></p>");
		rawoutput("</form>");
	}
	if (!get_module_pref('incell')){
		rawoutput(resurrection_content_form("runmodule.php?module=thecell&op=village", 'thecell-village', (string)$session['user']['acctid'].":village")
			."<button class='button'>".htmlspecialchars(translate_inline("Return to the Village"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	if (get_module_pref('thecell')){
		rawoutput(resurrection_content_form("runmodule.php?module=thecell&op=grotto", 'thecell-grotto', (string)$session['user']['acctid'].":grotto")
			."<button class='button'>".htmlspecialchars(translate_inline("Return to the Grotto"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
}
	if ($op == "send2" ){
		$result = db_query("SELECT login,name,level,acctid FROM ".db_prefix("accounts")." WHERE name LIKE ? AND acctid<>? ORDER BY level,login LIMIT 100",
			true, array("%".$whom."%", (int)$session['user']['acctid']));
		    if (db_num_rows($result) < 1) output ("No on matching that name found.");
				output("Choose who to send to the cell:`n");
		        rawoutput("<table>");
		        rawoutput("<tr class='trhead'><td>".htmlspecialchars(translate_inline("Name"), ENT_QUOTES, 'UTF-8')."</td><td>".htmlspecialchars(translate_inline("Level"), ENT_QUOTES, 'UTF-8')."</td></tr>");
		        $userform = (string)$session['user']['acctid'].":user";
		        $i = 0;
		        foreach ($result as $row){
			      rawoutput("<tr class='".($i%2?"trlight":"trdark")."'><td>");
			      rawoutput(resurrection_content_form("runmodule.php?module=thecell&op=send3&user=".(int)$row['acctid'], 'thecell-user', $userform, resurrection_presentation('inline-form'))
			          ."<button".resurrection_presentation('link-button').">");
			      output_notl("%s",$row['name']);
			      rawoutput("</button></form></td><td>");
			      output_notl("%s",$row['level']);
			      rawoutput("</td></tr>");
			      $i++;
		          }
		          rawoutput("</table>");
		          output("`n");
		          addnav("Go Back",$cellurl);
	}
	page_footer();
}
