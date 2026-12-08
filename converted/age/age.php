<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function age_getmoduleinfo(){
	$info = array(
		"name"=>"Age",
		"author"=>"Lurch<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/age/age.zip",
		"prefs"=>array(
			"Age Display Preferences,title",
			"showspec"=>"Do you wish for Age to be displayed,bool|1",
			),
		);
	return $info;
}
function age_optionfields(){
	return array(
		"showspec"=>array("bool", "Do you wish for Age to be displayed"),
	);
}
function age_install(){
	module_addhook("charstats");
	module_addhook("footer-prefs");
	// 1.1.2 named the preference user_showspec; it lost the prefix when it moved to the options page (see age_run()).
	age_renameprefs(array("user_showspec"=>"showspec"));
	return true;
}
function age_uninstall(){
	return true;
}
function age_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "charstats":
			if (get_module_pref("showspec") == 1){
			$title = translate_inline("Vital Info");
			$name = translate_inline("Age");
			$spec = $session['user']['age']+10;
			setcharstat ($title,$name,$spec);
		}
				break;
		case "footer-prefs":
			age_optionsnav();
			break;
		}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function age_optionsnav(){
	addnav("Module Options");
	addnav("Age display","runmodule.php?module=age&op=options");
}

function age_optionvalue($field, $posted){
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

function age_optioncontrol($key, $field, $value){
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

function age_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Age Display Options', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = age_optionfields();
	$url = "runmodule.php?module=age&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Age Display Options");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("age-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = age_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Age Display Options',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "age-options", $context));
		foreach ($fields as $key => $field) rawoutput(age_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function age_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["age", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "age", $old]);
	}
}
