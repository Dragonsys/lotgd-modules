<?php

define("CP_ADD", 1);
define("CP_SET", 2);
define("CP_CHANGE", 4);

function changeplayer_getmoduleinfo(){
	$info = array(
		"name"=>"Change Player",
		"version"=>"1.0",
		"author"=>"Christian Rutsch",
		"category"=>"General",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1178",
	);
	return $info;
}

function changeplayer_install(){
	module_addhook("everyhit");
	$table = array(
		'acctid'=> array('name'=>'acctid', 'type'=>'int(11) unsigned', 'null'=>'0'),
		'field' => array('name'=>'field', 'type'=>'varchar(255)', 'null'=>'0'),
		'value' => array('name'=>'value', 'type'=>'varchar(255)', 'null'=>'0'),
		'type' => array('name'=>'type', 'type'=>'tinyint(4)', 'null'=>'0'),
	);
	require_once("lib/tabledescriptor.php");
	synctable(db_prefix("changeplayer"), $table, true);
	return true;
}

function changeplayer_uninstall(){
	$sql = "DROP TABLE ".db_prefix("changeplayer");
	db_query($sql);
	return true;
}

function changeplayer_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "everyhit":
			$sql = "SELECT * FROM ".db_prefix("changeplayer")." WHERE acctid = {$session['user']['acctid']}";
			$result = db_query($sql);
			$hit = false;
			while ($row=db_fetch_assoc($result)) {
				$hit = true;
				switch ($row['type']) {
					case CP_ADD:
						$session['user'][$row['field']] += $row['value'];
						break;
					case CP_SET:
						$session['user'][$row['field']] = $row['value'];
						break;
					case CP_CHANGE:
						$session['user'][$row['field']] *= $row['value'];
						break;
				}
			}
			if ($hit == true) {
				$sql = "DELETE FROM ".db_prefix("changeplayer")." WHERE acctid = {$session['user']['acctid']}";
				db_query($sql);
			}
			break;
	}
	return $args;
}

function changeplayer($acctid, $field, $value, $type=1) {
	$sql = "INSERT INTO ".db_prefix("changeplayer")." VALUES ($acctid, '$field', '$value', $type)";
	db_query($sql);
}
?>