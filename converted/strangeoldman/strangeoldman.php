<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function strangeoldman_getmoduleinfo(){
	$info = array(
		"name"=>"Strange Old Man in the Forest",
		"version"=>"2.0.1",
		"author"=>"Christian Rutsch, Christoph Meyer, Thomas Kramer<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/strangeoldman/strangeoldman.zip",
	);
	return $info;
}

function strangeoldman_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function strangeoldman_uninstall(){
	return true;
}

function strangeoldman_dohook($hookname,$args){
	return $args;
}

function strangeoldman_runevent($type) {
	global $session;
	$op = httpget('op');

	if ($op == "") {
		switch(e_rand(1,3)){
			case 1:
				if ($session['user']['charm']>0){
					output("`^An old man whacks you with an ugly stick, cackles and runs off!`n`nYou `%lose one`^ charm point!`0");
					$session['user']['charm']--;
				}else{
				  output("`^An old man hits you with an ugly stick and gasps for breath as the stick `%loses a charm point`^.  You're even uglier than this ugly stick!`0");
				}
				break;
			case 2:
				output("`^An old man whacks you with a pretty stick, cackles and runs off!`n`nYou `%gain one`^ charm point!`0");
				$session['user']['charm']++;
				break;
			case 3:
				if ($op == "") {
				  output("`@You come across a strange old man!`n`n\"`#I've lost my way.`@\" he says. \"`#Can you take me back to the village?`@\"`n`n");
					output("You know that you will lose one forest fight for today if you take this old man to the village. Will you help him?");
					addnav("Walk him to the village","forest.php?op=walk");
					addnav("Leave him be","forest.php?op=return");
					$session['user']['specialinc'] = "module:strangeoldman";
				}
				break;
		}
	} else if ($op == "walk") {
		// turns is unsigned: a player with no forest fights left pays nothing (1.1.2's MySQL stored 0 too).
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
		if (e_rand(0,1) == 0) {
			output("`@You take the time to walk him back to the village.`n`nIn return he whacks you with his pretty stick and you gain `%one charm point`@!");
			$session['user']['charm']++;
		} else {
			output("`@You take the time to walk him back to the village.`n`nAs a thank-you he gives you `%a gem`@!");
			$session['user']['gems']++;
			debuglog("got 1 gem for walking old man to village");
		}
		$session['user']['specialinc']="";
	} else if ($op == "return") {
		output("`@You explain to the old fellow that you're far too busy to help him.`n`nNo big deal, he should be able to find his way back ");
		output("to the village on his own. After all, he made it all the way here from the village, didn't he? A wolf howls in the distance to your left, and a few seconds later ");
		output("another wolf answers, much closer, from your right. Yep, the man should be perfectly safe.");
		$session['user']['specialinc']="";
	}
}
