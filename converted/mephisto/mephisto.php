<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready
/* Mischief and Mayhem, Attorneys-at-Law, Bounty Removal */
/* ver 1.0 by Silverfox aka S. Sheggrud*/
/* March 2005 */

function mephisto_getmoduleinfo(){
	$info = array(
		"name"=>"Mischief and Mayhem, Attorneys-at-Law",
		"author"=>"Silverfox<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mephisto/mephisto.zip",
		"vertxtloc"=>"http://dragonprime.net/users/ladymari/",
		"requires"=>array(
			"dag"=>"1.0|Dag Durnick's bounty office (bundled with Resurrection)",
		),
		"settings"=>array(
			"mephistoloc"=>"Where does Mischief and Mayhem Attorneys-at-Law appear?,string,50|".getsetting("villagename", LOCATION_FIELDS),
		)
	);
	return $info;
}

function mephisto_install(){
	debug("Installing Mischief and Mayhem, Attorneys-at-Law.`n");
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("scene");
	return true;
}

function mephisto_uninstall(){
	output("Uninstalling Mischief and Mayhem, Attorneys-at-Law.`n");
	return true;
}

function mephisto_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'mephisto') {
			$args['file'] = 'assets/mephisto/scene.webp';
			$args['alt'] = translate_inline("Village: Mischief and Mayhem, Attorneys-at-Law");
		}
		break;
	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("mephistoloc", "mephisto")) {
				set_module_setting("mephistoloc", $args['new'] ?? '', "mephisto");
			}
		}
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("mephistoloc", "mephisto")){
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav("Mischief and Mayhem, Attorneys-at-Law","runmodule.php?module=mephisto");
		}
		break;
	}
	return $args;
}

/** The open bounties on the player: [count, total gold]. Zero when Dag's bounty table is missing. */
function mephisto_bounties(int $acctid): array {
	if (!db_table_exists(db_prefix("bounty"))) return array(0, 0);
	$rows = db_query("SELECT COUNT(*) AS n, IFNULL(SUM(amount),0) AS total FROM ".db_prefix("bounty")." WHERE target=? AND status=0", true, array($acctid));
	return array((int)($rows[0]['n'] ?? 0), (int)($rows[0]['total'] ?? 0));
}

