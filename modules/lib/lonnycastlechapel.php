<?php
	output("`c`b`&The Castle Chapel`0`b`c`n`n");
	output("You look around the Chapel, you see an altar, some pewes, a stoup, a confesional, and`n");
	output("prayer candles.  The Chapel is very beautiful and serene.`n");
	if (get_module_pref('pqspecial') == 1) output("There is a priest in the confessional.`n");
	if (get_module_pref('pqspecial') == 0) output("The Confessional is empty.`n");
	modulehook("castlechapel",$texts);
	if ($op2 == ""){
	if (is_module_active('alignment')) {
	output("`7You see a list of the Warriors in the Village.`n");
	$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
	$result = db_query($sql);
	for ($i=0;$i<db_num_rows($result);$i++){
    $row = db_fetch_assoc($result);
    $howgood = get_align($row['acctid']);
    if ($howgood > 100){
	$isevil = $row['name'];
	output("%s`7 is a saint.`6`n",$isevil);
	}
    if ($howgood > 79 and $howgood < 99){
	$isevil = $row['name'];
	output("%s`7 is a wonderful person.`6`n",$isevil);
	}
    if ($howgood > 69 and $howgood < 80){
	$isevil = $row['name'];
	output("%s`7 is a very nice person.`6`n",$isevil);
	}
	if ($howgood > 59 and $howgood < 70){
	$isevil = $row['name'];
	output("%s`7 is a nice person.`6`n",$isevil);
	}
	if ($howgood > 49 and $howgood < 60){
	$isevil = $row['name'];
	output("%s`7 is okay.`6`n",$isevil);
	}
	if ($howgood > 39 and $howgood < 50){
	$isevil = $row['name'];
	output("%s`7 is not very nice.`6`n",$isevil);
	}
	if ($howgood > 29 and $howgood < 40){
	$isevil = $row['name'];
	output("%s`7 is a bad person.`6`n",$isevil);
	}
	if ($howgood > 9 and $howgood < 30){
	$isevil = $row['name'];
	output("%s`7 is an evil person.`6`n",$isevil);
	}
	if ($howgood < 10){
	$isevil = $row['name'];
	output("%s`7 a the spawn of the devil himself.`6`n",$isevil);
	}	
}
}
	if (get_module_pref('pqspecial') == 1) addnav("Confess your sins","runmodule.php?module=lonnycastle&op=chapel&op2=confess");
	if (get_module_pref('searches') > 0) addnav("Check the Garbage","runmodule.php?module=lonnycastle&op=chapel&op2=garbage");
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
		addnav("Continue","runmodule.php?module=lonnycastle&op=chapel");		
	}
	else{
		output("nothing.`n");
		addnav("Continue","runmodule.php?module=lonnycastle&op=chapel");
}
}
if ($op2 == "confess"){
	if ($op3 == "go"){
		set_module_pref('pqspecial',0);
		$session['user']['turns']-=5;
		if (is_module_active('alignment')) {
			align("10");
		}
		output("You step into the confessional and sit down.`n");
		output("`7The Priest says: `3\"Welcome my child, are you ready to confess your sins.\"`n");
		output("`7You say: `#\"Yes Father.\"`n");
		output("`7The Priest says: `3\"Go ahead child.\"`n");
		output("`7You say: `#\"Forgive me father for I have sinned.\"`n");
		output("`7You say: `#\"I have slain many forest creatures, stolen from others, and have slain\"`n");
		output("`7You say: `#\"other warriors.  I have had many evil thoughts, I was even\"`n");
		output("`7You say: `#\"considering stealing from this castle.  I drank ale at the inn,\"`n");
		output("`7You say: `#\"and had a good time.  Can you forgive me Father?\"`n");
		output("`7The Priest says: `3\"Yes my child, say 3 hail Marys and give to the Church\"`n`n");
		output("`7You feel like a better person.`n");
		addnav("Continue","runmodule.php?module=lonnycastle&op=chapel");
		if (get_module_pref('alignment','alignment') > 100){
			$name=$session['user']['name'];
			addnews("%s `7was awarded the title of Saint for being such a good person!",$name);
			$newtitle="Saint";
			require_once("lib/names.php");
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			output("For being such great person you have been awarded the title of Saint`n");
		}
	}else{
	output("`7Confessing Your Sins takes the time of 5 forest fights`n");
	if ($session['user']['turns']<5){
		output("`7You haven't enough forest fights left for confession.`n");
		addnav("Continue","runmodule.php?module=lonnycastle&op=chapel");
	}else{
		output("`7Would you like to confess your sins?`n");
		addnav("`2Yes","runmodule.php?module=lonnycastle&op=chapel&op2=confess&op3=go");
		addnav("`4No","runmodule.php?module=lonnycastle&op=chapel");
	}
}
}
?>