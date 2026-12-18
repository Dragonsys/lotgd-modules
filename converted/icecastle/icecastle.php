<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

/* Ice Castle */
/* ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* 11th Nov 2004 */

function icecastle_getmoduleinfo(){
    $info = array(
        "name"=>"The Ice Castle",
        "version"=>"2.1.0",
        "author"=>"Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/icecastle/icecastle.zip",
        "settings"=>array(
            "Ice Castle - Settings,title",
			"icecastleloc"=>"Where does the castle appear (village name),string,50|".getsetting("villagename", LOCATION_FIELDS)
        ),
        "prefs"=>array(
            "Ice Castle - User Preferences,title",
			"scaretoday"=>"Has the user been scared already today?,bool|0",
        )
    );
    return $info;
}

function icecastle_install(){
	module_addhook("changesetting");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("scene");
    return true;
}

function icecastle_uninstall(){
    return true;
}

function icecastle_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "scene":
   		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'icecastle') {
   			$args['file'] = 'assets/icecastle/scene.webp';
   			$args['alt'] = translate_inline("Village: The Ice Castle");
   		}
   		break;
   	case "newday":
		set_module_pref("scaretoday",0,"icecastle");
		break;
   	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("icecastleloc", "icecastle")) {
				set_module_setting("icecastleloc", $args['new'] ?? '', "icecastle");
			}
		}
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("icecastleloc", "icecastle")) {
            tlschema($args['schemas']['tavernnav'] ?? 'village');
			addnav($args['tavernnav'] ?? 'Tavern Street');
            tlschema();
			addnav("The Ice Castle","runmodule.php?module=icecastle");
		}
		break;
	}
    return $args;
}

/** The staff member (or the barkeep or MightyE) and the suit, drawn for one visit to a room. */
function icecastle_cast(): array {
	$person="";
	// Optional: without the stafflist module (Resurrection does not have it), or with nobody ranked, the names below are used.
	if (is_module_active("stafflist")){
		$rows = db_query("SELECT a.name FROM " . db_prefix("accounts") . " AS a INNER JOIN " . db_prefix("module_userprefs") . " AS m ON m.userid = a.acctid WHERE m.modulename = ? AND m.setting = ? AND (m.value+0) > 0 ORDER BY RAND() LIMIT 1", true, array("stafflist", "rank"));
		$person = (string)($rows[0]['name'] ?? "");
	}
	if ($person==""){
		// These don't get translated since they are proper names.
		$people = array(getsetting('barkeep', '`tCedrik'), "MightyE");
		$person = $people[e_rand(0, count($people)-1)];
	}

	// Optional too: in case marquee is not installed (or has no suits set)
	$suits = array();
	if (is_module_active("marquee")) {
		for ($i = 1; $i < 8; $i++) {
			$suit = (string)get_module_setting("suit$i","marquee");
			if ($suit != "") array_push($suits, $suit);
		}
	}
	if (count($suits) == 0) {
		$suit="snowman";
	}else{
		$suits = translate_inline($suits);
		$suit = $suits[e_rand(0, count($suits)-1)];
	}
	return array($person, $suit);
}

/** Inside a player mutation: rolls the room's outcome, applies it and returns what the page must say. */
function icecastle_roll(): array {
	global $session;
	$result = (int)e_rand(1,10);
	$out = array("roll"=>$result, "turnlost"=>false);
	switch($result){
	case 1:
		$session['user']['gems'] = (int)$session['user']['gems'] + 1;
		debuglog("found 1 gem in the ice castle");
		break;
	case 2:
	case 3:
		$session['user']['gold'] = (int)$session['user']['gold'] + 100;
		debuglog("found 100 gold in the ice castle");
		break;
	case 4:
		$session['user']['hitpoints'] = (int)round((int)$session['user']['hitpoints']*1.05);
		break;
	case 5:
		$session['user']['charm'] = (int)$session['user']['charm'] + 1;
		break;
	case 6:
		$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 1);
		set_module_pref("scaretoday",1,"icecastle");
		break;
	case 7:
		$session['user']['hitpoints'] = max(1, (int)round((int)$session['user']['hitpoints']*0.9));
		set_module_pref("scaretoday",1,"icecastle");
		break;
	case 8:
		$session['user']['turns'] = (int)$session['user']['turns'] + 1;
		// be nice to farmies
		if ((int)$session['user']['dragonkills']<=5) $session['user']['turns'] = (int)$session['user']['turns'] + 1;
		break;
	case 9:
		if ((int)$session['user']['turns']>=1) {
			$session['user']['turns'] = (int)$session['user']['turns'] - 1;
			$out['turnlost'] = true;
		}
		$session['user']['hitpoints'] = max(1, (int)round((int)$session['user']['hitpoints']*0.7));
		set_module_pref("scaretoday",1,"icecastle");
		break;
	case 10:
		$session['user']['hitpoints'] = max(1, (int)round((int)$session['user']['hitpoints']*0.9));
		set_module_pref("scaretoday",1,"icecastle");
		break;
	}
	return $out;
}

