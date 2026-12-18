<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// -----------------
// One Liners V1.1
// Written by Lurch
// www.taf.co.nz
// -----------------
// Displays One liners on your LotGD index page.
// Please read the readme

function oneline_getmoduleinfo(){
	$info = array(
		"name"=>"Oneliners",
		"author"=>"Lurch<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oneline/oneline.zip",
		"allowanonymous" => 1,
		);
	return $info;
}
function oneline_install(){
	module_addhook("index");
	return true;
}
function oneline_uninstall(){
	return true;
}
function oneline_dohook($hookname,$args){
	switch ($hookname){
			case "index":
// Setup: the lines are in oneline/oneline.txt, beside this file in the modules folder
			$textfile = __DIR__ . "/oneline/oneline.txt";
			if (!is_file($textfile) || !is_readable($textfile)) break;
			$quotes = file($textfile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
			if (!is_array($quotes)) break;
			$quotes = array_values(array_filter(array_map('trim', $quotes), 'strlen'));
			if (count($quotes) == 0) break;
			$quote = e_rand(0, count($quotes)-1);
// Display One liners
			output("`n`n");
			output("`b`#Oneliner: `0`b%s", $quotes[$quote]);
			output("`n`n");
			break;
}
return $args;
}
function oneline_run(){
}
