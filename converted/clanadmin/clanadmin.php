<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function clanadmin_getmoduleinfo(){
	$info = array(
		"name"=>"Clan Admin Functions",
		"version"=>"2.1.0",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Clan",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanadmin/clanadmin.zip",
	);
	return $info;
}

function clanadmin_install(){
	module_addhook("header-clan");
	module_addhook("clanhall");	
	module_addhook("scene");
	return true;
}

function clanadmin_uninstall(){
	return true;
}

function clanadmin_dohook($hookname,$args){
	global $session;
	$op=httpget('op');
	switch ($hookname) {
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'clanadmin') {
				$args['file'] = 'assets/clanadmin/scene.webp';
				$args['alt'] = translate_inline("Clan: Clan Admin Functions");
			}
			break;
		case "header-clan":
			if ($op!='apply') break;
			$closed=(int)get_module_objpref('clanadmin',(int)httpget('to'),'clanclosed');
			if ($closed) {
				// The game's framed refusal: the apply page (its GET and its POST) stops here and nothing is changed.
				resurrection_refuse_page(409, "Sorry, this clan does not accept applications.", "Clans",
					"Sorry, this clan does not accept applications.", array("Back to the clan pages","clan.php"));
			}
			break;		
		case "clanhall":
			if ($session['user']['clanrank']>=CLAN_LEADER && $session['user']['clanid']!=0) {
				addnav("Clan Administrative");
				if (get_module_objpref('clanadmin',$session['user']['clanid'],'clanclosed')==1)
					addnav("Open Clan for Applications","runmodule.php?module=clanadmin&op=openapps");
					else
					addnav("Close Clan for Applications","runmodule.php?module=clanadmin&op=closeapps");
			}
			break;
	}
	return $args;
}

function clanadmin_run(){
	global $session;
	require_once("lib/player_mutation.php");
	require_once("lib/content_editor.php");
	$op=(string)httpget('op');
	$clanid=(int)$session['user']['clanid'];
	$url="runmodule.php?module=clanadmin&op=".rawurlencode($op);
	$context=(string)$session['user']['acctid'].":".$clanid.":".$op;
	$posted=(($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if (($op == "closeapps" || $op == "openapps") && $posted) resurrection_consume_action("clanadmin", $context);
	page_header("Clan Administratives");
	addnav("Navigation");
	addnav("Back to the Clanhall","clan.php");
	if ($op == "closeapps" || $op == "openapps") {
		// Only the clan's leader (or founder) changes the setting; checked again on the POST.
		if ($clanid == 0 || $session['user']['clanrank'] < CLAN_LEADER) {
			resurrection_refuse_page(403, "Only a clan leader can change this.", "Clan Administratives",
				"Only a clan leader can open or close the clan for applications. Nothing was changed.", array("Back to the Clanhall","clan.php"));
		}
		if (!$posted) {
			if ($op == "closeapps") {
				output("`\$Close the Clan for applications? Applicants will not be allowed.`n`n");
				$button = translate_inline("Close Clan for Applications");
			} else {
				output("`\$Open the Clan for applications?`n`n");
				$button = translate_inline("Open Clan for Applications");
			}
			rawoutput(resurrection_content_form($url, "clanadmin", $context)
				."<button class='".resurrection_button_class(true)."'>".htmlspecialchars($button, ENT_QUOTES, 'UTF-8')."</button></form>");
			page_footer();
		}
	}
	switch ($op) {
		case "closeapps":
			output("`\$The Clan is now closed for applications. Applicants will not be allowed.");
			set_module_objpref('clanadmin',$clanid,'clanclosed',1,'clanadmin');
			break;

		case "openapps":
			output("`\$The Clan is now open for applications.");
			set_module_objpref('clanadmin',$clanid,'clanclosed',0,'clanadmin');
			break;

	}
	page_footer();
}
