<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function clanrooms_getmoduleinfo(){
	$info = array(
		"name"=>"Clan Rooms (Chatroom)",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Clan",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanrooms/clanrooms.zip",
	);
	return $info;
}

function clanrooms_install(){
	module_addhook_priority("clanhall",50);
	module_addhook("scene");
	return true;
}
function clanrooms_uninstall(){
	return true;
}

function clanrooms_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'clanrooms') {
			$args['file'] = 'assets/clanrooms/scene.webp';
			$args['alt'] = translate_inline("Clan: Clan Rooms");
		}
		break;
	case "clanhall":
		if (!defined("CLAN_ADMINISTRATIVE")) $rank=25; //legacy support to DP
			else $rank=CLAN_ADMINISTRATIVE;
			
		if ($session['user']['clanrank']<$rank) break;
		addnav("Clan Rooms");
		addnav("Secret Conversation Room","runmodule.php?module=clanrooms&op=clanroom");
			output("`n`nBehind a secret curtain, you see the `vClan`5 Rooms you are allowed to enter.");
		break;
	}
	return $args;
}

function clanrooms_run(){
	global $session;
	$op = httpget("op");
	require_once("lib/commentary.php");
	addcommentary();	
	page_header("Secret Conversation Room");
	output("`b`i`c`vSecret Conversation Room`c`i`b`n`n");
	output("`4This is one of the secret conversation rooms the clans created in order to talk secretly among themselves.");
	output("`nMost things told here are not for public ears, and some seen here are not for public eyes either.");
	villagenav();
	addnav("Return to the clanhall","clan.php");
	addnav("Clan Rooms");
	addnav("Secret Conversation Room","runmodule.php?module=clanrooms&op=clanroom");
	commentdisplay("`n`n`@Talk about internal clan stuff.`n","clanrooms-".$session['user']['clanid'],"",30,"converses");

	page_footer();
}
