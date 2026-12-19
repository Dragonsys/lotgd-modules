<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }


function clanabteilungen_getmoduleinfo() {
	$info = array(
		"name"=>"Clan Departments",
		"author"=>"Arvex<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Clan",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanabteilungen/clanabteilungen.zip",
		"settings"=>array(
			"Vault Cellar,title",
				"schatzmeister"=>"Name of the treasurer,string,40|Wiggl",
				"schatzgroesse"=>"How much must be saved to earn the reward,range,1000000,5000000,250000|2500000",
				),
		"prefs"=>array(
			"Vault Cellar - User Preferences,title",
			"schatzmenge"=>"How much gold the player has saved,int|0",
			"sparungen"=>"How many times the player has reached the savings goal,int|0",
			"bonus"=>"Has the player had the bonus since the last dragon kill?,int|0",
			"vertiefung"=>"Has the player examined the recess today?,bool|0",
			),
		);
	return $info;
}

function clanabteilungen_install() {
	module_addhook("footer-clan");
	module_addhook("newday");
	module_addhook("dragonkill");
	module_addhook("moderate");
	module_addhook("scene");
	return true;
}

function clanabteilungen_uninstall() {
	return true;
}

/** Is the player in a clan, as a member or above (an applicant is not a member)? */
function clanabteilungen_member(): bool {
	global $session;
	return !empty($session['loggedin']) && (int)($session['user']['clanid'] ?? 0) > 0
		&& (int)($session['user']['clanrank'] ?? 0) >= CLAN_MEMBER;
}

/** The suggestion room's comment section: one for each clan (the original gave every clan the same board). */
function clanabteilungen_section(): string {
	global $session;
	return "clansug-" . (int)$session['user']['clanid'];
}

function clanabteilungen_dohook($hookname,$args) {
	global $session;
	switch ($hookname){
		case "scene":
			// The vault cellar pages have their own banner; the suggestion room and every other page have none of this module's.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'clanabteilungen'
				&& in_array((string)($_GET['op'] ?? ''), array('gewoelbe', 'keller'), true)) {
				$args['file'] = 'assets/clanabteilungen/scene.webp';
				$args['alt'] = translate_inline("Clan hall: Vault Cellar");
			}
		break;
		case "footer-clan":
			// Formerly modules/arvex/clanabteilungen/clanabteilungen_footer-clan.php
			if (clanabteilungen_member()) {
				addnav("Departments");
				addnav("Suggestion Room", "runmodule.php?module=clanabteilungen&op=vorschlag");
				addnav("Vault Cellar", "runmodule.php?module=clanabteilungen&op=gewoelbe");
			}
		break;
		case "moderate":
			// Staff who moderate comments can reach every clan's suggestion room (each clan has its own section).
			if (((int)($session['user']['superuser'] ?? 0) & SU_EDIT_COMMENTS) === 0) break;
			$rows = db_query("SELECT DISTINCT section FROM " . db_prefix("commentary") . " WHERE section LIKE ? LIMIT 200", true, array("clansug-%"));
			foreach ($rows as $row) {
				$id = (int)substr((string)$row['section'], 8);
				if ($id < 1) continue;
				$clan = db_query("SELECT clanname FROM " . db_prefix("clans") . " WHERE clanid=?", true, array($id));
				$args[(string)$row['section']] = sprintf_translate("Clan suggestions: %s", $clan ? (string)$clan[0]['clanname'] : translate_inline("a clan that no longer exists"));
			}
		break;
		case "newday":
			// Formerly modules/arvex/clanabteilungen/clanabteilungen_newday.php
			// Ramius's early resurrection is not a new day: the recess stays used.
			if (($args['resurrection'] ?? '') !== 'true') set_module_pref('vertiefung', 0, "clanabteilungen");
			if ((int)get_module_pref('sparungen', "clanabteilungen") > 0 && (int)$session['user']['level'] == 1){
				if ((int)get_module_pref('bonus', "clanabteilungen") == 0){
					$belohnung = (int)get_module_pref('sparungen', "clanabteilungen");
					$session['user']['attack'] = (int)$session['user']['attack'] + $belohnung;
					$session['user']['defense'] = (int)$session['user']['defense'] + $belohnung;
					output("`n`7You receive a reward, because your riches matched those the old and venerable dwarves would have prized.`n");
					set_module_pref('bonus', 1, "clanabteilungen");
				}
			}
		break;
		case "dragonkill":
			set_module_pref('bonus', 0, "clanabteilungen");
		break;
	}
	return $args;
}

