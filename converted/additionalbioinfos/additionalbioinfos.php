<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//just did this mod to let users have more text
//yes,I like British English, but for users I will comply


function additionalbioinfos_getmoduleinfo(){
	$info = array(
	    "name"=>"Additional Bioinfos",
		"description"=>"This module offers more text to add to your bioinfos... in an extra box of course",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/additionalbioinfos/additionalbioinfos.zip",
		"settings"=>array(
		"Additional Bioinformations - Settings,title",
		"Note: This restrictions can be up to 65000 Chars,note",
		"charlimit"=>"How many chars may the user enter?,int|400",
		"physicalstats"=>"Let them enter physical stats?,bool|1",
		"additional"=>"Enable additional text,bool|1",
		),
		"prefs"=>array(
		    "Additional Bioinfos,title",
			"showbioinfo"=>"Do you want to display this info in your bio?,bool|0",
			"additionalbioinfo"=>"Enter your additional Bioinformation here,textarea",
			"0 equals not-set,note",
			"age"=>"Your Age:,floatrange,0,120,1|0",
			"80 equals not-set,note",
			"height"=>"Your height (in cm):,floatrange,80,215,1|120",
			"0 equals not-set,note",
			"eyecolour"=>"Your eyecolor (color codes allowed):,text",
			"haircolour"=>"Your haircolor (color codes allowed):,text",
		),
		);
    return $info;
}

function additionalbioinfos_install(){
	output_notl ("Performing Install on Additional Bioinfo Module.`n`n");
	module_addhook_priority("bioinfo",75);
	module_addhook_priority("footer-prefs",75);
	additionalbioinfos_renameprefs(array("user_showbioinfo"=>"showbioinfo", "user_additionalbioinfo"=>"additionalbioinfo",
		"user_age"=>"age", "user_height"=>"height", "user_eyecolour"=>"eyecolour", "user_haircolour"=>"haircolour"));
	return true;
}

// The text and the physical stats show only when the admin has turned them on. The text is cut to the admin's
// character limit when it is saved, as 1.1.2 cut it on the Preferences page.
function additionalbioinfos_optionfields(){
	$fields = array("showbioinfo"=>array("bool", "Do you want to display this info in your bio?"));
	if (get_module_setting("additional")) {
		$limit = max(1, min(65000, (int)get_module_setting("charlimit")));
		$fields["additionalbioinfo"] = array("textarea", sprintf_translate("Enter your additional Bioinformation here (up to %s characters)", $limit), $limit);
	}
	if (get_module_setting("physicalstats")) {
		$fields["age"] = array("int", "Your Age (0 equals not-set):", 0, 120);
		$fields["height"] = array("int", "Your height in cm (80 equals not-set):", 80, 215);
		$fields["eyecolour"] = array("text", "Your eyecolor (color codes allowed):", 50);
		$fields["haircolour"] = array("text", "Your haircolor (color codes allowed):", 50);
	}
	return $fields;
}

function additionalbioinfos_uninstall()
{
	output_notl ("Performing Uninstall on Additional Bioinfo Module. Thank you for using!`n`n");
	return true;
}


function additionalbioinfos_dohook($hookname, $args){
	global $session;
	switch ($hookname)
	{
	case "bioinfo":
		if (get_module_pref("showbioinfo","additionalbioinfos",$args['acctid'])) {
			if (get_module_setting("physicalstats")) {
				$age=get_module_pref("age","additionalbioinfos",$args['acctid']);
				if ($age>0) output_notl("`^Age: `@%s`@ Years`n",$age);
				$height=get_module_pref("height","additionalbioinfos",$args['acctid']);
				if ($height>80) output_notl("`^Height: `@%s`@ cm`n",$height);
				$eyes=get_module_pref("eyecolour","additionalbioinfos",$args['acctid']);
				if ($eyes!='') output_notl("`^Eyecolor: `@%s`@`n",$eyes);
				$hairs=get_module_pref("haircolour","additionalbioinfos",$args['acctid']);
				if ($hairs!='') output_notl("`^Haircolor: `@%s`@`n",$hairs);
			}
			if (get_module_setting("additional")) {
				$bio=(string)get_module_pref("additionalbioinfo","additionalbioinfos",$args['acctid']);
				$bio=str_replace(array("\r\n","\r","\n"),"`n",$bio);
				output_notl("`^Bio: `@`n%s`@`n",$bio);
			}
		}
		break;
	case "footer-prefs":
		additionalbioinfos_optionsnav();
		break;
	default:

	break;
	}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function additionalbioinfos_optionsnav(){
	addnav("Module Options");
	addnav("Additional bio information","runmodule.php?module=additionalbioinfos&op=options");
}

function additionalbioinfos_optionvalue($field, $posted){
	if ($field[0] == "bool") {
		if ($posted === null) return "0";
		return $posted === "1" ? "1" : null;
	}
	if (!is_string($posted)) return null;
	switch ($field[0]) {
	case "int":
		if (!preg_match('/\A-?[0-9]+\z/', $posted)) return null;
		$value = (int)$posted;
		return ($value < $field[2] || $value > $field[3]) ? null : (string)$value;
	case "text":
		return mb_strlen($posted) > $field[2] ? null : $posted;
	case "textarea":
		return mb_substr(str_replace("\r\n", "\n", $posted), 0, $field[2]);
	case "enum":
		return array_key_exists($posted, $field[2]) ? $posted : null;
	}
	return null;
}

function additionalbioinfos_optioncontrol($key, $field, $value){
	$name = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
	$label = htmlspecialchars(full_sanitize(translate_inline($field[1])), ENT_QUOTES, 'UTF-8');
	$value = (string)$value;
	$shown = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
	switch ($field[0]) {
	case "bool":
		return "<p><label><input type='checkbox' name='$name' value='1'".($value ? " checked" : "")."> $label</label></p>";
	case "int":
		return "<p><label>$label <input type='number' name='$name' min='".(int)$field[2]."' max='".(int)$field[3]."' step='1' value='$shown'></label></p>";
	case "text":
		return "<p><label>$label <input type='text' name='$name' maxlength='".(int)$field[2]."' value='$shown'></label></p>";
	case "textarea":
		return "<p><label>$label<br><textarea name='$name' rows='8' cols='60' maxlength='".(int)$field[2]."'>$shown</textarea></label></p>";
	case "enum":
		$out = "<p><label>$label <select name='$name'>";
		foreach ($field[2] as $option => $text) {
			$out .= "<option value='".htmlspecialchars((string)$option, ENT_QUOTES, 'UTF-8')."'".((string)$option === $value ? " selected" : "").">"
				.htmlspecialchars(full_sanitize(translate_inline($text)), ENT_QUOTES, 'UTF-8')."</option>";
		}
		return $out."</select></label></p>";
	}
	return "";
}

function additionalbioinfos_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Additional Bio Information', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = additionalbioinfos_optionfields();
	$url = "runmodule.php?module=additionalbioinfos&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Additional Bio Information");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("additionalbioinfos-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = additionalbioinfos_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Additional Bio Information',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "additionalbioinfos-options", $context));
		foreach ($fields as $key => $field) rawoutput(additionalbioinfos_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function additionalbioinfos_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["additionalbioinfos", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "additionalbioinfos", $old]);
	}
}
