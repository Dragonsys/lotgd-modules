<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// add lodge points, gold and gems one off for SysAdmin Birthday
// Just copy'n'paste of sysadminday.php
/* ver 1.0 by Daniel Kalchev => danbi -at- digsys -dot- bg */
/* based on addgems.php ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 13 Dec 2006 */

function adminsbday_getmoduleinfo(){
	$info = array(
		"name"=>"SysAdmin's Birth Day Gifts module",
		"version"=>"2.0.1",
		"author"=>"Daniel Kalchev<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/adminsbday/adminsbday.zip",
                "settings"=>array(
                        "SysAdmin's Birth Day Add Gifts Settings,title",
			"date"=>"When is the holiday? (mm-dd),|12-14",
			"givepoints"=>"Amount of lodge points to give?,int|500",
			"givegems"=>"Amount of gems to give?,int|50",
			"givegold"=>"Amount of gold to give?,int|5000",
		),
		"prefs"=>array(
			"SysAdmin's Birth Day Gifts User Preferences,title",
			"gotgift"=>"Has the player received their gifts yet?,bool|0",
		)
	);
	return $info;
}

function adminsbday_install(){
	module_addhook("newday");
	module_addhook("village");
	return true;
}

function adminsbday_uninstall(){
	return true;
}

function adminsbday_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
	case "village":
		$gotgift=get_module_pref("gotgift");
		if ($gotgift==0) {
			$date=date("Y-") . get_module_setting("date");
			$today=date("Y-m-d");
debug($date);
debug($today);
			if ($date == $today) {
				global $session;
				$points=(int)get_module_setting("givepoints");
				$gems=(int)get_module_setting("givegems");
				$gold=(int)get_module_setting("givegold");
				output("`^`n`n`n`c* * * * * * * * * * * * * * * * * * * * * * * * *`n");
				output("* * * * * * * * * * * * * * * * * * * * * * * * *`n");
				output("`n`%Today is your SysAdmin's Birthday`n`n");
				output("* * * * * * * * * * * * * * * * * * * * * * * * *`n");
				output("`n`%Because your System Administrator is a nice person, you get bunch of gifts today`n");
				if ($points) {
					output("You receive %s lodge points.`n", $points);
					$session['user']['donation'] = max(0, $session['user']['donation'] + $points);
					debuglog("received $points lodge points on sysadmin's birthday");
				}
				if ($gems) {
					output("You receive %s gems.`n", $gems);
					$session['user']['gems'] = max(0, $session['user']['gems'] + $gems);
					debuglog("received $gems gems on sysadmin's birthday");
				}
				if ($gold) {
					output("You receive %s gold.`n", $gold);
					$session['user']['gold'] = max(0, $session['user']['gold'] + $gold);
					debuglog("received $gold gold on sysadmin's birthday");
				}
				output(" Enjoy!`n`n");
				output("* * * * * * * * * * * * * * * * * * * * * * * * *`c`n`n`n");
				set_module_pref("gotgift",1);
			}
		}
		break;
	}
	return $args;
}
