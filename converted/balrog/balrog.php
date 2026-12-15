<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function balrog_getmoduleinfo(){
	$info = array(
			"name"=>"The Balrog",
			"author"=>"John M<br>Converted by Eric Baugh",
			//based on Mad Monk by Ges;
			"version"=>"2.0.2",
			"category"=>"Forest Specials",
			"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/balrog/balrog.zip",
			"settings"=>array(
					"Balrogs Settings,title",
					"mindk"=>"How many DK's before a player encounters the Balrog?,int|10",

					"atk"=>"Multiplier of attacker's attack to get Creature Attack,floatrange,0,2,.02|1.3",
					"def"=>"Multiplier of attacker's defense to get Creature Defense,floatrange,0,2,.02|1.3",
					"hp"=>"Multiplier of attacker's max HP to get Creature Hitpoints,floatrange,0,2,.02|1.2",
					),
			"prefs"=>array(
				"The Balrog - User Preferences,title",
				// The forest encounter id of the Balrog fight this player was handed (empty when none).
				"encounter"=>"Balrog fight in progress (forest encounter id),viewonly",
			),
		);
	return $info;
}
function balrog_install(){
	module_addeventhook("forest","return 15;");
	// The fight runs on the forest's own combat route; these hooks add the Balrog's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("newday");
	module_addhook("creatureportrait");
	return true;
	}
function balrog_uninstall(){
	return true;
}

/**
 * Hands the Balrog to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function balrog_startfight(array $enemy): bool {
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
	set_module_pref("encounter", $encounter, "balrog");
	return true;
}

/** Whether the battle that just ended is the Balrog fight this module handed to the forest. */
function balrog_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "balrog");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the Balrog was beaten (the gem roll follows the victory hook). */
function balrog_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function balrog_dohook($hookname,$args){
	global $session;
	switch ($hookname){
	case "battle-victory":
		if (!balrog_isours($args)) break;
		clear_module_pref("encounter", "balrog");
		balrog_won(true);
		$expgain=$session['user']['experience']*.15;
		if ($session['user']['level'] > 9) $expgain *= 0.8;
		if ($session['user']['level'] < 6) $expgain *= 1.2;
		if ($session['user']['level'] == 1) $expgain += 20;
		$expgain=(int)round($expgain);
		//exp formula by Chris Vorndran from tatmonster.php
		$session['user']['experience']+=$expgain;
		strip_buff('balaura');
		output("`)The Balrog screams, and shrinks in size. A beautiful white glow appears around your`! %s, `)and a circular vortex opens directly behind the unholy beast.",$session['user']['weapon']);
		output("`n`n Instinctively, you push forward, your glowing weapon forces him back into the vortex and out of this reality.");
		output(" `n`n`c`&The white glow surrounds your entire body, and you feel your wounds being healed.`c`n");
		output("`n`c`b`)You gained `^%s `)experience from the battle.`b`c", $expgain);
		$session['user']['hitpoints']=$session['user']['maxhitpoints'];
		$gold=(int)(($session['user']['maxhitpoints']*3)+123);
		output("`)`n`n`cAs the energy fades, you find`^ %s gold `)on the ground in front of you.`c",translate_inline($gold));
		output("`n`n`cYour heroic actions make you feel very `!charming!`c");
		$session['user']['gold']+=$gold;
		$session['user']['charm']+=5;

		addnews("%s has saved the city of %s from the horrors of the Balrog.",$session['user']['name'],$session['user']['location']);

		if ($session['user']['charm'] <=10)
			{
			output("`)As you put out the brush fires started by the Balrog, a beautiful Dryad steps out from one of the trees.");
			output("`&\"Thank you for saving my tree, and my life.\"` She says, kissing you lightly on the cheek.");
			output("`n`n`cYou feel even more `!charming!`)`c");
			$session['user']['charm']=10;
			}
		elseif ($session['user']['charm'] >=100)
			{   $giftgems= (e_rand(1, 3)+3);
			    output("`)The citizens of %s come out to put out the forest fire.",$session['user']['location']);
			    output("When they learn of your heroism, they decide to throw a celebration in your honor!");
			    output("`n`nYou are carried back to town on their shoulders, and right up the steps to City Hall.");
			    output("The local chefs bring their finest foods, and the barkeeps break out barrels of fresh ale!");
			    output("You receive several marriage proposals, and the Mayor gives you the keys to the city.");
			    output("`n`nYou are given an extra`! %s gems `)as a reward for your services!",translate_inline($giftgems));
			    $session['user']['gems']+=$giftgems;

			    debuglog("received $giftgems gems from the grateful townspeople.");
			}
		output_notl("`n`n");
		break;
	case "battle-defeat":
		if (!balrog_isours($args)) break;
		clear_module_pref("encounter", "balrog");
		strip_buff('balaura');
		break;
	case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (balrog_won()) {
			balrog_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// The battle screen's card: the Balrog has no portrait of its own; show the demon fallback while its fight
		// is this player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "balrog");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'demon';
		}
		break;
	case "newday":
		// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "balrog");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "balrog");
		}
		break;
	}
	return $args;
}

