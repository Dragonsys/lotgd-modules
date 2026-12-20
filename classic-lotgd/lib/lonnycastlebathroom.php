<?php
	output("`c`b`&The Bathroom`0`b`c`n`n");
	output("You enter a bathroom that is nicer than most homes in the village.`n");
	if ($op2 == ""){
	if (get_module_pref('pqspecial') == 0) output("There is a large mirror in here... You look into it and see...`n");
	if (get_module_pref('pqspecial') == 1) output("There is a large mirror in here... It has a strange glow to it.`n");
	if (get_module_pref('pqspecial') == 0){
	if ($session['user']['charm'] < 0) output("that you are Very Ugly.`n");
	if ($session['user']['charm'] > 0 and $session['user']['charm'] < 4) output("that you are pretty darn ugly.`n");
	if ($session['user']['charm'] > 3 and $session['user']['charm'] < 7) output("that you are ugly.`n");
	if ($session['user']['charm'] > 7 and $session['user']['charm'] < 11) output("that you are average.`n");
	if ($session['user']['charm'] > 10 and $session['user']['charm'] < 14) output("that you are cute.`n");
	if ($session['user']['charm'] > 13 and $session['user']['charm'] < 17) output("that you are looking good.`n");
	if ($session['user']['charm'] > 16 and $session['user']['charm'] < 20) output("that you are Beautiful.`n");
	if ($session['user']['charm'] > 19 and $session['user']['charm'] < 23) output("that you are Hot.`n");
	if ($session['user']['charm'] > 22 and $session['user']['charm'] < 27) output("that you are Smokin' Hot.`n");
	if ($session['user']['charm'] > 26 and $session['user']['charm'] < 30) output("that you are Dreamy.`n");
	if ($session['user']['charm'] > 29) output("that you are the one of the fairest in the land.`n");
}
	if (get_module_pref('pqspecial') == 1){
		addnav("Ask the mirror");
		addnav("Who is the Fairest","runmodule.php?module=lonnycastle&op=bathroom&op2=askmirror&op3=fairest");
		addnav("Who is the Ugliest","runmodule.php?module=lonnycastle&op=bathroom&op2=askmirror&op3=ugliest");
	}
if (get_module_pref('pqspecial') == 1 and e_rand(1,100) > 89){
	output("You sense a strange presence in the room, a cold breeze wipes over you.`n");
	output("The hair on your arms stands up, you are getting goose bumps.`n");
	output("There is a spirit here... you can feel it!`n");
	addnav("Call out to the Spirit","runmodule.php?module=lonnycastle&op=bathroom&op2=spirit");
}
	addnav("Do Something");
	if (is_module_active('bladder')) {
	if (get_module_pref('bladder','bladder') > 0) addnav("Tinkle","runmodule.php?module=lonnycastle&op=bathroom&op2=tinkle");
	}
	if (get_module_pref('searches') > 0) addnav("Check the Garbage","runmodule.php?module=lonnycastle&op=bathroom&op2=garbage");
	modulehook("castlebathroom",$texts);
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
				output("It is the spirit of a young woman.`n");
				output("She has a beautiful face and floats toward you with a grace you have never`n");
				output("before in your life encountered.  She draws very near to you until she is`n");
				output("floating just inches in front of your face.`n");
				output("In an instant her face changes to grotesque flesh hanging from exposed`n");
				output("bone.  Her clothes now appear tattered and rotted.  Before you can run or scream`n");
				output("the world starts to fade away!`n");
				$name=$session['user']['name'];
				addnews("%s `7was found dead in the bathroom of %s Castle, with a look of fear frozen on their face!",$name,$town);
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
		if ($deadnav==0) addnav("Continue","runmodule.php?module=lonnycastle&op=bathroom");
		if ($deadnav==1) addnav("Continue","shades.php");
	}
if ($op2 == "askmirror"){
	output("You say the words \"Mirror Mirror on the Wall ");
	if ($op3 == "fairest"){
		output("who's the fairest of them all?\"`n");
		set_module_pref('pqspecial',0);
		$fairest=0;
		$sql = "SELECT acctid,charm,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
   			$row = db_fetch_assoc($result);
			if ($row['charm']>$fairest){
			$fairest=$row['charm'];
			$fairestname = $row['name'];
			if ($session['user']['name'] == $fairestname) addnews("%s found out that they were the fairest in all the land.",$fairestname);
		}
	}
	output("You hear a voice come from the mirror.`n");
	output("\"%s `7is the fairest of them all.\"`n",$fairestname);
	output("`7The glow from the mirror fades away.`n");
	addnav("Continue","runmodule.php?module=lonnycastle&op=bathroom");
}
	if ($op3 == "ugliest"){
		output("who's the ugliest of them all?\"`n");
		set_module_pref('pqspecial',0);
		$ugliest=1000;
		$sql = "SELECT acctid,charm,name,loggedin,laston FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
   			$row = db_fetch_assoc($result);
			if ($row['charm']<$ugliest){
			$ugliest=$row['charm'];
			$ugliestname = $row['name'];
			if ($session['user']['name'] == $ugliestname) addnews("%s found out that they were the ugliest in all the land.",$ugliestname);
		}
	}
	output("You hear a voice come from the mirror.`n");
	output("\"%s `7is the ugliest of them all.\"`n",$ugliestname);
	output("`7The glow from the mirror fades away.`n");
	addnav("Continue","runmodule.php?module=lonnycastle&op=bathroom");
}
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
		addnav("Continue","runmodule.php?module=lonnycastle&op=bathroom");		
	}
	else{
		output("nothing.`n");
		addnav("Continue","runmodule.php?module=lonnycastle&op=bathroom");
}
}
if ($op2 == "tinkle"){
	output("You use the fine facilities here.`n");
	if (get_module_pref('drunkeness','drinks')>0){
				$drunktmp=get_module_pref('drunkeness','drinks');
				$drunktmp*=.9;
				set_module_pref('drunkeness',$drunktmp,'drinks');
				if (is_module_active('bladder')) {
					set_module_pref('bladder',0,'bladder');
				}
				set_module_pref('searches',(get_module_pref('searches')-1));
				output("`&You feel a little more sober!`n`0");
			}else{
				output("`&You feel a little better now.`n");
				if (is_module_active('bladder')) {
					set_module_pref('bladder',0,'bladder');
				}
				set_module_pref('searches',(get_module_pref('searches')-1));
			}
		addnav("Continue","runmodule.php?module=lonnycastle&op=bathroom");
}
?>