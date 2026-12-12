<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Resurrection: the original's "download" snippet (a GET of this file printed its own source) is removed.

/************************************************************************
*                                                                       *
*	Author: Melisande                     				*
*	Email:  geekwraith@gmail.com                                    *
*	9/01/2004                                                       *
*	This code may be used freely, but please include this           *
*	comment block.  I hope you enjoy it.                            *
*                                                                       *
*************************************************************************/
/*
Modified to 1.1 22/10/2005 by Dorian and eph
- changed defunct $HTTP_SERVER_VARS to $_SERVER, now graveyard and pvp work correctly
- removed the upload stuff, just add your pics per SSH/FTP. No core editing necessary anymore. (It never worked on my server anyway.)
- changed output to rawoutput to stop the pics from appearing in the translator tool
- aligned the pics to the left
- changed category from forest to general
- added download link

how to use: put your pics in the game's images/battlepics/ folder (Resurrection: modules/ is not served).
Name monsters: [level]_[monstername].[ending], e.g. 2_scarecrow.jpg (or lev2_scarecrow.jpg, as the bundled pictures are named)
Name masters: [level]_[mastername].[ending], e.g. 1_mireraband.jpg
Name graveyard monsters: grave_[monstername].[ending], e.g. grave_rat.png
Name Green Dragon: 18_thegreendragon0.[ending]
Name Special Events monsters: special_[monstername].[ending], e.g. special_penguinoverlord.png

level = 1, 2, 12 etc
monstername = the creature's name in lowercase and without spaces
ending = pics can either be jpg, png or gif
Special Events monsters can be anything called by an event with the badguy command, e.g. the tatoo monster (core), penguin overlord (Chris Vorndran) etc
*/

require_once("lib/http.php");
require_once("lib/sanitize.php");

/** The picture folder: inside the game's images/ folder, which the server serves (modules/ it refuses). */
function battlepics_dir() {
	return "images/battlepics/";
}

/*===================  module API functions ===================*/

function battlepics_install(){

	module_addhook("battle");
	module_addhook("footer-prefs");
	battlepics_renameprefs(array("user_display"=>"display"));

	return true;
}

function battlepics_getmoduleinfo(){
	$info = array(
		"name"=>"Battlepics",
		"author"=>"Melisande, mod. by Dorian and eph<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/battlepics/battlepics.zip",
		"settings"=>array(
		"Image Display,title",
		"allowforestpics"=>"Display images of creatures during forest fights,bool|1",
		"allowgravepics"=>"Display images when tormenting in the graveyard,bool|1",
		"allowtrainpics"=>"Display images when fighting master,bool|1",
		"allowpvppics"=>"Display images during pvp fights,bool|0",
		"allowdragonpics"=>"Display image when fighting the Green Dragon,bool|1",
		"defaultbattlepic"=>"Name of image to use when none exists for a live creature,string,255|forest.jpg",
		"defaultgravepic"=>"Name of image to use when none exists for a graveyard creature,string,255|graveyard.jpg",
			"defaultmasterpic"=>"Name of image to use when none exists for a master,string,255|master.jpg",
			"defaultpvppic"=>"Name of image to use in pvp battles,string,255|pvp.jpg",
			"dragonpic"=>"Name of image to use when fighting the Green Dragon,string,255|lev18_thegreendragon0.jpg",
		"battlepicdir"=>"Directory of battle images,viewonly|images/battlepics/",
		),
		"prefs"=>array(
			"Image Display Preferences,title",
			"display"=>"Show pictures of opponents during fights,bool|1",
		)
	);
	return $info;
}


function battlepics_uninstall(){
	output("Uninstalling this module.`n");
	return true;
}

function battlepics_dohook($hookname, $args){
	switch($hookname){
		case "battle":
			battlepics_main($args, $hookname); //$args value: the list of enemies from battle.php
			break;
		case "footer-prefs":
			battlepics_optionsnav();
			break;
			}
	return $args;
}


/*==================== core battlepics code ====================*/

/*create filename based on creature's name and level*/
function battlepics_prepname($bp_creature,$bp_level,$bp_type='xxx') {
	$bp_mod = strtolower((string)preg_replace("/[\r\n\s\W]/","",(string)$bp_creature));
	return "{$bp_level}_{$bp_mod}.$bp_type";
}

/** The picture's address, when the file name is a plain name of a picture that exists in the folder; else "". */
function battlepics_file($name) {
	$name = (string)$name;
	// Only a plain file name: no folder, no "..", so the picture always comes from the module's folder.
	if (!preg_match('/\A[A-Za-z0-9][A-Za-z0-9_.-]*\.(?:jpg|png|gif)\z/i', $name) || str_contains($name, '..')) return "";
	if (!is_file(dirname(__DIR__) . "/" . battlepics_dir() . $name)) return "";
	return battlepics_dir() . rawurlencode($name);
}

