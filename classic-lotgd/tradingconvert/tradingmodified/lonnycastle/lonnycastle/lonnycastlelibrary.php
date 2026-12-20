<?php
	output("`c`b`&The Castle Library`0`b`c`n`n");
	output("The library is huge, there are hundreds of books on the shelves.`n");
if ($op2 <> "spirit"){
	if ($op2 == "" and get_module_pref('pqspecial') == 1) output("They beckon you to read them.`n");
	if ($op2 == "" and get_module_pref('pqspecial') == 1) addnav("Read a Book","runmodule.php?module=lonnycastle&op=library&op2=read");
	if ($op2 == "" and get_module_pref('searches') > 0) addnav("Check the Garbage","runmodule.php?module=lonnycastle&op=library&op2=garbage");
	if ($op2 == "" and get_module_pref('pqspecial') == 1 and e_rand(1,100) > 89){
		output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
		output("The hair on your arms stands up, you are getting goose bumps.`n");
		output("There is a spirit here... you can feel it!`n");
		addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=library&op2=spirit");
	}
	modulehook("castlelib",$texts);
	if ($op2 == "") addnav("Great Hall","runmodule.php?module=lonnycastle");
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
				addnews("%s `7was found dead in the library of %s Castle, with a look of fear frozen on their face!",$name,$town);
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
				output("As he slashes you with his sword he lets out a yell.`n");
				output("I SHALL DEFEND THE CASTLE FROM THEE.`n");
				$name=$session['user']['name'];
				addnews("%s was found slashed in half in the library of %s Castle.`n",$name,$town);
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
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=library");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
if ($op2 == "garbage"){
	if (e_rand(1,100) > 85){
		output("`4The town gossip see's you digging through the garbage!`n");
		output("`4Now everyone is going to know!`n");
		output("`4You loose 1 Charm!`n");
		$session['user']['charm']-=1;
		$name = $session['user']['name'];
		addnews("%s`7 was caught going through the garbage in %s Castle!",$name,$town);
	}
	output("`7You dig through the garbage and find ");
	increment_module_pref('searches',-1);
	if (e_rand(1,100) > 74){
		require_once("modules/lonnycastle/lonnycastle_func.php");
		lonnycastle_find();
	}else{
		output("nothing.`n");
	}
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "read"){
	set_module_pref('pqspecial',0);
	output("You stroll over the the bookshelves....`n");
	output("You see some books that interest you.`n");
	output("Reading a book will take the listed number of turns.`n`n");
	if ($session['user']['turns'] > 0){
		output("`c`2-=-=Books=-=-`n");
		if ($session['user']['turns'] > 1) output("`3Battle for Dummies (2 Turns)`n`#Defense for Dummies (2 Turns)`n");
		output("`3Dark Knight Comics (1 turn)`n");
		output("`#Bible (1 turn)`n");
		output("`3Robin Hood (1 turn)`n");
		output("`#A Short Treatise of Hunting (1 turn)`n");
		output("`3Book of Shadows (1 turn)`n");
		modulehook("castlelibbook",$texts);
		output("`#Grooming for Dummies (1 turn)`n");
		output("`3Seduction for Dummies (1 turn)`n`c");
		addnav("Don't read a book","runmodule.php?module=lonnycastle&op=library");
		addnav("Read a Book");
		if ($session['user']['turns'] > 1){
			addnav("Battle for Dummies","runmodule.php?module=lonnycastle&op=library&op2=battle101");
			addnav("Defense for Dummies","runmodule.php?module=lonnycastle&op=library&op2=defense101");
		}
		addnav("Dark Knight Comics","runmodule.php?module=lonnycastle&op=library&op2=comics");
		addnav("Bible","runmodule.php?module=lonnycastle&op=library&op2=bible");
		addnav("Robin Hood","runmodule.php?module=lonnycastle&op=library&op2=robinhood");
		addnav("A Short Treatise of Hunting","runmodule.php?module=lonnycastle&op=library&op2=hunting101");
		addnav("Book of Shadows","runmodule.php?module=lonnycastle&op=library&op2=spells101");
		addnav("Grooming for Dummies","runmodule.php?module=lonnycastle&op=library&op2=grooming101");
		addnav("Seduction for Dummies","runmodule.php?module=lonnycastle&op=library&op2=seduction101");
	}else{
		output("You are too tired to read.");
		addnav("Continue","runmodule.php?module=lonnycastle&op=library");	
	}
}
if ($op2 == "battle101"){
	output("You sit down and open up the Battle for Dummies book.`n");
	output("You read for a while... in the time it takes you to read you use up 2 Turns.`n`n");
	$session['user']['turns']-=2;
	if (e_rand(1,100)<25){
		$session['user']['attack']+=1;
		output("You are now wiser in the ways of battle - your attack goes up.`n");
	}else output("Your mind wanders and you realize you haven't learned anything.`n");
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "defense101"){
	output("You sit down and open up the defense for Dummies book.`n");
	output("You read for a while... in the time it takes you to read you use up 2 Turns.`n`n");
	$session['user']['turns']-=2;
	if (e_rand(1,100)<25){
		output("You are now wiser in the ways of defense - your defense goes up.`n");
		$session['user']['defense']+=1;
	}else output("Your mind wanders and you realize you haven't learned anything.`n");
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "comics"){
	output("You sit down and open up the Dark Knight comic book.`n");
	output("You read for a while... in the time it takes you to read you use up`n");
	output("1 Turn.`n`n");
	output("Do you really think this stuff is real?  You feel dumber for reading such trash.`n");
	$session['user']['turns']-=1;
	if (e_rand(1,100)<25){
		$session['user']['attack']-=1;
		$session['user']['defense']-=1;
	}
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "bible"){
	output("You sit down and open up the Bible.`n");
	output("You read for a while... in the time it takes you to read you use up 1 Turn.`n`n");
	output("You feel like a better and more enlightened person.`n");
	$session['user']['turns']-=1;
	if (is_module_active('alignment')) increment_module_pref('alignment',2,'alignment');
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "robinhood"){
	output("You sit down and open up the Robin Hook book.`n");
	output("You read for a while... in the time it takes you to read you use up 1 Turn.`n`n");
	$session['user']['turns']-=1;
	if (e_rand(1,100)<25){
		output("You are now wiser in the ways of Thievery.`n");
		set_module_pref('skill',(get_module_pref('skill','specialtythiefskills') + 3),'specialtythiefskills');
		set_module_pref('uses', get_module_pref("uses",'specialtythiefskills') + 1,'specialtythiefskills');
	}else output("Your mind wanders and you realize you haven't learned anything.`n");
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "hunting101"){
	output("You sit down and open up the A Short Treatise of Hunting book.`n");
	output("You read for a while... in the time it takes you to read you use up 1 Turn.`n`n");
	$session['user']['turns']-=1;
	if (e_rand(1,100)<25){
		output("You are now wiser in the ways of the Dark Arts.`n");
		set_module_pref('skill',(get_module_pref('skill','specialtydarkarts') + 3),'specialtydarkarts');
		set_module_pref('uses', get_module_pref("uses",'specialtydarkarts') + 1,'specialtydarkarts');
	}else output("Your mind wanders and you realize you haven't learned anything.`n");
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "spells101"){
	output("You sit down and open up the Book of Shadows book.`n");
	output("You read for a while... in the time it takes you to read you use up 1 Turn.`n`n");
	$session['user']['turns']-=1;
	if (e_rand(1,100)<25){
		output("You are now wiser in the ways of Magic.`n");
		set_module_pref('skill',(get_module_pref('skill','specialtymysticpower') + 3),'specialtymysticpower');
		set_module_pref('uses', get_module_pref("uses",'specialtymysticpower') + 1,'specialtymysticpower');
	}else output("Your mind wanders and you realize you haven't learned anything.`n");
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "grooming101"){
	output("You sit down and open up the Grooming for Dummies book.`n");
	output("You read for a while... in the time it takes you to read you use up 1 Turn.`n`n");
	output("You are now wiser in the ways of Grooming.`n");
	$session['user']['turns']-=1;
	$session['user']['charm']+=1;
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
if ($op2 == "seduction101"){
	output("You sit down and open up the Seduction for Dummies book.`n");
	output("You read for a while... in the time it takes you to read you use up 1 Turn.`n`n");
	output("You are now wiser in the ways of Seduction.`n");
	$session['user']['turns']-=1;
	$session['user']['charm']+=1;
	addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
?>