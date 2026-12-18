<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

/* Tucker Prince */
// ver 0.9 - RSP Gnome - Markus Wienhoefer
// ver 1.0 JT Traub
// ver 1.1 Tucker Prince text by Shannon Brown => SaucyWench -at- gmail -dot- com
// 9th Dec 2004

function tucker_getmoduleinfo(){
    $info = array(
		"name"=>"The Tucker Prince",
		"version"=>"2.1.0",
		"author"=>"Shannon Brown, based on code by Markus Wienhoefer<br>Converted by Eric Baugh",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/tucker/tucker.zip",
        "settings"=>array(
            "Tucker Prince - Settings,title",
			"tuckerloc"=>"Where does the stand appear (village name),string,50|".getsetting("villagename", LOCATION_FIELDS)
        ),
		"prefs"=>array(
            "Tucker Prince User Prefs,title",
			"playedtoday"=>"Has the player won today?,bool|0",
			"playerpoints"=>"Player points at start of game,int|0",
			"princepoints"=>"Prince points at start of game,int|0",
        )
    );
    return $info;
}

function tucker_install(){
	module_addhook("changesetting");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("scene");
    return true;
}

function tucker_uninstall(){
    return true;
}

function tucker_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "scene":
   		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'tucker') {
   			$args['file'] = 'assets/tucker/scene.webp';
   			$args['alt'] = translate_inline("Inn: The Tucker Prince");
   		}
   		break;
   	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("tuckerloc", "tucker")) {
				set_module_setting("tuckerloc", $args['new'] ?? '', "tucker");
			}
		}
		break;
   	case "newday":
		set_module_pref("playedtoday",0,"tucker");
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("tuckerloc", "tucker")) {
            tlschema($args['schemas']['tavernnav'] ?? 'village');
			addnav($args['tavernnav'] ?? 'Tavern Street');
            tlschema();
			addnav("Tucker Prince","runmodule.php?module=tucker");
		}
		break;
	}
    return $args;
}

/** The three party foods, by the number the game counts them with. */
function tucker_weapons(): array {
	return array("candy"=>1, "latke"=>2, "rasgulla"=>3);
}

/** What a form is bound to: the player, what it does and the score the page showed. */
function tucker_context(string $what, int $playerpoints, int $princepoints): string {
	global $session;
	return (string)$session['user']['acctid'].":".$what.":".$playerpoints.":".$princepoints;
}

/** The game's three weapon buttons, one POST form for every weapon (1.1.2 used three GET links). */
function tucker_nav(string $from): void {
	$pp = (int)get_module_pref("playerpoints", "tucker");
	$rp = (int)get_module_pref("princepoints", "tucker");
	output("`n`n`b%s`b`n", translate_inline("Choose your weapon"));
	$labels = array("candy"=>"Candy Cane", "latke"=>"Latke", "rasgulla"=>"Rasgulla");
	foreach ($labels as $op=>$label) {
		// One token scope for each button: the game keeps a single token per scope, so three forms on a page would
		// otherwise replace each other's token.
		rawoutput(resurrection_content_form($from."op=".$op, "tucker-".$op, tucker_context($op, $pp, $rp), resurrection_presentation('inline-form'))
			. "<button class='".resurrection_button_class()."'>".htmlspecialchars(translate_inline($label), ENT_QUOTES, 'UTF-8')."</button></form> ");
	}
}

