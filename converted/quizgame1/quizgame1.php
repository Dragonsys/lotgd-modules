<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Module Name: quizgame1.php
Category: Village
Worktitle: Quiz Game 1
Version: 3.0
Author: DaveS
Date:  February 6, 2006
Modified from an original program by DaveS and Kestrel Sky with debugging by Niksolo

Description: 
Encourages new players to explore the realm to win a prize.  Set with questions based purely on
core modules.  This is a little different from the basic quiz in the Quiz Loader program.

Hooks into the Quiz Loader Module for even more fun but can stand alone.
v3.01  fixed $error and missing module_addhook
v3.02  simple typos fixed
v3.03  fixed spelling error on line 278
*/
function quizgame1_getmoduleinfo() {
	$info = array(
		"name"=>"Quiz Game 1",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"version"=>"4.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/quizgame1/quizgame1.zip",
		"vertxtloc"=>"",
		"settings"=>array(
			"Quiz Game 1,title",
			"goldaward"=>"Gold Awarded,int|100",
			"gemaward"=>"Gems Awarded,int|1",
			"quizname"=>"What is the name of the quiz?,text|New Player Exam",
			"announce1"=>"First line of your description of this quiz,text|Although the kingdom can be scary at the start",
			"announce2"=>"Second line of your description of this quiz,text|You'll be stronger and faster the more you explore.",
			"announce3"=>"Third line of your description of this quiz,text|Strengthen your mind, open your heart",
			"announce4"=>"Fourth line of your description of this quiz,text|Make new friends and you'll learn much more.",
			"quizgame1loc"=>"Where does the Quiz Office appear?,string,50|".getsetting("villagename", LOCATION_FIELDS),
			"Only needed if not using quizload module,note",
			"titleyes"=>"Would you like to offer a title for completing this quiz?,bool|0",
			"titleto"=>"What title would you like to use? (no spaces),text|LilSlayer",
			"limitwin"=>"If you wish to limit to a certain number of winners; how many?,int|-1",
			"Set to -1 if you do not want a limit to the number of winners,note",
			"currentwin"=>"How many winners are there so far?,int|0",
			"limitlong"=>"If you wish to autoclose the quiz; how many game days until it closes?,int|-1",
			"Set to -1 if you do not want the quiz to autoclose,note",
			"currentlong"=>"How many days has this quiz been open so far?,int|0",
			"quizhold"=>"Close the quiz?,bool|0",
			"resetquiz"=>"Reload the quiz at the next day?,bool|0",
			"This will reset and open everything at next newday so use it only if you are ready with a new quiz,note",
			"Question 1,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle1a"=>"What is the first line of riddle 1?,text|You can rent a room here for the night,",
			"riddle1b"=>"What is the second line of riddle 1?,text|Hear Seth the bard sing after dark,",
			"riddle1c"=>"What is the third line of riddle 1?,text|Chat with Violet by the warm firelight,",
			"riddle1d"=>"What is the fourth line of riddle 1?,text|Safe from the forest's growl and bark.",
			"riddle1e"=>"What is the fifth line of riddle 1?,text|What is this place?",
			"answer1"=>"What is the correct answer?,text|Inn",
			"letter1"=>"Which letter in the answer starts with the letter I?,range,1,20,1|1",
			"reminder1"=>"Where is the answer to this question from?,text|The Inn Description",
			"wrong1a"=>"What is wrong answer 1?,text|Bank",
			"wrong1b"=>"What is wrong answer 2?,text|Stables",
			"wrong1c"=>"What is wrong answer 3?,text|Healer's Hut",
			"wrong1d"=>"What is wrong answer 4?,text|Armor Shop",
			"wrong1e"=>"What is wrong answer 5?,text|Weapon Shop",
			"wrong1f"=>"What is wrong answer 6?,text|Gardens",
			"wrong1g"=>"What is wrong answer 7?,text|Mercenary Camp",
			"wrong1h"=>"What is wrong answer 8?,text|Hall of Fame",
			"wrong1i"=>"What is wrong answer 9?,text|Training Grounds",
			"quizzer1"=>"Person asking question 1,text|Violet",
			"sexofq1"=>"What is the sex of Person 1?,enum,0,Female,1,Male|0",
			"Question 2,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle2a"=>"What is the first line of riddle 2?,text|Go here to find the Dark Bowl of water",
			"riddle2b"=>"What is the second line of riddle 2?,text|That sits on a silver tray",
			"riddle2c"=>"What is the third line of riddle 2?,text|You can talk to the dead",
			"riddle2d"=>"What is the fourth line of riddle 2?,text|Instead of waiting for a new day.",
			"riddle2e"=>"What is the fifth line of riddle 2?,text|",
			"answer2"=>"What is the correct answer?,text|Gypsy Hut",
			"letter2"=>"Which letter in the answer starts with the letter U?,range,1,20,1|7",
			"reminder2"=>"Where is the answer to this question from?,text|Gypsy Hut Description",
			"wrong2a"=>"What is wrong answer 1?,text|Ramius",
			"wrong2b"=>"What is wrong answer 2?,text|Hades",
			"wrong2c"=>"What is wrong answer 3?,text|Crystal Ball Palace",
			"wrong2d"=>"What is wrong answer 4?,text|Seance",
			"wrong2e"=>"What is wrong answer 5?,text|Monkey's Paw",
			"wrong2f"=>"What is wrong answer 6?,text|Scrying Tent",
			"wrong2g"=>"What is wrong answer 7?,text|Palantir",
			"wrong2h"=>"What is wrong answer 8?,text|Oracle",
			"wrong2i"=>"What is wrong answer 9?,text|Cemetery",
			"quizzer2"=>"Person asking question 2,text|Franken",
			"sexofq2"=>"What is the sex of Person 2?,enum,0,Female,1,Male|1",
			"Question 3,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle3a"=>"What is the first line of riddle 3?,text|Play with the pets",
			"riddle3b"=>"What is the second line of riddle 3?,text|And you might get a prize.",
			"riddle3c"=>"What is the third line of riddle 3?,text|Get called a fancier",
			"riddle3d"=>"What is the fourth line of riddle 3?,text|If you attempt too many tries.",
			"riddle3e"=>"What is the fifth line of riddle 3?,text|Who owns the pets?",
			"answer3"=>"What is the correct answer?,text|Crazy Audrey",
			"letter3"=>"Which letter in the answer starts with the letter D?,range,1,20,1|8",
			"reminder3"=>"Where is the answer to this question from?,text|Crazy Audrey Description",
			"wrong3a"=>"What is wrong answer 1?,text|Spicy Silvia",
			"wrong3b"=>"What is wrong answer 2?,text|Bard Seth",
			"wrong3c"=>"What is wrong answer 3?,text|Green Dragon Doug",
			"wrong3d"=>"What is wrong answer 4?,text|Smelly Merrik",
			"wrong3e"=>"What is wrong answer 5?,text|Sleepy Elessa",
			"wrong3f"=>"What is wrong answer 6?,text|Barmaid Violet",
			"wrong3g"=>"What is wrong answer 7?,text|Chef Saucy",
			"wrong3h"=>"What is wrong answer 8?,text|Husbandry Master Dot",
			"wrong3i"=>"What is wrong answer 9?,text|Sweet Wesley",
			"quizzer3"=>"Person asking question 3,text|Buttercup",
			"Question 4,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle4a"=>"What is the first line of riddle 4?,text|If you find this grim tavern",
			"riddle4b"=>"What is the second line of riddle 4?,text|On your trips to the forest",
			"riddle4c"=>"What is the third line of riddle 4?,text|You can look at other people",
			"riddle4d"=>"What is the fourth line of riddle 4?,text|to see who's the poorest!",
			"riddle4e"=>"What is the fifth line of riddle 4?,text|",
			"answer4"=>"What is the correct answer?,text|Darkhorse",
			"letter4"=>"Which letter in the answer starts with the letter K?,range,1,20,1|4",
			"reminder4"=>"Where is the answer to this question from?,text|Darkhorse Tavern",
			"wrong4a"=>"What is wrong answer 1?,text|Hillbilly",
			"wrong4b"=>"What is wrong answer 2?,text|Eat At Joe's",
			"wrong4c"=>"What is wrong answer 3?,text|Cedrick",
			"wrong4d"=>"What is wrong answer 4?,text|Ye Olde Inn",
			"wrong4e"=>"What is wrong answer 5?,text|Boar's Head",
			"wrong4f"=>"What is wrong answer 6?,text|Red Dragon",
			"wrong4g"=>"What is wrong answer 7?,text|Mead and Stead",
			"wrong4h"=>"What is wrong answer 8?,text|Serf's Up",
			"wrong4i"=>"What is wrong answer 9?,text|Cornerstone",
			"quizzer4"=>"Person asking question 4,text|The Barkeeper",
			"Question 5,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle5a"=>"What is the first line of riddle 5?,text|You will need to improve your might..",
			"riddle5b"=>"What is the second line of riddle 5?,text|The dragon is the ultimate fight.",
			"riddle5c"=>"What is the third line of riddle 5?,text|When you're level 15 you will find your foe;",
			"riddle5d"=>"What is the fourth line of riddle 5?,text|But where is the great beast? This is where you go!",
			"riddle5e"=>"What is the fifth line of riddle 5?,text|",
			"answer5"=>"What is the correct answer?,text|Forest",
			"letter5"=>"Which letter in the answer starts with the letter R?,range,1,20,1|3",
			"reminder5"=>"Where is the answer to this question from?,text|The dragon's in the forest.",
			"wrong5a"=>"What is wrong answer 1?,text|Courtyard",
			"wrong5b"=>"What is wrong answer 2?,text|Degolburg",
			"wrong5c"=>"What is wrong answer 3?,text|Loveshack",
			"wrong5d"=>"What is wrong answer 4?,text|Underworld",
			"wrong5e"=>"What is wrong answer 5?,text|Hall of Fame",
			"wrong5f"=>"What is wrong answer 6?,text|Gardens",
			"wrong5g"=>"What is wrong answer 7?,text|Estates",
			"wrong5h"=>"What is wrong answer 8?,text|Fields",
			"wrong5i"=>"What is wrong answer 9?,text|Forum",
			"quizzer5"=>"Person asking question 5,text|Dragonslayer Doug",
			"Question 6,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle6a"=>"What is the first line of riddle 6?,text|Play with RSP Gnome",
			"riddle6b"=>"What is the second line of riddle 6?,text|For honor and fame",
			"riddle6c"=>"What is the third line of riddle 6?,text|This winner against scissors",
			"riddle6d"=>"What is the fourth line of riddle 6?,text|Will help win his game.",
			"riddle6e"=>"What is the fifth line of riddle 6?,text|",
			"answer6"=>"What is the correct answer?,text|Rock",
			"letter6"=>"Which letter in the answer starts with the letter C?,range,1,20,1|3",
			"reminder6"=>"Where is the answer to this question from?,text|Rock always beats scissors",
			"wrong6a"=>"What is wrong answer 1?,text|Candy",
			"wrong6b"=>"What is wrong answer 2?,text|Scissors",
			"wrong6c"=>"What is wrong answer 3?,text|Bomb",
			"wrong6d"=>"What is wrong answer 4?,text|Water",
			"wrong6e"=>"What is wrong answer 5?,text|Rust",
			"wrong6f"=>"What is wrong answer 6?,text|Lightning",
			"wrong6g"=>"What is wrong answer 7?,text|Paper",
			"wrong6h"=>"What is wrong answer 8?,text|Mead",
			"wrong6i"=>"What is wrong answer 9?,text|Mutton",
			"quizzer6"=>"Person asking question 6,text|The RPG Gnome",
			"Question 7,title",
			"Leave extra lines blank if there is no additional text,note",
			"riddle7a"=>"What is the first line of riddle 7?,text|Keep your gold from the thief's hand,",
			"riddle7b"=>"What is the second line of riddle 7?,text|Deposit it here, it will wait for you.",
			"riddle7c"=>"What is the third line of riddle 7?,text|Borrow a little or save a grand,",
			"riddle7d"=>"What is the fourth line of riddle 7?,text|And watch it grow the whole year through.",
			"riddle7e"=>"What is the fifth line of riddle 7?,text|Where do you go?",
			"answer7"=>"What is the correct answer?,text|Bank",
			"letter7"=>"Which letter in the answer starts with the letter N?,range,1,20,1|3",
			"reminder7"=>"Where is the answer to this question from?,text|The Bank",
			"wrong7a"=>"What is wrong answer 1?,text|Stables",
			"wrong7b"=>"What is wrong answer 2?,text|Healer's Hut",
			"wrong7c"=>"What is wrong answer 3?,text|Armor Shop",
			"wrong7d"=>"What is wrong answer 4?,text|Weapon Shop",
			"wrong7e"=>"What is wrong answer 5?,text|Gardens",
			"wrong7f"=>"What is wrong answer 6?,text|Mercenary Camp",
			"wrong7g"=>"What is wrong answer 7?,text|Hall of Fame",
			"wrong7h"=>"What is wrong answer 8?,text|Training Grounds",
			"wrong7i"=>"What is wrong answer 9?,text|Lodge",
			"quizzer7"=>"Person asking question 7,text|Elessa",
		),
		"prefs"=>array(
			"Quiz Game 1 User Preferences,title",
			"heardthis"=>"Has the player heard the opening Spiel?,bool|0",
			"current"=>"What riddle is the player currently solving?,int|0",
			"solved1"=>"Solved Riddle 1?,bool|0",
			"solved2"=>"Solved Riddle 2?,bool|0",
			"solved3"=>"Solved Riddle 3?,bool|0",
			"solved4"=>"Solved Riddle 4?,bool|0",
			"solved5"=>"Solved Riddle 5?,bool|0",
			"solved6"=>"Solved Riddle 6?,bool|0",
			"solved7"=>"Solved Riddle 7?,bool|0",
			"solved8"=>"Solved Riddle 8?,bool|0",
			"triedtoday"=>"Tried Today?,bool|0",
			"titlepending"=>"Has the player won the quiz and not yet answered the title offer?,bool|0",
		),
	);
	return $info;
}

