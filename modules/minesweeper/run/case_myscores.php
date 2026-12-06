<?php
function minesweeper_run_myscores (){
	minesweeper_links();
	addnav("Return");
	villagenav();
	$beg = get_module_pref("begin");
	$int = get_module_pref("inter");
	$exp = get_module_pref("exper");
	if (! ($beg || $int || $exp)) {
		output("You are yet to play a game!");
		return;
	}
	if ($beg) {
		output("Beginner highscore: %d`n", $beg);
	}
	if ($int) {
		output("Intermediate highscore: %d`n", $int);
	}
	if ($exp) {
		output("Expert highscore: %d`n", $exp);
	}
}
?>