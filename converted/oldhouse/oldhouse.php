<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

/* Old House */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 21st Sept 2004 */

function oldhouse_getmoduleinfo(){
    $info = array(
        "name"=>"The Old House",
        "version"=>"2.1.0",
        "author"=>"Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"Village",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oldhouse/oldhouse.zip",
        "settings"=>array(
            "Old House - Settings,title",
			"oldhouseloc"=>"Where does the old house appear (village name),string,50|".getsetting("villagename", LOCATION_FIELDS),
			"visitsperday"=>"Rooms a player may search each day,int,0,1000|5"
        ),
        "prefs"=>array(
            "Old House - User Preferences,title",
			"scaretoday"=>"Has the user been scared already today?,bool|0",
			"visitstoday"=>"Rooms searched today,int|0",
        )
    );
    return $info;
}

function oldhouse_install(){
	module_addhook("changesetting");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("scene");
    return true;
}

function oldhouse_uninstall(){
    return true;
}

function oldhouse_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "scene":
   		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'oldhouse') {
   			$args['file'] = 'assets/oldhouse/scene.webp';
   			$args['alt'] = translate_inline("Haunted House: The Old House");
   		}
   		break;
   	case "newday":
		set_module_pref("scaretoday",0,"oldhouse");
		set_module_pref("visitstoday",0,"oldhouse");
		break;
   	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("oldhouseloc", "oldhouse")) {
				set_module_setting("oldhouseloc", $args['new'] ?? '', "oldhouse");
			}
		}
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("oldhouseloc", "oldhouse")) {
            tlschema($args['schemas']['tavernnav'] ?? 'village');
			addnav($args['tavernnav'] ?? 'Tavern Street');
            tlschema();
			addnav("O?The Old House","runmodule.php?module=oldhouse");
		}
		break;
	}
    return $args;
}

/** The rooms a player may search in a day (the setting, never below 0). */
function oldhouse_allowed(): int {
	return max(0, (int)get_module_setting("visitsperday", "oldhouse"));
}

/** The staff member (or the barkeep or MightyE) and the costume, drawn for one search. */
function oldhouse_cast(): array {
	$person="";
	// Optional: without the stafflist module (Resurrection does not have it), or with nobody ranked, the names below are used.
	if (is_module_active("stafflist")){
		$rows = db_query("SELECT a.name FROM " . db_prefix("accounts") . " AS a INNER JOIN " . db_prefix("module_userprefs") . " AS m ON m.userid = a.acctid WHERE m.modulename = ? AND m.setting = ? AND (m.value+0) > 0 ORDER BY RAND() LIMIT 1", true, array("stafflist", "rank"));
		$person = (string)($rows[0]['name'] ?? "");
	}
	if ($person==""){
		// These don't get translated since they are proper names.
		$people = array(getsetting("barkeep", "`tCedrik"), "MightyE");
		$person = $people[e_rand(0, count($people)-1)];
	}

	$suits = array("`)ghost`7", "`4ghoul`7","huge blow-up `Qpumpkin`7","`\$pirate`7","`&skeleton`7","`%cheerleader`7","`#clown`7");
	$suits = translate_inline($suits);
	$suit = $suits[e_rand(0, count($suits)-1)];
	return array($person, $suit);
}

/** Inside a player mutation: rolls the room's outcome, applies it and returns what the page must say. */
function oldhouse_roll(): array {
	global $session;
	$result = (int)e_rand(1,10);
	switch($result){
		case 1:
			$session['user']['gems'] = (int)$session['user']['gems'] + 1;
			debuglog("found 1 gem in the old house");
			break;
		case 2:
		case 3:
		case 4:
			$session['user']['gold'] = (int)$session['user']['gold'] + 100;
			debuglog("found 100 gold in the old house");
			break;
		case 5:
			$session['user']['hitpoints'] = (int)round((int)$session['user']['hitpoints']*1.05);
			break;
		case 6:
			$session['user']['charm'] = (int)$session['user']['charm'] + 1;
			break;
		case 7:
			$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 1);
			set_module_pref("scaretoday",1,"oldhouse");
			break;
		case 8:
			$session['user']['hitpoints'] = max(1, (int)round((int)$session['user']['hitpoints']*0.9));
			set_module_pref("scaretoday",1,"oldhouse");
			break;
		case 9:
			$session['user']['hitpoints'] = max(1, (int)round((int)$session['user']['hitpoints']*0.95));
			set_module_pref("scaretoday",1,"oldhouse");
			break;
		case 10:
			$session['user']['hitpoints'] = max(1, (int)round((int)$session['user']['hitpoints']*0.9));
			set_module_pref("scaretoday",1,"oldhouse");
			break;
	}
	return array("roll"=>$result);
}

