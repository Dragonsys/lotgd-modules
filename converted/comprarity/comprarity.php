<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function comprarity_getmoduleinfo() {
	$info = array (
		"name" => "Companions Rarity",
		"version" => "2.0.1",
		"author" => "`%Iori`#, based on Mount Rarity by `\$Red Yates`0<br>Converted by Eric Baugh",
		"category" => "Companions",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/comprarity/comprarity.zip",
		"settings" => array (
			"Companions Rarity settings,title",
			"showout" => "Show missing companions?,bool|0",
		),
		"prefs-companions" => array (
			"Companions Rarity Preferences,title",
			"rarity" => "Percentage chance of companion being available each day,range,1,100,1|100",
			"unavailable" => "Is companion unavailable today,bool|0",
		),
	);
	return $info;
}

function comprarity_install() {
	module_addhook("newday-runonce");
	module_addhook("alter-companion");
	return true;
}

function comprarity_uninstall() {
	return true;
}

function comprarity_dohook($hookname, $args) {
	switch ($hookname) {
	case "newday-runonce":
		$result = db_query("SELECT companionid FROM ".db_prefix("companions")." WHERE companionactive=1");
		foreach ($result as $row) {
			$id = (int)$row['companionid'];
			$rarity = (int)get_module_objpref("companions",$id,"rarity","comprarity");
			if (e_rand(1,100) > $rarity) {
				set_module_objpref("companions", $id, "unavailable", 1, "comprarity");
			} else {
				// You need to reset the availability if it's not unavailable
				// otherwise, it never becomes available again!
				set_module_objpref("companions", $id, "unavailable", 0, "comprarity");
			}
		}
		break;
	case "alter-companion":
		// Only the mercenary camp's list and hire change: a staff member taking a companion in the editor gets it as it is.
		if (basename((string)($_SERVER['SCRIPT_NAME'] ?? '')) !== 'mercenarycamp.php') break;
		$id = (int)($args['companionid'] ?? 0);
		$out = (int)get_module_objpref("companions",$id,"unavailable","comprarity");
		if ($out == 1) {
			blocknav("mercenarycamp.php?op=buy&id=$id");
			// The camp reads these keys after this hook, so they are emptied, not removed: a missing key stops the page.
			if (!get_module_setting("showout", "comprarity")) {
				$args['name'] = '';
			} else {
				$args['name'] = (string)($args['name'] ?? '') . '`) - unavailable today`0';
			}
			//make sure the unable-to-buy nav and description will never show up...
			$args['companioncostgold'] = 0;
			$args['companioncostgems'] = 0;
			$args['description'] = '';
			// Hiring one of these is refused: the hire is a form the camp sends back, and a page or form for a companion that
			// went out of stock since it was shown must not hire it (its price above is only to keep the camp's list working).
			if (httpget('op') === 'buy') {
				$connection = $GLOBALS['dbinfo']['connection'] ?? null;
				if (is_object($connection) && $connection->inTransaction()) throw new DomainException('This companion is not available today.');
				$title = is_string($GLOBALS['texts']['title'] ?? null) ? $GLOBALS['texts']['title'] : 'A Mercenary Camp';
				resurrection_refuse_page(409, 'That companion is not available today. Nothing was changed.', $title,
					'That companion is not available today. Nothing was changed.', array('Return to the camp', 'mercenarycamp.php'));
			}
		}
		break;
	}
	return $args;
}
