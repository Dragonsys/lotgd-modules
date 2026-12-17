<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function merry_xmas_getmoduleinfo(){
	$info = array(
		"name"=>"Merry Christmas",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Holidays|Christmas",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/merry_xmas/merry_xmas.zip",
	);
	return $info;
}

function merry_xmas_install(){
	module_addhook("index");
	return true;
}

function merry_xmas_uninstall(){
	return true;
}

/**
 * The banner text with every letter in the next colour of a fixed rainbow (LoGD colour codes, no script).
 */
function merry_xmas_rainbow($text) {
	$colors = array("\$","Q","^","@","#","!","%");
	$letters = preg_split('//u', (string)$text, -1, PREG_SPLIT_NO_EMPTY);
	if ($letters === false) $letters = str_split((string)$text);
	$out = "";
	$i = 0;
	foreach ($letters as $letter) {
		if ($letter === " ") {
			$out .= $letter;
			continue;
		}
		$out .= "`" . $colors[$i % count($colors)] . $letter;
		$i++;
	}
	return $out . "`0";
}

function merry_xmas_dohook($hookname,$args){
	global $session;
	$name = '';
	$player = (string)($session['user']['name'] ?? '');
	if ($player != '') $name = ", " . str_replace("`", "", sanitize($player));
	$text = appoencode(merry_xmas_rainbow("Merry Christmas$name!"));
	rawoutput("<div class='rz-center'><h1>$text</h1></div>");
	return $args;
}

function merry_xmas_run(){

}
