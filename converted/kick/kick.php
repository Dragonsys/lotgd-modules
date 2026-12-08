<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function kick_getmoduleinfo(){
	$info = array(
		"name"=>"Kick Player",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/kick/kick.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Adds a nav to a player's bio, so that they may be logged off from the game, and optionally have their account locked.",
		"settings"=>array(
			"lock"=>"Does kicking a player lock their account?,bool|0",
			"This should only be used in `bextreme`b cases.,note",
		),
	);
	return $info;
}
function kick_install(){
	global $session;
	if (((int)($session['user']['superuser'] ?? 0)) & SU_MANAGE_MODULES)
		output("`c`b`^This Module should only be used in EXTREME cases of disobedience.`b`c`0");
	module_addhook("biostat");
	return true;
}
function kick_uninstall(){
	return true;
}
function kick_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "biostat":
			if (((int)($session['user']['superuser'] ?? 0)) & SU_EDIT_USERS){
				addnav("Superuser");
				addnav("Kick Player","runmodule.php?module=kick&op=su&id=".(int)($args['acctid'] ?? 0));
			}
			break;
		}
	return $args;
}
function kick_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/villagenav.php");
	check_su_access(SU_EDIT_USERS);
	$op = httpget('op');
	$id = (int)httpget('id');
	$context = (string)$session['user']['acctid'].":".$id;
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if ($op == "su" && $posted) resurrection_consume_action("kick", $context);
	page_header("Kicking Player");
	switch ($op){
		case "su":
			if (!$posted){
				output("`^Kicking a player is a simple way of automatically logging a player off that is being disruptive.");
				if (get_module_setting("lock")) output("This will also lock the players account, and should only be used in `bEXTREME`b cases.");
				output("`n`nDoes this player need this punishment?");
				$url = "runmodule.php?module=kick&op=su&i=1&id=".$id;
				rawoutput(resurrection_content_form($url, "kick", $context)
					."<button class='button'>".htmlspecialchars(translate_inline("Kick"), ENT_QUOTES, 'UTF-8')."</button></form>");
			}else{
				$lock = (int)get_module_setting("lock") == 1;
				output("Player has been logged off%s",translate_inline($lock?" and locked.":"."));
				if ($lock) {
					$sql = "UPDATE ".db_prefix("accounts")." SET loggedin=0, locked=1 WHERE acctid=?";
				} else {
					$sql = "UPDATE ".db_prefix("accounts")." SET loggedin=0 WHERE acctid=?";
				}
				db_query($sql, true, [$id]);
			}
			break;
		}
	villagenav();
page_footer();
}
