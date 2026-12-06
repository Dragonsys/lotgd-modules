<?php
/*
1.0: 
All the main functions of this module are taken from Alternative Resurrection written by Maeher.
I have modified following functions:
Made the block function for "normal" resurrections settable.
The Player can now choose a "Other Way Resurrection". 
When get ressurected, added a forest and a pvp block at the village nav, settable at the grotto. 
Turns will be 0 if setted and the player can't get some anymore.
All additional turns from any special will be resetted to 0 if player went into a city.
Thanks to Maeher for his great work and the support.
*/
function otherwayresurrect_getmoduleinfo(){
	$info = array(
	"name"=>"Other Way Resurrection",
	"version"=>"1.0",
	"download"=>"",
	"author"=>"Seekey - based on Alternative Resurrection by Maeher",
	"category"=>"Shades",
	"description"=>"Other Way Resurrection includes some Settings. Admin can choose to block normal Resurrection, block the forest an pvp nav and players loose all turns.",
	"settings"=>array(
		"hppercentage"=>"Percentage of hitpoints restored upon resurrection,range,1,100,1|1",
		"turnsblock"=>"Should the ressurected player loose all turns?,bool|1",
		"turnsremaining"=>"How much turns should a player have if setting above says no?,int|5",
		"charmlost"=>"Charm lost upon resurrection (A half rotten body smells bad and is not very attractive),int|3",
		"favorcost"=>"How much favors cost the Alternative Ressurection?,int|10",
		"blockfor"=>"Should Forest blocked when User is ressurected?,bool|1",
		"blockpvp"=>"Should pvp be blocked when User is ressurected?,bool|1",
		"blockressurect"=>"Should the normal Ressurection be blocked?,bool|0",
	  ),
        "prefs"=>array(
            "Alternative Ressurection - User Preferences,title",
			"altressurected"=>"Get the user a alternative Ressurection today?,bool|0",
        )
    );
    return $info;
}

function otherwayresurrect_install(){
	module_addhook("ramiusfavors");
	module_addhook("village");
	module_addhook ("newday");

	return true;
}

function otherwayresurrect_uninstall() {
	return true;
}

function otherwayresurrect_dohook($hookname,$args) {
	global $session;
	$altressurected = get_module_pref("altressurected");
	$blockpvp = get_module_setting("blockpvp");
	$blockfor = get_module_setting("blockfor");
	$turnsblock = get_module_setting("turnsblock");
	$blockres = get_module_setting("blockressurect");
	$favorcost = get_module_setting("favorcost");

	switch($hookname){
		case "ramiusfavors":
			if($session['user']['deathpower']>=10){
				$deathoverlord = getsetting('deathoverlord','Ramius');
				addnav("Ramius Favors");
				addnav(array("O?Other Way (%s favor)", $favorcost),"runmodule.php?module=otherwayresurrect&op=resurrect");				}
			if ($blockres==1){
			blocknav("graveyard.php?op=resurrection");
			}
			break;
		case "newday":
		set_module_pref("altressurected",0);
		break;
		case "village":
			if (($altressurected==1)&&($turnsblock==1)){
			$session['user']['turns']=0;
			}
			if (($blockpvp==1)&&($altressurected==1)){
			blocknav("pvp.php", true);
			}
			if (($blockfor==1)&&($altressurected==1)){
			blocknav("forest.php", true);
			}
			break;
			}
			
return $args;
}
function otherwayresurrect_run(){
	global $session;
	$op = httpget('op');
	if($op == "resurrect"){
		if($session['user']['deathpower']>=10){
			page_header("The Graveyard");
			output("`\$%s`0 waves his skeletal arms as he begins to command the very fabric of life.`n`n",$deathoverlord);
			output("\"`)Noitcerruser evah llahs ut...`\$\"  The air begins to crackle around you.`n`n");
			output("\"`)Tnavres o htaed eht morf esir.`\$\" Your soul begins to burn with the pain of a thousand frosty fires.`n`n");
			output("\"`)Enim si htaed revo rewop.`\$\" Gradually you begin to become aware that the fires are dimming and are replaced by the blinding pain last known by your body before it fell.`n`n");
			output("\"`)Niaga ut tnarg oge efil ruoy.`\$\" You begin to look around you, and you watch as your muscles knit themselves back together.`n`n");
			output("\"`)Niaga em ot nruter llahs ut wonk oge rof.`\$\" With a gasp, you laboriously again draw your first breath.`n`n`n");
			$hppercentage = get_module_setting("hppercentage");
			$turnsblock = get_module_setting("turnsblock");
			$turnsremaining = get_module_setting("turnsremaining");
			$charmlost = get_module_setting("charmlost");
			$altressurected = get_module_pref("altressurected");
			$favorcost = get_module_setting("favorcost");
			$session['user']['deathpower']-=$favorcost;
			$session['user']['resurrections']++;
			$deathoverlord = getsetting('deathoverlord','Ramius');
			
			$session['user']['hitpoints'] = max(round($session['user']['maxhitpoints']/100*$hppercentage),1);
			if($hppercentage<100){
				output("`QYou are alive again, but you seem to be far from healthy. You should really see a doctor.`n");
			}
			if($turnsblock)
				$session['user']['turns']=0;
			elseif($turnsremaining==1)
					output("`QYou realize that you have only `\$one`Q turn left after wandering among the dead.`n");
			else{
				$session['user']['turns']=$turnsremaining;
				output("`QYou realize that you have `\$%s`Q turns left after wandering among the dead.`n",$turnsremaining);
			}
			if($charmlost>0){
				output("`QYou can feel the beginning decay of your own flesh. The breath-taking smell makes you choke ");
					if($session['user']['charm']>0){
					output(". You loose`\$ %s `Qcharm.`n",$charmlost);
					$session['user']['charm']-=$charmlost;
				}else{
					output(" but even the stinking flesh can't make you less attractive, than you already are.`n");
				}
			apply_buff('resurrect', array(
				"name"=>"`\$R`4esurrection `\$S`4ide `\$E`4ffects",
				"rounds"=>15,
				"defmod"=>"0.6",
				"atkmod"=>"0.6",
				"startmsg"=>"`4Your resurrected body hurts, the beginning decay of your flesh hinders your attack. But the smell keeps the beasts away.",
				"schema"=>"module-otherwayresurrect",
				)
			);
			addnews("`&%s`& has been resurrected by %s`&, but is surrounded by a strange aura.",$session['user']['name'],$deathoverlord);
			set_module_pref("altressurected",1);
			addnav("Return to the living","shades.php");
			page_footer();
		}else{
			page_header("The Graveyard");
			output("You do not have enough favor to resurrect.");
			addnav("Return to the shades","shades.php");
			page_footer();
		}
	}
	}
}
?>