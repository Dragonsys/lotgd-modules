<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// translator ready
// mail ready

function savedays_getmoduleinfo(){
	$info = array(
		"name"=>"Save Days",
		"author"=>"`JShinobiIceSlayer`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/savedays/savedays.zip",
		"settings"=>array(
			"Saved Days Module Settings,title",
			"turns"=>"What is the number of turns gain for each missed day?,range,1,25,1|10",
			"maxturns"=>"What is the Maximum amount of turns the user can gain?,int|50",
		),
		"prefs"=>array(
			"Saved Days User Preferences,title",
			"daysmissed"=>"How many days the user has missed,int|0",
			"reject"=>"Opt to not receive extra turns for missed days,bool|0",
		),
	);
	return $info;
}

function savedays_install(){
	module_addhook("newday-runonce");
	module_addhook("newday");
	module_addhook("footer-prefs");
	savedays_renameprefs(array("user_reject"=>"reject"));
	return true;
}
function savedays_uninstall(){
	return true;
}

function savedays_optionfields(){
	return array(
		"reject"=>array("bool", "Opt to not receive extra turns for missed days"),
	);
}

function savedays_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "newday-runonce":
		// One statement for every account: a new row (1) for an account without one, one more day for the rest.
		// 1.1.2 ran an UPDATE, then a SELECT on the unprefixed table name and one INSERT listing every account.
		$prefs = db_prefix('module_userprefs');
		db_query("INSERT INTO $prefs (modulename, setting, userid, value)
				SELECT ?, ?, acctid, ? FROM " . db_prefix('accounts') . "
				ON DUPLICATE KEY UPDATE value = IF(value REGEXP '^[0-9]+$', value + 1, 1)",
			true, array('savedays', 'daysmissed', '1'));
		break;
	case "newday":
		if(!(int)get_module_pref("reject","savedays")){
			$misseddays=(int)get_module_pref('daysmissed','savedays')-1;
			$multiplier=(int)get_module_setting('turns','savedays');
			$maxgain=(int)get_module_setting('maxturns','savedays');
			if ($misseddays>0) {
				$turnsgained= $misseddays * $multiplier;
			} else {
				$turnsgained = 0;
			}
			if ($turnsgained>$maxgain) $turnsgained=$maxgain;
			$turnsgained=max(0,$turnsgained);
			$session['user']['turns']=(int)$session['user']['turns']+$turnsgained;
			if ($turnsgained>0) {
				output("`n`^For having missed %s game days, you gain an extra of %s turns today.",$misseddays,$turnsgained);
				debuglog("Gained $turnsgained turns for $misseddays game newdays missed.");
			} else {
				debuglog("Gained no turns for game days missed.");
			}
		} else {
			$misseddays=(int)get_module_pref('daysmissed','savedays')-1;
			if ($misseddays>0) output("`nDue to your choice, you do not receive the extra days for each gameday you have missed.");
		}
		// Reset for everyone: a player who opted out no longer banks missed days for a later bonus.
		set_module_pref('daysmissed',0,'savedays');
		break;
	case "footer-prefs":
		savedays_optionsnav();
		break;
	}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function savedays_optionsnav(){
	addnav("Module Options");
	addnav("Saved days","runmodule.php?module=savedays&op=options");
}

function savedays_optionvalue($field, $posted){
	if ($field[0] == "bool") {
		if ($posted === null) return "0";
		return $posted === "1" ? "1" : null;
	}
	return null;
}

function savedays_optioncontrol($key, $field, $value){
	$name = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
	$label = htmlspecialchars(full_sanitize(translate_inline($field[1])), ENT_QUOTES, 'UTF-8');
	$value = (string)$value;
	if ($field[0] == "bool") {
		return "<p><label><input type='checkbox' name='$name' value='1'".($value ? " checked" : "")."> $label</label></p>";
	}
	return "";
}

function savedays_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Saved Days Options', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = savedays_optionfields();
	$url = "runmodule.php?module=savedays&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Saved Days Options");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("savedays-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = savedays_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Saved Days Options',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "savedays-options", $context));
		foreach ($fields as $key => $field) rawoutput(savedays_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function savedays_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["savedays", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "savedays", $old]);
	}
}
