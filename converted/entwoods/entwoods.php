<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function entwoods_getmoduleinfo(){
	$info = array(
		"name"=>"Ent Grove",
		"version"=>"2.0.2",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/entwoods/entwoods.zip",
		"author"=>" John McNally,based on Trollbridge by`%Sneakabout`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",

		"settings"=>array(
			"likeelfs"=>"Does the Ent like elves?,bool|1",
			"hatetrolls"=>"Does the Ent attack trolls on sight?,bool|1",
			 "mindk"=>"How many DK's before a player encounters the Ent?,int|2",
		),
		"prefs"=>array(
			"Ent Grove - User Preferences,title",
			// The forest encounter id of the Ent fight this player was handed (empty when none).
			"encounter"=>"Ent fight in progress (forest encounter id),viewonly",
		),
		"requires"=>array(
			"raceelf"=>"1.0|by Eric Stevens",
		),
	);
	return $info;
}

function entwoods_install(){
	module_addeventhook("forest", "return 40;");
	// The fight runs on the forest's own combat route; these hooks add the Ent's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("newday");
	module_addhook("creatureportrait");
	return true;
}

function entwoods_uninstall(){
	return true;
}

/**
 * Hands the Ent to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function entwoods_startfight(array $enemy): bool {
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
	set_module_pref("encounter", $encounter, "entwoods");
	return true;
}

/**
 * Starts the Ent fight where the original offered "Fight the Ent" (fight=entfight) and links to the forest's fight
 * page; when the forest will not take a fight now, the event ends without it.
 */
function entwoods_fight(){
	global $session;
	// The original ended the fight when the Ent died or dropped below a quarter of the player's maximum hitpoints.
	// The forest ends a fight only at 0, so the Ent's hitpoints are lowered by that margin (README, "Changes").
	$health = (int)round($session['user']['maxhitpoints']*2.1, 0);
	$health = $health - (int)ceil($session['user']['maxhitpoints']/4) + 1;
	if (!entwoods_startfight(array(
		"creaturename"=>translate_inline("Arboral King of the Ents"),
		"creaturelevel"=>max(1, (int)$session['user']['level']+2),
		"creatureweapon"=>translate_inline("Branch like Limbs"),
		"creatureattack"=>(int)round($session['user']['attack']*1.2, 0),
		"creaturedefense"=>(int)round($session['user']['defense']*0.5, 0),
		"creaturehealth"=>$health,
		"creaturewin"=>translate_inline("`2Your vision blacks out as Arboral's great hands crush your bones. As your consciousness fades, you wonder if things would have been different, had you hugged more trees during your lifetime. Your gold is stolen by some playful fairies!"),
	))) {
		output("`n`n`2Before you can raise your weapon, the Ent's attention drifts to a distant rustling, and he lumbers off into the grove. You hurry away while you can.");
		addnav("Return to the forest","forest.php");
		return;
	}
	addnav("Fight the Ent", "forest.php?op=fight");
}

/** Whether the battle that just ended is the Ent fight this module handed to the forest. */
function entwoods_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "entwoods");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the Ent was beaten (the gem roll follows the victory hook). */
function entwoods_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function entwoods_dohook($hookname,$args){
	global $session;
	switch ($hookname){
	case "battle-victory":
		if (!entwoods_isours($args)) break;
		clear_module_pref("encounter", "entwoods");
		entwoods_won(true);
		output("`2With a great heave of it's mighty form, the Ent pulls back, no longer blocking your way.");
		output("You feel the booming vibrations of other nearby Ents, and get out of there before another one comes after you.");
		$expgain=(int)round($session['user']['experience']*(e_rand(1,3)*0.025)+100);
		$session['user']['experience']+=$expgain;
		output("`n`n`&You gain %s experience from this fight!",$expgain);
		if ($session['user']['hitpoints'] <= 0) {
			output("`n`n`&Looking around quickly, you find some grass and moss to stop the flow of blood from your wounds, saving yourself from bleeding to death!.");
			$session['user']['hitpoints'] = 1;
		}
		output_notl("`n`n");
		break;
	case "battle-defeat":
		if (!entwoods_isours($args)) break;
		clear_module_pref("encounter", "entwoods");
		break;
	case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (entwoods_won()) {
			entwoods_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// The battle screen's card: the Ent has no portrait of its own; show the plant fallback while its fight is
		// this player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "entwoods");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'plant';
		}
		break;
	case "newday":
		// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "entwoods");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "entwoods");
		}
		break;
	}
	return $args;
}

