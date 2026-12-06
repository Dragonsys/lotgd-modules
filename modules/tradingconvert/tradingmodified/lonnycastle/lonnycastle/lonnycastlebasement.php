<?php
	if ($op2 == ""){
	output("`c`b`1The Basement`0`b`c`n`n");
	output("`1It is dark, damp and cold down here.  There are bugs crawling around everywhere.  You see a wine rack that is well stacked.`n`n");
}
if ($op2 == ""){	
	if (get_module_pref('searches') > 0) addnav("`1Search the Basement","runmodule.php?module=lonnycastle&op=basement&op2=search");
	if (is_module_active("drinks")) addnav("`1Sample the Wine","runmodule.php?module=lonnycastle&op=basement&op2=wine");	
	if (get_module_pref('pqspecial') == 1 and e_rand(1,100) > 89){
		output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
		output("The hair on your arms stands up, you are getting goose bumps.`n");
		output("There is a spirit here... you can feel it!`n");
		addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=basement&op2=spirit");
	}
	modulehook("castlebasement",$texts);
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
				addnews("%s `7was found dead in the basement of %s Castle, with a look of fear frozen on their face!",$name,$town);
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
				output("You can see the vauge outline of a little old man.`n");
				output("He tells you of his life here as a servant to his master.`n");
				output("He lived his entire life in this castle in service to long`n");
				output("gone aristocrats.  He tells you of many a happy day spent here.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("You feel energized by the story.");
				output("You have been affected by the old man's story, you are ready to do more`n");
				output("today than you did before.`n");
				$session['user']['turns']+=2;
				break;
			case 6:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a beautiful woman.`n");
				output("She tells you of her husbands death, how he died defending`n");
				output("this castle.`n");
				output("How she cried as he lay there fading from the earth.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("The story makes you sad, and as you sit on the floor crying you`n");
				output("miss one of your turns.`n");
				if ($session['user']['turns'] > 0) $session['user']['turns']--;
				break;
			case 7:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a beautiful woman.`n");
				output("She tells you of her husbands death, how he died defending`n");
				output("this castle.`n");
				output("How she cried as he lay there fading from the earth.`n");
				output("You hear her faded voice as the haze completely disappers.`n");
				output("\"You will be remembered as a great warrior too my child........\"`n");
				output("Something has changed within you.  You feel your life fading away.");
				$session['user']['hitpoints']=0;
				$session['user']['alive']=0;
				if (is_module_active("morgue")){
					$diedhow = translate_inline(" - Killed by a spirit in ");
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
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a handsom man.`n");
				output("He tells you a story of long lost love, of how her family`n");
				output("would not let him marry her.  How he in his`n");
				output("sorrow jumped from the North Tower and died.  And how`n");
				output("she in turn jumped from the roof in this very castle.`n");
				output("He tells you how tragic love can be.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear his faded voice as the haze completely disappers.`n");
				output("\"You should stay away from love I will help you mighty warrior........\"`n");
				output("Something has changed within you.");
				$session['user']['charm']-=2;
				break;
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
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=basement");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
	if ($op2 == "wine"){
		
		if (get_module_pref('drunkeness','drinks') > 79){
			output("`1You have already had too much!");
		}else{
			$drunktmp=get_module_pref('drunkeness','drinks');
			$drunktmp+=33;
			set_module_pref('drunkeness',$drunktmp,'drinks');
			$drunk = round(get_module_pref('drunkeness','drinks'));
			if (is_module_active('usechow')) {
			set_module_pref('hunger','usechow',(get_module_pref('hunger','usechow') -1));
			}
			if (is_module_active('alignment')) set_module_pref('alignment',(get_module_pref('alignment','alignment')-2),'alignment');
			output("`1You steal some %s wine!`n",$town);
			switch(e_rand(1,3)){
						  case 1:
							case 2:
							  output("`1You feel healthy!");
								$session['user']['hitpoints']+=round($session['user']['maxhitpoints']*.1,0);
								break;
							case 3:
							  output("`&You feel vigorous!");
								$session['user']['turns']++;
						}
			apply_buff('101',array("name"=>"`#Buzz","rounds"=>10,"wearoff"=>"Your buzz fades.","atkmod"=>1.25,"roundmsg"=>"You've got a nice buzz going.","activate"=>"offense"));
			$drunkenness = array(-1=>"stone cold sober",
														 0=>"quite sober",
														 1=>"barely buzzed",
									 					 2=>"pleasantly buzzed",
														 3=>"almost drunk",
														 4=>"barely drunk",
														 5=>"solidly drunk",
														 6=>"sloshed",
														 7=>"hammered",
														 8=>"really hammered",
														 9=>"almost unconscious",
														 10=>"about to pass out"
									);
				$drunkenness = translate_inline($drunkenness);
				$drunk = round($drunk/10-.5, 0);
				if ($drunk > 10) $drunk = 10;
				output("`n`n`1You now feel %s`n`n",$drunkenness[$drunk]);
		}	
		addnav("Continue","runmodule.php?module=lonnycastle&op=basement");		
	}
if ($op2 == "search"){
	increment_module_pref('searches',-1);
	output("`1You search the basement for a while and find ");
	if (e_rand(1,100) > 74){
		require_once("modules/lonnycastle/lonnycastle_func.php");
		lonnycastle_find();
	}else{
		if (e_rand(1,100) > 59 and get_module_pref('pqspecial') == 1){
			output("A strange door!");
			addnav("Go through the door","runmodule.php?module=lonnycastle&op=basement&op2=dungeon");
		}else{
			output("`1nothing.`n");
		}
	}
	addnav("Continue","runmodule.php?module=lonnycastle&op=basement");
}
if ($op2 == "dungeon"){
	if ($op3 == ""){
		output("`c`b`1The Dungeon`0`b`c`n`n");
		output("`1You have found the dungeon!`n`n");
		output("There are skeletons everywhere.  You see a skeleton hanging from a spit.`n");
		output("You see many tools of toruture that make your skin crawl.  You see a Cat's Paw, Chain Scourges,`n");
		output("a Judas Chair, a Head Crusher, a Heretic's Fork, Thumbscrews, a Pear, a Foot Press,`n");
		output("Tongue shears, a Spanish Donkey, and a Scottsman's Boot.`n");
		if (get_module_pref('pqspecial') == 1){
			output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
			output("The hair on your arms stands up, you are getting goose bumps.`n");
			output("There is a spirit here... you can feel it!`n");
			addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=basement&op2=dungeon&op3=spirit");
		}
		addnav("Return to the Basement","runmodule.php?module=lonnycastle&op=basement");
		$name=$session['user']['name'];
		if ($op3 == "") addnews("%s has found the dungeon in %s Castle!",$name,$town);
	}
	if ($op3 == "spirit"){
		output("You call out to the spirit.`n");
		set_module_pref('pqspecial',0);
		$deadnav=0;
		switch(e_rand(1,10)){
			case 1:
				output("Nothing happens, the feeling passes, you no longer feel the cold air.");
				break;
			case 2:
				output("You see a strange haze start to take shape.`n");
				output("It is the spirit of an the executioner.  He swings his axe at you!`n");
				output("Your head seperates from your body.`n");
				output("The world to fades away!`n");
				$name=$session['user']['name'];
				addnews("The body of %s `7was found in the dungeon of %s Castle, but %s head was not found!",$name,$town,translate_inline($session['user']['sex']?"her":"his"));
				$session['user']['hitpoints']=0;
				$session['user']['alive']=0;
				if (is_module_active("morgue")){
					$diedhow = translate_inline(" - Killed by the executioner's spirit in ");
					$diedhow .= $session['user']['location'];
					$diedhow .= translate_inline(" castle.");
					set_module_pref("died",$diedhow,"morgue");
					set_module_pref("killdate",date("Y-m-D h:m:s"),"morgue");
				}
				$deadnav=1;
				break;
			case 3:
				output("You see a strange haze start to take shape.`n");
				output("It is the spirit of an the executioner.  He swings his axe at you!`n");
				output("Your head seperates from your body.  Or does it?`n");
				output("When you feel for it your head is still there.`n");
				output("Something has changed within you!`n");
				output("Your head is attached, even though you saw it roll on the floor.`n");
				output("Now that you think of it, how did you see it roll on the floor?`n");
				output("You feel strange and cold, you notice that your heart no longer beats`n");
				output("in your chest.  You have joined the world of the undead!  You are in the`n");
				output("world of the living, but are no longer living yourself!");
				$name=$session['user']['name'];
				addnews("%s was killed in the castle dungeon, but refuses to pass on.",$name);
				$newtitle="Undead";
				require_once("lib/names.php");
				$newname = change_player_title($newtitle);
				$session['user']['title'] = $newtitle;
				$session['user']['name'] = $newname;
				apply_buff('undead',array("name"=>"`4Undead","rounds"=>500,"wearoff"=>"`4All that killing makes you feel a bit more alive.","atkmod"=>1.5,"defmod"=>1.5,"roundmsg"=>"`4You are Undead!","activate"=>"offense"));
				$session['user']['charm']-=20;
				break;
			case 4:
				output("You see a strange haze start to take shape.`n");
				output("It's just a green blob that looks like it has 2 arms coming out each side.`n");
				output("Before you know what is happening it is on you.  It eats the jerky you have`n");
				output("in your pouch and leaves you covered in SLIME.`n");
				output("You have met the ghost they call slimer!`n");
				$name=$session['user']['name'];
				addnews("%s `7was slimed by a ghost in %s Castle!",$name,$town);
				output("You are just plain gross with all that slime on you!`n");
				$session['user']['charm']--;
				break;
			case 5:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a little old woman.`n");
				output("She tells you of her life here as a servant to her master.`n");
				output("She lived her entire life in this castle in service to long`n");
				output("gone aristocrats.  She tells you of how she was wrongly accused`n");
				output("of stealing and put to death right here in this dungeon.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("You feel enraged by the story.");
				output("You have been affected by the old woman's story, you are ready to do more`n");
				output("today than you did before.`n");
				$session['user']['turns']+=2;
				break;
			case 6:
			case 7:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a beautiful woman.`n");
				output("She tells you of her life in the village.`n");
				output("How she was wrongly accused of being a witch and her torture she endured`n");
				output("right here in this very dungeon.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("The story makes you sad, and as you sit on the floor crying you`n");
				output("miss one of your turns.`n");
				$session['user']['turns']--;
				if ($session['user']['turns'] < 0) $session['user']['turns'] = 0;
				break;
			case 8:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of the executioner.`n");
				output("You are frozen in place, you cannot move!`n");
				output("He picks up the head crusher and moves toward you!`n");
				output("You cannot move as he puts the head crusher over your head and`n");
				output("starts turning the thumbscrew.`n");
				output("Through all of the pain the world starts to fade.`n");
				output("You feel your life fading away.`n");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the dungeon of %s Castle, with %s skull crushed!",$name,$town,translate_inline($session['user']['sex']?"her":"his"));
				$session['user']['hitpoints']=0;
				$session['user']['alive']=0;
				if (is_module_active("morgue")){
					$diedhow = translate_inline(" - Killed by the spirit of the executioner in ");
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
				output("own demise.  He died right here in this dungeon accused of`n");
				output("deserting his regimen.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear his faded voice as the haze completely disappers.`n");
				output("\"You will be a great warrior my child........\"`n");
				output("Something has changed within you.`n");
				$session['user']['attack']++;
				$session['user']['defense']++;
				break;
		}
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=basement");
		else addnav("Continue","shades.php");
	}
}
?>