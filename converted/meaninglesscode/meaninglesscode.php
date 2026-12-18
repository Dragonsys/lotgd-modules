<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// this module hides appo code sequences that have no special meaning
// when they are used in the commentary

function meaninglesscode_getmoduleinfo() {
	$info = array(
		"name"=>"Hide Meaningless Appo Codes",
		"version"=>"1.0.1",
		"author"=>"dying<br>Converted by Eric Baugh",
		"category"=>"Commentary",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/meaninglesscode/meaninglesscode.zip",
		"description"=>"Hides any apostrophe codes which aren't valid.",
		"settings"=>array(
			"Hide Meaningless Appo Code Settings, title",
			"colorandgraveonly"=>"Strip all appo codes except for color codes and the grave accent,bool|0",
		),
	);
	return $info;
}

function meaninglesscode_install() {
	module_addhook("commentary");
	return true;
}

function meaninglesscode_uninstall() {
	return true;
}

function meaninglesscode_dohook($hookname, $args) {
	switch($hookname){
	case "commentary":
		$comment = (string)($args['commentline'] ?? '');
		// if additional appo code meanings are added,
		// the value of $codes may need to be changed
		if ((int)get_module_setting("colorandgraveonly", "meaninglesscode") === 1) {
			$codes = "01234567!@#\$%^&qQ)RVvgGTt~eEjJlLxXyYkKpPmM`";
		} else {
			$codes = "01234567!@#\$%^&qQ)RVvgGTt~eEjJlLxXyYkKpPmMcbhHinw<>`";
		}
		// A grave accent and the character after it (a letter or sign of the code table) stay when the pair is a code;
		// otherwise both go. A grave accent at the very end, or before a character outside ASCII, has no code to be
		// and goes alone, so no half of a multi-byte character is cut off.
		$clean = preg_replace_callback('/`([\x00-\x7F]?)/', function ($m) use ($codes) {
			return ($m[1] !== '' && strpos($codes, $m[1]) !== false) ? $m[0] : '';
		}, $comment);
		if ($clean !== null) $comment = $clean;

		$args['commentline'] = $comment;

		break;
	}
	return $args;
}
