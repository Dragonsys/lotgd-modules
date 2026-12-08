<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function bio_laston_getmoduleinfo(){
	$info = array(
		"name"=>"Bio: Last On",
		"author"=>"Chris Vorndran, `6Idea: `2Robert`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bio_laston/bio_laston.zip",
		"category"=>"General",
	);
	return $info;
}
function bio_laston_install(){
	module_addhook("biostat");
	return true;
}
function bio_laston_uninstall(){
	return true;
}
function bio_laston_dohook($hookname,$args){
	global $session, $target;
	switch ($hookname){
		case "biostat":
			require_once("lib/datetime.php");
			$laston = relativedate((string)($args['laston'] ?? $target['laston'] ?? ""));
			output("`^Last On: `@%s`n",$laston);
			break;
		}
	return $args;
}
