<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function nationflag_getmoduleinfo(){
	$info = array(
		"name"=>"National Flags",
		"author"=>"Chris Vorndran, `6Idea: `2Robert`0<br>Converted by Eric Baugh",
		"category"=>"Stat Display",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/nationflag/nationflag.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"settings"=>array(
			"National Flags - Settings,title",
				"where"=>"Where to display the flag?,enum,0,In Nav,1,Amongst Bio|0",
		),
		"prefs"=>array(
			"National Flags - Prefs,title",
				"nationality"=>"What is your nationality?,enum".nationflag_list()."|none",
		),
	);
	return $info;
}
function nationflag_install(){
	module_addhook("biotop");
	module_addhook_priority("biostat",100);
	module_addhook("footer-prefs");
	nationflag_renameprefs(array("user_nationality"=>"nationality"));
	return true;
}
function nationflag_optionfields(){
	// The choices are the same as the preference's enum: "none", then each flag image file by name.
	$parts = explode(",", substr(nationflag_list(), 1));
	$choices = array();
	for ($i = 0; $i + 1 < count($parts); $i += 2) $choices[$parts[$i]] = $parts[$i + 1];
	return array(
		"nationality"=>array("enum", "What is your nationality?", $choices),
	);
}
function nationflag_uninstall(){
	return true;
}
function nationflag_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "biotop":
			if (get_module_setting("where")) break;
			$grab = (string)get_module_pref("nationality","nationflag",$args['acctid'] ?? 0);
			if ($grab != "none" && $grab != ""){
				$splice = explode(".",$grab);
				$img = "<center><img src='./images/nationflag/".htmlspecialchars(rawurlencode($grab), ENT_QUOTES, 'UTF-8')."' alt=''></center>".htmlspecialchars(ucfirst($splice[0]), ENT_QUOTES, 'UTF-8');
				addnavheader("Nationality");
				addnav("$img","!!!addraw!!!",true);
			}
			break;
		case "biostat":
			if (!get_module_setting("where")) break;
			$grab = (string)get_module_pref("nationality","nationflag",$args['acctid'] ?? 0);
			if ($grab != "none" && $grab != ""){
				$splice = explode(".",$grab);
				$splice = str_replace("_"," ",$splice);
				output("`^Nationality: ");
				rawoutput("<img src='./images/nationflag/".htmlspecialchars(rawurlencode($grab), ENT_QUOTES, 'UTF-8')."' alt=''>");
				output("`@(%s)`n",ucwords($splice[0]));
			}
			break;
		case "footer-prefs":
			nationflag_optionsnav();
			break;
		}
	return $args;
}
function nationflag_getlist($dir){
	$files = array();
	if (is_dir($dir) && ($handle = opendir($dir))){
		while (false !== ($file = readdir($handle))){
			// Only image files count: this skips ".", "..", Thumbs.db and folders such as Synology's @eaDir.
			if (is_file($dir.$file) && preg_match('/^[^.@][^\/]*\.(jpe?g|gif|png)$/i', $file)) array_push($files, $file);
		}
		closedir($handle);
	}
	sort($files);
	return $files;
}
function nationflag_list(){
	$list = ",none,None";
	$grab = nationflag_getlist(dirname(__DIR__) . "/images/nationflag/");
	foreach($grab AS $id => $nationality){
		// A comma or pipe in a file name would break the enum declaration.
		if (strpbrk($nationality, ",|") !== false) continue;
		$split = explode(".",$nationality);
		$list .= ",".$nationality.",".ucfirst($split[0])."";
	}
	return $list;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function nationflag_optionsnav(){
	addnav("Module Options");
	addnav("Nationality","runmodule.php?module=nationflag&op=options");
}

function nationflag_optionvalue($field, $posted){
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

function nationflag_optioncontrol($key, $field, $value){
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

function nationflag_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Nationality', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = nationflag_optionfields();
	$url = "runmodule.php?module=nationflag&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Nationality");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("nationflag-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = nationflag_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Nationality',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "nationflag-options", $context));
		foreach ($fields as $key => $field) rawoutput(nationflag_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function nationflag_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["nationflag", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "nationflag", $old]);
	}
}
