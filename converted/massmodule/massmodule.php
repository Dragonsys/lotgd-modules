<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function massmodule_getmoduleinfo(){
	$info = array(
		"name"=>"Mass Module Things",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/massmodule/massmodule.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Allows for Megauser's to be able to Deactivate, Activate, Reinstall all modules, or based on Category.",
		);
	return $info;
}
function massmodule_install(){
	module_addhook("superuser");
	return true;
}
function massmodule_uninstall(){
	return true;
}
function massmodule_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "superuser":
			if (((int)($session['user']['superuser'] ?? 0) & SU_MEGAUSER) && ((int)($session['user']['superuser'] ?? 0) & SU_MANAGE_MODULES)){
				addnav("Mechanics");
				addnav("Mass Module Options","runmodule.php?module=massmodule&op=enter&admin=true");
			}
			break;
	}
	return $args;
}

// The modules an operation would touch, [name => was active], in the Modules page's own terms: only a module the game
// admits (bundled, or on the compatible list with its tested files) is activated or reinstalled, this module is never
// deactivated or reinstalled, and the suspend-the-server module is never activated.
function massmodule_targets($what, $cat){
	$sql = "SELECT modulename,active,category FROM ".db_prefix("modules");
	$parameters = array();
	if ($cat !== ''){
		$sql .= " WHERE category=?";
		$parameters[] = $cat;
	}
	$sql .= " ORDER BY modulename";
	$out = array();
	foreach (db_query($sql, true, $parameters) as $row){
		$name = (string)$row['modulename'];
		$active = (int)$row['active'] === 1;
		if ($what === 'activate'){
			if ($active || $name === 'serversuspend' || !resurrection_module_admitted($name)) continue;
		}elseif ($what === 'deactivate'){
			if (!$active || $name === 'massmodule') continue;
		}else{
			if ($name === 'massmodule' || !resurrection_module_admitted($name)) continue;
		}
		$out[$name] = $active;
	}
	return $out;
}

function massmodule_categories(){
	$cats = array();
	foreach (db_query("SELECT category, COUNT(*) AS n FROM ".db_prefix("modules")." GROUP BY category", true) as $row){
		$cats[(string)$row['category']] = (int)$row['n'];
	}
	ksort($cats);
	return $cats;
}

