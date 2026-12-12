<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// The Spelling Bee's pages after the intro. In 1.1.2 these were runmodule.php pages; on Resurrection they are steps
// of the forest event (GET links on forest.php, as the bundled events use), run from spellingbee_runevent().

/** The three rounds: for each, the four words, each with its question, its four spellings and the right one. */
function spellingbee_words($stage) {
	$words = array(
		1=>array(
			array("q"=>"`3What is it called when part of a flower is being fertilized?`n`n",
				"c"=>array("polinatting","polinating","pollinating","pollinatting"), "a"=>2),
			array("q"=>"`3What is it called when something is done with unintentional lack of care?`n`n",
				"c"=>array("inadvertently","inadvertantlly","inadvertentlly","inadvertantly"), "a"=>0),
			array("q"=>"`3What is it called when you don't have enough of something?`n`n",
				"c"=>array("insuficient","insuficiant","insufficient","insufficiant"), "a"=>2),
			array("q"=>"`3What is it called when something occurs from time to time?`n`n",
				"c"=>array("occasionaly","occassionally","ocassionaly","occasionally"), "a"=>3),
		),
		2=>array(
			array("q"=>"`3What is it called when you keep something cold?`n`n",
				"c"=>array("refrigerated","refridgerated","refrigarated","refridgarated"), "a"=>0),
			array("q"=>"`3What is it called when something is done right away?`n`n",
				"c"=>array("imediately","immediately","imediatly","immediatly"), "a"=>1),
			array("q"=>"`3What is it called when you have lost awareness?`n`n",
				"c"=>array("unconciousnes","unconsciousness","unconsciousnes","unconciousness"), "a"=>1),
			array("q"=>"What is it called when something is dispersed almost to the point of disappearing`3?`n`n",
				"c"=>array("dissippates","dissipates","disapates","disappates"), "a"=>1),
		),
		3=>array(
			array("q"=>"`3What is it when you roam about in search of pleasure?`n`n",
				"c"=>array("galavanting","gallavanting","galivanting","gallivanting"), "a"=>3),
			array("q"=>"`3What is it when you ask for help?`n`n",
				"c"=>array("assistance","asistance","assisstance","asisstance"), "a"=>0),
			array("q"=>"`3What is a favorable circumstance? ?`n`n",
				"c"=>array("opportunity","opprotunity","oportunity","oprotunity"), "a"=>0),
			array("q"=>"What is it when something said is incomprehensible`3?`n`n",
				"c"=>array("uninteligably","unintelligably","uninteligibly","unintelligibly"), "a"=>3),
		),
	);
	return $words[$stage];
}

function spellingbee_banner() {
	output("`n`c`b`^T`!h`^e `!S`^p`!e`^l`!l`^i`!n`^g `!B`^e`!e`0`c`b");
}

/**
 * Shows one question: a random word of the round, its four spellings in a shuffled order. The position of the right
 * spelling is kept on the server (the "answer" pref); the links carry only the question number and the position
 * picked, so the right answer cannot be read from a link.
 */
function spellingbee_question($stage) {
	$words = spellingbee_words($stage);
	$word = $words[e_rand(0,3)];
	$order = array(0,1,2,3);
	for ($i=3; $i>0; $i--) {
		$j = e_rand(0,$i);
		$swap = $order[$i];
		$order[$i] = $order[$j];
		$order[$j] = $swap;
	}
	output("`@Choose the correct spelling of the following word:`n`n");
	addnav("Choose");
	output($word['q']);
	output_notl("`#");
	foreach ($order as $position=>$choice) {
		$number = $position+1;
		if ($choice == $word['a']) set_module_pref("answer",$number,"spellingbee");
		output_notl("%s) %s`n", $number, $word['c'][$choice]);
		addnav(array("%s) %s", $number, $word['c'][$choice]), "forest.php?op=answer&q=".$stage."&pick=".$number);
	}
	set_module_pref("stage",$stage,"spellingbee");
	addnav("Or Instead...");
	addnav("Smoosh the Snobbish Bee!","forest.php?op=attack");
}

/** The contest is over (won, lost or left for a fight): no question is open any more. */
function spellingbee_endcontest() {
	set_module_pref("stage",0,"spellingbee");
	clear_module_pref("answer","spellingbee");
}

