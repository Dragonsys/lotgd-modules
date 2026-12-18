<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//V3.01 Fixes for additional pages
function addahof_getmoduleinfo(){
	$info = array(
		"name"=>"Add-A-HoF",
		"version"=>"4.1.0",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addahof/addahof.zip",
//		"vertxtloc"=>"",
		"settings"=>array(
			"Settings,title",
			"hof1"=>"1.What is the title page for the HoF?,text|Hardest Workers In the Land",
			"You need the actual name of the module without the php here,note",
			"hofmod1"=>"1.What is the module that the Hof is from?,text|jobs",
			"You need the preference from the code here,note",
			"hofpref1"=>"1.What preference is the Hof based on?,text|jobexp",
			"hofdesc1"=>"1. What does the preference represent?,text|Experience",
			"hofnav1"=>"1.What is the HoF navigation?,text|Hardest Workers",
			"hof2"=>"2.What is the title page for the HoF?,text|",
			"hofmod2"=>"2.What is the module that the Hof is from?,text|",
			"hofpref2"=>"2.What preference is the Hof based on?,text|",
			"hofnav2"=>"2.What is the HoF navigation?,text|",
			"hofdesc2"=>"2. What does the preference represent?,text|",
			"hof3"=>"3.What is the title page for the HoF?,text|",
			"hofmod3"=>"3.What is the module that the Hof is from?,text|",
			"hofpref3"=>"3.What preference is the Hof based on?,text|",
			"hofnav3"=>"3.What is the HoF navigation?,text|",
			"hofdesc3"=>"3. What does the preference represent?,text|",
			"hof4"=>"4.What is the title page for the HoF?,text|",
			"hofmod4"=>"4.What is the module that the Hof is from?,text|",
			"hofpref4"=>"4.What preference is the Hof based on?,text|",
			"hofnav4"=>"4.What is the HoF navigation?,text|",
			"hofdesc4"=>"4. What does the preference represent?,text|",
			"hof5"=>"5.What is the title page for the HoF?,text|",
			"hofmod5"=>"5.What is the module that the Hof is from?,text|",
			"hofpref5"=>"5.What preference is the Hof based on?,text|",
			"hofnav5"=>"5.What is the HoF navigation?,text|",
			"hofdesc5"=>"5. What does the preference represent?,text|",
			"hof6"=>"6.What is the title page for the HoF?,text|",
			"hofmod6"=>"6.What is the module that the Hof is from?,text|",
			"hofpref6"=>"6.What preference is the Hof based on?,text|",
			"hofnav6"=>"6.What is the HoF navigation?,text|",
			"hofdesc6"=>"6. What does the preference represent?,text|",
			"hof7"=>"7.What is the title page for the HoF?,text|",
			"hofmod7"=>"7.What is the module that the Hof is from?,text|",
			"hofpref7"=>"7.What preference is the Hof based on?,text|",
			"hofnav7"=>"7.What is the HoF navigation?,text|",
			"hofdesc7"=>"7. What does the preference represent?,text|",
			"hof8"=>"8.What is the title page for the HoF?,text|",
			"hofmod8"=>"8.What is the module that the Hof is from?,text|",
			"hofpref8"=>"8.What preference is the Hof based on?,text|",
			"hofnav8"=>"8.What is the HoF navigation?,text|",
			"hofdesc8"=>"8. What does the preference represent?,text|",
			"pp"=>"Listings per page in HoF?,int|40",
		),
	);
	return $info;
}
function addahof_install(){
	module_addhook("footer-hof");
	module_addhook("scene");
	return true;
}
function addahof_uninstall(){
	return true;
}

/** Admin-set text for the page: no lone backtick at the end (the game's text encoder stops on it). */
function addahof_text($value){
	$value = trim((string)$value);
	if (preg_match('/`+$/', $value, $m) && strlen($m[0]) % 2 === 1) $value = substr($value, 0, -1);
	return $value;
}

/**
 * The module and the preference a page is based on, or null when either is empty or not a plain name. The names are the
 * admin's to set; only a module name (letters, digits, underscore, as the game itself reads one) and a preference name
 * (letters, digits, underscore) are accepted, and both reach the query only as bound values.
 */
