<?php
	output("`c`b`&The Castle Nursery`0`b`c`n`n");
	output("`7The room is all set up for taking care of babies.  You see 4 cribs in this room.  One with a T, another with a C, another with a K, and finally another with an A on it.`n");
	if (get_module_pref('pqspecial')==1){
	output(" You also notice a full baby bottle sitting on a table.`n`n");
}else{
	output(" You also notice a empty baby bottle sitting on a table.`n`n");
}
if ($op3 == ""){
	if (get_module_pref('pqspecial')==1) addnav("Sample Baby Bottle","runmodule.php?module=lonnycastle&op=nursery&op2=bottle&op3=nonav");
	if (get_module_pref('searches')>0) addnav("Search \"T\" Crib","runmodule.php?module=lonnycastle&op=nursery&op2=searcht");
	if (get_module_pref('searches')>0) addnav("Search \"C\" Crib","runmodule.php?module=lonnycastle&op=nursery&op2=searchc");
	if (get_module_pref('searches')>0) addnav("Search \"K\" Crib","runmodule.php?module=lonnycastle&op=nursery&op2=searchk");
	if (get_module_pref('searches')>0) addnav("Search \"A\" Crib","runmodule.php?module=lonnycastle&op=nursery&op2=searcha");
	addnav("Search the Garbage","runmodule.php?module=lonnycastle&op=nursery&op2=garbage");
	modulehook("castlenursery",$texts);
	addnav("Great Hall","runmodule.php?module=lonnycastle");
}
if ($op2 == "garbage"){
	output("That wasn't the garbage!  It was a diaper pail!  Now you have poopy all over your hands!");
	$name = $session['user']['name'];
	addnews("%s`7 got poopy all over their hands in %s Castle Nursery!",$name,$town);
}
	if ($op2 == "searcht"){
		set_module_pref('searches',(get_module_pref('searches')-1));
		output("`2You search the Crib with a T on it and find ");
		if (e_rand(1,100) > 77){
		find();
	}else{
		output("`1nothing.`n");
	}
}
	if ($op2 == "searchc"){
		set_module_pref('searches',(get_module_pref('searches')-1));
		output("`2You search the Crib with a C on it and find ");
		if (e_rand(1,100) > 77){
		find();
	}else{
		output("`1nothing.`n");
	}
}
	if ($op2 == "searchk"){
		set_module_pref('searches',(get_module_pref('searches')-1));
		output("`2You search the Crib with a K on it and find ");
		if (e_rand(1,100) > 77){
		find();
	}else{
		output("`1nothing.`n");
	}
}
if ($op2 == "searcha"){
		set_module_pref('searches',(get_module_pref('searches')-1));
		output("`2You search the Crib with an A on it and find ");
		if (e_rand(1,100) > 77){
		find();
	}else{
		output("`1nothing.`n");
	}
}
if ($op2 == "bottle"){
	output("You grab the baby bottle and start sucking on it");
	set_module_pref('pqspecial',0);
	addnav("Continue","runmodule.php?module=lonnycastle&op=nursery&op2=bottle2&op3=nonav");
}
if ($op2 == "bottle2"){
	switch(e_rand(1,20)){
		case 1:
			output("You gag uncontrollably, that milk was rancid!`n");
			output("You don't feel so well....`n");
			$session['user']['hitpoints']*=.5;
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 2:
			output("You drink up, tastes good....`n");
			output("You turn around and see the town gossip looking at you.`n");
			output("Your heart sinks as you realize that she is going to tell everyone.`n");
			$session['user']['charm']-=1;
			$name = $session['user']['name'];
			addnews("%s`7 was caught drinking from a baby bottle in %s Castle!",$name,$town);
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 3:
			output("You drink up, as you do you feel a tingling sensation.`n");
			output("You feel stronger!`n");
			$session['user']['maxhitpoints']+=1;
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 4:
			output("You drink the milk, as you do you feel a tingling sensation.`n");
			output("You don't feel so well...`n");
			output("Your vision fades and everything goes dark.`n");
			$session['user']['hitpoints']=0;
			$name = $session['user']['name'];
			addnews("%s`7 was found dead in %s Castle Nursery!",$name,$town);
			addnav("Continue","shades.php");
			break;
		case 5:
			output("You drink all of the milk from the bottle.`n");
			output("It reminds you of your younger days.`n");
			output("You feel a little silly for dinking from a baby bottle.`n");
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 6:
			output("You drink up... The milk tastes funny.");
			output("You feel you bones get stronger from the calcium.`n");
			$session['user']['defense']+=1;
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 7:
			output("You get about half of the milk from the bottle...`n");
			output("at that point you start to feel strange.`n");
			output("You feel like an Intant!");
			$name = $session['user']['name'];
			addnews("%s`7 has earned the title of Infant for drinking from a baby bottle!",$name);
			$newtitle="Infant";
			require_once("lib/names.php");
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 8:
			output("You slam the milk down...`n");
			output("Hmmm.. tastes like milk.`n");
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 9:
			output("You slam the milk down...`n");
			output("Got Milk?  You crack a big milk mustache smile.`n");
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 10:
			output("You tilt your head back, sucking on that baby bottle like there is no tommorow.");
			output("As you are drinking you hear a noise and turn around to see a nanny standing there!`n");
			output("She slaps you upside the head and kicks you out of the nursery!`n");
			$session['user']['hitpoints']*=.9;
			addnav("Continue","runmodule.php?module=lonnycastle");
			break;
		case 11:
			output("You tilt your head back, sucking on that baby bottle like there is no tommorow.1n");
			output("As you are drinking you hear a noise and turn around to see a nanny standing there!`n");
			output("She grabs you and throws you over here shoulder and starts patting your back!`n");
			output("Buuuurrrrrpppppppp!   Ahh you feel much better!`n");
			output("She's gone as quick as she appeared.`n");
			$session['user']['hitpoints']*=1.1;
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 12:
			output("You slam the milk down...`n");
			output("Hmmm.. tastes like milk.`n");
			output("You feel good.");
			$session['user']['hitpoints']=$session['user']['maxhitpoints'];
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 13:
			output("You slam the milk down...`n");
			output("Got Milk?  You crack a big milk mustache smile.`n");
			output("You feel invigorated!");
			$session['user']['turns']+=1;
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 14:
			output("You chug the milk down.`n");
			output("Nothing Happens.`n");
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 15:
			output("You feel kind of silly drinking from a bottle.`n");
			output("You set it down and think better of drinking any more of it");
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 16:
		case 17:
		case 18:
		case 19:
			output("You get about half of the milk from the bottle...`n");
			output("at that point you start to feel strange.`n");
			output("You feel like a baby!");
			$name = $session['user']['name'];
			addnews("%s`7 has earned the title of Baby for drinking from a baby bottle!",$name);
			$newtitle="Baby";
			require_once("lib/names.php");
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			break;
		case 20:
			output("You suck all the milk from the bottle.`n");
			output("All that sucking gives you a headache.`n");
			$session['user']['hitpoints']-=1;
			if ($session['user']['hitpoints']<1){
				output("You died!");
				$name = $session['user']['name'];
				addnews("%s`7 was found dead in %s Castle Nursery!",$name,$town);
				addnav("Continue","shades.php");
			}else{
				addnav("Continue","runmodule.php?module=lonnycastle&op=nursery");
			}
			break;
}			
}
?>