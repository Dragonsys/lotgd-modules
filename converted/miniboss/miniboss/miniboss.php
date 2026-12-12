<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
global $session;
require_once("lib/content_editor.php");
require_once("lib/player_mutation.php");
require_once("lib/sanitize.php");
require_once("lib/villagenav.php");
$back = array("Return to the forest","forest.php");
$refused = "The Mini Boss is not here. Nothing was changed.";
try {
	$op = \Resurrection\Http\Input::choice($_GET, 'op', array('enter','traintoboss','forcedfight','attack'), '');
} catch (InvalidArgumentException $error) {
	resurrection_refuse_page(400, $refused, "Mini Bosses", $refused, $back);
}
list($type, $prefixcolor, $name) = miniboss_boss();
$color = $prefixcolor." ";
$header=color_sanitize($color);
$attackurl = "runmodule.php?module=miniboss&op=attack";
$context = (string)$session['user']['acctid'].":attack:".(int)$session['user']['dragonkills'];
if ($op=="traintoboss"){
	page_header("Bluspring's Warrior Training");
} else {
	page_header("%s%s",$header,$name);
}
if ($op=="enter"){
	output("`b`c%s %s Encounter`b`c",$color,$name);
	output("`n`0There's a %s %s`0 that has been threatening the safety of the kingdom.  You realize that this will be a good test of your skills and a source of glory for your name!",$color,$name);
	output("`n`nIt will not be an easy battle, so you should be at your best.");
	output("`n`nAre you  ready?`n`n");
	// The fight starts with a form (the forest runs it); 1.1.2's "Yes" link started it on a GET.
	if (miniboss_offered()) {
		rawoutput(resurrection_content_form($attackurl, "miniboss", $context)
			. "<button class='" . resurrection_button_class(true) . "'>" . htmlspecialchars(translate_inline("Yes"), ENT_QUOTES, 'UTF-8') . "</button></form>");
	}
	addnav("No","forest.php");
}
if ($op=="traintoboss"){
	output("`b`cBluspring's Warrior Training`b`c");
	output("`^'I see that you're here  for training.  Unfortunately, I cannot train you right now.  There are bigger problems in the kingdom.'");
	output("`n`n`^'Currently, there is a %s %s `^attacking innocent villagers and we need your help.  Go to the forest and seek out this bane.",$color,$name);
	output("When you return, we'll be ready to resume your training. You won't be able to find the `@Green Dragon`^ until this menace is defeated.'");
	if ((int)get_module_pref("miniboss","miniboss")==2) {
		output("`n`n`^'You fought it today and lost. Rest, and seek it out again tomorrow.'");
	}
	villagenav();
}
if ($op=="forcedfight"){
	output("`b`c%s %s Encounter`b`c",$color,$name);
	output("`n`%Before you get a chance to think about what's going on in the world, you're attacked by a %s %s`%!`n`n",$color,$name);
	if (miniboss_offered()) {
		rawoutput(resurrection_content_form($attackurl, "miniboss", $context)
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(full_sanitize(sprintf_translate("Fight the %s %s",$color,$name)), ENT_QUOTES, 'UTF-8') . "</button></form>");
	} else {
		villagenav();
	}
}
if ($op=="attack"){
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		resurrection_refuse_page(405, $refused, "Mini Bosses", $refused, $back);
	}
	resurrection_consume_action("miniboss", $context);
	try {
		resurrection_player_mutation(function () use ($type, $color, $name) {
			global $session;
			if (!miniboss_offered()) throw new DomainException('No boss now.');
			$monster=$color.$name;
			$weapon=(string)get_module_setting("weapon".$type,"miniboss");
			// The boss is handed to the forest as an ordinary forest fight (Resurrection runs no fight on a module page).
			$started = miniboss_startfight(array(
				"creaturename"=>$monster."`0",
				"creatureweapon"=>$weapon !== '' ? $weapon : translate_inline("Claws"),
				"creaturelevel"=>max(1, (int)$session['user']['level']+1),
				"creatureattack"=>(int)round((int)$session['user']['attack']*(float)get_module_setting("att".$type,"miniboss")),
				"creaturedefense"=>(int)round((int)$session['user']['defense']*(float)get_module_setting("def".$type,"miniboss")),
				// From maximum hitpoints (1.1.2 used current hitpoints, so a hurt player met a weaker boss).
				"creaturehealth"=>(int)round((int)$session['user']['maxhitpoints']*(float)get_module_setting("hp".$type,"miniboss")),
				"creaturewin"=>sprintf_translate("`4You have been defeated by a %s`4.  You have died.",$monster),
			), translate_inline("Defeating the Mini Boss earns you no extra turn."));
			if (!$started) throw new DomainException('No fight can start now.');
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $refused, "Mini Bosses", $refused, $back);
	}
	redirect("forest.php?op=fight");
}
page_footer();
