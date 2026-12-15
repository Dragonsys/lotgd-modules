<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// a bluff dragon fight
// not translator ready

function blufffight_getmoduleinfo(){
	$info = array(
		"name"=>"Bluff Fight",
		"category"=>"Forest Specials",
		"author"=>"Keith, debugged by DaveS<br>Converted by Eric Baugh",
		"version"=>"1.0.2",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/blufffight/blufffight.zip",
		"settings"=>array(
			"Bluff Fight Settings,title",
			"chancetofight"=>"Percent Chance to Fight Dragon,int|50",
			"maxgold"=>"Max gold*level*((dragonkills+1)*0.5)  for trying to fight,int|500",
			"mingold"=>"Min gold*level*((dragonkills+1)*0.5)  for trying to fight,int|100",
			"maxgems"=>"Max gems*level*(dragonkills+1)  for trying to fight,int|2",
			"mingems"=>"Min gems*level*(dragonkills+1)  for trying to fight,int|1",
			"stolemaxgold"=>"Max gold*level  for trying to grab,int|20",
			"stolemingold"=>"Min gold*level  for trying to grab,int|5",
		),
		"prefs"=>array(
			"Bluff Fight - User Preferences,title",
			// The forest encounter id of the costumed dragon fight this player was handed (empty when none).
			"encounter"=>"Bluff fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function blufffight_install(){
	module_addeventhook("forest","return 100;");
	// The fight runs on the forest's own combat route; these hooks add the module's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("newday");
	module_addhook("creatureportrait");
	return true;
}

function blufffight_uninstall(){
	return true;
}

/**
 * Hands the costumed dragon to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function blufffight_startfight(array $enemy): bool {
	global $session;
	require_once("lib/forest_combat.php");
	// The event ends here: the forest's combat route refuses to run while an event is pending.
	$session['user']['specialinc'] = "";
	try {
		// The forest's own entry check: signed in, alive, hitpoints above 0, no event, no stored fight.
		resurrection_forest_state(true);
	} catch (DomainException $e) {
		return false;
	}
	$enemy += array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturegold"=>0,
		"creatureexp"=>0,
		"diddamage"=>0,
		"playerstarthp"=>(int)$session['user']['hitpoints'],
	);
	$enemy['creaturehealth'] = max(1, (int)$enemy['creaturehealth']);
	$enemy['creaturemaxhealth'] = $enemy['creaturehealth'];
	$encounter = bin2hex(random_bytes(16));
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($enemy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>"This was not a fight you went looking for, so it earns no extra turn.",
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "blufffight");
	return true;
}

/** Whether the battle that just ended is the fight this module handed to the forest. */
function blufffight_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "blufffight");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the costumed dragon was beaten (the gem roll follows the victory hook). */
function blufffight_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function blufffight_dohook($hookname,$args){
	global $session;
	switch ($hookname){
	case "battle-victory":
		if (!blufffight_isours($args)) break;
		clear_module_pref("encounter", "blufffight");
		blufffight_won(true);
		output("`n`n");
		output("`QJust as you are about to make the final blow, the dragon starts to speak!!`n`n `2'Please don't kill me I'm not really the `@Green Dragon`2!!'`n`n ");
		output("`QYou hesitate, reflecting that this is the first time you've heard a dragon beg for mercy.`n`n");
		output("While you think on this, a man steps out of the skin of the `@Green Dragon`Q.  You look stunned for a moment.  Then you realize what really happened.`n`n");
		output("`2'See,'`Q he says, `2'I use this costume to scare travelers and warriors into giving me their gold. ");
		output("Here, help yourself to my treasure.'`n`n");
		$maxgold = (int)get_module_setting("maxgold","blufffight") * $session['user']['level'] * (($session['user']['dragonkills']+1)*0.5);
		$mingold = (int)get_module_setting("mingold","blufffight") * $session['user']['level'] * (($session['user']['dragonkills']+1)*0.5);
		$maxgems = (int)get_module_setting("maxgems","blufffight") * $session['user']['level'] * ($session['user']['dragonkills']+1);
		$mingems = (int)get_module_setting("mingems","blufffight") * $session['user']['level'] * ($session['user']['dragonkills']+1);
		$gold = (int)e_rand($mingold, $maxgold);
		$gems = (int)e_rand($mingems, $maxgems);
		$session['user']['gold'] = $session['user']['gold'] + $gold;
		$session['user']['gems'] = $session['user']['gems'] + $gems;
		output("`QYou fill your pockets with `^%s gold`Q and `5%s ",$gold,$gems);
		output("gems `Qand thank the man as you leave.`n`n");
		addnews("%s `2defeated the man posing as the `@Green Dragon`2 in the forest!!!",$session['user']['name']);
		break;
	case "battle-defeat":
		if (!blufffight_isours($args)) break;
		clear_module_pref("encounter", "blufffight");
		break;
	case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (blufffight_won()) {
			blufffight_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// The battle screen's card: the costumed dragon has no portrait of its own; show the dragon fallback while
		// its fight is this player's (cosmetic only). The fight page's GET has no battle options, so its type is ''.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "blufffight");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'dragon';
		}
		break;
	case "newday":
		// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "blufffight");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "blufffight");
		}
		break;
	}
	return $args;
}

