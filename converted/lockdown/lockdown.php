<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function lockdown_getmoduleinfo(){
	$info = array(
		"name"=>"Lockdown",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"1.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lockdown/lockdown.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Places a user in the Graveyard, if they try to access the village, a person's bio or the Grotto. Made to have fun with Brendan.",
		"prefs"=>array(
			"Lockdown Preferences,title",
			"lockdown"=>"Is this user on lockdown?,bool|0",
			"templock"=>"Is this user temporarily locked down,bool|0",
			"count"=>"This user has been locked down this many times,int|0",
		),
		);
	return $info;
}
function lockdown_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("superuser");
	module_addhook("bioend");
	return true;
}
function lockdown_uninstall(){
	return true;
}
function lockdown_dohook($hookname,$args){
	global $session;
	switch ($hookname){
			case "village":
				if (get_module_pref("lockdown") == 1 || get_module_pref("templock") == 1){
					$session['user']['alive'] = false;
					$session['user']['hitpoints']=0;
					$count = (int)get_module_pref("count");
					$count++;
					set_module_pref("count",$count);
					redirect("shades.php");
				}
				break;
			case "superuser":
				if (get_module_pref("lockdown") == 1 || get_module_pref("templock") == 1){
					$session['user']['alive'] = false;
					$session['user']['hitpoints']=0;
					$count = (int)get_module_pref("count");
					$count++;
					set_module_pref("count",$count);
					redirect("shades.php");
				}
				break;
			case "bioend":
				if (get_module_pref("lockdown") == 1 || get_module_pref("templock") == 1){
					$session['user']['alive'] = false;
					$session['user']['hitpoints']=0;
					$count = (int)get_module_pref("count");
					$count++;
					set_module_pref("count",$count);
					redirect("shades.php");
				}
				break;
			case "newday":
				if (get_module_pref("templock") == 1){
					set_module_pref("templock",0);
				}
				break;
		}
	return $args;
}
function lockdown_run(){
}
