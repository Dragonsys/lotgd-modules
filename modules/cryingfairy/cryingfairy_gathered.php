<?php

	output("`n`c`b`%Lexa's Machine`c`b`n`%");
	if ($op2==""){
		output("Lexa looks over the `iMaterials List`i and looks back up at you.  She smiles happily.");
		output("`n`n`5'You've done it! You've gathered everything I need to make the machine!'`% You beam with pride at your accomplishment.");
		addnav("Continue","runmodule.php?module=cryingfairy&op=gathered&op2=continue");
		increment_module_pref("points",10);
		output("`n`n`n`c`&You gain 10 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
	}else{
		output("`5'Now all we have to do is put it together!' `%Lexa explains.");
		output("`n`nYou look at her in astonishment. `#'You mean I haven't done enough already? Who are you kidding?!?!'`% you exclaim.");
		output("`n`nLexa gives you a pleading look.  `5'I can't possible move all these materials by myself.  If you don't help, I'll NEVER finish the machine.  It's SO important!!'`%");
		output("`n`nYou ask how much time it's going to take and Lexa does some quick math in her head.");
		output("`n`n`5'If you can spend about `@%s turns`5 I'm SURE we can finish this,' `% she says",get_module_setting("turns"));
		addnav("Continue","runmodule.php?module=cryingfairy&op=enter");
	}
?>