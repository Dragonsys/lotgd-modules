<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function addimages_getmoduleinfo(){
	$info = array(
		"name"=>"Add Images",
		"version"=>"2.0.1",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addimages/addimages.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"settings"=>array(
			"Add Images Module Settings,title",
			"village-desc"=>"Village Image,bool|0",
			"village-descdrunk"=>"Village Image Drunk,bool|0",
			"dragon"=>"Dragon Image,bool|0",
			"dragondrunk"=>"Dragon Image Drunk,bool|0",
			"forest"=>"Forest Image,bool|0",
			"forestdrunk"=>"Forest Image Drunk,bool|0",
			"gardens"=>"Gardens Image,bool|0",
			"gardensdrunk"=>"Gardens Image Drunk,bool|0",
			"graveyard"=>"Graveyard Image,bool|0",
			"graveyarddrunk"=>"Graveyard Image Drunk,bool|0",
			"gypsy"=>"Gypsy Image,bool|0",
			"gypsydrunk"=>"Gypsy Image Drunk,bool|0",
			"inn-desc"=>"Inn Image,bool|0",
			"inn-descdrunk"=>"Inn Image Drunk,bool|0",
			"lodge"=>"Lodge Image,bool|0",
			"lodgedrunk"=>"Lodge Image Drunk,bool|0",
			"newday"=>"Newday Image,bool|0",
			"newdaydrunk"=>"Newday Image Drunk,bool|0",
			"rock"=>"Rock Image,bool|0",
			"rockdrunk"=>"Rock Image Drunk,bool|0",
			"stables-desc"=>"Stables Image,bool|0",
			"stables-descdrunk"=>"Stables Image Drunk,bool|0",
			"Image File Names:  (Images go in Images folder),note",
			"village-desc.gif & village-descdrunk.gif,note",
			"dragonkill.gif & dragonkilldrunk.gif,note",
			"forestsearch.gif & forestsearchdrunk.gif,note",
			"gardens.gif & gardensdrunk.gif,note",
			"graveyard.gif & graveyarddrunk.gif,note",
			"gypsy.gif & gypsydrunk.gif,note",
			"inn-desc.gif & inn-descdrunk.gif,note",
			"lodge.gif & lodgedrunk.gif,note",
			"newday.gif & newdaydrunk.gif,note",
			"rock.gif & rockdrunk.gif,note",
			"stables-desc.gif & stables-descdrunk.gif,note",
		),
		"prefs"=>array(
			"Add Images Module User Preferences,title",
			"showimages"=>"Display Location Images?,bool|1",
		),
	);
	return $info;
}

function addimages_install(){
	if (!is_module_active('addimages')){
		output("`2Installing Add Images Module.`n");
		output("`b`4Be sure to set Image locations from Game Settings!`b`n");
		output("`b`4It is up to you to get and edit your own images!`b`n");
		output("Image Names:`n");
		output("village-desc.gif, village-descdrunk.gif`n");
		output("dragonkill.gif, dragonkilldrunk.gif`n");
		output("forestsearch.gif, forestsearchdrunk.gif`n");
		output("gardens.gif, gardensdrunk.gif`n");
		output("graveyard.gif, graveyarddrunk.gif`n");
		output("gypsy.gif, gypsydrunk.gif`n");
		output("inn-desc.gif, inn-descdrunk.gif`n");
		output("lodge.gif, lodgedrunk.gif`n");
		output("newday.gif, newdaydrunk.gif`n");
		output("rock.gif, rockdrunk.gif`n");
		output("stables-desc.gif, stables-descdrunk.gif`n");
	}
	module_addhook("village-desc");
	module_addhook("dragonkill");
	module_addhook("forestsearch");
	module_addhook("gardens");
	module_addhook("graveyard");
	module_addhook("gypsy");
	module_addhook("inn-desc");
	module_addhook("lodge");
	module_addhook("newday");
	module_addhook("rock");
	module_addhook("stables-desc");
	module_addhook("footer-prefs");
	addimages_renameprefs(array("user_addimages"=>"showimages"));
	//bank hook?  armor and weapon hooks?
	return true;
}

function addimages_optionfields(){
	return array(
		"showimages"=>array("bool", "Display Location Images?"),
	);
}

function addimages_uninstall(){
		output("`2Un-Installing Add Images Module.`n");
	return true;
}

function addimages_dohook($hookname,$args){
	global $session;
	if ($hookname == "footer-prefs") {
		addimages_optionsnav();
		return $args;
	}
	if (get_module_pref("showimages") == 1){
		// The dragon and forest settings are named for the place, not the hook.
		$settingnames = array("dragonkill"=>"dragon", "forestsearch"=>"forest");
		if (get_module_setting($settingnames[$hookname] ?? $hookname)){
			if ((int)get_module_pref('drunkeness','drinks') < 50){
				output("`c<IMG SRC=\"images/".$hookname.".gif\">`c<BR>\n",true);
			}else{
				output("`c<IMG SRC=\"images/".$hookname."drunk.gif\">`c<BR>\n",true);	
			}
		}
	}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function addimages_optionsnav(){
	addnav("Module Options");
	addnav("Location images","runmodule.php?module=addimages&op=options");
}

function addimages_optionvalue($field, $posted){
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

function addimages_optioncontrol($key, $field, $value){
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

function addimages_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Location Image Options', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = addimages_optionfields();
	$url = "runmodule.php?module=addimages&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Location Image Options");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("addimages-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = addimages_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Location Image Options',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "addimages-options", $context));
		foreach ($fields as $key => $field) rawoutput(addimages_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function addimages_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["addimages", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "addimages", $old]);
	}
}
