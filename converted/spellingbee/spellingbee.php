<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Module Name:  Spelling Bee
Category:  Forest Specials
Worktitle:  spellingbee
Author:  DaveS

Description:
This mod is a fun forest special with several options.

A random event pulls the player onto a stage to participate in a spelling bee officianted by a bee.
The player has to answer 3 questions correctly to win the contest.  They always have the option of
attacking the bee.

Here are the consequences of each action:
1.  Winning the Spelling Bee:  Gain 200+50/level gold + 2 ffs + news
2.  Lose the Spelling Bee:  Lose 1 ff + news
3.  Attack Bee and Win:  Gain exp, gain 1 gold, lose 1 ff, and gain the buff "Speling Powre" + news
4.  Attack Bee and Lose:  Die, Lose 10% exp, and lose all gold + news

In addition, the spelling words are randomized with 4 different words for each of the 3 rounds.

The Spelling Bee ends with one of four animal based jokes.

v3.0 Cleaned up code a little and added vertxtloc
v3.01 little fix to news announcement
v3.1  Fixed some bugs (where do they all come from?), split to folder, improved translation readiness
v3.11 Changed new reporting so you know how many people have won the spelling bee.
*/

function spellingbee_getmoduleinfo(){
	$info = array(
		"name"=>"Spelling Bee",
		"version"=>"4.0.2",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/spellingbee/spellingbee.zip",
		"vertxtloc"=>"http://dragonprime.net/users/DaveS/",
		"settings"=>array(
			"Spelling Bee - Settings,title",
			"expmin"=>"Experience for Bee: Level * minimum: |25",
			"expmax"=>"Experience for Bee: Level * maximum: |50",
			"annualnumb"=>"How many people have won the spelling bee?,int|0",
		),
		"prefs"=>array(
			"Spelling Bee - Preferences,title",
			"spellbee"=>"Participated in the Spelling Bee this newday?,bool|0",
			// The question the player is on (1-3; 0 when no contest is running) and the position of its right answer.
			"stage"=>"Spelling Bee question in progress,viewonly",
			"answer"=>"Position of the right spelling (kept on the server),viewonly",
			// The forest encounter id of the fight this player was handed (empty when none).
			"encounter"=>"Fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}
function spellingbee_chance() {
	global $session;
	if ((int)get_module_pref('spellbee','spellingbee',$session['user']['acctid'])==1) return 0;
	return 100;
}
function spellingbee_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called spellingbee_chance(); the collect-events hook
	// below now gives the event that same chance (0 or 100) on every draw.
	module_addeventhook("forest","return 100;");
	module_addhook("newday");
	module_addhook("collect-events");
	// The bee fight runs on the forest's own combat route; these hooks add the bee's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	return true;
}
function spellingbee_uninstall(){
	return true;
}

/** Whether the battle that just ended is the bee fight this module handed to the forest. */
function spellingbee_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "spellingbee");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the bee fight was won (the gem roll follows the victory hook). */
function spellingbee_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function spellingbee_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
			set_module_pref("spellbee",0,"spellingbee");
			// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
			$encounter = (string)get_module_pref("encounter", "spellingbee");
			if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
				clear_module_pref("encounter", "spellingbee");
			}
		break;
		case "collect-events":
			// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
			// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'spellingbee' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = max(0, min(100, spellingbee_chance()));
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
			if (!spellingbee_isours($args)) break;
			clear_module_pref("encounter", "spellingbee");
			spellingbee_won(true);
			$expmin = (int)get_module_setting("expmin","spellingbee");
			$expmax = (int)get_module_setting("expmax","spellingbee");
			$expmultiply = e_rand($expmin,$expmax);
			$expbonus = (int)$session['user']['dragonkills']*4;
			$expgain = (int)($session['user']['level']*$expmultiply+$expbonus);
			$session['user']['experience']+=$expgain;
			output("`@You ganed `#%s `@expereince.`n",$expgain);
			$session['user']['gold']++;
			//My apologies to people translating the next sentences.  They are intentionally spelled wrong.
			output("`n`6You did it! You killed the bee!");
			output("Speling is for losers!  All the animals rize up and cheer!");
			output("They throw away their glasses and notebooks and carry you around on their showlders.");
			output("You feel wonderful!`n`n");
			output("`@You ganed `^1 `@gold.  You found it stuck to your shoo.`n`n");
			output("You feal so good about yorselve that you feal stronger!`n`n");
			output("Unfotunately, you didn't notise the stinger that lodged in your hand.  You `^lose 1 turn`@ picking out the stingar!`n");
			if (!isset($session['bufflist']['spellingbee'])){
				apply_buff('spellingbee',array("name"=>"`^Speling Powre","rounds"=>5,"wearoff"=>"`4Your Spelling Improves.","atkmod"=>1.04,"activate"=>"offense"));
			}
			// turns is an unsigned column.
			if ($session['user']['turns'] > 0) $session['user']['turns']--;
			addnews("%s`@ crushed the `^Spelling Bee `@to deth!",$session['user']['name']);
			// The event goes on after the win (the joke): the forest adds no navigation while an event is pending,
			// and the next page runs spellingbee_runevent() again.
			$session['user']['specialinc'] = "module:spellingbee";
			addnav("Continue","forest.php?op=leavebee");
		break;
		case "battle-defeat":
			if (!spellingbee_isours($args)) break;
			clear_module_pref("encounter", "spellingbee");
			// The death, gold and experience loss and the news line are the forest's.
		break;
		case "alter-gemchance":
			// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows to "never".
			if (spellingbee_won()) {
				spellingbee_won(false);
				$args['chance'] = 2147483647;
			}
		break;
		case "creatureportrait":
			// The battle card: the bee has no portrait of its own; show the beast fallback while its fight is this
			// player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
			$creature = $args['creature'] ?? array();
			// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
			// carry this module's encounter id too, as the newday hook checks.
			$encounter = (string)get_module_pref("encounter", "spellingbee");
			if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
				(string)($creature['creatureid'] ?? '') === '2147483647' &&
				$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
				$args['type'] = 'beast';
			}
		break;
	}
	return $args;
}
function spellingbee_runevent($type) {
	global $session;
	$session['user']['specialinc']="module:spellingbee";
	$op = (string)httpget('op');
	if ($op != "" && $op != "search") {
		// The original's runmodule.php pages are now steps of this forest event (modules/spellingbee/spellingbee.php).
		require_once("modules/spellingbee/spellingbee.php");
		spellingbee_page($op);
		return;
	}
	set_module_pref("spellbee",1,"spellingbee");
	set_module_pref("stage",0,"spellingbee");
	clear_module_pref("answer","spellingbee");
	output("`n`c`b`^T`!h`^e `!S`^p`!e`^l`!l`^i`!n`^g `!B`^e`!e`0`c`b`n`n");
	output("`@You come to a large section of tight brush, pushing forward to an opening into a large clearing...`n`n");
	output("`2And find yourself standing on a stage!!`n`n");
	output("Dazed for a second, you look around to see a crowd of studious forest animals watching you.");
	output("`Q A zebra is sunbathing.");
	output("For some reason, a snail is sitting in a little car.");
	output("Over by the drink stand, a termite is asking 'Is the bartender here?'");
	output("A dog sits on a chair reciting names of baseball players.`n`n");
	output("`2You notice you are standing in front of a primitive cone-shaped megaphone.");
	output("To your right is a very impressive looking bee.");
	output("He has a long handlebar mustache and is dressed in a tuxedo and a top hat.");
	output("You look closely and notice he is wearing a monocle, and your mind is distracted as you wonder 'Where did he find an optometrist in this place?'`n`n");
	output("You hear the bee clear his throat as if waiting for your response and it hits you!");
	output("You've walked right into the middle of a `^Spelling Bee`2!!!!!`n`n");
	addnav("C?Continue","forest.php?op=continue");
}
function spellingbee_run(){
	// The original's pages are now steps of the forest event; nothing runs here.
	page_header("The Spelling Bee");
	output("`@The stage is empty. The Spelling Bee is held in the forest.");
	addnav("Return to the forest","forest.php");
	page_footer();
}
