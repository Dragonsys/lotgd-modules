<?php
	page_header("Healer");
	output("`c`b`&Healing Salves`c`b`n`7");
	if (get_module_pref("salve")==0){
		output("You ask the healer for an `\$Anesthetic Salve`7.  He finds your request amusing and leaves to check the stocks.");
		output("`n`nSeveral minutes later, he returns empty handed. `@'Well, I do have a jar of it, but it's my last one.  The only way I'd trade it would be for something more precious.'");
		output("`n`n`7You ask what he wants and he explains that the bartender has a bottle of 100% alcohol that he'd be willing to trade.");
		set_module_pref("salve",1);
		increment_module_pref("points",1);
		output("`n`n`n`c`&You gain 1 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
	}elseif (get_module_pref("salve")==1 || get_module_pref("salve")==2 || get_module_pref("salve")==3){
		output("The healer asks if you have the bottle of alcohol but you tell him not yet.  He reminds you to go talk to the barkeeper.");
	}elseif ( get_module_pref("salve")==4){
		output("You call to the healer and show him the bottle of alcohol.  He smiles happily and goes to the back room; returning quickly with a `\$Jar of Anesthetic`7.");
		output("`n`nYou've got the jar! Time to go back to `%Lexa's Machine`7!");
		increment_module_pref("points",1);
		set_module_pref("salve",5);
		output("`n`n`n`c`&You gain 1 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
	}
	addnav("Return to the Internet","forest.php");

?>