<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Exodus Specialty
File Name exodus.php
Author: Chris Vorndran (Sichae)
Date:	10/5/2004

Exodus' is a module to basically tie Foilwench to the city.
Kinda like Melagos, it is regged for a certain amount per DK.

*/

function exodus_getmoduleinfo(){
	$info = array(
		"name"=>"Exodus Specialty",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/exodus/exodus.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Allows a user to spend Gems in order to gain extra use points for their specialty. X amount of times per DK, can it be used.",
		"settings"=>array(
			"dktimes"=>"Amount of times Exodus can be used per DK,int|3",
			"goldcost"=>"Cost in gold for Exodus' Services (based on level),int|100",
			"gemcost"=>"Cost in gems for Exodus' Services,int|3",
			"mindk"=>"What is the minimum DK before this shop will appear to a user?,int|0",
			"exodusloc"=>"Where does Exodus appear? (village name),string,25|".getsetting("villagename", LOCATION_FIELDS)
			),
		"prefs"=>array(
			"times"=>"Times a player has used Exodus,int|0",
			)
		);
	return $info;
}
function exodus_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("dragonkilltext");
	module_addhook("scene");
	return true;
}
function exodus_uninstall(){
	return true;
}
function exodus_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'exodus') {
			$args['file'] = 'assets/exodus/scene.webp';
			$args['alt'] = translate_inline("Training: Exodus Specialty");
		}
		break;
	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("exodusloc", "exodus")) {
				set_module_setting("exodusloc", $args['new'] ?? '', "exodus");
			}
		}
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("exodusloc", "exodus")
		&& (int)$session['user']['dragonkills'] >= (int)get_module_setting("mindk", "exodus")) {
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav("Exodus Specialty","runmodule.php?module=exodus&op=enter");
		}
		break;
	case "dragonkilltext":
		output("You wake up in a small clearing. With your Armor and Weapon gone, as is your knowledge.");
		output(" Exodus appears before you and destroys your account in his ledger.");
		set_module_pref("times",0,"exodus");
		break;
	}
	return $args;
}

/** The module that keeps the player's specialty skill ("" when the player has none). */
function exodus_specmodule(): string {
	global $session;
	$specialties = modulehook("specialtymodules", array());
	return (string)($specialties[$session['user']['specialty']] ?? '');
}

/** What Exodus asks, as whole numbers. */
function exodus_price(): array {
	global $session;
	return array(
		"gold"=>max(0, (int)get_module_setting("goldcost", "exodus") * (int)$session['user']['level']),
		"gems"=>max(0, (int)get_module_setting("gemcost", "exodus")),
	);
}

function exodus_context(array $price): string {
	global $session;
	return (string)$session['user']['acctid'].":accept:".$price['gold'].":".$price['gems'];
}

/** Why Exodus turns the player away, in the order 1.1.2 asked: "gold", "gems", "times", or "" when he will teach. */
function exodus_refusal(array $price): string {
	global $session;
	if ((int)$session['user']['gold'] < $price['gold']) return "gold";
	if ((int)$session['user']['gems'] < $price['gems']) return "gems";
	if ((int)get_module_pref("times", "exodus") >= (int)get_module_setting("dktimes", "exodus")) return "times";
	return "";
}

function exodus_turnaway(string $why, array $price){
	if ($why == "gold"){
		output("`7Exodus stares at you blankly.");
		output(" \"`&I may have been here for 7000 years, but I am not stupid.");
		output(" Come back when you have `^%s gold`&, then you can face me.`7\"",$price['gold']);
	}elseif ($why == "gems"){
		output("`7Exodus glares at you.");
		output(" \"`&Please do not try to fool me, come back with `%%s gems`&.\"",$price['gems']);
		output(" Then I might consider it...`7\"");
	}else{
		output("Exodus begins to get angered at the very sight of you.");
		output("Exodus' fury begins to rattle his chains.");
		output(" \"`&Do not try to fool me, for you shall pay the dearest of prices.`7\"`n`n");
		output("Exodus tosses out a chain that binds you. ");
		output("He throws you from the depths of the hole and you slam into a tree.");
		output("\"`3Maybe I should wait until after I kill the dragon, before I go back.`7\"");
	}
}

