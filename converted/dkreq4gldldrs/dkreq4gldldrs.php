<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function dkreq4gldldrs_getmoduleinfo(){
	$info = array(
		"name" => "Dragon kill requirement for guild leaders",
		"version" => "2.0.1",
		"vertxtloc"=>"http://www.legendofsix.com/",
		"author" => "Sixf00t4<br>Converted by Eric Baugh",
		"category" => "Clan",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dkreq4gldldrs/dkreq4gldldrs.zip",

		"settings"=>array(
			"Dragon Kill for Guild Creation Settings,title",
			"dkreq"=>"Dragonkills required to create new guild?,int|3",
		),

	);
	return $info;
}

function dkreq4gldldrs_install(){
	module_addhook("footer-clan");
	module_addhook("process-createclan");
	module_addhook("scene");
	return true;
}

function dkreq4gldldrs_uninstall(){
	return true;
}

/** True while the player has too few dragon kills to found a clan. */
function dkreq4gldldrs_toofew(){
	global $session;
	return (int)get_module_setting('dkreq', 'dkreq4gldldrs') > (int)($session['user']['dragonkills'] ?? 0);
}

function dkreq4gldldrs_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "scene":
			// The refusal page has a banner of its own; no other page does.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'dkreq4gldldrs') {
				$args['file'] = 'assets/dkreq4gldldrs/scene.webp';
				$args['alt'] = translate_inline('The clan registrar turns you away');
			}
			break;
		case "footer-clan":
			// Replaces the "Apply for a New Clan" link for players with too few dragon kills. Members of a clan never
			// had that link, so they do not get this one either.
			if (dkreq4gldldrs_toofew() && (int)$session['user']['clanrank'] === CLAN_APPLICANT){
				blocknav("clan.php?op=new");
				addnav("Clan Options");
				addnav("Apply for a new Clan","runmodule.php?module=dkreq4gldldrs");
			}
			break;
		case "process-createclan":
			// The game asks this when a new clan is filed, so a form posted without the link is refused too.
			if (dkreq4gldldrs_toofew()){
				$args['blocked'] = 1;
				$args['blockmsg'] = str_replace('%', '%%', sprintf(
					translate_inline("The registrar looks you over and says that a clan leader needs at least %s dragon kills. She hands you a blank form."),
					(int)get_module_setting('dkreq', 'dkreq4gldldrs')));
			}
			break;
	}
	return $args;
}

function dkreq4gldldrs_run(){
	global $session;
	page_header("Guild Creation");
	output("You still got farmboy written all over you.  What kind of a leader would you be if you can't even tell members how to slay a dragon?");
	addnav("Back to Clans","clan.php");
	page_footer();
}