function blufffight_runevent($type){
	global $session;
	$session['user']['specialinc'] = "module:blufffight";
	$op = httpget('op');
	if ($op == "" || $op == "search"){
			output("`QAs you are walking through the forest you come up to a rock cliff, at the top you can see what looks like a thief's lair. ");
			output("You know there must be a fortune at the top but should you climb up to see?");
			addnav("Climb to Cave", "forest.php?op=climb");
			addnav("Return to the Forest", "forest.php?op=leave");
	}
	if ($op == "climb"){
			output("`QYou hurriedly climb up to it imagining what treasures you will find, but when you get to the cave you find that you were horribly wrong. ");
			output("There’s a fortune in the cave, but also the `@Green Dragon `Qherself!!!!`n`n…but she hasn't notice you yet. ");
			output("So you are about to turn and run as fast as can away from this place, but you don't want to leave all that treasure just lying there. ");
			output("You think you might be able to grab some of it without the dragon noticing you or you could rid the land of the dragon now and forever. ");
			addnav("Fight", "forest.php?op=fight");
			addnav("Grab and Run", "forest.php?op=grab");
			addnav("RUN", "forest.php?op=run");
	}
	if ($op == "fight"){
		$real = e_rand(1,100);
		if ($real >=(int)get_module_setting("chancetofight")){
			output("`QYou charge in, %s drawn, ready to kill the dreadful creature... ", $session['user']['weapon']);
			output("But suddenly he start begging for mercy, and he starts feeling around on his belly. ");
			output("You look at him puzzled, not knowing what to do, you stand and watch him. ");
			output("After a second he unzips himself and you watch amazed as a tall scrawny man steps out of a dragon costume.`n  ");
			output("He explains that he had been scaring hunters and taking gold and gems, most of the time they were so scared that wouldn't be any trouble. ");
			output("He is impressed at you bravery and tells you to help yourself to his treasure; you'll need it to help defeat the `@Green Dragon`Q.`n`n`n");
			//calculate how much gold and gems to get
			$maxgold = (int)get_module_setting("maxgold") * $session['user']['level'] * (($session['user']['dragonkills']+1)*0.5);
			$mingold = (int)get_module_setting("mingold") * $session['user']['level'] * (($session['user']['dragonkills']+1)*0.5);
			$maxgems = (int)get_module_setting("maxgems") * $session['user']['level'] * ($session['user']['dragonkills']+1);
			$mingems = (int)get_module_setting("mingems") * $session['user']['level'] * ($session['user']['dragonkills']+1);
			$gold = (int)e_rand($mingold, $maxgold);
			$gems = (int)e_rand($mingems, $maxgems);
			$session['user']['gold'] = $session['user']['gold'] + $gold;
			$session['user']['gems'] = $session['user']['gems'] + $gems;
			output("You fill your pockets with %s gold and %s ",$gold,$gems);
			output("gems and thank the man as you leave.");
			$session['user']['specialinc']="";
			addnav("Return to the Forest", "forest.php?php");
		}else{
			$op="fight1";
		}
	}
	if ($op == "grab"){
		//calculate how much gold and gems to get
		$maxgold = (int)get_module_setting("stolemaxgold") * $session['user']['level'];
		$mingold = (int)get_module_setting("stolemingold") * $session['user']['level'];
		$gold = (int)e_rand($mingold,$maxgold);
		$damage = (int)e_rand(1, $session['user']['hitpoints']);

		output("`QYou run and as fast as you can start stuffing your pockets with the treasure. ");
		output("Before you can do anything a huge tail sweeps you out of the cave and off the edge of the cliff. ");
		output("The landing hurts %s points and you loose all but %s pieces to the treasure on your way down.", $damage, $gold);
		$session['user']['hitpoints']=$session['user']['hitpoints']-$damage;
		$session['user']['gold']=$gold;
		$session['user']['specialinc']="";
		addnav("Return to the Forest", "forest.php?php");
	}
	if ($op == "run"){
		output("`QYou run as fast as you can from that terrible creature.");
		$session['user']['specialinc']="";
		addnav("Return to the Forest", "forest.php?php");
	}
	if ($op == "leave"){
		output("`Qnot wanting to risk a run in with thieves you calmly walk back in to the forest, think about what might have been up there");
		$session['user']['specialinc']="";
		addnav("Return to the Forest", "forest.php?php");
	}

	if ($op=="fight1"){
		// The fight is handed to the forest (README, "Changes"); the original ran its first round here.
		if (!blufffight_startfight(array(
			"creaturename"=>"`@The Green Dragon",
			"creaturelevel"=>18,
			"creatureweapon"=>"Great Flaming Maw",
			"creatureattack"=>(int)($session['user']['attack']*2),
			// The original wrote "creaturedefence" from the non-existent $session['user']['defence'] (README).
			"creaturedefense"=>(int)round($session['user']['defense']*1.5),
			"creaturehealth"=>(int)($session['user']['maxhitpoints']*3),
			"creaturewin"=>"`&You have been slain by `@The Green Dragon`&!!!",
		))) {
			// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
			output("`QThe dragon shifts in its sleep, and you think better of it and scramble back down the cliff.");
			addnav("Return to the Forest", "forest.php");
			return;
		}
		output("`QYou charge in, %s drawn, ready to kill the dreadful creature... and the `@Green Dragon`Q rears up to meet you!", $session['user']['weapon']);
		addnav("Fight the Green Dragon", "forest.php?op=fight");
	}
}

function blufffight_fight(){
	$op = httpget("op");
	global $session;


}

function blufffight_run(){
}