/** Inside a player mutation: the prince's pick, the score and, when it ends, the prize or the forfeit. */
function tucker_play(int $pchoice): array {
	global $session;
	$playerpoints = (int)get_module_pref("playerpoints", "tucker");
	$princepoints = (int)get_module_pref("princepoints", "tucker");
	$choice = (int)e_rand(1,3);
	// Who takes the point: the prince (latke beats candy cane, rasgulla beats latke, candy cane beats rasgulla), the player, or neither.
	$result = "tie";
	if (($choice == 2 && $pchoice == 1) || ($choice == 3 && $pchoice == 2) || ($choice == 1 && $pchoice == 3)) $result = "prince";
	elseif (($choice == 3 && $pchoice == 1) || ($choice == 1 && $pchoice == 2) || ($choice == 2 && $pchoice == 3)) $result = "player";
	if ($result == "prince") $princepoints++;
	if ($result == "player") $playerpoints++;
	$end = "";
	if ($playerpoints >= 2) {
		$end = "win";
		$session['user']['gems'] = (int)$session['user']['gems'] + 1;
		debuglog("gained a gem by playing the tucker prince's game");
		set_module_pref("playedtoday",1,"tucker");
		if ((int)$session['user']['dragonkills']>10) apply_buff('tucker',array("name"=>"`QTucker Triumph!","rounds"=>20,"atkmod"=>1.05, "schema"=>"module-tucker"));
		else apply_buff('tucker',array("name"=>"`QTucker Triumph!","rounds"=>30,"atkmod"=>1.05, "schema"=>"module-tucker"));
	} elseif ($princepoints >= 2) {
		$end = "lose";
		$session['user']['hitpoints'] = (int)round((int)$session['user']['hitpoints']*0.8);
		if ((int)$session['user']['dragonkills']>10) apply_buff('tucker',array("name"=>"`qTucker Feast","rounds"=>10,"atkmod"=>1.02, "schema"=>"module-tucker"));
		else apply_buff('tucker',array("name"=>"`qTucker Feast","rounds"=>15,"atkmod"=>1.02, "schema"=>"module-tucker"));
	}
	// The score the page shows is the one the round ended on; a finished game then starts over from 0 to 0.
	$shownplayer = $playerpoints;
	$shownprince = $princepoints;
	if ($end != "") {
		$playerpoints = 0;
		$princepoints = 0;
	}
	set_module_pref("playerpoints",$playerpoints,"tucker");
	set_module_pref("princepoints",$princepoints,"tucker");
	return array("choice"=>$choice, "pchoice"=>$pchoice, "result"=>$result, "end"=>$end, "playerpoints"=>$shownplayer, "princepoints"=>$shownprince);
}

function tucker_wingame(){
	output("`n`n`#\"Seems like we have a winner!\" `@the prince says, not quite as happy as before.");
	output("`#\"Now you want a prize, right... oh well...\"`@`n`n");
	output("He reaches into the bag on his belt and hands you a `5gem!`n`n");
	output("`#\"Next time we meet, I won't be this easy to beat.\"");
	output("`@With these words he heads off, depression written all over his face.");
}

function tucker_losegame(){
	output("`n`n`#\"See, I told you I'm the best.\"`@`n`n");
	output("He grabs a little stick from his belt which you hadn't noticed, and with it, touches your forehead.");
	output("A second later you are unable to move.`n`n");
	output("The prince looks at you and cackles maniacally.");
	output("`#\"That's compensation for wasting my time!\"`@`n`n");
	output("Hopping frantically, he does a little victory dance and leaves you staring blankly, as you realize you just lost to the infamous Tucker Prince.");
	output("At least you still have the food, which you eat greedily once you regain the feeling in your limbs.");
}

