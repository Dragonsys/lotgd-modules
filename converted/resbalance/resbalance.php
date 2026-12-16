<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
This script saves the amount of turns that the user has when they die and sets that as their base value when they are resurrected
Allows novice players to have turns and set a dragonkill level appropriate so that they can learn the system.
Also working to avoid penalizing for death on complete system newdays, resurrection penalty.
Working on not punishing for newday resurrections based on system newday.
*/
function resbalance_getmoduleinfo(){
	$info = array(
		"name"=>"Resurrection Balance Protection",
		"author"=>"Lisstrielle<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/resbalance/resbalance.zip",
		"category"=>"Underworld",
		"settings"=>array(
			"Resurrection Balance Settings,title",
			"ffpenalty"=>"What is the penalty in Forest Fights for a resurrection,int|6",
			"dkff"=>"At what dragon kill level does the forest fight penalty apply?,int|3",
			"multbydkill"=>"Multiply the forest fight penalty times the dragonkill?,bool|1",
			"dkilldiv"=>"Divide the dragonkill forest fight penalty by,int|3",
			"Note: the formula is a random number between 1 and dragonkills/dkilldivider + 1 to the number of resurrections,note",
			"trpenalty"=>"What is the penalty in travel for a resurrection,int|6",
			"dktr"=>"At what dragon kill level does the travel penalty apply?,int|15",
			"Note: Travel settings are only valid if the cities module is installed,note",
			"masterlimit"=>"Restrict master sessions to system new day?,bool|1",
			"dkmaster"=>"At what dragon kill level do you restrict master sessions?,int|1",
			"suapply"=>"Apply to superusers?,bool|1",
		),
		"prefs"=>array(
			"Resurrection Balance,title",
			"seenmaster"=>"Has this person seen their master today?,bool|0",
		),

	);
	return $info;
}
function resbalance_install() {
	module_addhook("newday");
	module_addhook("shades");
	return true;
}
function resbalance_uninstall() {
	return true;
}
function resbalance_dohook($hookname, $args) {
	global $session;
	switch ($hookname){
		case "newday":
			// 1.1.2 gave the flag as "true" for a resurrection and "" for a normal new day.
			if (($args['resurrection'] ?? '') == 'true') {
				$playerres=(int)$session['user']['resurrections'];
				output("`\$`n Your mojo is blocked because of your traumatic experience.");
				$playerdkill=(int)$session['user']['dragonkills'];
				$dkillfflevel=(int)get_module_setting('dkff','resbalance');
				$ffpenalty=0;
				$ffleft=(int)$session['user']['turns'];
				if ($playerdkill>=$dkillfflevel) {
					$dkilldiv=max(1,(int)get_module_setting('dkilldiv','resbalance'));
					$ffpenalty=max(0,(int)get_module_setting('ffpenalty','resbalance'));
					$ffpenalty+= e_rand(1,max(1,intdiv($playerdkill,$dkilldiv))) + e_rand(1,max(1,$playerres));
					$ffleft=(int)$session['user']['turns']-$ffpenalty;
					if ($ffleft<0) $ffleft=0;
					$session['user']['turns']=$ffleft;
					output(" You lose %s turns",$ffpenalty);
				}
				$trpenalty=0;
				$dktr=(int)get_module_setting('dktr','resbalance');
				if ((is_module_active('cities')) && ($playerdkill>=$dktr)) {
					$trpenalty=max(0,(int)get_module_setting('trpenalty','resbalance'));
					$trpenalty+= e_rand(1,max(1,$playerres));
					if ($ffpenalty>1) output(" and %s travel.`n",$trpenalty);
					else output(" You lose %s travel.`n",$trpenalty);
				} else if ($ffpenalty>1) output(".`n");

				$masterlimit=(int)get_module_setting('masterlimit','resbalance');
				$dkmaster=(int)get_module_setting('dkmaster','resbalance');
				$restrictedmaster=0;
				if (($masterlimit) && ($playerdkill>=$dkmaster)) {
					output("`\$ You need to sleep off the trauma before you can face your master.`n");
					if ((int)$session['user']['seenmaster']==0) $restrictedmaster=1;
					$session['user']['seenmaster']=1;
				}
				debug("Resurrecting, ResBalance Applied.  FF Penalty: ".$ffpenalty.", FF Left:".$ffleft.
					 " Travel Penalty: ".$trpenalty." Restricted Master: ".
					translate_inline(($restrictedmaster==1)?"Yes":"No")." Dkills: ".$playerdkill.
					" and player's resurrections were: ".$playerres);
			}
		break;
		case "shades":
			$masterlimit=(int)get_module_setting('masterlimit','resbalance');
			$dkmaster=(int)get_module_setting('dkmaster','resbalance');
			if (($masterlimit) && ((int)$session['user']['dragonkills']>=$dkmaster)) set_module_pref('seenmaster',(int)$session['user']['seenmaster'],'resbalance');
		break;
	}
	return $args;
}
