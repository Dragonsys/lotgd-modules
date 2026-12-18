<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Change log
// 1.0.0 - Inital release
// 1.0.1 - Fixed error when installing wouldn't make empty array to parse
// 1.1.0 - Added module ignore list. Modules on this list are never blocked
// 1.1.1 -  Fixed problem with newday-runonce generating a Function not defined error
function vmodswitch_getmoduleinfo(){
	$info = array(
		"name"=>"Village module switcher",
		"author"=>"Simon Welsh<br>Converted by Eric Baugh",
		"vertxtloc"=>"http://simon.geek.nz/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/vmodswitch/vmodswitch.zip",
		"version"=>"2.0.1",
		"category"=>"Village",
		"settings"=>array(
			"Village module switcher,title",
			"amount"=>"Amount of modules to pick per day,int,0,50|3",
			"what"=>"Should the above amount of modules be blocked or unblocked?,enum,1,blocked,2,unblocked|1",
			"ignore"=>"A comma seperated list of modules to ignore (% is a wildcard),text|extlinks,pvp%,race%,stafflist,tutor,weather",
			"modules"=>"Modules that have been picked,viewonly|".serialize(array()),
		),
	);
	return $info;
}
function vmodswitch_install(){
	debug("Installing module.");
	// One village hook: on Resurrection the game calls only vmodswitch_dohook, so the second hook of the original (the one that
	// lifted the blocks at priority 100) is a blockcommentarea hook of the same function instead; it runs right after the village.
	module_addhook_priority("village",1);
	module_addhook_priority("blockcommentarea", 1);
	module_addhook("newday-runonce");
	return true;
}
function vmodswitch_uninstall(){
	debug("Uninstalling module.");
	return true;
}

// Whether a module name is in the ignore list ("%" is a wildcard, case does not matter), or is this module.
function vmodswitch_ignored($module){
	if (strtolower($module) === 'vmodswitch') return true;
	foreach (explode(",", (string)get_module_setting("ignore", "vmodswitch")) as $pattern){
		$pattern = trim($pattern);
		if ($pattern === '') continue;
		$regex = '/\A'.str_replace('%', '.*', preg_quote($pattern, '/')).'\z/i';
		if (preg_match($regex, $module)) return true;
	}
	return false;
}

// The active modules that hook the village page.
function vmodswitch_village_modules(){
	$rows = db_query("SELECT DISTINCT h.modulename FROM ".db_prefix("module_hooks")." h INNER JOIN ".db_prefix("modules")
		." m ON m.modulename = h.modulename WHERE h.location = ? AND m.active = 1 ORDER BY h.modulename", true, array('village'));
	return array_map(static fn ($row) => (string)$row['modulename'], $rows);
}

// The day's picks, as stored: a list of module names.
function vmodswitch_picked(){
	// Text that is not a stored list (the game turns the notice of a failed unserialize into an error) counts as no picks.
	$text = (string)get_module_setting("modules", "vmodswitch");
	if (!preg_match('/\A[a-z]:[0-9]+[:;{]/', $text)) return array();
	try {
		$modules = unserialize($text, array('allowed_classes'=>false));
	} catch (\Throwable $e) {
		return array();
	}
	if (!is_array($modules)) return array();
	return array_values(array_filter($modules, 'is_string'));
}

function vmodswitch_dohook($hookname, $args){
	// Modules this switch blocked for the village hook alone (what = 2); they are let back in after the village is drawn.
	static $lifted = array();
	switch($hookname){
		case "newday-runonce":
			$candidates = array();
			foreach (vmodswitch_village_modules() as $module){
				if (!vmodswitch_ignored($module)) $candidates[] = $module;
			}
			// A random pick, with the game's own random numbers.
			$amount = max(0, min(50, (int)get_module_setting("amount", "vmodswitch")));
			$modules = array();
			while ($candidates && count($modules) < $amount){
				$modules[] = array_splice($candidates, e_rand(0, count($candidates) - 1), 1)[0];
			}
			set_module_setting("modules", serialize($modules), "vmodswitch");
		break;
		case "village":
			$modules = vmodswitch_picked();
			switch ((int)get_module_setting("what", "vmodswitch")){
				case 1:
					foreach($modules as $module){
						blockmodule($module);
					}
				break;
				case 2:
					// Only the modules that hook the village are blocked (the original blocked every module for the page and
					// let them all back in at priority 100), except the picks, the ignored ones and this module.
					foreach (vmodswitch_village_modules() as $module){
						if (in_array($module, $modules, true) || vmodswitch_ignored($module)) continue;
						blockmodule($module);
						$lifted[$module] = true;
					}
				break;
			}
		break;
		case "blockcommentarea":
			// The village is drawn: the modules held back for it alone take part in the rest of the page.
			foreach ($lifted as $module => $x){
				unblockmodule($module);
			}
			$lifted = array();
		break;
	}
	return $args;
}
