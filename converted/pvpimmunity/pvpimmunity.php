<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
   PVP immunity module.   Allow players to give up PVP entirely but gain
   NO bonus at all from anything pvp related.
 */

function pvpimmunity_getmoduleinfo(){
	$info = array(
		"name"=>"PVP Immunity",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"PVP",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpimmunity/pvpimmunity.zip",
		"prefs"=>array(
			"PVP Immunity User Preferences,title",
			"locked"=>"Is this player blocked from changing their immunity status?,bool|1",
			"If you are unwilling to engage in PvP you can turn this off.,note",
			"If you do you will not be able to gain ANY benefit from PvP.,note",
			"You will not be able to be attacked however until you reset this option.,note",
			"This option may ONLY be changed once per DK and will keep your current setting unless you deliberately change it.,note",
			"willing"=>"Willing to engage in PvP?,bool|1",
		),
	);
	return $info;
}

function pvpimmunity_install(){
	module_addhook_priority("pvpwarning", 20);
	module_addhook_priority("pvpmodifytargets", 100);
	module_addhook("heidi-end");
	module_addhook("dragonkill");
	module_addhook("village");
	module_addhook("process-create");
	module_addhook("header-inn");
	module_addhook("footer-prefs");
	// The checkuserpref and notifyuserprefchange hooks went with the Preferences field: the options page
	// (pvpimmunity_run()) shows the choice read-only while it is locked and locks it once it changes.
	pvpimmunity_renameprefs(array("check_willing"=>"willing"));
	return true;
}

function pvpimmunity_optionfields(){
	if (get_module_pref("locked")) return array();
	return array(
		"willing"=>array("bool", "Willing to engage in PvP?"),
	);
}

function pvpimmunity_uninstall(){
	return true;
}

function pvpimmunity_dohook($hookname,$args){
	switch($hookname) {
	case "footer-prefs":
		pvpimmunity_optionsnav();
		break;
	case "process-create":
		// Newly created players don't need to be pvplocked.  they cannot
		// have done a recent pvp.
		$acctid = $args['acctid'];
		set_module_pref("locked", 0, "pvpimmunity", $acctid);
		break;
	case "dragonkill":
		set_module_pref("locked", 0);
		break;
	case "pvpmodifytargets":
		foreach ($args as $index=>$target) {
			if (!get_module_pref("willing", "pvpimmunity",
						$target['acctid'])) {
				$args[$index]['invalid'] = 1;
			}
		}
		break;
	case "village":
		if (!get_module_pref("willing"))
			blocknav("pvp.php", true);
		break;
	case "pvpwarning":
		if (!get_module_pref("locked")) {
			if (!$args['dokill']) {
				output("`\$WARNING:`7 You are currently set to allow PvP, but are not yet locked in for this dragon kill cycle.");
				output("Once you attack for the first time during a dragon kill you will be unable to stay safe from others until the next time you kill the dragon.");
				output("If you, like some, would prefer to completely avoid the player versus player aspect of the game, including the possibility of being killed by players much stronger than you, then you should enable PvP immunity from your Preferences page.`n`n");
			} else {
				output("`\$WARNING:`7 By attacking another player in PvP you have locked yourself into allowing PvP against you for this dragonkill cycle.");
				output("You may visit your preferences page to change this after your next dragon kill.`n`n");
				set_module_pref("locked", 1);
			}
		}
		break;
	case "heidi-end":
		// If the person has declined PVP, they cannot benefit from trading in
		// PVP turns either.
		if (!get_module_pref("willing")) {
			// block the blue candle nav
			blocknav("runmodule.php?module=heidi&op=blue");
		}
		$op = httpget("op");
		if ($op == "") {
			if (!get_module_pref("locked")) {
				// Okay.. they can change their pvp immunity preferences
				output("`n`n`7Heidi peers into your eyes for a moment, as if searching your soul for violence.");
				if (get_module_pref("willing")) {
					output("\"`&Be warned, child, should you burn a blue candle, you will be locked into a world of violence for another cycle!`7\"");
				} else {
					output("\"`&You have chosen the way of peace, and so long as you walk it, you may not make use of the blue candles. We all have the means to change our destinies, though, so if 'tis your wish, ye can still change the choice you made.`7\"");
				}
			} else {
				// They are already locked.  If they cannot use the blue let
				// them know why.
				if (!get_module_pref("willing")) {
					output("`n`n`7Heidi peers into your eyes for a moment, as if searching your soul for violence.");
					output("\"`&You are truly blessed, my child. You have completely forsaken violence against your fellows for this turn of the cycle! And so, the spirits won't impart the blessing of the blue candles to you, but you have a much more gentle soul.`7\"");
				}
			}
		} elseif ($op=="blue") {
			// Lock them out of changing.
			set_module_pref("locked", 1);
		}
		break;
	case "header-inn":
		if (!get_module_pref("willing")) blocknav("inn.php?op=bartender&act=listupstairs");
		break;
	}
	return $args;
}

function pvpimmunity_runevent($type,$link)
{
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function pvpimmunity_optionsnav(){
	addnav("Module Options");
	addnav("PvP immunity","runmodule.php?module=pvpimmunity&op=options");
}

function pvpimmunity_optionvalue($field, $posted){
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

function pvpimmunity_optioncontrol($key, $field, $value){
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

function pvpimmunity_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'PvP Immunity', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = pvpimmunity_optionfields();
	$url = "runmodule.php?module=pvpimmunity&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("PvP Immunity");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("pvpimmunity-options", $context);
		if (!$fields) {
			resurrection_refuse_page(409, 'Your PvP choice is locked until your next dragon kill. Nothing was changed.', 'PvP Immunity',
				'Your PvP choice is locked until your next dragon kill. Nothing was changed.', $back);
		}
		$was = (string)(int)get_module_pref("willing");
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = pvpimmunity_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'PvP Immunity',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		// As 1.1.2's notifyuserprefchange hook did: a changed choice holds until the next dragon kill.
		if ($values["willing"] !== $was) set_module_pref("locked", 1);
		output("`@Your options are saved.`0`n`n");
		$fields = pvpimmunity_optionfields();
	}
	output("`7If you are unwilling to engage in PvP you can turn this off.");
	output("If you do you will not be able to gain ANY benefit from PvP.");
	output("You will not be able to be attacked however until you reset this option.");
	output("This option may ONLY be changed once per DK and will keep your current setting unless you deliberately change it.`0`n`n");
	if (!$fields) {
		output("`7Willing to engage in PvP: `^%s`7. This is locked until your next dragon kill.`0`n", translate_inline(get_module_pref("willing") ? "Yes" : "No"));
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "pvpimmunity-options", $context));
		foreach ($fields as $key => $field) rawoutput(pvpimmunity_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function pvpimmunity_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["pvpimmunity", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "pvpimmunity", $old]);
	}
}
