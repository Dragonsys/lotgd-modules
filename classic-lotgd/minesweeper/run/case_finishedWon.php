<?php
function minesweeper_run_finishedWon (){
	global $session;
	$data = $session['minesweeper'];
	unset($session['minesweeper']);
	if (! isset($data['endTime']) || ! get_module_pref("current") || ! $data['isFinished']) {
		clearoutput();
		page_header();
		page_footer();
		die("So, you tried cheating did you? Muahahahaha!");
	}
	set_module_pref("current",0);
	$totalTime = $data['endTime'] - $data['startTime'];
	output("`3\"`#So, you finished a game? Congratulations!");
	$highScore = get_module_pref($data['type']);
	$output = "`n`n`&";
	if ($totalTime < $highScore || $highScore == 0) {
		output("And you have a new highscore!");
		set_module_pref($data['type'], $totalTime);
		$highScore = $totalTime;
		if(get_module_setting("highturn")){
			$output .= translate_inline("As you have a new highscore, you feel the energy that you lost playing return.`n");
			$ffcost = get_module_setting("ffcost");
			$gain = $ffcost;
			if (substr($data['type'],0,1) == 'i') {
				$gain *= 2;
			}elseif (substr($data['type'],0,1) == 'e') {
				$gain *= 3;
			}
			debuglog("Received $gain turns for setting a new highscore in minesweeper");
			$session['user']['turns'] += $gain;
		}
	}
	$gold = get_module_setting("reward");
	if ($gold) {
		$amount = floor(sqrt($data['safeSquaresTotal'])) * $gold - $totalTime + $highScore;
		if ($amount < $gold) {
			$amount = $gold;
		}
		debuglog("received gold due to finsihing minesweeper", false, $session['user']['acctid'], "minesweeper-win", $amount);
		$session['user']['gold'] += $amount;
		$output .= sprintf_translate(array ("For finishing the game, you receive `^%d gold`&!", $amount));
	}
	output("Feel free to play again or to return to the village.`3\"`&");
	output_notl($output);
	addnav("Play Mine Sweeper");
	minesweeper_links();
	addnav("My highscores", "runmodule.php?module=minesweeper&op=myscores");
	addnav("Return");
	villagenav();
}
?>