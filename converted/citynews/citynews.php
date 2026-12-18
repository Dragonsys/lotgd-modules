<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// 1Feb2006
// this is a hack of clan news module

function citynews_getmoduleinfo(){
	$info = array(
		"name"=>"City News",
		"category"=>"Village",
		"author"=>"`2Robert `7based on`ndying Clan News`0<br>Converted by Eric Baugh",
		"version"=> "2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/citynews/citynews.zip",
		"settings"=> array(
			"City News Settings, title",
			"maxevents"=>"Maximum number of news events to display,range,1,5,1|1",
			"cityloc"=>"Which city does the news appear,string,25|".getsetting("villagename", LOCATION_FIELDS),
			"newdaytime"=>"Display in village - time till new day?,bool|1",
			"newdaytime2"=>"Display in Shades - time till new day?,bool|1",
		)
	);
	return $info;
}

function citynews_install(){
	module_addhook("changesetting");
	module_addhook("village-desc");
	module_addhook("shades");
	return true;
}

function citynews_uninstall(){
	return true;
}

/** The "Next new game day in" line, the time left worked out on the server (the game's own clock and day length). */
function citynews_newdayline(){
	require_once("lib/datetime.php");
	$details = gametimedetails();
	$left = max(0, (int)$details['realsecstotomorrow']);
	$when = sprintf("%dh, %02dm, %02ds (real time)", intdiv($left, 3600), intdiv($left % 3600, 60), $left % 60);
	output("`@Next new game day in: `!%s`0`n", $when);
}

function citynews_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
	case "changesetting":
	if (($args['setting'] ?? '') == "villagename") {
		if (($args['old'] ?? '') == get_module_setting("cityloc")) {
			set_module_setting("cityloc", (string)($args['new'] ?? ''));
		}
	}
	break;
	case "village-desc":
	$vtime=(int)get_module_setting("newdaytime");
	if ($vtime == 1) {
		citynews_newdayline();
	}
	$maxevents = max(0, (int)get_module_setting("maxevents"));
	$res = db_query("SELECT " . db_prefix("news") . ".* FROM " . db_prefix("news") . " ORDER BY " . db_prefix("news") . ".newsid DESC LIMIT ?", true, [$maxevents]);
	if (db_num_rows($res)) {
		output("`n`b`&Recent News:`b`0`n");
		rawoutput("<ul type='square'>");
		tlschema("news");
		$i = 0;
		while ($row = db_fetch_assoc($res)) {
			// The stored arguments are read as news.php reads them; a line whose arguments fail the game's
			// check is skipped. (1.1.2 overwrote the hook's $args here, so the hook returned the news arguments.)
			try {
				$newsargs = \Resurrection\Security\NewsArguments::read($row['arguments']);
			} catch (DomainException $error) {
				continue;
			}
			tlschema((string)$row['tlschema']);
			if ($row['arguments'] != "") {
				array_unshift($newsargs, $row['newstext']);
				$news = call_user_func_array("sprintf_translate", $newsargs);
			}else{
				$news = translate_inline((string)$row['newstext']);
			}
			tlschema();
			if ($i!=0) citynews_outputseparator();
			rawoutput("<li>");
			output_notl("%s`0", " " . $news);
			$i++;
		}
		rawoutput("</ul>");
		tlschema();
	}
	break;
	case "shades":
	$shadestime=(int)get_module_setting("newdaytime2");
	if ($shadestime == 1) {
		citynews_newdayline();
	}
	break;
}
	return $args;
}
function citynews_outputseparator(){
	rawoutput("<table cellspacing='0'><tr><td height='3'></td></tr></table>");
}
