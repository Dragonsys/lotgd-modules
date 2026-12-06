<?php
	output("`c`b`&The Kitchen`0`b`c`n`n");
	output("The Kitchen is filled with pots and pans, and a huge wood burning stove.`n");
if ($op2 == ""){
	if (e_rand(1,100) > 89 and get_module_pref('pqspecial') == 1){
		output("`7You sense a strange presence in the room, a cold breeze wipes over you.`n");
		output("The hair on your arms stands up, you are getting goose bumps.`n");
		output("There is a spirit here... you can feel it!`n");
		addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=kitchen&op2=spirit");
	}
	if (e_rand(1,100) > 49 and get_module_pref('pqspecial') == 1){
		output("`3The butler comes running in.  He looks at you with an exasperated expression`n");
		output("on his face.  He exclaims that there is to be a feast served here later on today`n");
		output("and Cookie is nowhere to be found.  He needs someone to prepare a feast for the`n");
		output("dignitaries that will be arriving shortly!  He wants you to cook!`n");
		addnav("Cook a feast","runmodule.php?module=lonnycastle&op=kitchen&op2=cook");
	}
	if ($op2 <> "idiot" and $op2 <> "cook" and $op2 <> "spirit") output("The door to the icebox is open, there are pipes right inside the door.  The pipes have a nice cool looking frost on them.`n");
	if ($op2 <> "idiot" and $op2 <> "cook" and $op2 <> "spirit") addnav("Lick the Pipe","runmodule.php?module=lonnycastle&op=kitchen&op2=idiot");
	modulehook("castlekitchen",$texts);
	if ($op2 <> "cook") addnav("Great Hall","runmodule.php?module=lonnycastle");
}
if ($op2 == "idiot"){
	output("`n`n`4What were you thinking!  Your tounge is frozen to the pipe.  You wait for it to thaw.....");
	output("Loose 1 turn.... and something else happened.");
	$session['user']['turns']--;
	//clear village idiot title
	require_once("lib/names.php");
	require_once("lib/titles.php");
	$sql = "SELECT ctitle,title,dragonkills,sex,login,name FROM ".db_prefix("accounts")." WHERE title LIKE '%VillageIdiot%'";
	$result = db_query($sql);
	for ($i=0;$i<db_num_rows($result);$i++){
    $row = db_fetch_assoc($result);
	$title=$row['title'];
		if (strrpos($title,'`')===0) $title=substr($title,2,12);
		if ($title=="VillageIdiot"){
		$newtitle = get_dk_title($row['dragonkills'],$row['sex']);
			$newname = str_replace($title,$newtitle,$row['name']);
			$newtitle = str_replace($title,$newtitle,$row['title']);
			$sql2 = ("UPDATE ".db_prefix("accounts")." SET title=\"$newtitle\" WHERE login = '".$row['login']."'");
			db_query($sql2);
			if ($row['ctitle'] == ""){
			$sql2 = ("UPDATE ".db_prefix("accounts")." SET name=\"$newname\" WHERE login = '".$row['login']."'");
			db_query($sql2);
			}					
}
}
			$name=$session['user']['name'];
			addnews("%s `7was awarded the title of VillageIdiot for doing something really stupid!",$name);
			$newtitle="VillageIdiot";
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
}
if ($op2 == "cook"){
	set_module_pref('pqspecial',0);
	output("You get out ");
	$howmuch=e_rand(1,10);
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
	output("and start cooking.`n");
	switch($howmuch){
		case 1:
			output("You have cooked barely enough to feed 1 person.`n");
			output("The butler looks at you like you are an idiot.`n");
			output("He walks up to you and slaps you upside the head.`n");
			output("He states that he is telling everyone what an incompetent you are.`n");
			$name=$session['user']['name'];
			addnews("`7The butler in %s Castle says that \"%s `7is the most incompetent person I have ever met\"",$town,$name);
			$session['user']['charm']-=1;
			$session['user']['hitpoints']-=1;
			if ($session['user']['hitpoints'] < 1) $session['user']['hitpoints']=1;
			output("The slap upside the head stings a little and your pride is bruised.");
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
			break;
		case 2:
			output("Maybe you could fill up a couple of small children with that.`n");
			output("The butler looks at you with a puzzled look on his face.`n");
			output("He asks you \"What were you thinking?\"  He calls for a castle guard`n");
			output("and has you thrown out of the castle!1n");
			output("The Castle gaurd slaps you upside the head and hauls you out to the street.`n");
			output("He gives you a toss and you land in a heap on Village.`n");
			$name = $session['user']['name'];
			addnews("%s`7 has been booted out of %s Castle!",$name,$town);
			$session['user']['hitpoints']*=.5;
			addnav("Continue","village.php");
			break;
		case 3:
			output("Maybe you could feed a couple of people with that.`n");
			output("The butler looks at you with a puzzled look on his face.`n");
			output("He asks you \"What were you thinking?\"  He calls for a castle guard`n");
			output("and has you thrown out of the castle!1n");
			output("The Castle gaurd slaps you upside the head and hauls you out to the street.`n");
			output("He gives you a toss and you land in a heap on Village.`n");
			$name = $session['user']['name'];
			addnews("%s`7 has been booted out of %s Castle!",$name,$town);
			$session['user']['hitpoints']*=.5;
			addnav("Continue","village.php");
			break;
		case 4:
			output("You have only cooked enough for a few people.`n");
			output("The butler looks at you with a puzzled look on his face.`n");
			output("He asks you \"What were you thinking?\"  He screams for you`n");
			output("get out of the kitchen!`n");
			output("You feel obliged to obey before something really ugly happens.1n");
			addnav("Continue","runmodule.php?module=lonnycastle");
			break;
		case 5:
			output("You have cooked only enough for everyone to eat very little.`n");
			output("The butler just shakes his head when he comes in.`n");
			output("He says \"Well thanks for trying, I guess I cannot expect you to`n");
			output("cook like a master chef.  Here is some gold for your troubles.`n");
			$reward=e_rand(1,500);
			output("`7You receive %s gold for your troubles.`n",$reward);
			$session['user']['gold']+=$reward;
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
			break;
		case 6:
			output("You have cooked enough food, but the guests will not be full.`n");
			output("The butler just shakes his head when he comes in.`n");
			output("He says \"Well thanks for trying, I guess I cannot expect you to`n");
			output("cook like a master chef.  Here are some gems for your troubles.`n");
			$reward=e_rand(1,5);
			output("`7You recieve %s gems for your troubles.`n",$reward);
			$session['user']['gems']+=$reward;
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
			break;
		case 7:
			output("You have cooked an ample amount of food.`n");
			output("The butler comes in and looks happy!`n");
			output("He says \"Thank you, although I cannot expect you to`n");
			output("cook like a master chef you have done a fine job.`n");
			output("Here is some gold for your troubles.`n");
			$reward=e_rand(250,750);
			output("`7You receive %s gold for your troubles.`n",$reward);
			$session['user']['gold']+=$reward;
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
			break;
		case 8:
			output("You have cooked a feast.`n");
			output("The butler comes in and looks happy!`n");
			output("He says \"Thank you, although I cannot expect you to`n");
			output("cook like a master chef you have done a fine job.`n");
			output("Here are some gems for your troubles.`n");
			$reward=e_rand(3,8);
			output("`7You recieve %s gems for your troubles.`n",$reward);
			$session['user']['gems']+=$reward;
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
			break;
		case 9:
			output("You have cooked a fine feast.`n");
			output("You have earned the title of Chef for doing so!`n");
			$name=$session['user']['name'];
			addnews("%s `7was awarded the title of Chef for cooking a fine feast in %s Castle!",$name,$town);
			$newtitle="Chef";
			require_once("lib/names.php");
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			$session['user']['charm']+=1;
			$session['user']['hitpoints']+=20;
			$session['user']['gold']+=500;
			$session['user']['gems']+=2;
			output("The butler pays you well for doing such a good job!`n");
			output("500 Gold and 2 Gems!`n");
			output("You feel good for doing such a great job!");
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
			break;
		case 10:
			output("You have cooked a magnificent feast!`n");
			output("You have earned the title of MasterChef for doing so!`n");
			$name=$session['user']['name'];
			addnews("%s `7was awarded the title of MasterChef cooking the finest of feasts in %s Castle!",$name,$town);
			$newtitle="MasterChef";
			require_once("lib/names.php");
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			$session['user']['charm']+=2;
			$session['user']['hitpoints']+=30;
			$session['user']['gold']+=750;
			$session['user']['gems']+=4;
			output("The butler pays you well for doing such a good job!");
			output("750 Gold and 4 Gems!`n");
			output("You feel great for doing such a fine job!");
			addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
			break;
	}
}
if ($op2 == "spirit"){
		output("`7You call out to the spirit.`n");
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
				addnews("%s `7was found dead in the kitchen room of %s Castle!",$name,$town);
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
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=kitchen");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
?>