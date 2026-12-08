<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function tormentsconfig_getmoduleinfo(){
	$info = array(
		"name"=>"Configure Torments",
		"author" => "Iori<br>Converted by Eric Baugh",
		"version" => "2.0.1",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/tormentsconfig/tormentsconfig.zip",
		"category"=>"Graveyard",
		"settings" => array(
			"Configure Torments Options,title",
			"torments"=>"Amount of torments players start with on a new day,int|10",
			"mindk"=>"Minimum DK required before effects activate?,int|0",
			"maxdk"=>"DK upon which effects deactivate?,int|0",
			"Set to 0 to disable max DK.,note",
		),
   	);
	return $info;
}

function tormentsconfig_install(){
	module_addhook("newday");
	return true;
}

function tormentsconfig_uninstall(){
	return true;
}
function tormentsconfig_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
			if ($session['user']['spirits'] > -6 && $session['user']['dragonkills'] >= (int)get_module_setting('mindk')) {
				if (((int)get_module_setting('maxdk') > 0 && $session['user']['dragonkills'] < (int)get_module_setting('maxdk')) || (int)get_module_setting('maxdk') == 0) {
					$torments = (int)get_module_setting('torments') - 10;
					$session['user']['gravefights'] = max(0, $session['user']['gravefights'] + $torments);
					debug($session['user']['gravefights']);
				}
			}
	}
return $args;
}
function tormentsconfig_run(){
}
