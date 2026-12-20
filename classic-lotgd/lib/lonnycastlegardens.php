<?php
	output("`c`b`&The Castle Gardens`0`b`c`n`n");
	output("The castle gardens are beautiful, the flowers give of a pungent aroma.  There are hedges outlining the entire garden.");
	if (get_module_pref('pqspecial')==1){
	output(" You also notice a small Cherub Statue in the middle of the Gardens.`n");
}else{
	output(" You also notice the remains of a statue sitting in the middle of the Gardens.`n");
}
if ($op2 <> "smash"){
	addnav("Pick a flower","runmodule.php?module=lonnycastle&op=gardens&op2=pick");
	if (get_module_pref('pqspecial') == 1) addnav("Smash the Statue","runmodule.php?module=lonnycastle&op=gardens&op2=smash");
	addnav("Rest here","runmodule.php?module=lonnycastle&op=gardens&op2=rest");
	modulehook("castlegardens",$texts);
	addnav("Great Hall","runmodule.php?module=lonnycastle");
}
if ($op2 == "rest"){
	if ($session['user']['turns']>0){
	        output("`n`^Your rest leaves you completely healed!");
            $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
            $session['user']['turns']--;
        	output("`n`n`^Your rest cost's you a turn.");
}else{
	output("`n`^Your rest was nice!");
}
}
if ($op2 == "smash"){
	output("For some reason you are compelled to smash the Cherub statue.`n");
	set_module_pref('pqspecial',0);
	$weapon=$session['user']['weapon'];
	output("You take your %s and swing at it hard.`n",$weapon);
	switch(e_rand(1,10)){
		case 1:
		case 2:
			output("You smash the statue!`n");
			output("Inside it you find nothing!");
			addnav("Continue","runmodule.php?module=lonnycastle&op=gardens");
			break;
		case 3:
		case 4:
			output("You smash the statue!`n");
			$found=e_rand(1,500);
			output("Inside it you find %s gold!",$found);
			$session['user']['gold']+=$found;
			addnav("Continue","runmodule.php?module=lonnycastle&op=gardens");
			break;
		case 5:
			output("You miss!`n");
			output("Your momentum carrys you around and you loose your balance.`n");
			output("You fall down and get dirt all over yourself.`n");
			$session['user']['charm']-=1;
			addnav("Continue","runmodule.php?module=lonnycastle&op=gardens");
			break;
		case 6:
		case 7:
			output("You smash the statue!`n");
			output("The town gossip see's you!`n");
			output("You know she is going to tell everyone!`n");
			output("You earn the title of Vandal for your humiliation!`n");
			output("You feel like a baby!");
			$name = $session['user']['name'];
			addnews("%s`7 has earned the title of Vandal for smashing a statue in %s Castle!",$name,$town);
			$newtitle="Vandal";
			require_once("lib/names.php");
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			addnav("Continue","runmodule.php?module=lonnycastle&op=gardens");
			break;
		case 8:
			output("You smash the statue!`n");
			output("Inside it you find a Gem!");
			$session['user']['gems']+=1;
			addnav("Continue","runmodule.php?module=lonnycastle&op=gardens");
			break;
		case 9:
			output("You smash the statue!`n");
			output("The Castle gaurd catches you smashing the statue!`n");
			output("He slaps you upside the head and hauls you out to the street.`n");
			output("He gives you a toss and you land in a heap on Village.`n");
			$name = $session['user']['name'];
			addnews("%s`7 has been booted out of %s Castle for Smashing a Statue!",$name,$town);
			$session['user']['hitpoints']*=.5;
			addnav("Continue","village.php");
			break;
		case 10:
			output("Your %s just bounces off",$weapon);
			addnav("Continue","runmodule.php?module=lonnycastle&op=gardens");
			break;
	}
}
if ($op2 == "pick"){
	output("You pick a flower.`n`n");
	output("Ummmmm.... what do you think you are going to do with it?`n");
	output("You realize that you have no use for a flower.`n");
	}
?>