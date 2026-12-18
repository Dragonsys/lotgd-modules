<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/* ver 1.0.1 by Atrus - blackwolf99@gmail.com */
/* ver 1.0.2 - slight cleanup by Kendaer */
/* 15 April 2005 */

function strategyhut_getmoduleinfo(){
	$info = array(
		"name"=>"The Strategy Hut",
		"version"=>"2.1.0",
		"author"=>"Atrus<br>Converted by Eric Baugh",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/strategyhut/strategyhut.zip",
		"settings"=>array(
			"cost"=>"How much gold does a visit cost,int|5",
			"hutloc"=>"Where does it appear,string,50|".getsetting("villagename", LOCATION_FIELDS)
		),
	);
	return $info;
}

function strategyhut_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("scene");
	return true;
}

function strategyhut_uninstall(){
	return true;
}

function strategyhut_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'strategyhut') {
			$args['file'] = 'assets/strategyhut/scene.webp';
			$args['alt'] = translate_inline("Village: The Strategy Hut");
		}
		break;
	case "village":
		if(($session['user']['location'] == get_module_setting("hutloc", "strategyhut")) &&
				(!(int)$session['user']['dragonkills'] ||
				 (int)$session['user']['superuser'])){
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav(" ?The Strategy Hut","runmodule.php?module=strategyhut");
		}
		break;
	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("hutloc", "strategyhut")) {
				set_module_setting("hutloc", $args['new'] ?? '', "strategyhut");
			}
		}
		break;
	}
	return $args;
}

/** The tips Atrus gives, as they read for Resurrection ({deathoverlord} is the lord of the dead's name). */
function strategyhut_tips(): array {
	return array(
		"\"`^Heal often, bank often.`3\"",
		"\"`^Think balance: weapons and armor must be close in level, not enough defense and your first attack will be your last.`3\"",
		"\"`^Don't be afraid to slum, in the lower DK levels, speed is NOT a priority. Later is different.`3\"",
		"\"`^That stat bar is your life, when it gets into the yellow zone, heal. When it goes red, pray.`3\"",
		"\"`^In PvP, pick your targets with care. If not sure, DON'T... or you'll be explaining to {deathoverlord}`^ what happened.`3\"",
		"\"`^You don't always need to resurrect. There will be times to save favor for emergencies.`3\"",
		"\"`^If it's a game bug, petition it. If it's a gameplay issue, petition it.`3\"",
		"\"`^A good offense is not always a good defense, even the strongest players die in the forest.`3\"",
		"\"`^Confidence is one thing: attacking a God is suicide. Check the bio first.`3\"",
		"\"`^Keep an open mind and think it through. Only a fool fights blindly.`3\"",
		"\"`^There is a dragon, and when you are ready, it will be too. Patience.`3\"",
		// Resurrection has no travel between towns (the Cities module is not part of it): the tip is about the forest.
		"\"`^The forest is dangerous when you are hurt. Heal first.`3\"",
		"\"`^Talk to everyone in the village, visit the shops and stalls. Explore. Learn.`3\"",
		"\"`^Lower DK players die often in the beginning. It happens to all of us.`3\"",
		"\"`^When you face the dragon, be ready and fully healed... or it will eat you for lunch.`3\"",
		"\"`^Your mount or familiar is an asset... learn what it can do, and know its limits. *And* yours, as well.`3\"",
		"\"`^There is no shame in knowing when to run. Better a bruised ego than a visit to {deathoverlord}`^.`3\"",
		// 1.1.2 also said to log in only once a game day "or you will be killed repeatedly". Nothing in Resurrection does that.
		"\"`^If you can't resurrect, log off and wait for New Day. You are already dead.`3\"",
		"\"`^A good player treats his fellows with courtesy and respect. A wise player knows that new friends can help him succeed.`3\"",
		"\"`^Don't forget to feed your mount or familiar.`3\""
	);
}

function strategyhut_context(int $cost): string {
	global $session;
	return (string)$session['user']['acctid'].":advice:".$cost;
}

function strategyhut_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");

	$cost = max(0, (int)get_module_setting("cost", "strategyhut"));
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	// 1.1.2 took the gold on the GET of op=ask. Asking is now a POST with a one-use token.
	if ($op == "ask" && !$post) $op = "";

	$paid = false;
	$broke = false;
	if ($op == "ask") {
		$refusal = "You did not ask for advice. Nothing was changed.";
		resurrection_consume_action("strategyhut-ask", strategyhut_context($cost));
		try {
			resurrection_player_mutation(function () use ($cost) {
				global $session;
				if ((int)$session['user']['gold'] < $cost) throw new DomainException('Not enough gold.');
				$session['user']['gold'] = (int)$session['user']['gold'] - $cost;
				debuglog("spent $cost gold at the strategy hut");
			});
			$paid = true;
		} catch (DomainException $error) {
			if ($error->getMessage() !== 'Not enough gold.') {
				resurrection_refuse_page(409, $refusal, "The Strategy Hut", $refusal, array("Return to the hut", "runmodule.php?module=strategyhut"));
			}
			$broke = true;
		}
	}

	page_header("The Strategy Hut");

	output("`5`c`bThe Strategy Hut`b`c");

	if ($op==""){
		rawoutput("<p>".resurrection_content_form("runmodule.php?module=strategyhut&op=ask", "strategyhut-ask", strategyhut_context($cost))
			. "<button class='".resurrection_button_class(true)."'>"
			. htmlspecialchars(full_sanitize(sprintf_translate("Ask for Advice (%s gold)", $cost)), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
		output("`&You enter the hut, to find `6Atrus `&busy at his desk.");
		output("\"`^Well, a young warrior in search of help!");
		output("For a small fee, I will offer advice to you.`3\"`n`n" );
		output("`&Hesitantly, you approach the burly warrior.`n`n");
		output("`&You blink a few times before you realize he was actually talking to you.");
		output("`6Atrus `&doesn't seem very patient, so you'd better decide quickly if you want to hear his advice!`n");
	} elseif ($broke){
		output("`&You go through your pockets, searching for money, but you don't have enough.");
		output("After a moment of intense searching, `6Atrus `&starts to scowl, and you decide to leave before he gets annoyed.`n`n");
	} elseif ($paid) {
		output("`&You give `6Atrus `^%s gold`7.", $cost);
		output("`&He nods, and thinks for a moment.`n`n");
		$phrases = strategyhut_tips();
		$question=e_rand(0,count($phrases)-1);
		$myphrase = translate_inline($phrases[$question]);
		$myphrase = str_replace('{deathoverlord}', (string)getsetting('deathoverlord', '`$Ramius'), $myphrase);
		output_notl("%s`n`n",$myphrase);
		output("`&You ponder his advice for a moment, before thanking him and making your exit.`n`n");
	}
	villagenav();
	page_footer();
}
