<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function madmonk_getmoduleinfo(){
	$info = array(
			"name"=>"The Mad Monk",
			"author"=>"ges<br>Converted by Eric Baugh",
			"version"=>"2.0.2",
			"category"=>"Forest Specials",
			"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/madmonk/madmonk.zip",
			"settings"=>array(
					"Mad Monk's Scrolls Settings,title",
					"aug"=>"Allow users to receive knowledge outside their specialty,bool|1",
					"rdm"=>"Is each scroll in a bundle for the same specialty,bool|1",
					"mxs"=>"Maximum number of scrolls to find,int|3",
					"atk"=>"Multiplier of attacker's attack to get Creature Attack,floatrange,0,2,.02|1.3",
					"def"=>"Multiplier of attacker's defense to get Creature Defense,floatrange,0,2,.02|1.3",
					"hp"=>"Multiplier of attacker's max HP to get Creature Hitpoints,floatrange,0,2,.02|1.2",
					),
			"prefs"=>array(
					"The Mad Monk - User Preferences,title",
					// The forest encounter id of the fight this player was handed (empty when none).
					"encounter"=>"Fight in progress (forest encounter id),viewonly",
					),
		);
	return $info;
}
function madmonk_install(){
	module_addeventhook("forest","return 100;");
	// The fight runs on the forest's own combat route; these hooks add the monk's own outcome.
	module_addhook("battle");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	module_addhook("newday");
	return true;
	}
function madmonk_uninstall(){
	return true;
}

/** Hand the fight to the forest. False (nothing stored) when the forest would not start one now. */
function madmonk_startfight(): bool {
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
	$atk = (float)get_module_setting("atk","madmonk");
	$def = (float)get_module_setting("def","madmonk");
	$hp = (float)get_module_setting("hp","madmonk");
	$health = max(1, (int)round($session['user']['maxhitpoints']*$hp));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("Mad Monk"),
		"creatureweapon"=>translate_inline("skills brought on by years of meditiation, training and practise"),
		// At level 1 the original's monk had level 0; the forest needs at least 1.
		"creaturelevel"=>max(1, (int)$session['user']['level']-1),
		"creatureattack"=>(int)round($session['user']['attack']*$atk),
		"creaturedefense"=>(int)round($session['user']['defense']*$def),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		// The original paid no gold and its own experience (10%, paid by the victory hook).
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("`)The monk strikes down one final blow and knocks you out cold."),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>translate_inline("Beating the Mad Monk earns you no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "madmonk");
	return true;
}

/** Whether the battle now running is the fight this module handed to the forest. */
function madmonk_isours(string $type): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "madmonk");
	return $type === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the fight was won (the gem roll follows the victory hook). */
function madmonk_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

/** The original's victory: experience and the scrolls of ancient wisdom. */
function madmonk_victory() {
	global $session;
	require_once("lib/increment_specialty.php");
	$mxs = max(1, (int)get_module_setting("mxs","madmonk"));
	$rdm = (int)get_module_setting("rdm","madmonk");

	$expgain = (int)round($session['user']['experience']*.1);
	$session['user']['experience']+=$expgain;
	output("`n`c`b`)You gained `^%s `)experience from the battle.`b`c`n", $expgain);
	output("`i`@The Mad Monk `i`) screams, turns and runs for the door. He grabs a sack that of valuables from the chest on his way past.");
	output(" As he runs out, you see a couple of papers fall out of the sack, and roll underneath a table.");
	output(" `n`nThe first page is a hastily scribbled note that says:`n");
	output(" `i`@To my darling Foilwench,`n");
	output(" `@Here's the latest batch for you. Hopefully you can flog them to some clueless adventurers.`n");
	output(" `@All my love,`n");
	output(" `@   Pootles.`i`n");
	output(" `)`n`nExcitedly, you scan the rest of the documents and discover that they are the scrolls of ancient wisdom!");

	if ($session['user']['specialty'] == "")
		{
		output("Unfortunately, the language is so ancient that you can't read it!`n");
		return;
		}

	// The specialty colours (1.1.2 read an undefined $colors; "`7" when a specialty has none).
	$colors = modulehook("specialtycolor", array());
	if ((int)get_module_setting("aug","madmonk") == 0)
		{
		    $scrollcount = e_rand(1,$mxs);
		    for($i=1;$i<=$scrollcount;$i++)
			{
			    increment_specialty("`3");
			}
		    debuglog("found $scrollcount scrolls of ancient wisdom in their own specialty.");
		}
	else	{
		    $specialities = modulehook("specialtynames", array());
		    $skillkeyarr = array_keys($specialities);
		    if (count($skillkeyarr) == 0) {
			    // No specialty module answers (none active): nothing to learn from.
			    output("Unfortunately, the language is so ancient that you can't read it!`n");
			    return;
		    }

		    $scrollcount = e_rand(1,$mxs);
		    debuglog("found $scrollcount scrolls of ancient wisdom by defeating the Mad Monk.");

		    $skillkey = "";
		    for($i=1;$i<=$scrollcount;$i++)
			{
			   if($i==1 || $rdm==0)
				{
				$skillindex = e_rand(0,count($skillkeyarr)-1);
				$skillkey = (string)$skillkeyarr[$skillindex];
			        $c = $colors[$skillkey] ?? "`7";
			        if (!$c) { $c = "`7"; }
			        output_notl("%s", $c);
				}
			    // As 1.1.2 did by switching the player's specialty for the scroll and back: the scroll raises that
			    // specialty (increment_specialty() switches and restores it itself).
			    increment_specialty("", $skillkey);

			    debuglog("found a scroll of ancient wisdom in $skillkey.");
			}
		}
}