function quizgame1_install() {
	module_addhook("village");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("changesetting");
	module_addhook("quiznav-quizload");
	// The key that orders the answers of a riddle. Only the server knows it, so a page does not give the right one away.
	if ((string)get_module_setting("secret", "quizgame1") === "") set_module_setting("secret", bin2hex(random_bytes(16)), "quizgame1");
	module_addhook("scene");
	return true;
}
function quizgame1_uninstall() {
	return true;
}

/** The prefs a quiz reset clears for every player. */
function quizgame1_resetprefs(): array {
	return array("heardthis", "triedtoday", "titlepending", "solved1", "solved2", "solved3", "solved4", "solved5", "solved6", "solved7", "solved8");
}

function quizgame1_dohook($hookname,$args) {
	global $session;
	switch($hookname) {
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'quizgame1') {
				$args['file'] = 'assets/quizgame1/scene.webp';
				$args['alt'] = translate_inline("Village: Quiz Game 1");
			}
			break;
		case "changesetting":
			if (($args['setting'] ?? '') == "villagename") {
				if (($args['old'] ?? '') == get_module_setting("quizgame1loc", "quizgame1")) set_module_setting("quizgame1loc", $args['new'] ?? '', "quizgame1");
			}
		break;
		case "quiznav-quizload":
			if (quizgame1_open()) addnav(array("%s`0",get_module_setting("quizname", "quizgame1")),"runmodule.php?module=quizgame1&op=quizgo");
		break;
		case "village":
			if (is_module_active('quizload')){
			}elseif (quizgame1_open() && $session['user']['location'] == get_module_setting("quizgame1loc", "quizgame1")){
				tlschema($args["schemas"]["marketnav"] ?? 'village');
				addnav($args["marketnav"] ?? 'Market Street');
				tlschema();
				addnav(array("%s`0",get_module_setting("quizname", "quizgame1")),"runmodule.php?module=quizgame1&op=quizgo");
			}
		break;
		case "newday":
			set_module_pref("triedtoday",0,"quizgame1");
		break;
		case "newday-runonce":
			set_module_setting("currentlong", (int)get_module_setting("currentlong", "quizgame1") + 1, "quizgame1");
			if (get_module_setting("resetquiz", "quizgame1")==1){
				$names = quizgame1_resetprefs();
				db_query("UPDATE ".db_prefix("module_userprefs")." SET value=0 WHERE value<>'0' AND modulename=? AND setting IN (".implode(",", array_fill(0, count($names), "?")).")",
					true, array_merge(array("quizgame1"), $names));
				set_module_setting("resetquiz",0,"quizgame1");
				set_module_setting("quizhold",0,"quizgame1");
				set_module_setting("currentlong",0,"quizgame1");
				set_module_setting("currentwin",0,"quizgame1");
			}
		break;
	}
	return $args;
}

