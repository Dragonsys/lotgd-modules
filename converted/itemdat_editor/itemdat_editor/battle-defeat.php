<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
$result = db_query("SELECT d.*,c.ac
	FROM ".db_prefix('itemdat')." d LEFT JOIN ".db_prefix('itemclass')." c
	ON d.itemclass=c.iclass
	WHERE c.death>=?
	AND d.itemclass=c.iclass
	AND d.ownerid=?
	AND d.activate=1
	ORDER BY RAND(?) LIMIT 1", true, array((int)e_rand(1,100), (int)$session['user']['acctid'], (int)e_rand()));
$row = $result[0] ?? null;
if ($row !== null && (int)$row['itemid'] > 0){
	output("`n`#In your death you also lose `&%s`#! (%s)`n`n`#", $row['itemname'], $row['itemdesc']);
	if (!(int)$row['ac']){
		db_query("DELETE FROM ".db_prefix("itemdat")." WHERE itemid=?", true, array((int)$row['itemid']));
	}else{
		db_query("UPDATE ".db_prefix("itemdat")."
			SET ownerid=0
				,ownername=''
				,activate=1
			WHERE itemid=?", true, array((int)$row['itemid']));
	}
}
