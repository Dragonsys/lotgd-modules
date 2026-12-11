<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
if (is_module_active('rsequip') && (int)get_module_pref('inhalt','rsequip')>=(int)get_module_pref('groesse','rsequip')){
	output("`n`#Your backpack is full, so you cannot carry anything more!`n`n");
	return $args;
}
$creature = (string)($args['creaturename'] ?? '');
$type = (string)($args['type'] ?? '');
$location = (string)($session['user']['location'] ?? '');
// The classes whose target monster list names this creature.
$iclass = array();
$result1 = db_query("SELECT mob,iclass FROM ".db_prefix('itemclass')." WHERE mob!='' ORDER BY iclass", true);
foreach ($result1 as $row1){
	foreach (explode(",", (string)$row1['mob']) as $mob){
		// PHP 5's strstr() matched nothing for an empty name (a doubled or trailing comma); PHP 8 would match every creature.
		if ($mob !== '' && str_contains($creature, $mob)) $iclass[] = (string)$row1['iclass'];
	}
}
$iclass = array_values(array_unique($iclass));
$limits = " AND c.mindk<=?
	AND (c.maxdk>=? OR c.maxdk=-1)
	AND c.minlvl<=?
	AND c.maxlvl>=?";
$dks = (int)$session['user']['dragonkills'];
$level = (int)$session['user']['level'];
if ($iclass){
	$sql = "SELECT d.*,c.nclass
		FROM ".db_prefix('itemdat')." d LEFT JOIN ".db_prefix('itemclass')." c
		ON d.itemclass=c.iclass
		WHERE c.rate>=?
		AND (c.dort='' OR c.dort LIKE ?)
		AND (c.loc='' OR c.loc LIKE ?)" . $limits . "
		AND d.itemclass IN (" . itemdat_editor_in($iclass) . ")
		AND d.ownerid=0
		AND d.activate=1
		ORDER BY RAND(?) LIMIT 1";
	$params = array((int)e_rand(1,100), '%'.substr($type, 0, 2).'%', '%'.substr($location, 0, 2).'%', $dks, $dks, $level, $level, ...$iclass);
}else{
	$sql = "SELECT d.*,c.nclass
		FROM ".db_prefix('itemdat')." d LEFT JOIN ".db_prefix('itemclass')." c
		ON d.itemclass=c.iclass
		WHERE c.rate>=?
		AND (c.dort='' OR c.dort LIKE ?)
		AND (c.loc='' OR c.loc LIKE ?)
		AND c.mob=''" . $limits . "
		AND d.itemclass=c.iclass
		AND d.ownerid=0
		AND d.activate=1
		ORDER BY RAND(?) LIMIT 1";
	$params = array((int)e_rand(1,100), '%'.$type.'%', '%'.$location.'%', $dks, $dks, $level, $level);
}
$params[] = (int)e_rand();
$result = db_query($sql, true, $params);
$row = $result[0] ?? null;
if ($row === null) return $args;

$owner = itemdat_editor_ownername((string)$session['user']['name']);
if ((string)$row['nclass'] !== ''){
	// The prototype stays in the pool; the player gets a copy in the class's "new class".
	$copy = static fn($value) => ((string)$value !== '' && (string)$value !== '0') ? (string)$value : '0';
	db_query("INSERT INTO ".db_prefix('itemdat')." (itemname,itemclass,ownerid,ownername,itemdesc,activate,itemv1,itemv2,itemv3,itemcost1,itemcost2,itemcost3,itembuff)
		VALUES (?,?,?,?,?,1,?,?,?,?,?,?,?)", true,
		array((string)$row['itemname'], (string)$row['nclass'], (int)$session['user']['acctid'], $owner, (string)$row['itemdesc'],
			$copy($row['itemv1']), $copy($row['itemv2']), $copy($row['itemv3']),
			$copy($row['itemcost1']), $copy($row['itemcost2']), $copy($row['itemcost3']), (string)$row['itembuff']));
}elseif ((int)$row['itemid'] > 0){
	db_query("UPDATE ".db_prefix('itemdat')." SET ownerid=?, ownername=? WHERE itemid=?", true,
		array((int)$session['user']['acctid'], $owner, (int)$row['itemid']));
}
if ((int)$row['itemid'] > 0){
	output("`n`#Searching %s`#, you find `&%s`#! (%s)`n`n`#", $creature, $row['itemname'], $row['itemdesc']);
}