/** The key behind the order of the answers (made at install; made here if it has gone). */
function quizgame1_secret(): string {
	$secret = (string)get_module_setting("secret", "quizgame1");
	if ($secret === "") {
		$secret = bin2hex(random_bytes(16));
		set_module_setting("secret", $secret, "quizgame1");
	}
	return $secret;
}

/**
 * Whether the exam is open to this player: not won, not closed, not out of winners or days. 1.1.2 only displayed the
 * limits and the "close the quiz" switch, and never applied them.
 */
function quizgame1_open(): bool {
	$limitwin = (int)get_module_setting("limitwin", "quizgame1");
	$currentwin = (int)get_module_setting("currentwin", "quizgame1");
	$limitlong = (int)get_module_setting("limitlong", "quizgame1");
	$currentlong = (int)get_module_setting("currentlong", "quizgame1");
	return !(int)get_module_pref("solved8", "quizgame1") && ($limitwin > $currentwin || $limitwin == -1)
		&& ($limitlong > $currentlong || $limitlong == -1) && !(int)get_module_setting("quizhold", "quizgame1");
}

/** The riddle's answers: the right one first, then every wrong one that has text. */
function quizgame1_answers(int $riddle): array {
	$answers = array((string)get_module_setting("answer".$riddle, "quizgame1"));
	foreach (array("a", "b", "c", "d", "e", "f", "g", "h", "i") as $letter) {
		$wrong = (string)get_module_setting("wrong".$riddle.$letter, "quizgame1");
		if (trim($wrong) !== "") $answers[] = $wrong;
	}
	return $answers;
}