function mephisto_run() {
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget("op");
	$acctid = (int)$session['user']['acctid'];
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$room = "runmodule.php?module=mephisto&op=room";
	// 1.1.2 took the gem and closed the bounties on the GET of op=pay. Paying is now a POST with a one-use token.
	if ($op == "pay" && !$post) $op = "room";

	if ($op == "pay") {
		$refusal = "You did not pay the fee. Nothing was changed.";
		resurrection_consume_action("mephisto-pay", $acctid.":pay");
		try {
			resurrection_player_mutation(function () use ($acctid) {
				global $session;
				db_query("SELECT bountyid FROM ".db_prefix("bounty")." WHERE target=? AND status=0 FOR UPDATE", true, array($acctid));
				// The checks the room made, made again now. 1.1.2 took the gem only with more than 1 gem, so a player with
				// none or one paid nothing, and charged a player who had no bounty.
				if ((int)$session['user']['gems'] < 1) throw new DomainException('No gem.');
				if (mephisto_bounties($acctid)[0] < 1) throw new DomainException('No bounty.');
				db_query("UPDATE ".db_prefix("bounty")." SET status=1, winner=0, windate=? WHERE target=? AND status=0", true, array(date("Y-m-d H:i:s"), $acctid));
				$session['user']['gems'] = (int)$session['user']['gems'] - 1;
				debuglog("spent 1 gem to have the bounties on them removed at Mischief and Mayhem");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Law Offices", $refusal, array("Return to the back office", $room));
		}
	}

	page_header("Law Offices");
	output("`bMischief and Mayhem, Attorneys at Law`b`n`n");

	if ($op=="") {
		output("You walk down a side street, passing the bank.");
		output("The district seems safe enough but there's a hint of a seedy undertone to it.");
		output("You come to a somewhat dusty door where you can barely make out what was once gold lettering on the window.");
		output("Squinting, you can see it reads `i`6\"Mischief and Mayhem, Attorneys at Law.\"`i`6");
		addnav("Enter the building","runmodule.php?module=mephisto&op=enter");
		villagenav();
	}elseif ($op=="enter"){
		output("Shaking your head slightly, you push the door open to find fairly non-discript waiting area before you.");
		output("Scanning the room, you see a voluptious blonde behind the desk, the name plate reads \"Miss Demeanor.\"");
		output("Smiling vacantly, she looks up at you and her voice practically drips with sweetness as she speaks, \"Hiya honey, what can I do you for?\"");
		output("`n`n");
		output("Rather hesitantly, still unsure you're in the right place you tell her you were looking for Mischief & Mayhem as you'd been told they could help with a small legal issue.`n`n");
		output("\"Oh I'm sorry, but they're not available but we got someone in covering things so maybe Mr. Meff... Mr. Moffy... Mr. Memphis... oh fooey.\"`n`n");
		output("She pushes away from the desk and walks across the room on impossibly high, impossibly slender heels.");
		output("Pausing for a moment at an oaken door, she takes a deep breath as if steeling herself.");
		output("Her voice carries across the room as she leans in slightly to talk to whomever is in the office, \"Meffie honey, got a minute for a client?\"");
		output("A low rumble is all you can hear of the occupant's reply.`n`n");
		output("Stepping back slightly, she pushes the door wide as she motions you in.");
		output("\"Go on in honey, he won't bite... much, will you Meffie baby?\"");
		addnav("Go into the back room","runmodule.php?module=mephisto&op=room");
		addnav("Flee","village.php");
	}elseif ($op=="room" || $op=="pay"){
		if ($op=="pay") {
			output("Not wishing to try Mephistopheles' patience you cautiously lay a gem on the desk trying not to flinch as he reaches out to take it.");
			output("\"A little skittish for a warrior, aren't you? It's alright, I have that affect on people.\"");
			output("Tossing the gem up in the air, he catches the spinning bauble easily.");
			output("\"Very well, our business is concluded.");
			output("Away with you before I decide to renew the bounty myself.\"");
			addnav("Leave!","runmodule.php?module=mephisto&op=leave");
		} else {
			list($count, $total) = mephisto_bounties($acctid);
			output("As you pass her, a shadow draped form deeper in the room rumbles, \"Thank you Bambi, that will be all.\"");
			output("Saying nothing further, she closes the door behind you, leaving you in the fairly dark room with gods only know what.`n`n");
			output("The man leans fowards slightly, resting his arms on the smooth mahogany desk revealing that he is a Drow, darkly elegant and somehow sinister all at once.");
			output("A platium brow wings upward as he shakes his head slightly, \"She's as pretty as a painting but not the brightest flame in the candelabra if you catch my meaning.\"`n`n");
			output("Unsure how to answer, you nod mutely trying not to back away as you catch a hint of fiery red in the depths of his eyes.`n`n");
			if ($count < 1) {
				output("\"Please, come in, my name is Faustus Mephistopheles and I'm an associate of Mischief and Mayhem. Now, %s, I do not see a single bounty on your head. Nothing for me to do, then, and so no fee.\"", $session['user']['name']);
				output("`n`n");
				output("His rich laughter fills the room as you stutter about how could he have possibly known.");
				output("`n`n");
				output("\"I make it my business to know such things, %s. Come back should that change.\"", $session['user']['name']);
				addnav("Flee!","runmodule.php?module=mephisto&op=leave");
			} else {
				output("\"Please, come in, my name is Faustus Mephistopheles and I'm an associate of Mischief and Mayhem. Now, %s what shall we do about that bounty on your head?\"",$session['user']['name']);
				output("`n`n");
				output("His rich laughter fills the room as you stutter about how could he have possibly known.");
				output("`n`n");
				output("\"I make it my business to know such things, %s. So, do you wish the bounty removed or not? The fee is a single, solitary gem.\"",$session['user']['name']);
				if ((int)$session['user']['gems'] >= 1) {
					// 1.1.2: addnav("Pay the fee", "...&op=pay"), a GET that took the gem.
					rawoutput("<p>".resurrection_content_form("runmodule.php?module=mephisto&op=pay", "mephisto-pay", $acctid.":pay")
						. "<button class='".resurrection_button_class(true)."'>"
						. htmlspecialchars(translate_inline("Pay the fee"), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
				} else {
					output("`n`nA hint of smoke curls around Mephistopheles head as he glares at you.");
					output("\"You waste my time. Come back when you have payment for services rendered.\"`n`n");
				}
				addnav("Flee!","runmodule.php?module=mephisto&op=leave");
			}
		}
	}elseif($op=="leave") {
		output("As you leave, you hear faint laughter from behind you.");
		output("A quick glance over your shoulder reveals a completely different couple from Miss Demeanor and Mephistopheles standing there.");
		output("As you watch, the woman lightly brushes her hand across the man's cheek and you can just barely hear her as she speaks.");
		output("\"Shall we go home now, mine own?\"`n`n");
		output("His dark laughter sends chills down your spine as the two disappear in a shower of `7silvery `\$red `&sparks.");
		output("`n`n");
		output("It is only then that you realize you've had a brush with higher powers this day.`n`n");
		output("Not wishing to be there if or when Chaos and Darkness returned, you head back to the village as fast as you can.");
		villagenav();
	}else{
		villagenav();
	}
	page_footer();
}
