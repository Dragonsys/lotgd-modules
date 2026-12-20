<?php
	output("`c`b`&The Castle Chapel`0`b`c`n`n");
	output("You look around the Chapel, you see an altar, some pewes, a stoup, a confesional, and");
	output("prayer candles.  The Chapel is very beautiful and serene.`n`n");
	if (get_module_pref('pqspecial') == 1) output("There is a priest in the confessional.`n`n");
	if (get_module_pref('pqspecial') == 0) output("The Confessional is empty.`n`n");
	modulehook("castlechapel",$texts);
if ($op2 == ""){
	if (is_module_active('alignment')) {
		output("`n`n`c`7You see a list of the Warriors in the Village:`n`n`^");
		$evil=get_module_setting("min-num","alignment");
		$good=get_module_setting("max-num","alignment");
		$range=$good-$evil;
		$sql = "SELECT acctid,name FROM ".db_prefix("accounts")."";
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			$howgood = get_module_pref("alignment","alignment",$row['acctid']);
			$isevil = $row['name'];
			if ($howgood >= $good) output("%s`7 is a saint.`^`n",$isevil);
			elseif ($howgood >= ($range*.86)+$evil) output("%s`7 is a wonderful person.`^`n",$isevil);
			elseif ($howgood >= ($range*.72)+$evil) output("%s`7 is a very nice person.`^`n",$isevil);
			elseif ($howgood >= ($range*.57)+$evil) output("%s`7 is a nice person.`^`n",$isevil);
			elseif ($howgood >= ($range*.43)+$evil) output("%s`7 is okay.`^`n",$isevil);
			elseif ($howgood >= ($range*.28)+$evil) output("%s`7 is not very nice.`^`n",$isevil);
			elseif ($howgood >= ($range*.14)+$evil) output("%s`7 is a bad person.`^`n",$isevil);
			elseif ($howgood > $evil) output("%s`7 is an evil person.`^`n",$isevil);
			else output("%s`7 is the spawn of the devil himself.`^`n",$isevil);
	}
		output_notl("`c");
	}
	if (get_module_pref('pqspecial') == 1) addnav("Confess your sins","runmodule.php?module=lonnycastle&op=chapel&op2=confess");
	if (get_module_pref('searches') > 0) addnav("Check the Garbage","runmodule.php?module=lonnycastle&op=chapel&op2=garbage");
	addnav("Great Hall","runmodule.php?module=lonnycastle");
}
if ($op2 == "garbage"){
	if (e_rand(1,100) > 90){
		output("`4The town gossip see's you digging through the garbage!`n");
		output("`4Now everyone is going to know!`n");
		output("`4You lose 1 Charm!`n`n");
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
	addnav("Continue","runmodule.php?module=lonnycastle&op=chapel");
}
if ($op2 == "confess"){
	if ($op3 == "go"){
		set_module_pref('pqspecial',0);
		$session['user']['turns']-=5;
		if (is_module_active('alignment')) {
			increment_module_pref("alignment",10,"alignment");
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
		if (get_module_pref('alignment','alignment') >= get_module_setting("max-num","alignment")){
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
		output("`7Confessing Your Sins takes the time of `@5 forest fights`7.`n");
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