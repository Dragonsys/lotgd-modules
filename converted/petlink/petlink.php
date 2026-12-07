<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Details:
 * This allows you to show the View Petitions Link on any page
History Log:
 v1.0:
 o Seems to be Stable
 v1.1:
 o Uses the new 'check_' preferences code
*/
require_once("lib/commentary.php");
require_once("lib/sanitize.php");
require_once("lib/http.php");
require_once("lib/villagenav.php");

function petlink_getmoduleinfo(){
	$info = array(
		"name"=>"Petition Link",
		"version"=>"1.1",
		"author"=>"CortalUX",
		"override_forced_nav"=>true,
		"category"=>"Administrative",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"http://dragonprime.net/users/CortalUX/petlink.zip",
		"prefs"=>array(
			"Petition Link - Preferences,title",
			"check_link"=>"Show petition link?,bool|1",
		),
	);
	return $info;
}

function petlink_install(){
	if (!is_module_active('petlink')){
		output("`n`c`b`QPetition Link Module - Installed`0`b`c");
	}else{
		output("`n`c`b`QPetition Link Module - Updated`0`b`c");
	}
	module_addhook("everyfooter");
	module_addhook("checkuserpref");
	return true;
}

function petlink_uninstall(){
	output("`n`c`b`QPetition Link Module - Uninstalled`0`b`c");
	return true;
}
	
function petlink_dohook($hookname,$args){
	global $session,$SCRIPT_NAME;
	$scriptname = (string)$SCRIPT_NAME;
	$dot = strrpos($scriptname,".");
	$script = substr($scriptname,0,$dot === false ? 0 : $dot);
	$superuser = (int)($session['user']['superuser'] ?? 0);
	if ($script!='superuser'&&$script!='viewpetition') {
		switch ($hookname) {
			case "everyfooter":
				if (!empty($session['user']['loggedin']) && get_module_pref('check_link')==1&&$superuser&SU_EDIT_PETITIONS) {
					addnav("Superuser");
					addnav("#?Petition Viewer","viewpetition.php");
				}
			break;
			case "checkuserpref":
				if ($superuser & SU_EDIT_PETITIONS) {
					$args['allow']=true;
				} else {
					$args['allow']=false;
				}
			break;
		}
	}
	return $args;
}

function petlink_run(){
}