/**
 * The order the riddle's answers are shown in: a shuffle of 0..count-1 (0 is the right answer) fixed by the player, the
 * riddle, the page's random number and the server's key. 1.1.2 tied the right answer to a fixed link for each riddle.
 */
function quizgame1_order(int $acctid, int $riddle, string $nonce, int $count): array {
	$order = range(0, $count - 1);
	$stream = "";
	for ($i = 0; strlen($stream) < 4 * $count; $i++) $stream .= hash_hmac("sha256", $acctid."|".$riddle."|".$nonce."|".$i, quizgame1_secret(), true);
	$at = 0;
	for ($i = $count - 1; $i > 0; $i--) {
		$j = unpack("N", substr($stream, $at, 4))[1] % ($i + 1);
		$at += 4;
		$tmp = $order[$i]; $order[$i] = $order[$j]; $order[$j] = $tmp;
	}
	return $order;
}

/** The riddles solved so far, 0 to 7 (the final riddle is the quiz itself). */
function quizgame1_solved(): int {
	$n = 0;
	for ($i = 1; $i <= 7; $i++) if ((int)get_module_pref("solved".$i, "quizgame1")) $n++;
	return $n;
}

function quizgame1_context(string $what): string {
	global $session;
	return (string)$session['user']['acctid'].":".$what;
}

/** "1st", "2nd", ... for the letter the player must remember. */
function quizgame1_ordinal(int $n): string {
	$post = array("","st","nd","rd","th","th","th","th","th","th","th","th","th","th","th","th","th","th","th","th","th");
	return $n.($post[$n] ?? "th");
}

/** The rewards of a solved exam, given inside the player's mutation. Returns [gems, gold] given. */
function quizgame1_reward(): array {
	global $session;
	$gems = max(0, (int)get_module_setting("gemaward", "quizgame1"));
	$gold = max(0, (int)get_module_setting("goldaward", "quizgame1"));
	$quizname = (string)get_module_setting("quizname", "quizgame1");
	if ($gems > 0 && $gold > 0) debuglog("gained $gems gems and $gold gold by completing the Quiz.");
	elseif ($gold > 0) debuglog("gained $gold gold by completing the Quiz.");
	elseif ($gems > 0) debuglog("gained $gems gems by completing the Quiz.");
	else debuglog("completed The Quiz but no award was offered.");
	set_module_pref("solved8", 1, "quizgame1");
	set_module_setting("currentwin", (int)get_module_setting("currentwin", "quizgame1") + 1, "quizgame1");
	set_module_pref("titlepending", (int)get_module_setting("titleyes", "quizgame1") == 1 ? 1 : 0, "quizgame1");
	addnews("%s `7has solved the `@%s `7and won a prize!!!", $session['user']['name'], $quizname);
	if (is_module_active("quizload")) {
		// The Quiz Loader keeps the player's Quiz Book.
		$total = (int)get_module_pref("quiztotal", "quizload") + 1;
		set_module_pref("quiztotal", $total, "quizload");
		set_module_pref("quizsolv".((($total - 1) % 20) + 1), $quizname, "quizload");
	}
	if ($gems > 0) $session['user']['gems'] = (int)$session['user']['gems'] + $gems;
	if ($gold > 0) $session['user']['gold'] = (int)$session['user']['gold'] + $gold;
	return array($gems, $gold);
}

