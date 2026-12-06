<?php
function minesweeper_run_finishedLose (){
	global $session;
	$data = $session['minesweeper'];
	unset($session['minesweeper']);
	if (! isset($data['endTime']) || ! get_module_pref("current") || ! $data['isDead']) {
		clearoutput();
		page_header();
		page_footer();
		die("So, you tried cheating did you? Muahahahaha!");
	}
	set_module_pref("current", 0);
	output("`3\"`#You lost.");
	if (e_rand(1, 100) > get_module_setting("chance")) {
		$old = get_module_setting("mine");
		set_module_setting("mine", 0);
	}
	
	switch (get_module_setting("mine")) {
		case 0: // None.
			output("Oh well, better luck next time. Would you like to try again?`3\"");
			addnav("Play Mine Sweeper");
			minesweeper_links();
			addnav("My highscores", "runmodule.php?module=minesweeper&op=myscores");
			if (isset($old)) {
				set_module_setting("mine", $old);
			}
			break;
		case 1: // Lose on-hand gold
			output("And you made a mess, which will cost `^%d gold`# to clean up. Would you like to try again?`3\"", $session['user']['gold']);
			debuglog("Lost {$session['user']['gold']} gold due to losing minesweeper");
			$session['user']['gold'] = 0;
			minesweeper_links();
			addnav("My highscores", "runmodule.php?module=minesweeper&op=myscores");
			break;
		case 2: // die. Muhahaha!
			global $output;
			$output = "";
			output("You are killed in the resulting explosion. You lose all gold on hand and are transported to the shades.");
			output("`n`nIf you don't appreciate dying, complain to your admin to decrease the punishment.");
			$session['user']['alive'] = $session['user']['gold'] = $session['user']['hitpoints'] = 0;
			debuglog("Lost {$session['user']['gold']} gold and was killed due to losing minesweeper");
			break;
		case 3: // maim
			global $output;
			$output = "";
			output("You are nearly killed in the resulting explosion. You lose all the gold you were carrying.");
			$session['user']['hitpoints'] = 1;
			debuglog("Lost {$session['user']['gold']} gold and was almost killed due to losing minesweeper");
			$session['user']['gold'] = 0;
			break;
	}
	addnav("Return");
	villagenav();
}
?>