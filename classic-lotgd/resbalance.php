<?php
/*
This script saves the amount of turns that the user has when they die and sets that as their base value when they are resurrected
Allows novice players to have turns and set a dragonkill level appropriate so that they can learn the system.  
Also working to avoid penalizing for death on complete system newdays, resurrection penalty.  
Working on not punishing for newday resurrections based on system newday.
*/
function resbalance_getmoduleinfo(){
	$info = array(
		"name"=>"Resurrection Balance Protection",
		"author"=>"Lisstrielle",
		"version"=>"1.1",
		"category"=>"Underworld",
		"settings"=>array(
			"Resurrection Balance Settings, title",
			"ffpenalty"=>"What is the penalty in Forest Fights for a resurrection,int|6",
			"dkff"=>"At what dragon kill level does the forest fight penalty apply?,int|3",
			"multbydkill"=>"Multiply the forest fight penalty times the dragonkill?,bool|1",
			"dkilldiv"=>"Divide the dragonkill forest fight penalty by ,int|3",
			"Note: the formula is a random number between 1 and dragonkills/dkilldivider + 1 to the number of resurrections,note",
			"trpenalty"=>"What is the penalty in travel for a resurrection,int|6",
			"dktr"=>"At what dragon kill level does the travel penalty apply?,int|15",
			"Note: Travel settings are only valid if the cities module is installed,note",
			"masterlimit"=>"Restrict master sessions to system new day?,bool|1",
			"dkmaster"=>"At what dragon kill level do you restrict master sessions?,int|1",
			"suapply"=>"Apply to superusers?,bool|1",
		),
		"prefs"=>array(
			"Resurrection Balance, title",
			"seenmaster"=>"Has this person seen their master today?,bool,0",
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
	$resurrection = httpget("resurrection");
	switch ($hookname){
		case "newday":
			$playerres=$session['user']['resurrections'];
			if ($args['resurrection']) {
				output("`$`n Your mojo is blocked because of your traumatic experience.");
				$playerdkill=$session['user']['dragonkills'];
				$dkillfflevel=get_module_setting('dkff');
				if ($playerdkill>=$dkillfflevel) {
					$dkilldiv=get_module_setting('dkilldiv');
					$ffpenalty=get_module_setting('ffpenalty');
					$ffpenalty+= e_rand(1,($playerdkill/$dkilldiv)) + e_rand(1,($playerres));
					$ffleft=$session['user']['turns']-$ffpenalty;
					if ($ffleft<0) $ffleft=0;
					$session['user']['turns']=$ffleft;
					output(" You lose %s turns",$ffpenalty);
				}
				if ((is_module_active('cities')) && ($playerdkill>=$dktr)) {
					$trpenalty=get_module_setting('trpenalty');
					$trpenalty+= e_rand(1,$playerres);
					if ($ffpenalty>1) output(" and %s travel.`n",$trpenalty);
					else output(" You lose %s travel.`n",$trpenalty);
				} else if ($ffpenalty>1) output(".`n");

				$masterlimit=get_module_setting('masterlimit');
				$dkmaster=get_module_setting('dkmaster');
				$restrictedmaster=0;
				if (($masterlimit) && ($playerdkill>=$dkmaster)) {
					output("`$ You need to sleep off the trauma before you can face your master.`n");
					if ($session['user']['seenmaster']==0) $restrictedmaster=1;
					$session['user']['seenmaster']=1;
				}
				debug("Resurrecting, ResBalance Applied.  FF Penalty: ".$ffpenalty.", FF Left:".$ffleft.
					 " Travel Penalty: ".$tr.penalty." REstricted Master: ".
					translate_inline(($restrictedmaster==0)?"Yes":"No")." Dkills: ".$playerdkill.
					" and player's resurrections were: ".$playerres);
			}
		break;
		case "shades":
			$masterlimit=get_module_setting('masterlimit');
			if (($masterlimit) && ($playerdkill>=$dkmaster)) set_module_pref('seenmaster',$session['user']['seenmaster']);
		break;
	}
	return $args;
}
?>
