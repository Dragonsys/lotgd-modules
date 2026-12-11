<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Nach einer Idee von Todesengel Tatiascha
Umgesetzt von Sir Arvex; © 2005
Erstmalig auf Anagromataf.de erschienen
Bugs und Fehler an arvex@anagromataf.de
*/
function mysticsea_getmoduleinfo(){
	$info = array(
		"name"=>"Mystic Lake",
		"author"=>"`)Arvex`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mysticsea/mysticsea.zip",
	);
	return $info;
}

function mysticsea_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}
function mysticsea_uninstall(){
	return true;
}

function mysticsea_runevent($type){
	global $session;
	require_once("lib/http.php");
	require_once('lib/e_rand.php');
	$op = httpget('op');

	$session['user']['specialinc'] = "module:mysticsea";
	$from = "forest.php?";

	page_header("The Mystic Lake");

	switch ($op) {
		case "":
		output("`cThe Mystic Lake`c`n`n");
		output("`#As you wander through the forest, the trees suddenly thin out.");
		output("Out of nowhere, a small mystic lake appears before you.`n");
		output("Huge weeping willows stand on its shore, its silver surface is as smooth as a mirror, and wisps of mist drift across the water.");
		output("A strange mood takes hold of you; the lake draws you in as if by magic`n`n");
		output("`&What will you do?");
		addnav("The Lake");
		addnav("Go for a swim", $from."op=schwimm");
		addnav("Skip a stone", $from."op=stein");
		addnav("Look at the weeping willows", $from."op=trauer");
		addnav("Better not", $from."op=nichts");
		break;
	}

	if ($op=="schwimm"){
		mysticsea_swim();
	}
	if ($op=="stein"){
		mysticsea_stone();
	}
	if ($op=="trauer"){
		mysticsea_willows();
	}
	if ($op=="nichts"){
		mysticsea_nothing();
	}
}

// Formerly modules/arvex/mysticsea/mysticsea_schwimm.php
function mysticsea_swim(){
	global $session;
	switch(e_rand(1,10)){
		case 1:
		case 2:
		case 3:
		case 4:
		case 5:
		case 6:
		output("`c`b`#You went for a swim`b`c`n`n");
		output("`#You step out of your clothes and wade carefully into the cold water.");
		output("After swimming a few laps, you feel refreshed.`n`n");
		output("`3You receive `42 `3charm points.");
		$session['user']['charm']+=2;
		$session['user']['specialinc']="";
		break;
		case 7:
		output("`c`b`#You went for a swim`b`c`n`n");
		output("`#You step out of your clothes and wade carefully into the cold water.");
		output("After a few strokes, you bravely dive down to the bottom of the lake.`n`n");
		output("`3You find `4a `3gem in the mud.");
		$session['user']['gems']++;
		$session['user']['specialinc']="";
		break;
		case 8:
		case 9:
		case 10:
		output("`c`b`#You went for a swim`b`c`n`n");
		output("`#You step out of your clothes and wade carefully into the cold water.");
		output("You swim out to the middle of the lake when you get a cramp, and you can no longer reach the safety of the shore.`n");
		output("`\$You drown.`n`n");
		output("`4You lose 5% of your experience.");
		$session['user']['turns']=0;
		$session['user']['hitpoints']=0;
		$session['user']['alive']=false;
		$session['user']['experience']=max(0, (int)round($session['user']['experience']*0.95));
		$session['user']['specialinc']="";
		addnav("Daily News","news.php");
		addnews("%s `\$was found dead on the shore of the enchanted lake. `n`#Those who cannot swim should really stay on dry land.",$session['user']['name']);
		break;
	}
}