function madmonk_dohook($hookname,$args){
	global $session, $options;
	switch ($hookname) {
		case "battle":
			// 1.1.2 printed one of these taunts on every fight page of the monk's battle.
			if (!madmonk_isours((string)(is_array($options) ? ($options['type'] ?? '') : ''))) break;
			switch (e_rand(1,5))
				{
				case 1:
					output("`c`i`@You shall not steal the treasure!`i`c");
					break;
				case 2:
					output("`c`i`@Death to the heretic!`i`c");
					break;
				case 3:
					output("`c`i`@Thief! You are unworthy to even be in my presence!`i`c");
					break;
				case 4:
					output("`c`i`@How dare you defile my monastary!?!`i`c");
					break;
				case 5:
					output("`c`i`@Just you wait 'til Foilee hears of this!`i`c");
					break;
				}
			break;
		case "battle-victory":
			if (!madmonk_isours((string)($args['type'] ?? ''))) break;
			clear_module_pref("encounter", "madmonk");
			madmonk_won(true);
			madmonk_victory();
			break;
		case "battle-defeat":
			if (!madmonk_isours((string)($args['type'] ?? ''))) break;
			clear_module_pref("encounter", "madmonk");
			// The death, the experience loss and the news line are the forest's (see README).
			break;
		case "alter-gemchance":
			// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows to "never".
			if (madmonk_won()) {
				madmonk_won(false);
				$args['chance'] = 2147483647;
			}
			break;
		case "creatureportrait":
			// The battle card: the monk has no portrait of his own; show the humanoid fallback while his fight is this
			// player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
			$creature = $args['creature'] ?? array();
			// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
			// carry this module's encounter id too, as the newday hook checks.
			$encounter = (string)get_module_pref("encounter", "madmonk");
			if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
				(string)($creature['creatureid'] ?? '') === '2147483647' &&
				$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
				$args['type'] = 'humanoid';
			}
			break;
		case "newday":
			// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
			$encounter = (string)get_module_pref("encounter", "madmonk");
			if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
				clear_module_pref("encounter", "madmonk");
			}
			break;
	}
	return $args;
}

function madmonk_runevent($type){
	global $session;
	$op = (string)httpget('op');

	$session['user']['specialinc'] = "module:madmonk";
		if ($op == "" || $op == "search")
			{
			output("`) You come across a small stone tower, cracked and aged. The oak door is weathered and hanging off its hinges.");
			output(" `n`n Curious, you enter and find a elderly, but obviously powerful figure in a simple brown robe, doing something with some items in a small brown chest.");
			output(" `n`nHe appears to be muttering to himself in a strange language, and seems oblivious to your presence..");
			output(" `n`nDo you want to approach him, or withdraw?");
			addnav("The old tower");
			addnav("Approach","forest.php?op=approach");
			addnav("Leave","forest.php?op=withdraw");
			}
		elseif ($op == "approach")
			{
			output("The monk hears you appoach and whirls around, with madness in his eyes!`n");
			// The fight is handed to the forest: this page ends the event and links to the forest's fight page.
			if (!madmonk_startfight()) {
				// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
				output("`n`)Before you can raise your %s`), he snatches up his chest and vanishes up the crumbling stairs.`n", $session['user']['weapon']);
				addnav("Return to the forest","forest.php");
			} else {
				addnav("Fight the Mad Monk","forest.php?op=fight");
			}
			}
		elseif ($op == "withdraw")
			{
			$session['user']['specialinc'] = "";
			output("You carefully consider what terrible powers this strange man might posess, and you consider that a wise person once told you that \"Discretion is an important part of valour\". Logically, you know that Cowardice plays an pivotal role is discretion.");
			output("`n`nYou therefor valiantly leave before he notices you, and run (very quickly) back to the forest.");
			}
		else
			{
			// No other step: the event ends.
			$session['user']['specialinc'] = "";
			}
		}
