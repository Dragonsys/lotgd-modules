<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Poison Healing
Author: Seekey - based on the work from Eth "Spring a soul"
Version: 1.0
About: You can buy a Antidote at the Gypsy. This one is written because I have made a buff named "poisonbuff". 
You can simply change the Name of the Buff to any other one in the Settings. 
Thanks to Iori for the Name Change Idea into the Settings Area. 
Translation Ready
*/
function antidote_getmoduleinfo(){
	$info = array(
		"name"=>"Gypsy Addon - Poison Healing",
		"version"=>"2.1.0",
		"author"=>"Seekey - Name Settings Idea by Iori<br>Converted by Eric Baugh",
		"category"=>"Gypsy",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/antidote/antidote.zip",
		"settings"=>array(
            "Poison Healing - Settings,title",
			"costgems"=>"How much gems for Healing the Poison?,int|3",
			"costgold"=>"How much gold for Healing the Poison?,int|300",
			"buffname"=>"Key of the bad buff (the first word given to apply_buff; several keys separated by semicolons).,text|poisonbuff",
        ),
	);
	return $info;
}

function antidote_install(){
	module_addhook("gypsy");
	module_addhook("scene");
	return true;
}

function antidote_uninstall(){
	return true;
}

/** The buff keys the antidote cures (the setting holds one, or several separated by semicolons). */
function antidote_keys(): array {
	$keys = array();
	foreach (explode(";", (string)get_module_setting("buffname", "antidote")) as $key) {
		$key = trim($key);
		if ($key !== "") $keys[] = $key;
	}
	return $keys;
}

/** The keys among them the player has a buff for right now. */
function antidote_poisoned(): array {
	$have = array();
	foreach (antidote_keys() as $key) if (has_buff($key)) $have[] = $key;
	return $have;
}

function antidote_dohook($hookname,$args){
	if ($hookname === "scene") {
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'antidote') {
			$args['file'] = 'assets/antidote/scene.webp';
			$args['alt'] = translate_inline("Gypsy: Antidote");
		}
		return $args;
	}
	global $session;
	if ($hookname == "gypsy" && antidote_poisoned() !== array()) {
		addnav("Healing");
		addnav("Get a Antidote", "runmodule.php?module=antidote&op=free&what=ask");
	}
	return $args;
}

function antidote_context(int $costgems, int $costgold): string {
	global $session;
	return (string)$session['user']['acctid'].":agree:".$costgems.":".$costgold.":".implode(";", antidote_poisoned());
}

function antidote_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$what = (string)httpget('what');
	$costgems = max(0, (int)get_module_setting("costgems", "antidote"));
	$costgold = max(0, (int)get_module_setting("costgold", "antidote"));
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$ask = "runmodule.php?module=antidote&op=free&what=ask";
	// 1.1.2 took the price on the GET of what=agree. Buying is now a POST with a one-use token.
	if ($op == "free" && $what == "agree" && !$post) $what = "ask";

	$bought = false;
	$short = false;
	if ($op == "free" && $what == "agree") {
		$refusal = "You did not buy the antidote. Nothing was changed.";
		resurrection_consume_action("antidote-agree", antidote_context($costgems, $costgold));
		try {
			resurrection_player_mutation(function () use ($costgems, $costgold) {
				global $session;
				// The checks the offer page made, made again now.
				$have = antidote_poisoned();
				if ($have === array()) throw new DomainException('No poison.');
				if ((int)$session['user']['gems'] < $costgems || (int)$session['user']['gold'] < $costgold) throw new DomainException('Cannot pay.');
				$session['user']['gems'] = (int)$session['user']['gems'] - $costgems;
				$session['user']['gold'] = (int)$session['user']['gold'] - $costgold;
				foreach ($have as $key) strip_buff($key);
				// 1.1.2 set the hitpoints to the maximum; a player above it keeps what they have.
				$session['user']['hitpoints'] = max((int)$session['user']['hitpoints'], (int)$session['user']['maxhitpoints']);
				debuglog("bought an antidote for $costgems gems and $costgold gold at the gypsy");
			});
			$bought = true;
		} catch (DomainException $error) {
			if ($error->getMessage() === 'Cannot pay.') $short = true;
			else resurrection_refuse_page(409, $refusal, "Antidote", $refusal, array("Return to the gypsy's tent", "gypsy.php"));
		}
	}

	page_header("Antidote");
	if ($op == "free" && $bought){
		output("`5Pocketing your gems, the old Woman give you a small bottle.");
		output(" `5You open it and drink.`n`n");
		output("\"`5It is done, %s,\" she rasps. \"Now you can go back and fight your monsters.`n`n", translate_inline($session['user']['sex']?"my pretty":"my handsome"));
	}elseif ($op == "free" && antidote_poisoned() === array()){
		output("`5The old woman peers at you and shakes her head. \"There is no poison in your veins, %s. Keep your coin.\"`n`n", translate_inline($session['user']['sex']?"my pretty":"my handsome"));
	}elseif ($op == "free"){
		output("`5The old woman grows a sinister grin.`n`n");
		output("`5\"So, you are infected and have a poison in your vains,\" she says.");
		output("`5\"I can sell you an Antidote, but this will cost you `%%s `5gems and `^%s`5 of your gold`5.\"`n`n", $costgems, $costgold);
		if ($short || (int)$session['user']['gems'] < $costgems || (int)$session['user']['gold'] < $costgold){
			output("`3You are ashamed to find you cannot afford the old woman's price.`n`n");
		}else{
			// 1.1.2: addnav("Agreed", "...&what=agree"), a GET that took the price.
			rawoutput("<p>".resurrection_content_form("runmodule.php?module=antidote&op=free&what=agree", "antidote-agree", antidote_context($costgems, $costgold))
				. "<button class='".resurrection_button_class(true)."'>"
				. htmlspecialchars(translate_inline("Agreed"), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
		}
	}
	addnav("Go Back", "gypsy.php");
	page_footer();
}