/** What the page says about an outcome rolled by oldhouse_roll(). */
function oldhouse_report(array $o, string $person, string $suit, string $partner): void {
	switch($o['roll']){
		case 1:
			output("You look carefully, but see nothing of interest.`n`n");
			output("As you turn to leave, something glistens in the corner of your eye.`n`n");
			output("You find a `5gem!");
			break;
		case 2:
		case 3:
		case 4:
			output("You look carefully, but see nothing of interest.`n`n");
			output("As you gaze about, you are amazed to find `^100 gold!");
			break;
		case 5:
			output("A hollow laugh echoes out from somewhere close by.`n`n");
			output("The sound is oddly familiar, and you decide to investigate.`n`n");
			output("Behind a nearby door, you discover `&%s`7, in a rather awful `&%s `7suit.`n`n",$person,$suit);
			output("You laugh in good humor and make your way back outside.`n`n");
			output("You are `@amused!");
			break;
		case 6:
			output("You have found a pile of heart-shaped chocolates!`n`n");
			output("You help yourself to one for yourself, and a second one for %s`7.",$partner);
			output("You feel `5charming!");
			break;
		case 7:
			output("Before you can even blink, you are confronted by a bizarrely-dressed dancing queen who runs towards you, yelling, \"`&KISS ME!!!`7\"`n`n");
			output("You high-tail it out of there and away from the disturbing creature.`n`n");
			output("You `4lose `7some charm!");
			break;
		case 8:
			output("Just as you begin to relax, `&%s`7 jumps out from another doorway and laughs at you, and you nearly wet your pants in fright.`n`n",$person);
			output("`7You run out of there in a hurry.`n`n");
			output("You `4lose `7some of your hitpoints!");
			break;
		case 9:
			output("You look to one side, only to discover a wizened, decaying head that laughs at you as you run away in terror.");
			output("You `4lose `7some of your hitpoints!");
			break;
		case 10:
			output("An icy hand appears from nowhere, then clutches at your throat and tries to drag you towards it.`n`n");
			output("Sobbing in terror, you flee blindly out onto the street.`n`n");
			output("You `4lose `7some of your hitpoints!");
			break;
	}
}

/** The rooms where a search ends in a roll: the way into every one (the first words of its page). */
function oldhouse_rooms(): array {
	return array(
		"door"=>"`7You push the door open, and enter an old, but lavishly furnished parlor. Many adventurers have been here before you, and the room is now in disarray.`n`n",
		"arch"=>"`7You step through the archway and into the dusty kitchen.`n`n",
		"corridor"=>"`7You cautiously creep forwards into the corridor.`n`n",
		"bureau"=>"`7You approach the bureau to get a better look.",
		"chest"=>"`7You move across the room to the chest, and lift the heavy lid.",
		"desk"=>"`7You make your way across the room, to the desk.`n`n",
		"bed"=>"`7You get down on all fours and peer into the darkness under the bed.",
	);
}

/** What a room's form is bound to: the player, the room and what the house had counted when the page was shown. */
function oldhouse_context(string $room): string {
	global $session;
	return (string)$session['user']['acctid'].":search:".$room.":".(int)get_module_pref("scaretoday", "oldhouse").":".(int)get_module_pref("visitstoday", "oldhouse");
}

