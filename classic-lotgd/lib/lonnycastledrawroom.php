<?php
	output("`c`b`&The Castle Drawing Room`0`b`c`n`n");
	output("You see a nice fireplace, a number of comfortable chairs, a couch, and a beautifully carved coffee table.`n");
if ($op2 == ""){	
	addnav("Rest here","runmodule.php?module=lonnycastle&op=drawroom&op2=rest");
	if (get_module_pref('searches') > 0) addnav("Check the Garbage","runmodule.php?module=lonnycastle&op=drawroom&op2=garbage");
if (get_module_pref('pqspecial') == 1 and e_rand(1,100) > 89){
	output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
	output("The hair on your arms stands up, you are getting goose bumps.`n");
	output("There is a spirit here... you can feel it!`n");
	addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=drawroom&op2=spirit");
}
	addnav("Great Hall","runmodule.php?module=lonnycastle");
	addcommentary();
	viewcommentary($town."drawroom","Chat here",20,"says");
}
modulehook("castledrawroom",$texts);
if ($op2 == "spirit"){
		output("You call out to the spirit.`n");
		set_module_pref('pqspecial',0);
		$deadnav=0;
		switch(e_rand(1,10)){
			case 1:
				output("Nothing happens, the feeling passes, you no longer feel the cold air.");
				break;
			case 2:
				output("You see a strange haze start to take shape.`n");
				output("It is the spirit of a young woman.`n");
				output("She has a beautiful face and floats toward you with a grace you have never`n");
				output("before in your life encountered.  She draws very near to you until she is`n");
				output("floating just inches in front of your face.`n");
				output("In an instant her face changes to grotesque flesh hanging from exposed`n");
				output("bone.  Her clothes now appear tattered and rotted.  Before you can run or scream`n");
				output("the world starts to fade away!`n");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the drawing room of %s Castle, with a look of fear frozen on their face!",$name,$town);
				$session['user']['hitpoints']=0;
				$session['user']['alive']=0;
				if (is_module_active("morgue")){
					$diedhow = translate_inline(" - Scared to death in ");
					$diedhow .= $session['user']['location'];
					$diedhow .= translate_inline(" castle.");
					set_module_pref("died",$diedhow,"morgue");
					set_module_pref("killdate",date("Y-m-D h:m:s"),"morgue");
				}
				$deadnav=1;
				break;
			case 3:
			case 4:
				output("You see a strange haze start to take shape.`n");
				output("It's just a green blob that looks like it has 2 arms coming out each side.`n");
				output("Before you know what is happening it is on you.  It eats the jerky you have`n");
				output("in your pouch and leaves you covered in SLIME.`n");
				output("You have met the ghost they call slimer!`n");
				$name=$session['user']['name'];
				addnews("%s `7was slimed by a ghost in %s Castle!",$name,$town);
				output("You are just plain gross with all that slime on you!");
				$session['user']['charm']--;
				break;
			case 5:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a little old woman.`n");
				output("She tells you of her life here as a servant to her master.`n");
				output("She lived her entire life in this castle in service to long`n");
				output("gone aristocrats.  She tells you of many a happy spent here.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("You feel energized by the story.");
				output("You have been affected by the old woman's story, you are ready to do more`n");
				output("today than you did before.`n");
				$session['user']['turns']+=2;
				break;
			case 6:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a beautiful woman.`n");
				output("She tells you of her childs death, how he played with weapons`n");
				output("that he was not supposed to touch, and how he fell on a sword.`n");
				output("How she cried as he lay there fading from the earth.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("The story makes you sad, and as you sit on the floor crying you`n");
				output("miss one of your turns.`n");
				$session['user']['turns']--;
				if ($session['user']['turns'] < 0) $session['user']['turns'] = 0;
				break;
			case 7:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of an old warrior.`n");
				output("He wields a rusty sword, his clothes are in rags, and his armor is scarred.`n");
				output("He tells you of battles from long ago, of great feats of heroism, and of his`n");
				output("own demise.  He died defending this castle from invaders from another`n");
				output("kingdom.  And because of him you are free today.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear his faded voice as the haze completely disappers.`n");
				output("\"You will be remembered as a great warrior too my child........\"`n");
				output("Something has changed within you.  You feel your life fading away.");
				$session['user']['hitpoints']=0;
				$session['user']['alive']=0;
				if (is_module_active("morgue")){
					$diedhow = translate_inline(" - Killed by the spirit of an old warrior in ");
					$diedhow .= $session['user']['location'];
					$diedhow .= translate_inline(" castle.");
					set_module_pref("died",$diedhow,"morgue");
					set_module_pref("killdate",date("Y-m-D h:m:s"),"morgue");
				}
				$deadnav=1;
				break;
			case 8:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of an old warrior.`n");
				output("He wields a rusty sword, his clothes are in rags, and his armor is scarred.`n");
				output("He tells you of battles from long ago, of great feats of heroism, and of his`n");
				output("own demise.  He died defending this castle from invaders from another`n");
				output("kingdom.  And because of him you are free today.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear his faded voice as the haze completely disappers.`n");
				output("\"You will be a great warrior too my child........\"`n");
				output("Something has changed within you.");
				$session['user']['attack']++;
				$session['user']['defense']++;
				break;
			case 9:
			case 10:
				output("Nothing happens, the feeling passes, you no longer feel the cold air.");
				break;
		}
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=drawroom");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
if ($op2 == "rest"){
	if ($session['user']['turns']>0){
	        output("`n`^Your rest leaves you completely healed!");
            $session['user']['hitpoints'] = $session['user']['maxhitpoints'];
            $session['user']['turns']--;
        	output("`n`n`^Your rest cost's you a forest fight.");
}else{
	output("`n`^Your rest was nice!");
}
	if (get_module_pref('searches') > 0) addnav("Check the Garbage","runmodule.php?module=lonnycastle&op=drawroom&op2=garbage");
	addnav("Great Hall","runmodule.php?module=lonnycastle");	
}
if ($op2 == "garbage"){
	if (e_rand(1,100) > 90){
		output("`4The town gossip see's you digging through the garbage!`n");
		output("`4Now everyone is going to know!`n");
		output("`4You loose 1 Charm!`n");
		$session['user']['charm']-=1;
		$name = $session['user']['name'];
		addnews("%s`7 was caught going through the garbage in %s Castle!",$name,$town);
	}
	output("`7You dig through the garbage and find ");
	set_module_pref('searches',(get_module_pref('searches')-1));
	if (e_rand(1,100) > 74){
		find();
		addnav("Continue","runmodule.php?module=lonnycastle&op=drawroom");		
	}
	else{
		output("nothing.`n");
		addnav("Continue","runmodule.php?module=lonnycastle&op=drawroom");
}
}
?>