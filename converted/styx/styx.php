<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// first released for 0.9.7 ger: 22062004
// re-released as module for 0.9.8 prerelease.4: 25082004
//
// Another work from that stupid german guy anpera who lives for LoGD by Eric Stevens
//
// Escape from death, or haunt the world of the living from beyond your grave
// or do other things you wouldn't have thought to be possible at all.
//
// Have fun!

require_once("lib/commentary.php");

function styx_getmoduleinfo(){
	$info = array(
		"name"=>"River of Souls",
		"author"=>"A. Rauch (anpera)<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Graveyard Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/styx/styx.zip",
	);
	return $info;
}

function styx_install(){
	module_addeventhook("graveyard", "return 100;");
	return true;
}

function styx_uninstall(){
	return true;
}

/** The places of the living a dead soul can haunt: the game's own public chat sections (never the Shades, the staff chat, a clan hall or a place only some may enter). */
function styx_sections(): array {
	return array("village", "inn", "grassyfield", "gardens");
}

/** The event is over: back to the graveyard. */
function styx_end(): void {
	global $session;
	$session['user']['specialinc'] = "";
	$session['user']['specialmisc'] = "";
}

/** Try to escape from death. Every attempt costs one grave fight (a soul with none left cannot get away); one try in four succeeds. */
function styx_escape(): void {
	global $session;
	$was = e_rand(1, 4);
	if ((int)$session['user']['gravefights'] <= 0) {
		$was = 4;
	} else {
		$session['user']['gravefights'] = max(0, (int)$session['user']['gravefights'] - 1);
	}
	output("`7Your soul follows the river of the dead upstream. You see many souls being swept along, some are ferried in boats by dead boatmen, and others try to escape, just like you.");
	if ($was == 2) { // luckily escapes
		output("`7 Finally you see a light on the horizon, where the river seems to spring from. You hurry towards it.");
		output("`n`n`#You manage to escape from the Land of the Shades!`n`n`7Exhausted, you open your eyes. Your body badly needs healing if you do not want to lose it again at once. How long you were dead you cannot say, but it cannot have been very long.");
		$session['user']['alive'] = true;
		$session['user']['hitpoints'] = 1;
		$session['user']['spirits'] = -6;
		if ((int)$session['user']['turns'] > 2) $session['user']['turns'] = (int)$session['user']['turns'] - 2;
		// The companions the Shades put aside come back with the living, as at a new day.
		require_once("lib/extended-battle.php");
		unsuspend_companions("allowinshades", true);
		invalidatedatacache("list.php-warsonline");
		addnav(array("Go to %s", $session['user']['location']), "village.php");
		addnews("`&%s`& managed to escape from the Land of the Shades.", $session['user']['name']);
	} else { // escape fails
		output("`7 The many hands that reach for you out of the river slow your escape. At last they drag you right into the river. You are washed back into the land of the dead, straight to `\$Ramius`7' feet.");
		output("`n`nYour escape attempt has failed.");
	}
	styx_end();
}

