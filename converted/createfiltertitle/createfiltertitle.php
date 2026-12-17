<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// this is a module that filters out new names at character creation that
// either begin or end with a title awarded for dragon kills, or lack thereof

function createfiltertitle_getmoduleinfo()
{
	$info = array(
		"name"=>"Title Filter at Creation",
		"category"=>"Administrative",
		"author"=>"dying<br>Converted by Eric Baugh",
		"version"=> "1.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/createfiltertitle/createfiltertitle.zip",
	);
   return $info;
}

function createfiltertitle_install()
{
   module_addhook("check-create");

   return true;
}

function createfiltertitle_uninstall()
{
   return true;
}

/** Does a name (spaces removed) begin or end with a title (spaces removed), whatever the case? An empty title never matches. */
function createfiltertitle_matches($name, $title)
{
	$title = str_replace(" ", "", preg_replace('/`./s', '', (string)$title));
	if ($title === "") return false;
	$name = mb_strtolower($name, 'UTF-8');
	$title = mb_strtolower($title, 'UTF-8');
	return str_starts_with($name, $title) || str_ends_with($name, $title);
}

function createfiltertitle_dohook($hookname, $args)
{
	switch ($hookname) {
	case "check-create":
		$sql = "SELECT male,female FROM ".db_prefix("titles");
		$res = db_query($sql);

		$errmsg =
			translate_inline("Your name contains the in-game title \"%s\".");

		$name = str_replace(" ", "", (string)($args['name'] ?? ''));

		while ($row = db_fetch_assoc($res)) {
			$tf = str_replace(" ", "", (string)$row['female']);
			if (createfiltertitle_matches($name, $row['female'])) {
				$args['blockaccount'] = 1;
				if(!empty($args['msg'])) $args['msg'] .= "`n";
				$args['msg'] = ($args['msg'] ?? '') . sprintf($errmsg, $row['female']);
			}

			$tm = str_replace(" ", "", (string)$row['male']);
			if ($tm != $tf) {
				if (createfiltertitle_matches($name, $row['male'])) {
					$args['blockaccount'] = 1;
					if(!empty($args['msg'])) $args['msg'] .= "`n";
					$args['msg'] = ($args['msg'] ?? '') . sprintf($errmsg, $row['male']);
				}
			}
		}
		break;
	}
	return $args;
}
