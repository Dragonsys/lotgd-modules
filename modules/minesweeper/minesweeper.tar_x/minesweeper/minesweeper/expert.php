<?php
function minesweeper_expert (){
	// Board is 30 by 16 with 99 mines
	$width = 30;
	$height = 16;
	$mines = 99;
	$misc = minesweeper_stats($width, $height, $mines, "exper");
	minesweeper_table($width, $height, $misc['safeSquares']);
	global $session;
	$session['minesweeper'] = $misc;
	// Everything else is done with the magic of HTML_AJAX! (:
}
?>