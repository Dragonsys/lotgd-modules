<?php
function minesweeper_beginner (){
	// Board is 9 by 9 with 10 mines
	$width = $height = 9;
	$mines = 10;
	$misc = minesweeper_stats($width, $height, $mines, "begin");
	minesweeper_table($width, $height, $misc['safeSquares']);
	global $session;
	$session['minesweeper'] = $misc;
	// Everything else is done with the magic of HTML_AJAX! (:
}
?>