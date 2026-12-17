<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

function mouseover_getmoduleinfo(){
		$info = array(
		"name"=>"Mouse Over Script",
		"author"=>"TeMpTeD, with modifications by CortalUX.<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mouseover/mouseover.zip",
		"version"=>"2.0.1",
		"prefs"=>array(
			"Mouse Over,title",
			"user_weapon"=>"Show weapon with mouseover?,bool|1",
			"user_armor"=>"Show armor with mouseover?,bool|1",
		),
	);
	return $info;
}

function mouseover_install(){
	if (!is_module_active('mouseover')){
		output("`c`b`QInstalling Mouse Over Module.`b`n`c");
	}else{
		output("`c`b`QUpdating Mouse Over Module.`b`n`c");
	}
	module_addhook("charstats");
	return true;
}

function mouseover_uninstall(){
	output("`n`c`b`QMouse Over Module Uninstalled`0`b`c");
	return true;
}

/** An item's name with a plain tooltip: <abbr title="...">, no script (the title shows on hover and to a screen reader). */
function mouseover_item($name, $caption, $label, $power, $value){
	$tip = $caption . ": " . $label . " " . (int)$power . " | " . translate_inline("Value:") . " " . (int)$value;
	// The tooltip is plain text (no colour codes, no backtick that could start one) and everything is escaped.
	$tip = htmlspecialchars(str_replace("`", "", $tip), ENT_QUOTES, 'UTF-8');
	// A lone backtick at the end of a name (no colour code after it) is a fatal error in the game's text encoder.
	$name = (string)$name;
	if (preg_match('/`+$/', $name, $m) && strlen($m[0]) % 2 === 1) $name = substr($name, 0, -1);
	return "<abbr title=\"" . $tip . "\">" . resurrection_appoencode_closed($name) . "</abbr>";
}

function mouseover_dohook($hookname, $args){
	global $session;
	switch ($hookname){
		case "charstats":
			if (get_module_pref('user_weapon', "mouseover")==1) {
				$new = mouseover_item($session['user']['weapon'] ?? '', translate_inline("Weapon Details"), translate_inline("Attack:"),
					$session['user']['weapondmg'] ?? 0, $session['user']['weaponvalue'] ?? 0);
				setcharstat("Equipment Info", "Weapon", $new);
			}
			if (get_module_pref('user_armor', "mouseover")==1) {
				$new = mouseover_item($session['user']['armor'] ?? '', translate_inline("Armor Details"), translate_inline("Defense:"),
					$session['user']['armordef'] ?? 0, $session['user']['armorvalue'] ?? 0);
				setcharstat("Equipment Info", "Armor", $new);
			}
		break;
	}
	return $args;
}

function mouseover_run(){
}
