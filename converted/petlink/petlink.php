<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Details:
 * This allows you to show the View Petitions Link on any page
History Log:
 v1.0:
 o Seems to be Stable
 v1.1:
 o Uses the new 'check_' preferences code
*/
require_once("lib/commentary.php");
require_once("lib/sanitize.php");
require_once("lib/http.php");
require_once("lib/villagenav.php");

function petlink_getmoduleinfo(){
	$info = array(
		"name"=>"Petition Link",
		"version"=>"2.0.1",
		"author"=>"CortalUX<br>Converted by Eric Baugh",
		"override_forced_nav"=>true,
		"category"=>"Administrative",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/petlink/petlink.zip",
		"prefs"=>array(
			"Petition Link - Preferences,title",
			"showlink"=>"Show petition link?,bool|1",
		),
	);
	return $info;
}

function petlink_install(){
	if (!is_module_active('petlink')){
		output("`n`c`b`QPetition Link Module - Installed`0`b`c");
	}else{
		output("`n`c`b`QPetition Link Module - Updated`0`b`c");
	}
	module_addhook("everyfooter");
	module_addhook("footer-prefs");
	petlink_renameprefs(array("check_link"=>"showlink"));
	return true;
}

function petlink_optionfields(){
	return array(
		"showlink"=>array("bool", "Show petition link?"),
	);
}

function petlink_uninstall(){
	output("`n`c`b`QPetition Link Module - Uninstalled`0`b`c");
	return true;
}
	
function petlink_dohook($hookname,$args){
	global $session,$SCRIPT_NAME;
	$scriptname = (string)$SCRIPT_NAME;
	$dot = strrpos($scriptname,".");
	$script = substr($scriptname,0,$dot === false ? 0 : $dot);
	$superuser = (int)($session['user']['superuser'] ?? 0);
	if ($script!='superuser'&&$script!='viewpetition') {
		switch ($hookname) {
			case "everyfooter":
				if (!empty($session['user']['loggedin']) && get_module_pref('showlink')==1&&$superuser&SU_EDIT_PETITIONS) {
					addnav("Superuser");
					addnav("#?Petition Viewer","viewpetition.php");
				}
			break;
			// Only staff who can read petitions have the link, so only they get its option.
			case "footer-prefs":
				if ($superuser & SU_EDIT_PETITIONS) petlink_optionsnav();
			break;
		}
	}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function petlink_optionsnav(){
	addnav("Module Options");
	addnav("Petition link","runmodule.php?module=petlink&op=options");
}

function petlink_optionvalue($field, $posted){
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

function petlink_optioncontrol($key, $field, $value){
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

function petlink_run(){
	global $session;
	check_su_access(SU_EDIT_PETITIONS);
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Petition Link Options', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = petlink_optionfields();
	$url = "runmodule.php?module=petlink&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Petition Link Options");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("petlink-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = petlink_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Petition Link Options',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "petlink-options", $context));
		foreach ($fields as $key => $field) rawoutput(petlink_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function petlink_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["petlink", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "petlink", $old]);
	}
}
