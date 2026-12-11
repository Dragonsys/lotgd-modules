<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
if (is_module_active('rsequip') && (int)get_module_pref('inhalt','rsequip')>=(int)get_module_pref('groesse','rsequip')){
	output("`n`#Your backpack is full, so you cannot carry anything more!`n`n");
	return $args;
}
$badguy = (isset($args['badguy']) && is_array($args['badguy'])) ? $args['badguy'] : array();
$loserid = (int)($badguy['acctid'] ?? 0);
if ($loserid < 1) return $args;
$rows = db_query("SELECT d.* FROM ".db_prefix('itemdat')." d LEFT JOIN ".db_prefix('itemclass')." c
	ON d.itemclass=c.iclass
	WHERE c.pvp>=?
	AND d.itemclass=c.iclass
	AND d.ownerid=?
	AND d.activate=1
	ORDER BY RAND(?) LIMIT 1", true, array((int)e_rand(1,100), $loserid, (int)e_rand()));
$row = $rows[0] ?? null;
if ($row !== null && (int)$row['itemid'] > 0){
	output("`n`#Searching %s`#, you find `&%s`#! (%s)`n`n`#", (string)($badguy['creaturename'] ?? ''), $row['itemname'], $row['itemdesc']);
	$args['pvpmessageadd'] = (string)($args['pvpmessageadd'] ?? '') . sprintf_translate("`n%s also took `&%s`0 from you! (`&%s`0).`n", $session['user']['name'], $row['itemname'], $row['itemdesc']);
	db_query("UPDATE ".db_prefix('itemdat')." SET ownerid=?, ownername=? WHERE itemid=?", true,
		array((int)$session['user']['acctid'], itemdat_editor_ownername((string)$session['user']['name']), (int)$row['itemid']));
}
