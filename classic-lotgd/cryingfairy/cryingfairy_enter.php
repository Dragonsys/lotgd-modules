<?php
	output("`n`c`b`%Lexa's Machine`c`b`n`%");
	if (get_module_pref("agreed")==1){
		output("This being the first time here, you look around carefully and see the beginning shell of a very fancy looking machine.");
		output("`n`nThere are large gaps in it; hopefully to be filled with the materials you have to gather.");
		increment_module_pref("points",1);
		set_module_pref("agreed",2);
		output("`n`n`n`c`&You gain 1 quest point!`n");
		output("You now have 3 of 150 Possible Points`c`n`n");
		addnav("Continue","runmodule.php?module=cryingfairy&op=enter");
	}elseif (get_module_pref("agreed")==2){
		output("`%You walk over to the Machine that Lexa's working on.");
		output("She looks up and smiles at you and you feel all the more eager to get the project completed.");
		output("Lexa has put up a billboard with a list of materials that she needs and how much she has.");
		output("`5'Do you have some of the materials I need?'`% she asks.");
		addnav("Options");
		addnav("Bulletin Board","runmodule.php?module=cryingfairy&op=bulletin");
		addnav("Give Materials","runmodule.php?module=cryingfairy&op=give");
		addnav("Leave");
		addnav("Return to the Internet","forest.php");
	}elseif (get_module_pref("agreed")==3){
		if (get_module_pref("turnstoday")>=get_module_setting("maxturns")){
			output("`%Lexa smiles as you come to help build the machine. `5'I'm so glad you came.  Unfortunately, we can't do any more building today until I finish some spells.  Come back tomorrow, okay?'`% she says.");
		}else{
			output("`%Lexa looks at you expectantly.  `5'I'm so happy you're going to help me put this together. Thank you!'");
			output("`%You look around.");
			if (get_module_pref("turns")==0) output("Yes, this is going to take a lot of work.  You need to put in `^%s`@ turns`% to finish it.",get_module_setting("turns"));
			elseif(get_module_pref("turns")<10) output("You have some of it assembled, but it's still going to take another `^%s `@turns`% to finish it.",get_module_setting("turns")-get_module_pref("turns"));
			elseif(get_module_pref("turns")<25) output("You have a good start going.  Keep it up and you'll be finished in `^%s `@turns`%.",get_module_setting("turns")-get_module_pref("turns"));
			elseif(get_module_pref("turns")<40) output("You're more than half way done.  Just another `^%s `@turns`% and you'll be done.",get_module_setting("turns")-get_module_pref("turns"));
			else output("You're so close.  Are you ready to put in the last `^%s `@%s`% to finally finish it?",get_module_setting("turns")-get_module_pref("turns"),translate_inline(get_module_setting("turns")-get_module_pref("turns")>1?"turns":"turn"));
			output("`n`nHow many turns would you like to spend?  Remember, you can only spend `^%s`@ turns`% a day building the machine.",get_module_setting("maxturns"));
			output("<form action='runmodule.php?module=cryingfairy&op=turns' method='POST'>",true);
			output("<input name='turns' id='turns'><input type='submit' class='button' value='Spend Turns'></form>",true);
			addnav("","runmodule.php?module=cryingfairy&op=turns");
			addnav("Leave");
		}
		addnav("Return to the Internet","forest.php");
	}elseif (get_module_pref("agreed")==4){
		output("`5'Are you ready to place the `!Magic Jewel`5?'`% asks Lexa.`n`n");
		if (get_module_pref("research")<9){
			output("You have not completed researching at the `7Library`%.  You still have a chance to go do some reading if you want.");
		}else{
			output("You've done your research as well as you can; all that's left is to finish Lexa's Game.");
		}
		addnav("Place the Jewel","runmodule.php?module=cryingfairy&op=jewel");
		addnav("Return to the Internet","forest.php");
	}elseif (get_module_pref("agreed")==5){
		if (get_module_pref("wait")>=get_module_setting("wait")){
			output("`%You go back to the Machine and Lexa sees you approach.  She's suprisingly warm in greeting you; it's almost as if she forgot about your departure last time.");
			output("`n`nIt's time to take revenge and you agree to help her with her machine. The problem is that you have no clue what you're going to do!");
			output("`n`nLexa comes over to hand you the `!Magic Crystal`%.");
			set_module_pref("agreed",4);
			set_module_pref("wait",0);
			addnav("Continue","runmodule.php?module=cryingfairy&op=enter");
		}else{
			output("`%You think about going to confront Lexa, but you know you should probably wait another `^%s`% days.",get_module_setting("wait")-get_module_pref("wait"));
		}
		addnav("Return to the Internet","forest.php");
	}
?>