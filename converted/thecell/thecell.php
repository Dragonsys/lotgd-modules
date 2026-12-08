<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function thecell_getmoduleinfo(){
	$info = array(
		"name"=>"The Cell",
		"version"=>"3.0.1",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/thecell/thecell.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"prefs"=>array(
			"The Cell Module User Preferences,title",
			"incell"=>"In The Cell?,bool|0",
			"commons"=>"Cell Location,int|0",
			"location"=>"backup of user location,text|",
			"thecell"=>"Admin/Moderator Cell Access,bool|0",
		),
	);
	return $info;
}

function thecell_install(){
	if (!is_module_active('thecell')){
		output("`2Installing The Cell Module.`n");
		output("`b`4Be sure to set access for Admin and Moderators from User Settings!`b`n");
	}
	module_addhook("everyhit");
	module_addhook("superuser");
	module_addhook("biostat");
	return true;
}

function thecell_uninstall(){
		output("`2Un-Installing The Cell Module.`n");
	return true;
}

function thecell_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "everyhit":
			global $SCRIPT_NAME;
			global $mostrecentmodule;
			$op = httpget('op');
			if (get_module_pref('incell')){
			// 1.1.2 also looked for "nonono" in $_SERVER['argv'] (undefined on a web server today, a fatal warning here);
			// that page is runmodule.php, which is never redirected, so the check is not needed.
			$nono = 0;
			if ($nono == 0){
				if ($SCRIPT_NAME == "mail.php" or $SCRIPT_NAME == "petition.php" or $SCRIPT_NAME == "motd.php"){
					redirect("runmodule.php?module=thecell&op=nonono");
				}elseif ($SCRIPT_NAME <> "runmodule.php" and ($SCRIPT_NAME <> "mail.php" or $SCRIPT_NAME <> "petition.php" or $SCRIPT_NAME <> "motd.php")){
					thecell_enter();
					redirect("runmodule.php?module=thecell");	
				}
			}
			}
		break;
		case "superuser":
			if (get_module_pref('thecell')) addnav("The Cell","runmodule.php?module=thecell");
		break;
		case "biostat":
			if (get_module_pref('incell')) redirect("runmodule.php?module=thecell&op=restrict");
		break;
	}
	return $args;
}

function thecell_run(){
	global $SCRIPT_NAME;
	if ($SCRIPT_NAME == "runmodule.php"){
		include("modules/lib/thecell.php");
	}
}

// Entering the room: back up the player's location (only a real one) and blank it, and mark the player as in the
// room. 1.1.2 did this on every load of the cell page, so a second load (Refresh, or the next redirect of a jailed
// player) backed up the blank location over the real one, and leaving restored a blank location.
function thecell_enter(){
	global $session;
	if ((string)$session['user']['location'] !== ""){
		set_module_pref('location',$session['user']['location'],'thecell');
		$session['user']['location']="";
	}
	set_module_pref('commons',1,'thecell');
}
