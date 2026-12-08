<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// Based on chinese fairy tale

function earscoop_getmoduleinfo(){
	$info = array(
	"name"=>"Ear Scoop",
	"version"=>"2.0.1",
	"author"=>"`6Harry B and Kenny Chu`0<br>Converted by Eric Baugh",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/earscoop/earscoop.zip",
	);
	return $info;
}

function earscoop_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function earscoop_uninstall(){
	return true;
}

function earscoop_dohook($hookname,$args){
	return $args;
}

function earscoop_runevent($type){
	global $session;
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:earscoop";

	$op = httpget('op');
	if ($op=="" || $op=="search"){
		output("`n`2 You encounter an old woman who is tattered and obviously poor.");
		output("\"`^Give me 10 gems for my only belonging, a silver ear scoop`2\" she asks.");
		output("`n`n What are you going to do?");
		addnav("Give her 10 gems", $from."op=give");
		addnav("Give her nothng", $from."op=dont");
	}elseif ($op=="give"){
		$session['user']['specialinc'] = "";
		if ($session['user']['gems']>10){
			output("`n`2You give the old woman 10 of your hard-earned gems.");
			output("She looks at it, and maybe for the first time in many years she smiles with delight. ");
			output("Sad that she has to sell her only possession for money to eat, she hands you her silver ear scoop.`n");
			output("You discover that ...`n`n`^");
			$session['user']['gems']-=10;
			debuglog("gave 10 gems to an old woman");
			switch(e_rand(1,5)){
			case 1: case 2: case 3:
				output("Your kindness grants you 250 extra forest fights!");
				$session['user']['turns']+=250;
				break;
			case 4: case 5:
				output("You were able to sell the Silver Ear Scoop in town for  `% Fifteen `^ gems!");
				$session['user']['gems']+=15;
				debuglog("sold silver ear scoop and got 15 gems");
				break;
			}
		}else{
			output("`n`2 You promise to buy the silver ear scoop but find yourself a little short of gems.");
			output("The old woman nods her head as she understands poverty all too well.`n`n");
			output("She asks that you please escort her back to her shack in the woods.");
			output("Feeling guilty, you agree and lose time for a forest fight.");
			$session['user']['turns'] = max(0, $session['user']['turns'] - 1);
		}
		output("`0");
	}else{
		output("`n`n`2 Being greedy and have no concern for the poor, you walk away feeling less charming.`0");
		$session['user']['charm'] = max(0, $session['user']['charm'] - 1);
		$session['user']['specialinc'] = "";
	}
}

function earscoop_run(){
}
