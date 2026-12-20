<?php
function minesweeper_run_enter (){
	output("`&As you enter the room, you are meet by a man in overalls.");
	output("`3\"`#Welcome to my parlour. Here, you can play the classical game Mine Sweeper.");
	output("We have three different sized areas with mines in them.`3\"");
	output("`&He points at to a  note one the wall.`n`n");
	output("On the note, you read:`n");
	rawoutput("<blockquote>");
	$types = array ("Beginner"=>array (10, 9, 9), "Intermediate"=>array (40, 16, 16), "Expert"=>array (90, 30, 16));
	foreach ($types as $type => $data) {
		output("%s area: %d mines in a %d by %d square`n", translate_inline($type), $data[0], $data[1], $data[2]);
	}
	rawoutput("</blockquote>");
	output("`3\"`#Oh, you also need JavaScript active in your browser or you'll get stuck and not be able to play.");
	output("And you wont be able to leave the game until you finish it.`3\"");
	addnav("Play Mine Sweeper");
	minesweeper_links();
	addnav("My highscores", "runmodule.php?module=minesweeper&op=myscores");
	addnav("Return");
	villagenav();
}
?>