/** Locks the rows the exam changes (this module's, and the Quiz Loader's when it is there), and drops what was cached of them. */
function quizgame1_lock(): void {
	global $session;
	$uid = (int)$session['user']['acctid'];
	foreach (array("quizgame1", "quizload") as $module) {
		db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, $module));
		if ($module == "quizgame1") db_query("SELECT setting FROM ".db_prefix("module_settings")." WHERE modulename=? FOR UPDATE", true, array($module));
		unset($GLOBALS['module_prefs'][$uid][$module]);
	}
	unset($GLOBALS['module_settings']['quizgame1']);
}

/** The ten answers of the final riddle, in the order 1.1.2 gave them. The right one is Durnick. */
function quizgame1_finalanswers(): array {
	return array("Dr. Kinuc", "Urnisle", "Kincrud", "Cedrick", "Dr. Inize", "K. D. Binke", "Durnick", "Karnisle", "I. R. Kidun", "Rickens");
}

function quizgame1_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/titles.php");
	require_once("lib/names.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$acctid = (int)$session['user']['acctid'];
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=quizgame1&op=quizgo";
	// 1.1.2 did all of this on GET links (the final answer's link needed no riddle solved at all, so it paid the prize
	// again on every visit). The answers and the title choice are POSTs with a one-use token.
	if (in_array($op, array("answer", "finalanswer", "titleyes", "titleno"), true) && !$post) $op = "quizgo";
	if (!preg_match('/\A(quizgo|riddleaway|riddle[1-8]|answer|finalanswer|titleyes|titleno)\z/', $op)) $op = "quizgo";

	$result = null;
	if ($op == "answer" || $op == "finalanswer") {
		$refusal = "You did not give an answer. Nothing was changed.";
		// The daily try restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "The Quiz", $refusal, array("Return to the quiz", $home));
		}
		$riddle = ($op == "answer") ? (int)($_POST['r'] ?? 0) : 8;
		$nonce = ($op == "answer") ? (string)($_POST['nonce'] ?? '') : "final";
		if ($riddle < 1 || $riddle > 8 || ($op == "answer" && ($riddle > 7 || preg_match('/\A[0-9a-f]{16}\z/', $nonce) !== 1))) {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "The Quiz", $refusal, array("Return to the quiz", $home));
		}
		resurrection_consume_action("quizgame1-".$op, quizgame1_context($op.":".$riddle.":".$nonce));
		$pick = (int)($_POST['pick'] ?? 0);
		try {
			$result = resurrection_player_mutation(function () use ($acctid, $riddle, $nonce, $pick) {
				global $session;
				quizgame1_lock();
				// The checks the quiz pages made, made again now: the exam is open, the riddle is not solved and the player
				// has not tried today (and, for the final riddle, all seven are solved).
				if (!quizgame1_open()) throw new DomainException('Closed.');
				if ((int)get_module_pref("triedtoday", "quizgame1")) throw new DomainException('Tried.');
				if ($riddle == 8) {
					if (quizgame1_solved() < 7) throw new DomainException('Not yet.');
					$answers = quizgame1_finalanswers();
					if ($pick < 1 || $pick > count($answers)) throw new DomainException('No such answer.');
					set_module_pref("triedtoday", 1, "quizgame1");
					set_module_pref("heardthis", 1, "quizgame1");
					if ($answers[$pick - 1] !== "Durnick") return array("wrong8");
					return array("quiz", quizgame1_reward());
				}
				if ((int)get_module_pref("solved".$riddle, "quizgame1")) throw new DomainException('Solved.');
				$answers = quizgame1_answers($riddle);
				if ($pick < 1 || $pick > count($answers)) throw new DomainException('No such answer.');
				$right = (quizgame1_order($acctid, $riddle, $nonce, count($answers))[$pick - 1] === 0);
				set_module_pref("triedtoday", 1, "quizgame1");
				// The opening speech is heard by now.
				set_module_pref("heardthis", 1, "quizgame1");
				if (!$right) return array("wrong");
				set_module_pref("solved".$riddle, 1, "quizgame1");
				return array("right", $riddle);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "The Quiz", $refusal, array("Return to the quiz", $home));
		}
	} elseif ($op == "titleyes" || $op == "titleno") {
		$refusal = "You did not answer the title offer. Nothing was changed.";
		resurrection_consume_action("quizgame1-".$op, quizgame1_context($op));
		$titleto = (string)get_module_setting("titleto", "quizgame1");
		try {
			$result = resurrection_player_mutation(function () use ($op, $titleto) {
				global $session;
				quizgame1_lock();
				if (!(int)get_module_pref("titlepending", "quizgame1")) throw new DomainException('Nothing pending.');
				set_module_pref("titlepending", 0, "quizgame1");
				if ($op == "titleno") return array("kept");
				$newname = change_player_title($titleto);
				if (!resurrection_name_fits($newname, $titleto)) return array("toolong");
				$session['user']['title'] = $titleto;
				$session['user']['name'] = $newname;
				return array("titled");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "The Quiz", $refusal, array("Return to the quiz", $home));
		}
	} else {
		// The quiz's front step begins a new day when one is due, so the answer form is never one the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("The Quiz");
	$quizname = (string)get_module_setting("quizname", "quizgame1");
	$quizzer1 = (string)get_module_setting("quizzer1", "quizgame1");
	$quizzer2 = (string)get_module_setting("quizzer2", "quizgame1");
	$sexofq2 = (get_module_setting("sexofq2", "quizgame1") == 0) ? "she" : "he";
	$titleto = (string)get_module_setting("titleto", "quizgame1");
	villagenav();
	if (is_module_active('quizload')) addnav("Return to Quiz HQ","runmodule.php?module=quizload&op=quizload");

	if ($result !== null && ($op == "answer" || $op == "finalanswer")) {
		if ($result[0] == "wrong") {
			output("`c`b`^Wrong Answer!`#`c`b`n");
			$jokes = array(
				"Good heavens, did you really think that was the answer?!? No more ale for you!",
				"What? You're kidding right? Maybe you should try again, next time with your eyes open.",
				"Come on now! An imp could do better than that! Really, they have!",
				"I'm sure that was just a silly accident right? That wasn't really your guess, was it?",
				"Don't worry, lots of people make mistakes...  usually not that bad though... but hey, now you're the best at something!",
				"It's obvious that you aren't giving this your best shot.",
				"Bummer...that answer sucketh. Don't you know anything?",
				"Hello? Are we awake? That is so wrong!  Why not try laying off those funny mushrooms!",
				"Apparently someone hasn't had their daily supply of chocolate.  That answer was so very wrong!");
			output_notl("%s", translate_inline($jokes[e_rand(1, 9) - 1]));
			output("`n`nTry again tomorrow!");
		} elseif ($result[0] == "right") {
			$words = array(1=>"first", 2=>"second", 3=>"third", 4=>"fourth", 5=>"fifth", 6=>"sixth", 7=>"seventh");
			output("`c`b`^Right Answer!`c`b`n");
			output("`#Congrats! You did it, you've answered the %s riddle correctly!`n`n", translate_inline($words[$result[1]] ?? ""));
			output("See you tomorrow for another riddle!");
		} elseif ($result[0] == "wrong8") {
			output("`c`b`^Wrong Answer!`0`c`b`n`n");
			output("`@%s`7 looks at you disappointedly, and `@%s`7  places the prize back in the safe.`n`n",$quizzer1,$quizzer2);
			output("`^Here's a hint.  You have to rearrange the following letters to get the solution:`n`n");
			output("`cI U D K R C N`c`n`n");
			output("`#'You'll have to try again tomorrow if you're up for it,' `@%s`7 says with a reassuring smile.",$quizzer1);
			output("`#'Just sleep on it and I know you can get this last one right!'");
		} else {
			list($gems, $gold) = $result[1];
			output("`c`b`^%s Solved!`c`b`n`n", $quizname);
			output("Excellent! You have answered all the riddles for this quiz correctly.`n`n");
			output("`@%s`7 smiles at you. `#'Congratulations!", $quizzer1);
			output("You've solved the %s.'`n`n", $quizname);
			quizgame1_award_text($gems, $gold, $quizzer1, $quizname);
			output("`n`n`c`b`^Congratulations!`c`b`n`n");
			if ((int)get_module_pref("titlepending", "quizgame1")) quizgame1_title_offer();
		}
	} elseif ($result !== null) {
		output("`c`b`^Riddle Quiz Solved!`c`b`n`n");
		if ($result[0] == "titled") output("`@%s`7 presents you with your new title. `#'Enjoy it!'", $quizzer1);
		elseif ($result[0] == "toolong") output("`@%s`7 frowns at the scroll. `#'The title %s will not fit beside your name, I am afraid.'", $quizzer1, $titleto);
		else output("`7You decide to keep your old title, and `@%s`7 nods at you.", $quizzer1);
	} elseif ($op == "quizgo") {
		output("`c`b`^Quiz Headquarters`b`c`n");
		if ((int)get_module_pref("titlepending", "quizgame1")) {
			quizgame1_title_offer();
		} elseif (!quizgame1_open()) {
			output("`#'I'm so sorry, but this quiz is not open to you right now.'");
		} elseif (get_module_pref("triedtoday", "quizgame1")==1) {
			output("`^`c`bRiddle Attempted Today Already!`c`b`n`n");
			output("`7You are greeted at the door by `@%s`7 and %s smiles politely at you.",$quizzer2,$sexofq2);
			output("`#'I'm so sorry my friend, but you're only allowed to attempt one riddle a day.");
			output("I'll see you tomorrow, okay?'`n`n");
			output("`7You hustle away, trying not to let the door hit you on your way out.");
		} elseif (get_module_pref("heardthis", "quizgame1")==1) {
			output("`#`c%s`c",get_module_setting("announce1", "quizgame1"));
			output("`c%s`c",get_module_setting("announce2", "quizgame1"));
			output("`c%s`c",get_module_setting("announce3", "quizgame1"));
			output("`c%s`c`0`n",get_module_setting("announce4", "quizgame1"));
			output("`@%s `7reminds you of the special `%%s `7rules:`n`n",$quizzer1,$quizname);
			output("`Q1. Solve the first 7 riddles by exploring the kingdom to find the answers.`n");
			output("2.  Take the letter of the answer as indicated by the riddle.`n");
			output("3.  Collect all 7 letters.");
			output("Unscramble those letters to find the answer to the 8th riddle.`n");
			output("4.  Get all eight riddles correct...`n`n");
			output("And Win a Prize!`n`n");
			output("`%%s `7mentions `#'And by the way, you can only attempt one riddle a day!'`n`n",$quizzer2);
			output("`#'So would you like to play?'`n`n");
			addnav("P?Yes, Let's Play!","runmodule.php?module=quizgame1&op=riddleaway");
		} else {
			output("`#`c%s`c",get_module_setting("announce1", "quizgame1"));
			output("`c%s`c",get_module_setting("announce2", "quizgame1"));
			output("`c%s`c",get_module_setting("announce3", "quizgame1"));
			output("`c%s`c`0`n",get_module_setting("announce4", "quizgame1"));
			output("`@Here are the special rules for the `%%s`@:`n",$quizname);
			output("1. Solve the first 7 riddles by exploring the kingdom.`n");
			output("2. Take the letter of the answer as indicated by the riddle.`n");
			output("3. Collect all 7 letters.  Unscramble those letters to find the answer ");
			output("to the 8th riddle.`n");
			output("4. Get all eight riddles correct...`n`n");
			output("And Win a Prize!`n`n`n");
			output("`@%s`7  glares at you, `#'And by the way, you can only attempt one riddle a day!'`n`n",$quizzer1);
			output("`%%s`7 appears next to `@%s`7  and looks at you with anticipation.",$quizzer2,$quizzer1);
			output("`#'So would you like to play?'`n`n");
			addnav("P?Yes, Let's Play!","runmodule.php?module=quizgame1&op=riddleaway");
		}
	} elseif (!quizgame1_open()) {
		output("`c`b`^Quiz Headquarters`b`c`n");
		output("`#'I'm so sorry, but this quiz is not open to you right now.'");
	} elseif ($op == "riddleaway") {
		$limitwin = (int)get_module_setting("limitwin", "quizgame1");
		$currentwin = (int)get_module_setting("currentwin", "quizgame1");
		$limitlong = (int)get_module_setting("limitlong", "quizgame1");
		$currentlong = (int)get_module_setting("currentlong", "quizgame1");
		$solved = quizgame1_solved();
		if ($limitwin>-1 || $limitlong>-1)output("`c`b`^Additional Rules:`b`c`n");
		if ($limitwin>-1) output("`c`7This quiz will be limited to `\$%s winners`7.`c",$limitwin);
		if ($currentwin==0) output("`c`7Nobody has completed this quiz yet.`c`n");
		if ($currentwin==1) output("`c`7Only `@one person`7 has successfully completed this quiz so far.`c`n");
		if ($currentwin>1) output("`c`@%s players`7 have successfully completed the quiz.`c`n",$currentwin);
		if ($limitlong>-1) output("`cThis quiz will be open for `\$%s days`7.`c",$limitlong);
		if ($currentlong==0) output("`c`7The quiz just started `@today`7.`c`n");
		if ($currentlong==1) output("`c`7The quiz just started `@yesterday`7.`c`n");
		if ($currentlong>1) output("`c`@%s days`7 have passed since the start of this quiz.`c`n",$currentlong);
		output("`c`b`^Your Progress So Far`b`n`n");
		if ($solved<7) output("`b`^(Remember, the 8th riddle will only appear after you've completed the first 7!)`b`n`n");
		addnav("Riddles");
		if ($solved==0) output("You haven't solved any riddles yet!");
		for ($i = 1; $i <= 7; $i++) {
			if (!(int)get_module_pref("solved".$i, "quizgame1")) addnav($i."?Riddle ".$i,"runmodule.php?module=quizgame1&op=riddle".$i);
			else output("You've solved Riddle #%s`n`n", $i);
		}
		if ($solved==7){
			addnav("Final Riddle");
			addnav("8?Riddle 8","runmodule.php?module=quizgame1&op=riddle8");
		}
		output("`c");
	} elseif ($op == "riddle8") {
		if (quizgame1_solved() < 7 || (int)get_module_pref("triedtoday", "quizgame1")) {
			output("`c`b`^Quiz Headquarters`b`c`n");
			output("`#'I'm so sorry, but you can't answer that riddle now.  You're only allowed to attempt one riddle a day, and the last one waits until the first seven are solved.'");
		} else {
			output("`^`c`bFinal Riddle`0`c`b`n`n");
			output("`7Before you get a chance to gather your thoughts for the final riddle, `@%s`7 and `@%s`7  invite you to sit down at the desk.",$quizzer1,$quizzer2);
			output("They hand you a pencil and a piece of paper.`n`n");
			output("`#'Congratulations!'`7 says `@%s`# 'Just finish this last riddle and the prize is yours!'`n`n",$quizzer1);
			output("`7You are reminded of the 7 correct answers you gave and the letter of importance from each answer...`n`n");
			for ($i = 1; $i <= 7; $i++) {
				output_notl(($i == 1 ? "`Q" : "")."%s letter to the answer to Riddle #%s: %s`n", quizgame1_ordinal((int)get_module_setting("letter".$i, "quizgame1")), $i, get_module_setting("answer".$i, "quizgame1"));
			}
			output("`n`#There you have it...  You just need to answer the final riddle!`n`n`n");
			output("`c`b`^Riddle #8`b`c`n`n");
			output("`QHe sits in the bar and he smokes from his pipe`n"); 
			output("A dark eye for scoundrels, he don't like your type.`n");
			output("Cross over to evil and he may get your head.`n");
			output("With a bounty from him you may find yourself dead.`n`n");
			rawoutput(resurrection_content_form("runmodule.php?module=quizgame1&op=finalanswer", "quizgame1-finalanswer", quizgame1_context("finalanswer:8:final")));
			foreach (quizgame1_finalanswers() as $i => $answer) {
				rawoutput("<p><button name='pick' value='".($i + 1)."' class='".resurrection_button_class()."'>"
					. htmlspecialchars(($i + 1).") ".$answer, ENT_QUOTES, 'UTF-8') . "</button></p>");
			}
			rawoutput("</form>");
		}
	} else {
		// A riddle: its text, and one form whose buttons are the answers.
		$riddle = (int)substr($op, 6);
		if ($riddle > 7 || (int)get_module_pref("solved".$riddle, "quizgame1") || (int)get_module_pref("triedtoday", "quizgame1")) {
			output("`c`b`^Quiz Headquarters`b`c`n");
			output("`#'I'm so sorry, but you can't answer that riddle now.  You're only allowed to attempt one riddle a day.'");
		} else {
			output("`c`b`^Riddle #%s`b`c`n", $riddle);
			output("`c`^(You'll need to remember the %s letter to your answer, not counting spaces!)`c`n", quizgame1_ordinal((int)get_module_setting("letter".$riddle, "quizgame1")));
			output("`@%s `7asks you the following riddle:`n`n", get_module_setting("quizzer".$riddle, "quizgame1"));
			foreach (array("a", "b", "c", "d", "e") as $k => $letter) {
				$line = (string)get_module_setting("riddle".$riddle.$letter, "quizgame1");
				if ($line === "") continue;
				output_notl(($k == 0 ? "`Q" : "")."%s`n", $line);
			}
			$answers = quizgame1_answers($riddle);
			$nonce = bin2hex(random_bytes(8));
			$order = quizgame1_order($acctid, $riddle, $nonce, count($answers));
			output("`n");
			rawoutput(resurrection_content_form("runmodule.php?module=quizgame1&op=answer", "quizgame1-answer", quizgame1_context("answer:".$riddle.":".$nonce))
				. "<input type='hidden' name='r' value='".$riddle."'><input type='hidden' name='nonce' value='".$nonce."'>");
			foreach ($order as $position => $index) {
				rawoutput("<p><button name='pick' value='".($position + 1)."' class='".resurrection_button_class()."'>"
					. htmlspecialchars(full_sanitize($answers[$index]), ENT_QUOTES, 'UTF-8') . "</button></p>");
			}
			rawoutput("</form>");
		}
	}
	page_footer();
}

/** What the exam paid (the text 1.1.2 printed in quizgame1_correct()). */
function quizgame1_award_text(int $gems, int $gold, string $quizzer1, string $quizname): void {
	output("`7With a happy smirk you accept your reward from `@%s`7 and count your bounty.`n`n",$quizzer1);
	if ($gems>0 && $gold>0){
		output("You gain");
		if ($gems==1) output("`%one gem");
		else output("`%%s gems",$gems);
		if ($gold==1) output("`7and `^one stinky little gold piece");
		else output("`7and `^%s gold",$gold);
		output("`7for completing the `#%s`7.",$quizname);
	}
	if ($gems<=0 && $gold>0){
		output("You gain");
		if ($gold==1) output("`^one stinky little gold piece");
		else output("`^%s gold",$gold);
		output("`7for completing the `#%s`7.",$quizname);
	}
	if ($gems>0 && $gold<=0){
		output("You gain");
		if ($gems==1) output("`%one gem");
		else output("`%%s gems",$gems);
		output("`7for completing the `#%s`7.",$quizname);
	}
	if ($gems<=0 && $gold<=0){
		output("Hey wait! The bag is empty.  It appears that the Quiz Coffers are a bit low on funds.  Perhaps the next quiz will offer a better award.");
	}
}

/** The offer of the exam's title, as two buttons (1.1.2 made it two links, and the prize came only after the choice). */
function quizgame1_title_offer(): void {
	$titleto = (string)get_module_setting("titleto", "quizgame1");
	output("Your other award is the option of changing your title to '%s'.  Would you like that?`n`n",$titleto);
	rawoutput("<p>".resurrection_content_form("runmodule.php?module=quizgame1&op=titleyes", "quizgame1-titleyes", quizgame1_context("titleyes"))
		. "<button class='".resurrection_button_class(true)."'>"
		. htmlspecialchars(full_sanitize(sprintf_translate("Yes, Make Me %s", $titleto)), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
	rawoutput("<p>".resurrection_content_form("runmodule.php?module=quizgame1&op=titleno", "quizgame1-titleno", quizgame1_context("titleno"))
		. "<button class='".resurrection_button_class(false)."'>"
		. htmlspecialchars(translate_inline("No, Leave My Title Alone"), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
}
