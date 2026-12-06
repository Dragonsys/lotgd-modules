<?php
	output("`c`b`&The Guestroom`0`b`c`n`n");
	output("The Guest Bedroom is beautiful, you only wish that you could be invited some day to stay in this beautiful room.`n");
if ($op2 <> "spirit"){
	addnav("Take a nap","runmodule.php?module=lonnycastle&op=guestroom&op2=nap");	
	if (get_module_pref('searches') > 0) {
		addnav("Look under the mattress","runmodule.php?module=lonnycastle&op=guestroom&op2=searchmattress");
		addnav("Look under the bed","runmodule.php?module=lonnycastle&op=guestroom&op2=searchbed");
	}
	modulehook("castleguestroom",$texts);
	addnav("Great Hall","runmodule.php?module=lonnycastle");
	if (e_rand(1,100) > 89 and get_module_pref('pqspecial') == 1){
		output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
		output("The hair on your arms stands up, you are getting goose bumps.`n");
		output("There is a spirit here... you can feel it!`n");
		addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=guestroom&op2=spirit");
	}
}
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
				output("She says she would like you to know what happens to those who stay in the Guestroom");
				output("In an instant her face changes to grotesque flesh hanging from exposed`n");
				output("bone.  Her clothes now appear tattered and rotted.  Before you can run or scream`n");
				output("the world starts to fade away!`n");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the guest bedroom of %s Castle, with a look of fear frozen on their face!",$name,$town);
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
				output("She tells you of a night she stayed in this Guestroom.`n");
				output("Not long after she fell asleep she was awoke by a beautiful woman.`n");
				output("And how she has been here ever since.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("You are frightened by the story.");
				output("You have been affected by the old woman's story, you are ready to do as much`n");
				output("today as you did before.`n");
				$session['user']['turns']-=2;
				break;
			case 6:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a beautiful woman.`n");
				output("She tells you of a night she stayed in this Guestroom.`n");
				output("Not long after she fell asleep she was awoke by a beautiful woman.`n");
				output("How the woman turned grotesqe and how she has been stuck here ever since.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("The story makes you sad, and as you sit on the floor crying you`n");
				output("miss one of your turns.`n");
				$session['user']['turns']--;
				if ($session['user']['turns'] < 0) $session['user']['turns'] = 0;
				break;
			case 7:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of an old warrior.`n");
				output("He tells you of a night she stayed in this Guestroom.`n");
				output("Not long after he fell asleep she was awoke by a beautiful woman.`n");
				output("How the woman turned grotesqe and how she has been stuck here ever since.`n");
				output("The old warrior says he will show you exactly what happened.`n");
				output("His face quickly changes, it now is a skull with rotting flesh hanging from it.`n");
				output("That face is the last thing you see.");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the guest bedroom of %s Castle, no one knows how it happened.",$name,$town);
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
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a handsom man.`n");
				output("He tells you a story of long lost love, of how her family`n");
				output("would not let him marry her.  How he in his`n");
				output("sorrow jumped from the North Tower and died.  And how`n");
				output("she in turn jumped from the roof in this very castle.`n");
				output("He tells you how tragic love can be.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear his faded voice as the haze completely disappers.`n");
				output("\"You should have better luck in love than I did........\"`n");
				output("Something has changed within you.");
				$session['user']['charm']+=2;
				break;
		}
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=guestroom");
		else addnav("Continue","shades.php");
	}
if ($op2 == "nap"){
	if ($session['user']['turns']>0){
		output("`n`^Your nap leaves you completely healed!");
		$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
		$session['user']['turns']--;
		output("`n`n`^Your nap costs you a turn.");
	}else{
		output("`n`^Your nap was nice!");
	}
}
if ($op2 == "searchbed" ){
	output("`7You Search under the bed and find ");
	set_module_pref('searches',(get_module_pref('searches')-1));
	if (e_rand(1,100) > 82){
		require_once("modules/lonnycastle/lonnycastle_func.php");
		lonnycastle_find();
	}
	else{
		output("nothing.`n");
	}
}
if ($op2 == "searchmattress" ){
	output("`7You lift up the mattress and find ");
	increment_module_pref('searches',-1);
	if (e_rand(1,100) > 82){
		require_once("modules/lonnycastle/lonnycastle_func.php");
		lonnycastle_find();
	}else{
		output("nothing.`n");
	}
}
?>