function oldhouse_run() {
    global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/partner.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=oldhouse";
	$rooms = oldhouse_rooms();
	$allowed = oldhouse_allowed();

	// 1.1.2 rolled the room's outcome on the GET of the room. It is now the POST of the room's own form.
	$outcome = null;
	$cast = array("", "", "");
	if ($op != "" && isset($rooms[$op]) && $post) {
		$refusal = "You did not search the room. Nothing was changed.";
		// The day's count restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Old House", $refusal, array("Return to the Old House", $home));
		}
		resurrection_consume_action("oldhouse-search", oldhouse_context($op));
		$cast = oldhouse_cast();
		$cast[2] = (string)get_partner();
		try {
			$outcome = resurrection_player_mutation(function () {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "oldhouse"));
				unset($GLOBALS['module_prefs'][$uid]['oldhouse']);
				// The house's own checks (the Enter link is hidden after a scare, and when the day's rooms are searched), made again now.
				if ((int)get_module_pref("scaretoday", "oldhouse") != 0) throw new DomainException('Scared.');
				$visits = (int)get_module_pref("visitstoday", "oldhouse");
				if ($visits >= oldhouse_allowed()) throw new DomainException('Tired.');
				set_module_pref("visitstoday", $visits + 1, "oldhouse");
				return oldhouse_roll();
			});
		} catch (DomainException $error) {
			if ($error->getMessage() === 'Scared.') $outcome = array("roll"=>0);
			elseif ($error->getMessage() === 'Tired.') $outcome = array("roll"=>-1);
			else resurrection_refuse_page(409, $refusal, "Old House", $refusal, array("Return to the Old House", $home));
		}
	} else {
		// The front step begins a new day when one is due, so the forms are never ones the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("Old House");
	$op = (string)httpget('op');
	$scaretoday = (int)get_module_pref("scaretoday", "oldhouse");
	$tired = ((int)get_module_pref("visitstoday", "oldhouse") >= $allowed);
	$closed = ($scaretoday != 0 || $tired);
	output("`&`c`bThe Old House`7`b`c`n");

	if ($outcome !== null) {
		output($rooms[$op]);
		if ($outcome['roll'] == 0) {
			output("There's no way you're going near that place again today.");
			output("Maybe you'll want to visit tomorrow.");
		} elseif ($outcome['roll'] < 0) {
			output("You have searched all you can for one day.");
			output("Maybe you'll want to visit tomorrow.");
		} else {
			oldhouse_report($outcome, $cast[0], $cast[1], $cast[2]);
		}
		villagenav();
	} elseif ($op != "" && isset($rooms[$op])) {
		if ($closed) {
			output("There's no way you're going near that place again today.");
			output("Maybe you'll want to visit tomorrow.");
		} else {
			output($rooms[$op]);
			// 1.1.2: the room's outcome came with this page. Now it is the form's.
			rawoutput("<p>".resurrection_content_form($home."&op=".$op, "oldhouse-search", oldhouse_context($op))
				. "<button class='".resurrection_button_class(true)."'>"
				. htmlspecialchars(translate_inline("Search the room"), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
		}
		villagenav();
    } elseif ($op == "enter" && !$closed) {
		output("`7You push the door and enter the foyer.");
		output("The hairs on the back of your neck stand on end.`n`n");
		output("Ahead of you is a staircase.");
		output("Beside the bottom stair is an archway.");
		output("To your left is a blue door.");
		output("To the right is a corridor.");
		output("Which part will you explore?");
		addnav("Door",$home."&op=door");
		addnav("Stairs",$home."&op=stairs");
		addnav("Archway",$home."&op=arch");
		addnav("Corridor",$home."&op=corridor");
		addnav("Leave","village.php");
    } elseif ($op == "stairs" && !$closed) {
		output("`7You walk up the stairs and onto a wide landing.`n`n");
		output("`7Will you open the chamber door, or visit the study, or will you leave?`n`n");
		addnav("Enter the Chamber",$home."&op=chamber");
		addnav("Visit the Study",$home."&op=study");
		addnav("Leave","village.php");
    } elseif ($op == "study" && !$closed) {
		output("`7You walk forwards and make your way into the Study.`n`n");
		output("Beneath the cobwebs and dust, you see a old chest.");
		output("To one side is a writing desk.`n`n");
		output("What will you do?");
		addnav("C?Look at the Chest",$home."&op=chest");
		addnav("D?Look at the Desk",$home."&op=desk");
		addnav("Leave","village.php");
    } elseif ($op == "chamber" && !$closed) {
		output("`7In the chamber are an ancient four-poster bed, and a large bureau.");
		output("Will you look under the bed, or examine the bureau?");
		addnav("U?Look Under the Bed",$home."&op=bed");
		addnav("E?Examine the Bureau",$home."&op=bureau");
		addnav("Leave","village.php");
    } else {
		output("`7An old and rickety house stands on one side of the darkened laneway.`n`n");
		output("Sickly weeds have overrun what was once a garden.`n`n");
		output("The weathered front door stands slightly ajar.`n`n");
		if (!$closed) {
			output("What will you do?");
			addnav("Enter",$home."&op=enter");
		}elseif ($scaretoday != 0){
			output("There's no way you're going near that place again today.");
			output("Maybe you'll want to visit tomorrow.");
		}else{
			output("You have searched all you can for one day.");
			output("Maybe you'll want to visit tomorrow.");
		}
		addnav("Leave","village.php");
	}
	page_footer();
}
