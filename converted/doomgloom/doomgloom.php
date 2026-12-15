<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function doomgloom_getmoduleinfo() {
	$info = array(
		"name"=>"Doom and Gloom",
		"author"=>"`4Th`\$ri`Qce`^bo`&r`^nP`Qho`\$en`4ix`0<br>Converted by Eric Baugh",
		"version"=>"2.0.2",
		"category"=>"Forest Specials",
		"description"=>"A Ramius-oriented forest event.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/doomgloom/doomgloom.zip",
		"settings"=>array(
			"Doom and Gloom,title",
			"favorgain"=>"Base favor gained or lost.,int|20",
			"favorcheck"=>"At this much favor get other things for praying.,int|250",
			"fnegbuff"=>"Maximum favor for carriage buff.,int|50",
			"expgain"=>"Percent of experience gained.,range,1,100,1|5",
			"gems"=>"Upper limit of gems that may be gained.,int|5",
			"Lower limit is 2... upper should be at least that.,note",
			"clonefavor"=>"At least this much favor to fight clone.,int|80",
			"death"=>"Power of the death buff.,int|9999",
			"One minion... one round... made to insta-kill an enemy.,note",
			"sword"=>"Spectral Sword daily soulpoint bonus?,bool|1",
			"shield"=>"Shield of Ramius daily defense buff?,bool|1",
		),
		"prefs"=>array(
			"Doom and Gloom - User Preferences,title",
			// The forest encounter id of the clone fight this player was handed (empty when none).
			"encounter"=>"Clone fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function doomgloom_install() {
	module_addeventhook("forest", "return 100;");
	module_addhook("newday");
	// The clone fight runs on the forest's own combat route; these hooks add the module's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	return true;
}

function doomgloom_uninstall() {
	return true;
}

/**
 * Hands the clone to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function doomgloom_startfight(array $enemy): bool {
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
	set_module_pref("encounter", $encounter, "doomgloom");
	return true;
}

/** Whether the battle that just ended is the clone fight this module handed to the forest. */
function doomgloom_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "doomgloom");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the clone was beaten (the gem roll follows the victory hook). */
function doomgloom_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function doomgloom_dohook($hookname,$args) {
	global $session;
	if ($hookname == "newday") {
		if ($session['user']['weapon'] == "`\$Spectral `)Sword" && get_module_setting("sword") == 1) {
			$session['user']['soulpoints'] += $session['user']['level'] * 3;
			output("`n`n`7The %s `7awakens...", $session['user']['weapon']);
		}
		if ($session['user']['armor'] == "`)Shield of `\$Ramius" && get_module_setting("shield") == 1) {
			apply_buff('ramiushield',
				array(
				"name"=>"`)Favor",
				"rounds"=>-1,
				"defmod"=>1.05,
				"roundmsg"=>"`n`)You feel the favor of `\$Ramius `)defending you!",
				"schema"=>"module-doomgloom",
				)
			);
			output("`n`n`7The %s `7awakens...", $session['user']['armor']);
		}
		// Drop a mark left by a clone fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "doomgloom");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "doomgloom");
		}
	}
	elseif ($hookname == "battle-victory") {
		if (!doomgloom_isours($args)) return $args;
		clear_module_pref("encounter", "doomgloom");
		doomgloom_won(true);
		$favorgain = (int)get_module_setting("favorgain", "doomgloom") + (int)$session['user']['spirits'];
		$atkbonus = e_rand(0,1);
		$expgain = (int)round($session['user']['experience']*0.075);
		output("`n`)You defeated yourself! Or something like you, anyway.");
		output("You have mixed feelings on the subject, mostly relief mixed with exhaustion.");
		output("`n`n`7Without your noticing the transition, the world has become its former colorful self.");
		output("`n`nYou gain `&`b%s`b `7experience!", $expgain);
		if ($session['user']['weapon'] != "`\$Spectral `)Sword") {
			output("You find that the creature's weapon was better than your %s`7, so you take it!", $session['user']['weapon']);
			$session['user']['weapon'] = "`\$Spectral `)Sword";
			$session['user']['weaponvalue'] = (int)round($session['user']['weaponvalue'] * (1.1 + $atkbonus * 0.1));
			$session['user']['weapondmg'] += 1 + $atkbonus;
			$session['user']['attack'] += 1 + $atkbonus;
		}
		else {
			output("The creature's weapon bursts into green flame, which streams into your own, sending a mild shock up your arm.");
			output("`nYou gain `4%s favor`7!", $favorgain);
			// deathpower is unsigned: a negative spirits value could make the gain negative.
			$session['user']['deathpower'] = max(0, (int)$session['user']['deathpower'] + $favorgain);
		}
		$session['user']['experience'] += $expgain;
		output_notl("`n`n");
	}
	elseif ($hookname == "battle-defeat") {
		if (!doomgloom_isours($args)) return $args;
		clear_module_pref("encounter", "doomgloom");
	}
	elseif ($hookname == "alter-gemchance") {
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (doomgloom_won()) {
			doomgloom_won(false);
			$args['chance'] = 2147483647;
		}
	}
	elseif ($hookname == "creatureportrait") {
		// The battle screen's card: the clone has no portrait of its own; show the spirit fallback while its fight is
		// this player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "doomgloom");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'spirit';
		}
	}
	return $args;
}

