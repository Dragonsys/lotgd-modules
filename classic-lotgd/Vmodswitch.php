<?php
// Change log
// 1.0.0 - Inital release
// 1.0.1 - Fixed error when installing wouldn't make empty array to parse
// 1.1.0 - Added module ignore list. Modules on this list are never blocked
// 1.1.1 -  Fixed problem with newday-runonce generating a Function not defined error
function Vmodswitch_getmoduleinfo(){
	$info = array(
		"name"=>"Village module switcher",
		"author"=>"`%Simon Welsh",
		"vertxtloc"=>"http://simon.geek.nz/",
		"download"=>"http://simon.geek.nz/Vmodswitch.php",
		"version"=>"1.1.1",
		"category"=>"Village",
		"settings"=>array(
			"Village module switcher,title",
			"amount"=>"Amount of modules to pick per day,int|3",
			"what"=>"Should the above amount of modules be blocked or unblocked?,enum,1,blocked,2,unblocked|1",
			"ignore"=>"A comma seperated list of modules to ignore (% is a wildcard),text|extlinks,pvp%,race%,stafflist,tutor,weather",
			"modules"=>"Modules that have been picked,viewonly|".serialize(array()),
		),
	);
	return $info;
}
function Vmodswitch_install(){
	debug("Installing module.");
	module_addhook_priority("village",1);
	module_addhook_priority("village",100,"Vmodswitch_clear_bans","return (get_module_setting(\"what\",\"Vmodswitch\")==2);");
	module_addhook("newday-runonce");
	return true;
}
function Vmodswitch_uninstall(){
	debug("Uninstalling module.");
	return true;
}
function Vmodswitch_dohook($hookname, $args){
//	global $session;
	switch($hookname){
		case "newday-runonce":
			$modules = array();
			$ignore = explode(",",get_module_setting("ignore"));
			$ignore[] = 'Vmodswitch';
			$sql = "SELECT modulename AS c FROM `".db_prefix("module_hooks")."` WHERE `location` LIKE 'village'";
			foreach($ignore as $module) {
				$module = mysql_real_escape_string($module);
				$sql .= " AND modulename NOT LIKE '$module'";
			}
			$sql .= " ORDER BY RAND() LIMIT ".get_module_setting("amount");
			$res = db_query($sql);
			while($row = db_fetch_assoc($res)){
				$modules[] = $row['c'];
			}
			set_module_setting("modules",serialize($modules));
		break;
		case "village":
			$modules = unserialize(get_module_setting("modules"));
			switch (get_module_setting("what")){
				case 1:
					foreach($modules as $module){
						blockmodule($module);
					}
				break;
				case 2:
					blockmodule(true);
					foreach($modules as $module){
						unblockmodule($module);
					}
					$ignore = explode(",",get_module_setting("ignore"));
					foreach($ignore as $module){
						unblockmodule($module);
					}
					unblockmodule("Vmodswitch");
				break;
			}
		break;
	}
	return $args;
}
function Vmodswitch_clear_bans($hookname,$args){
	unblockmodule(true);
	return $args;
}
?>
