<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function biocharm_getmoduleinfo() {
	$info = array (
		"name" => "Display charm in Bio",
		"author" => "moi<br>Converted by Eric Baugh",
		"version" => "2.0.1",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/biocharm/biocharm.zip",
		"category" => "Moi",
	);
	return $info;
}

function biocharm_install() {
	module_addhook("biostat");
	return true;
}

function biocharm_uninstall() {
	return true;
}

function biocharm_dohook($hookname,$args) {
	global $session;
	if ($hookname == "biostat") {
		// The bio's own player, not the viewer ($args is the bio's account row, which has no charm column).
		$rows = db_query("SELECT charm FROM " . db_prefix("accounts") . " WHERE acctid=?", true, [(int)($args['acctid'] ?? 0)]);
		$charm = (int)($rows[0]['charm'] ?? 0);
		output("`n`^Charm: `@%s`n",$charm);
	}
	return $args;
}

function biocharm_run() {
}
