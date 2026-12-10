<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function pvpquotes_getmoduleinfo(){
	$info = array(
		"name"=>"PvP Quotes",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel `@inspired by `tXChrisX`0<br>Converted by Eric Baugh",
		"category"=>"PVP",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpquotes/pvpquotes.zip",
		"prefs"=>array(
			"PvP Quotes Preferences,title",
			"user_win"=>"Give quotes you want to have displayed to the enemy if you attack somebody and defeat him (quotes seperated by ; please),text|",
			"user_defeat"=>"Give quotes you want to have displayed to the enemy if somebody attacks you and you defeat him (quotes separated by ; please),text|",
		
			),
	);
	return $info;
}

function pvpquotes_install(){
	module_addhook("pvpwin");
	module_addhook("pvploss");
	return true;
}

function pvpquotes_uninstall(){
	return true;
}

function pvpquotes_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "pvpwin":
			$message=stripslashes((string)get_module_pref("user_win"));
			$message=explode(";",$message);
			$message=str_replace("`i","",$message);
			$message=str_replace("`b","",$message);
			$message=str_replace("`c","",$message);
			//if ($message) $args['pvpmessageadd']=sprintf(addslashes("`n`lThe last words you hear are: \"`\$%s`l\"`2`n`n"),addslashes($message[e_rand(0,count($message)-1)]));
			break;
		case "pvploss":
			$message=stripslashes((string)get_module_pref("user_defeat","pvpquotes",(int)($args['badguy']['acctid'] ?? 0)));
			$message=explode(";",$message);
			$show=(string)($message[(int)e_rand(0,count($message)-1)] ?? "");
			$show=str_replace("`i","",$show);
			$show=str_replace("`c","",$show);
			$show=str_replace("`b","",$show);
			if ($show) output_notl("`lThe last words you hear are: \"`\$%s`l\"`2`n`n",$show);
			break;

	break;
	}
	return $args;
}

function pvpquotes_run(){
}
