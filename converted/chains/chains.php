<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");
require_once("lib/buffs.php");

/*
Chains from the Shades
Version 1.0 (02/26/06)
by Gary M. Hartzell
*/

function chains_getmoduleinfo(){
	$info = array (
		"name"=>"Chains from the Shades",
		"version"=>"2.0.1",
		"author"=>"Gary Hartzell<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/chains/chains.zip",
		"settings"=>array(
			"chance"=>"Percentage chance that a player will be resurrected in chains,range,0,100,5|25",
			"roundsinchains"=>"How many rounds will the chains last?,int"
		),
	);
	return $info;
}

function chains_install(){
	module_addhook("newday");
	return true;
}

function chains_uninstall(){
	return true;
}

function chains_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "newday":
			if ($session['user']['spirits'] < -2) {
				$chance = (int)get_module_setting("chance");
				$rounds = (int)get_module_setting("roundsinchains");
				// Resurrection refuses a buff of 0 rounds (an unset roundsinchains) and the page dies; 1.1.2's
				// empty-round buff did nothing, so no buff is applied then. -1 (until removed) is allowed.
				if ($rounds > 100000) $rounds = 100000;
				if (($rounds >= 1 || $rounds == -1) && e_rand(1, 100) <= $chance) {
					output("`n`nYou arise from the Shades wrapped in chains!`n");
					$buff = array (
						"name"=>"Wrapped in Chains",
						"rounds"=>$rounds,
						"atkmod"=>0.7,
						"defmod"=>0.9,
						"roundmsg"=>"You have a difficult time fighting under the weight of the chains around you.",
						"wearoff"=>"You finally break free of those chains!"
					);
					apply_buff("chains", $buff);
				}
			}
		break;
	}
	return $args;
}

function chains_run() {
}
