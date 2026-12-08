<?php
require_once("lib/villagenav.php");
require_once("lib/fightnav.php");
function duell_getmoduleinfo(){
	$info = array(
		"name"=>"Duel",
		"version"=>"1.0",
		"author"=>"Simon A. Scherr based on Eth's Random Bandit Attacks",
		"category"=>"Der kleine Angler",
		"download"=>"http://dragonprime.net/users/vokainer/",
		"vertxtloc"=>"http://dragonprime.net/users/vokainer/",
		"settings"=>array(
			"Duell - Main,title",	
			"goldbribe"=>"Percentage of player's gold to bribe Der kleine Angler away,range,0,100,5|50",
			"goldonhand"=>"Gold player must have to be able to bribe Der kleine Angler,int|750",
			"altcurrency"=>"Let player find alternative currency?,bool|0",
			"allcities"=>"Is Der kleine Angler in all the towns/cities?,bool|1",
			"Anglerloc"=>"Otherwise where does Der kleine Angler appear?,location|".getsetting("villagename", LOCATION_FIELDS)
			),
			"prefs"=>array(	
			"challaged"=>"Been challaged yet?,bool|0",				
		),	
	);
	return $info;
}
function duell_install(){		
	module_addhook("newday");
	module_addhook("changesetting");
	module_addeventhook("village","\$challaged=get_module_pref(\"challaged\", \"duel\");return (\$challaged?0:25);");			
	return true;
}
function duell_uninstall(){
	return true;
}


function duell_dohook($hookname,$args){
	global $session;
	$allowall = get_module_setting("allcities");
	switch ($hookname) {
		case "newday":	
		break;
		case "changesetting":
		if ($allowall == 1){
        	if ($args['setting'] == "villagename") {
            	if ($args['old'] == get_module_setting("Anglerloc")) {
                	set_module_setting("Anglerloc", $args['new']);
            	}
        	}
    	}
    	break;	
	}
	return $args;
}

