<?php
	output("`c`b`&The Grande Ballroom`0`b`c`n`n");
	output("You enter the Ballroom, grand balls are held here, you can imagine the kind of parties ");
	output("that are held here.  You imagine people dancing and having a grand time socializing.`n");
if ($op2 <> "spirit"){	
	if (get_module_pref('pqspecial') == 1 and e_rand(1,100) > 69){
	output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
	output("The hair on your arms stands up, you are getting goose bumps.`n");
	output("There is a spirit here... you can feel it!`n");
	output("You see a strange haze swirling around the ballroom like someone dancing.`n");
	addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=ballroom&op2=spirit");
}
	if (get_module_pref('searches') > 0) addnav("Search the Ballroom","runmodule.php?module=lonnycastle&op=ballroom&op2=search");
	modulehook("castleballroom",$texts);
	addnav("Great Hall","runmodule.php?module=lonnycastle");
}
	if ($op2 == "search"){
		set_module_pref('searches',(get_module_pref('searches')-1));
		output("`7You search the Ballroom for a while and find ");
		if (e_rand(1,100) > 77){
		find();
	}else{
		if (e_rand(1,100) > 89){
		output("a glass slipper.");
	}else{
		output("`7nothing.`n");
	}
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
				output("It is the spirit of a young woman.`n");
				output("She has a beautiful face and floats toward you with a grace you have never`n");
				output("before in your life encountered.  You can see her dancing about clearly now.`n");
				output("She stops dancing and comes toward you and draws very near to you until she is`n");
				output("floating just inches in front of your face.`n");
				output("In an instant her face changes to grotesque flesh hanging from exposed`n");
				output("bone.  Her clothes now appear tattered and rotted.  Before you can run or scream`n");
				output("the world starts to fade away!`n");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the ballroom of %s Castle, with a look of fear frozen on their face!",$name,$town);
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
				output("It is the spirit of an old woman.  She tells you of great balls held here.`n");
				output("How people danced and socialized all night.`n");
				output("She tells you of how she wanted to go to the great ball and meet her prince.`n");
				output("How her step mother would not let her come, and how she was given a great gift`n");
				output("of a beautiful dress, glass shoes and transportation to the ball.  She tells you`n");
				output("of the wonderful prince and how they danced together.  Even more at midnight how`n");
				output("she had to flee, and lost her shoe.  She then tells you of how he searched the`n");
				output("entire kingdom for her, trying that shoe on every maiden in the kindom.`n");
				output("She tells how he found her and they were married and lived their lives in this`n");
				output("very castle.`n`n");
				output("You are inspired by the story!`n");
				output("You gain another special.`n");
				set_module_pref('pqspecial',1);
				break;
			case 4:
				output("You see the strange haze start to take shape.`n");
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
				output("You can see the vauge outline of a little older woman.`n");
				output("She tells you of her life here as a servant to her master.`n");
				output("She lived her entire life in this castle in service to long`n");
				output("gone aristocrats.  She tells you of the great balls held here.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("You feel energized by the story.`n");
				output("You have been affected by the old woman's story, you are ready to do more`n");
				output("today than you did before.`n");
				$session['user']['turns']+=2;
				break;
			case 6:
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
				output("You can see the vauge outline of an old man.`n");
				output("He is dressed in fine clothes.`n");
				output("He tells you of balls from long ago, of great feasts and parties.`n");
				output("Of the times that were spent here, and how he misses those happy days.`n");
				output("He tells you that it is not fair that you should be able to enjoy these plesantries.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear his faded voice as the haze completely disappers.`n");
				output("\"You cannot dance here now intruder........\"`n");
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
				output("You can see the vauge outline of a young woman.`n");
				output("She dances toward you and takes hold of your hand.`n");
				output("Her hand is cold and clamy, it does not feel at all like that of a `n");
				output("living person.  Even in your discomfort you feel the urge to dance with`n");
				output("her.  As you dance you notice a smile on her face and something soft and happy`n");
				output("in her eyes.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear her faded voice as the haze completely disappers.`n");
				output("\"Thank you dear warrior, the dance was nice........\"`n");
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
				output("He tells you how they never got to dance in this hall.`n");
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
				output("He tells you how they never got to dance in this hall.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear his faded voice as the haze completely disappers.`n");
				output("\"You should have better luck in love than I did........\"`n");
				output("Something has changed within you.");
				$session['user']['charm']+=2;
				break;
		}
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=ballroom");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
?>