function massmodule_run(){
	global $session;
	check_su_access(SU_MEGAUSER);
	check_su_access(SU_MANAGE_MODULES);
	require_once("lib/content_editor.php");
	require_once("lib/admin_table.php");
	require_once("lib/module_manager.php");
	require_once("lib/superusernav.php");
	require_once("lib/sanitize.php");
	$op = (string)httpget('op');
	$me = (int)$session['user']['acctid'];
	$enter = "runmodule.php?module=massmodule&op=enter&admin=true";
	$run = "runmodule.php?module=massmodule&op=run&admin=true";
	$title = "Mass Module Options";
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$words = array('activate'=>'Activate', 'deactivate'=>'De-Activate', 'reinstall'=>'Reinstall');
	$done = array('activate'=>'activated', 'deactivate'=>'deactivated', 'reinstall'=>'reinstalled');
	if ($op === 'run' && !$posted) $op = 'enter';
	if ($op === 'run'){
		$what = $_POST['what'] ?? '';
		$cat = $_POST['cat'] ?? '';
		$confirmed = array_key_exists('confirmed', $_POST);
		if (!is_string($what) || !isset($words[$what]) || !is_string($cat) || strlen($cat) > 100 ||
			($cat !== '' && !array_key_exists($cat, massmodule_categories()))){
			resurrection_refuse_page(400, "Invalid request.", $title, "That is not an operation or a category this page offers. Nothing was changed.", array("Return to the Switches", $enter));
		}
		$targets = massmodule_targets($what, $cat);
		$base = $me.":".$what.":".$cat;
		$context = $base.":".hash("sha256", implode(",", array_keys($targets)));
		if ($confirmed) resurrection_consume_action("massmodule-run", $context);
		else resurrection_consume_action("massmodule-".$what, $base);
	}
	page_header($title);
	superusernav();
	switch ($op){
	case "run":
		$where = $cat === '' ? translate_inline("every module") : sprintf(translate_inline("the %s category"), full_sanitize($cat));
		if (!$targets){
			output("`^Nothing to do: no module in %s can be %s.`n", $where, $done[$what]);
			addnav("Return to the Switches", $enter);
			break;
		}
		resurrection_staff_question($run, $title, sprintf(translate_inline("%s %s?"), translate_inline($words[$what]), $where),
			resurrection_module_count(count($targets)), array(
				translate_inline("The Modules page's own rules apply: only modules the game admits are activated or reinstalled."),
				translate_inline("A reinstalled module that was active is activated again.")),
			translate_inline($words[$what]), $enter, array("massmodule-run", $context), array("what"=>$what, "cat"=>$cat));
		// Confirmed. One module manager request at a time, as on the Modules page.
		try {
			resurrection_module_lock();
		} catch (\Throwable $error) {
			resurrection_refuse_page(409, "Busy.", $title, "The module manager is busy. Nothing was changed.", array("Return to the Switches", $enter));
		}
		$count = 0;
		try {
			foreach ($targets as $name=>$wasactive){
				if ($what === 'reinstall'){
					resurrection_module_run('reinstall', $name);
					if ($wasactive) resurrection_module_run('activate', $name);
				}else{
					resurrection_module_run($what, $name);
				}
				$count++;
			}
		} finally {
			resurrection_module_unlock();
		}
		require_once("lib/gamelog.php");
		gamelog("Mass Module Things: ".(string)$session['user']['login']." ".$done[$what]." ".$count." modules (".($cat === '' ? "all" : $cat).").", "massmodule");
		output("`n`b`^%s MODULES %s!`b`n", number_format($count), strtoupper(translate_inline($done[$what])));
		addnav("Return to the Switches", $enter);
		break;
	case "category":
		output("`3Also, you have the option to activate/reinstall, in any category you wish.");
		output(" Which category do you wish to look at?`n");
		addnav("Categories");
		foreach (massmodule_categories() as $cat=>$count){
			addnav(array(" ?%s - (%s modules)", $cat, $count), "runmodule.php?module=massmodule&op=categyes&cat=".rawurlencode($cat)."&admin=true");
		}
		addnav("Leave");
		addnav("Return to the Switches", $enter);
		break;
	case "categyes":
		$cat = (string)httpget('cat');
		if (!array_key_exists($cat, massmodule_categories())){
			resurrection_refuse_page(400, "Invalid request.", $title, "That is not a category of installed modules. Nothing was changed.", array("Return to the Switches", $enter));
		}
		output("`3You have selected the Category: `^%s`3.", $cat);
		output(" `3What would you like to do?`n`n");
		output("`b`\$NOTE: You are asked once more before the process starts.`b`n`n");
		foreach ($words as $what=>$label){
			rawoutput(resurrection_content_form($run, "massmodule-".$what, $me.":".$what.":".$cat)
				."<input type='hidden' name='what' value='".htmlspecialchars($what, ENT_QUOTES, 'UTF-8')."'>"
				."<input type='hidden' name='cat' value='".htmlspecialchars($cat, ENT_QUOTES, 'UTF-8')."'>"
				."<button type='submit' class='button'>".htmlspecialchars(translate_inline($label), ENT_QUOTES, 'UTF-8')."</button></form> ");
		}
		addnav("Leave");
		addnav("Return to the Switches", $enter);
		break;
	case "enter":
	default:
		output("`3You walk into a rather large room, and see a couple of big switches... three to be exact.`n`n");
		output("`3Each switch asks you once more before it moves, and acts on the installed modules the Modules page lets you handle: only modules the game admits are activated or reinstalled.`n`n");
		foreach ($words as $what=>$label){
			rawoutput(resurrection_content_form($run, "massmodule-".$what, $me.":".$what.":")
				."<input type='hidden' name='what' value='".htmlspecialchars($what, ENT_QUOTES, 'UTF-8')."'>"
				."<input type='hidden' name='cat' value=''>"
				."<button type='submit' class='button'>".htmlspecialchars(translate_inline($label." All Modules"), ENT_QUOTES, 'UTF-8')."</button></form> ");
		}
		addnav("Other");
		addnav("Category Options", "runmodule.php?module=massmodule&op=category&admin=true");
		break;
	}
	page_footer();
}
