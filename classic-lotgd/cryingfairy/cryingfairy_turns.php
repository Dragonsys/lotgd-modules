<?php
	output("`n`c`b`%Lexa's Machine`c`b`n`%");
	if ($op2==""){
		$turns = httppost('turns');
		if ($turns<0) $turns=0;
		if ($turns>$session['user']['turns']) $turns=$session['user']['turns'];
		if ($turns>get_module_setting("turns")-get_module_pref("turns")) $turns=get_module_setting("turns")-get_module_pref("turns");
		if ($turns>get_module_setting("maxturns")-get_module_pref("turnstoday")) $turns=get_module_setting("maxturns")-get_module_pref("turnstoday");
		if ($turns==0){
			output("`%Lexa looks at you strangely.  `5'Why would you tease me like that? You said you would help me work on building the machine today.  How can you do that without spending any `@turns`5?'`% she asks.");
			addnav("Return to the Internet","forest.php");
		}else{
			increment_module_pref("turns",$turns);
			$session['user']['turns']-=$turns;
			increment_module_pref("turnstoday",$turns);
			output("`%You work very hard building the machine for `^%s `@%s`%.  Many times you don't know exactly what you're doing so Lexa continually gives you instructions.",$turns,translate_inline($turns>1?"turns":"turn"));
			if (get_module_pref("turns")>=get_module_setting("turns")){
				output("`%With one last effort, you step back. You look over to see Lexa smiling in glee; giddy as a school girl.");
				output("`n`nYou've finished building the machine and you finally get a chance to take a long look at it.");
				addnav("Continue","runmodule.php?module=cryingfairy&op=turns&op2=continue");
			}else{
				output("`5'Thank you so much.  I'm sure we can finish this in only `^%s`@ more %s`5,'`% Lexa says.",get_module_setting("turns")-get_module_pref("turns"),translate_inline(get_module_setting("turns")-get_module_pref("turns")>1?"turns":"turn"));
				if (get_module_pref("turnstoday")<get_module_setting("maxturns"))addnav("Spend More Turns","runmodule.php?module=cryingfairy&op=enter");
				addnav("Return to the Internet","forest.php");
			}
			increment_module_pref("points",$turns);
			output("`n`n`n`c`&You gain %s quest %s!`n",$turns,translate_inline($turns>1?"points":"point"));
			output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
		}
	}elseif ($op2=="continue"){
		output("`%The `qwood struts`% of the machine give it the shape of the top hemisphere of a dueodecahedron. Each strut is secured to a `5block of stone`% making it a very sturdy structure.");
		output("The `)iron ore`% was used for nails and fasteners.  The `Qcopper`% was used for wiring; the nature of which you cannot even begin to fathom.");
		output("`n`nStrange ruins decorate the whole structure; each written in `&mithril`%; a technique used only in the most powerful of magic.");
		output("The door of the machine is open enough for you to peer inside.  You can see an altar.  On the alter is the `^pure gypsum sand`% which was poured over a heavy liquid which you realize is a treated form of the `\$anesthetic salve`% from the healer.");
		increment_module_pref("points",10);
		output("`n`n`n`c`&You gain 10 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
		addnav("Continue","runmodule.php?module=cryingfairy&op=turns&op2=continue2");
	}elseif ($op2=="continue2"){
		output("`%You reflect for a moment and realize that Lexa is holding the `!Magic Jewel`% and the `#Unicorn Horn`%.  You're not sure what roles those two items have in the function of the machine so you ask.");
		output("`n`n`5'Oh, yes, well, the `!Jewel`5 needs to be placed into the sand on the altar.  I need the `#Unicorn horn`5 to trigger the magic for the machine to work,' `%she tells you.");
		output("`n`nYou contemplate everything and have so many questions you don't know where to begin.  Instead, Lexa speaks before you can articulate anything.");
		output("`n`n`5'I need you to help one more time.  You have to place the `!Jewel`5 on the altar for me.  The spell cannot work if you don't.'");
		output("`n`n`%You have a flash of all the suspicious actions of Lexa and you're suddenly hesitant. What will you do next?");
		addnav("Go Research","runmodule.php?module=cryingfairy&op=turns&op2=research");
		addnav("Place the Jewel","runmodule.php?module=cryingfairy&op=enter");
		set_module_pref("agreed",4);
	}elseif ($op2=="research"){
		output("`%You explain to Lexa that you have to go to  the bathroom first and that you have to go wash your hair and that you forgot to feed the dog and and and...");
		output("`n`nA plethora of excuses spew from your mouth as you leave.  You realize that your best bet is to go to the `7Library`% and do some research on what this machine could do.");
		output("`n`nAs you make a hasty retreat, you hear Lexa yell to you `5'Please hurry back, I still need your help!'");
		addnav("Return to the Internet","forest.php");
	}
?>