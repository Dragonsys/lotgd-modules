<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready
/*
Shady Salesman
File:    salesman.php
Author:  Randy Yates aka Deimos
Date:    8/31/2004
Version: 1.5 (8/21/2005)

Shady Salesman is a special event module for the inn, wherein the Salesman
offers the player a deal.
The deal is that in exchange for gold*level the player purchases the mystery
item.
The mystery item is one of many things from the game, with a positive or
negative result.
Each result has a 1:4 chance of being negative.
The shady salesman will only offer a player this "great opportunity" once
per game day.
Also included is a rare gold coin item, which either Saucy or I will do
something with at a later point.

v1.1
Added interface to Saucy's Matthias module.
Yay teamwork!

v1.2
Removed return to inn navs so as to be dropped back into the inn navs automatically. (Thanks Kendaer)

v1.21
Changed default rawchance to 50.

v1.3
Added chance for the salesman to steal the cost of his item from the player 1:4 times if they turn down his offer.
Also removed Matthias module interface, since it'll eventually work the other way around.

v1.4
Fixed some typos and coding stylings, and a big error on the case numbering.

v1.5
Modified so that Cedrick's potions will give as much bonus as the ones he sells.
*/
function salesman_getmoduleinfo(){
	$info = array(
		"name"=>"Shady Salesman",
		"version"=>"2.0.1",
		"author"=>"`\$Red Yates`0<br>Converted by Eric Baugh",
		"category"=>"Inn Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/salesman/salesman.zip",
		"settings"=>array(
			"Shady Salesman Settings,title",
			"rawchance"=>"Raw chance of encountering the salesman,range,5,100,1|50",
			"costperlevel"=>"Gold per level to buy from salesman,int|25",
			"carrydk"=>"Do max hitpoints gained/lost carry across DKs?,bool|1",
		),
		"prefs"=>array(
			"Shady Salesman User Prefs,title",
			"seentoday"=>"Has the player encountered the salesman today,bool|0",
			"hascoin"=>"Does the player have the rare gold coin,bool|0",
			"extrahps"=>"How many extra hitpoints has the user gained/lost?,int|0",
		)
	);
	return $info;
}

/** The event's chance for this player: the setting, or 0 once the salesman has been met today. */
function salesman_seentest(){
	$test=get_module_pref("seentoday","salesman");
	$rawchance=(int)get_module_setting("rawchance","salesman");
	$chance=($test?0:$rawchance);
	return $chance;
}

function salesman_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called salesman_seentest(); the collect-events hook
	// below gives the event that same chance on every draw.
	module_addeventhook("inn", "return 100;");
	module_addhook("collect-events");
	module_addhook("newday");
	module_addhook("hprecalc");
	return true;
}

function salesman_uninstall(){
	return true;
}

function salesman_dohook($hookname,$args){
	switch($hookname){
	case "newday":
		set_module_pref("seentoday",0,"salesman");
		break;
	case "hprecalc":
		// A dragon kill: the hitpoints bought or lost here carry over (the default) or are given up, as Cedrik's
		// vitality potions do. 1.1.2 kept the count but never acted on it.
		$extra = (int)get_module_pref("extrahps","salesman");
		$args['total'] = ($args['total'] ?? 0) - $extra;
		if (!get_module_setting("carrydk","salesman")) {
			$args['extra'] = ($args['extra'] ?? 0) - $extra;
			set_module_pref("extrahps", 0, "salesman");
		}
		break;
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'salesman' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = min(100, max(0, salesman_seentest()));
				$changed = true;
			}
		}
		if ($changed) {
			$sum = 0;
			foreach ($args as $event) $sum += is_array($event) ? ($event['rawchance'] ?? 0) : 0;
			foreach ($args as $index=>$event) {
				if (!is_array($event)) continue;
				$raw = $event['rawchance'] ?? 0;
				if ($sum == 0) {
					$args[$index]['normchance'] = 0;
				} else {
					$args[$index]['normchance'] = round($raw/$sum*100,3);
					if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
				}
			}
		}
		break;
	}
	return $args;
}

/** What Cedrik's vitality or charm potion gives (his setting), or 1 without him; never negative. */
function salesman_potion(string $setting): int {
	if (is_module_active("cedrikspotions")) return max(0, (int)get_module_setting($setting,"cedrikspotions"));
	return 1;
}

