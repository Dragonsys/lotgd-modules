<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Classes with "roll activation randomly": every item's activation is rolled again (0 or 1).
$iclass = itemdat_editor_classes("act");
if ($iclass){
	$result1 = db_query("SELECT itemid,activate FROM ".db_prefix('itemdat')." WHERE itemclass IN (" . itemdat_editor_in($iclass) . ")", true, $iclass);
	foreach ($result1 as $row1){
		$rand = (int)e_rand(0,1);
		if ($rand !== (int)$row1['activate']){
			db_query("UPDATE ".db_prefix('itemdat')." SET activate=? WHERE itemid=?", true, array($rand, (int)$row1['itemid']));
		}
	}
}
// Items owned by accounts that no longer exist are deleted or returned to the pool, by their class's rule.
$result2 = db_query("SELECT DISTINCT d.ownerid,d.itemclass,c.ac
	FROM ".db_prefix('itemdat')." d INNER JOIN ".db_prefix('itemclass')." c
	ON d.itemclass=c.iclass
	WHERE d.ownerid>0
	AND NOT EXISTS (SELECT 1 FROM ".db_prefix("accounts")." a WHERE a.acctid=d.ownerid)
	ORDER BY d.ownerid", true);
foreach ($result2 as $row2){
	if ((int)$row2['ac']==0){
		db_query("DELETE FROM ".db_prefix('itemdat')."
			WHERE itemclass=?
			AND ownerid=?", true, array((string)$row2['itemclass'], (int)$row2['ownerid']));
	}else{
		db_query("UPDATE ".db_prefix('itemdat')."
			SET ownerid=0
			,ownername=''
			,activate=1
			WHERE itemclass=?
			AND ownerid=?", true, array((string)$row2['itemclass'], (int)$row2['ownerid']));
	}
}
