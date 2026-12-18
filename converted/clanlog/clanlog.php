<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Clan Log: a per-clan log of rank changes and removals, kept as a commentary section only the clan's leaders open.

function clanlog_getmoduleinfo(){
    $info = array(
        "name"=>"Clan Log (Who Did What)",
        "version"=>"2.0.1",
        "author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
        "category"=>"Clan",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanlog/clanlog.zip",

    );
    return $info;
}

function clanlog_install(){
	module_addhook("clanhall");
	module_addhook("clan-setrank");
	module_addhook("scene");
    return true;
}

function clanlog_uninstall(){
    return true;
}

function clanlog_dohook($hookname,$args){
    global $session;
    switch($hookname){
		case "scene":
			// The log page has a banner of its own; no other page does.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'clanlog') {
				$args['file'] = 'assets/clanlog/scene.webp';
				$args['alt'] = translate_inline('The clan log');
			}
		break;
		case "clanhall":
			if ((int)$session['user']['clanrank']>=CLAN_LEADER) {
				addnav("Clan Log");
				addnav("View Clan Log","runmodule.php?module=clanlog&op=view");
			}
		break;
		case "clan-setrank":
			// Fires inside the game's own rank change, after it has checked that the actor may do it, and rolls back
			// with it if the change fails, so only a change that really happens is logged.
			$clanid = (int)($args['clanid'] ?? 0);
			$setrank = (int)($args['setrank'] ?? 0);
			if ($clanid < 1) break;
			$whoname = full_sanitize((string)($args['name'] ?? ''));
			$whoname = trim(str_replace('`', '', mb_substr($whoname, 0, 40)));
			if ($setrank === CLAN_APPLICANT) {
				$text = "/me`3 removed `%{$whoname}`3 from the clan.";
			} else {
				$ranks = clanlog_ranks($clanid);
				$rankname = (string)($ranks[$setrank] ?? $setrank);
				$text = "/me`3 changed rank of `%{$whoname}`3 to `^".$rankname."`3 (`^{$setrank}`3).";
			}
			clanlog_insert($clanid, $text, (int)$session['user']['acctid']);
		break;
		}
    return $args;
}

function clanlog_ranks($clanid) {
	global $session;
	tlschema('clans');
	$ranks = array(CLAN_APPLICANT=>'`!Applicant`0',CLAN_MEMBER=>'`#Member`0',CLAN_OFFICER=>'`^Officer`0',CLAN_LEADER=>'`&Leader`0',CLAN_FOUNDER=>'`$Founder`0');
	$arg = modulehook('clanranks', array('ranks'=>$ranks, 'clanid'=>(int)$clanid));
	$ranks = translate_inline(is_array($arg['ranks'] ?? null) ? $arg['ranks'] : $ranks);
	tlschema();
	return $ranks;
}

function clanlog_run () {
	global $session;
	$clanid = (int)$session['user']['clanid'];
	// Only the leaders of the clan open its log, and only their own clan's.
	if ($clanid < 1 || (int)$session['user']['clanrank'] < CLAN_LEADER) {
		resurrection_refuse_page(403, "Only clan leaders may open the clan log.", "Clan Log",
			"Only the leaders of a clan may open its log. Nothing was changed.", array("Return to the clan hall", "clan.php"));
	}
	page_header("Clan Log");
	require_once("lib/commentary.php");
	addcommentary();
	output("`c`\$~~~ The Clan Log ~~~`0`c`n`n");
	output("`3Here are the records of rank changes and removals.`n`n");
	addnav("Navigation");
	addnav("Return to the clan hall","clan.php");
	commentdisplay("`nAdd a note if necessary to a transaction:","clanlog-".$clanid,'',30,'notes');
	page_footer();
}

function clanlog_insert($id,$text,$author) {
	require_once("lib/commentary.php");
	try {
		injectrawcomment("clanlog-".(int)$id,(int)$author,$text);
	} catch (InvalidArgumentException $error) {
		// A line that does not fit the commentary (over 200 characters) is left out; the rank change goes ahead.
	}
	return;
}