function exodus_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/villagenav.php");

	$specialty = modulehook("specialtynames", array());
	$color = modulehook("specialtycolor", array());
	$specid = (string)$session['user']['specialty'];
	$spec = (string)($specialty[$specid] ?? '');
	$ccode = (string)($color[$specid] ?? '');
	$module = exodus_specmodule();
	$price = exodus_price();
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=exodus&op=enter";
	// 1.1.2 took the gold and the gems on the GET of op=accept. Accepting is now a POST with a one-use token.
	if ($op == "accept" && !$post) $op = "enter";

	$done = false;
	$turnedaway = "";
	if ($op == "accept") {
		$refusal = "You did not accept the Teachings. Nothing was changed.";
		resurrection_consume_action("exodus-accept", exodus_context($price));
		try {
			resurrection_player_mutation(function () use ($price, $module, &$turnedaway) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename IN (?,?) FOR UPDATE",
					true, array($uid, "exodus", $module));
				unset($GLOBALS['module_prefs'][$uid]['exodus'], $GLOBALS['module_prefs'][$uid][$module]);
				// 1.1.2 charged a player with no specialty and gave nothing.
				if ($module === '') throw new DomainException('No specialty.');
				$turnedaway = exodus_refusal($price);
				if ($turnedaway !== '') throw new DomainException('Turned away.');
				$session['user']['gems'] = (int)$session['user']['gems'] - $price['gems'];
				$session['user']['gold'] = (int)$session['user']['gold'] - $price['gold'];
				set_module_pref("times",(int)get_module_pref("times", "exodus")+1,"exodus");
				debuglog("traded {$price['gems']} gems and {$price['gold']} gold to Exodus for extra specialty usage points.");
				// The skill, three levels at a time. (1.1.2 also did "$b = $uses++", which hands back the old number: it
				// never added a use, and only set the use count to what it already was.)
				set_module_pref("skill",(int)get_module_pref("skill", $module)+3,$module);
			});
			$done = true;
		} catch (DomainException $error) {
			if ($error->getMessage() !== 'Turned away.' && $error->getMessage() !== 'No specialty.') {
				resurrection_refuse_page(409, $refusal, "Exodus' Specialty", $refusal, array("Return to Exodus", $home));
			}
		}
	}

	page_header("Exodus' Specialty");

	if ($done){
		output("Exodus glares upon you. ");
		output("`7\"`&So, you wish to accept the Teachings?`7\" he asks in a gruff voice.`n`n");
		output("`7\"`&So be it...`7\" he bellows as you are lifted from your feet. ");
		output("Exodus bores into your soul and discovers your true strength in %s%s`0.`n`n",$ccode,$spec);
		output("`7You wake up in the middle of the square. ");
		output("Your head sears with pain, as a small light dawns upon you.`n");
		output("You have gained an extra skill point in %s%s.",$ccode,$spec);
	}elseif ($op == "accept" && $module === ''){
		output("`7Exodus peers into your soul and sighs.");
		output(" \"`&You have no specialty for me to teach. Come back when you have found one.`7\"");
	}elseif ($op == "accept"){
		exodus_turnaway($turnedaway, $price);
	}elseif ($op == "decline"){
		output("Exodus lifts you and you are thrown from his pit. ");
		output("As you did not wish to see Exodus today, you walk back into the square for a cold pint of ale.");
	}elseif ((int)get_module_pref("times", "exodus") >= (int)get_module_setting("dktimes", "exodus")){
		// Used up for this DK: what 1.1.2 showed, the first of the three refusals that applies.
		exodus_turnaway(exodus_refusal($price), $price);
	}elseif ($module === ''){
		output("`7You walk to the edge of the village. ");
		output("You look over the cliff and see nothing, yet a large staircase rushes towards you, but with no specialty to your name you turn back.");
	}else{
		output("`7You walk to the edge of the village. ");
		output("You continue walking and you reach the actual edge of the village. ");
		output("You look over the cliff and see nothing, yet a large staircase rushes towards you. ");
		output("A small demon grabs your hand and walks you down the stairs. ");
		output("You reach the bottom of the pit after 3 hours, and you can see no light, except for a large cauldron. ");
		output("A Grand Creature stands before you. ");
		output("A massive beast tied to it's place with huge chains. ");
		output("It's skin is flecked with small containment charms. `n`n");
		output("The beast speaks, \"`&Many years ago, I was taken into captivity by the warriors of old. ");
		output("They locked me in this hell-hole and I haven't been freed since. ");
		output("I have been collecting money, by running a small business down here. ");
		output("I shall teach you the wisdom of ages past, for a price.`7\"`n`n");
		output("`7You still can not take your eyes off of the amazing sight. ");
		output("\"`&My name is Exodus and I shall teach you. ");
		output("My services cost `%%s gems `&and `^%s gold`&. Still wish to learn?`7\"`n`n",$price['gems'],$price['gold']);
		output(" `7\"`&I will teach you how to advance in %s%s `&pending the loot.`7\"`n",$ccode,$spec);
		output("`7The giant sighs, \"`&Yes, mine to teach.`7\"");
		// 1.1.2: addnav("Accept the Teachings", ...&op=accept), a GET that took the gold and the gems.
		rawoutput("<br>".resurrection_content_form("runmodule.php?module=exodus&op=accept", "exodus-accept", exodus_context($price))
			. "<button class='".resurrection_button_class(true)."'>"
			. htmlspecialchars(translate_inline("Accept the Teachings"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Slowly Walk Back","runmodule.php?module=exodus&op=decline");
	}
	villagenav();
	page_footer();
}