function styx_runevent($type){
	global $session;
	$op = (string)httpget('op');
	$subop = (string)httpget('subop');
	$session['user']['specialinc'] = "module:styx";
	// The river is for the dead; a living player who is somehow here goes back to the village.
	if ($session['user']['alive']) {
		styx_end();
		redirect("village.php");
	}
	// A new day is due: it is taken at the graveyard, not here.
	if (is_new_day()) {
		styx_end();
		output("`7The strange glimmer fades before you reach it.");
		return;
	}
	$mine = (string)$session['user']['specialmisc'];

	if ($op == "enterdead") { // try to escape from death
		styx_escape();

	} elseif ($op == "leave") { // leave special
		output("`7You leave the River of Souls and return to the graveyard.");
		styx_end();

	} elseif ($op == "explore") { // explore this place
		if ($subop == "favor") { // buy a good word for favor by promising Hatetepe 2 gems
			if (!str_starts_with($mine, "shop:") || (int)$session['user']['gems'] < 2) { styx_end(); output("`7Hatetepe has gone, and you find yourself back in the graveyard."); return; }
			output("`7For a little more favor with `\$Ramius`7 you would even sell your soul. Oops! Better not. So you promise this silly soul");
			output(" a few of your gems, which are of no use to you down here anyway. How you are supposed to hand `4Hatetepe`7 the stones is the last thing on your mind - you would even be glad if he never asked for them.`n");
			output("`4Hatetepe`7 promises to put in a good word for you with `\$Ramius`7. Just as you want to ask him what he can possibly do with gems down here,");
			output(" you find yourself back in the graveyard...");
			$session['user']['deathpower'] = (int)$session['user']['deathpower'] + 10;
			$session['user']['gems'] = (int)$session['user']['gems'] - 2;
			styx_end();
			debuglog("spent 2 gems for 10 deathpower in graveyard");
		} elseif ($subop == "gem") { // spend 5 favor to gain 1 gem
			if (!str_starts_with($mine, "shop:") || (int)$session['user']['deathpower'] < 5) { styx_end(); output("`7Hatetepe has gone, and you find yourself back in the graveyard."); return; }
			output("`4Hatetepe`7 promises to put a gem aside for you in the village. Just as you want to ask him how he will do that without ever setting foot in the world of the living,");
			output(" you find yourself back in the graveyard...");
			$session['user']['gems'] = (int)$session['user']['gems'] + 1;
			$session['user']['deathpower'] = (int)$session['user']['deathpower'] - 5;
			styx_end();
			debuglog("bought 1 gem with 5 deathpower in graveyard");
		} elseif ($subop == "gf") { // buy a grave fight
			if (!str_starts_with($mine, "shop:") || (int)$session['user']['gems'] < 1) { styx_end(); output("`7Hatetepe has gone, and you find yourself back in the graveyard."); return; }
			output("`7You promise `4Hatetepe`7 one of your gems, which are quite worthless down here, and suddenly find yourself back in the graveyard...");
			$session['user']['gravefights'] = (int)$session['user']['gravefights'] + 1;
			$session['user']['gems'] = (int)$session['user']['gems'] - 1;
			styx_end();
			debuglog("spent 1 gem for 1 gravefight in graveyard");
		} elseif ($subop == "gf3") { // buy 3 grave fights
			if (!str_starts_with($mine, "shop:") || (int)$session['user']['gems'] < 5) { styx_end(); output("`7Hatetepe has gone, and you find yourself back in the graveyard."); return; }
			output("`7You promise `4Hatetepe`7 five of your gems, which are quite worthless down here, and suddenly find yourself back in the graveyard...");
			$session['user']['gravefights'] = (int)$session['user']['gravefights'] + 3;
			$session['user']['gems'] = (int)$session['user']['gems'] - 5;
			styx_end();
			debuglog("spent 5 gems for 3 gravefight in graveyard");
		} elseif ($subop == "spuken") { // spooky messages in a place of the living
			$where = (string)preg_replace('/^(shop|haunt):/', '', $mine);
			if ($mine === "" || !in_array($where, styx_sections(), true)) {
				styx_end();
				output("`7The way to the world of the living is closed to you, and you make your way back to the graveyard.");
			} elseif ((int)$session['user']['deathpower'] <= 0) { // not enough favor
				output("`7You have no favor left to waste in this way. Sad that you have just thrown away your chance of getting out of the land of the dead today,");
				output(" you make your way back to the graveyard. ");
				styx_end();
			} else { // chat with the world of the living
				output("`7You lose one favor and make contact with the world of the living.`n You have `b`4%s`b`7 favor left.`n`n", (int)$session['user']['deathpower'] - 1);
				addcommentary();
				viewcommentary($where, "Haunt", 10, "sighs from somewhere");
				addnav("To the graveyard", "graveyard.php?op=leave");
				$session['user']['deathpower'] = (int)$session['user']['deathpower'] - 1;
			}
		} else { // what you find
			$what = e_rand(1, 3);
			if ((int)$session['user']['gravefights'] <= 0) $what = 4;
			$sections = styx_sections();
			$where = $sections[e_rand(0, count($sections) - 1)];
			if ($what == 2) { // introduce Hatetepe
				$session['user']['specialmisc'] = "shop:" . $where;
				output("`7\"`!Greetings!`7\", an old soul speaks to you, one who seems to have been here for ages. \"`!I am `4Hatetepe`!, ");
				output("the dead merchant who never died, always on the move and here since forever. I trade goods that never belonged to me. They bring you an advantage, in the realm of the dead as well as in the realm of the living, that is none at all.");
				output(" So, may I offer you or take from you some possessions, material or spiritual?`7\"");
				addnav("Buy");
				if ((int)$session['user']['gems'] > 0) addnav("1 grave fight for 1 gem", "graveyard.php?op=explore&subop=gf");
				if ((int)$session['user']['gems'] > 4) addnav("3 grave fights for 5 gems", "graveyard.php?op=explore&subop=gf3");
				if ((int)$session['user']['deathpower'] > 4) addnav("1 gem for 5 favor", "graveyard.php?op=explore&subop=gem");
				if ((int)$session['user']['gems'] > 1) addnav("10 favor for 2 gems", "graveyard.php?op=explore&subop=favor");
				if ((int)$session['user']['deathpower'] > 0) addnav("Haunt for favor", "graveyard.php?op=explore&subop=spuken");
				addnav("Other");
				modulehook("styx", array());
				addnav("To the graveyard", "graveyard.php?op=leave");
			} elseif ($what == 3 || $what == 1) { // enable chat
				$session['user']['specialmisc'] = "haunt:" . $where;
				output("`7You discover a way to get in touch with the world of the living! It will cost you a good deal ");
				output("of favor, though, and whether anyone will hear you, not even the gods know.");
				addnav("Haunt for favor", "graveyard.php?op=explore&subop=spuken");
				addnav("To the graveyard", "graveyard.php?op=leave");
			} else { // nothing can be found
				output("`7For a moment you thought you had seen something, but you find nothing special here at all.");
				styx_end();
			}
		}
	} else { // River of Souls intro
		output("`7You notice a strange glimmer and walk towards it.`nYou have found the `bRiver of Souls`b! That strange place, ");
		output("said to link the realm of the dead with the world of the living, and where all the dead creatures come from that once haunted the forest and now haunt the graveyard. You scent a chance to escape from the realm of the dead, but you also know the ");
		output("dangers of such an undertaking.`n`nWill you dare the escape? Or would you rather explore this fabled place?");
		addnav("Try to escape", "graveyard.php?op=enterdead");
		addnav("Explore this place", "graveyard.php?op=explore");
		addnav("Back to the graveyard", "graveyard.php?op=leave");
	}
}

function styx_run(){
}