function battlepics_display($bp_showpic, $bp_alt = "") {
	if ($bp_showpic !== "") {
		rawoutput("<img src='".htmlspecialchars($bp_showpic, ENT_QUOTES, 'UTF-8')."' alt='".htmlspecialchars($bp_alt, ENT_QUOTES, 'UTF-8')."' align=\"left\">"); //eph: added align
	}
	return true;
}

function battlepics_main($args, $hookname = null){
	global $options;

	/*the fight's type, as the game stored it: forest, graveyard, train, pvp or dragon (1.1.2 matched the page's name)*/
	$bp_fight = (is_array($options ?? null) && is_string($options['type'] ?? null)) ? $options['type'] : 'forest';

	/*find which types of fights pic display is disabled for*/
	$bp_enabledfights = array(
		'forest'=>get_module_setting("allowforestpics","battlepics"),
		'pvp'=>get_module_setting("allowpvppics","battlepics"),
		'train'=>get_module_setting("allowtrainpics","battlepics"),
		'graveyard'=>get_module_setting("allowgravepics","battlepics"),
		'dragon'=>get_module_setting("allowdragonpics","battlepics"),
	);
	if (isset($bp_enabledfights[$bp_fight]) && !(int)$bp_enabledfights[$bp_fight]) return true;

	/*only execute if picture display is enabled in the player's preferences*/
	if (!(int)get_module_pref("display","battlepics")) return true;

	/*the battle hook passes the list of enemies; show the picture of the one targeted (else the first)*/
	$bp_badguy = array();
	if (is_array($args)) {
		foreach ($args as $enemy) {
			if (!is_array($enemy)) continue;
			if ($bp_badguy === array() || !empty($enemy['istarget'])) $bp_badguy = $enemy;
			if (!empty($enemy['istarget'])) break;
		}
	}
	$bp_creature = (string)($bp_badguy['creaturename'] ?? '');
	$bp_alt = full_sanitize($bp_creature);
	if ($bp_fight == 'graveyard') {
		$bp_level = "grave";
	} else {
		$bp_level = (int)($bp_badguy['creaturelevel'] ?? 0);
	}

	// Build array for pictypes
	$bp_allowedtypes = array("jpg","png","gif");
	/*if an image exists for the creature, display it and exit loop*/
	if ($bp_creature !== '') {
		foreach ($bp_allowedtypes as $bp_type) {
			// The bundled pictures are named lev<level>_<name>; the original code looked only for <level>_<name>.
			$bp_names = array(battlepics_prepname($bp_creature,$bp_level,$bp_type));
			if (is_int($bp_level)) $bp_names[] = battlepics_prepname($bp_creature,"lev".$bp_level,$bp_type);
			$bp_names[] = battlepics_prepname($bp_creature,"special",$bp_type);
			foreach ($bp_names as $bp_name) {
				$bp_showpic = battlepics_file($bp_name);
				if ($bp_showpic !== "") {
					battlepics_display($bp_showpic, $bp_alt);
					return true;
				}
			}
		}
	}

	/*if no image file exists for the foe, display the appropriate default*/
	if ($bp_fight == 'graveyard') {
		$bp_default = get_module_setting('defaultgravepic','battlepics');
	} elseif ($bp_fight == 'train') {
		$bp_default = get_module_setting('defaultmasterpic','battlepics');
	} elseif ($bp_fight == 'pvp') {
		$bp_default = get_module_setting('defaultpvppic','battlepics');
	} elseif ($bp_fight == 'dragon') {
		$bp_default = get_module_setting('dragonpic','battlepics');
	} else {
		$bp_default = get_module_setting('defaultbattlepic','battlepics');
	}
	battlepics_display(battlepics_file($bp_default), $bp_alt);
	return true;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function battlepics_optionfields(){
	return array(
		"display"=>array("bool", "Show pictures of opponents during fights"),
	);
}

function battlepics_optionsnav(){
	addnav("Module Options");
	addnav("Battle pictures","runmodule.php?module=battlepics&op=options");
}

function battlepics_optionvalue($field, $posted){
	if ($field[0] == "bool") {
		if ($posted === null) return "0";
		return $posted === "1" ? "1" : null;
	}
	return null;
}

function battlepics_optioncontrol($key, $field, $value){
	$name = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
	$label = htmlspecialchars(full_sanitize(translate_inline($field[1])), ENT_QUOTES, 'UTF-8');
	$value = (string)$value;
	if ($field[0] == "bool") {
		return "<p><label><input type='checkbox' name='$name' value='1'".($value ? " checked" : "")."> $label</label></p>";
	}
	return "";
}

function battlepics_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Battle Pictures', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = battlepics_optionfields();
	$url = "runmodule.php?module=battlepics&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Battle Pictures");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("battlepics-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = battlepics_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Battle Pictures',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "battlepics-options", $context));
		foreach ($fields as $key => $field) rawoutput(battlepics_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function battlepics_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["battlepics", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "battlepics", $old]);
	}
}
