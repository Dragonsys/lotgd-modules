<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function eva_getmoduleinfo(){
	$info = array(
		"name"=>"Eva's House",
		"author"=>"Spider<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Alley",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/eva/eva.zip",
		"requires"=>array(
			"darkalley"=>"1.2|Spider, The Dark Alley",
		),
	);
	return $info;
}

function eva_install(){
	if (!is_module_installed("darkalley")) {
		output("This module requires the Dark Alley module to be installed.");
		return false;
	}
	else {
		module_addhook("village");
		module_addhook("darkalley");
		module_addhook("scene");
		return true;
	}
}

function eva_uninstall(){
	return true;
}

function eva_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'eva') {
			$args['file'] = 'assets/eva/scene.webp';
			$args['alt'] = translate_inline("Dark Alley: Eva's House");
		}
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("alleyloc", "darkalley")){
			blocknav("gypsy.php");
		}
		break;
	case "darkalley":
		addnav("Shady Houses");
		addnav("Eva's House", "runmodule.php?module=eva");
		break;
	}
	return $args;
}

function eva_run(){
	global $session;
	require_once("lib/commentary.php");
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	addcommentary();
	$cost = (int)$session['user']['level']*20;
	$op = (string)httpget('op');
	$home = "runmodule.php?module=eva";
	$context = (string)$session['user']['acctid'].":pay:".$cost;
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$refused = false;

	// Paying changes the player's gold, so it is a POST with a one-use action token. A GET of op=pay (a reload, a
	// kept page) only shows Eva's front room again.
	if ($op == "pay" && !$post) $op = "";

	if ($op == "pay") {
		$refusal = "You did not pay Eva. Nothing was changed.";
		resurrection_consume_action("eva", $context);
		try {
			resurrection_player_mutation(function () use ($cost) {
				global $session;
				if ((int)$session['user']['gold'] < $cost) throw new DomainException('Not enough gold.');
				$session['user']['gold'] = (int)$session['user']['gold'] - $cost;
				debuglog(sprintf("spent %s gold to speak to the dead", $cost));
			});
		} catch (DomainException $error) {
			if ($error->getMessage() !== 'Not enough gold.') {
				resurrection_refuse_page(409, $refusal, "Eva's House", $refusal, array("Return to Eva's House", $home));
			}
			$refused = true;
		}
		if (!$refused) redirect($home."&op=talk");
	} elseif ($op != "talk") {
		// The front room begins a new day when one is due (1.1.2 called checkday() here).
		resurrection_checkday_on_rollover();
	}

	if ($op=="pay"){
		// Only reached when the player could not afford the seance (nothing was taken).
		page_header("Eva's House");
		output("`7`c`bEva's House`b`c`n");
		output("`5You offer Eva all of your `^%s`5 gold to hold a seance, however she informs you that the dead may not require money, but she does, and refuses to talk to you further.",$session['user']['gold']);
		addnav("Return to the Alley","runmodule.php?module=darkalley");
	}

	elseif ($op=="talk"){
		page_header("In a deep trance, you talk with the shades");
		output("`7`c`bEntranced Seance`b`c`n");
		output("Eva leads you to a small table with a chair either side, and motions you to sit.");
		output("She takes her place and begins the seance, moments later you are entranced and are able to talk to the dead.`n");
		viewcommentary("shade","Project",25,"projects");
		addnav("Snap out of your trance","runmodule.php?module=darkalley");
	}

	else{
		page_header("Eva's House");
		output("`7`c`bEva's House`b`c`n");
		output("You tap Eva's door and it creaks open, warily stepping inside you note that noone appears to have opened the door.");
		output("Eva is sitting in a comfortable looking armchair staring at you.`n`n");
		output("`3\"I've been expecting you `#%s`3, welcome.  I take it you wish to converse with the deceased, that will cost you `^%s`3 gold.\"",$session['user']['name'],$cost);
		// 1.1.2: addnav("Pay to hold a seance", ...&op=pay), a GET that took the gold.
		rawoutput("<br>".resurrection_content_form($home."&op=pay", 'eva', $context)
			. "<button class='".resurrection_button_class(true)."'>"
			. htmlspecialchars(translate_inline("Pay to hold a seance"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Return to the Alley","runmodule.php?module=darkalley");
		if ((int)($session['user']['superuser'] ?? 0)>1) addnav("Superuser seance","runmodule.php?module=eva&op=talk");
	}
	modulehook("eva-footer");
	page_footer();
}
