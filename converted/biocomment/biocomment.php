<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

function biocomment_getmoduleinfo(){
	$info = array(
		"name"=>"Bio Commentary",
		"version"=>"2.0.1",
		"author"=>"Sneakabout<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/biocomment/biocomment.zip",
		"prefs"=>array(
			"Bio Commentary Preferences,title",
			"canaddcomments"=>"Can this person add comments?,bool|0",
		),
	);
	return $info;
}
function biocomment_install(){
	module_addhook("bioinfo");
	module_addhook("delete_character");
	return true;
}
function biocomment_uninstall(){
	return true;
}

// Whether the signed-in viewer may see and write the notes: the preference is on and the account is a moderator
// (the moderation flag), so a preference given to an ordinary player shows nothing.
function biocomment_viewer_allowed(){
	global $session;
	if (empty($session['loggedin'])) return false;
	if (!((int)($session['user']['superuser'] ?? 0) & SU_EDIT_COMMENTS)) return false;
	return (int)get_module_pref("canaddcomments", "biocomment") === 1;
}

function biocomment_dohook($hookname,$args){
	switch($hookname) {
	case "bioinfo":
		$acctid = (int)($args['acctid'] ?? 0);
		if ($acctid > 0 && biocomment_viewer_allowed()) {
			require_once("lib/sanitize.php");
			require_once("lib/commentary.php");
			addcommentary();
			commentdisplay("`n`^Commentary from others:`0`n",
				"pet-bio-{$acctid}","Add a comment");
			output_notl("`n");
		}
		$args['nocollapse']=1;
		break;
	case "delete_character":
		// The notes about a deleted character go with it.
		db_query("DELETE FROM ".db_prefix("commentary")." WHERE section=?", true, ["pet-bio-".(int)($args['acctid'] ?? 0)]);
		break;
	}
	return $args;
}
