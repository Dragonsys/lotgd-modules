<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
# v1.4 - Code fixes, debugging and minor edits by Robert Nov 2007
// A forest Special that i came up with, got alot of help from other modules.
function wishingwell_getmoduleinfo(){
	$info = array(
		"name"=>"Wishingwell",
		"version"=>"2.0.1",
		"author"=>"`@DaFish, `7updated by `2Robert`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/wishingwell/wishingwell.zip",
	);
	return $info;
}
function wishingwell_install(){
//	output("`^ Installing Wishing Well - A Forest Event `n`0");
	module_addeventhook("forest","return 100;");
	return true;
}

function wishingwell_uninstall(){
	output("`^ Un-installing Wishing Well - A Forest Event `n`0");
	return true;
}

function wishingwell_runevent($type){
	global $session;
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:wishingwell";
	$op = httpget('op');
	switch($op){
	case "search":
	case "":
		output("`n`3 While you are traveling in the forest you have spotted an old well, a well that is almost hidden from view. As you approach the well you can sense a magical aura surrounding it, you then realize that the well is a `^wishingwell`3!");
		output("`n`n Curious about this `^wishingwell `3you decide to take a closer look. In it you can see a slide that leads to the bottom of the well. ");
		output("`n`n Dare ye take a ride on the slide and make a wish? ");
		addnav(" Ride the slide ");
		addnav("(p) and wish for Power",$from."op=power");
		addnav("(s) and wish for Speed",$from."op=speed");
		addnav("(e) and wish for Experience",$from."op=experience");
		addnav("(w) and wish for Wealth",$from."op=wealth");
		addnav(" exit ");
		addnav("Leave the wishingwell alone",$from."op=leave");
		break;
	case "power":
		output("`n`3 You slide down the well screaming `^Powerrr...! ");
		$rand = e_rand(1,5);
		switch ($rand) {
		case 1:	case 2:	case 3:
			output("`n`n`3 As you hit the bottom of the slide you feel more powerful! ");
			$wishingwellbuffrounds = e_rand(15,25);
				$wishingwellbuff = array(
					"name"=>"`&Well Power",
					"rounds"=>$wishingwellbuffrounds,
					"wearoff"=>"`7The effects of the Well Power has faded.`0",
					"defmod"=>1.0,
					"atkmod"=>1.2,
					"roundmsg"=>"`7You feel powerful as an aura surrounds you!`0",
					"schema"=>"module-wishingwell"
				);
			apply_buff("Well Power",$wishingwellbuff);
			$session['user']['specialinc']="";
			break;
		case 4:	case 5:
			$loss = (int)round($session['user']['hitpoints'] * .7, 0);
			if ($loss > 0 && $session['user']['hitpoints'] > $loss) {
				output("`3 The slide has left you with a burned bottom! ");
				output("`n`n You `\$lost `^%s `6hitpoints!", $loss);
				$session['user']['hitpoints'] -= $loss;
			}else{
				output("It turns out to be one of those slides that don't work and you sit at the top waiting and waiting.");
				output("`n`n Oh well. ");
			}
			break;
		}
		$session['user']['specialinc']="";
		break;
	case "speed":
	output("`3You slide down the well screaming `^Speeeed...! ");
		$rand = e_rand(1,7);
		switch ($rand) {
		case 1:
			output("`n`b`3 You hit the bottom of the well unexpectedly! That was a super fast ride! ");
			output("`n`n`^ You have gained 2 turns! ");
			$session['user']['turns'] += 2;
			break;
		case 2:
			output("`n`n`3 You hit the bottom of the well unexpectedly! That was a fast ride! ");
			output("`n`n`^ You have gained 1 turn! ");
			$session['user']['turns'] += 1;
			break;
		case 3:
			output("`n`n`3 Too excited about the possible rewards you forgot about making your wish. ");
			output("`3 You hit the bottom of the well with a `^SPLASH! ");
			output("`^ You are all drenched! ");
			break;
		case 4:	case 5:
			output("`n`n`3 You had fun riding down the slide. ");
			output("`n`n`3 You now wish you could have another go! ");
			break;
		case 6:	case 7:
			output("`n`n`3 As you hit the bottom of the well, you realize that you can't get out of the well! ");
			if($session['user']['turns'] >= 1){
				output("`n`n`^ You lose 1 turn trying to get out of the well! ");
				$session['user']['turns'] -= 1;
			}
			break;
		}
		$session['user']['specialinc']="";
		break;
	case "experience":
	output("`n`3 You slide down the well screaming `^Experienceee...! ");
		$rand = e_rand(1,10);
		switch ($rand) {
			case 1:	case 2:	case 3:
				output("`n`n`3 You hit the bottom of the well only to be greeted by a pack of Rats!");
				output("`n`n`3 You dispatch them quickly and easily. ");
				$expgain = (int)round($session['user']['experience'] * .02, 0);
				if ($expgain < 10) $expgain = 10;
				$session['user']['experience'] += $expgain;
				output ("`n`n`6 You gain `^%s experience`6! ", $expgain);
				break;
			case 4:
				output("`n`n`3 You hit the bottom of the well only to be greeted by a mob of monsters! ");
				output("`n`n`3 You almost lost your life as you killed the last of the monsters! ");
				$expgain = (int)round($session['user']['experience'] * .05, 0);
				if ($expgain < 10) $expgain = 10;
				$session['user']['experience'] += $expgain;
				output ("`n`n`6 You gain `^%s experience`6! ", $expgain);
				$loss = (int)round($session['user']['hitpoints'] * .7, 0);
				if ($loss > 0 && $session['user']['hitpoints'] > $loss) {
					output("`n`n You `\$lose `^%s `6hitpoints!", $loss);
					$session['user']['hitpoints'] -= $loss;
				}
				break;
			case 5:
				output("`n`n`3 Too excited about the possible rewards you forgot about making your wish! ");
				output("`n`n You hit the bottom of the well with a `^SPLASH`3! ");
				output("`n`n`^ You are all drenched! ");
				break;
			case 6:	case 7:	case 8:	case 9:	case 10:
				output("`n`n`3 You hit the bottom of the well only to be attacked by a mob of monsters! ");
				output("`n`n`3 You were overwhelmed by the monsters! ");
				$loss = (int)round($session['user']['hitpoints'] * .7, 0);
					if ($loss > 0 && $session['user']['hitpoints'] > $loss) {
						output("`n`n You `\$lose `^%s `6hitpoints!", $loss);
						$session['user']['hitpoints'] -= $loss;
					}
				break;
		}
		$session['user']['specialinc']="";
		break;
	case "wealth":
		output("`n`3 You slide down the well screaming `^Wealtthh...! ");
		$rand = e_rand(1,6);
		switch ($rand) {
			case 1:	case 2:	case 3:
				output("`n`n`3 You hit the bottom of the well with a clank, the sound of Gold!");
				$rewardgold = $session['user']['level']*50;
				$session['user']['gold'] += $rewardgold;
				$rewardamt = e_rand(1,3);
				$session['user']['gems'] += $rewardamt;
				output("`n`n`3 You have gained`6 %s gold `3and`% %s gem`3.`n", $rewardgold, $rewardamt);
				debuglog(" got $rewardgold gold and $rewardamt gem from forest wishwell ");
				break;
			case 4:	case 5:
				output("`n`n`3 You hit the bottom of the well with hundreds of books around you. ");
				output("`n`n`3 Disappointed, you mutter to your self about this is not the wealth that you had in mind. ");
				break;
			case 6:
				output("`n`n`3 You hit the bottom of the well with nothing. ");
				output("`n`n`3 Greed never comes to any good ");
				break;
		}
		$session['user']['specialinc']="";
		break;
	case "leave":
		output("`n`n`3 You stare at the well for a few more moments trying to get the courage to explore it. Suddenly, the well emits a crimson glow that sends a cold chill down your spine.  At this point you have decided to stay on the main trail.`n`n  You quickly move away from the mysterious well.");
		$session['user']['specialinc']="";
		break;
	}
	output_notl("`0");
}

function wishingwell_run(){
}