function addahof_slot($type){
	$module = trim((string)get_module_setting("hofmod".$type, "addahof"));
	$pref = trim((string)get_module_setting("hofpref".$type, "addahof"));
	if (!preg_match('/\A[A-Za-z][A-Za-z0-9_]{0,63}\z/', $module)) return null;
	if (!preg_match('/\A[A-Za-z0-9_]{1,64}\z/', $pref)) return null;
	return array($module, $pref);
}

function addahof_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'addahof') {
				$args['file'] = 'assets/addahof/scene.webp';
				$args['alt'] = translate_inline("Hall of Fame: Add-A-HoF");
			}
			break;
		case "footer-hof":
			addnav("Warrior Rankings");
			for ($i=0;$i<=7;$i++) {
				$type=$i+1;
				$nav = addahof_text(get_module_setting("hofnav".$type, "addahof"));
				if ($nav!="") addnav(array("%s", $nav),"runmodule.php?module=addahof&op=hof&type=$type");
			}
		break;
	}
	return $args;
}

function addahof_run(){
	global $session;
	require_once("lib/villagenav.php");
	$op = httpget("op");
	page_header("Hall of Fame");
	$type = httpget('type');
	$slot = (is_string($op) && $op === "hof" && is_string($type) && preg_match('/\A[1-8]\z/', $type)) ? addahof_slot($type) : null;
	if ($slot === null){
		output("`n`c`b`@This Hall of Fame page is not set up.`b`c`n");
		addnav("Other");
		addnav("Back to HoF", "hof.php");
		villagenav();
		page_footer();
	}
	list($module, $pref) = $slot;
	$page = httpget('page');
	$pp = max(1, (int)get_module_setting("pp", "addahof"));
	$pageoffset = is_string($page) ? max(0, (int)$page) : 0;
	if ($pageoffset > 0) $pageoffset--;
	$pageoffset *= $pp;
	$up = db_prefix("module_userprefs");
	$acc = db_prefix("accounts");
	$sql = "SELECT COUNT(*) AS c FROM $up p INNER JOIN $acc a ON a.acctid = p.userid WHERE p.modulename = ? AND p.setting = ? AND p.value > 0";
	$result = db_query($sql, true, array($module, $pref));
	$row = db_fetch_assoc($result);
	$total = (int)($row['c'] ?? 0);
	$sql = "SELECT p.value AS value, a.name AS name FROM $up p INNER JOIN $acc a ON a.acctid = p.userid WHERE p.modulename = ? AND p.setting = ? AND p.value > 0 ORDER BY (p.value+0) DESC, a.acctid ASC LIMIT ?,?";
	$result = db_query($sql, true, array($module, $pref, (int)$pageoffset, (int)$pp));
	$rank = htmlspecialchars(translate_inline("Rank"), ENT_QUOTES, 'UTF-8');
	$name = htmlspecialchars(translate_inline("Name"), ENT_QUOTES, 'UTF-8');
	$hofdesc = addahof_text(get_module_setting("hofdesc".$type, "addahof"));
	$none = translate_inline("None");
	output("`n`b`c`@%s`n`c`b",addahof_text(get_module_setting("hof".$type, "addahof")));
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'".resurrection_presentation("grid-fit").">");
	rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>");
	output_notl("%s", $hofdesc);
	rawoutput("</td></tr>");
	$i = $pageoffset;
	$shown = 0;
	while (($row = db_fetch_assoc($result)) && is_array($row)) {
		if ($row['name']==$session['user']['name']){
			rawoutput("<tr class='trhilight'><td>");
		}else{
			rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td>");
		}
		$j=$i+1;
		output_notl("$j.");
		rawoutput("</td><td>");
		output_notl("`&%s`0",$row['name']);
		rawoutput("</td><td>");
		output_notl("`c`b`Q%s`c`b`0",addahof_text($row['value']));
		rawoutput("</td></tr>");
		$i++;
		$shown++;
	}
	if ($shown == 0){
		rawoutput("<tr class='trlight'><td colspan='3' align='center'>");
		output_notl("`&%s`0", $none);
		rawoutput("</td></tr>");
	}
	rawoutput("</table>");
	if ($total>$pp){
		addnav("Pages");
		for ($p=0;$p<$total;$p+=$pp){
			$n = intdiv($p, $pp)+1;
			addnav(array("Page %s (%s-%s)", $n, ($p+1), min($p+$pp,$total)), "runmodule.php?module=addahof&op=hof&type=$type&page=".$n);
		}
	}
	addnav("Other");
	addnav("Back to HoF", "hof.php");
	villagenav();
	page_footer();
}
