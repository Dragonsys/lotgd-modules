<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function mayndung_getmoduleinfo(){
	$info = array(
		"name"=>"Maynerd's Dungeon",
		"version"=>"1.0.1",
		"author"=>"Alan Thomson<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mayndung/mayndung.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Atom/",
	);
	return $info;
}

function mayndung_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function mayndung_uninstall(){
	return true;
}

function mayndung_dohook($hookname,$args){
	return $args;
}

function mayndung_runevent($type)
{
	global $session;
	// This event only shows up in the forest.
	$from = "forest.php?";
	$session['user']['specialinc'] = "";

	$op = httpget('op');
	if ($op == "" || $op == "search") {
	$session['user']['specialinc'] = "module:mayndung";
		output("`n`3While searching through the forest, you trip a wire - setting off a trap.");
		output("When you come to, you find yourself in a dark dungeon. A leather clad gimp capers in a corner while a dark figure warms a poker on a fire.`n`n");
		output("`3The figure turns and introduces himself as Dungeon Master Maynerd.");
		output("He welcomes you to his torture chamber and grins as he wheels up a tray of blades and pointy things.");
		output("He asks:`n`n");
		output("`3\"`7Now, will you lie still?. `3\"`n`n");

		addnav("Do you");
		addnav("Accept your fate?", $from . "op=1");
		addnav("Struggle?", $from . "op=2");
		// The original's "Fight?" choice (op=3) is dropped: its fights cannot run on Resurrection (see README).
		addnav("Lie back and enjoy it?", $from . "op=4");

		} if ($op == '1') {
		output("`7The weird dungeon dweller tortures you, but he allows you to live since you didn't fight him.`n");
		if ($session['user']['hitpoints'] >
					($session['user']['hitpoints']*.1))
				$session['user']['hitpoints'] =
					(int)round($session['user']['hitpoints']*.1,0);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints']=1;{
			output("Before you are freed, Maynerd gives you a potion.  You drink it up and ");
			switch(e_rand(1,10)){
				case 1:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .1;
				output("it restores 10% of your health.`n");
				break;
				case 2:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .2;
				output("it restores 20% of your health.`n");
				break;
				case 3:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .3;
				output("it restores 30% of your health.`n");
				break;
				case 4:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .4;
				output("it restores 40% of your health.`n");
				break;
				case 5:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .5;
				output("it restores 50% of your health.`n");
				break;
				case 6:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .6;
				output("it restores 60% of your health.`n");
				break;
				case 7:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .7;
				output("it restores 70% of your health.`n");
				break;
				case 8:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .8;
				output("it restores 80% of your health.`n");
				break;
				case 9:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'] * .9;
				output("it restores 90% of your health.`n");
				break;
				case 10:
				$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
				output("it restores all of your health.`n");
				break;
			}
			$session['user']['hitpoints'] = (int)round($session['user']['hitpoints']);
			}
			} if ($op == '2') {
			output("`7Your attempts to struggle simply annoy the strange figure and he doubles his efforts.`n`n");
			output("`%He steals your gold!`n");
			output("`%You lose most of your hitpoints!`n");
		if ($session['user']['hitpoints'] >
					($session['user']['hitpoints']*.1))
				$session['user']['hitpoints'] =
					(int)round($session['user']['hitpoints']*.1,0);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints']=1;
		$session['user']['gold'] = 0;
		// The original scanned every account here and counted those with no gold into an undefined $num that was
		// never used (a warning, fatal on Resurrection); removed.
			} if ($op == '4') {
		output("`3You settle in to enjoy a professional's work.");
		output("after an invigorating session, you are weak but happy. You arrange another meeting.`n`n");
		output("`%You lose a forest fight!`n");
			output("`%You lose most of your hitpoints!`n");
			if ($session['user']['turns']>0)
				$session['user']['turns']--;
			if ($session['user']['hitpoints'] >
					($session['user']['hitpoints']*.1))
				$session['user']['hitpoints'] =
					(int)round($session['user']['hitpoints']*.1,0);
			if ($session['user']['hitpoints'] < 1)
				$session['user']['hitpoints']=1;
		}

}
function mayndung_run(){
}
