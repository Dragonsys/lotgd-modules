<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/buffs.php");
$acctid = (int)$session['user']['acctid'];
$iclass = itemdat_editor_classes("countorbuff");
if ($iclass){
	$result1 = db_query("SELECT itemid,itemname,itemdesc,itemv3,itembuff FROM ".db_prefix('itemdat')."
		WHERE itemclass IN (" . itemdat_editor_in($iclass) . ")
		AND ownerid=?
		AND activate=1
		ORDER BY itemclass", true, array(...$iclass, $acctid));
	foreach ($result1 as $row1){
		if (strlen((string)$row1['itembuff'])>8){
			$buff = \Resurrection\Security\ScalarState::read((string)$row1['itembuff']);
			// The editor's "message on a new day" field is no buff field the game knows (1.1.2 ignored it too).
			if (is_array($buff)) unset($buff['newday']);
			$name = is_array($buff) && is_string($buff['name'] ?? null) ? $buff['name'] : '';
			if ($name !== '' && strlen($name) <= 128){
				try {
					// Checked before it is applied: a buff the game refuses is skipped, not a failed new day.
					\Resurrection\Game\BuffState::buff($name, $buff, $session['user']);
					$valid = true;
				} catch (DomainException $error) {
					$valid = false;
					debuglog("itemdat_editor: the buff of item " . (int)$row1['itemid'] . " was refused and not applied");
				}
				if ($valid){
					apply_buff($name, $buff);
					output_notl("`n`^%s`@: %s", $row1['itemname'], $row1['itemdesc']);
				}
			}
		}
		// The counter (itemv3) counts down by one each new day; text in it counts as 0, as MySQL read it.
		$counter = (string)$row1['itemv3'];
		if (is_numeric($counter) && (float)$counter > 0){
			$left = (float)$counter - 1;
			if ($left <= 0){
				output(" But only for today.");
			}
			db_query("UPDATE ".db_prefix('itemdat')." SET itemv3=? WHERE itemid=?", true,
				array((string)($left == floor($left) ? (int)$left : $left), (int)$row1['itemid']));
		}
	}
}
// Counter and buff classes: items whose counter has run out (1 or less) are deleted or returned to the pool.
foreach (itemdat_editor_classes("countandbuff") as $class){
	$ac = db_query("SELECT ac FROM ".db_prefix('itemclass')." WHERE iclass=?", true, array($class));
	$expired = array();
	$items = db_query("SELECT itemid,itemv3 FROM ".db_prefix('itemdat')." WHERE itemclass=? AND ownerid=? AND activate=1", true, array($class, $acctid));
	foreach ($items as $item){
		if ((float)$item['itemv3'] <= 1) $expired[] = (int)$item['itemid'];
	}
	if (!$expired) continue;
	if ((int)($ac[0]['ac'] ?? 0)==0){
		db_query("DELETE FROM ".db_prefix('itemdat')." WHERE itemid IN (" . itemdat_editor_in($expired) . ")", true, $expired);
	}else{
		db_query("UPDATE ".db_prefix('itemdat')." SET ownerid=0,ownername='' WHERE itemid IN (" . itemdat_editor_in($expired) . ")", true, $expired);
	}
}
