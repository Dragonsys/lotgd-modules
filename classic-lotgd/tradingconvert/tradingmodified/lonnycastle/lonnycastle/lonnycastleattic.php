<?php
	if ($op2 == ""){
		output("`c`b`1The Attic`0`b`c`n`n");
		output("`1It is dark and cold in the Attic, there are effects scattered all about.  You don't see much of interest up here.`n");
		if (get_module_pref('searches') > 0) addnav("`1Search the Attic","runmodule.php?module=lonnycastle&op=attic&op2=search");
		addnav("`1Climb out the Window","runmodule.php?module=lonnycastle&op=attic&op2=window");
		if (get_module_pref('pqspecial') == 1 and e_rand(1,100) > 89){
			output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
			output("The hair on your arms stands up, you are getting goose bumps.`n");
			output("There is a spirit here... you can feel it!`n");
			addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=attic&op2=spirit");
		}
		modulehook("castleattic",$texts);
		addnav("`1Storage Room","runmodule.php?module=lonnycastle&op=storage");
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
				output("In an instant her face changes to grotesque flesh hanging from exposed`n");
				output("bone.  Her clothes now appear tattered and rotted.  Before you can run or scream`n");
				output("the world starts to fade away!`n");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the attic of %s Castle, with a look of fear frozen on their face!",$name,$town);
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
				output("You see a strange haze start to take shape.`n");
				output("It is the spirit of a young boy.  He tells you his name is Robert.`n");
				output("He tells you how he was made to live in this attic.`n");
				output("Never to see the outside world, except for the view from the one window.`n");
				output("He tells you how lonely he is and how he loves you company.`n");
				output("He asks you to stay, however you feel the need to decline.");
				output("He fades away as quickly as he appeared!`n");
				break;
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
				output("It is the spirit of a young boy.  He tells you his name is Robert.`n");
				output("He tells you how he was made to live in this attic.`n");
				output("Never to see the outside world, except for the view from the one window.`n");
				output("He tells you how lonely he is and how he loves you company.`n");
				output("He asks you to stay, however you feel the need to decline.");
				output("You have been affected by the boy's story, you are ready to do more`n");
				output("today than you did before.`n");
				$session['user']['turns']+=2;
				break;
			case 6:
			case 7:
				output("You see a strange haze start to take shape.`n");
				output("It is the spirit of a young boy.  He tells you his name is Robert.`n");
				output("He tells you how he was made to live in this attic.`n");
				output("Never to see the outside world, except for the view from the one window.`n");
				output("He tells you how lonely he is and how he loves you company.`n");
				output("He asks you to stay, however you feel the need to decline.");
				output("The story makes you sad, and as you sit on the floor crying you`n");
				output("miss one of your turns.`n");
				if ($session['user']['turns'] > 0) $session['user']['turns']--;
				break;
			case 8:
				output("You see a strange haze start to take shape.`n");
				output("It is the spirit of a young boy.  He tells you his name is Robert.`n");
				output("He tells you how he was made to live in this attic.`n");
				output("Never to see the outside world, except for the view from the one window.`n");
				output("He tells you how lonely he is and how he loves you company.`n");
				output("He asks you to stay, however you feel the need to decline.");
				output("However the boy has a different plan.");
				output("Something has changed within you.  You feel your life fading away.");
				$name=$session['user']['name'];
				addnews("%s was found dead in the attic of %s Castle.",$name,$town);
				$session['user']['hitpoints']=0;
				$session['user']['alive']=0;
				if (is_module_active("morgue")){
					$diedhow = translate_inline(" - Killed by a lonely spirit in ");
					$diedhow .= $session['user']['location'];
					$diedhow .= translate_inline(" castle.");
					set_module_pref("died",$diedhow,"morgue");
					set_module_pref("killdate",date("Y-m-D h:m:s"),"morgue");
				}
				$deadnav=1;
				break;
			case 9:
			case 10:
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
		}
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=attic");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
	if ($op2 == "search"){
		increment_module_pref('searches',-1);
		output("`1You search the attic for a while and find ");
		if (e_rand(1,100) > 74){
			require_once("modules/lonnycastle/lonnycastle_func.php");
			lonnycastle_find();
		}else{
			output("`1nothing.`n");
		}
	addnav("Continue","runmodule.php?module=lonnycastle&op=attic");
	}
	if ($op2 == "window"){
		output("`c`b`7The Roof`0`b`c`n`n");
		output("You climb out the window and find yourself on the roof.`n");
		switch(e_rand(1,5)){
			case 1:
				if (get_module_pref('pqspecial')==1){
					output("You loose your footing and fall!");
					$session['user']['hitpoints']=0;
					addnav("Continue","shades.php");
					blocknav("runmodule.php?module=lonnycastle&op=attic");
				}else{
					output("You realize there is nothing to do out here");
				}
				break;
			case 2:
			case 3:
			case 4:
			case 5:
				output("You realize there is nothing to do out here");
				break;
		}
		addnav("Continue","runmodule.php?module=lonnycastle&op=attic");
	}
?>