/** Hand the bee fight to the forest. False (nothing stored) when the forest would not start one now. */
function spellingbee_startfight(): bool {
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
	$level = (int)$session['user']['level']-1;
	if ($level<=0) $level=1;
	$health = max(1, (int)round($session['user']['maxhitpoints']*1,0));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>"`!S`^p`!e`^l`!l`^i`!n`^g `!B`^e`!e",
		"creaturelevel"=>$level,
		"creatureweapon"=>translate_inline(" a nerdy stinger"),
		"creatureattack"=>(int)round($session['user']['attack']*1.2),
		"creaturedefense"=>(int)round($session['user']['defense']*0.9),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		// The original's rewards (experience, 1 gold) are paid by the victory hook.
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("`4Oh No! You're allergic to bee stings and you've died from one!"),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>translate_inline("Smooshing a spelling bee earns you no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "spellingbee");
	return true;
}

function spellingbee_page($op) {
	global $session;
if($op=="continue"){
	output("`n`c`b`^T`!h`^e `!S`^p`!e`^l`!l`^i`!n`^g `!B`^e`!e`0`c`b`n`n");
	output("`@Still confused by the strange situation you suddenly find yourself in, you ask the bee to explain what is going on.`n`n");
	output("Perhaps more surprising than the fact that you think the bee is going to talk, is the fact that the bee does!");
	output("And he responds with the most snobbish attitude you could ever imagine to hear from a talking bee...`n`n");
	output("`7'My name is Professor Riah, PhD.");
	output("You are obviously a contestant in the `^First Annual Forest Spelling Bee`7.'`n`n");
	output("`7Here are the rules:");
	output("You are in the final round of the contest.");
	output("The current leader spelled two words correctly.");
	output("If you can spell the next three words correctly, you will win.");
	output("There's no such thing as a tie though, so if you only get two words correct you will lose.'`n`n");
	output("`7'Are you ready for the next word?'`n`n");
	output("`@You have three choices.`n`n");
	output("If you want to compete in the competition, you can just nod your head and say `Q'Yes'`@.`n");
	output("If you want to leave, you can just `QWalk Away`@.`n");
	output("If you realize how stupid spelling bees are, you can `QSmoosh the Snobbish Professor Riah, PhD`@.`n");
	addnav("Options");
	addnav("Yes, I will compete","forest.php?op=question1");
	addnav("No, I'm going back to the forest","forest.php?op=leavebee");
	addnav("Smoosh the Snobbish Bee!","forest.php?op=attack");
}elseif($op=="question1"){
	spellingbee_banner();
	output("`c`b`7Question One`0`c`b`n`n");
	clear_module_pref("answer","spellingbee");
	spellingbee_question(1);
}elseif($op=="answer"){
	$stage = (int)get_module_pref("stage","spellingbee");
	$answer = (int)get_module_pref("answer","spellingbee");
	$q = (int)httpget('q');
	$pick = (int)httpget('pick');
	if ($stage < 1 || $stage > 3 || $answer < 1) {
		// No question is open (the contest is over, e.g. a reload of a result page): the event ends.
		output("`@The stage is empty and the crowd has gone home.`n`n");
		spellingbee_endcontest();
		$session['user']['specialinc']="";
		addnav("Back to the Forest","forest.php");
	}elseif ($q != $stage){
		// A link from an earlier page (a reload): the bee repeats the current round with a fresh word.
		spellingbee_banner();
		output("`c`b`7Question %s`0`c`b`n", $stage);
		output("`7Professor Riah sighs and taps his monocle. 'Do try to keep up.'`n`n");
		clear_module_pref("answer","spellingbee");
		spellingbee_question($stage);
	}elseif ($pick != $answer){
		spellingbee_endcontest();
		output("`n`c`b`^T`!h`^e `!S`^p`!e`^l`!l`^i`!n`^g `!B`^e`!e`0`c`b`n");
		output("`c`b`^Wrong Answer!`0`b`c`n");
		output("`@You shake your head in disbelief as you realize you spelled it wrong.");
		output("Before you get a chance to ask for the correct answer, you are shuffled off the stage to watch the winning animal rise to collect the Spelling Bee Trophy.");
		output("You can't believe it, but the winner of the competition is a `7Chicken`@!`n`n");
		output("Oh well... for wasting everyone's time you `^lose a forest fight`@.");
		// turns is an unsigned column (the doc's Notes: 1.1.2 could go to -1).
		if ($session['user']['turns'] > 0) $session['user']['turns']--;
		addnews("%s`@ lost in a `^Spelling Bee `@to a `7Chicken`@!",$session['user']['name']);
		addnav("Continue","forest.php?op=leavebee");
	}elseif ($stage == 1){
		clear_module_pref("answer","spellingbee");
		spellingbee_banner();
		output("`c`b`7Question Two`0`c`b`n");
		output("`b`^Correct!`0`b`n`n");
		output("`7Dr. Riah does not seem too impressed, but the forest animals give a quiet cheer to encourage you.");
		output("You're doing great and ready for the next word...`n`n");
		spellingbee_question(2);
	}elseif ($stage == 2){
		clear_module_pref("answer","spellingbee");
		spellingbee_banner();
		output("`c`b`7Question Three`0`c`b`n");
		output("`b`^Correct!`0`b`n`n");
		output("`7Once again, Dr. Riah does not seem too impressed, but the forest animals give a slightly louder cheer to encourage you.");
		output("This is it!");
		output("The final spelling word...`n`n");
		spellingbee_question(3);
	}else{
		spellingbee_endcontest();
		increment_module_setting("annualnumb",1,"spellingbee");
		$numberpost=array("th","st","nd","rd","th");
		$numbwin=(int)get_module_setting("annualnumb","spellingbee");
		if ($numbwin>10 && $numbwin<14) $numbwin=4;
		else $numbwin=$numbwin-(intdiv($numbwin,10)*10);
		if ($numbwin>=4) $numbwin=4;
		output("`n`c`b`^T`!h`^e `!S`^p`!e`^l`!l`^i`!n`^g `!B`^e`!e`0`c`b`n");
		output("`c`b`^You Won!`0`b`c`n");
		output("`@All the forest animals cheer!`n`n");
		$goldgain=(int)($session['user']['level']*50+200);
		$session['user']['gold']+=$goldgain;
		output("You go to collect your prize and find the trophy is made of pure gold!");
		output("By melting it down, you find that it's worth `^%s gold`@!!`n`n",$goldgain);
		output("In addition, you feel so good you have `^2 more forest fights`@!");
		$session['user']['turns']+=2;
		addnews("`@%s won the `^%s%s Interspecies Spelling Bee `@in the forest!",$session['user']['name'],get_module_setting("annualnumb","spellingbee"),$numberpost[$numbwin]);
		addnav("Continue","forest.php?op=leavebee");
	}
}elseif ($op=="attack") {
	spellingbee_endcontest();
	// The fight is handed to the forest: this page ends the event and links to the forest's fight page.
	if (!spellingbee_startfight()) {
		// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
		output("`n`@Professor Riah sees you coming, adjusts his monocle with great dignity, and buzzes off over the crowd.`n`n");
		addnav("Back to the Forest","forest.php");
	} else {
		output("`n`@You march across the stage towards the Snobbish Professor Riah, PhD, who raises his nerdy stinger.`n`n");
		addnav("Smoosh the Spelling Bee","forest.php?op=fight");
	}
}elseif ($op=='leavebee') {
	spellingbee_endcontest();
	output("`n`@You turn back to the thick of the forest, thinking that this was a strange day.");
	output("In particular, you reflect on some of the strange activities of the animals in the forest.");
	output("And then you suddenly understand and you recall the joke...`n`n");
	switch(e_rand(1,4)){
		case 1:
			output("`QWhat is black and white and red all over?`n`n");
			output("`QA Zebra with a Sunburn!");
		break;
		case 2:
			output("`QA snail went to a car dealer and proceeded to order a car.");
			output("The snail mentions that he wants an S on both sides and on the hood and the trunk.`n`n");
			output("'What is the S for? Is it for snail?' asked the salesman.`n`n");
			output("No! I want people to say 'Gee whiz, look at that S car go!'");
		break;
		case 3:
			output("`QA termite walks into a bar, sits down, and asks 'Is the Bartender here?'`n`n");
			output("Get it? Is the bar nice and tender at this spot...");
		break;
		case 4:
			output("`QA man walks into a bar with a dog and tells everyone that his dog can talk.`n");
			output("The man proceeds to prove his claim by asking the dog 3 questions.`n`n");
			output("What is on top of a house?`n");
			output("The dog replies '`@roof!`Q'`n`n");
			output("What is on a tree?`n");
			output("The dog replies '`@bark!`Q'`n`n");
			output("Who is the greatest baseball player ever?`n");
			output("The dog sits up proudly and says '`@Ruth!`Q'`n`n");
			output("The man and his dog are promptly kicked out of the bar.`n");
			output("The dog leans over to the man and, somewhat frustrated, says '`@Do you think I should have said DiMaggio?`Q'`n`n");
		break;
	}
	$session['user']['specialinc']="";
	addnav("Back to the Forest","forest.php");
}else{
	// No other step: the event ends.
	spellingbee_endcontest();
	$session['user']['specialinc']="";
}
}