// Formerly modules/arvex/mysticsea/mysticsea_stein.php
function mysticsea_stone(){
	global $session;
	switch(e_rand(1,10)){
		case 1:
		case 2:
		case 3:
		case 4:
		case 5:
		output("`c`b`#You skip a stone`b`c`n`n");
		output("`^You pick up one of the flat stones scattered along the shore and try to skip it across the water.");
		output("The stone skips twice.`n`n");
		output("`3You receive `4one `3forest fight.");
		$session['user']['turns']++;
		$session['user']['specialinc']="";
		break;
		case 6:
		output("`c`b`#You skip a stone`b`c`n`n");
		output("`^You pick up one of the flat stones scattered along the shore and try to skip it across the water.");
		output("The stone skips 5 times.`n`n");
		if ($session['user']['experience']<=100) {
			output("`6You receive `445 `6experience points.");
			$session['user']['experience']+=45;
			$session['user']['specialinc']="";
		}
		elseif ($session['user']['experience']>100){
		output("`6You receive `4%s `6experience points.",(int)round($session['user']['experience']*0.05));
		$session['user']['experience']=(int)round($session['user']['experience']*1.05);
		$session['user']['specialinc']="";
		}
		break;
		case 7:
		case 8:
		case 9:
		case 10:
		output("`c`b`#You skip a stone`b`c`n`n");
		output("`^You pick up one of the flat stones scattered along the shore and try to skip it across the water.");
		output("You fail miserably; the stone sinks into the water with a loud splash.`n`n");
		if ($session['user']['turns']<=0) {
			output("`6You feel truly depressed ... and listen for hours to the echo of the loud splash");
			$session['user']['specialinc']="";
		}
		elseif ($session['user']['turns']>=1) {
		output("`6You feel truly depressed ... and `4lose `6a forest fight.");
		$session['user']['turns']--;
		$session['user']['specialinc']="";
		break;
		}
	}
}

// Formerly modules/arvex/mysticsea/mysticsea_trauer.php
function mysticsea_willows(){
	global $session;
	switch(e_rand(1,10)){
		case 1:
		case 2:
		case 3:
		case 4:
		case 5:
		output("`c`b`#You look at the weeping willows`b`c`n`n");
		output("`@You carefully approach the weeping willows, but apparently not carefully enough.");
		output("One of the branches suddenly lashes out and strikes you right in the face.`n`n");
		if ($session['user']['hitpoints']<=10) {
			output("`6The blow hits you right in the face ... which doesn't exactly make you prettier.");
			$session['user']['charm']=max(0, $session['user']['charm']-2);
			$session['user']['specialinc']="";
		}
		elseif ($session['user']['hitpoints']>=11) {
		output("`2The blow hits you very, very hard in the face ... and you `4lose `2almost all your hitpoints.");
		$session['user']['hitpoints']=1;
		$session['user']['specialinc']="";
		}
		break;
		case 6:
		case 7:
		case 8:
		case 9:
		output("`c`b`#You look at the weeping willows`b`c`n`n");
		output("`@You step through the low-hanging branches of the willows and take a closer look at the trunk.`n`n");
		if ($session['user']['gold']<=75) {
			$found = (int)round($session['user']['level']*75);
			output("`2In a small hollow you find `4%s `2ducats.",$found);
			$session['user']['gold']+=$found;
			$session['user']['specialinc']="";
		}
		elseif ($session['user']['gold']>75) {
		// The text has always said a quarter of your gold; the original added 1.25 times it.
		$found = (int)round($session['user']['gold']*0.25);
		output("`2In a small hollow you find `4%s `2ducats.",$found);
		$session['user']['gold']+=$found;
		$session['user']['specialinc']="";
		}
		break;
		case 10:
		output("`c`b`#You look at the weeping willows`b`c`n`n");
		output("`@You push aside the low-hanging branches of the willow when you see something sparkle in the grass on the ground.`n`n");
		output("`2You find `4a `2gem.");
		$session['user']['gems']++;
		$session['user']['specialinc']="";
		break;
	}
}

// Formerly modules/arvex/mysticsea/mysticsea_nichts.php
function mysticsea_nothing(){
	global $session;
	output("`n`&You would rather resist the mystic pull of the lake; somehow it gives you the creeps. You quickly make your way back into the forest.");
	$session['user']['specialinc']="";
}

function mysticsea_run(){
}
