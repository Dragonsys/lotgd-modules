<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
$iclass = itemdat_editor_classes("dk");
if ($iclass){
	db_query("DELETE FROM ".db_prefix('itemdat')." WHERE itemclass IN (" . itemdat_editor_in($iclass) . ") AND ownerid=? AND activate=1", true,
		array(...$iclass, (int)$session['user']['acctid']));
}
