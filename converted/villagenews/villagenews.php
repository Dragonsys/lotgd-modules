<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function villagenews_getmoduleinfo(){
	$info = array(
		"name"=>"Village News",
		"version"=>"2.0.1",
		"author"=>"`#Lonny Luberts, `&modified by Oliver Brendel`ntlschema set at news for better translating`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/villagenews/villagenews.zip",
		"prefs"=>array(
			"Village News Module User Preferences,title",
			"user_villnews"=>"Display Latest News in the Village,bool|1",
		),
		"settings"=>array(
			"Village News Module Settings,title",
			"showhome"=>"Show news on Home Page,enum,0,No,1,Above Login,2,Below Login|0",
			"newslines"=>"Number of news lines to display in the villages,int|4",
		),
	);
	return $info;
}

function villagenews_install(){
	if (!is_module_active('villagenews')){
		output("`4Installing Village News Module.`n");
	}else{
		output("`4Updating Village News Module.`n");
	}
	module_addhook("village-desc");
	module_addhook("index");
	module_addhook("footer-home");
	return true;
}

function villagenews_uninstall(){
	output("`4Un-Installing Village News Module.`n");
	return true;
}

/** The newest news lines, as text, the first `newslines` of them (fewer when the news has fewer). */
function villagenews_lines(){
	$lines = array();
	$rows = db_query("SELECT newstext,arguments FROM ".db_prefix("news")." ORDER BY newsid DESC LIMIT ?", true, [max(0, (int)get_module_setting('newslines'))]);
	while ($row = db_fetch_assoc($rows)) {
		// The stored arguments are read as news.php reads them; a line whose arguments fail the game's check is skipped.
		// (1.1.2 walked them with the old each function, which PHP 8 no longer has.)
		try {
			$arguments = \Resurrection\Security\NewsArguments::read($row['arguments']);
		} catch (DomainException $error) {
			continue;
		}
		if ($row['arguments'] != ""){
			array_unshift($arguments, $row['newstext']);
			$lines[] = call_user_func_array("sprintf_translate", $arguments);
		}else{
			$lines[] = (string)$row['newstext'];
		}
	}
	return $lines;
}

function villagenews_dohook($hookname,$args){
switch($hookname){
	case "village-desc":
		if (get_module_pref('user_villnews')){
			tlschema("news");
			output("`n`2`c`bLatest News`b`c");
			output("`2`c-=-=-=-=-=-=-=-`c");
			foreach (villagenews_lines() as $newnews){
				output("`c %s `c",$newnews);
				output("`2`c-=-=-=-=-=-=-=-`c");
			}
			output("`n");
			tlschema();
		}
	break;
	case "index":
		if ((int)get_module_setting('showhome') == 1){
			tlschema("news");
			output("`n`2`bLatest News`b`n");
			output("`2-=-=-=-=-=-=-=-`n");
			foreach (villagenews_lines() as $newnews){
				output(" %s `n",$newnews);
				output("`2-=-=-=-=-=-=-=-`n");
			}
			output("`n");
			tlschema();
		}
	break;
	case "footer-home":
		if ((int)get_module_setting('showhome') == 2){
			tlschema("news");
			output("`n`2`c`bLatest News`b`c");
			output("`2`c-=-=-=-=-=-=-=-`c");
			foreach (villagenews_lines() as $newnews){
				output("`c %s `c",$newnews);
				output("`2`c-=-=-=-=-=-=-=-`c");
			}
			tlschema();
		}

	break;
}
	return $args;
}