function duell_runevent($type){
	global $session;
	$from = "village.php?";
	$session['user']['specialinc'] = "module:duell";
	$op = httpget('op');
	$loc = $session['user']['location'];
	$goldonhand = get_module_setting("goldonhand");
	$bribe = get_module_setting("goldbribe");
	$bribe = round($session['user']['gold']*$bribe/100);
	if ($op == ""){		
			output("`n`2As you make your way through the town of %s, you catch a sudden movement from the corner of your eye!", $loc);
			output(" `2Feeling apprehensive, you quicken your stride only to be accosted a moment later by a sinister fellow in a dark cloak.`n`n");
			output("`2Sword drawn, he advances upon you.`n`n");
			output("`2You see the horrible person Der kleine Angler and he tells you. That he's challenging you for a duel. `n`n");
			addnav("Options");
			addnav("Fight Der kleine Angler!",$from."op=fightangler"); 
			if ($session['user']['gold']>=$goldonhand) {addnav("Bribe `^$bribe Gold",$from."op=bribe"); }
			addnav("Run Away",$from."op=runaway");		
	}else if ($op == "bribe"){
		output("`n`2Thinking quickly, you fumble with your money pouch and offer Der kleine Angler a hefty bribe in exchange for your life.");
		output(" `2He smirks for a moment, then lunges for your gold and quickly makes off.`n`n");
		output(" `2He says `@ I'll take your money. You are such a coward. I just wanted a duell beween you and me.`2 Then he goes away.`n`n");
		addnews("Der kleine Angler want to challenge %s in `^%s`2 , but instead of fighting the duell the challanged gave him owardly money and bribed Der kleine Angler to get away",$session['user']['name'],$loc);

		$session['user']['gold']-=$bribe;
		$session['user']['specialinc'] = "";		
	
	}else if ($op == "fightangler"){
		//set up the fight...
		$attack = ($session['user']['attack']+0.2);
		$defense = ($session['user']['defense']);
		$badguy = array(
			"creaturename"=>"`6Der kleine Angler",
			"creaturelevel"=>$session['user']['level'],
			"creatureweapon"=>"`6a kleiner Taschendrachen",
			"creatureattack"=>$attack,
			"creaturedefense"=>$defense,
			"creaturehealth"=>$session['user']['maxhitpoints'],							
			"diddamage"=>0,
			"type"=>"Angler");
			$session['user']['badguy']=createstring($badguy);
			$op="fight";
			httpset('op', "fight");			
	}	
	
	if ($op=="fight"){ $battle=true; }
	if ($battle){		
		include("battle.php");	
		if ($victory){	
			
			
			
			$expbonus = round($session['user']['experience']/10+10);
			$gold = array(1=>36,2=>97,3=>148,4=>162,5=>198,6=>234,7=>268,8=>302,9=>336,10=>369,11=>402,12=>435,13=>467,14=>499,15=>531);
			$goldbonus = $gold[$session['user']['level']];
			$findalt = get_module_setting("altcurrency");
			output("`2With one last blow, you dispatch the vile bandit."); 	
			output(" `2Searching his body afterwards");	
			//can they find an alternate currency instead?
			if (is_module_active("altcurrency") AND $findalt == 1){				
				$sql = "SELECT name,findmax FROM ".db_prefix("altcurrency")." ORDER BY RAND(".e_rand().") LIMIT 1";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				$quantity = e_rand(1,$row['findmax']);
				$currency = $row['name'];	
				output(" `2you discover `^%s %s `2tucked away under his belt!`n",$quantity,$currency);								
				set_module_pref($currency,get_module_pref($currency,"altcurrency")+$quantity, "altcurrency");				
			//guess not...
			}else{			
				output(" `2you discover `^%s gold", $goldbonus); 			
				if (e_rand(1,15)==1){
					output("`3and a `%gem`2 tucked away under his belt!`n");
					$session['user']['gems']++;				
				}else{
					output(" `2tucked away under his belt!`n");
				}			
			}
			output("`3You also gain `#%s experience `3from this battle.`n`n", $expbonus);			
			if ($badguy['diddamage'] == 0){
				output("`#Flawless fight! You gain an extra turn.`n`n");
				$session['user']['turns']++;
			}
			$session['user']['gold']+=$goldbonus;
			$session['user']['experience']+=$expbonus;
			addnews("%s `2was challanged by Der kleine Angler for a duel in `^%s`2 and slew the vile fiend!",$session['user']['name'],$loc);
			villagenav();
			$session['user']['specialinc'] = "";			
		}else if ($defeat){	
			output("`2Der kleine Angler leaves you bloody and broken on the ground as he rifles through your coin purse.");
			if ($session['user']['gold']>100){
			//lose half of your gold
			$goldloss = round($session['user']['gold']*.50);
			$session['user']['gold']-=$goldloss;						
			output(" `2He gladly helps himself to %s gold, and then disappears into an alley.`n`n");			
			}else{
				output(" `2Finding nothing, he scowls and disappears; leaving you for dead.`n`n");
			}	
			//if alternative currency module is installed, let's have the chance to lose some of that as well		
			if (is_module_active("altcurrency") AND e_rand(1,3)==1){				
				$sql = "SELECT name,findmax FROM ".db_prefix("altcurrency")." ORDER BY RAND(".e_rand().") LIMIT 1";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				$quantity = e_rand(1,$row['findmax']);
				$currency = $row['name'];	
				if (get_module_pref($currency,"altcurrency")>=$quantity){
				output("`2Checking your coinpurse afterwards, you discover `^%s %s `2missing as well!`n",$quantity,$currency);								
				set_module_pref($currency,get_module_pref($currency,"altcurrency")-$quantity, "altcurrency");
				}				
			}
			//don't kill the player, just leave them badly beaten
			$title= Fisch;
			$session['user']['hitpoints']=1;
			$session['user']['turns']=round($session['user']['turns']*.50);
			addnews("`2Der kleine Angler challanged %s for a duel in `^%s.`2 %s lost. The Title %s`2was given to %s!",$session['user']['name'],$loc, $session['user']['name'], $title, $session['user']['name']);
			output("You have earned the title %s for losing the duel!`n", $title);
					require_once("lib/names.php");
					$newname = change_player_title($title);
					$session['user']['title'] = $title;
					$session['user']['name'] = $newname;
			villagenav();
			$session['user']['specialinc'] = "";						
		}else{
			fightnav(true,true);
		}
	}		
}
function duell_run(){	
}
?>