/** What the page says about an outcome rolled by icecastle_roll(). */
function icecastle_report(array $o, string $person, string $suit, string $partner): void {
	switch($o['roll']){
	case 1:
		output("You look carefully, seeing only ice crystals and lights.`n`n");
		output("As you turn to leave, something glistens in the corner of your eye.`n`n");
		output("You find a `5gem!");
		break;
	case 2:
	case 3:
		output("You look around you, at first seeing only ice crystals and lights.`n`n");
		output("But as you gaze about, you are amazed to find `^100 gold!");
		break;
	case 4:
		output("A hollow laugh echoes out from somewhere close by.`n`n");
		output("The sound is oddly familiar, and you decide to investigate.`n`n");
		output("Behind a sculpture of ice, you discover `&%s`7, in a rather awful `&%s `7suit.`n`n",$person,$suit);
		output("You laugh in good humor and make your way back outside.`n`n");
		output("You are `@amused!");
		break;
	case 5:
		output("A detailed diorama is spread before you.");
		output("Small polar bears, seals, fish and eskimos adorn a lovingly crafted landscape of snow and water.`n`n");
		output("At the front is a bowl of mints.`n`n");
		output("You help yourself to one for yourself, and a second one for %s`7.",$partner);
		output("You feel `5charming!");
		break;
	case 6:
		output("Before you can even blink, you are confronted by a bizarrely-dressed dancing queen who runs towards you, yelling, \"`&KISS ME!!!`7\"`n`n");
		output("You high-tail it out of there and away from the disturbing creature.`n`n");
		output("You `4lose `7some charm!");
		break;
	case 7:
		output("Just as you begin to relax, `&%s`7 jumps out from behind an ice wall and laughs at you, and you nearly wet your pants in fright.`n`n",$person);
		output("`7You run out of there in a hurry.`n`n");
		output("You `4lose `7some of your hitpoints!");
		break;
	case 8:
		output("You have found a small dish of candy canes!`n`n");
		output("You help yourself to one and munch greedily.`n");
		output("You feel `@vigorous!");
		break;
	case 9:
		output("You hear a roar, and terrified of polar bears, you make a mad rush to get out of there!");
		output("As you begin to run, you lose your footing on the slippery ice floor.");
		output("You fall heavily and manage to knock yourself out.`n");
		output("You `4lose `7some of your hitpoints!`n");
		if ($o['turnlost']) output("You `4lose `7a forest fight!`n");
		break;
	case 10:
		output("An icy hand appears from nowhere, then clutches at your throat and tries to drag you towards a hole in the ice.`n`n");
		output("Sobbing in terror, you flee blindly out onto the street.`n`n");
		output("You `4lose `7some of your hitpoints!");
		break;
	}
}

/** The rooms where the walk ends in a roll: the way into every one (the first words of its page). */
function icecastle_rooms(): array {
	return array(
		"iceblue"=>"`7You follow the blue corridor, and enter a lovely room of ice sculptures.`n`n",
		"palegreen"=>"`7You step up the stairs and into a sparkling chamber.`n`n",
		"blue"=>"`7You approach the blue cavern to get a better look.",
		"pink"=>"`7You move across to the pink room with wonder.",
		"orange"=>"`7You make your way across the room, to the orange end of this cavern.`n`n",
		"green"=>"`7You creep forwards into the green ice.",
		"white"=>"`7You move reverently towards the sparkling, pristine white light.",
	);
}

/** What a room's form is bound to: the player, the room and whether the castle is shut for the day. */
function icecastle_context(string $room): string {
	global $session;
	return (string)$session['user']['acctid'].":explore:".$room.":".(int)get_module_pref("scaretoday", "icecastle");
}

