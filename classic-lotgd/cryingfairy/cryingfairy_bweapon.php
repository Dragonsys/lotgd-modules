<?php
	page_header("Weapons Store");
	output("`n`c`b`&General Weapons Store`b`c`7");
	output("Realizing that this is the perfect opportunity to obtain the `!Magic Jewel`7, you hand over your %s`7 and receive a `^stick`7 in compensation.",$session['user']['weapon']);
	$session['user']['weapon']="Stick";
	output("`n`nThe store owner looks it over with a smile and hands you the `!Magic Jewel`7.`n`nNow you can return to `%Lexa`7!");
	$session['user']['attack']-=$session['user']['weapondmg'];
	$session['user']['weaponvalue']=1;
	$session['user']['weapondmg'] = 1;
	$session['user']['attack']++;
	set_module_pref("jewel",1);
	increment_module_pref("points",3);
	output("`n`n`n`c`&You gain 3 quest point!`n");
	output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
	addnav("Return to the Storefront","weapons.php");
?>