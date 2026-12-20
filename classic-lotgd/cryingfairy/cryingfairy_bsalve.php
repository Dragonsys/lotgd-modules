<?php
	page_header("The Inn");
	output("`c`b`5The Inn`c`b`n");
	if (get_module_pref("salve")==2 && $op2==""){
		output("The bartender welcomes you back. `%'Ready to give it another try?'");
		addnav("Pick a Number");
		addnav("1","runmodule.php?module=cryingfairy&op=bsalve&op2=1");
		addnav("2","runmodule.php?module=cryingfairy&op=bsalve&op2=2");
		addnav("3","runmodule.php?module=cryingfairy&op=bsalve&op2=3");
		addnav("4","runmodule.php?module=cryingfairy&op=bsalve&op2=4");
		addnav("5","runmodule.php?module=cryingfairy&op=bsalve&op2=5");
	}elseif (get_module_pref("salve")==1){
		output("The bartender asks what you want and you explain how you need some pure alcohol for the healer.");
		output("`n`n`%'Pure alcohol, huh? Well, that's pretty specail stuff.  I tell you what, I'll give it to you if you can do 1 thing.'");
		output("`n`n`5You ask him what the game is, and he explains that he'll think of a number between 1 and 5; if you can guess the number you can have the alcohol.");
		addnav("Pick a Number");
		addnav("1","runmodule.php?module=cryingfairy&op=bsalve&op2=1&op3=1");
		addnav("2","runmodule.php?module=cryingfairy&op=bsalve&op2=2&op3=2");
		addnav("3","runmodule.php?module=cryingfairy&op=bsalve&op2=3&op3=3");
		addnav("4","runmodule.php?module=cryingfairy&op=bsalve&op2=4&op3=4");
		addnav("5","runmodule.php?module=cryingfairy&op=bsalve&op2=5&op3=5");
		set_module_pref("salve",2);
		increment_module_pref("points",1);
		output("`n`n`n`c`&You gain 1 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
	}
	if ($op2>0){
		$guess=e_rand(1,5);
		if ($op3>0){
			if ($op2==5) $guess=1;
			else $guess=$op2+1;
		}
		if ($guess!=$op2){
			output("`%'Oh, I'm so sorry.  I was thinking of the number `^%s`%.  You can try again tomorrow,'`5 he says.",$guess);
			output("It looks like you don't have any choice in this.");
			set_module_pref("salve",3);
		}else{
			output("`%'Ah, Excellent! You have guessed correctly!'`5 says the bartender.");
			output("`n`nHe takes out the bottle of alcohol and hands it to you.  You graciously accept it with a smile.");
			output("`n`nTime to go back to the healer so you can get your salve!");
			set_module_pref("salve",4);
			increment_module_pref("points",1);
			output("`n`n`n`c`&You gain 1 quest point!`n");
			output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
		}
	}
	addnav("Return");
	addnav("Return to the Inn","inn.php");
?>