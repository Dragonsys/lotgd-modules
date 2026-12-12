<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/***************************************************************************/
/* Name: Creature Addon                                                    */
/* ver 1.1                                                                 */
/* Billie Kennedy => dannic06@gmail.com                                    */
/*                                                                         */
/***************************************************************************/

function creatureaddon_getmoduleinfo(){
	$info = array(
		"name"=>"Creature Addon",
		"author"=>"Billie Kennedy<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creatureaddon/creatureaddon.zip",
		"vertxtloc"=>"http://www.orpgs.com/downloads/",
		"prefs-creatures"=>array(
			"Creature Addons,title",
			"addhit"=>"How many hit points do you want to add?,int|0",
			"addattack"=>"How much additional attack do you wish to add?,int|0",
			"adddefense"=>"How much additional defense do you wish to add?,int|0",
			"addgold"=>"How much additional gold for this creature?,int|0",
			"gemchance"=>"What are the chances of finding an extra gem with this creature?,range,0,100,1|0",
			"gemmessage"=>"What is the message shown when the user finds a gem for this creature?,text",
			"description"=>"Give the creature a full description.,textarea",
			"image"=>"What is the image name?,text",
			"image_note"=>"The images should be placed in the images directory of your root.  Use the entire file name (ie 'creature.jpg'),note",
		),
		"prefs"=>array(
			"Module Preferences,title",
			"showimages"=>"Show creature images during combat?,bool|1",
			"imagesnote"=>"This will also enable/disable the descriptions if there are any.,note",
		)
	);
	return $info;
}

function creatureaddon_install(){
	module_addhook("creatureencounter");
	module_addhook("battle-victory");
	module_addhook("footer-prefs");
	creatureaddon_renameprefs(array("user_showimages"=>"showimages"));
	return true;
}

function creatureaddon_optionfields(){
	return array(
		"showimages"=>array("bool", "Show creature images and descriptions during combat?"),
	);
}

function creatureaddon_uninstall(){

	return true;
}

/** The image file name, when it is a plain file name in the game's images folder; otherwise "". */
function creatureaddon_imagename($image){
	$image = trim((string)$image);
	if ($image === '' || !preg_match('/\A[A-Za-z0-9][A-Za-z0-9 _.-]*\.(?:gif|jpe?g|png|webp)\z/i', $image) || str_contains($image, '..')) return '';
	return $image;
}

function creatureaddon_dohook($hookname,$args){
	global $session;

	switch($hookname){
		case "creatureencounter":
			$id = (int)($args['creatureid'] ?? 0);
			$args['creaturegold'] = (int)($args['creaturegold'] ?? 0) + (int)get_module_objpref("creatures", $id, "addgold", "creatureaddon");
			$args['creaturehealth'] = (int)($args['creaturehealth'] ?? 0) + (int)get_module_objpref("creatures", $id, "addhit", "creatureaddon");
			$args['creatureattack'] = (int)($args['creatureattack'] ?? 0) + (int)get_module_objpref("creatures", $id, "addattack", "creatureaddon");
			$args['creaturedefense'] = (int)($args['creaturedefense'] ?? 0) + (int)get_module_objpref("creatures", $id, "adddefense", "creatureaddon");

			// The player's preference now decides whether images and descriptions show (1.1.2 never read it).
			if ((int)get_module_pref("showimages", "creatureaddon") == 1) {
				$image = creatureaddon_imagename(get_module_objpref("creatures", $id, "image", "creatureaddon"));
				if ($image !== ''){
					rawoutput("<table width=\"100%\"><tr><td width=\"100%\" align=\"center\"><img src=\"./images/".htmlspecialchars(rawurlencode($image), ENT_QUOTES, 'UTF-8')."\" alt=\"".htmlspecialchars(full_sanitize((string)($args['creaturename'] ?? '')), ENT_QUOTES, 'UTF-8')."\"></td></tr></table>");
				}

				$description = (string)get_module_objpref("creatures", $id, "description", "creatureaddon");
				if ($description !== ''){
					output("%s", $description);
				}
			}

		break;

		case "battle-victory":
			$id = (int)($args['creatureid'] ?? 0);
			// Only creatures from the creatures table carry these preferences: forest and graveyard foes. A master's id
			// (masters table), a PvP victim, the dragon or a module's own foe (2147483647) could match an unrelated
			// creature's gem.
			if (!in_array($args['type'] ?? '', array('forest','graveyard'), true) || $id < 1 || $id >= 2147483647) break;
			$message = (string)get_module_objpref("creatures", $id, "gemmessage", "creatureaddon");
			// The chance is the creature's preference (1.1.2 read a module setting that does not exist, so never a gem).
			if ((int)$session['user']['level'] < 15 && e_rand(1,100) <= (int)get_module_objpref("creatures", $id, "gemchance", "creatureaddon") && $message !== '') {
				output("%s", $message);
				$session['user']['gems']++;
				debuglog("found a gem when slaying a ".($args['creaturename'] ?? ''));
			}

		break;

		case "footer-prefs":
			creatureaddon_optionsnav();
		break;
	}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function creatureaddon_optionsnav(){
	addnav("Module Options");
	addnav("Creature images","runmodule.php?module=creatureaddon&op=options");
}

function creatureaddon_optionvalue($field, $posted){
	if ($field[0] == "bool") {
		if ($posted === null) return "0";
		return $posted === "1" ? "1" : null;
	}
	return null;
}

function creatureaddon_optioncontrol($key, $field, $value){
	$name = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
	$label = htmlspecialchars(full_sanitize(translate_inline($field[1])), ENT_QUOTES, 'UTF-8');
	$value = (string)$value;
	if ($field[0] == "bool") {
		return "<p><label><input type='checkbox' name='$name' value='1'".($value ? " checked" : "")."> $label</label></p>";
	}
	return "";
}

// The original's description popup read an undefined $args and nothing linked to it; this page now serves only the
// player options above.
function creatureaddon_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Creature Images', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = creatureaddon_optionfields();
	$url = "runmodule.php?module=creatureaddon&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Creature Images");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("creatureaddon-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = creatureaddon_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Creature Images',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "creatureaddon-options", $context));
		foreach ($fields as $key => $field) rawoutput(creatureaddon_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function creatureaddon_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["creatureaddon", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "creatureaddon", $old]);
	}
}
