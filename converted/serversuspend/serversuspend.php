<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready
function serversuspend_getmoduleinfo(){
	$info = array(
		"name"=>"Server Maintenance Suspension",
		"version"=>"2.0.1",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/serversuspend/serversuspend.zip",
		"settings"=>array(
			"Server Maintenance Suspension,title",
			"maxhours"=>"Hours after which the suspension ends by itself (0 = only when the module is deactivated),int,0,720|24",
			"since"=>"Suspension started (time stamp; set by the module),viewonly|0",
		),
	);
	return $info;
}

function serversuspend_install(){
	module_addhook("everyhit");
	module_addhook("scene");
	// A fresh install starts the count again.
	set_module_setting("since", "0", "serversuspend");
	set_module_setting("last", "0", "serversuspend");
	return true;
}

function serversuspend_uninstall(){
	return true;
}

// Whether the request is the maintenance page (the page's banner is asked for only then).
function serversuspend_page($set = false){
	static $page = false;
	if ($set) $page = true;
	return $page;
}

// The page to come back to: the one asked for, if the game accepts its address as a page of its own, else the home page.
function serversuspend_retry_link(){
	global $REQUEST_URI;
	$link = (string)($REQUEST_URI ?? '');
	if (!class_exists('\Resurrection\Security\NavigationState')) require_once __DIR__ . '/../src/Security/NavigationState.php';
	if ($link === '' || !\Resurrection\Security\NavigationState::validRestorePage($link)) $link = "index.php";
	return $link;
}

function serversuspend_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		// The maintenance page has a banner of its own; no other page does.
		if (serversuspend_page()){
			$args['file'] = 'assets/serversuspend/scene.webp';
			$args['alt'] = translate_inline('The server is closed for maintenance');
		}
		break;
	case "everyhit":
		// Daily maintenance, the command line and the web cron are never held back.
		if (\PHP_SAPI === 'cli' || defined('RESURRECTION_WEBCRON')) break;
		$permithits = array(
			"home.php"=>true,
			"index.php"=>true,
			"login.php"=>true,
			"installer.php"=>true,
		);
		$script = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
		$su = (int)($session['user']['superuser'] ?? 0);
		$staff = !empty($session['user']['loggedin']) && ($su & (SU_MANAGE_MODULES | SU_MEGAUSER));

		// The suspension ends by itself after the hours set, so it can never close the game for good. The count starts at the
		// first request after the module is turned on, and starts again when staff change anything on the Modules page.
		$since = (int)get_module_setting("since", "serversuspend");
		if ($staff && $script === "modules.php" && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'){
			if ($since !== 0) set_module_setting("since", "0", "serversuspend");
			$since = 0;
		}
		$hours = max(0, min(720, (int)get_module_setting("maxhours", "serversuspend")));
		// The module sees nothing while it is deactivated. If it has seen no request for as long as the limit, it was off (or the
		// game was idle all that time): the count starts again, so turning it back on never finds an old suspension already over.
		$last = (int)get_module_setting("last", "serversuspend");
		if ($since > 0 && $hours > 0 && $last > 0 && time() - $last >= $hours * 3600) $since = 0;
		if (time() - $last >= 60) set_module_setting("last", (string)time(), "serversuspend");
		if ($since <= 0){
			$since = time();
			set_module_setting("since", (string)$since, "serversuspend");
		}
		$endsat = $hours > 0 ? $since + $hours * 3600 : 0;
		$ended = $endsat > 0 && time() >= $endsat;

		if (isset($permithits[$script]) || $staff){
			if ($ended){
				// Staff see that it is over (the module is still on, and holds nobody back).
				if ($staff) output("`c`b`^The server suspension ended by itself after %s hours. Deactivate the Server Maintenance Suspension module.`0`b`c", $hours);
				break;
			}
			output("`c`b`\$The server is currently suspended for maintenance, only superusers will be able to log in and perform any actions.`0`b`c");
			//users get sent to the village or shades depending on their alive
			//status if they try to navigate.
			//This is actually a bug, but I haven't bothered to track it down,
			//and it seems somewhat reasonable given we warn them that it is
			//coming with a MOTD.
			if ($staff){
				output("`\$This means YOU.");
				output("Get your upgrades done and deactivate the server suspension module you fool!`n`n");
				output("Users who attempt to navigate during the outtage will be returned to the village or shades, depending on their alive status.`n`n");
				if ($endsat > 0) output("`2The suspension ends by itself at %s.`n`n", date("Y-m-d H:i", $endsat));
			}
		}elseif (!$ended){
			// A page of the game, as the game's own "Down for Maintenance" is, that saves nothing about the player: their
			// first page after the module is turned off is the one they asked for.
			if (!defined("NO_SAVE_USER")) define("NO_SAVE_USER", true);
			serversuspend_page(true);
			page_header("Down for Maintenance");
			output("`c`b`#The server is currently suspended for maintenance`0`b`c");
			output("We apologise for any inconvenience, but for the moment, this server is undergoing maintenance.");
			output("It should be accessible again soon.`n`n");
			$link = serversuspend_retry_link();
			rawoutput("<a href=\"".htmlspecialchars($link, ENT_QUOTES, 'UTF-8')."\" class=\"button\">".htmlspecialchars(translate_inline("Click here to check on the server status"), ENT_QUOTES, 'UTF-8')."</a>");
			output(", or press Refresh in your browser.`n");
			output("Since we're working on maintenance, maintenance will go quicker if you don't refresh or click that link as quick as you can, as this'll use fewer system resources.");
			output("So check once a minute or so, but don't kill us with checking every 2 seconds please.`n");
			page_footer();
		}
		break;
	}
	return $args;
}
