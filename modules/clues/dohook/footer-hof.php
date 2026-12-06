<?php
	if ($op=="" && get_module_pref("start")==1 && get_module_pref("solved")==0 && get_module_setting("left")>0 && get_module_setting("involved")>=7){
		$turns=get_module_setting("turns");
		addnav("Mystery Research");
		addnav("Ask about the Weapon","runmodule.php?module=clues&op=research&op2=weapon&op3=7");
		addnav("Ask about the Location","runmodule.php?module=clues&op=research&op2=location&op3=7");
		addnav("Ask about the Assailant","runmodule.php?module=clues&op=research&op2=person&op3=7");
		if (get_module_pref("turns")<3) addnav(array("Chat with the Archivist for `^%s `@%s",$turns,translate_inline($turns>1?"turns":"turn")),"runmodule.php?module=clues&op=research&op2=chat&op3=7");
	}
	addnav("Warrior Rankings");
	addnav("Detectives", "runmodule.php?module=clues&op=hof");
?>