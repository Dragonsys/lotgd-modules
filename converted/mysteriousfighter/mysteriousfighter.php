<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function mysteriousfighter_getmoduleinfo() {
	$info = array(
		"name"=>"mysteriousfighter",
		"version"=>"1.0.1",
		"author"=>"`4Th`\$ri`Qce`^bo`&r`^nP`Qho`\$en`4ix`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mysteriousfighter/mysteriousfighter.zip",
		"description"=>"For fans of 8-bit Theatre, this forest event should be good for some laughs."
	);
	return $info;
}

function mysteriousfighter_install() {
	module_addeventhook("forest", "return 100;");
	return true;
}

function mysteriousfighter_uninstall() {
	return true;
}

function mysteriousfighter_dohook($hookname,$args) {
	return $args;
}

function mysteriousfighter_runevent($type,$link) {
	global $session;
	$from = "forest.php?";
	page_header("The Fighter");
	$session['user']['specialinc'] = "module:mysteriousfighter";
	$op = httpget('op');

	if ($op == "" || $op == "search") {
		output("`&You are minding your own business when you are accosted by a stranger with `\$red armor and hair`&!`n`n");
		output("\"`\$Halt, vile fiend!`&\", he cries.`n`n");
		output("\"Huh?,\" you reply, being at the top of your game.`n`n");
		output("\"`\$What?`&\"`n`n");
		output("\"Just leave me alone,\" you say irritably. You don't have time for this moron.`n`n");
		output("\"`\$That's just what you `bwant`b me to think!`&\", he says, raising his arms over his head for some reason. \"`\$Well, the joke's on you! I'm not thinking at all!`&\"`n`n");
		output("You feel that this is a statement of the obvious, and start to back away.`n`n");
		output("\"`\$Halt, vile fiend!`&\", he cries.`n`n");
		output("\"You already said that!\" you exclaim.`n`n");
		output("\"`\$Said what?`&\" The stranger scratches his head, focusing intently on a patch of ground.`n`n");
		output("You consider your options. Though he's clearly insane, and has an I.Q. you could count on one hand, he also has a pair of wicked-looking swords.");

		addnav("Talk to him", $from."op=talk");
		addnav("Escape", $from."op=escape");
	}

	elseif($op == "talk") {
		output("`&\"Who are you, anyway?\" you ask.`n`n");
		output("The stranger thinks for a few minutes, then says \"`\$I'm a Bright Warrior!`&\"`n`n");
		output("You disagree but choose not to say anything.`n`n");
		output("\"`\$I'm looking for my friends. Er... I think they got lost.`&\"`n`n");
		output("He looks around in a manner that suggests that `ihe`i is the one who got lost.`n`n");
		output("Though he's obviously stupid and possibly a maniac, you can't help feeling a bit sorry for him.");

		addnav("Offer to help", $from."op=help");
		addnav("Go on your way", $from."op=escape");
	}

	elseif ($op == "help") {
		output("`&After what seems like hours of searching, you find");
		switch(e_rand(1,6)) {
			case 1://find Thief, lose gold
				output("an `6Elf `&wearing funny shoes. He seems to calculate the value of everything you own, including yourself, at a glance.`n`n");
				output("\"`\$Thief!`&\" the fighter shouts.`n`nYou ready your %s`&, but he restrains you.`n`n", $session['user']['weapon']);
				output("\"`\$It's okay, he's my friend!`&\"`n`nYou nod sagely. Somehow, this seems appropriate.`n`n");
				output("Glad to be relieved of your burden, you go on your way. After some time, you check your pockets...");
				if($session['user']['gold'] > 10) {
					$loss = e_rand(1,$session['user']['gold']);
					$session['user']['gold'] -= $loss;
					output("You've lost `^%s `&of your `^gold`&!", translate_inline($session['user']['gold'] == 0 ? "`ball`b" : $loss));
				}
				else {
					output("Apparently you weren't worth the thief's time.");
				}
			break;

			case 2://find Red Mage - gain skills OR experience
				output("a man wearing a red cape and a red hat with a feather in it.");
				output("For some reason, he says \"`\$Dun dun `bdun`b!`&\" when he sees you.`n`n");
				output("After chatting with the fighter for a few minutes, he decides to show his appreciation by ");
				if (is_module_active("specialtydarkarts") && is_module_active("specialtymysticpower") && is_module_active("specialtythiefskills" && "bob" == "dog")) {
					$da = (int)get_module_pref("uses", "specialtydarkarts") + 1;
					set_module_pref("uses", $da, "specialtydarkarts");
					$mp = (int)get_module_pref("uses", "specialtymysticpower") + 1;
					set_module_pref("uses", $mp, "specialtymysticpower");
					$ts = (int)get_module_pref("uses", "specialtythiefskills") + 1;
					set_module_pref("uses", $ts, "specialtythiefskills");
					output("teaching you some skills! You feel incredibly versatile.");
				}
				else {
					$session['user']['experience'] = (int)round($session['user']['experience'] * 1.04);
					output("showing you how to maximize your penalty/bonus ratio and some other things you don't understand.");
					output("You feel a bit smarter anyway.");
				}
			break;

			case 3://find Black Mage, lose health
				output("a smelly person wearing a wide-brimmed straw hat and a soiled blue robe.");
				output("All you can see of his face is a pair of malevolent eyes, currently slitted and pointing at you.`n`n");
				output("\"`4Great, just great,`&\" he mutters.`n`n");
				output("\"`\$Hiya! You were lost, but this %s helped me find you!`&\" the fighter says.`n`n", translate_inline($session['user']['sex'] ? "chick" : "dude"));
				output("You can feel the heat of the new person's stare, and decide to run!`n`n");
				output("As you turn, you");
				if (e_rand(1,3) == 1) {
					$session['user']['hitpoints'] = (int)round($session['user']['hitpoints'] * 0.5);
					output("feel a knife blade stick in your back! Fortunately, it didn't go in very deeply.");
				}
				else {
					output("see the smelly man try to stick his knife in the fighter's back. Well, whatever the reason, you are sure that they'll sort it out themselves.");
				}
			break;

			case 4://find White Mage and Black Belt, gain buff
				output("a woman wearing a white robe and a bare-chested man in blue pants.`n`n\"Oh, no!\" the woman sighs.`n`n");
				output("\"`\$Hiya!`&\" the fighter replies. \"`\$Um... the others are lost, but this person has been helping me look for them!`&\"`n`n");
				if (e_rand(1,2) == 1) {
					output("The woman thanks you for your assistance, and casts a spell of protection on you!");
					apply_buff('protect',
						array(
							"name"=>"`^Protect`0",
							"rounds"=>10,
							"roundmsg"=>"You are protected by the spell.",
							"wearoff"=>"The protection spell wears off.",
							"defmod"=>2,
							"schema"=>"module-mysteriousfighter",
						)
					);
				}
				else {
					output("The man thanks you for your assistance, and teaches you a technique to counter enemy attacks!");
					apply_buff('counter',
						array(
							"name"=>"`!Counter`0",
							"rounds"=>10,
							"roundmsg"=>"You prepare for {badguy}'s attack!",
							"wearoff"=>"You forget the technique.",
							"damageshield"=>2,
							"effectmsg"=>"Your counterattack is triggered, and you return {damage} damage!",
							"effectfailmsg"=>"There is nothing to counter!",
							// Resurrection's training and PvP refuse a damageshield buff without effectnodmgmsg; empty adds no text.
							"effectnodmgmsg"=>"",
							"schema"=>"module-mysteriousfighter",
						)
					);
				}
			break;

			case 5://find nobody, lose a turn
				output("that you are even more lost than before. Insisting that you really must be on your way, you leave the stranger.");
				if ($session['user']['turns'] > 0) $session['user']['turns']--;
			break;

			case 6://find Garland?
				output("a man wearing rather intimidating spiky armor and a horned helmet!`n`n");
				output("\"`b`4Out of my way, fools! They'll be here any minute!`b`&\" he says in a well-rehearsed villain's voice, charging past you.`n`n");
				output("\"`\$Yay!`&\" says the fighter.`n`n");
				output("Utterly perplexed, you wonder who the spiky-armored man is running from.`n`n");
				output("The fighter scratches his head. \"`\$I think I know that guy...`&\"`n`n");
				output("Hastily seizing the opportunity, you congratulate the fighter on finding one of his friends, and set off at a brisk trot.`n`n");
				output("You hear some faint giggling echoing through the forest, but you never see the source.");
			break;
		}
	}

	elseif($op == "escape") {
		output("`n`n`&You thank the stranger for his time and walk away, leaving him confused.");
		$session['user']['specialinc'] = "";
		addnav("Return to the forest", "forest.php");
	}
}

function mysteriousfighter_run() {}