function doomgloom_runevent($type,$link) {
	global $session;
	page_header("Doom and Gloom");
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:doomgloom";
	$op = httpget('op');

	$favorgain = (int)get_module_setting("favorgain") + (int)$session['user']['spirits'];
	$favorcheck = (int)get_module_setting("favorcheck");
	$fnegbuff = (int)get_module_setting("fnegbuff");
	$expgain = (int)round($session['user']['experience']*(int)get_module_setting("expgain")/100);
	$gems = (int)get_module_setting("gems");
	$clonefavor = (int)get_module_setting("clonefavor");
	$death = (int)get_module_setting("death");

	if ($op=="" || $op=="search") {
		output("`7Meandering through the forest, you find an old road. As you walk down it, colors begin to leech out of the landscape until everything is grey.");
		output("The colorless world reminds you vaguely of the Shades - and yet you live. You stop to survey your surroundings.");
		output("From somewhere up the road you hear a rumbling noise, slowly but steadily approaching...");
		output("`n`nWhat do you do?");

		addnav("Doom and Gloom");
		addnav("Pray for safety",$from."op=altar");
		addnav("Wait for it...",$from."op=wait");
		addnav("Run away!",$from."op=run");
	}

	elseif ($op=="altar") {
		output("`)You build a crude altar at which to pray.");
		output("`n`nAs you pray, a shrill wind passes, bearing with it the echoes of unearthly screams....");
		if ($session['user']['deathpower'] >= $favorcheck) {
				// deathpower is unsigned: a negative spirits value could make the gain negative.
				$session['user']['deathpower'] = max(0, (int)$session['user']['deathpower'] + $favorgain);
				output("`n`nYou sense the presence of `\$Ramius, Overlord of Death`), nearby... and just as quickly, it vanishes.");
				output("`n`nIt seems that your crude altar has pleased him somewhat, and you gain `4%s favor`)!", $favorgain);
		}
		else {
			if (e_rand(0,1) == 0) {
				apply_buff('doomgloom',
					array(
					"name"=>"`)Doom and Gloom",
					"rounds"=>25,
					"wearoff"=>"`\$Ramius `7has turns his attention elsewhere.",
					"atkmod"=>1.3,
					"defmod"=>1.2,
					"roundmsg"=>"`)You feel the favor of `\$Ramius `)empowering you!",
					"schema"=>"module-doomgloom",
					)
				);
				output("`n`n`\$Ramius `)appears before the altar, and shows you a disconcerting grin. He seems to be pleased with you.");
			}
			else {
				if ($session['user']['armor'] != "`)Shield of `\$Ramius") {
					output("`n`nYou look up and see a shield laying on the altar! You toss aside your %s`), for this is of superior unearthly make.",$session['user']['armor']);
					$session['user']['armor'] = "`)Shield of `\$Ramius";
					$session['user']['armorvalue'] = (int)round($session['user']['armorvalue'] * 1.1);
					$session['user']['armordef'] += 1;
					$session['user']['defense']++;
				}
				else {
					apply_buff('death',
						array(
							"name"=>"",
							"startmsg"=>"`\$Ramius `)appears to collect {badguy}.",
							"rounds"=>1,
							"wearoff"=>"`)`bDOOM`b!",
							"minioncount"=>1,
							"minbadguydamage"=>$death,
							"maxbadguydamage"=>$death,
							"schema"=>"module-doomgloom",
						)
					);
				output("`n`nYou feel as though some power has, for the moment, taken residence in your body. You shiver and hope to release it as soon as possible!");
				}
			}
		}
	output("`n`n`7The rumbling has ceased. You look around, and the world has color again. You shrug and wander off.");
	addnav("Return to the forest", "forest.php");
	$session['user']['specialinc'] = "";
	}

	elseif ($op=="wait") {
		output("`)As you look up the road for the source of the sound, shapes begin to resolve out of the mist.");
		output("It seems the source of the noise is a carriage drawn by four horses you could swear were translucent.");
		output("You realise that, despite the distance, the horses are running very fast and the carriage will be where you are in a matter of seconds!");
		addnav("Jump aside",$from."op=jump");
		addnav("Stand your ground",$from."op=stand");
		addnav("Wave down carriage",$from."op=wave");
	}

	elseif ($op=="jump") {
		output("`)With a mighty bound you leap out of the carriage's path, not a second too soon.");
		// turns is unsigned: strict MariaDB refuses a negative value.
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
		if (e_rand(0,1) == 0) {
			output("You hear a whooshing sound as it flies past you, and the sound of hooves quickly fades.");
			output("`n`n`7As color blends into the world, you realise you `4lost a forest fight `7for today.");
		}
		else {
			$session['user']['hitpoints'] -= (int)round($session['user']['hitpoints']/5);
			apply_buff('diz',
				array(
					"name"=>"`^Dizziness",
					"rounds"=>8,
					"wearoff"=>"`6The world stops spinning.",
					"atkmod"=>0.95,
					"defmod"=>0.95,
					"roundmsg"=>"`6You feel light-headed.",
					"schema"=>"module-doomgloom",
				)
			);
			output("You hear a smacking sound as you hit your head on a low-hanging branch.");
			output("`n`n`7As the world spins around you, you realise you `4lost some health and a forest fight `7for today.");
		}
		$session['user']['specialinc'] = "";
		addnav("Return to the forest", "forest.php");
	}

	elseif ($op=="stand") {
		output("`)Convinced by previous experience that the carriage and horses are merely the fevered delusions of your maddened brain, you choose to stand your ground.");
		if (e_rand(0,1) == 0) {
			$session['user']['hitpoints'] = 1;
			output("It quickly becomes apparent that you made the wrong choice as the carriage goes straight through you, robbing you of your vitality with its unearthly chill.");
		}
		else {
			$gemgain = (int)e_rand(2,$gems);
			$session['user']['gems'] += $gemgain;
			output("Just before the leading horses would hit you, they vanish. You exalt in your wisdom - of course it wasn't real!");
			output("Strange, though... you find a bag containing `%%s gems `)lying at your feet.", $gemgain);
		}
		output("`n`n`7You look about yourself. Everywhere, the forest has all of its normal colors in place. You shrug and wander off.");
		$session['user']['specialinc'] = "";
		addnav("Return to the forest", "forest.php");
	}

	elseif ($op=="wave") {
		output("`)You wave down the carriage, which slows and finally grinds to a halt a mere inch from hitting you. One of the curtains twitches aside.");
		output("In the darkness inside the carriage, you can make out a vaguely man-shaped shadow. `\$Ramius, Overlord of Death`),");
		if ($session['user']['deathpower'] <= $fnegbuff) {
			apply_buff('doomgloom',
				array(
					"name"=>"`4Doom and Gloom",
					"rounds"=>13,
					"wearoff"=>"`7The curse fades.",
					"roundmsg"=>"`)The curse of `\$Ramius `)strikes you.",
					"minioncount"=>1,
					"mingoodguydamage"=>0,
					"maxgoodguydamage"=>(int)ceil($session['user']['level']/3),
					"effectmsg"=>"`)Your soul is struck by feelings of doom and gloom! You lose `4{damage} `)hitpoints!",
					"effectnodmgmsg"=>"`7Your soul resists the curse of `\$Ramius`7!",
					"effectfailmsg"=>"`7Your soul resists the curse of `\$Ramius`7!",
					"schema"=>"module-doomgloom",
				)
			);
			output("has cursed you!");
		}
		else {
			$goldreward = (int)e_rand(1, $session['user']['deathpower']*2);
			$gemreward = (int)e_rand(2,$gems);
			$session['user']['gold'] += $goldreward;
			$session['user']['gems'] += $gemreward;
			output("stares at you with two eyes blacker than darkness, searching your soul. He seems pleased by what he finds.");
			output("`n`n\"`7Wander this road no more, mortal, or thee shall soon meet me in my own realm.`)\"");
			output("Depositing these words in your mind, `\$Ramius `)closes the curtain, and the horses gallop away, taking the carriage with them.");
			output("`n`n`7When the carriage is out of sight, you notice that the colors have returned.");
			output("In a small pouch you happen to be holding now, you find `^%s gold `&and `%%s gems`7!", $goldreward, $gemreward);
		}
		$session['user']['specialinc'] = "";
		addnav("Return to the forest", "forest.php");
	}

	elseif ($op=="run") {
		// turns is unsigned: strict MariaDB refuses a negative value.
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
		switch(e_rand(1,3)) {
			case 1:
				output("`)You run the other way down the road, sweating with exertion and, maybe, sheer terror.");
				output("The rumbling grows louder and louder as you run, until finally you trip, landing facedown on the dirt.");
				output("The sound fades away, but a `\$voice `)leaves an imprint in your mind, and you realise that you have lost `4%s favor`).", $favorgain);
				output("`n`n`7Color returns to the world.");
				// deathpower is unsigned: never below 0.
				$session['user']['deathpower'] = max(0, (int)$session['user']['deathpower'] - $favorgain);
				$session['user']['specialinc'] = "";
				addnav("Return to the forest", "forest.php");
			break;

			case 2:
				output("`)You run the other way down the road, sweating with exertion and, maybe, sheer terror.");
				output("The rumbling grows louder and louder as you run, until finally you chance a look behind you.");
				output("You see nothing, but the rumbling sound passes you and continues onward. You feel somewhat smarter, and gain `^%s `)experience!",$expgain);
				output("`n`n`7Color returns to the world.");
				$session['user']['experience'] += $expgain;
				$session['user']['specialinc'] = "";
				addnav("Return to the forest", "forest.php");
			break;

			case 3:
				output("`)You run the other way down the road, sweating with exertion and, maybe, sheer terror.");
				output("The rumbling grows louder and louder as you run, until finally you run off the road and into the brush.");
				output("Pushing through, you find yourself in a small clearing. At the other side you see a familiar figure... yourself!");
				if ($session['user']['deathpower'] < $clonefavor) {
					$deathexp = (int)floor($session['user']['experience']*0.05);
					$session['user']['experience'] -= $deathexp;
					output("`)The doppleganger grins evilly, and points directly at you. Its `4glowing eyes `)are the last things you see....");
					output("`n`nYou have died! You lose %s experience.", $deathexp);
					$session['user']['hitpoints'] = 0;
					// The original left the player alive at 0 hitpoints, so its Shades link led back to the village.
					$session['user']['alive'] = false;
					$session['user']['specialinc'] = "";
					addnav("Go to the Shades", "shades.php");
				}
				else {
					output("The doppleganger grins evilly, and points directly at you. You stare boldly into its `4glowing `)eyes.");
					output("`n`n`7It seems to want to fight you!");
					// The fight is handed to the forest (README, "Changes"); the original's op=attack page is folded in.
					if (!doomgloom_startfight(array(
						"creaturename"=>"`4Evil `)Clone",
						"creaturelevel"=>max(1, (int)$session['user']['level'] +2),
						"creatureweapon"=>"`\$Spectral `)Sword",
						"creatureattack"=>(int)($session['user']['attack'] + ceil($session['user']['level']/3)),
						"creaturedefense"=>(int)($session['user']['defense'] + ceil($session['user']['level']/5)),
						"creaturehealth"=>(int)ceil($session['user']['maxhitpoints'] + e_rand(5,20)),
						"creaturewin"=>"`)Its `4glowing eyes `)are the last things you see.... The vile creature stole all of your `^gold`)!",
					))) {
						// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
						output("`n`n`)Before you can move, the figure fades into the grey mist. Color slowly returns to the world.");
						addnav("Return to the forest", "forest.php");
						break;
					}
					addnav("Fight!", "forest.php?op=fight");
				}
			break;
		}
	}
}

function doomgloom_run() {}
