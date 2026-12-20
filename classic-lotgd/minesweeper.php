<?php
function minesweeper_getmoduleinfo (){
	$info = array ("name"=>"Minesweeper", "download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1333", "author"=>"`%Simon Welsh", "version"=>"1.2.8", "description"=>"Allows users to play the classical game Mine Sweeper", "category"=>"Games", "prefs"=>array ("Mine Sweeper Highscores,title", "begin"=>"Beginner highscore,int|0", "inter"=>"Intermediate highscore,int|0", "exper"=>"Expert highscore,int|0", "current"=>"Currently playing,enum,0,None,1,beginner,2,intermediate,3,advance", "Mine Sweeper User Settings,title", "user_grid"=>"What tile set do you want to use?,enum,24,24x24,32,32x32 (default),44,44x44|32"), "settings"=>array ("Mine Sweeper settings,title", "ffcost"=>"Base amount of forest fights to play?,int|1", "highturn"=>"Get turns back if sets a new highscore?,bool|1", "reward"=>"Gold reward for succesfully finishing game (multiplied by the square root of safe squares),int|5", "mine"=>"What penality is occured if a mine is clicked?,enum,0,None,1,Lose on-hand gold,3,maim,2,die", "chance"=>"Percent chance of something punishment occuring?,range,1,100,1|15"));
	return $info;
}

function minesweeper_install (){
	debug("Installing module minesweeper.");
	module_addhook("village");
	module_addhook("footer-hof");
	return true;
}

function minesweeper_uninstall (){
	debug("Uninstalling module.");
	return true;
}

function minesweeper_dohook ($hookname, $args){
	switch ($hookname) {
		case "village":
			tlschema($args['schemas']['marketnav']);
			addnav($args['marketnav']);
			tlschema();
			addnav("Mine Sweeper Parlour", "runmodule.php?module=minesweeper&op=enter");
			break;
		case "footer-hof":
			addnav("Warrior Rankings - Mine Sweeper");
			addnav("Beginner", "runmodule.php?module=minesweeper&op=hof&type=b");
			addnav("Intermediate", "runmodule.php?module=minesweeper&op=hof&type=i");
			addnav("Expert", "runmodule.php?module=minesweeper&op=hof&type=e");
			break;
	}
	return $args;
}

function minesweeper_run (){
	if (httpget("op") != "hof") {
		page_header("Mine Sweeper Parlour");
	}
	require_once 'modules/minesweeper/func.php';
	require_once 'lib/villagenav.php';
	switch (httpget("op")) {
		case "enter":
			require_once 'modules/minesweeper/run/case_enter.php';
			minesweeper_run_enter();
			break;
		case "myscores":
			require_once 'modules/minesweeper/run/case_myscores.php';
			minesweeper_run_myscores();
			break;
		case "play":
			require_once 'modules/minesweeper/run/case_play.php';
			minesweeper_run_play();
			break;
		case "finsihedWon":
			require_once 'modules/minesweeper/run/case_finishedWon.php';
			minesweeper_run_finishedWon();
			break;
		case "finsihedLose":
			require_once 'modules/minesweeper/run/case_finishedLose.php';
			minesweeper_run_finishedLose();
			break;
		case "forceQuit":
			require_once 'modules/minesweeper/run/case_forceQuit.php';
			minesweeper_run_forceQuit();
			break;
		case "hof":
			require_once 'modules/minesweeper/run/case_hof.php';
			minesweeper_run_hof();
			break;
	}
	page_footer();
}
?>
