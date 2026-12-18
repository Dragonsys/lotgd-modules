<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
A port of the banking vulture from LoRD.  There's an invisible keyboard-only nav
in the forest ("B"). Deposits all your gold on hand into the bank.
The secret is, you have to know about this first to make use of it.

Also a proof of concept for "secret" navs. I'm almost completely certain this works safely.
*/

function forestbankvulture_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Banking Vulture",
		"version"=>"2.1.0",
		"author"=>"Catscradler<br>Converted by Eric Baugh",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestbankvulture/forestbankvulture.zip",
	);
	return $info;
}

function forestbankvulture_install(){
	module_addhook("forest");
	module_addhook("scene");
	return true;
}

function forestbankvulture_uninstall(){
	return true;
}

function forestbankvulture_dohook($hookname,$args){
	if ($hookname === "scene") {
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'forestbankvulture') {
			$args['file'] = 'assets/forestbankvulture/scene.webp';
			$args['alt'] = translate_inline("Forest: Forest Banking Vulture");
		}
		return $args;
	}
	global $session;
	if ((int)$session['user']['gold']<=0) return $args;

	global $accesskeys,$quickkeys;
	//ALWAYS pass through strtolower as accesskeys is indexed by lowercase
	$hkey=strtolower('b');
	$link="runmodule.php?module=forestbankvulture";

	//Check if the key's taken or the nav is blocked
	//Even if blocknav has been called on this, it can still be added through this
	//method, but will result in a badnav if followed.
	if (!empty($accesskeys[$hkey]) || is_blocked($link))
		return $args;

	//declare the key taken
	$accesskeys[$hkey]=1;

	//set the action for the key: Resurrection's key map is data ([action, url]) read by assets/ui/keys.js,
	//not 1.1.2's inline script line
	$quickkeys[$hkey]=array("go", $link);

	//add it to allowed navs
	addnav("",$link);
	return $args;
}

function forestbankvulture_context($amount){
	global $session;
	return (string)$session['user']['acctid'] . ':vulture:' . (int)$amount;
}

function forestbankvulture_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$link="runmodule.php?module=forestbankvulture";
	$plain="You did not deposit any gold. Nothing was changed.";
	$back=array("Back to the Forest","forest.php");
	page_header("Vulture!");
	if (!$session['user']['alive']) resurrection_refuse_page(409, $plain, "Vulture!", $plain, null);
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		// The hotkey opens this page; the deposit is a form (1.1.2 deposited on the GET).
		$amount=max(0,(int)$session['user']['gold']);
		if ($amount<=0) {
			output("`&You have no gold to throw.");
		} else {
			output("`&You weigh your gold pouch in your hand. You could throw it up into the air...`n`n");
			rawoutput(resurrection_content_form($link, "forestbankvulture", forestbankvulture_context($amount))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Throw your gold pouch"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
		addnav("Back to the Forest","forest.php");
		page_footer();
	}
	resurrection_consume_action("forestbankvulture", forestbankvulture_context(max(0,(int)$session['user']['gold'])));
	try {
		resurrection_player_mutation(function () {
			global $session;
			$amount=(int)$session['user']['gold'];
			if (!$session['user']['alive'] || $amount<=0) throw new DomainException();
			output("`&You throw your gold pouch up into the air gleefully.`n`n");
			output("`0AN UGLY VULTURE `4GRABS `0IT IN MID AIR!");
			$session['user']['goldinbank']=(int)$session['user']['goldinbank']+$amount;
			$session['user']['gold']=0;
			debuglog("deposited $amount gold in the bank by vulture");
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Vulture!", $plain, $back);
	}
	require_once("lib/forest.php");
	forest(true);
	page_footer();
}