/** What the page says about a round played by tucker_play(), then what comes next. */
function tucker_round(string $from, array $r){
	$items = array(1=>"candy cane", 2=>"latke", 3=>"rasgulla ball");
	$items = translate_inline($items);
	$choice = $r['choice'];
	$pchoice = $r['pchoice'];

	output("The prince hides his arms behind his back and starts to count, emphasizing each number by jumping from one leg to  the other.`n`n");
	output("`&Three...`^Two...`4One...`n");
	output("`@Reaching one, he pulls out one hand, and you see that he is holding the `&%s`@.", $items[$choice]);

	if ($choice == 1 && $pchoice == 1) { // candy ties candy
		output("`@Hooking your candy canes at each other, you both soon realize that it is of no use.`n");
		output("`#\"Hmm... ok... let's try that again, shall we?`@`n`n");
	} elseif ($choice == 2 && $pchoice == 1) { // latke beats candy
		output("`@Faster than your eyes can follow, the prince slaps the candy cane from your hand.`n`n");
		output("`#\"I WIN!\" `@he shouts.");
		output("You rub your hand, which is still red from the slapping...`n`n");
	} elseif ($choice == 3 && $pchoice == 1) { // candy beats rasgulla ball
		output("`@With all your strength, you bang your candy cane against his hand.");
		output("He barely manages to avoid your getting sticky candy flakes on his coat.`n`n");
		output("`#\"Well, I guess that's your point then...\" `@the prince admits.`n`n");
	} elseif ($choice == 1 && $pchoice == 2) { // candy beaten by latke
		output("`@You quickly block his incoming blow with your latke, which is much stronger than you expected.");
		output("`#\"It's magic latke! ...if you wondered,\" `@the prince explains.`n`n");
		output("`#\"Well, I guess that's your point then...\" `@the prince admits.`n`n");
	} elseif ($choice == 2 && $pchoice == 2) { // latke ties latke
		output("`@Slapping each other with the latkes, you both soon realize that it is of no use. `n");
		output("`#\"Hmm... ok... let's try that again, shall we?`@`n`n");
	} elseif ($choice == 3 && $pchoice == 2) { // rasgulla beats latke
		output("`@The prince can roll his rasgulla incredibly fast, and before you know it, your latke has crumbled into little pieces.`n`n");
		output("`#\"I WIN!\" `@he shouts.");
		output("Seeing that your latke is completely ruined, he gives you another one.`n`n");
	} elseif ($choice == 1 && $pchoice == 3) { // candy beats rasgulla
		output("`@With one sure stroke he slams the rasgulla out of your hand.`n`n");
		output("`#\"I WIN!\" `@he shouts.");
		output("Sad from the lost point, you go to retrieve your \"weapon\".`n`n");
	} elseif ($choice == 2 && $pchoice == 3) { // latke beaten by rasgulla
		output("`@You are happy to have made the right choice, and you begin rolling the rasgulla at him.");
		output("`#\"Stop it, it's a game, remember... heroes...!`@`n`n");
		output("`#\"Well, I guess that's your point then...\" `@the prince admits.`n`n");
	} elseif ($choice == 3 && $pchoice == 3) { // rasgulla ties rasgulla
		output("`@Rolling the rasgullas at each other, you both soon realize that it is of no use.`n");
		output("`#\"Hmm... ok... let's try that again, shall we?`@`n`n");
	}

	$playerpoints = $r['playerpoints'];
	$princepoints = $r['princepoints'];
	output("You now have %s %s while the prince has %s %s.",
			$playerpoints, translate_inline($playerpoints==1?"point":"points"),
			$princepoints, translate_inline($princepoints==1?"point":"points"));

	if ($r['end'] == "win") {
		tucker_wingame();
		villagenav();
	} elseif ($r['end'] == "lose") {
		tucker_losegame();
		villagenav();
	} else {
		output("`n`n`@The prince returns his hands behind his back. `#\"Well, come on! Next round!\"");
		tucker_nav($from);
	}
}