function entwoods_runevent($type,$link){
	global $session;
	$from = $link;
	$city = httpget("city");
	$session['user']['specialinc'] = "module:entwoods";

	$op = httpget('op');
	$fight = httpget('fight');
	switch($op){
	case "cross":
	$mindk=(int)get_module_setting("mindk");
		if ($session['user']['dragonkills'] >$mindk
			) {
			output("`2When you are about halfway across the grove, a huge tree moves of it's own accord, and your realize that your face to face with an Ent who blocks your path!`n`n");
			if ($session['user']['race']=="Elf" &&
					get_module_setting("likeelfs")) {
				output("He looks a little sheepish when he notices that you're an elf and you have a short, awkward conversation about the health of trees, and the dangers in the forest before you run out of small talk.");
				output("After a short silence he wishes you well in your travels and you go on your way.");
				$session['user']['specialinc'] = "";
			} elseif ($session['user']['race']=="Troll" &&
					get_module_setting("hatetrolls")) {
				output("Seeing that you are a slobbering, vile troll the Ent dispenses with any chatter and leaps to the attack,trying to pound you into the ground with his branch like limbs!");
				entwoods_fight();
			} else {
				output("The Ent looks disdainful as he advances on you, and says,");
				output("`6\"Did you not read the `4No Tresspassing `6sign back there?. What do you have to say in your defense?`2\"`n`n");
				output("`&What will you say?");
				addnav("Don't Kill Me...");
				addnav("...I can't read!", $from."op=read");
				addnav("...I love the woods!", $from."op=charm");
				addnav("...I didn't see any sign!", $from."op=see");
				addnav("Look, a woodpecker!", $from."op=woodp");
				addnav("Other");
				addnav("Run like the wind", $from."op=run");
				addnav("Fight the Ent", $from."fight=entfight");
			}
		} else {
			output("`2The forest seems to close in around you as you pass, you'd swear the trees are talking to each other.");
                        output("`2Feeling nervous, you stop and say a little prayer.");
                        output("`2 You notice a small sapling just getting it's start on the forest floor, and give it a little water from your canteen.");
                        output("`2The strange whispering seems to stop, and the forest seems a little less scary as you make your way onwards.");
			$session['user']['specialinc'] = "";
		}
		break;
	case "read":
		$brains=$session['user']['dragonkills'];
		if ($brains<e_rand(1,100)) {
			output("`2The ent laughs a little, a deep throaty sound that makes the ground shake, and looks at your more closely.");
			output("`n`n\"`6Well... you're right! You barely have enough brains to walk upright.");
                        output("`6 You may leave this place, but you are never to return!.\"");
			output("`n`n`2He waves you to pass through the grove, and you count your blessings as you make your way to safer parts of the forest.");
			$session['user']['specialinc'] = "";
		} else {
			output("`2The Ent grumbles a little eyeing you closely.");
			output("\"`6If you're too stupid to read, then you're a danger to everything in the forest.`2\"");
			output("He surrounds you with his branch like limbs - you must attack!");
			entwoods_fight();
		}
		break;
	case "charm":
		output("`2The Ent looks at you closely, contemplating your words.");
		if ($session['user']['charm']>e_rand(1,50)) {
			output("\"`6I can see that you are a friend to the forest, a worthy creature such as you must be allowed to pass.");
                        output("My most sincere apologies for trying to.. err.. kill you.");
                        output("Go on your way with my blessings.`2\"");
			output("`n`nRelieved, you make your way onwards with the trees singing all around you.");
			$session['user']['specialinc'] = "";
		} else {
			output("\"`2You feel a rumbling beneath your feet, and realize that it's originating from the Ent before you.");
                        output("`n`n`6 \"Lies! You are no friend to the trees, the woods will be a better place without your presence.\"");
			output("He surrounds you with his branch like limbs - you must attack!");
			entwoods_fight();
		}
		break;
	case "see":
		output("`2The Ent looks at you, the expression on his face doesn't exactly fill you with confidence.");
		$taste=e_rand(1,5);
		if ($session['user']['race']=="Troll") $taste++;
		if ($session['user']['race']=="Dwarf") $taste+=1;

		if ($taste>3) {
			output("\"`6If you're so blind to your surroundings that you did not see my sign, then maybe you won't see your end coming either.`2\"");
			output("He surrounds you with his branch like limbs - you must attack!");
			entwoods_fight();
		} else {
			output("\"`6You're right! The wind must have blown it over.");
                        output("`6Go on, get away with you, it wouldn't be fair to kill you now.`2\"");
			output("`n`nYou hurry on your way, thankful that he didn't notice you reading the sign earlier.");
			$session['user']['specialinc'] = "";
		}
		break;
	case "woodp":
		if (e_rand(0,2) == 0) {
			output("`2The Ent whirls with surprising speed, shaking all of his mighty limbs, trying to find the pesky bird!");
			output("You take this chance to cut across the grove, hoping you'll be long gone before he realizes what happened.");
			$session['user']['specialinc'] = "";
		} else {
			output("`2He whirls around once, but seeing that there's no woodpecker he turns his attention back to you, the deep rumble coming from him tells you that he is not happy.");
			output("`n`n\"`6LIES! You dare to try and trick me, you will barely live long enough to regret that decision.\"");
			output("`2He surrounds you with his branch like limbs - you must attack!");
			entwoods_fight();
		}
		break;
	case "run":
		output("`2Not wanting to take on this incredible being, you turn on your heel and run back the way you came.!");
		output("However, the trees around you quickly close in, and now you are not just facing one ent, but six!");
                output("They pick you up and begin playing badmitton with your helpless body.");
		if (e_rand(1,7)>=6) {
			output("All of your gold falls out of your pockets on the way down.");
			output("Your broken body is left on the forest floor for scavengers to eat.");
			output("`n`n`%You have died!");
			output("Your soul drifts to the shades.");
			$session['user']['specialinc'] = "";
			$session['user']['experience']=(int)round($session['user']['experience']*0.9);
			debuglog("lost " . $session['user']['gold'] . " trying to flee from the Ents.");
			$session['user']['gold']=0;
			$session['user']['hitpoints'] = 0;
			$session['user']['alive'] = false;
			addnews("%s`7's body was found battered and broken in the forest near a `2NO TRESPASSING `7sign.`0",$session['user']['name']);
			addnav("Return to the News","news.php");
		} else {
			output("`n`n`2Your broken body is thrown clear of the grove and lands ungracefully in a tree.");
                        output("`n`n A fairy, whom remembers you for giving her a gem, sprinkles some `!fairy dust over you.");
                        output("`n`n`&The dust heals some of your wounds!");
			output("`n`n`2You recover enough strength to climb down from the tree and limp to a safer section of the forest.");
			$session['user']['hitpoints']=(int)round($session['user']['hitpoints']*0.5);
			$session['user']['specialinc'] = "";
		}
		break;
	case "return":
		output("`2Looking closely at the fallen `4NO TRESSPASSING! `2sign, you realize that there are some bones underneath it.");
                output("`2Unsure of what sort of beings lurk here, you decide that it would be safer to seek adventure elsewhere.");
		$session['user']['specialinc'] = "";
		require_once("lib/villagenav.php");
		villagenav();
		break;
	default:
		if (!$fight) {
			output("`2As you walk through the forest, you notice that the trees have gotten much taller and thicker than usual, you realize that this must be a very old section of the woods.");
			output("`2You notice a stone slab on the ground that looks a little like a fallen tombstone, lifting it, you read the words `4NO TRESSPASSING! `2carved into its smooth surface.");
			output("`n`n`&What will you do?");
			addnav("Ignore the sign", $from."op=cross");
			addnav(array("Return to %s",$session['user']['location']), $from."op=return");
		}
		break;
	}
	// "Fight the Ent" chosen on the excuses page: the fight is handed to the forest (README, "Changes").
	if ($fight == "entfight" && ($op === "" || $op === false)) {
		output("`2You raise your weapon, and the Ent surrounds you with his branch like limbs!");
		entwoods_fight();
	}
}

function entwoods_run(){
}
