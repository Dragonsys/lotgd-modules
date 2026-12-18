<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function miniboss_getmoduleinfo(){
	$info = array(
		"name"=>"Mini Bosses",
		"version"=>"6.1.0",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/miniboss/miniboss.zip",
		"settings"=>array(
			"Mini Bosses - Settings,title",
			"level"=>"What level does the  player encounter the Mini Boss?,int|10",
			"On Resurrection a defeat costs the forest's experience loss (Game Settings); the experience percentages below are not used,note",
			"1st MiniBoss,title",
			"monster1"=>"What type of monster is the 1st MiniBoss?,text|Werewolf",
			"weapon1"=>"What is the monster's weapon?,text|his Deadly Claws",
			"exp1"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|6",
			"hp1"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.0",
			"att1"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.0",
			"def1"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.0",
			"2nd MiniBoss,title",
			"monster2"=>"What type of monster is the 2nd MiniBoss?,text|Centaur",
			"weapon2"=>"What is the monster's weapon?,text|his Crushing Hooves",
			"exp2"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|7",
			"hp2"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.1",
			"att2"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.1",
			"def2"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.1",
			"3rd MiniBoss,title",
			"monster3"=>"What type of monster is the 3rd MiniBoss?,text|Unicorn",
			"weapon3"=>"What is the monster's weapon?,text|her Unicorn Horn",
			"exp3"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|8",
			"hp3"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.2",
			"att3"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.1",
			"def3"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.1",
			"4th MiniBoss,title",
			"monster4"=>"What type of monster is the 4th MiniBoss?,text|Cyclops",
			"weapon4"=>"What is the monster's weapon?,text|a Huge Boulder",
			"exp4"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|9",
			"hp4"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.2",
			"att4"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.2",
			"def4"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.2",
			"5th MiniBoss,title",
			"monster5"=>"What type of monster is the 5th MiniBoss?,text|Golem",
			"weapon5"=>"What is the monster's weapon?,text|its Deadly Fists",
			"exp5"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|10",
			"hp5"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.3",
			"att5"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.0",
			"def5"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.3",
			"6th MiniBoss,title",
			"monster6"=>"What type of monster is the 6th MiniBoss?,text|Troll",
			"weapon6"=>"What is the monster's weapon?,text|her Fetid Claws",
			"exp6"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|11",
			"hp6"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.4",
			// The original's default (.9) is below its own range (1.0); the range now starts at 0.5 so it can be saved.
			"att6"=>"Multiplier for MiniBoss attack:,floatrange,0.5,2.5,0.1|0.9",
			"def6"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.2",
			"7th MiniBoss,title",
			"monster7"=>"What type of monster is the 7th MiniBoss?,text|Giant",
			"weapon7"=>"What is the monster's weapon?,text|a Huge Boulder",
			"exp7"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|12",
			"hp7"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.3",
			"att7"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.3",
			"def7"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.3",
			"8th MiniBoss,title",
			"monster8"=>"What type of monster is the 8th MiniBoss?,text|Vampire",
			"weapon8"=>"What is the monster's weapon?,text|his Piercing Fangs",
			"exp8"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|13",
			"hp8"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.4",
			"att8"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.4",
			"def8"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.1",
			"9th MiniBoss,title",
			"monster9"=>"What type of monster is the 9th MiniBoss?,text|Titan",
			"weapon9"=>"What is the monster's weapon?,text|Huge Sword",
			"exp9"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|14",
			"hp9"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.3",
			"att9"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.5",
			"def9"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.1",
			"10th MiniBoss,title",
			"monster10"=>"What type of monster is the 10th MiniBoss?,text|Flying Drake",
			"weapon10"=>"What is the monster's weapon?,text|Flaming Breath",
			"exp10"=>"Percentage of experience lost if defeated by MiniBoss (not used on Resurrection):,range,0,100,1|15",
			"hp10"=>"Multiplier for MiniBoss hitpoints:,floatrange,1.0,3.5,0.1|1.4",
			"att10"=>"Multiplier for MiniBoss attack:,floatrange,1.0,2.5,0.1|1.4",
			"def10"=>"Multiplier for MiniBoss defense:,floatrange,1.0,2.5,0.1|1.4",
		),
		"prefs"=>array(
			"Mini Bosses - Preferences,title",
			"miniboss"=>"Has player defeated the Mini Boss this DK?,enum,0,No,1,Yes,2,Lost|0",
			"encounter"=>"Mini Boss fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function miniboss_install(){
	module_addhook("forest");
	module_addhook("village");
	module_addhook("newday");
	module_addhook("dragonkill");
	// The boss fight runs on the forest's own combat route; these hooks add the boss's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	module_addhook("scene");
	return true;
}
function miniboss_uninstall(){
	return true;
}

/** This dragon kill's boss: array(settings number 1-10, coloured prefix, monster name). */
function miniboss_boss(){
	global $session;
	$dks=(int)$session['user']['dragonkills'];
	$type=(int)ceil($dks/10);
	if ($dks==0) $type=1;
	elseif ($type>10) $type=10;
	$num=$dks%10;
	$prefix=array("`\$Fire","`QOrange","`^Yellow","`6Gold","`2Green","`@Forest","`#Ocean","`3Sky","`&Snow","`)Death");
	return array($type, $prefix[$num], (string)get_module_setting("monster".$type,"miniboss"));
}

/** Whether training and the Green Dragon are blocked: until the boss is beaten (also after a loss, until it is). */
function miniboss_blocks(){
	global $session;
	return (int)$session['user']['level']>=(int)get_module_setting("level","miniboss") && (int)get_module_pref("miniboss","miniboss")!=1;
}

/** Whether the player may seek the boss now (not after a loss on the same game day). */
function miniboss_offered(){
	global $session;
	return (int)$session['user']['level']>=(int)get_module_setting("level","miniboss") && (int)get_module_pref("miniboss","miniboss")==0;
}

/** Hand the boss fight to the forest. False (nothing stored) when the forest would not start one now. */
function miniboss_startfight(array $enemy, $denyflawless = false): bool {
	global $session;
	require_once("lib/forest_combat.php");
	$session['user']['specialinc'] = "";
	try { resurrection_forest_state(true); } catch (DomainException $e) { return false; }
	$enemy += array("creatureid"=>2147483647, "creaturegold"=>0, "creatureexp"=>0, "diddamage"=>0,
		"playerstarthp"=>(int)$session['user']['hitpoints']);
	$enemy['creaturehealth'] = max(1, (int)$enemy['creaturehealth']);
	$enemy['creaturemaxhealth'] = $enemy['creaturehealth'];
	$encounter = bin2hex(random_bytes(16));
	$options = array("type"=>"forest", "encounter"=>$encounter);
	if ($denyflawless !== false) $options['denyflawless'] = $denyflawless;
	$session['user']['badguy'] = createstring(array("enemies"=>array($enemy), "options"=>$options));
	try { resurrection_forest_state(); }
	catch (DomainException $e) { $session['user']['badguy'] = ""; return false; }
	set_module_pref("encounter", $encounter, "miniboss");
	return true;
}

/** In battle-victory / battle-defeat: is this the boss fight miniboss handed over? */
function miniboss_isours(array $args): bool {
	global $options;
	$id = (string)get_module_pref("encounter", "miniboss");
	return ($args['type'] ?? '') === 'forest' && $id !== '' && is_array($options) && ($options['encounter'] ?? '') === $id;
}

/** True once this request has won the boss fight (the forest's gem roll comes after battle-victory). */
function miniboss_justwon(bool $set = false): bool {
	static $won = false;
	if ($set) $won = true;
	return $won;
}

function miniboss_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'miniboss') {
				$args['file'] = 'assets/miniboss/scene.webp';
				$args['alt'] = translate_inline("Training: Mini Bosses");
			}
			break;
		case "village":
			$level = (int)$session['user']['level'];
			$dks = (int)$session['user']['dragonkills'];
			$expreqd = exp_for_next_level($level, $dks);
			if (miniboss_offered() && (int)$session['user']['experience']>$expreqd && $session['user']['alive'] &&
				(int)$session['user']['hitpoints']>0 && (string)$session['user']['badguy']==='' && (string)$session['user']['specialinc']===''){
				redirect("runmodule.php?module=miniboss&op=forcedfight");
			}
			// Without the Cities module every village is the player's home.
			$home = !is_module_active("cities") || $session['user']['location']==get_module_pref("homecity","cities");
			if (miniboss_blocks() && $level<15){
				blocknav("train.php");
				if ($home){
					tlschema($args['schemas']['fightnav'] ?? false);
					addnav($args['fightnav'] ?? "Fight");
					tlschema();
					addnav("Bluspring's Warrior Training","runmodule.php?module=miniboss&op=traintoboss");
				}
			}
		break;
		case "dragonkill":
			set_module_pref("miniboss",0,"miniboss");
		break;
		case "forest":
			if (miniboss_blocks()){
				if (miniboss_offered()) {
					list($type, $color, $name) = miniboss_boss();
					addnav(array("Seek the %s %s",$color,$name),"runmodule.php?module=miniboss&op=enter");
				}
				blocknav("forest.php?op=dragon",false);
			}
		break;
		case "newday":
			if ((int)get_module_pref("miniboss","miniboss")==2) set_module_pref("miniboss",0,"miniboss");
			$id = (string)get_module_pref("encounter","miniboss");
			if ($id !== '' && !str_contains((string)$session['user']['badguy'], $id)) clear_module_pref("encounter","miniboss");
		break;
		case "battle-victory":
			if (!miniboss_isours($args)) break;
			clear_module_pref("encounter","miniboss");
			miniboss_justwon(true);
			set_module_pref("miniboss",1,"miniboss");
			list($type, $color, $name) = miniboss_boss();
			addnews("%s `@ has proven great strength and valor by ridding the kingdom of a %s`@. Hazzah!",$session['user']['name'],$args['creaturename'] ?? '');
			output("`n`#You've killed the %s`#!!`n",$args['creaturename'] ?? '');
			// The original's "finish" page, paid here: the forest pays no experience for the boss (creatureexp 0).
			$expmultiply = (int)e_rand(7,10);
			$expbonus=(int)$session['user']['dragonkills']*4;
			$expgain =((int)$session['user']['level']*$expmultiply+$expbonus);
			$session['user']['experience']=(int)$session['user']['experience']+$expgain;
			output("`n`b`c%s %s Defeated!`c`b",$color,$name);
			output("`n`%Congratulations! You have helped the kingdom by destroying the %s %s`%.",$color,$name);
			output("`n`nYou gain `^%s`% experience.`0`n",$expgain);
		break;
		case "battle-defeat":
			if (!miniboss_isours($args)) break;
			clear_module_pref("encounter","miniboss");
			set_module_pref("miniboss",2,"miniboss");
		break;
		case "alter-gemchance":
			// The original's win found no forest gem.
			if (miniboss_justwon()) $args['chance'] = 2147483647;
		break;
		case "creatureportrait":
			$creature = $args['creature'] ?? array();
			// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
			// carry this module's encounter id too, as the newday hook checks.
			$encounter = (string)get_module_pref("encounter", "miniboss");
			if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
				(string)($creature['creatureid'] ?? '') === '2147483647' &&
				$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
				$args['type'] = 'monster';
			}
		break;
	}
	return $args;
}
function miniboss_run(){
	 include(__DIR__ . "/miniboss/miniboss.php");
}