/** One preference of the player as the database has it (inside the player's lock when called from a mutation). */
function clanabteilungen_pref(string $setting): int {
	global $session;
	$rows = db_query("SELECT value FROM " . db_prefix("module_userprefs") . " WHERE modulename=? AND setting=? AND userid=?", true,
		array("clanabteilungen", $setting, (int)$session['user']['acctid']));
	return $rows ? (int)$rows[0]['value'] : 0;
}

/** The gold the player has locked away. */
function clanabteilungen_saved(): int {
	return max(0, clanabteilungen_pref("schatzmenge"));
}

function clanabteilungen_goal(): int {
	return max(1, (int)get_module_setting("schatzgroesse", "clanabteilungen"));
}

/** Refuse a request from somebody who may not use the departments (no clan, only an applicant, or dead). */
function clanabteilungen_gate(string $title): void {
	global $session;
	if (!clanabteilungen_member() || !$session['user']['alive']) {
		resurrection_refuse_page(403, "Clan members only.", $title, "You did not enter the clan departments. Nothing was changed.", null);
	}
}

function clanabteilungen_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	try {
		$op = \Resurrection\Http\Input::choice($_GET, 'op', array('', 'vorschlag', 'gewoelbe', 'keller'), '');
		$act = \Resurrection\Http\Input::choice($_GET, 'act', array('', 'podest', 'dukaten', 'kammer', 'deponieren', 'verlassen', 'vertiefung'), '');
		if ($op === '' || ($op === 'keller') !== ($act !== '')) throw new InvalidArgumentException();
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, "Invalid page.", "Clan Departments", "That part of the clan hall does not exist. Nothing was changed.", null);
	}
	clanabteilungen_gate("Clan Departments");
	$post = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
	// Only the suggestion room (its comment form) and the three steps that change something take a form.
	if ($post && $op !== 'vorschlag' && !($op === 'keller' && in_array($act, array('dukaten', 'deponieren', 'vertiefung'), true))) {
		resurrection_refuse_page(405, "Use the form.", "Clan Departments", "That page cannot be sent a form. Nothing was changed.", null);
	}

	if ($op == "vorschlag") {
		clanabteilungen_vorschlag();
	}
	if ($op == "gewoelbe") {
		clanabteilungen_gewoelbe();
	}
	switch ($act) {
		case "podest": clanabteilungen_podest(); break;
		case "dukaten": clanabteilungen_dukaten(); break;
		case "kammer": clanabteilungen_kammer(); break;
		case "deponieren": clanabteilungen_deponieren(); break;
		case "verlassen": clanabteilungen_verlassen(); break;
		case "vertiefung": clanabteilungen_vertiefung(); break;
	}
}

