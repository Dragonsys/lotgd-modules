<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function showlastregistered_getmoduleinfo(){
	$info = array(
		"name"=>"Show Last Regs for Grotto",
		"version"=>"2.0.1",
		"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/showlastregistered/showlastregistered.zip",

	);
	return $info;
}

function showlastregistered_install(){
	module_addhook("superuser");
	return true;
}

function showlastregistered_uninstall(){
	return true;
}

// Who may see the list: staff who moderate comments or petitions. The page shows the last IP address and unique ID of
// accounts, so the flag is checked on the page itself and never only by the link.
function showlastregistered_allowed(){
	global $session;
	return !empty($session['loggedin']) && ((int)($session['user']['superuser'] ?? 0) & (SU_EDIT_COMMENTS | SU_EDIT_PETITIONS));
}

function showlastregistered_dohook($hookname,$args){
	switch ($hookname) {
	case "superuser":
		if (showlastregistered_allowed()) {
			addnav("Mechanics");
			addnav("Latest Registrations Overview","runmodule.php?module=showlastregistered");
		}

	break;
	}
	return $args;
}

function showlastregistered_run(){
	global $session;
	check_su_access(SU_EDIT_COMMENTS | SU_EDIT_PETITIONS);
	require_once("lib/superusernav.php");
	require_once("lib/admin_table.php");
	page_header("Latest Registrations Overview");
	superusernav();
	addnav("Actions");
	addnav("Refresh","runmodule.php?module=showlastregistered");
	$rows = db_query("SELECT acctid, name, regdate, lastip, uniqueid FROM ".db_prefix('accounts')." ORDER BY regdate DESC, acctid DESC LIMIT 30", true);
	$user=translate_inline("Username");
	$date=translate_inline("Registerdate");
	$lastip=translate_inline("Last IP");
	$lastid=translate_inline("Last ID");
	$edit=translate_inline("Edit");
	$megauser = ((int)($session['user']['superuser'] ?? 0) & SU_MEGAUSER) === SU_MEGAUSER;
	output("Latest Registrations:`n`n");
	rawoutput(resurrection_admin_summary(sprintf(translate_inline("The %s newest accounts."), count($rows))));
	rawoutput(resurrection_admin_table_open(translate_inline("The newest accounts, newest first"), $megauser ? array($user, $date, $lastip, $lastid, translate_inline("Actions")) : array($user, $date, $lastip, $lastid)));
	if (!$rows) rawoutput(resurrection_admin_empty(translate_inline("No accounts."), $megauser ? 5 : 4));
	foreach ($rows as $i => $row) {
		rawoutput(resurrection_admin_row($i).resurrection_admin_cell($user));
		output_notl("%s", (string)$row['name']);
		rawoutput("</td>".resurrection_admin_cell($date));
		output_notl("%s", (string)$row['regdate']);
		rawoutput("</td>".resurrection_admin_cell($lastip));
		output_notl("%s", (string)$row['lastip']);
		rawoutput("</td>".resurrection_admin_cell($lastid));
		output_notl("%s", (string)$row['uniqueid']);
		rawoutput("</td>");
		if ($megauser) {
			rawoutput(resurrection_admin_actions($edit).resurrection_admin_link($edit, "user.php?op=edit&userid=".(int)$row['acctid']).resurrection_admin_actions_close());
		}
		rawoutput("</tr>");
	}
	rawoutput(resurrection_admin_table_close());
	page_footer();
}
