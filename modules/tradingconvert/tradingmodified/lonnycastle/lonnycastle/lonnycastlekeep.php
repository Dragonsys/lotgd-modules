<?php
	output("`c`b`&The Keep`0`b`c`n`n");
	output("The castle Keep is the stronghold of the Castle, there's not much in here beyond some rusty old weapons and bugs.`n");
	$title=$session['user']['title'];
	if (strrpos($title,'`')===0) $title=substr_replace($title,"",0,2);
	if (get_module_pref('pqspecial') == 1 and $title <> "Posessed"){
		if ($op2 <> "weapon") output("There is a strange glow coming off of the weapons.`n");
		if ($op2 <> "weapon") addnav("Pick up a weapon","runmodule.php?module=lonnycastle&op=keep&op2=weapon");
	}
	if (get_module_pref('searches') > 0) addnav("Search the Keep","runmodule.php?module=lonnycastle&op=keep&op2=search");
	modulehook("castlekeep",$texts);
	addnav("Great Hall","runmodule.php?module=lonnycastle");
	if ($op2 == "search"){
		increment_module_pref('searches',-1);
		output("`7You search the Keep for a while and find ");
		if (e_rand(1,100) > 77){
			require_once("modules/lonnycastle/lonnycastle_func.php");
			lonnycastle_find();
		}else{
			output("`7nothing.`n");
		}
	}
	if ($op2 == "weapon"){
		set_module_pref('pqspecial',0);
		switch(e_rand(1,10)){
			case 1:
				output("You pick up a shield.`n");
				output("You sense the presence of a long gone warrior.`n");
				output("You feel a tingling sensation, You feel weaker!`n");
				output("The spirits have drained you!`n");
				$session['user']['defense']--;
				break;
			case 2:
				output("You pick up a sword.`n");
				output("You sense the presence of a long gone warrior.`n");
				output("You feel a tingling sensation, You feel weaker!`n");
				output("The spirits have drained you!`n");
				$session['user']['attack']--;
				break;
			case 3:
				output("You pick up a shield.`n");
				output("You sense the presence of a long gone warrior.`n");
				output("You feel a tingling sensation, You feel stronger!`n");
				$session['user']['defense']++;
				break;
			case 4:
				output("You pick up a sword.`n");
				output("You sense the presence of a long gone warrior.`n");
				output("You feel a tingling sensation, You feel stronger!`n");
				addnews("Tales are told of hauntings in %s Castle.",$town);
				$session['user']['attack']++;
				break;
			case 5:
				output("You pick up a sword.`n");
				output("You sense the presence of a long gone warrior.`n");
				output("You feel a strange sensation, You have been posessed by the spirit of a great warrior.`n");
				$name = $session['user']['name'];
				addnews("%s`7 has been given title of Posessed for being posessed!",$name);
				$session['user']['attack']+=2;
				$session['user']['defense']+=2;
				$newtitle="Posessed";
				require_once("lib/names.php");
				$newname = change_player_title($newtitle);
				$session['user']['title'] = $newtitle;
				$session['user']['name'] = $newname;
				output("You have been given the title 'Posessed' for being Posessed.`n");
				break;
			case 6:
			case 7:
			case 8:
			case 9:
			case 10:
				output("You pick up a sword.`n");
				output("Nothing Happens.`n");
				break;
	}
	output("The glow fades from the weapons.`n");
}
?>