/** A form with one button (the POST every change of this module goes through). */
function clanabteilungen_button(string $url, string $scope, string $context, string $label): void {
	rawoutput(resurrection_content_form($url, $scope, $context)
		. "<button class='" . resurrection_button_class(true) . "'>" . htmlspecialchars(translate_inline($label), ENT_QUOTES, 'UTF-8') . "</button></form>");
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_vorschlag.php
function clanabteilungen_vorschlag(){
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') resurrection_checkday_on_rollover();
	page_header("Suggestion Room");
	output("`c`b`QSuggestion Room`b`c`n`n");
	output("`7You step through a door that is really small, even for dwarves, into a room that looks smaller still.");
	output("Amazed that even this room has had a small wobbly table squeezed into it, you look around.");
	output("Everywhere in this room lie empty and written slips of paper, whether on the floor, on the wall, behind the door or on the table.");
	output("Only now do you notice a very artistic and finely decorated sign above the table:`n`n");
	output("`QWelcome to the Suggestion Room`n`n`7");
	output("Beneath it hangs a carefully framed parchment, probably so that it does not get lost.");
	output("It is a little hard for you to make out the writing, since it is in a language that has not been spoken for ages.");
	output("In the end you manage to decipher part of it, and piece together the following:`n`n");
	output("`QHere you may leave suggestions`n");
	output("Take a slip of paper and leave your suggestion`n");
	output("Be aware that your suggestion may be overlooked`n");
	output("Be aware that your suggestion may be ignored on purpose`n");
	output("Signed: `4The venerable clan leadership`7`n`n");
	output("Now it is up to you whether you have the guts to leave a suggestion here, even though it might be ignored.`n`n`n");
	output("`@Suggestions already handed in:`n");
	require_once("lib/commentary.php");
	addcommentary();
	viewcommentary(clanabteilungen_section(), "Leave a suggestion", 15, "says");
	addnav("Departments");
	addnav("Suggestion Room", "runmodule.php?module=clanabteilungen&op=vorschlag");
	addnav("Vault Cellar", "runmodule.php?module=clanabteilungen&op=gewoelbe");
	addnav("Back to the Clan", "clan.php");
	page_footer();
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_gewoelbe.php
function clanabteilungen_gewoelbe(){
	resurrection_checkday_on_rollover();
	page_header("Vault Cellar");
	output("`c`b`QVault Cellar`b`c`n`n");
	output("`7You climb down a narrow staircase hewn from stone into your clan's vault cellar.");
	output("At the foot of the stairs you stand in absolute blackness, but out of habit you feel along the left wall for the torches hanging there.");
	output("You pull one from its bracket, and right away it lights itself by magic.");
	output("Before you lies not a plain vault cellar but an almost ancient labyrinth.`n`n");
	output("The walls of the vault cellar are studded at regular intervals with torches that light themselves whenever you come within reach, showing you the way.");
	output("Over millennia the floor has grown over with moss and forms a natural carpet.");
	output("The walls are not entirely covered in moss, so you can still make out the structure of the ancient, hand-hewn blocks.`n`n");
	output("Slowly, very slowly, you follow the way you know.");
	output("`Q\"What was that?\"`7 you wonder. Did you hear a noise, or are your senses only playing tricks on you down here?");
	output("You quicken your pace a little until you stand before a heavy, solid wooden door.`n`n");
	output("Your torch goes out the moment you open the heavy wooden door.");
	output("The room you are in now is, unlike the passages before, very well lit, and thanks to its square shape it offers more space.");
	output("In the middle of the room stands a small platform hewn from stone, and directly opposite the entrance door there is a rectangular recess in the wall.");
	addnav("Options");
	addnav("Climb onto the Platform", "runmodule.php?module=clanabteilungen&op=keller&act=podest");
	if (clanabteilungen_pref("vertiefung") == 0) addnav("Examine the Recess", "runmodule.php?module=clanabteilungen&op=keller&act=vertiefung");
	addnav("Back to the Clan", "clan.php");
	page_footer();
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_podest.php
function clanabteilungen_podest(){
	global $session;
	resurrection_checkday_on_rollover();
	$schatzmeister = (string)get_module_setting("schatzmeister", "clanabteilungen");
	$schatzgroesse = clanabteilungen_goal();
	page_header("Stone Platform");
	output("`c`b`QStone Platform`b`c`n`n");
	output("You climb onto the stone platform, and the torches flare up and dazzle you slightly.");
	output("A dwarf strides through the solid wall in the recess opposite and comes towards you.");
	output("He stops exactly halfway between you and the recess.`n`n");
	output("`2\"Hi-ho %s, welcome to the vault cellar.\"`7, the treasurer `2%s`7 greets you.", $session['user']['name'], $schatzmeister);
	output("`2\"I am the treasurer, and I look after your gold in a special way\"`7, he explains.");
	output("`2\"You save here for eternity ...\"`7, he giggles, and makes an artful pause.");
	output("`2\" ... a long time ... a very long time you can save here\"`7, he explains and hands you a parchment.`n`n");
	output("The parchment reads in golden letters:`n");
	output("`6Holy and magical place, looked after by the treasurer `2%s`6.`n", $schatzmeister);
	output("This place was created by the oldest dwarves in primeval times.`n");
	output("Increase your wealth, enlarge your possessions, and the treasurer `2%s`6 will reward you.`n", $schatzmeister);
	output("Save up a fortune of `^%s`6 gold here!`n`n", $schatzgroesse);
	output("`7You roll the parchment up again and wonder how to decide.");
	addnav("Options");
	addnav("Pile up Gold", "runmodule.php?module=clanabteilungen&op=keller&act=dukaten");
	if (clanabteilungen_pref("vertiefung") == 0) addnav("Examine the Recess", "runmodule.php?module=clanabteilungen&op=keller&act=vertiefung");
	addnav("Back to the Clan", "clan.php");
	page_footer();
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_dukaten.php
function clanabteilungen_dukaten(){
	global $session;
	$url = "runmodule.php?module=clanabteilungen&op=keller&act=dukaten";
	$context = (int)$session['user']['acctid'] . ":nogold";
	$post = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
	$schatzmeister = (string)get_module_setting("schatzmeister", "clanabteilungen");
	$plain = "You did not do anything. Nothing was changed.";
	$back = array("Return to the vault cellar", "runmodule.php?module=clanabteilungen&op=gewoelbe");
	if (!$post) {
		resurrection_checkday_on_rollover();
		page_header("Pile up Gold");
		output("`c`b`QPile up Gold`b`c`n`n");
		if ((int)$session['user']['gold'] == 0) {
			// The punishment for coming without gold is a form, not a link: a reload must not repeat it.
			output("`7Just as you decide to save your gold, you notice that you have none on you.");
			output("You have made the whole trip here for nothing, you think, and are annoyed at your own scatterbrain.");
			output("But as if that were not bad enough, the treasurer `2%s`7 speaks to you:`n`n", $schatzmeister);
			output("`2\"You have no gold on you?\"`7, he asks.");
			output("`2\"That will cost you dearly, %s\"`7, and he begins to speak a spell.`n`n", $session['user']['name']);
			clanabteilungen_button($url, "clanabteilungen-nogold", $context, "Wait for the Spell");
			addnav("Options");
			addnav("Stone Platform", "runmodule.php?module=clanabteilungen&op=keller&act=podest");
		} else {
			output("`7You have decided to save your gold here.");
			output("Carefully you say `Q\"I would like to save my gold here, but ... \"");
			output("`#\"Enough! Silence!\"`7, the treasurer cuts you off and leads you in front of the recess in the wall.");
			output("Somewhat irritated you stand there and watch the dwarf mutter ancient mystical incantations.");
			output("A flash of lightning crosses the vault cellar and bathes the whole room in a bluish light for a moment.`n`n");
			output("Now you see a tiny swirling stream in the recess.");
			output("Slowly the whirl grows, and in it you make out countless little doors, all circling in the stream.");
			output("There is a loud `QBANG `7 and you step back.`n`n");
			output("Now there is no recess to be seen in front of you; an oak door stands there instead.");
			output("The oak door is decorated with a multitude of carvings and fitted with heavy mithril fittings.");
			output("In the middle of the oak door a small sign is fixed, with the inscription:`n`n");
			output("`QPrivate Treasure Chamber`n");
			output("Owner: %s`n`n", $session['user']['name']);
			output("`7The treasurer hands you a big, old and, above all, rusty key.");
			addnav("Private Treasure Chamber");
			addnav("Enter", "runmodule.php?module=clanabteilungen&op=keller&act=kammer");
			addnav("Options");
			addnav("Stone Platform", "runmodule.php?module=clanabteilungen&op=keller&act=podest");
			addnav("Back to the Clan", "clan.php");
		}
		page_footer();
	}
	// The treasurer's punishment: a form that came from the page showing it, used once.
	page_header("Pile up Gold");
	if (resurrection_day_rolled_over()) resurrection_refuse_page(409, $plain, "Pile up Gold", $plain, $back);
	resurrection_consume_action("clanabteilungen-nogold", $context);
	try {
		resurrection_player_mutation(function () use ($schatzmeister) {
			global $session;
			if (!clanabteilungen_member() || !$session['user']['alive'] || (int)$session['user']['gold'] != 0) throw new DomainException("Not now.");
			output("`c`b`QPile up Gold`b`c`n`n");
			output("`7The treasurer's spell hits you.`n`n");
			$u = $session['user'];
			switch (e_rand(1, 2)) {
				case 1:
					output("`7You feel an even greater emptiness in your head than there was before.`n");
					if ((int)$u['experience'] > 100) {
						$loss = (int)round($u['experience'] * 0.05);
						output("`7You lose `4%s`7 experience points.", $loss);
						$u['experience'] = max(0, (int)$u['experience'] - $loss);
					} else {
						output("`7You lose `4ALL`7 your experience points.");
						$u['experience'] = 0;
					}
				break;
				default:
					if ((int)$u['hitpoints'] <= 10) {
						output("`7You wait, but nothing happens.");
						output("Then the treasurer holds a mirror up to your face and you flinch at the sight.`n");
						output("You have clearly lost charm.");
						$u['charm'] = max(0, (int)$u['charm'] - 2);
					} else {
						output("`7A magical fist appears and smashes you to the ground.`n");
						output("You survive the magical attack only just.");
						$u['hitpoints'] = 1;
					}
				break;
			}
			$session['user'] = $u;
			output("`n`n`2\"Let that be a lesson to you\"`7, `2%s`7 calls after you.", $schatzmeister);
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Pile up Gold", $plain, $back);
	}
	addnav("Options");
	addnav("Back to the Clan", "clan.php");
	page_footer();
}

/** What a deposit form is bound to: the player, the gold in hand and the gold already saved. */
function clanabteilungen_deposit_context(): string {
	global $session;
	return (int)$session['user']['acctid'] . ":deposit:" . (int)$session['user']['gold'] . ":" . clanabteilungen_saved();
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_kammer.php
function clanabteilungen_kammer(){
	global $session;
	resurrection_checkday_on_rollover();
	$schatzmenge = clanabteilungen_saved();
	$schatzgroesse = clanabteilungen_goal();
	page_header("Treasure Chamber");
	output("`c`b %s's `QTreasure Chamber`b`c`n`n", $session['user']['name']);
	output("`7With the rusty key you open the heavy oak door, to your surprise without any trouble, and step into the room behind it.");
	output("The walls are hung with earth-coloured curtains that give the room a warm atmosphere.");
	output("A huge chandelier hangs from the ceiling, with a good hundred candles burning in it.`n`n");
	output("On the floor along the walls stand several massive treasure chests made of adamant.");
	output("In your treasure chests you have already saved up `6%s gold`7 in total.", $schatzmenge);
	output("Perhaps, you think, one day you will manage to bring together `6%s gold`7 in total, to earn the reward from the treasurer.`n`n", $schatzgroesse);
	output("You look at your riches for a while and remember why you came here in the first place.");
	output("Knowing that your riches will never leave this room again, you can only put the gold you are carrying into the treasure chests.`n`n");
	if ((int)$session['user']['gold'] > 0) {
		output("`7You carry `6%s gold`7.`n", (int)$session['user']['gold']);
		clanabteilungen_button("runmodule.php?module=clanabteilungen&op=keller&act=deponieren", "clanabteilungen-deposit",
			clanabteilungen_deposit_context(), "Deposit Gold");
	} else {
		output("`7You have no gold on you to deposit.");
	}
	addnav("Options");
	addnav("Leave the Room", "runmodule.php?module=clanabteilungen&op=keller&act=verlassen");
	page_footer();
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_deponieren.php
function clanabteilungen_deponieren(){
	global $session;
	$back = array("Return to the treasure chamber", "runmodule.php?module=clanabteilungen&op=keller&act=kammer");
	$plain = "You did not deposit any gold. Nothing was changed.";
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		// A link never deposits: the chamber shows the form.
		resurrection_refuse_page(405, "Use the form.", "Treasure Chamber", $plain, $back);
	}
	$url = "runmodule.php?module=clanabteilungen&op=keller&act=deponieren";
	$context = clanabteilungen_deposit_context();
	page_header("Treasure Chamber");
	if (resurrection_day_rolled_over()) resurrection_refuse_page(409, $plain, "Treasure Chamber", $plain, array("Return to the vault cellar", "runmodule.php?module=clanabteilungen&op=gewoelbe"));
	resurrection_consume_action("clanabteilungen-deposit", $context);
	if ((int)$session['user']['gold'] < 1) resurrection_refuse_page(409, $plain, "Treasure Chamber", $plain, $back);
	// The gold can never be taken out again: the game asks first, on a page of its own.
	require_once("lib/admin_table.php");
	resurrection_staff_question($url, "Treasure Chamber", "Lock this gold away for good?",
		sprintf_translate("%s gold", (int)$session['user']['gold']),
		array(translate_inline("Gold saved here can never be taken out again."),
			sprintf_translate("When your savings reach %s gold you earn a reward, and whatever is above that is lost.", clanabteilungen_goal())),
		translate_inline("Lock it away"), $back[1], array("clanabteilungen-deposit", $context));
	try {
		resurrection_player_mutation(function () {
			global $session;
			if (!clanabteilungen_member() || !$session['user']['alive']) throw new DomainException("Not now.");
			$dukaten = (int)$session['user']['gold'];
			if ($dukaten < 1) throw new DomainException("No gold.");
			$neudukaten = clanabteilungen_saved() + $dukaten;
			$schatzgroesse = clanabteilungen_goal();
			$schatzmeister = (string)get_module_setting("schatzmeister", "clanabteilungen");
			$session['user']['gold'] = 0;
			debuglog("locked away $dukaten gold in the clan vault");
			output("`c`b %s's `QTreasure Chamber`b`c`n`n", $session['user']['name']);
			if ($neudukaten < $schatzgroesse) {
				set_module_pref('schatzmenge', $neudukaten, "clanabteilungen");
				output("`7You open one of your treasure chests with the rusty old key.`n");
				output("Into your treasure chest you deposit `6%s gold`7.`n", $dukaten);
				output("In your treasure chests you have now saved up `6%s gold`7 in total.", $neudukaten);
				output("For a brief moment you forget everything around you and wonder whether that was really right.`n`n");
				output("You carefully lock your treasure chest again, and cast a last look at the chests standing beside it.");
				output("Then you open the heavy antique oak door, in the middle of which a golden sign with the inscription `QExit`7 is fixed.");
				output("Quickly you cross the room with the stone platform and make your way back through the ancient vault cellars towards the clan halls.");
			} else {
				output("`7You open one of your treasure chests with the rusty old key.`n");
				output("Into your treasure chest you deposit `6%s gold`7.`n`n", $dukaten);
				output("`2\"CONGRATULATIONS %s\"`7, the treasurer `2%s`7 shouts at you out of nowhere.", $session['user']['name'], $schatzmeister);
				output("You flinch involuntarily and think for a moment about whether you should slay the cheeky dwarf...");
				output("But then the dwarf says `2\"Your fortune matches what the old and venerable dwarves would have prized\"`7.");
				output("`2\"You have honestly earned a reward\"`7, he says and takes a big step towards you.`n`n");
				// +1 attack and defense now, except at level 1 while the bonus after a dragon kill is still to be paid at the next new day (it counts this saving).
				$pending = (int)$session['user']['level'] == 1 && clanabteilungen_pref("bonus") == 0;
				if (!$pending) {
					$session['user']['attack'] = (int)$session['user']['attack'] + 1;
					$session['user']['defense'] = (int)$session['user']['defense'] + 1;
					output("`QHe winks at you for a moment, and in the next you feel `@STRONGER`Q.`n");
				} else {
					output("`QHe winks at you for a moment, and you feel that something good is waiting for you.`n");
				}
				output("`7As if guided by magic you go back to the clan.");
				set_module_pref('schatzmenge', 0, "clanabteilungen");
				set_module_pref('sparungen', clanabteilungen_pref("sparungen") + 1, "clanabteilungen");
			}
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Treasure Chamber", $plain, $back);
	}
	addnav("Options");
	addnav("Back to the Clan", "clan.php");
	page_footer();
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_verlassen.php
function clanabteilungen_verlassen(){
	resurrection_checkday_on_rollover();
	page_header("Treasure Chamber");
	output("Somehow doubts come over you, and you think this is not the right moment. You cast a last look at the treasure chests standing along the wall.");
	output("Then you open the heavy antique oak door, in the middle of which a golden sign with the inscription `QExit`7 is fixed.");
	output("Quickly you cross the room with the stone platform and make your way back through the ancient vault cellars towards the clan halls.");
	addnav("Options");
	addnav("Back to the Clan", "clan.php");
	page_footer();
}

// Formerly modules/arvex/clanabteilungen/clanabteilungen_vertiefung.php
function clanabteilungen_vertiefung(){
	global $session;
	$url = "runmodule.php?module=clanabteilungen&op=keller&act=vertiefung";
	$context = (int)$session['user']['acctid'] . ":recess";
	$plain = "You did not examine the recess. Nothing was changed.";
	$back = array("Return to the vault cellar", "runmodule.php?module=clanabteilungen&op=gewoelbe");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		resurrection_checkday_on_rollover();
		page_header("The Recess");
		output("`c`b`QThe Recess`b`c`n`n");
		if (clanabteilungen_pref("vertiefung") != 0) {
			output("`7You have already looked into the recess today. Whatever is in there, it will have to wait for tomorrow.");
		} else {
			output("`7You carefully approach the recess in the wall.");
			output("Perplexed you look at the recess closely and notice how perfect it is.");
			output("Without any flaw the recess was set into the stone.`n`n");
			output("In the middle of the square recess you can make out a tiny dot.");
			output("`Q\"Was that there before?\"`7 you ask yourself, or are your senses only playing tricks on you...`n`n");
			clanabteilungen_button($url, "clanabteilungen-recess", $context, "Look Closer");
		}
		addnav("Options");
		addnav("Stone Platform", "runmodule.php?module=clanabteilungen&op=keller&act=podest");
		addnav("Back to the Clan", "clan.php");
		page_footer();
	}
	page_header("The Recess");
	if (resurrection_day_rolled_over()) resurrection_refuse_page(409, $plain, "The Recess", $plain, $back);
	resurrection_consume_action("clanabteilungen-recess", $context);
	$died = false;
	try {
		$died = resurrection_player_mutation(function () {
			global $session;
			if (!clanabteilungen_member() || !$session['user']['alive'] || clanabteilungen_pref("vertiefung") != 0) throw new DomainException("Not now.");
			set_module_pref('vertiefung', 1, "clanabteilungen");
			output("`c`b`QThe Recess`b`c`n`n");
			output("No, your senses are not playing tricks on you.");
			output("The dot grows and grows and reaches a threatening size.");
			output("You want to step back, but you are already caught in this magical whirlpool.`n`n");
			output("`%Inside the magical whirlpool you are flung wildly about.");
			output("After a while you feel sick and fight against the nausea.");
			output("At last you manage to grab hold of something inside the whirl.");
			output("A moment later you find yourself in front of the recess again.`n`n");
			$u = $session['user'];
			switch (e_rand(1, 10)) {
				case 1:
					if ((int)$u['turns'] > 0) {
						output("`7You have lost a forest fight.");
						$u['turns'] = (int)$u['turns'] - 1;
					} else {
						output("`7You have gained a forest fight.");
						$u['turns'] = (int)$u['turns'] + 1;
					}
				break;
				case 2:
					if ((int)$u['charm'] > 0) {
						output("`7You have lost some charm.");
						$u['charm'] = (int)$u['charm'] - 1;
					} else {
						output("`7You have gained some charm.");
						$u['charm'] = (int)$u['charm'] + 1;
					}
				break;
				case 3:
					if ((int)$u['hitpoints'] > 10) {
						output("`7You have lost many hit points.");
						$u['hitpoints'] = 1;
					} else {
						output("`7You have received temporary hit points.");
						$u['hitpoints'] = (int)$u['hitpoints'] + (int)round($u['level'] * 7.5);
					}
				break;
				case 4:
					if ((int)$u['goldinbank'] > 0) {
						$verringert = max(0, (int)round(((int)$u['goldinbank'] - (int)$u['level']) / 3));
						output("`7Your balance at the bank has shrunk by %s gold.", $verringert);
						$u['goldinbank'] = (int)$u['goldinbank'] - $verringert;
					} else {
						$guthaben = (int)round($u['level'] * 13);
						output("`7The bank has credited you %s gold.", $guthaben);
						$u['goldinbank'] = (int)$u['goldinbank'] + $guthaben;
					}
				break;
				case 5:
					if ((int)$u['deathpower'] > 0) {
						output("`7You have lost all your favor with Ramius.");
						$u['deathpower'] = 0;
					} else {
						output("`7You have received 25 extra favor with Ramius.");
						$u['deathpower'] = 25;
					}
				break;
				case 6:
					if ((int)$u['level'] >= 8) {
						output("`7You lose some experience points.");
						$u['experience'] = (int)round($u['experience'] * 0.90);
					} else {
						output("`7You receive some experience points.");
						$u['experience'] = (int)round($u['experience'] * 1.10);
					}
				break;
				case 7:
					if ((int)$u['gems'] > 0) {
						output("`7You lose your gems.");
						$u['gems'] = 0;
					} else {
						output("`7You find a gem.");
						$u['gems'] = 1;
					}
				break;
				case 8:
				case 9:
					if ((int)$u['hitpoints'] >= (int)$u['maxhitpoints']) {
						output("`7You have hurt yourself badly.");
						$hurt = (int)round($u['hitpoints'] * 0.80);
					} else {
						output("`7You have hurt yourself slightly.");
						$hurt = (int)round($u['hitpoints'] * 0.20);
					}
					$u['hitpoints'] = max(1, (int)$u['hitpoints'] - $hurt);
				break;
				default:
					output("`7You have caught a poisoned blade, you `4DIE`7.");
					$u['alive'] = false;
					$u['turns'] = 0;
					$u['hitpoints'] = 0;
					$session['user'] = $u;
					addnews("%s `7reached into a poisoned blade and died an agonising death.`n`)Curiosity can be deadly...", $u['name']);
					require_once("lib/death_summary.php");
					rawoutput(resurrection_death_note('event', '', 'A poisoned blade', 'in the clan vault cellar', '', 0, 0));
					return true;
			}
			$session['user'] = $u;
			return false;
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "The Recess", $plain, $back);
	}
	addnav("Options");
	if ($died) {
		addnav("Daily News", "news.php");
	} else {
		addnav("Stone Platform", "runmodule.php?module=clanabteilungen&op=keller&act=podest");
		addnav("Back to the Clan", "clan.php");
	}
	page_footer();
}
