<?php

/*
Thanks to Maeher and XChrisX for code to access buffs by type.
Thanks for Iori and Catscradler for code to handle field replacements.

To-do list:
-village placement code [DONE]
-code/text for having no buffs [DONE]
-allow round reduction when player can't afford full removal [DONE]
-tweak judgement formula [ONGOING]
-fill in texts [DONE?]
*/

function dispeller_getmoduleinfo() {
	$info = array(
		"author"=>"`4Th`\$ri`Qce`^bo`&r`^nP`Qho`\$en`4ix",
		"category"=>"Village",
		"description"=>"Allows players to remove buffs, for a price.",
		"download"=>"",
		"name"=>"Dispeller",
		"version"=>"0.95",
		"settings"=>array(
			"city"=>"In which city should the shop appear?, location|".getsetting("villagename", LOCATION_FIELDS),
		),
	);
	return $info;
}

function dispeller_install() {
	module_addhook("village");
	return true;
}

function dispeller_uninstall() {
	return true;
}

function dispeller_dohook($hookname, $args) {
	global $session;

	$city = get_module_setting("city");
	if($hookname == "village") {
		if ($session['user']['location'] == $city) {
			tlschema($args['schemas']['tavernnav']);
			addnav($args["tavernnav"]);
			tlschema();
			addnav("Retsac the Dispeller", "runmodule.php?module=dispeller&op=enter");
		}
		else {
			if (e_rand(0,19) == 0) {
				output("`n`vYou note a sign posted in the square. It says \"`kVisit Retsac the Dispeler in %s for all your disenchantment needs! No hex too strong!`v\"`n", $city);
			}
		}
	}
	return $args;
}

function buff_calc($value){
	global $session;
	$value=preg_replace("/<([A-Za-z0-9]+)\\|([A-Za-z0-9]+)>/", "get_module_pref('\\2','\\1')", $value);
	$value=preg_replace("/<([A-Za-z0-9]+)>/", "\$session['user']['\\1']",$value);
	eval('$value='.$value.";");
	return $value;
}

function calc_rounds($value) {
	if ($value == -1) {
		$roundpoint = 5;
	}
	else {
		$roundpoint = max(floor(($value - 5) / 5), 0);
	}
	return $roundpoint;
}

