<?php
function toji_getmoduleinfo(){
	$info = array(
		"name"=>"Toji, the Breathless Trooper",
		"version"=>"1.0",
		"author"=>"`4Jasper Croft",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1383",
		"category"=>"Forest Specials",
		"settings"=>array(
			"Toji the Breathless Trooper Settings,title",
			"mingold"=>"Minimum gold to find (multiplied by level),range,200,300,10|200",#Line from Find Gold II
			"maxgold"=>"Maximum gold to find (multiplied by level),range,200,300,10|300",#Line From Find Gold II
			"minexp"=>"Minimum exp to find (multiplied by level),range,100,300,10|100",
			"maxexp"=>"Maximum exp to find (multiplied by level),range,500,1500,50|500",
			"limit"=>"Limit encountering Toji?,enum,0,Once Per Dk,1,Once Per Day,2,No Limit|2",
			"chance"=>"Chance to encounter Toji in the Forest?,range,0,100,5|100",
		),
		"prefs"=>array(
			"Toji the Breathless Trooper Preferences,title",
			"done"=>"Has Toji been encountered?,bool|",
		),
	);
	return $info;
}
function toji_chance() {
	$ret= get_module_setting('chance','toji');
	if (get_module_pref("done","toji")==1) $ret=0;
	return $ret;
}
function toji_install(){
	module_addeventhook("forest","require_once(\"modules/toji.php\");
	return toji_chance();");
	module_addhook("newday");
	module_addhook("dragonkill");
	return true;
}

function toji_uninstall(){
	return true;
}

function toji_dohook($hookname,$args){
	switch ($hookname) {
		case "dragonkill":
			if (get_module_setting("limit")==0) set_module_pref("done",0);
		break;
		case "newday":
			if (get_module_setting("limit")==1) set_module_pref("done",0);
		break;
	}
	return $args;
}

function toji_runevent($type){
	global $session;
	$op = httpget('op');
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:toji";
	output("`n`2");
  	switch ($op) {
		case "":
			if (get_module_setting("limit")<2) set_module_pref("done",1);
			output("As you are wandering the forest the smell of blood fills your nostrils, you start to follow the scent.");
			output("It leads you to a Fallen Trooper.  He has already passed on and you feel helpless until you notice that");
			output("his name is etched into the blade of his Sword: `i`#T`\$o`#j`\$i`2`i.`n`n You feel a sense of unease pass through you.`n`n");
			output("`@What will you do?");
			addnav("Actions");
			addnav("Search Body", $from."op=search");
			addnav("Walk Away", $from."op=walkaway");
		break;
		case "search":
			$session['user']['specialinc'] = "";
			$rand=e_rand(1,10);
			output("You start to search the lifeless body of `i`#T`\$o`#j`\$i`2`i, you wonder what possessed you to do this.");
			switch ($rand) {
				case 1:
					$gmin = $session['user']['level']*get_module_setting("mingold"); #Variable from Find Gold II
					$gmax = $session['user']['level']*get_module_setting("maxgold"); #Variable from Find Gold II
					$gold = e_rand($gmin, $gmax); #Variables from Find Gold II
					$session['user']['gold']+=$gold;
					output("`n`n You find `^%s gold`2!",$gold);
					debuglog("Got $gold Gold From Toji forest event.");
				break;
				case 2:
					output("Unfortunately you find nothing at all.");
					output("Far away in the distance you hear the shouts of other troopers... this thrill exhilarates you!`n");
					output("`n`n`2You gain `^1 `@turn`2!");
					$session['user']['turns']++;
					debuglog("Got 1 turn From Toji forest event.");
				break;
				case 3:
					$emin = $session['user']['level']*get_module_setting("minexp");
					$emax = $session['user']['level']*get_module_setting("maxexp");
					$exp = e_rand($emin, $emax);
					$session['user']['experience']+=$exp;
					output("You find a small diary of his battles. As you read through you feel enlightened!  `n`nYou gain `^%s `#experience`2.",$exp);
					debuglog("Got $exp EXP From Toji forest event.");
				break;
				case 4:
					output("You find a small diary of his battles. As you read through you feel enlightened! `n`nYou gain `^2 `&Attack Points`2.");
					$session['user']['attack']+=2;
					debuglog("Got 2 Attack From Toji forest event.");
				break;	
				case 5:
					output("You find a small diary of his battles. As you read through you feel enlightened! `n`nYou gain `^2 `&Defense Points`2.");
					$session['user']['defense']+=2;
					debuglog("Got 2 Defense From Toji forest event.");
				break;
				case 6:
					output("You find a small diary of his battles. As you read through you feel enlightened! `n`nYou gain `^2 `&Attack `2and `^1 `&Defense Point`2.");
					$session['user']['attack']+=2;
					$session['user']['defense']+=1;
					debuglog("Got 2 Attack & 1 Defense From Toji forest event.");
				break;
				case 7:
					output("You find a small diary of his battles. As you read through you feel enlightened! `n`nYou gain `^2 `&Defense `2and `^1 `&Attack Point`2.");
					$session['user']['defense']+=2;
					$session['user']['attack']+=1;
					debuglog("Got 2 Defense & 1 Attack From Toji forest event.");
				break;
				case 8:
					$previous= strpos($session['user']['weapon'],"`iDamaged`i ")!==false ? 1 : 0;
					if ($session['user']['weapondmg']>0 && $previous==0){
						output("You find a small diary of his battles. As you read through you feel terrified and run away. `n`nYou trip over and `\$damage`2 your `^%s`2 for `^one`2 point.",$session['user']['weapon']);
						$session['user']['attack']--;
						$session['user']['weapondmg']--;
						$session['user']['weapon']="`iDamaged`i ".$session['user']['weapon'];
						debuglog("Weakened their weapon by 1 due to Toji forest event.");
					}else{
						output("You start to search the lifeless body but then you hear the howl of a wolf pack.  You don't have any more time to search.");
					}
				break;
				case 9:
					$previous= strpos($session['user']['armor'],"`iDamaged`i ")!==false ? 1 : 0;
					if ($session['user']['armordef']>0 && $previous==0){
						output("You find a small diary of his battles. As you read through you feel terrified and run away. `n`nYou trip over and `\$damage`2 your `^%s`2 for `^one`2 point.",$session['user']['armor']);
						$session['user']['defense']--;
						$session['user']['armordef']--;
						$session['user']['armor']="`iDamaged`i ".$session['user']['armor'];
						debuglog("Weakened their armor by 1 due to Toji forest event.");
					}else{
						output("You start to search the lifeless body but then you hear the howl of a wolf pack.  You don't have any more time to search.");
					}
				break;
				case 10:
					$previousw= strpos($session['user']['weapon'],"`iDamaged`i ")!==false ? 1 : 0;
					$previousa= strpos($session['user']['armor'],"`iDamaged`i ")!==false ? 1 : 0;
					if ($session['user']['armordef']>0 && $session['user']['weapondmg']>0 && $previousw==0 && $previousa==0){
						output("You find a small diary of his battles. As you read through you feel terrified and run away. `n`nYou trip over and `\$damage`2 your `^%s`2 for `^one `2point and your `^%s`2 for `^one `2point.",$session['user']['weapon'],$session['user']['armor']);
						$session['user']['attack']--;
						$session['user']['weapondmg']--;
						$session['user']['weapon']="`iDamaged`i ".$session['user']['weapon'];
						$session['user']['defense']--;
						$session['user']['armordef']--;
						$session['user']['armor']="`iDamaged`i ".$session['user']['armor'];
						debuglog("Weakened their armor by 1 and weapon by 1 due to the Toji forest event.");
					}else{
						output("You start to search the lifeless body but hear the howl of a wolf pack.  You don't have any more time to search.");
					}
				break;
			}
		break;
		case "walkaway":
			$session['user']['specialinc'] = "";
			output("`@You think it would be safer to let it be.");
		break;			
	}
}
function toji_run(){
}
?>