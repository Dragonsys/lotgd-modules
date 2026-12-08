<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Robert of maddrio.com
function forestfire_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Fire",
		"version"=>"2.0.1",
		"author"=>"`2Robert`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestfire/forestfire.zip",
	);
	return $info;
}

function forestfire_install(){
	if (!is_module_active('forestfire')){
		output("`Q Installing Forest Fire - a Forest event `0");
	}else{
		output("`Q Up Dating Forest Fire  `n`0");
	}
	module_addeventhook("forest","return 10;");
	return true;
}

function forestfire_uninstall(){
	output("`Q Un-installing Forest Fire - a Forest event `0");
	return true;
}

function forestfire_dohook($hookname,$args){
	return $args;
}

function forestfire_runevent($type,$link){
	global $session;
//  IF you have an image of a forest fire you want to use then change the next line to suite
#	output("`c<img src='images/forestfire.gif' width='200' height='100' alt='forest fire' align='center'><br>`c",true);
	rawoutput(resurrection_presentation('larger'));
	output("`c`b`\$ F I R E !`0`b`c");
	rawoutput(resurrection_presentation('larger-end'));
	output("`n`n`2`c The forest is on Fire! Run for your life! `b`c`0");
	if ($session['user']['turns']>=1){
		output("`n`n`2`c You `%lose one `2turn!`c`0");
		$session['user']['turns']-=1;
	}
$session['user']['specialinc']="";
}

function forestfire_run(){
}
