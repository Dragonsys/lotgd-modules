<?php
function minesweeper_run_play (){
	global $session;
	$ffcost = get_module_setting("ffcost");
	$type = httpget("type");
	@include_once "HTML/AJAX/Server.php";
	if (! class_exists("HTML_AJAX")) {
		rawoutput('<script type="text/javascript" src="http://lotgd.simon.geek.nz/modules/minesweeper/server.php?client=HTML_AJAX"></script>');
	} else {
		rawoutput('<script type="text/javascript" src="modules/minesweeper/server.php?client=HTML_AJAX&me=1"></script>');
	}
	output("Please note that you can not mark mines. You will be able to finish the game once you have displayed all the safe squares.`n");
	switch ($type) {
		case "b":
			// Beginner
			require_once 'modules/minesweeper/beginner.php';
			$session['user']['turns'] -= $ffcost;
			debuglog("spent turns playing Mine Sweeper", false, $session['user']['acctid'], "minesweeper-start", $ffcost);
			minesweeper_beginner();
			set_module_pref("current", 1);
			break;
		case "i":
			// Intermediate
			require_once 'modules/minesweeper/intermediate.php';
			$session['user']['turns'] -= ($ffcost * 2);
			debuglog("spent turns playing Mine Sweeper", false, $session['user']['acctid'], "minesweeper-start", $ffcost * 2);
			minesweeper_intermediate();
			set_module_pref("current", 2);
			break;
		case "e":
			// Expert
			require_once 'modules/minesweeper/expert.php';
			$session['user']['turns'] -= ($ffcost * 3);
			debuglog("spent turns playing Mine Sweeper", false, $session['user']['acctid'], "minesweeper-start", $ffcost * 3);
			minesweeper_expert();
			set_module_pref("current", 3);
			break;
	}
	rawoutput("<script language=\"JavaScript\" type=\"text/javascript\">HTML_AJAX.replace('minesLeft','modules/minesweeper/check-mine.php?safeLeft');</script>");
	addnav("", 'runmodule.php?module=minesweeper&op=finsihedWon');
	addnav("", 'runmodule.php?module=minesweeper&op=finsihedLose');
	addnav("", 'runmodule.php?module=minesweeper&op=forceQuit');
}
?>