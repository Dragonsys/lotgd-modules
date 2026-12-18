<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function topdonators_getmoduleinfo(){
	$info = array(
		"name"=>"Top Donators",
		"version"=>"2.1.0",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/topdonators/topdonators.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
	);
	return $info;
}

function topdonators_install(){
	if (!is_module_active('topdonators')){
		output("`4Installing Top Donators Module.`n");
	}else{
		output("`4Updating Top Donators Module.`n");
	}
	module_addhook("footer-hof");
	module_addhook("scene");
	return true;
}

function topdonators_uninstall(){
	output("`4Un-Installing Top Donators Module.`n");
	return true;
}

function topdonators_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'topdonators') {
			$args['file'] = 'assets/topdonators/scene.webp';
			$args['alt'] = translate_inline("Hall of Fame: Top Donators");
		}
		break;
	case "footer-hof":
		addnav("Donators");
		addnav("Top Donators","runmodule.php?module=topdonators");
	break;
	}
	return $args;
}

function topdonators_run(){
global $session;
$op = httpget('op');
require_once("lib/http.php");
require_once("lib/villagenav.php");
page_header("Top Donators");
$sql = "SELECT name FROM ". db_prefix("accounts") . " WHERE donation > 0 ORDER BY donation DESC LIMIT 10";
$result = db_query($sql);
for($i=1;$i<11;$i++){
$row = db_fetch_assoc($result);
	output_notl($i.") ".(is_array($row) ? (string)$row['name'] : "")."`n");
}
addnav("Back to HOF","hof.php");
villagenav();
page_footer();
}