/** "permanently" or "temporarily": whether the hitpoints gained or lost here survive a dragon kill. */
function salesman_hptype(): string {
	$hptype = "permanently";
	if (!get_module_setting("carrydk","salesman") ||
			(is_module_active("globalhp") &&
			 !get_module_setting("carrydk", "globalhp")))
		$hptype = "temporarily";
	return translate_inline($hptype);
}

/** A weapon or armor name with " +1" or " -1" added must still fit its 50-character column. */
function salesman_fits(string $name): bool {
	return mb_strlen($name) + 3 <= 50;
}

/** The drinks module's drunkenness of this player and the highest it serves, when that module is there. */
function salesman_drunk(): array {
	if (!is_module_active("drinks")) return array(0, 66, false);
	return array((int)get_module_pref("drunkeness","drinks"), (int)get_module_setting("maxdrunk","drinks"), true);
}

function salesman_runevent($type){
	require_once("lib/http.php");
	global $session;
	// The inn's own page header is already on the page: 1.1.2 called page_header() a second time here.
	$session['user']['specialinc'] = "module:salesman";
	$from="inn.php?";
	$cost=max(0,(int)get_module_setting("costperlevel","salesman")*(int)$session['user']['level']);
	$op=httpget('op');

	if ((int)$session['user']['gold']<$cost){
		$session['user']['specialinc'] = "";
		set_module_pref("seentoday",1,"salesman");
		output("`n`7While passing through the inn, a shady figure in a trenchcoat and fedora catches your eye and motions you over into his dark corner.");
		output("As you approach, however, he notices a distinct lack of jangle in your gold purse, and slinks off into the shadows.`n`n");
		output("You wonder what that was about, but turn around and continue on your way.");
	}elseif ($op=="pass"){
		$session['user']['specialinc'] = "";
		output("`n`7The salesman seems just too shady for you, and you pass on his offer.`n`n");
		output("He slinks away, muttering, \"`)You don't know what you're missing, pal.`7\"`n`n");
		output("You shake your head, and turn around to head back to the inn.`n");
		$take=e_rand(1,4);
		if ($take==1) {
			$session['user']['gold'] = max(0, (int)$session['user']['gold'] - $cost);
			debuglog("lost $cost gold to the shady salesman after passing on his offer.");
			output("As you walk away, you notice your gold purse feels lighter!`n`n");
			output("You lost `\$%s `7gold!",$cost);
		}
	}elseif ($op=="accept"){
		$session['user']['specialinc'] = "";
		$die=e_rand(1,get_module_pref("hascoin","salesman")?48:50);
		output("`n`7Shady though he is, you decide to take up the salesman on his offer.`n`n");
		$session['user']['gold'] = (int)$session['user']['gold'] - $cost;
		debuglog("spent $cost on the shady salesman.");
		switch($die){
		case 1:
		case 2:
		case 3:
		case 4:
		case 5:
		case 6:
			output("`7The salesman reaches into one of his deep pockets and pulls out a gem.");
			output("He hands the gem to you and and congratulates you on your wise purchase, then slinks off into the shadows.`n`n");
			$session['user']['gems']++;
			output("You receive a `%gem`7!");
			debuglog("got a gem from the shady salesman.");
			break;
		case 7:
		case 8:
			output("`7The salesman reaches into one of his deep pockets and pulls out a gold coin in a plastic case.");
			output("The salesman explains to you that this coin is very rare, and very old.");
			output("He then slinks off into the shadows as you examine the coin, which you angrily realize looks rather like every other gold coin you've ever seen.`n`n");
			$session['user']['gold']++;
			output("You receive `^1 gold`7...");
			debuglog("received 1 gold from the shady salesman.");
			break;
		case 9:
		case 10:
		case 11:
		case 12:
		case 13:
		case 14:
			output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
			output("He hands you the vial and explains that it is a salve that he got from Crazy Audrey herself, and a wise purchase.");
			output("He then slinks off into the shadows as you apply the salve to your toes.`n`n");
			output("You `@gain`7 a turn!");
			$session['user']['turns']++;
			break;
		case 15:
		case 16:
			output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
			output("He hands you the vial and explains that it is a salve that he got from Crazy Audrey herself, and a wise purchase.");
			output("He then slinks off into the shadows as you apply the salve to your toes.`n`n");
			output("Your toes soon smell as bad as Mireraband's!`n");
			if ($session['user']['turns']>0){
				output("You `\$lose`7 a turn!");
				$session['user']['turns']--;
			}
			break;
		case 17:
		case 18:
		case 19:
		case 20:
		case 21:
		case 22:
			output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
			output("He hands you the vial and explains that it is a healing potion, and a wise purchase.");
			output("He then slinks off into the shadows as you drink the potion.`n`n");
			output("`&You feel healthy!`7");
			$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] + (int)floor((int)$session['user']['maxhitpoints']/4);
			break;
		case 23:
		case 24:
			output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
			output("He hands you the vial and explains that it is a healing potion, and a wise purchase.");
			output("He then slinks off into the shadows as you drink the potion.`n`n");
			output("You feel `\$sick`7!");
			$session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] - (int)floor((int)$session['user']['maxhitpoints']/4));
			break;
		case 25:
		case 26:
		case 27:
		case 28:
		case 29:
		case 30:
			output("`7The salesman searches his deep pockets, then looking slightly embarrassed, he picks up a mug from the table behind him.");
			output("He says to you, \"`)You've purchased one of the best things there are around here, an ale from this very inn!`7\"");
			output("He hands you the mug and slinks off into the shadows as you drink it down.`n`n");
			list($drunk, $maxdrunk, $hasdrinks) = salesman_drunk();
			if ($drunk<$maxdrunk){
				output("You enjoy a cold ale!`n");
				if ($hasdrinks) set_module_pref("drunkeness",min(100,$drunk+33),"drinks");
				$add=e_rand(1,3);
				if ($add==1){
					$session['user']['turns']++;
					output("`&You feel vigorous!`7");
				}else{
					$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] + (int)round((int)$session['user']['maxhitpoints']/10);
					output("`&You feel healthy!`7");
				}
				output("`nYou feel buzzed!");
				apply_buff('buzz', array(
					"name"=>"`#Buzz",
					"rounds"=>10,
					"wearoff"=>"Your buzz fades.",
					"atkmod"=>1.25,
					"roundmsg"=>"You've got a nice buzz going.",
					"schema"=>"module-salesman",
					));
			}else{
				output("`7In your drunkenness, you spill the drink on yourself, completely missing your mouth.");
			}
			break;
		case 31:
		case 32:
			output("`7The salesman searches his deep pockets, then looking slightly embarrassed, he picks up a mug from the table behind him.");
			output("He says to you, \"`)You've purchased one of the best things there are around here, an ale from this very inn!`7\"");
			output("He hands you the mug and slinks off into the shadows as you start to drink it down.`n`n");
			list($drunk, $maxdrunk, $hasdrinks) = salesman_drunk();
			if ($drunk<$maxdrunk){
				output("You make an ugly face, as it turned out to be one of Cedrick's beers, instead!`n");
				if ($hasdrinks) set_module_pref("drunkeness",min(100,$drunk+33),"drinks");
				$add=e_rand(1,3);
				if ($add==1 && (int)$session['user']['turns']>0){
					// 1.1.2 took the forest fight without looking, and a player with none left went below 0.
					$session['user']['turns']--;
					output("You feel `\$sluggish`7!");
				}else{
					$session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] - (int)round((int)$session['user']['maxhitpoints']/20));
					output("You feel `\$sick`7!");
				}
				output("`nYou feel tipsy!");
				apply_buff('buzz', array(
					"name"=>"`#Tipsiness",
					"rounds"=>10,
					"wearoff"=>"Your head clears up.",
					"defmod"=>.95,
					"roundmsg"=>"You are feeling rather tipsy.",
					"schema"=>"module-salesman",
					));
			}else{
				output("`7In your drunkenness, you spill the drink on yourself, completely missing your mouth.");
			}
			break;
		case 33:
		case 34:
		case 35:
			output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
			output("He hands you the vial, and explains that it is one of Cedrick's magic vitality potions, and a wise purchase.");
			output("He then slinks off into the shadows as you drink the potion.`n`n");
			$hptype = salesman_hptype();
			$hp = salesman_potion("vitalgain");
			output("Your hitpoints have been `b%s`b `@increased`7 by %s!",
					$hptype, $hp);

			$session['user']['maxhitpoints'] = (int)$session['user']['maxhitpoints'] + $hp;
			$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] + $hp;
			set_module_pref("extrahps", (int)get_module_pref("extrahps","salesman") + $hp, "salesman");
			break;
		case 36:
			if ($session['user']['maxhitpoints']>$session['user']['level']*10){
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial, and explains that it is one of Cedrick's magic vitality potions, and a wise purchase.");
				output("He then slinks off into the shadows as you drink the potion.`n`n");
				output("You cough and choke as the potion seems to go down all wrong.`n");
				$hptype = salesman_hptype();
				// Never below the hitpoints the player's level gives.
				$hp = min(salesman_potion("vitalgain"), (int)$session['user']['maxhitpoints'] - (int)$session['user']['level']*10);

				output("Your hitpoints have been `b%s`b `\$decreased`7 by %s!", $hptype, $hp);
				$session['user']['maxhitpoints'] = (int)$session['user']['maxhitpoints'] - $hp;
				set_module_pref("extrahps", (int)get_module_pref("extrahps","salesman") - $hp, "salesman");
				if ($session['user']['hitpoints']>$hp+1){
					$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] - $hp;
				}else{
					$session['user']['hitpoints']=1;
				}
			}else{
				output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
				output("He hands you the vial and explains that it is a healing potion, and a wise purchase.");
				output("He then slinks off into the shadows as you drink the potion.`n`n");
				output("You feel `\$sick`7!");
				$session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] - (int)floor((int)$session['user']['maxhitpoints']/4));
			}
			break;
		case 37:
		case 38:
		case 39:
			output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
			output("He hands you the vial, and explains that it is one of Cedrick's magic charm potions, and a wise purchase.");
			output("He then slinks off into the shadows as you drink the potion.`n`n");
			output("`&You feel charming!`7");
			$session['user']['charm'] = (int)$session['user']['charm'] + salesman_potion("charmgain");
			break;
		case 40:
			output("`7The salesman reaches into one of his deep pockets and pulls out a vial.");
			output("He hands you the vial, and explains that it is one of Cedrick's magic charm potions, and a wise purchase.");
			output("He then slinks off into the shadows as you drink the potion.`n`n");
			output("You cough and choke as the potion seems to go down all wrong.`n");
			$ch = salesman_potion("charmgain");
			output("You feel less charming!");
			$session['user']['charm'] = max(0, (int)$session['user']['charm'] - $ch);
			break;
		case 41:
		case 42:
		case 43:
			if (!is_module_active("wayofthehero") || (int)get_module_pref("weaponlevel", "wayofthehero") == 0) {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your weapon, and a wise purchase.");
				output("He then slinks off into the shadows with your current weapon, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['weapon']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['weapon']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					if (salesman_fits($session['user']['weapon'])) {
						$session['user']['weapon'] = $session['user']['weapon']." +1";
						$session['user']['weapondmg']++;
						$session['user']['attack']++;
						$session['user']['weaponvalue'] = (int)round($session['user']['weaponvalue']*1.33);
					}
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);
				}elseif ($previously_upgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['weapon']);
				}else{
					$session['user']['weaponvalue'] = (int)round($session['user']['weaponvalue']*1.33);
					$session['user']['weapon'] =
						str_replace(" -1","",$session['user']['weapon']);
					$session['user']['weapondmg']++;
					$session['user']['attack']++;
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);
				}
			} else {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He then slinks off into the shadows, leaving you alone with this box.");
				output("Upon opening it you discover it is empty.`n`n");
			}
			break;
		case 44:
			if (!is_module_active("wayofthehero") || (int)get_module_pref("weaponlevel", "wayofthehero") == 0) {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your weapon, and a wise purchase.");
				output("He then slinks off into the shadows with your current weapon, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['weapon']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['weapon']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					if (salesman_fits($session['user']['weapon'])) {
						$session['user']['weapon'] = $session['user']['weapon']." -1";
						$session['user']['weapondmg']--;
						$session['user']['attack'] = max(0, (int)$session['user']['attack'] - 1);
						$session['user']['weaponvalue'] = (int)round($session['user']['weaponvalue']*.75);
					}
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);
				}elseif ($previously_downgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['weapon']);
				}else{
					$session['user']['weaponvalue'] = (int)round($session['user']['weaponvalue']*.75);
					$session['user']['weapon'] =
						str_replace(" +1","",$session['user']['weapon']);
					$session['user']['weapondmg']--;
					$session['user']['attack'] = max(0, (int)$session['user']['attack'] - 1);
					output("You find a `&%s`7 in the box!", $session['user']['weapon']);
				}
			} else {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He then slinks off into the shadows, leaving you alone with this box.");
				output("Upon opening it you discover it is empty.`n`n");
			}
			break;
		case 45:
		case 46:
		case 47:
			if (!is_module_active("wayofthehero") || (int)get_module_pref("armourlevel", "wayofthehero") == 0) {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your armor, and a wise purchase.");
				output("He then slinks off into the shadows with your current armor, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['armor']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['armor']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					if (salesman_fits($session['user']['armor'])) {
						$session['user']['armor'] = $session['user']['armor']." +1";
						$session['user']['armordef']++;
						$session['user']['defense']++;
						$session['user']['armorvalue'] = (int)round($session['user']['armorvalue']*1.33);
					}
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}elseif ($previously_upgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['armor']);
				}else{
					$session['user']['armorvalue'] = (int)round($session['user']['armorvalue']*1.33);
					$session['user']['armor'] =
						str_replace(" -1","",$session['user']['armor']);
					$session['user']['armordef']++;
					$session['user']['defense']++;
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}
			} else {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He then slinks off into the shadows, leaving you alone with this box.");
				output("Upon opening it you discover it is empty.`n`n");
			}
			break;
		case 48:
			if (!is_module_active("wayofthehero") || (int)get_module_pref("armourlevel", "wayofthehero") == 0) {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He hands you the box and explains that it is an upgraded version of your armor, and a wise purchase.");
				output("He then slinks off into the shadows with your current armor, as you open the box.`n`n");
				$previously_upgraded =
				strpos($session['user']['armor']," +1")!==false ? true : false;
				$previously_downgraded =
				strpos($session['user']['armor']," -1")!==false ? true : false;
				if (!$previously_upgraded && !$previously_downgraded){
					if (salesman_fits($session['user']['armor'])) {
						$session['user']['armor'] = $session['user']['armor']." -1";
						$session['user']['armordef']--;
						$session['user']['defense'] = max(0, (int)$session['user']['defense'] - 1);
						$session['user']['armorvalue'] = (int)round($session['user']['armorvalue']*.75);
					}
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}elseif ($previously_downgraded){
					output("You find another `&%s`7 in the box, just like you had.", $session['user']['armor']);
				}else{
					$session['user']['armorvalue'] = (int)round($session['user']['armorvalue']*.75);
					$session['user']['armor'] =
						str_replace(" +1","",$session['user']['armor']);
					$session['user']['armordef']--;
					$session['user']['defense'] = max(0, (int)$session['user']['defense'] - 1);
					output("You find a `&%s`7 in the box!", $session['user']['armor']);
				}
			} else {
				output("`7The salesman reaches into one of his deep pockets and pulls out a very large box.");
				output("He then slinks off into the shadows, leaving you alone with this box.");
				output("Upon opening it you discover it is empty.`n`n");
			}
			break;
		case 49:
		case 50:
			output("`7The salesman reaches into one of his deep pockets and pulls out a gold coin in a plastic case.");
			output("The salesman explains to you that this coin is very rare, and very old.");
			output("He then slinks off into the shadows as you examine the coin, which you look at skeptically, before realizing it really is very rare and very old.`n`n");
			set_module_pref("hascoin",1,"salesman");
			output("You put the rare gold coin into a hidden pocket, and hope you don't forget it is there.");
			output("`n`nYou turn around and head back to the inn.");
			break;
		}
	}else{
		set_module_pref("seentoday",1,"salesman");
		output("`n`7While passing through the inn, a shady figure in a black trenchcoat and fedora catches your eye and motions you over into his dark corner.");
		output("You cautiously approach the man, wondering what he could want with you.");
		output("Once you are close by he finally speaks, \"`)Greetings, adventurer.");
		output("You look like you could use a break, and I am just the person to give you such a break.");
		output("For the pittance of only `^%s`) gold, I can offer you something that will be a great asset to you on your travels.", $cost);
		output("Bear in mind, I don't offer my services to just anyone, so you're very lucky.");
		output("Although, you will have to decide quickly, as I am quite busy.`7\"");
		output("He stands there with his hands in his deep pockets, awaiting your decision.`n`n");
		output("You ponder the shady salesman's pitch carefully, wondering how useful this mystery item might actually be, somewhat doubting that the salesman was fully honest.");
		addnav(array("Accept the Salesman's Offer (`^%s`0 gold)", $cost), $from."op=accept");
		addnav("Pass on the Salesman's Offer",$from."op=pass");
	}
}

function salesman_run(){
}
