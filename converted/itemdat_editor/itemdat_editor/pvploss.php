<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
$badguy = (isset($args['badguy']) && is_array($args['badguy'])) ? $args['badguy'] : array();
$winnerid = (int)($badguy['acctid'] ?? 0);
if ($winnerid < 1) return $args;
$rows = db_query("SELECT d.* FROM ".db_prefix('itemdat')." d LEFT JOIN ".db_prefix('itemclass')." c
	ON d.itemclass=c.iclass
	WHERE c.pvp>=?
	AND d.itemclass=c.iclass
	AND d.ownerid=?
	AND d.activate=1
	ORDER BY RAND(?) LIMIT 1", true, array((int)e_rand(1,100), (int)$session['user']['acctid'], (int)e_rand()));
$row = $rows[0] ?? null;
if ($row !== null && (int)$row['itemid'] > 0){
	if (is_module_active('rsequip') && (int)get_module_pref("inhalt",'rsequip',$winnerid)>=(int)get_module_pref('groesse','rsequip',$winnerid)){
		// The winner's backpack is full: the item stays with this player (1.1.2 still took it off the backpack count
		// and said it was lost).
		$args['pvpmessageadd'] = (string)($args['pvpmessageadd'] ?? '') . sprintf_translate("`nYour backpack is full, so you could not take `&%s`0!`n", $row['itemname']);
	}else{
		if (is_module_active("rsequip")) set_module_pref('inhalt',max(0,(int)get_module_pref('inhalt','rsequip')-1),'rsequip');
		output("`n`#In your death you also lose `&%s`#! (%s)`n`n`#", $row['itemname'], $row['itemdesc']);
		$args['pvpmessageadd'] = (string)($args['pvpmessageadd'] ?? '') . sprintf_translate("`nSearching the body you also find `&%s`0! (`&%s`0).`n", $row['itemname'], $row['itemdesc']);
		db_query("UPDATE ".db_prefix('itemdat')." SET ownerid=?, ownername=? WHERE itemid=?", true,
			array($winnerid, itemdat_editor_ownername((string)($badguy['creaturename'] ?? '')), (int)$row['itemid']));
	}
}
