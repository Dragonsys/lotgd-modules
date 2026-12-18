<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function darkalley_getmoduleinfo(){
	$info = array(
		"name"=>"The Dark Alley",
		"author"=>"Spider<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/darkalley/darkalley.zip",
		"settings"=>array(
			"specialchance"=>"Chance for Something Special in the Alley,range,0,100,1|15",
			"alleyloc"=>"What city is the alley in? (village name),string,25|".getsetting("villagename", LOCATION_FIELDS)
		)
	);
	return $info;
}

function darkalley_install(){
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("moderate");
	module_addhook("scene");
	return true;
}

function darkalley_uninstall(){
	return true;
}

function darkalley_dohook($hookname, $args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'darkalley') {
			$args['file'] = 'assets/darkalley/scene.webp';
			$args['alt'] = translate_inline("Village: The Dark Alley");
		}
		break;
	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("alleyloc", "darkalley")) {
				set_module_setting("alleyloc", $args['new'] ?? '', "darkalley");
			}
		}
		break;
	case "moderate":
		$args['alley'] = "Dark Alley";
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("alleyloc", "darkalley")){
			tlschema($args['schemas']['tavernnav'] ?? 'village');
			addnav($args['tavernnav'] ?? 'Tavern Street');
			tlschema();
			addnav("Dark Alley", "runmodule.php?module=darkalley");
		}
		break;
	}
	return $args;
}

function darkalley_run(){
	global $session;
	require_once("lib/villagenav.php");
	require_once("lib/commentary.php");
	require_once("lib/events.php");
	require_once("lib/http.php");
	// The alley's own events build their links from this base; with none given the game falls back to
	// "runmodule.php?", which has no module name.
	$base = "runmodule.php?module=darkalley&";
	addcommentary();
	page_header("Dark Alley");

	$skipalleydesc = handle_event("darkalley", $base);

	$op = httpget('op');
	$com = httpget('comscroll');
	$refresh = httpget('refresh');
	$comment = httppost('insertcommentary');
	if (!$op && $com=="" && !$comment && !$refresh) {
		if (module_events("darkalley", (int)get_module_setting("specialchance", "darkalley"), $base) != 0) {
			if (checknavs()) {
				page_footer();
			} else {
				$session['user']['specialinc'] = "";
				$session['user']['specialmisc'] = "";
				$skipalleydesc=true;
				$op = "";
				httpset("op", "");
			}
		}
	}

	addnav("Shady Houses");
	addnav("Other");
	villagenav();
	modulehook("darkalley");

	if (!$skipalleydesc) {
		output("`7`c`bDark Alley`b`c`n");
		output("`6You walk warily down the alleyway, knowing that it's only a short distance from the town centre, but at the same time realising the dangers that could lurk in the shadows.`n`n");
		output("Lining the alley is a series of houses that look somewhat unsavoury, the kind of places you wouldn't want to be seen entering, but at the same time, the kind of places that are necessary in a town.");
	}
	output("`n`n`5You hear a muttering in the shadows:`n");
	viewcommentary("alley","Conspire",25,"mutters");
	module_display_events("darkalley", "runmodule.php?module=darkalley");
	page_footer();
}
