<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Details:
 * This is a module to allow admin to let users get a gift of Gems on a certain day
*/
function gforadate_getmoduleinfo(){
	$d = date("Y-m-d");
	$info = array(
		"name"=>"Gift for a Date",
		"author"=>"`@CortalUX`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gforadate/gforadate.zip",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"settings"=>array(
			"Gift for a Date - General Settings,title",
			"gems"=>"Gems in the reward?,int|3",
			"maxUser"=>"Maximum amount of users to get the reward?,int|0",
			"(0 for unlimited),note",
			"date"=>"What day do users get a reward? (YYYY-MM-DD HH:MM:SS),string,19|$d 00:00:00",
			"(may the 10th will automatically yield a reward),note",
			"count"=>"Users so far?,viewonly|0",
			"Gift for a Date - Reason Settings,title",
			"reason"=>"The reason for the reward?,textarea|`@Because!!",
		),
		"prefs"=>array(
			"Gift for a Date - Reward,title",
			"reward"=>"Got Gem reward?,bool|0",
		),
	);
	return $info;
}
function gforadate_install(){
	module_addhook("newday");
	return true;
}
function gforadate_uninstall(){
	return true;
}
function gforadate_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "newday":
			$date=strtotime(date("Y-m-d H:i:s",time()));
			$begin=strtotime((string)get_module_setting('date'));
			$end=(int)$begin+86400;
			$maxuser=(int)get_module_setting('maxUser');
			$count=(int)get_module_setting('count');
			output_notl("`c");
			if (date("m-d",time())=="05-10") {
				if ((int)get_module_pref('reward')==0) {
					$gems=(int)get_module_setting('gems');
					if ($gems<=0) $gems=1;
					$session['user']['gems']+=$gems;
					if ($gems==1) {
						output("`n`@`iYou've been given a gift of `&a gem`@!`i");
					} elseif ($gems>1) {
						output("`n`@`iYou've been given a gift of `&%s gems`@!`i",$gems);
					}
					output("`n`^This is because `bit's CortalUX's birthday!!`b");
					set_module_pref('reward',1);
				} else {
					output("`n`b`@You've had your gift!`b");
				}
			} elseif ($begin!==false&&$date<=$end&&$date>=$begin&&$maxuser==0||$begin!==false&&$date<=$end&&$date>=$begin&&$maxuser>0&&$count<$maxuser) {
				set_module_setting('count',($count+1));
				if ((int)get_module_pref('reward')==0) {
					$gems=(int)get_module_setting('gems');
					if ($gems<=0) $gems=1;
					$session['user']['gems']+=$gems;
					if ($gems==1) {
						output("`n`@`i`@You've been given a gift of `Qa gem`@!`i");
					} elseif ($gems>1) {
						output("`n`@`i`@You've been given a gift of `Q%s gems`@!`i",$gems);
					}
					output("`n`^This is because... `&`b%s`b",(string)get_module_setting("reason"));
					set_module_pref('reward',1);
				} else {
					output("`n`b`@You've had your gift!`b");
				}
			} elseif ($begin!==false&&$date<=$end&&$date>=$begin&&$maxuser>0&&$count>=$maxuser) {
				output("`n`&No more gifts are being given out today...");
			} else {
				set_module_setting('count',0);
				set_module_pref('reward',0);
			}
			output_notl("`c");
		break;
	}
	return $args;
}
function gforadate_run(){
}