function dispeller_run() {
	global $session;
	$op = httpget('op');
	$price = httpget('cost');
	$buff = httpget('buff');
	$amt = httpget('amt');
	$gold = ceil($session['user']['level'] / 3) * 13;
	$bob = 0;

	page_header("Retsac the Dispeller");
	switch($op) {
		case "strip":
			if ($price == "gem") {
				if ($session['user']['gems'] > 0) {
					output("`vRetsac takes your `%gem `vand slams his fist down on the cube. Many thin tendrils of smoke come out of it.");
					output("One grabs ahold of you, then another, and soon you're enveloped in a grey cloud. It sort of tingles.`n`n");
					output("Retsac pounds the cube again, and the smoke dissipates. \"`mAll better?`v\" he asks.");
					output("You concede that you do feel more normal. \"`mAnything else? If not, will you please leave? I'm a very busy man.`v\"");
					$session['user']['gems']--;
					strip_buff($buff);
				}
				else {
					output("`vRetsac blinks at your outstretched hand, then rolls his eyes.");
					output("\"`mHaven't got any gems, eh? I can't compete if I don't charge, you know.`v\"`n`n");
					output("Embarrassed, you hang your head, your cheeks flushing with shame.");
				}
			}
			else {
				if ($session['user']['gold'] >= $price) {
					output("`vRetsac takes your `^%s gold `vand slams his fist down on the cube. A few thin tendrils of smoke come out of it.", $price);
					output("They slowly entwine themselves around you, and you feel like you're wearing fog.`n`n");
					output("Retsac pounds the cube again, and the smoke dissipates.\"`mRight, so %s `mis gone. Will there be anything else?`v\"", $session['bufflist'][$buff]['name']);
					output("You ");

					$session['user']['gold'] -= $price;
					strip_buff($buff);
				}
				else {
					output("`v\"`m'ey now,`v\" Retsac growls, \"`myou don't have `^%s gold`m!`v\"", $price);
					$perround = $price/$session['bufflist'][$buff]['rounds'];
					$amt = floor($session['user']['gold'] / $perround);
					$price = $amt * $perround;
					debug("perround: $perround, amount: $amt");
					if ($amt == 0) {
						output("`vRetsac blinks in disbelief, then again in frustration. \"`mThere's nothing I can do if you're broke!`v\" he shouts.");
					}
					else {
						output("\"`mHowever, I can reduce it by %s rounds, for `^%s gold. How does that sound?`v\"", $amt, $price);
						addnav("Reduce", "runmodule.php?module=dispeller&op=reduce&buff=$buff&cost=$price&amt=$amt");
					}
				}
			}
			addnav("Return to shop", "runmodule.php?module=dispeller&op=return");
		break;

		case "reduce":
			$session['user']['gold'] -= $price;
			$session['bufflist'][$buff]['rounds'] -= $amt;
			output("`v\"`mThat's the best I could do for that amount,\" `vRetsac says. \"`mNext time bring more money!`v\"");
			addnav("Return to shop", "runmodule.php?module=dispeller&op=return");
		break;

		case "enter":
			output("`c`b`^Retsac the Dispeller`b`c`n");
			output("`vA sign outside the door proclaims, in large, bright letters, \"`kTired? Ill? Cursed? Retsac the Dispeller can remedy that!`v\"");
			output("You enter the homely shop and look around. The furniture is worn and miscellaneous personal objects are strewn about.");
			output("Cheaply-made signs are stacked on a small table, and what appears to be a wizard's hat hangs upside-down from the ceiling.");
			output("You have to wonder how effective Retsac's treatment is, if he's operating out of his home, as it seems.`n`n");
			output("A door opens and a young man with a scraggly beard walks out, carrying another sign, this one freshly painted.");
			output("He sees you staring and blinks apologetically. \"`mOh, sorry`v\", he says. \"`mJust making a sign, please wait....`v\"`n`n");
			output("Placing the new sign on top of the stack on the table, he sighs and bemoans the difficulties of this competitive world.");
			output("`v\"`mYou've got to advertise if you want to stay ahead of the others,`v\" he explains.`n`n");
			output("You know of no other shop providing this service, and wonder who he is competing with.`n`n");
			output("Retsac digs through a pile of junk under the table until he locates a slightly chipped granite cube, which he sets beside the signs.");
			output("He rests his hand on it and says, \"`mAlright, let's have a look at you.`v\"`n`n");

		case "return":// Yes, we fell through deliberately. Entry text only for enter, navs and buff descriptions for enter AND return/no op.
			/* The buffless need not apply. */			
			if (count($session['bufflist']) == 0) {
				output("`vRetsac squints at you intently. \"`mYou don't need my services,`v\" he declares.");
				output("\"`mNow please leave, I have very important work to do.`v\"`n`n");
				output("As you turn to leave, you see him correcting a misspelled sign.");
			}
		default:// Still falling.
			addnavheader("Remove");
			foreach ($session['bufflist'] as $name => $buff) {
				$rounds = buff_calc($session['bufflist'][$name]['rounds']);
				$cost = $rounds * $gold;

				/* For simplicity's sake, I'm currently assuming that buffs with either expireafterfight
				or survivenewday set will have 1 for the value and also that they won't coexist,
				though that's trusting others' mad logic skillz too much for my taste. */
				if (array_key_exists("expireafterfight", $buff)) {
					$cost = 0;
				}
				if (array_key_exists("survivenewday", $buff)) {
					$cost *= 1.025;
				}

				/* To prevent unnamed buffs making unnamed navs: */
				if (!$session['bufflist'][$name]['name']) {
					$buffname = "`7Unknown";
				}
				else {
					$buffname = $session['bufflist'][$name]['name'];
				}

				/* Generation of navs and related outputs. */
				if ($bob == 0) {
					output("`vRetsac's fingers move across the cube's surface, presumably tracing arcane patterns.");
					$bob++;
				}
				else {
					output("His fingers continue to move, sometimes slowly, sometimes quickly.");
				}

				if ($rounds > 0) {
					addnav(array("%s", $buffname), "runmodule.php?module=dispeller&op=strip&buff=$name&cost=$cost");
					if ($cost == 0) {// If expireafterfight buff somehow still exists...
						output("`v\"`mOh!`v\" he says, \"`mI'll remove %s `mfor free, since it seems you shouldn't still have it! It", $buffname);
					}
					else {
						output("`vHe says, \"`mThe %s `mbuff will cost a mere `^%s gold `mto remove, and", $buffname, $cost);
					}
				}
				else {
					addnav(array("%s", $buffname), "runmodule.php?module=dispeller&op=strip&buff=$name&cost=gem");
					output("`v\"`mThe %s `mbuff is really strong and will cost `%a gem `mto remove, and", $buffname);
				}
				$assess = 0;// In case nothing below modifies it... it should default to 0.

				while(list($key, $val) = each($buff)) {

					/* Handle pesky <field> replacements in formulas: */
					if (strpos($val, '<') || strpos($val, '>')) {
						$val = buff_calc($val);
					}
					debug("key: $key, val: $val");

					switch($key) {
						case "minioncount":// Can be good or bad, for player or badguy... harder to assess than stat multipliers, too.
							$minions = $session['bufflist'][$name]['minioncount'];
							if ($session['bufflist'][$name]['minbadguydamage'] < 0) {// Heals badguy.
								$assess -= round(($minions * $session['bufflist'][$name]['maxgoodguydamage']) / $session['user']['level']) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
							elseif ($session['bufflist'][$name]['maxbadguydamage'] > 0) {// Harms badguy.
								$assess += round(($minions * $session['bufflist'][$name]['maxbadguydamage']) / $session['user']['level']) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
							elseif ($session['bufflist'][$name]['mingoodguydamage'] < 0) {// Heals goodguy.
								$assess -= round(($minions * $session['bufflist'][$name]['maxgoodguydamage']) / ceil($session['user']['level'] / 2)) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
							elseif ($session['bufflist'][$name]['maxgoodguydamage'] > 0) {// Harms goodguy.
								$assess -= round(($minions * $session['bufflist'][$name]['maxgoodguydamage']) / $session['user']['level']) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
						break;

						case "badguydmgmod": case "badguydefmod": case "badguyatkmod":// Under 1: greatly hinders badguy, over 1: helps it.
							if ($val < 1) {
								$assess += max(1, floor(($val - 1) / 0.25)) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
							elseif ($val > 1) {
								$assess -= round((1 - $val) * 10) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
						break;

						case "dmgmod": case "defmod": case "atkmod":// Over 1: helps player, under 1: greatly hinders.
							if ($val > 1) {
								$assess += max(1, floor(($val - 1) / 0.25)) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
							elseif ($val < 1) {
								$assess -= round((1 - $val) * 10) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
						break;

						case "regen":// Negative regen damages the player.
							if ($val > 0) {
								$assess += round($val / $session['user']['level']) * $session['bufflist'][$name]['rounds'];
							}
							elseif ($val < 0) {
								$assess -= round($val / $session['user']['level']) * $session['bufflist'][$name]['rounds'];
							}
						break;

						case "damageshield":// This is only good, even with negative values.
							if ($val != 0) {
								$assess += max(1, round($val / 5)) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
						break;

						case "lifetap":
							if ($val <= -1) {// One hundred percent or better damage absorption - i.e., invincibility.
								$assess += 20 + calc_rounds($session['bufflist'][$name]['rounds']);
							}
							elseif ($val < 0) {
								$assess += max(1, abs($val * 20)) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
							elseif ($val > 0) {
								$assess += max(1, $val * 10) + calc_rounds($session['bufflist'][$name]['rounds']);
							}
						break;

						case "invulnerable":// Ultimate buff flag, hard to top...
							if ($val != 0) {
								$assess += round($session['bufflist'][$name]['rounds'] * 2.5);
							}
						break;

						case (strpos($key, 'tempstat-')):// Captures all tempstats, none of which are modifiers. The hyphen excludes 'tempstats_calculated'.
							if ($val > 0) {
								$assess += min($val + calc_rounds($session['bufflist'][$name]['rounds']), 20);
							}
						break;
					}

					/* Begin processing assessments for judgement, based on sum of $assess. */
					if ($assess > 20) {
							$judge = "`b`#amazing`b`m!";
					}
					elseif ($assess > 5) {
						$judge = "`#pretty good`m.";
					}
					elseif ($assess > 0) {
						$judge = "`^beneficial`m.";
					}
					elseif ($assess == 0) {
						$judge = "`7nothing special`m.";
					}
					elseif ($assess < -20) {
						$judge = "`b`\$terrible`b`m!";
					}
					elseif ($assess < -5) {
						$judge = "`\$rather nasty`m.";
					}
					elseif ($assess < 0) {
						$judge = "`4harmful`m.";
					}

					/* Different messages for race, specialty, and mount buffs. */
					if (strpos($session['bufflist'][$name]['schema'], 'race')) {
						$judge = translate("`Mthe power of your race`m. I can suppress it, but it'll probably come back in a day or so.");
					}
					elseif (strpos($session['bufflist'][$name]['schema'], 'specialty')) {
						$judge = translate("`Mself-effected`m. Did you do this yourself?");
					}
					elseif ($session['bufflist'][$name]['schema'] == 'mounts') {
						$judge = translate("`Myour mount`m. You could just sell it, if you want to be rid of it.");
					}
				}
				debug("assess: $assess, judge: $judge, name: $name");
				output("appears to be %s`v\"", $judge);
				output_notl("`n`n");
			}
		break;//Just to see the end of the switch() in my nesting ;)
	}

	addnavheader("Never mind");
	villagenav();

	page_footer();
}

?>