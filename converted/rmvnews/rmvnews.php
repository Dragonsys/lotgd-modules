<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function rmvnews_getmoduleinfo(){
	$info = array(
		"name"=>"Remove News",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"1.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rmvnews/rmvnews.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Places a link in a person's bio, that will allow a user to be able to remove all associated News entries for that user.",
		);
	return $info;
}
function rmvnews_install(){
	module_addhook("bioinfo");
	return true;
	}
function rmvnews_uninstall(){
	return true;
}
function rmvnews_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "bioinfo":
			$id = (int)($args['acctid'] ?? 0);
			if ($id > 0 && ((int)($session['user']['superuser'] ?? 0) & SU_EDIT_USERS)){
				addnav("Superuser");
				addnav("Remove News","runmodule.php?module=rmvnews&op=ask&id=$id");
			}
			break;
		}
	return $args;
}
function rmvnews_run(){
	global $session;
	// Only staff with the user editor flag; the game answers anyone else with its own refusal.
	check_su_access(SU_EDIT_USERS);
	require_once("lib/admin_table.php");
	require_once("lib/content_editor.php");
	require_once("lib/superusernav.php");
	require_once("lib/gamelog.php");
	require_once("lib/sanitize.php");
	$title = "Remove News";
	$me = (int)$session['user']['acctid'];
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$raw = $posted ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
	$back = "superuser.php";
	// The account must be a whole number that names an account; nothing else is accepted.
	if (!is_string($raw) || !preg_match('/\A[1-9][0-9]{0,9}\z/', $raw)){
		resurrection_refuse_page(400, "Invalid request.", $title, "That is not an account. Nothing was changed.", array("Return to the Grotto", $back));
	}
	$id = (int)$raw;
	$rows = db_query("SELECT acctid,name,login FROM ".db_prefix("accounts")." WHERE acctid=?", true, array($id));
	if (count($rows) !== 1){
		resurrection_refuse_page(404, "Account not found.", $title, "That account does not exist. Nothing was changed.", array("Return to the Grotto", $back));
	}
	$name = (string)$rows[0]['name'];
	$count = (int)db_query("SELECT COUNT(*) AS c FROM ".db_prefix("news")." WHERE accountid=?", true, array($id))[0]['c'];
	$bio = "bio.php?char=".$id;
	$url = "runmodule.php?module=rmvnews&op=yes";
	// The context holds the account and how many entries the page showed, so an answer to a stale list is refused.
	$context = $me.":".$id.":".$count;
	if ($posted){
		resurrection_consume_action("rmvnews", $context);
		page_header($title);
		superusernav();
		addnav("Back");
		addnav("Return to the Biography", $bio);
		resurrection_staff_question($url, $title, translate_inline("Remove all news of this character?"), full_sanitize($name),
			array(sprintf(translate_inline("%s news entries are deleted for good."), number_format($count))),
			translate_inline("Remove the news"), $bio, array("rmvnews", $context), array("id"=>(string)$id));
		// Confirmed.
		db_query("DELETE FROM ".db_prefix("news")." WHERE accountid=?", true, array($id));
		gamelog("Remove News: ".(string)$session['user']['login']." removed the news of account ".$id." (".$count." entries).", "news removal");
		output("`#All news entries for this character are being removed from the Database.");
		rawoutput("<big>");
		output("`n`n`b`^All news entries, for this character, deleted.`b");
		rawoutput("</big>");
		page_footer();
	}
	page_header($title);
	superusernav();
	addnav("Back");
	addnav("Return to the Biography", $bio);
	output("`#Are you sure that you wish to remove all news entries for this character?`n`n");
	output("`2Account: `&%s`2, `^%s`2 news entries.`n`n", $name, number_format($count));
	if ($count > 0){
		rawoutput(resurrection_content_form($url, "rmvnews", $context)
			."<input type='hidden' name='id' value='".$id."'>"
			."<button type='submit' class='button'>".htmlspecialchars(translate_inline("Remove the news"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}else{
		output("`^This character has no news entries. There is nothing to remove.`n");
	}
	page_footer();
}
