<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function keepfavor_getmoduleinfo(){
	$info = array(
		"name"=>"Keep Favor",
		"version"=>"2.0.1",
		"author"=>"Jigain To'lerean<br>Converted by Eric Baugh",
		"category"=>"Dragonkill",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/keepfavor/keepfavor.zip",
	);
	return $info;
}
function keepfavor_install(){
	module_addhook("dk-preserve");
	return true;
}
function keepfavor_uninstall(){
	return true;
}
function keepfavor_dohook($hookname,$args){
	$args['deathpower'] = 1;
	return $args;
}
