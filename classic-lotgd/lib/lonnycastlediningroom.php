<?php
	output("`c`b`&The Dining Room`0`b`c`n`n");
if ($op2 <> "spirit"){
	output("In the center of the dining room you see a table that is longer than any table ");
	output("that you have ever seen before.  There are 40 chairs placed around the table ");
	output("with 2 of them placed 1 each at both ends of the table.`n");
	if (get_module_pref('pqspecial') == 1)	output("The table is set and there is a feast ready to be eaten.`n");
	if ($op2 <> "eat"){
	if (get_module_pref('pqspecial') == 1) addnav("Pig Out!","runmodule.php?module=lonnycastle&op=diningroom&op2=eat");	
}
	if (e_rand(1,100) > 89 and get_module_pref('pqspecial') == 1){
		output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
		output("The hair on your arms stands up, you are getting goose bumps.`n");
		output("There is a spirit here... you can feel it!`n");
		addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=diningroom&op2=spirit");
}
	if (get_module_pref('searches') > 0) addnav("Search Dining Room","runmodule.php?module=lonnycastle&op=diningroom&op2=search");
	modulehook("castlediningroom",$texts);
	addnav("Great Hall","runmodule.php?module=lonnycastle");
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
				output("It is the spirit of a young boy.  He tells you his name is Casper.`n");
				output("He want's you be your friend.  How is that going to work?`n");
				output("Hmmm well in this realm you need as many friends as you can get`n");
				output("Casper wants to come with you but is stuck in this castle.`n");
				output("He says that you could stay with him.  Before you can protest`n");
				output("the world starts to fade away!`n");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the Dining room of %s Castle!",$name,$town);
				$session['user']['hitpoints']=0;
				$session['user']['alive']=0;
				if (is_module_active("morgue")){
					$diedhow = translate_inline(" - Killed by Casper in ");
					$diedhow .= $session['user']['location'];
					$diedhow .= translate_inline(" castle.");
					set_module_pref("died",$diedhow,"morgue");
					set_module_pref("killdate",date("Y-m-D h:m:s"),"morgue");
				}
				$deadnav=1;
				break;
			case 3:
				output("You see a strange haze start to take shape.`n");
				output("It is the spirit of a young boy.  He tells you his name is Casper.`n");
				output("He want's you be your friend.  How is that going to work?`n");
				output("Hmmm well in this realm you need as many friends as you can get`n");
				output("Casper wants to come with you but is stuck in this castle.`n");
				$weapon=$session['user']['weapon'];
				output("The next thing you know he speeds for your %s and disappears into it.`n",$weapon);
				$session['user']['weaponvalue']+=2;
				output("Your weapon feels more powerful!`n");
				break;
			case 4:
				output("You see a strange haze start to take shape.`n");
				output("It's just a green blob that looks like it has 2 arms coming out each side.`n");
				output("Before you know what is happening it is on you.  It eats the jerky you have`n");
				output("in your pouch and leaves you covered in SLIME.`n");
				output("You watch as he gobbles up the feast on the table!");
				output("You have met the ghost they call slimer!`n");
				$name=$session['user']['name'];
				addnews("%s `7was slimed by a ghost in %s Castle!",$name,$town);
				output("You are just plain gross with all that slime on you!");
				$session['user']['charm']--;
				break;
			case 5:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a small child.`n");
				output("The child tells you of his death, how he played with weapons`n");
				output("that he was not supposed to touch, and how he fell on a sword.`n");
				output("How his mother cried as he lay there fading from the earth.`n");
				output("The haze fades away as quickly as it appeared`n");
				output("You feel enraged by the story, no child should have to go that way.");
				output("You have been affected by the childs story, you are ready to do more`n");
				output("today than you did before.`n");
				$session['user']['turns']+=2;
				break;
			case 6:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a small child.`n");
				output("The child tells you of his death, how he played with weapons`n");
				output("that he was not supposed to touch, and how he fell on a sword.`n");
				output("How his mother cried as he lay there fading from the earth.`n");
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
				$name=$session['user']['name'];
				addnews("%s `7was seen entering the bedroom of %s Castle, and never came out!",$name,$town);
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
				output("You can see the vauge outline of a beautiful woman.`n");
				output("She tells you a story of long lost love, of how her family`n");
				output("would not let her marry the man she loved.  How he in his`n");
				output("sorrow jumped from the North Tower and died.  And how in turn`n");
				output("she in turn jumped from the roof in this very castle.`n");
				output("She tells you how tragic love can be.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear her faded voice as the haze completely disappears.`n");
				output("\"You should stay away from love I will help you dear warrior........\"`n");
				output("Something has changed within you.");
				addnews("Tales are going around that %s Castle is haunted!",$town);
				$session['user']['charm']-=2;
				break;
			case 10:
				output("You see a strange haze start to take shape.`n");
				output("You can see the vauge outline of a beautiful woman.`n");
				output("She tells you a story of long lost love, of how her family`n");
				output("would not let her marry the man she loved.  How he in his`n");
				output("sorrow jumped from the North Tower and died.  And how in turn`n");
				output("she in turn jumped from the roof in this very castle.`n");
				output("She tells you how important love is in life.`n");
				output("As the haze fades away you feel something else strange come over`n");
				output("you.  You hear her faded voice as the haze completely disappers.`n");
				output("\"You should have better luck in love than I did........\"`n");
				output("Something has changed within you.");
				$session['user']['charm']+=2;
				break;
		}
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=diningroom");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
	if ($op2 == "eat"){
		set_module_pref('pqspecial',0);
		output("You sit down and start feasting on the food.`n");
		$howmuch=e_rand(1,10);
		if (is_module_active('usechow')) {
			set_module_pref('hunger','usechow',(get_module_pref('hunger','usechow') - ($howmuch*2)));
			}
		output("You eat ");
		for ($counter =1; $counter <= $howmuch; $counter++){
		switch(e_rand(1,10)){
			case 1:
				output("Wild Boar");
				break;
			case 2:
				output("a Turkey Drumstick");
				break;
			case 3:
				output("Bread");
				break;
			case 4:
				output("Corn");
				break;
			case 5:
				output("Sheep Brains");
				break;
			case 6:
				output("Cheese");
				break;
			case 7:
				output("Rack of Lamb");
				break;
			case 8:
				output("Grapes");
				break;
			case 9:
				output("Horsemeat");
				break;
			case 10:
				output("Gruel");
				break;
		}
		output(", ");
	}
	output("and drink ");
	switch(e_rand(1,5)){
			case 1:
				output("Water.`n");
				break;
			case 2:
				output("Milk.`n");
				break;
			case 3:
				output("Coffee.`n");
				break;
			case 4:
				output("Tea.`n");
				break;
			case 5:
				output("Goatsmilk.`n");
				break;
		}
	switch($howmuch){
		case 1:
			output("You feel refreshed.`n");
			$session['user']['hitpoints']=$session['user']['maxhitpoints'];
			break;
		case 2:
			output("You feel energized.`n");
			output("You gain 5 Searches.`n");
			set_module_pref('searches',(get_module_pref('searches')+5));
			break;
		case 3:
			output("You feel Super.`n");
			output("You gain another special.`n");
			set_module_pref('pqspecial',1);
			break;
		case 4:
			output("Your hunger is satisfied.`n");
			output("You gain a turn.`n");
			$session['user']['turns']++;
			break;
		case 5:
			output("You are full.");
			output("Your hitpoints have been restored and you gain a turn.`n");
			$session['user']['hitpoints']=$session['user']['maxhitpoints'];
			$session['user']['turns']++;
			break;
		case 6:
			output("You are very full");
			output("You feel sluggish, you loose 5 searches.`n");
			set_module_pref('searches',(get_module_pref('searches') -5));
			if (get_module_pref('searches') < 0) set_module_pref('searches',0);;
			break;
		case 7:
			output("You are stuffed.`n");
			output("You loose a turn.`n");
			$session['user']['turns']--;
			if ($session['user']['turns'] < 0) $session['user']['turns'] = 0;
			break;
		case 8:
			output("You are very stuffed.`n");
			output("You loose a turn and 5 searches.`n");
			set_module_pref('searches',(get_module_pref('searches') -5));
			if (get_module_pref('searches') < 0) set_module_pref('searches',0);;
			$session['user']['turns']--;
			if ($session['user']['turns'] < 0) $session['user']['turns'] = 0;
			break;
		case 9:
			output("You are extremely stuffed.`n");
			output("You loose 2 turns.`n");
			$session['user']['turns']-=2;
			if ($session['user']['turns'] < 0) $session['user']['turns'] = 0;
			break;
		case 10:
			output("You made a total pig of yourself!`n");
			output("You have earned the title of Pig for doing so!");
			$name=$session['user']['name'];
			addnews("%s `7was awarded the title of Pig for eating like one in %s Castle!",$name,$town);
			$newtitle="Pig";
			require_once("lib/names.php");
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			break;
	}
	
	addnav("Continue","runmodule.php?module=lonnycastle&op=diningroom");
	}	
	if ($op2 == "search"){
		set_module_pref('searches',(get_module_pref('searches')-1));
		output("`7You search the Dining room for a while and find ");
		if (e_rand(1,100) > 77){
		find();
	}else{
		output("`7nothing.`n");
	}
}
?>