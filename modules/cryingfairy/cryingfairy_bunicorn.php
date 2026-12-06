<?php
	page_header("The Shady Character");
	output("`c`b`5The Shady Character`b`c`&`n");
	if (get_module_pref("unicorn")==3){
		output("You can't believe your luck.  That stranger that stole all your money and kept the `#Unicorn Horn`& is still hanging around!");
		addnav("Attack the Stranger","runmodule.php?module=cryingfairy&op=attack");
		addnav("Return to Vic's Aide's House","runmodule.php?module=raide");
	}else{
		output("The shady looking character pulls you close.");
		output("`)'I hear you're looking for a unicorn horn,'`& he says.  He pulls out a pointed object.");
		output("`)'Guaranteed finest `#unicorn horn`) you can find,'`& he explains`n`n");
		output("You ask if you can have it and he laughs.");
		if (get_module_pref("unicornpay")==0) output("`)'Sure, you can have it for `^%s gold`). I tell ya what; I even have installment plans.'",get_module_setting("unicorn"));
		else output("`)'You only have to pay `^%s more gold`) and it can be yours.'",get_module_setting("unicorn")-get_module_pref("unicornpay"));
		addnav("Return to Vic's Aide's House","runmodule.php?module=raide");
		output("<form action='runmodule.php?module=cryingfairy&op=upay' method='POST'>",true);
		output("<input name='pay' id='pay'><input type='submit' class='button' value='Pay'></form>",true);
		addnav("","runmodule.php?module=cryingfairy&op=upay");
	}
?>