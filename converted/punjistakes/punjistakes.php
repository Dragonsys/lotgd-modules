<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// mail ready
// addnews ready
function punjistakes_getmoduleinfo(){
	$info = array(
		"name"=>"Punji Stakes",
		"version"=>"2.0.1",
		"author"=>"Peter Corcoran<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/punjistakes/punjistakes.zip",
	);
	return $info;
}

function punjistakes_install(){
	// Travel events belong to the Cities module, which Resurrection does not have: this one never fires (harmless).
	module_addeventhook("travel", "return 100;");
	module_addeventhook("forest", "return 100;");
	return true;
}

function punjistakes_uninstall(){
	return true;
}

function punjistakes_dohook($hookname,$args){
	return $args;
}

function punjistakes_runevent($type,$link) {
	global $session;
	$from = $link;
	$op = httpget('op');
	$session['user']['specialinc'] = "module:punjistakes";
	$rand = e_rand(1, 6);
	if($rand == 1){
		output("`2As you travel though the forest you suddenly feel a sharp pain in the chest`n`n");
		output("As you look down you relise you have been trapped in an old Punji stake trap");
 		output("The pain is tearing your body apart!`n");
 		output("Soon, you are far too weak to stand, and as you draw your last breath you can hear faint laughter coming from the forest!`n");
 		output("`^You have died!`n");
 		output("All gold on hand has been lost!`n");
 		output("10% of your experience has been lost!`n");
 		output("You may continue playing again tomorrow.");
 		// The event's own death, as the bundled Glowing Stream's: the event ends here (1.1.2 left specialinc set
 		// because of the nav below), and the Daily News link takes the dead player on to the Shades.
 		$session['user']['specialinc'] = "";
 		$session['user']['alive']=false;
 		$session['user']['hitpoints']=0;
 		$session['user']['experience']=(int)round($session['user']['experience']*0.9);
 		$gold = $session['user']['gold'];
 		$session['user']['gold'] = 0;
 		addnav("Daily News","news.php");
 		addnews("%s was caught in an punji stake trap.",$session['user']['name']);
 		debuglog("lost $gold from the punji stakes.");
	}elseif($rand == 6){
		output("`2As you travel though the forest you suddenly notice a ton of sharp spikes in the ground.`n");
		output("`\$You slowly walk around them watching your step.`n`n");
		output("`\$When you reach the other side a small boy runs up and says, \"Boy was you lucky!\"");
	}else{
		output("`2As you travel though the forest you suddenly feel a sharp pain in the chest`n`n");
		output("As you look down you relise you have been trapped in an old Punji stake trap");
		$hp = (int)$session['user']['hitpoints'];
		$amt = e_rand(1, max(1, $hp));
		// The stakes miss the heart: the player keeps at least 1 hitpoint (1.1.2 could leave them alive at 0).
		if ($amt >= $hp) $amt = max(0,$hp-1);
		output("`n`%Luckly it misses your heart and other important parts of your body.`n");
		output("`\$You lose ".$amt." hitpoints.");
		$session['user']['hitpoints']=$session['user']['hitpoints']-$amt;
	}
}

function punjistakes_run(){
}
