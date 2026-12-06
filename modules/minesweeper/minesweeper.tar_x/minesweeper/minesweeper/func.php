<?php
function minesweeper_table ($width, $height, $totalSafe){
	rawoutput("<table border=0 cellpadding=0 cellspacing=0>\n");
	for ($i = 0; $i < $height; ++ $i) {
		rawoutput("<tr>");
		for ($j = 0; $j < $width; ++ $j) {
			rawoutput("<td id='{$j}:{$i}'>");
			rawoutput("<a href=\"javascript:void();\" onClick=\"HTML_AJAX.replace('{$j}:{$i}','modules/minesweeper/check-mine.php?x=" . $j . "&amp;y=" . $i . "'); HTML_AJAX.replace('minesLeft','modules/minesweeper/check-mine.php?safeLeft');\">");
			rawoutput("<img style='border: 0' src='" . MINE_HIDE . "' /></a></td>");
		}
		rawoutput("</tr>");
	}
	rawoutput("</table>");
	rawoutput("<div id='minesLeft'>");
	output("Safe squares left: %d", $totalSafe);
	rawoutput("</div>");
}

function minesweeper_mines ($width, $height, $totalMines){
	$mines = array ();
	for (; count($mines) < $totalMines;) {
		$mines[(e_rand(1, $width) - 1) . ":" . (e_rand(1, $height) - 1)] = true;
	}
	$return = array();
	$mines = array_keys($mines);
	foreach ($mines as $mine) {
		$return[] = $mine;
	}
	
	return $return;
}

function minesweeper_stats ($width, $height, $mines, $type){
	$return = array ();
	$return['width'] = $width;
	$return['height'] = $height;
	$return['totalMines'] = $mines;
	$return['isFinished'] = false;
	$return['isDead'] = false;
	$return['mineLocations'] = minesweeper_mines($width, $height, $mines);
	$return['totalSquares'] = $width * $height;
	$return['safeSquares'] = $return['totalSquares'] - count($return['mineLocations']);
	$return['safeSquaresTotal'] = $return['safeSquares'];
	$return['startTime'] = mktime();
	$return['type'] = $type;
	$return['clickSquares'] = array ();
	$return['gridSize'] = minesweeper_image_constants();
	$return['translatedTexts'] = array ("squaresLeft"=>translate_inline("Safe squares left: %d"), "returnParlour"=>translate_inline("%sReturn to the parlour%s"), "winText"=>translate_inline("Congratulations! You have won!"), "loseText"=>translate_inline("You have died. Better luck next time."), "escapeText"=>translate_inline("If you get stuck in a badnav, please click this %slink%s.") . " " . translate_inline("If you try using the link to cheat, you will get stuck in a horrible badnav loop. You have been warned."));
	return $return;
}

function minesweeper_links (){
	addnav("Play Mine Sweeper");
	global $session;
	$ffcost = get_module_setting("ffcost");
	if ($session['user']['turns'] >= $ffcost) {
		if (function_exists("addnav_notl")) {
			$func = "addnav_notl";
		} else {
			$func = "addnav";
		}
		$func(array ("%s (%d %s)", translate_inline("Beginner"), $ffcost, translate_inline($ffcost == 1 ? "turn" : "turns")), "runmodule.php?module=minesweeper&op=play&type=b");
		if ($session['user']['turns'] >= $ffcost * 2) {
			$func(array ("%s (%d %s)", translate_inline("Intermediate"), $ffcost * 2, translate_inline(($ffcost * 2) == 1 ? "turn" : "turns")), "runmodule.php?module=minesweeper&op=play&type=i");
			if ($session['user']['turns'] >= $ffcost * 3) {
				$func(array ("%s (%d %s)", translate_inline("Expert"), $ffcost * 3, translate_inline(($ffcost == 1 * 3) ? "turn" : "turns")), "runmodule.php?module=minesweeper&op=play&type=e");
			}
		}
	} else {
		output("`n`n`\$You are too tired to play today. Maybe tomorrow?");
	}
}

function minesweeper_image_constants ($grid = false){
	if ($grid === false) {
		$grid = get_module_pref("user_grid");
	}
	
	define("MINE_HIDE", "modules/minesweeper/images/" . $grid . "/unrevealed.png");
	for ($i = 0; $i <= 8; ++ $i) {
		define("MINE_" . $i, "modules/minesweeper/images/" . $grid . "/mines_" . $i . ".png");
	}
	define("MINE_MINE", "modules/minesweeper/images/" . $grid . "/mine.png");
	
	return $grid;
}
?>