function balrog_runevent($type){
	global $session;
	require_once("lib/increment_specialty.php");
	$op = "";
	$op = httpget('op');

	$atk = (float)get_module_setting("atk");
	$def = (float)get_module_setting("def");
	$hp = (float)get_module_setting("hp");
	$mindk=(int)get_module_setting("mindk");
		if ($session['user']['dragonkills'] <=$mindk)
			{
                          output("You sense an unearthly presence, and feel a cold chill down your spine, but nothing bad happens.");
                          output("You're not sure why, but you feel as if you've narrowly escaped death.");

			return;
}

	$session['user']['specialinc'] = "module:balrog";
		if ($op == "" || $op == "search")
			{
			output("`) As you are exploring the forest just outside of %s, your keen senses become aware of the smell of smoke.",($session['user']['location']));
			output(" `n`n Looking around, you see an orange glow in the distance.");
                        output("You ears pick up the sounds of something crashing through the trees, and wonder if the fire has created a stampede.");
			output("`n`nA frightened adventurer comes running from the direction of the fire. ");
                        output("His eyes are wide and his face is pale, he runs up to you and grabs you by the collar...");
			output("`n`n`^\"RUN! We must RUN! It's the BALROG!!!\"`) He cries.");
			output(" `n`nThe crashing sounds grow closer, you wonder if the panicky adventurer is correct.");
                        output("If so, then you are the only protection %s has from one of the fiercest monsters ever known.",($session['user']['location']));
				output("`n`n`)You see a large tree snap into pieces, as a growing aura of flame comes into view.");
                                output("In the heart of the flames, is a being about twenty feet tall, and at least nine feet wide at the shoulders.");
                                output("The aura of flames around it's body makes it hard for you to perceive it's full form, but it's demonic wings, and powerful whip are easily visible as it approaches.`n");
			addnav("The Balrog");
			addnav("Stand","forest.php?op=stand");
			addnav("Flee","forest.php?op=withdraw");

			}
		elseif ($op == "stand")
			{
			// The fight is handed to the forest (README, "Changes"); the original ran its first round here.
			if (!balrog_startfight(array(
				"creaturename"=>"Balrog",
				"creatureweapon"=>"Flaming Whip",
				"creaturelevel"=>max(1, (int)$session['user']['level']+1),
				"creatureattack"=>(int)round($session['user']['attack']*$atk),
				"creaturedefense"=>(int)round($session['user']['defense']*$def),
				"creaturehealth"=>(int)round($session['user']['maxhitpoints']*$hp),
				"creaturewin"=>"`)The Balrog's whip catches you in the head, knocking you unconscious. The Balrog finishes you off effortlessly. The panicked adventurer shouts `^\"I told you so!\"`) as he runs away (taking your gold with him).`0",
			))) {
				// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
				output("`)Before you can draw your weapon, the Balrog spreads its demonic wings and turns away towards the mountains, leaving only smoke behind.`0");
				addnav("Return to the forest","forest.php");
				return;
			}

		output("`)You draw your `!%s, `)and stand fast.",translate_inline($session['user']['weapon']));

			apply_buff('balaura', array(
						"startmsg"=>"`4As you move towards the Balrog, you feel the heat of its flaming aura.",
						"name"=>"`4Flaming Aura",
						"rounds"=>15,
						"minioncount"=>1,
						"wearoff"=>"You've weakened the vile beast enough to extinguish it's flames.",
						"mingoodguydamage"=>0,
                                                "maxgoodguydamage"=>(int)round(($session['user']['maxhitpoints']/4)),

                                                "effectmsg"=>"`4You are toasted by the searing heat of the Balrog for`Q {damage} `4points!",
                                                  "effectnodmgmsg"=>"You strike quickly and jump back before the heat can affect you.",
						// Ends with this fight however it ends, a successful Run included (the original had no Run).
						"expireafterfight"=>1,
						"schema"=>"module-balrog",));

                          output("`)The panicked adventurer realizes that you're not joining him and screams...");
			switch (e_rand(1,5))
				{
				case 1:

					output("`c`i`@We're all going to die!`i`c");

					break;
				case 2:

					output("`c`i`@You're my HERO! (You push him away before he can kiss you.)`i`c");

					break;
				case 3:

					output("`c`i`@Are you MAD! It will snap you like a twig!`i`c");

					break;
				case 4:

					output("`c`i`@Don't be a FOOL! We must run for our lives!!?!`i`c");

					break;
				case 5:

					output("`c`i`@Your so BRAVE! I'm such a coward!`i`c");

					break;
				}
			addnav("Fight the Balrog","forest.php?op=fight");
			}
		elseif ($op == "withdraw")
			{
			$session['user']['specialinc'] = "";
			output("`)You realize that despite being the only hope the town has, you have to look out for your own skin first. You swallow your pride and join the panicked adventurer in fleeing the scene.");
			output("`n`nYou feel deeply ashamed for fleeing and leaving all those innocent townspeople to certain deaths. You lose `!5 charm points`) for your cowardice!");
			// charm is unsigned: strict MariaDB refuses a negative value.
			$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 5);
				addnews("%s fled like a coward, leaving the city of %s helpless before the Balrog.",$session['user']['name'],$session['user']['location']);
                                addnews("The city of %s was attacked by the Balrog, many innocents were killed and much of the town has been destroyed.",$session['user']['location']);
			}
	}