function icecastle_run() {
    global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/partner.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=icecastle";
	$rooms = icecastle_rooms();

	// 1.1.2 rolled the room's outcome on the GET of the room. It is now the POST of the room's own form.
	$outcome = null;
	$cast = array("", "snowman", "");
	if ($op != "" && isset($rooms[$op]) && $post) {
		$refusal = "You did not explore the room. Nothing was changed.";
		// The scare restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "The Ice Palace", $refusal, array("Return to the Ice Palace", $home));
		}
		resurrection_consume_action("icecastle-explore", icecastle_context($op));
		$cast = icecastle_cast();
		$cast[2] = (string)get_partner();
		try {
			$outcome = resurrection_player_mutation(function () {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "icecastle"));
				unset($GLOBALS['module_prefs'][$uid]['icecastle']);
				// The castle's own check (the Enter link is hidden after a scare), made again now.
				if ((int)get_module_pref("scaretoday", "icecastle") != 0) throw new DomainException('Scared.');
				return icecastle_roll();
			});
		} catch (DomainException $error) {
			if ($error->getMessage() !== 'Scared.') resurrection_refuse_page(409, $refusal, "The Ice Palace", $refusal, array("Return to the Ice Palace", $home));
			$outcome = array("roll"=>0, "turnlost"=>false);
		}
	} else {
		// The front step begins a new day when one is due, so the forms are never ones the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("The Ice Palace");
	$op = (string)httpget('op');
	$scaretoday = (int)get_module_pref("scaretoday", "icecastle");
	output("`&`c`bThe Ice Palace`7`b`c`n");

	if ($outcome !== null) {
		output($rooms[$op]);
		if ($outcome['roll'] == 0) {
			output("There's no way you're going near that place again today.");
			output("Maybe you'll want to visit tomorrow.");
		} else {
			icecastle_report($outcome, $cast[0], $cast[1], $cast[2]);
		}
		villagenav();
	} elseif ($op != "" && isset($rooms[$op])) {
		if ($scaretoday != 0) {
			output("There's no way you're going near that place again today.");
			output("Maybe you'll want to visit tomorrow.");
		} else {
			output($rooms[$op]);
			// 1.1.2: the room's outcome came with this page. Now it is the form's.
			rawoutput("<p>".resurrection_content_form($home."&op=".$op, "icecastle-explore", icecastle_context($op))
				. "<button class='".resurrection_button_class(true)."'>"
				. htmlspecialchars(translate_inline("Look around"), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
		}
		villagenav();
    } elseif ($op == "enter" && $scaretoday == 0) {
		output("`7You move forward along the pathway, and enter the foyer.");
		output("The sight before you has you in awe.`n`n");
		output("Multiple doorways are lit in many colors, fairy lights adorning every available space.");
		output("Their glow bounces from surface to surface, the blues and yellows and greens shining everywhere like a many-faceted jewel.");
		output("To your left is a doorway in deep blue.");
		output("To the right is an archway of yellow light.");
		output("The dark green corridor is ahead and to the left.");
		output("Beside it is the red walkway.");
		output("Which part will you explore?");
		addnav("Blue",$home."&op=blue");
		addnav("Yellow",$home."&op=yellow");
		addnav("Green",$home."&op=green");
		addnav("Red",$home."&op=red");
		addnav("Leave","village.php");
    } elseif ($op == "yellow" && $scaretoday == 0) {
		output("`7You move through the yellow walkway and into another room.`n`n");
		output("In here you can see two more paths.");
		output("The left shows a shadowed, soft amber glow.`n`n");
		output("To your right is a majestic violet shine.`n`n");
		output("Which will you choose?`n`n");
		addnav("Amber",$home."&op=amber");
		addnav("Violet",$home."&op=violet");
		addnav("Leave","village.php");
    } elseif ($op == "violet" && $scaretoday == 0) {
		output("`7You walk forwards and make your way into the violet room.`n`n");
		output("Again, there are choices before you.");
		output("Glittering lights twinkle on the ceiling, and silver sparkles touch every angled surface, reflecting each other in splendid beauty.");
		output("The right doorway is in sparkling pink.");
		output("In front of you, the corridor continues into an orange incandescence.`n`n");
		output("Where will you go?");
		addnav("Pink",$home."&op=pink");
		addnav("Orange",$home."&op=orange");
		addnav("Leave","village.php");
    } elseif ($op == "amber" && $scaretoday == 0) {
		output("`7In the amber room are still more options.");
		output("A small set of steps lead into a pale green glow.");
		output("To your left is a winding corridor disappearing into ice blue light.");
		addnav("Green",$home."&op=palegreen");
		addnav("Blue",$home."&op=iceblue");
		addnav("Leave","village.php");
    } elseif ($op == "red" && $scaretoday == 0) {
		output("`7You cautiously creep forwards into the red.`n`n");
		output("Before you is a white sparkling doorway.`n`n");
		output("To your left is the green room you could see from the foyer.`n`n");
		output("Which way will you look?`n`n");
		addnav("White",$home."&op=white");
		addnav("Green",$home."&op=palegreen");
		addnav("Leave","village.php");
    } else {
		output("`7Set back from the slurried street, a glittering white cave winks below the lights of the leafless winter trees above.`n`n");
		output("Sculpted ice swans line a cobbled path, leading to the entrance.`n`n");
		output("Pots of candles light them from below, the flames dancing in the gentle air.`n`n");
		if ($scaretoday==0) {
			output("What will you do?");
			addnav("Enter",$home."&op=enter");
		}else{
			output("There's no way you're going near that place again today.");
			output("Maybe you'll want to visit tomorrow.");
		}
		addnav("Leave","village.php");
	}
	page_footer();
}
