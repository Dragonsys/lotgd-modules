<?php
function minesweeper_intermediate (){
	// Board is 16 by 16 with 40 mines
	$width = $height = 16;
	$mines = 40;
	$misc = minesweeper_stats($width, $height, $mines, "inter");
	minesweeper_table($width, $height, $misc['safeSquares']);
	global $session;
	$session['minesweeper'] = $misc;
	// Everything else is done with the magic of HTML_AJAX! (:
}
?>