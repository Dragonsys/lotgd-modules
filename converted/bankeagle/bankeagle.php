<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Details:
 * This is a module that allows you to automatically bank gold
 * A daily maximum can be set
 * It can show the Eagle image
 * (Gem banking was removed for Resurrection: the game has no gem bank to deposit into.)
*/

function bankeagle_getmoduleinfo() {
	$info = array(
		"name"=>"Banking Eagle",
		"author"=>"`^CortalUX`& - `@Based on Instabank by `^Arune`@.`0<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Forest",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bankeagle/bankeagle.zip",
		"settings"=>array(
			"Bankeagle - General Settings,title",
			"goldbank"=>"Allow Gold banking?,bool|1",
			"dklimit"=>"Dragonkill Limit?,int|0",
			"(set to 0 to ignore),note",
			"gold"=>"Maximum Gold?,int|0",
			"(this sets a daily maximum for transferring- set to 0 to ignore),note",
			"eagleshow"=>"Show the Eagle image?,bool|0",
		),
		"prefs"=>array(
			"Bankeagle - Preferences,title",
			"gold"=>"Gold?,int|0",
		),
	);
	return $info;
}

function bankeagle_install(){
	module_addhook("forest");
	module_addhook("forest-desc");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function bankeagle_uninstall(){
	return true;
}

/** Whether the eagle helps this player (the Dragonkill Limit). */
function bankeagle_allowed(){
	global $session;
	$dklimit = (int)get_module_setting('dklimit','bankeagle');
	return $dklimit == 0 || $dklimit >= (int)$session['user']['dragonkills'];
}

/**
 * What the eagle would carry now: array(gold deposited, reason). The reason is "" for a full deposit, "partial" when
 * the daily maximum cuts it down, "tired" when the maximum is used up, "debt" for a player in debt at the bank,
 * "none" when there is no gold on hand, "off" when gold banking is turned off.
 */
function bankeagle_terms(){
	global $session;
	if ((int)get_module_setting('goldbank','bankeagle') != 1) return array(0, "off");
	if ((int)$session['user']['goldinbank'] < 0) return array(0, "debt");
	$gold = max(0, (int)$session['user']['gold']);
	if ($gold <= 0) return array(0, "none");
	$max = (int)get_module_setting('gold','bankeagle');
	if ($max > 0) {
		$left = $max - (int)get_module_pref('gold','bankeagle');
		if ($left <= 0) return array(0, "tired");
		if ($gold > $left) return array($left, "partial");
	}
	return array($gold, "");
}

function bankeagle_context($gold){
	global $session;
	return (string)$session['user']['acctid'] . ':deposit:' . (int)$gold;
}

function bankeagle_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'bankeagle') {
				$args['file'] = 'assets/bankeagle/scene.webp';
				$args['alt'] = translate_inline("Forest: Banking Eagle");
			}
			break;
		case "forest":
			if (bankeagle_allowed()) {
				addnav("I?Instant Bank","runmodule.php?module=bankeagle&op=bank");
			}
		break;
		case "forest-desc":
			if (!bankeagle_allowed()) {
				output("`n`@Try as you might, the banking Eagle ignores you... you can't be famous enough!");
			}
		break;
		case "newday":
			set_module_pref('gold',0);
			if (!bankeagle_allowed()) {
				output("`n`@Try as you might, the banking Eagle ignores you... you can't be famous enough!");
			} else {
				output("`n`@An Eagle circles overhead... ready to help you bank....");
			}
		break;
	}
	return $args;
}

function bankeagle_image(){
	if ((int)get_module_setting('eagleshow','bankeagle') == 1) {
		output("`c<img src='images/eagle.gif' width='200' height='230' alt='Instant Banking'>`c",true);
	}
}

function bankeagle_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$url = "runmodule.php?module=bankeagle&op=deposit";
	$back = array("Back to the Forest","forest.php");
	$plain = "You did not deposit any gold. Nothing was changed.";
	page_header("Instant Bank");
	if (!bankeagle_allowed() || !$session['user']['alive']) {
		resurrection_refuse_page(409, $plain, "Instant Bank", $plain, $session['user']['alive'] ? $back : null);
	}
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		// The forest's nav shows what the eagle would carry; the deposit itself is a form (1.1.2 deposited on a GET).
		bankeagle_image();
		list($gold, $reason) = bankeagle_terms();
		if ($reason == "debt") {
			output("`3You have a `&debt`3 of `^%s gold`3 at the bank; you cannot send for the Eagle until you pay off your debt.", abs((int)$session['user']['goldinbank']));
			debug("Banking Eagle won't deposit gold- user has debt.");
		} elseif ($reason == "tired") {
			output("`3The Eagle is too tired to carry your gold...");
			debug("Banking Eagle won't deposit gold- user has limit.");
		} elseif ($reason == "none" || $reason == "off") {
			output("`3You have no gold for the Eagle to carry.");
		} else {
			output("You take an empty pouch from your back pocket. If you whistle, a giant Eagle will swoop down from the clouds and carry your gold to the bank.`n`n");
			if ($reason == "partial") {
				output("`^The Eagle is so tired... you can only deposit `@%s`^ gold.`n`n",$gold);
			}
			rawoutput(resurrection_content_form($url, "bankeagle", bankeagle_context($gold))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(sprintf_translate("Whistle for the Eagle (deposit %s gold)", $gold), ENT_QUOTES, 'UTF-8')
				. "</button></form>");
		}
		addnav("Back to the Forest","forest.php");
		page_footer();
	}
	list($shown, $reason) = bankeagle_terms();
	resurrection_consume_action("bankeagle", bankeagle_context($shown));
	try {
		resurrection_player_mutation(function () use ($shown) {
			global $session;
			list($y, $reason) = bankeagle_terms();
			if (!$session['user']['alive'] || !bankeagle_allowed() || $y <= 0 || $y != $shown) throw new DomainException();
			output("You take an empty pouch from your back pocket and put your gold in it. You whistle loudly and suddenly a giant Eagle swoops down from the clouds and takes your sack of gold from you. It flies towards the village and after a little while it returns to you carrying your empty sack and a note on how much money you deposited and how much you have in the bank now.`n");
			$session['user']['goldinbank'] = (int)$session['user']['goldinbank'] + $y;
			$session['user']['gold'] = max(0, (int)$session['user']['gold'] - $y);
			set_module_pref('gold', (int)get_module_pref('gold','bankeagle') + $y, 'bankeagle');
			output("`^`b`nYou deposit `&%s`^ gold into your bank account.`b `nYou now have `&%s`^ gold in the bank.`0", $y, $session['user']['goldinbank']);
			debug("Banking Eagle deposited ".$y." gold.");
			debuglog("deposited $y gold in the bank by eagle");
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Instant Bank", $plain, $back);
	}
	addnav("Back to the Forest","forest.php");
	page_footer();
}
