<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//PRIVATE_CODE

function dropthet_getmoduleinfo(){
	$info = array(
		'name'=>"Drop the T",
		'version'=>'2.0.1',
		'author'=>'Eric Stevens<br>Converted by Eric Baugh',
		'category'=>'Administrative',
		'download'=>'https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dropthet/dropthet.zip',
	);
	return $info;
}

function dropthet_install(){
	module_addhook("holiday");
	return true;
}

function dropthet_uninstall(){
	return true;
}

function dropthet_dohook($hookname,$args){
	switch($hookname){
	case "holiday":
		if (($args['type'] ?? '') == 'title') return $args;
		if (!isset($args['text']) || !is_scalar($args['text'])) return $args;
		// Each "t" and "T" becomes `tt`t / `tT`t as before, but a colour or format code (a backtick and the character
		// after it, "``" included), an HTML tag and an HTML entity are copied unchanged, so neither the codes nor any
		// markup a nav or comment carries can be broken.
		$text = preg_replace_callback('/`.|<[^>]*>|&#?[A-Za-z0-9]+;|[tT]/s',
			function ($m) { return ($m[0] === 't' || $m[0] === 'T') ? '`t'.$m[0].'`t' : $m[0]; },
			(string)$args['text']);
		if (is_string($text)) $args['text'] = $text;
		break;
	}
	return $args;
}
