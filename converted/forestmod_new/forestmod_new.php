<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// mod for quick fights in the wood
//note that this is for Version Dragonprime 1.1.1
// you *cannot* use it for lower version.
// Resurrection: the "till the end" search links are gone (the forest's search no longer reads auto=full; the fight
// page offers the core's own automatic fighting instead). Complete Healing is kept.

function forestmod_new_getmoduleinfo(){
	$info = array(
		"name"=>"Forst Modification inspired by XChrisX for 1.1.1 DP Version",
		"version"=>"2.1.0",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestmod_new/forestmod_new.zip",

	);
	return $info;
}

function forestmod_new_install(){
	module_addhook("forest");
	module_addhook("scene");
	return true;
}

function forestmod_new_uninstall(){
	return true;
}

/** The hitpoints a complete heal brings the player to: maximum hitpoints, plus Tynan's bonus when that module runs. */
function forestmod_new_target(){
	global $session;
	$maxhit = (int)$session['user']['maxhitpoints'];
	//tynan is interfering
	if (is_module_active("tynan")) $maxhit += (int)round((float)get_module_pref("hitpoints","tynan"),0);
	return $maxhit;
}

/** The price of a complete heal (extracted from healer.php, with a 5% surcharge). */
function forestmod_new_cost(){
	global $session;
	$loglev = log(max(1,(int)$session['user']['level']));
	$cost = ($loglev * ((int)$session['user']['maxhitpoints']-(int)$session['user']['hitpoints'])) + ($loglev*10);
	$cost = round($cost,0);
	$result=modulehook("healmultiply",array("alterpct"=>1.0));
	$cost*=(float)($result['alterpct'] ?? 1.0)+0.05;
	return max(0,(int)round($cost,0));
}

function forestmod_new_context($cost){
	global $session;
	return (string)$session['user']['acctid'] . ':heal:' . (int)$cost . ':' . (int)$session['user']['hitpoints'];
}

function forestmod_new_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'forestmod_new') {
				$args['file'] = 'assets/forestmod_new/scene.webp';
				$args['alt'] = translate_inline("Forest: Forest Modification");
			}
			break;
		case "forest":
			$cost = forestmod_new_cost();
			if ((int)$session['user']['gold'] >= $cost && (int)$session['user']['maxhitpoints']-(int)$session['user']['hitpoints']>0) {
				addnav("Actions");
				addnav(array("Complete Healing (%s gold)",$cost),"runmodule.php?module=forestmod_new&op=heal");
			}
			break;
	}
	return $args;
}

function forestmod_new_run() {
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$url = "runmodule.php?module=forestmod_new&op=heal";
	$plain = "You were not healed. Nothing was changed.";
	$back = array("Return to the forest","forest.php");
	if (httpget('op') !== "heal") resurrection_refuse_page(404, $plain, "Marco, the flying healer", $plain, $back);
	page_header("Marco, the flying healer");
	output("`^`c`bMarco, the flying healer`b`c");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		$cost = forestmod_new_cost();
		if (!$session['user']['alive'] || (int)$session['user']['hitpoints'] >= forestmod_new_target()) {
			output("`n`nYou don't need any healing, my %s.",translate_inline($session['user']['sex']?"Heroine":"Hero"));
		} elseif ((int)$session['user']['gold'] < $cost) {
			output("`n`nA complete heal costs `^%s gold`0, and you don't have that much.",$cost);
		} else {
			output("`n`nA complete heal costs `^%s gold`0.`n`n",$cost);
			rawoutput(resurrection_content_form($url, "forestmod_new", forestmod_new_context($cost))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(sprintf_translate("Complete Healing (%s gold)",$cost), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
		addnav("Return to the forest","forest.php");
		page_footer();
	}
	resurrection_consume_action("forestmod_new", forestmod_new_context(forestmod_new_cost()));
	try {
		resurrection_player_mutation(function () {
			global $session;
			// Checked again on the locked account: never heal for free and never charge below 0.
			$cost = forestmod_new_cost();
			$maxhit = forestmod_new_target();
			if (!$session['user']['alive'] || (int)$session['user']['hitpoints'] >= $maxhit ||
				(int)$session['user']['gold'] < $cost) throw new DomainException();
			$session['user']['hitpoints'] = $maxhit;
			$session['user']['gold'] = max(0,(int)$session['user']['gold'] - $cost);
			output("`n`nNow you're fully healed, my %s.",translate_inline($session['user']['sex']?"Heroine":"Hero"));
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Marco, the flying healer", $plain, $back);
	}
	require_once("lib/forest.php");
	forest(true);
	output_notl("`0");
	page_footer();
}
