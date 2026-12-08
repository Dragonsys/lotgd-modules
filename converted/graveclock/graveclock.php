<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Version 1.0:
 * Seems to be stable
*/

function graveclock_getmoduleinfo(){
	$info = array(
		"name"=>"The Graveyard Clock",
		"version"=>"2.0.1",
		"author"=>"`@CortalUX`0<br>Converted by Eric Baugh",
		"category"=>"Graveyard",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/graveclock/graveclock.zip",
		"settings"=>array(
			"The Graveyard Clock,title",
			"newDay"=>"Show the time till new day?,bool|1",
			"Clock Strings,title",
			"newDayStr"=>"New day str?,|`@A sinister demon hangs upon the door, chanting that the new day and freedom is in `$%s",
			"(type %s where you wish the time to appear),note",
		),
		"prefs"=>array(
			"The Graveyard Clock,title",
			"showTime"=>"Do you want to see the time till next new day- when you are in the Graveyard?,bool|1",
		),
	);
	return $info;
}

function graveclock_install(){
	module_addhook("graveyard-desc");
	module_addhook("footer-prefs");
	graveclock_renameprefs(array("user_showTime"=>"showTime"));
	return true;
}

function graveclock_optionfields(){
	return array(
		"showTime"=>array("bool", "Do you want to see the time till next new day when you are in the Graveyard?"),
	);
}

function graveclock_uninstall(){
	return true;
}

function graveclock_dohook($hookname,$args){
	switch($hookname){
		case "graveyard-desc":
			if (get_module_pref("showTime")==1) {
				output("".get_module_setting("newDayStr")."`0`n", date("G\\h, i\\m, s\\s \\(\\r\\e\\a\\l\\ \\t\\i\\m\\e\\)",secondstonextgameday()));
			}
		break;
		case "footer-prefs":
			graveclock_optionsnav();
		break;
	}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function graveclock_optionsnav(){
	addnav("Module Options");
	addnav("Graveyard clock","runmodule.php?module=graveclock&op=options");
}

function graveclock_optionvalue($field, $posted){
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
	case "textarea":
		$posted = str_replace("\r\n", "\n", $posted);
		return mb_strlen($posted) > $field[2] ? null : $posted;
	case "enum":
		return array_key_exists($posted, $field[2]) ? $posted : null;
	}
	return null;
}

function graveclock_optioncontrol($key, $field, $value){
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

function graveclock_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Graveyard Clock Options', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = graveclock_optionfields();
	$url = "runmodule.php?module=graveclock&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Graveyard Clock Options");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("graveclock-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = graveclock_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Graveyard Clock Options',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "graveclock-options", $context));
		foreach ($fields as $key => $field) rawoutput(graveclock_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function graveclock_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["graveclock", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "graveclock", $old]);
	}
}
