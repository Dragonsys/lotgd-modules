<?php
	page_header("Lexa's Quest");
	output("`n`c`b`^Lexa's Quest`^`c`b`n`^");
	$researchs=get_module_setting("research");
	if ($op2==""){
		if (get_module_pref("researched")==0){
			output("You find some research archives that you hadn't previously seen before.`n`n");
			if (get_module_pref("research")==0){
				output("You will need to spend `@%s turns`^ on each material to try to understand what Lexa is doing.",$researchs);
				output("`n`nYou realize you should start by trying to figure out why `%Lexa`^ would need all the `qwood`^.");
				addnav("Spend Turns");
				addnav("Research Wood","runmodule.php?module=cryingfairy&op=research&op2=1");
			}else{
				$array=array("","","`5Stone","`&Mithril","`QCopper","`)Iron Ore","an `\$Anesthetic Salve","`^Gypsum Sand","the `!Magic Jewel","a `#Unicorn Horn");
				$turns=get_module_pref("research")+1;
				output("You return to the `7Library`^ for more research.");
				output("`n`nAre you ready to read more on the magical properties of %s`^?",$array[$turns]);
				addnav("Materials");
				addnav("Research","runmodule.php?module=cryingfairy&op=research&op2=$turns");
			}
		}else output("You've done enough research for today.  Go outside. Play. You kids now adays need to get some fresh air. Come back tomorrow.");
	}else{
		if ($session['user']['turns']<$researchs) output("You don't have enough turns to do any research today.");
		else{
			output("You spend `@%s turns `^reading.`n`n",$researchs);
			if ($op2==1){
				output("You pour through the scrolls that refer to Fairy Magic and Buildings made of `qwood`^.");
				output("`n`nYour research leads you to believe that a `qwooden`^ structure in the form of a 1/2 duodecahedron is one of the most powerful forms used for control magic.");
				output("Other than that, you don't find out much.");
			}elseif ($op2==2){
				output("You find an amazing article about the circulation of magic when a form is built on a foundation of `5stone`^ rather than soil.");
				output("`n`nFrom the best you can tell, all the information you're finding tells you that this helps make spells irreversible.");
			}elseif ($op2==3){
				output("`&Mithril`^, on of the most powerful rune magic metals, is used to focus magic.  For some reason, it is mainly used for spells used against sentient creatures.  It doesn't seem to have any function for controlling other animals or plants.");
			}elseif ($op2==4){
				output("`QCopper`^, when used as a conduit of magic, makes a spell difficult to counter.");
			}elseif ($op2==5){
				output("From all you can tell, there are no uses of `)Iron Ore`^ in magic spells.  It seems like sometimes you just need a nail to hold a piece of wood together.");
			}elseif ($op2==6){
				output("Oddly, there's nothing in any of the books about the `\$Anesthetic Salve`^ for use in magic. Obviously, it has wonderful utilitarian uses to numb injuries to the point where a person feels no pain at all. Beyond that you don't know what it would be used for.");
			}elseif ($op2==7){
				output("The research is becoming more tedious and it seems like you're finding less and less useful information. From the best you can gather, `bGypsum Sand`b has a calming effect on people.  Perhaps that's why people like beaches so much.");
			}elseif ($op2==8){
				output("There is almost no information in the archives specific to the `!Magic Jewel`^ that you gave to `%Lexa`^.  It turns out to be a frustrating day of research.");
			}elseif ($op2==9){
				output("`#Unicorn Horns`^ are used much like magic wands are; to focus and target magical energy. The most important finding is that `#Unicorn Horns`^, although many times more powerful than magic wands, can only be used once.  After that, their energy is drained.");
				output("`n`nIt seems like whatever this machine is, `%Lexa's`^ only planning on using it once.");
				output("`n`nYou've learned bits and pieces of information, but you're still not sure what `%Lexa's `^master plan is.  There doesn't seem to be much else to do but to go back to `%Lexa`^ to find out.");
			}
			$session['user']['turns']-=$researchs;
			debuglog("spent $researchs turns researching the materials in the machine for Lexa.");
			increment_module_pref("research",1);
			increment_module_pref("points",2);
			output("`n`n`n`c`&You gain 2 quest points!`n");
			set_module_pref("researched",1);
			output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
		}
	}
	addnav("Return");
	addnav("Back to the Library","runmodule.php?module=library&op=enter");
?>