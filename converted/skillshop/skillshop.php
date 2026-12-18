<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//skillshop.php
//2.0 updated nav, preference and cost - Thanks to Kendaer
function skillshop_getmoduleinfo(){
    $info = array(
        "name"=>"Minzer's Skill Shop",
        "version"=>"3.1.0",
        "author"=>"Reznarth, updated by Chris Vorndran<br>Converted by Eric Baugh",
        "category"=>"Village",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/skillshop/skillshop.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"User can pay to have their specialty usage points refreshed.",
		"settings"=>array(
			"Skillshop Settings,title",
	            "cost"=>"Gold needed to refresh skills (based on level),int|1000",
				"max"=>"Max refreshes per day,int|1",
			"Minzer Specifications,title",
				"race"=>"What Race is Minzer,text|Elf",
				"descrip"=>"What does Minzer look like,textarea|Minzer is a tall male, about six feet. His ears are quite rigid and perk at the slightest noise. He has a long flowing mane of blonde hair, with a blue glint to his eyes.",
			"Minzer's Location,title",
				"mindk"=>"What is the minimum DK before this shop will appear to a user?,int|0",
				"shoploc"=>"Where does Minzer appear? (village name),string,25|".getsetting("villagename", LOCATION_FIELDS)
		),
		"prefs"=>array(
			"Skillshop User Preferences,title",
			"refresh"=>"How many times did they refresh skills today,int|0",
		),
    );
    return $info;
}
function skillshop_install(){
    module_addhook("village");
    module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("scene");
    return true;
}

function skillshop_uninstall(){
    return true;
}

function skillshop_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'skillshop') {
			$args['file'] = 'assets/skillshop/scene.webp';
			$args['alt'] = translate_inline("Training: Minzer's Skill Shop");
		}
		break;
	case "newday":
		set_module_pref("refresh",0,"skillshop");
		break;
	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("shoploc", "skillshop")) {
				set_module_setting("shoploc", $args['new'] ?? '', "skillshop");
			}
		}
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("shoploc", "skillshop")
		&& (int)$session['user']['dragonkills'] >= (int)get_module_setting("mindk", "skillshop")) {
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav("Minzer's Skill Shop","runmodule.php?module=skillshop&op=enter");
		}
		break;
	}
	return $args;
}

/** The module that keeps the player's specialty skill and uses ("" when the player has none). */
function skillshop_specmodule(): string {
	global $session;
	$specialties = modulehook("specialtymodules", array());
	return (string)($specialties[$session['user']['specialty']] ?? '');
}

/** The price of a refresh: the setting times the player's level. */
function skillshop_cost(): int {
	global $session;
	return max(0, (int)get_module_setting("cost", "skillshop") * (int)$session['user']['level']);
}

function skillshop_context(int $cost): string {
	global $session;
	return (string)$session['user']['acctid'].":refresh:".$cost;
}

