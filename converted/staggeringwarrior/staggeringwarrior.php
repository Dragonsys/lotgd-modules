<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**************
Name: Staggering Warrior
Author: Eth - ethstavern(at)gmail(dot)com
Version: 1.0
Release Date: 03-03-2005
About: Encounter a long dead warrior in the forest
	   for various results.
Translation compatible.
*****************/

function staggeringwarrior_getmoduleinfo(){
	$info = array(
		"name"=>"Staggering Warrior",
		"version"=>"2.0.2",
		"author"=>"Eth<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/staggeringwarrior/staggeringwarrior.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Eth/",
		"settings"=>array(
			"Forest Spook - Main,title",
			"spookchance"=>"Chance of encountering warrior?,range,0,100,5|50",
			"spookencounter"=>"Encounter once per day or dragonkill?,enum,0,Newday,1,Dragon Kill|0"
		),
		"prefs"=>array(
			"seenspook"=>"Encountered warrior yet?,bool|0",
			// The forest encounter id of the fight this player was handed (empty when none).
			"encounter"=>"Fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}
function staggeringwarrior_install(){
	module_addhook("dragonkill");
	// Resurrection accepts only a plain event chance. 1.1.2 called staggeringwarrior_test(); the collect-events hook
	// below now gives the event that same chance on every draw.
	module_addeventhook("forest", "return 50;");
	module_addhook("newday");
	module_addhook("collect-events");
	// The fight runs on the forest's own combat route; these hooks add the warrior's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	return true;
}
function staggeringwarrior_uninstall(){
	return true;
}
function staggeringwarrior_test(){
	global $session;
	$chance = (int)get_module_setting("spookchance","staggeringwarrior");
	if ((int)get_module_pref("seenspook","staggeringwarrior") == 1) return 0;
	return $chance;
}

/** Hand the fight to the forest. False (nothing stored) when the forest would not start one now. */
function staggeringwarrior_startfight(): bool {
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
	//he's tough
	$health = max(1, (int)$session['user']['maxhitpoints']);
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`3Undead Warrior"),
		"creaturelevel"=>max(1, (int)$session['user']['level']),
		"creatureweapon"=>translate_inline("`6a Rusty Long Sword"),
		"creatureattack"=>(int)$session['user']['attack'],
		"creaturedefense"=>(int)$session['user']['defense'],
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		// The forest pays creatureexp exactly: the warrior has the player's level.
		"creatureexp"=>(int)round($session['user']['level']*23, 0),
		// The original's gold is fixed and paid by the victory hook.
		"creaturegold"=>0,
		"creaturewin"=>translate_inline("`3You let loose a pained cry as the undead warrior thrusts his sword into your chest. Collapsing to the ground, your life quickly fading away, you suddenly wish you had simply ignored the thing altogether."),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>translate_inline("Shattering an undead warrior earns you no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "staggeringwarrior");
	return true;
}

/** Whether the battle that just ended is the fight this module handed to the forest. */
function staggeringwarrior_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "staggeringwarrior");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the fight was won (the gem roll follows the victory hook). */
function staggeringwarrior_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function staggeringwarrior_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "dragonkill":
		if ((int)get_module_setting("spookencounter","staggeringwarrior") == 1){
		set_module_pref("seenspook",0,"staggeringwarrior");
		}
		break;
		case "newday":
		if ((int)get_module_setting("spookencounter","staggeringwarrior") == 0){
		set_module_pref("seenspook",0,"staggeringwarrior");
		}
		// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "staggeringwarrior");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "staggeringwarrior");
		}
		break;
		case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'staggeringwarrior' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, staggeringwarrior_test()));
				$changed = true;
			}
		}
		if ($changed) {
			$sum = 0;
			foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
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
		case "battle-victory":
		if (!staggeringwarrior_isours($args)) break;
		clear_module_pref("encounter", "staggeringwarrior");
		staggeringwarrior_won(true);
		$goldreward = (int)$session['user']['level']*45;
		$gemreward = e_rand(1,3);
		output("`n");
		output("`3With one final blow from your %s`3, the undead warrior's bones shatter and it collapses to the ground in a dusty heap.`n`n", $session['user']['weapon']);
		output("`3Searching the remains afterwards, you discover a tattered old coin purse containing `^%s gold `3and", $goldreward);
		if ($gemreward == 1){ output(" a `%glittering gemstone`2.`n`n", $gemreward);
		}else{ output(" `%%s gems`2.`n`n",$gemreward); }
		$session['user']['gold']+=$goldreward;
		$session['user']['gems']+=$gemreward;
		// The experience (level x 23) is the warrior's creatureexp, paid by the forest after this hook.
		set_module_pref("seenspook",1,"staggeringwarrior");
		addnews("`3%s `2defeated an `3undead warrior `2in the forest today!", $session['user']['name']);
		break;
		case "battle-defeat":
		if (!staggeringwarrior_isours($args)) break;
		clear_module_pref("encounter", "staggeringwarrior");
		// The death, gold and experience loss and the news line are the forest's.
		set_module_pref("seenspook",1,"staggeringwarrior");
		break;
		case "alter-gemchance":
		// The original's win paid its own gems and no forest gem; 1 in 2147483647 is the nearest the forest's roll
		// allows to "never".
		if (staggeringwarrior_won()) {
			staggeringwarrior_won(false);
			$args['chance'] = 2147483647;
		}
		break;
		case "creatureportrait":
		// The battle card: the warrior has no portrait of his own; show the undead fallback while his fight is this
		// player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "staggeringwarrior");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'undead';
		}
		break;
	}
	return $args;
}
function staggeringwarrior_runevent($type){
	global $session;
	$op = (string)httpget('op');
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:staggeringwarrior";
	output("`n");
	switch($type){
		case "forest":
		if ($op=="" || $op=="search") {
			output("`2Stopping to rest a moment under the shade of a nearby tree, you catch movement out of the corner of your eye.");
			output(" `2Turning to investigate, you see what looks like someone slowly staggering towards you through the thick underbrush.`n`n");
			output("`2The fellow seems to be having a difficult time moving, and you wonder if he is in need of your assistance.`n`n");
			addnav("Help Warrior",$from."op=help");
			addnav("Leave Instead",$from."op=leave");
		//MOVING ON...
		}else if ($op=="help"){
			if ($session['user']['weapon'] == "Fists"){
				output("Unclenching your fists, you move to aid the warrior.");
			}else{
				output("`2Stowing your %s`2, you move to aid the warrior.", $session['user']['weapon']);
			}
			output(" `2However, as you draw nearer, you notice something is amiss about his appearance.`n`n");
			output("`2His clothes are old and tattered, the weapon he grips is rusted and chipped, and there's something unusual about his gait.`n`n");
			addnav("Draw Closer", $from."op=closer");
			addnav("Leave Instead",$from."op=leave");
		}else if ($op=="closer"){
			output("`2Drawing closer, you suddenly stop in your tracks.");
			output(" `2A leering skeletal face looks up to you as you stare in horror at the remains of a long dead warrior slowly moving towards you.`n`n");
			//time for the fun part. The thing either collapses, fights you, or turns out to be someone else in disguise
			switch (e_rand(1,10)){
				//fight
				case 1:
				case 2:
				case 3:
				case 4:
				output("`3Turning to run, your ankle becomes caught in the thick undergrowth of the forest.");
				output(" `3Struggling to free yourself, you realize only too late the undead horror is nearly upon you!`n`n");
				output("`2You can try to escape or fight the thing before it strikes you down.`n`n");
				addnav("Fight",$from."op=fightspook");
				//i'm going to be nice and offer players the *chance* to escape
				addnav("Try to Escape",$from."op=escape");
				break;
				//collapse
				case 5:
				case 6:
				case 7:
				case 8:
				$rewardgold = (int)round($session['user']['level']*35);
				output("`3Suddenly however, a shudder runs through it's body and it falls forward to the ground.");
				output(" `3It convulses slightly for a moment, then is still.`n`n");
				output(" `3Carefully you move to investigate and discover whatever fell magic or spirit reanimated it's bones has now dissipated.`n`n");
				output("`2Bending down, you decide to search the remains for any treasures it might conceal.");
				//lets give the player something...
				if (e_rand(1,2)==1){
					if (e_rand(1,4)==1){
						output(" `2Fortune favors you, as you find a small coin purse containing `^%s gold`2 and a `%glittering gem`2.`n`n", $rewardgold);
						$session['user']['gold']+=$rewardgold;
						$session['user']['gems']++;
					}else{
					output(" `2Luck favors you and you find a small coin purse containing `^%s gold`2.`n`n", $rewardgold);
					$session['user']['gold']+=$rewardgold;
					}
				}else{
					output("`2Sifting through the remains, you find nothing of value.`n`n");
				}
				//kill the event
				$session['user']['specialinc'] = "";
				set_module_pref("seenspook",1,"staggeringwarrior");
				addnav("Back to Forest","forest.php");
				break;
				//and now something just for laughs
				case 9:
				case 10:
				$id = (int)$session['user']['acctid'];
				$sql = "SELECT acctid,name,sex FROM ".db_prefix("accounts")." WHERE alive=1 AND acctid<>? ORDER BY RAND() LIMIT 1";
				$result = db_query($sql, true, array($id));
				$row = db_fetch_assoc($result);
				output("`3Suddenly the undead warrior collapses to the ground in a heap and something from up in the trees falls shortly after.`n`n");
				output("`3Moving closer to examine the dropped object, you discover it's a wooden pallet with a series of wires attached to it.");
				if (is_array($row)) {
					$who = (string)$row['name'];
					$gender = translate_inline($row['sex']?"her":"his");
					$gender2 = translate_inline($row['sex']?"she":"he");
					output(" `3Standing there scratching your head in confusion, `@%s `3suddenly jumps down from a tree branch with a huge grin on %s face.`n`n", $who,$gender);
					output("`2\"Got you!\" %s says, and runs off into the woods.`n`n", $gender2);
					addnews("`3%s `2played a joke on %s `2in the forest today!", $who,$session['user']['name']);
				} else {
					// No other living player to blame: the prankster stays hidden and there is no news line.
					output(" `3Standing there scratching your head in confusion, you hear a muffled giggle from somewhere up in the branches, then the rustle of someone slipping away.`n`n");
				}
				output("`2What an odd joke to play you think, as you continue to scratch your head in confusion.`n`n");
				$session['user']['specialinc'] = "";
				addnav("Back to Forest","forest.php");
				set_module_pref("seenspook",1,"staggeringwarrior");
				break;
			}
		}else if ($op=="leave"){
			output("`2You decide it would be in your best interest to leave the struggling warrior behind.");
			output(" `2There was something about him that didn't seem quite right, you decide.`n`n");
			$session['user']['specialinc'] = "";
		}else if ($op=="escape"){
			if (e_rand(1,3)==1){
				output("`2You manage to free your ankle and escape to the forest only a mere instant before the undead horror's sword strikes the ground where you had been.`n`n");
				output("`2You consider yourself quite lucky today.`n`n");
				addnews("`3%s `2narrowly escaped from an `4undead horror `2in the forest today!", $session['user']['name']);
				set_module_pref("seenspook",1,"staggeringwarrior");
				// turns is an unsigned column.
				if ($session['user']['turns'] > 0) $session['user']['turns']--;
				$session['user']['specialinc'] = "";
			}else{
				output("`2You manage to free your ankle, but not in time to avoid the chance to escape the undead fiend that now stands before you.`n`n");
				output("`2You must stand and fight now!`n`n");
				addnav("Fight",$from."op=fightspook");
			}
		}else if ($op=="fightspook"){
			// The fight is handed to the forest: this page ends the event and links to the forest's fight page.
			if (!staggeringwarrior_startfight()) {
				// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
				output("`2Before it can strike, the undead warrior shudders, and its bones clatter to the ground in a heap.`n`n");
				addnav("Back to Forest","forest.php");
			} else {
				output("`3The undead warrior raises its rusty long sword.`n`n");
				addnav("Fight the Undead Warrior","forest.php?op=fight");
			}
		}else{
			// No other step: the event ends.
			$session['user']['specialinc'] = "";
		}
		break;
	}
}
function staggeringwarrior_run(){
}
