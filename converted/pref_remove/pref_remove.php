<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function pref_remove_getmoduleinfo(){
	$info = array(
		"name"=>"Useless Pref Removal",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pref_remove/pref_remove.zip",
	);
	return $info;
}

function pref_remove_install(){
	module_addhook("superuser");
	return true;
}
function pref_remove_uninstall(){
	return true;
}
function pref_remove_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "superuser":
			if ((int)($session['user']['superuser'] ?? 0) & SU_MEGAUSER){
				addnav("Actions");
				addnav("Useless Pref Removal","runmodule.php?module=pref_remove");
			}
			break;
	}
	return $args;
}

// What the tool removes: preferences whose module name is only digits (a module name always starts with a letter, so no real
// module owns one) and that no installed module has the name of. Returns the rows, the names and the first few names.
function pref_remove_found(){
	$rows = db_query("SELECT modulename, COUNT(*) AS c FROM ".db_prefix("module_userprefs")
		." WHERE modulename REGEXP ? AND modulename NOT IN (SELECT modulename FROM ".db_prefix("modules").") GROUP BY modulename ORDER BY modulename", true, array('^[0-9]+$'));
	$total = 0;
	foreach ($rows as $row) $total += (int)$row['c'];
	return array($total, count($rows), array_slice($rows, 0, 15));
}

function pref_remove_run(){
	global $session;
	check_su_access(SU_MEGAUSER);
	require_once("lib/admin_table.php");
	require_once("lib/content_editor.php");
	require_once("lib/superusernav.php");
	require_once("lib/gamelog.php");
	$title = "Useless Pref Removal";
	$url = "runmodule.php?module=pref_remove";
	$me = (int)$session['user']['acctid'];
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	[$total, $names, $sample] = pref_remove_found();
	// The question and the answer are tied to this list: if it changed in between, the answer is refused.
	$context = $me.":".$total.":".$names;
	if ($posted){
		resurrection_consume_action("pref_remove", $context);
		page_header($title);
		superusernav();
		if ($total === 0){
			output("`^There are no prefs to remove. Nothing was deleted.`n");
			page_footer();
		}
		resurrection_staff_question($url, $title, translate_inline("Delete these preferences?"),
			sprintf(translate_inline("%s rows of %s numeric module names"), number_format($total), number_format($names)),
			array(translate_inline("Only preference rows whose module name is made of digits only are deleted. This cannot be undone.")),
			translate_inline("Delete the prefs"), $url, array("pref_remove", $context));
		// Confirmed: one delete, with the same rules as the count.
		db_query("DELETE FROM ".db_prefix("module_userprefs")
			." WHERE modulename REGEXP ? AND modulename NOT IN (SELECT modulename FROM ".db_prefix("modules").")", true, array('^[0-9]+$'));
		gamelog("Useless Pref Removal: ".(string)$session['user']['login']." deleted ".$total." preference rows of ".$names." numeric module names.", "prefs removal");
		output("`^%s `#rows deleted.`n", number_format($total));
		page_footer();
	}
	page_header($title);
	superusernav();
	output("`#This tool removes pages upon pages of prefs that can't be used due to module error.");
	output("Sometimes a module will be created in such a way that it will fill an already overflowing table with more fodder.");
	output("`n`nOnly preferences whose module name is made of digits only are counted and removed.");
	output("`n`nCurrently, there are `^%s `#prefs that should be removed.`n`n", number_format($total));
	if ($total > 0){
		$lines = "";
		foreach ($sample as $row) $lines .= htmlspecialchars((string)$row['modulename'], ENT_QUOTES, 'UTF-8')." (".number_format((int)$row['c']).")  ";
		rawoutput("<p>".htmlspecialchars(translate_inline("Module names found (rows):"), ENT_QUOTES, 'UTF-8')." ".trim($lines).($names > count($sample) ? " ..." : "")."</p>");
		rawoutput(resurrection_content_form($url, "pref_remove", $context)
			."<button type='submit' class='button'>".htmlspecialchars(translate_inline("Remove Prefs"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	page_footer();
}