function tucker_run() {
    global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$from = "runmodule.php?module=tucker&";
	$home = "runmodule.php?module=tucker";
	$weapons = tucker_weapons();
	if ($op == "search") $op = "";
	// 1.1.2 started the game and played each round on a GET. The start and each weapon are now the POST of their own form.
	if (isset($weapons[$op]) && !$post) $op = "rspgame";

	$started = false;
	$round = null;
	$closed = false;
	if ($post && ($op == "rspgame" || isset($weapons[$op]))) {
		$refusal = "You did not play the game. Nothing was changed.";
		// The day's win restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "The Tucker Prince", $refusal, array("Return to the Tucker Prince", $home));
		}
		$pp = (int)get_module_pref("playerpoints", "tucker");
		$rp = (int)get_module_pref("princepoints", "tucker");
		if ($op == "rspgame") {
			resurrection_consume_action("tucker-start", tucker_context("start", $pp, $rp));
		} else {
			resurrection_consume_action("tucker-".$op, tucker_context($op, $pp, $rp));
		}
		try {
			$round = resurrection_player_mutation(function () use ($op, $weapons) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "tucker"));
				unset($GLOBALS['module_prefs'][$uid]['tucker']);
				// The prince's own check (he plays only once a day for his gem), made again now.
				if ((int)get_module_pref("playedtoday", "tucker") != 0) throw new DomainException('Played.');
				if ($op == "rspgame") {
					// paranoia reset of points if coming from timeout
					set_module_pref("playerpoints",0,"tucker");
					set_module_pref("princepoints",0,"tucker");
					return array("started"=>true);
				}
				return tucker_play($weapons[$op]);
			});
			if ($op == "rspgame") { $started = true; $round = null; }
		} catch (DomainException $error) {
			if ($error->getMessage() !== 'Played.') resurrection_refuse_page(409, $refusal, "The Tucker Prince", $refusal, array("Return to the Tucker Prince", $home));
			$closed = true;
			$round = null;
		}
	} else {
		// The stand's front step begins a new day when one is due, so the forms are never ones the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("The Tucker Prince");
	$playedtoday = (int)get_module_pref("playedtoday", "tucker");
	output("`&`c`bThe Tucker Prince`7`b`c`n");

	if ($closed) {
		output("`@He eyes you for a minute, before reminding you that you've already wasted his time today.`n`n");
		villagenav();
	} elseif ($round !== null) {
		$labels = array("candy"=>"`@Planning on hooking this strange guy by the neck, you choose the candy cane.`n`n",
			"latke"=>"`@You decide that it might be a good idea to slap that little man away with some delicious latke power.`n`n",
			"rasgulla"=>"`@Steamrolling is never a bad idea, you think, and prepare to roll the rasgulla at him.`n`n");
		output($labels[$op]);
		tucker_round($from, $round);
	} elseif ($op == "rspgame") {
		if ($playedtoday != 0) {
			output("`@He eyes you for a minute, before reminding you that you've already wasted his time today.`n`n");
			villagenav();
		} else {
			if ($started) {
				output("`#\"OK, let's play your game then,\" `@you hear yourself say.");
				output("The prince gets even more excited, and hastens back to his nearby pedestal.");
				output("When he comes back, he has a little sack strung over one hand, from which he produces a candy cane, a rasgulla and a latke.`n`n");
				output("`#\"It's very easy,\" `@ he continues.");
				output("`#\"Just choose one of the party foods I have given you, and on the count of three we begin to fight.\"`n`n");
				output("`@You're a bit confused as to how sweets can fight, exactly, but it's the holiday season after all, so you suppose you'll play.`n`n");
				output("`#\"Time to choose!\"");
			} else {
				output("`#\"Time to choose!\" `@the prince says, and holds out his sack.");
			}
			tucker_nav($from);
		}
	} elseif ($op == "back") {
		output("`@You are sure that it's always best to listen to what grandma says, and you head back to the other villagers...`n`n");
        villagenav();
	} elseif ($op == "talk") {
		output("`@You decide to talk to the dwarf.`n`n");
		output("Seeing you, the prince instantly hobbles in your direction. `#\"YES! A new contender, nice, nice, nice, you surely want to play the game with me, right?");
		output("Or else, you wouldn't have come here!");
		output("You should know that I'm the master of my game. Let's play!\"`n`n");
		output("`@Waiting in anticipation, the Tucker Prince bobs up and down.");
		output("Not knowing what this strange little man wants, you think about giving in...`n`n");
		if ($playedtoday == 0) {
			rawoutput("<p>".resurrection_content_form($from."op=rspgame", "tucker-start", tucker_context("start", (int)get_module_pref("playerpoints", "tucker"), (int)get_module_pref("princepoints", "tucker")), resurrection_presentation('inline-form'))
				. "<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Play his game"), ENT_QUOTES, 'UTF-8')."</button></form></p>");
		}
		addnav("Playing the game");
		addnav("Flee",$from."op=dontplay");
	} elseif ($op == "dontplay" || $op == "endgame") {
		if ($op == "dontplay") output("`@You are sure that it's always best to listen to what granny says, and you head back from whence you came...`n`n");
		if ($op == "endgame") output("`@You head back towards the village, searching for new adventures...");
		villagenav();
	} else {
		output("`@As you head into the village, searching for adventure, you suddenly see a strange little man on a pedestal not far from where you stand.`n`n");
		output("The man is dressed like a regal prince, but his attire is fit for a human, and he is a dwarf..`n`n");
		output("Very puzzled, you remember a child's story your grandma used to tell you, about the infamous Tucker Prince.");
		output("Noticing the big leather bag strung to his belt, you think about talking to him...`n`n");
		addnav("Tucker prince");
		addnav("Talk to him",$from."op=talk");
		addnav("Better not",$from."op=back");
	}
	output_notl("`0");
	page_footer();
}
