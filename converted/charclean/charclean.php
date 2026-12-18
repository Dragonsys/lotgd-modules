<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function charclean_getmoduleinfo(){
	$info = array(
		"name"=>"Character Cleanup",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/charclean/charclean.zip",
	);
	return $info;
}
function charclean_install(){
	module_addhook("superuser");
	return true;
}
function charclean_uninstall(){
	return true;
}
function charclean_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "superuser":
			if ((int)($session['user']['superuser'] ?? 0) & SU_MEGAUSER){
				addnav("Actions");
				addnav("Character Cleanup","runmodule.php?module=charclean&admin=true");
			}
			break;
	}
	return $args;
}

// The accounts a run for $days days would delete: not signed in since then, no never-expire or staff flag, and never the
// account running it. Returns the rules the game's own expiry uses (bound), the accounts and the cut-off.
function charclean_candidates($days){
	global $session;
	$cutoff = date("Y-m-d H:i:s", strtotime("-".(int)$days." days"));
	$rules = "(superuser&?)=0 AND laston<? AND acctid<>?";
	$parameters = array(NO_ACCOUNT_EXPIRATION, $cutoff, (int)$session['user']['acctid']);
	$rows = db_query("SELECT acctid,login,name FROM ".db_prefix("accounts")." WHERE ".$rules." ORDER BY acctid", true, $parameters);
	return array($rules, $parameters, $rows, $cutoff);
}

function charclean_run(){
	global $session;
	check_su_access(SU_MEGAUSER);
	require_once("lib/content_editor.php");
	require_once("lib/admin_table.php");
	require_once("lib/superusernav.php");
	require_once("lib/char_expiration.php");
	require_once("lib/sanitize.php");
	$url = "runmodule.php?module=charclean&admin=true";
	$me = (int)$session['user']['acctid'];
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$title = "Character Cleanup";

	if (!$posted){
		page_header($title);
		superusernav();
		output("`#This tool allows an Administrator to induce the character expiration process.");
		output("It is recommended that you only go through with this if you understand what you are doing.");
		output("Otherwise, leave now.`n`n");
		output("`2Every account that has not been signed in for the number of days you give, and that has no staff or never-expire flag, is deleted the way the game's own expiry deletes it. Your own account is never touched. You are shown how many accounts it would delete before anything happens.`n`n");
		$days = htmlspecialchars(translate_inline("Days since laston"), ENT_QUOTES, 'UTF-8');
		rawoutput(resurrection_content_form($url, "charclean", $me.":form")
			."<label for='charclean-days'>".$days.":</label> <input id='charclean-days' name='days' value='60' size='6' maxlength='5'> "
			."<button type='submit' class='button'>".htmlspecialchars(translate_inline("Review"), ENT_QUOTES, 'UTF-8')."</button></form>");
		page_footer();
	}

	// The days must be a whole number from 1 to 36500; nothing else is accepted.
	$raw = $_POST['days'] ?? '';
	$confirmed = array_key_exists('confirmed', $_POST);
	if (!is_string($raw) || !preg_match('/\A[1-9][0-9]{0,4}\z/', $raw) || (int)$raw > 36500){
		if (!$confirmed) resurrection_consume_action("charclean", $me.":form");
		resurrection_refuse_page(400, "Invalid request.", $title,
			"The days must be a whole number from 1 to 36500. Nothing was changed.", array("Return to Character Cleanup", $url));
	}
	$days = (int)$raw;
	[$rules, $parameters, $rows, $cutoff] = charclean_candidates($days);
	$ids = array_map(static fn ($row) => (int)$row['acctid'], $rows);
	$context = $me.":".$days.":".hash("sha256", implode(",", $ids));
	if ($confirmed){
		resurrection_consume_action("charclean-run", $context);
	}else{
		resurrection_consume_action("charclean", $me.":form");
	}
	page_header($title);
	superusernav();
	if (!$rows){
		output("`^No account has been away for more than %s days. Nothing was deleted.`n", $days);
		page_footer();
	}
	$names = array_map(static fn ($row) => full_sanitize((string)$row['name']), array_slice($rows, 0, 15));
	$lines = array(
		sprintf(translate_inline("%s accounts have not been signed in since %s."), number_format(count($rows)), $cutoff),
		translate_inline("First accounts: ").implode(", ", $names).(count($rows) > 15 ? ", ..." : "."),
		translate_inline("Each is deleted with its mail, news, comments and module data. This cannot be undone."),
	);
	resurrection_staff_question($url, $title, translate_inline("Delete these accounts?"),
		sprintf(translate_inline("%s accounts, away for more than %s days"), number_format(count($rows)), $days), $lines,
		translate_inline("Delete the accounts"), "runmodule.php?module=charclean&admin=true",
		array("charclean-run", $context), array("days"=>(string)$days));

	// Confirmed: each account is deleted in its own transaction, with the rules checked again under the lock.
	$deleted = array();
	$outcomes = array("vetoed"=>array(), "failed"=>array(), "skipped"=>array());
	foreach ($rows as $row){
		[$status, $gone] = resurrection_expire_account((int)$row['acctid'], $rules, $parameters);
		if ($gone === null){
			$outcomes[$status][] = (string)$row['login'];
			continue;
		}
		$deleted[] = array((string)$gone['login'], (int)$gone['dragonkills'], (int)$gone['level']);
	}
	require_once("lib/gamelog.php");
	gamelog("Character Cleanup (".$days." days) run by ".(string)$session['user']['login'].": ".resurrection_expire_log_message($deleted, $outcomes), "char expiration");
	output("`^%s `#accounts have been removed.`n", number_format(count($deleted)));
	foreach (array("vetoed"=>"Kept by a module", "failed"=>"Failed and left unchanged", "skipped"=>"No longer eligible, so not deleted") as $key=>$label){
		if ($outcomes[$key]) output("`2%s: `^%s`n", translate_inline($label), number_format(count($outcomes[$key])));
	}
	page_footer();
}
