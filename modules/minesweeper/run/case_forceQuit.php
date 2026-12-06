<?php
function minesweeper_run_forceQuit (){
	$test = $_SERVER['HTTP_REFERER'];
	if (strstr($test, "badnav.php") === false) {
		redirect($_SERVER['HTTP_REFERER'], "cheatering!");
	} else {
		global $session;
		$ffcost = get_module_setting("ffcost");
		$session['user']['turns'] += ($ffcost * get_module_pref("current"));
		set_module_pref("current", 0);
		redirect("runmodule.php?module=minesweeper&op=enter");
	}
}
?>