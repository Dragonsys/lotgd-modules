<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Geschrieben fuer lotgd.eq-gildenhaus.de, Antic M-)2004-2005
Bugmeldungen bitte an antic@eq-gildenhaus.de
Vorschlaege zur Verbesserung sind jederzeit willkommen!
*/
require_once("lib/e_rand.php");

function itemdat_editor_getmoduleinfo(){
	$info = array(
		"name"=>"Itemdat Editor",
		"author"=>"`3Antic`0<br>Converted by Eric Baugh",
		"version"=>"1.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/itemdat_editor/itemdat_editor.zip",
	);
	return $info;
}

function itemdat_editor_install(){
	include("modules/itemdat_editor/install.php");
	return true;
}

function itemdat_editor_uninstall(){
	return true;
}

/**
 * The `?` placeholders for an IN list of bound values (never empty: callers check the list first).
 * @param list<mixed> $values
 */
function itemdat_editor_in(array $values): string {
	return implode(",", array_fill(0, count($values), "?"));
}

/**
 * The classes (itemclass.iclass) whose rule has the given flag set, as the hooks read them.
 * @return list<string>
 */
function itemdat_editor_classes(string $flag): array {
	$where = array(
		"dk"=>"dk=1",
		"act"=>"act=1",
		"countorbuff"=>"(`count`=1 OR buff=1)",
		"countandbuff"=>"`count`=1 AND buff=1",
	);
	$classes = array();
	$rows = db_query("SELECT iclass FROM ".db_prefix("itemclass")." WHERE ".$where[$flag]." ORDER BY iclass", true);
	foreach ($rows as $row) $classes[] = (string)$row['iclass'];
	return $classes;
}

/** A player's name as the 100-character `ownername` column holds it. */
function itemdat_editor_ownername(string $name): string {
	return mb_substr($name, 0, 100, 'UTF-8');
}

function itemdat_editor_dohook($hookname, $args){
	global $session;
	switch($hookname){

	case 'superuser':
		include("modules/itemdat_editor/superuser.php");
		break;

	case 'pvpwin':
		include("modules/itemdat_editor/pvpwin.php");
		break;

	case 'pvploss':
		include("modules/itemdat_editor/pvploss.php");
		break;

	case 'newday-runonce':
		include("modules/itemdat_editor/newday-runonce.php");
		break;

	case 'newday':
		include("modules/itemdat_editor/newday.php");
		break;

	case 'dragonkill':
		include("modules/itemdat_editor/dragonkill.php");
		break;

	case 'battle-victory':
		include("modules/itemdat_editor/battle-victory.php");
		break;

	case 'battle-defeat':
		include("modules/itemdat_editor/battle-defeat.php");
		break;
	}
	return $args;
}

function itemdat_editor_run(){
	require_once("modules/itemdat_editor/run.php");
	itemdat_editor_run_private();
}