function skillshop_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/villagenav.php");

	$spec = skillshop_specmodule();
	$op = (string)httpget('op');
	$cost = skillshop_cost();
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=skillshop&op=enter";
	// 1.1.2 took the gold on the GET of op=refresh. Refreshing is now a POST with a one-use token.
	if ($op == "refresh" && !$post) $op = "enter";

	$refreshed = false;
	if ($op == "refresh") {
		$refusal = "You did not refresh your skills. Nothing was changed.";
		// The daily count resets at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Minzer's Skill Shop", $refusal, array("Return to the shop", $home));
		}
		resurrection_consume_action("skillshop-refresh", skillshop_context($cost));
		try {
			resurrection_player_mutation(function () use ($spec, $cost) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename IN (?,?) FOR UPDATE",
					true, array($uid, "skillshop", $spec));
				unset($GLOBALS['module_prefs'][$uid]['skillshop'], $GLOBALS['module_prefs'][$uid][$spec]);
				if ($spec === '') throw new DomainException('No specialty.');
				// The checks the shop page made, made again now.
				if ((int)get_module_pref("refresh", "skillshop") >= (int)get_module_setting("max", "skillshop")) throw new DomainException('Come back tomorrow.');
				if ((int)$session['user']['gold'] < $cost) throw new DomainException('Not enough gold.');
				$skill = (int)get_module_pref("skill", $spec);
				if ((int)get_module_pref("uses", $spec) >= $skill / 3) throw new DomainException('No need.');
				set_module_pref("uses", (int)($skill / 3) + 1, $spec);
				$session['user']['gold'] = (int)$session['user']['gold'] - $cost;
				// 1.1.2 stored a 1 here, so with more than one refresh a day allowed the limit was never reached.
				set_module_pref("refresh", (int)get_module_pref("refresh", "skillshop") + 1, "skillshop");
			});
			$refreshed = true;
		} catch (DomainException $error) {
			if (!in_array($error->getMessage(), array('No specialty.', 'Come back tomorrow.', 'Not enough gold.', 'No need.'), true)) {
				resurrection_refuse_page(409, $refusal, "Minzer's Skill Shop", $refusal, array("Return to the shop", $home));
			}
		}
	} else {
		// The shop's front step begins a new day when one is due, so the refresh form is never one the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	$uses = ($spec === '' ? 0 : (int)get_module_pref("uses", $spec));
	$amt = ($spec === '' ? 0 : (int)get_module_pref("skill", $spec) / 3);
	$refresh = (int)get_module_pref("refresh", "skillshop");
	$max = (int)get_module_setting("max", "skillshop");
	$gold = (int)$session['user']['gold'];
	tlschema("list");
	$race = translate_inline((string)get_module_setting("race", "skillshop"));
	tlschema();
	$descrip = (string)get_module_setting("descrip", "skillshop");
	page_header("Minzer's Skill Shop");

	if ($refreshed){
		output("`)Minzer smiles and takes your `^%s `)gold.",$cost);
		output("\"`2Your skills have been refreshed.`)\"");
	}elseif ($refresh < $max){
		output("`)You wander into a small alley, noticing the flickering lights from the old abandoned shoppes.");
		output(" On the ground, you find a small puzzle box.");
		output(" You poke at it with your `&%s`), hoping to jar some kind of spirit.",$session['user']['weapon']);
		output(" A blinding light lifts you off of your feet and tosses you through a window.");
		output(" You hit the ground with a thud and see a tall %s.",$race);
		if ($descrip != "")	output_notl("`n`n%s.",$descrip);
		output(" He takes your hand and lifts you effortlessly.`n`n");
		output("\"`2Hello, my name is Minzer... how may I be of service to you?`)\" he asks.");
		output(" You see a small pamphlet and see that Minzer will refresh your magic.");
		output(" Cost is only `^%s `)gold.`n", $cost);
		$button = false;
		if ($gold>=$cost) {
			$button = true;
		}else{
			output("`n`@You need `^%s `@more gold to do this.",$cost - $gold);
		}
		if ($spec === '' || $uses >= $amt){
			output("`n`)Minzer stares at the magical aura about you.");
			output("\"`2You do not need to refresh today...`)\"");
			$button = false;
		}
		if ($button) {
			// 1.1.2: addnav(array("Refresh Skills - %s Gold",$cost), "...&op=refresh"), a GET that took the gold.
			rawoutput("<br>".resurrection_content_form("runmodule.php?module=skillshop&op=refresh", "skillshop-refresh", skillshop_context($cost))
				. "<button class='".resurrection_button_class(true)."'>"
				. htmlspecialchars(full_sanitize(sprintf_translate("Refresh Skills - %s Gold", $cost)), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
	}else{
		output("`)Minzer stares at you, \"`2You need to come back at the newday... my powers are weak now from helping you earlier...`)\"");
	}
	villagenav();
	page_footer();
}
