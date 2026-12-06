<?php
session_start();
ob_start("ob_gzhandler");
$session = & $_SESSION['session'];
$zero = false;
$data = &$session['minesweeper'];

if (isset($_GET['safeLeft'])) {
	$texts = &$data['translatedTexts'];
	if (isset($data['endTime']) || ! isset($data['safeSquares']) || ! $data['safeSquares']) {
		if (isset($data['isFinished']) && $data['isFinished']) {
			echo $texts['winText'];
			echo "<br />\n";
			printf($texts['returnParlour'],"<a href=\"runmodule.php?module=minesweeper&op=finsihedWon\">","</a>");
		} elseif (isset($data['isDead']) && $data['isDead']) {
			echo $texts['loseText'];
			echo "<br />\n";
			printf($texts['returnParlour'],"<a href=\"runmodule.php?module=minesweeper&op=finsihedLose\">","</a>");
		}
		echo "<br />\n";
		printf($texts['escapeText'], "<a href='runmodule.php?module=minesweeper&op=forceQuit'>", "</a>");
	} else {
		printf($texts['squaresLeft'], $data['safeSquares']);
	}
}elseif (isset($_GET['x']) && isset($_GET['y'])){
	$x = $_GET['x'];
	$y = $_GET['y'];
	if($x+1>$data['width'] || $y+1>$data['height']){
		die("<!-- Muhahahaha! -->");
	}
	// We need constants now
	require_once 'func.php';
	minesweeper_image_constants($data['gridSize']);
	// Have we already finished?
	if (isset($data['endTime']) && !isset($_GET['force'])) {
		die("<img src='" . MINE_HIDE . "' />");
	}
	// O.k. $x and $y are in the grid. Are they a mine?
	$check = "$x:$y";
	if (in_array($check,$data['mineLocations'])) {
		// uh oh! We died!
		$data['isDead'] = 1;
		$data['endTime'] = mktime();
		echo "<img style='border: 0' src='".MINE_MINE."' />";
		$session['allowednavs']['runmodule.php?module=minesweeper&op=finsihed']=1;
	}elseif (isset($data['clickSquares'][$check])){
		die("<img style='border: 0' src='" . constant("MINE_".$data['clickSquares'][$check]) ."' />");
	}else {
		// not a mine. And we've clicked it now
		$data['clickSquares'][$check] = 0;
		// Lots of checks time!
		$checks = array();
		// Left side
		if ($x > 0 && $y > 0 && $y < ($data['height']-1)) {
			$checks[] = ($x-1) . ":" . ($y+1);
			$checks[] = ($x-1) . ":" . ($y);
			$checks[] = ($x-1) . ":" . ($y-1);
		}elseif($y == 0 && $x > 0){
			$checks[] = ($x-1) . ":" . ($y+1);
			$checks[] = ($x-1) . ":" . ($y);
		}elseif ($y == ($data['height']-1) && $x > 0){
			$checks[] = ($x-1) . ":" . ($y);
			$checks[] = ($x-1) . ":" . ($y-1);
		}
		// Middle
		if ($y > 0 && $y < ($data['height']-1)) {
			$checks[] = ($x) . ":" . ($y+1);
			$checks[] = ($x) . ":" . ($y-1);
		}elseif ($y == 0){
			$checks[] = ($x) . ":" . ($y+1);
		}elseif ($y == ($data['height']-1)){
			$checks[] = ($x) . ":" . ($y-1);
		}
		// Right
		if ($x < ($data['width']-1) && $y > 0 && $y < ($data['height']-1)) {
			$checks[] = ($x+1) . ":" . ($y+1);
			$checks[] = ($x+1) . ":" . ($y);
			$checks[] = ($x+1) . ":" . ($y-1);
		}elseif($y == 0 && $x < ($data['width']-1)){
			$checks[] = ($x+1) . ":" . ($y+1);
			$checks[] = ($x+1) . ":" . ($y);
		}elseif ($y == ($data['height']-1) && $x < ($data['width']-1)){
			$checks[] = ($x+1) . ":" . ($y);
			$checks[] = ($x+1) . ":" . ($y-1);
		}
		foreach ($checks as $check2) {
			if (in_array($check2,$data['mineLocations'])){
				$data['clickSquares'][$check]++;
			}
		}
		echo "<img style='border: 0' src='".constant("MINE_".$data['clickSquares'][$check])."' />";
		$data['safeSquares']--;
		if(!$data['safeSquares']){
			$data['isFinished'] = 1;
			$data['endTime'] = mktime();
		}
		if($data['clickSquares'][$check] == 0){
			$zero = true;
		}
	}
	
	if (!(isset($data['safeSquares']) && isset($data['mineLocations']))) {
		die("<!-- Muhahahaha! -->");
	}
	
	if($zero){
		echo '<script language="JavaScript" type="text/javascript">';
		foreach ($checks as $check2) {
			if(isset($data['clickSquares'][$check2])) continue;
			$cords = split(":",$check2);
			$x = $cords[0];
			$y = $cords[1];
			echo "\nHTML_AJAX.replace('{$x}:{$y}','modules/minesweeper/check-mine.php?x=" . $x . "&y=" . $y . "&force');";
		}
		echo "\nHTML_AJAX.replace('minesLeft','modules/minesweeper/check-mine.php?safeLeft&force');\n";
		echo '</script>';
	}
}
?>