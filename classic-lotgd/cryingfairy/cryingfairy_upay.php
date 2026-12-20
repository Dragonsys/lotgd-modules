<?php
	page_header("The Shady Character");
	output("`c`b`5The Shady Character`b`c`&`n");
	$pay = httppost('pay');
	if ($pay<0) $pay=0;
	if ($pay>$session['user']['gold']) $pay=$session['user']['gold'];
	if ($pay>get_module_setting("unicorn")-get_module_pref("unicornpay")) $pay=get_module_setting("unicorn")-get_module_pref("unicornpay");
	if ($pay==0){
		output("`&The stranger gets a little upset with you. `)'I don't have time for games. Either you got the `^gold`) or you don't.'");
		addnav("Return","runmodule.php?module=raide");
	}else{
		$session['user']['gold']-=$pay;
		increment_module_pref("unicornpay",$pay);
		debuglog("paid $pay gold towards a unicorn horn.");
		if (get_module_pref("unicornpay")>=get_module_setting("unicorn")){
			output("You give all the `^gold`& that the man is asking for.  There seems to be a chance that he's going to run off so you draw your %s`& and demand the horn.",$session['user']['weapon']);
			output("`n`nNo such luck.  He's going to steal it!");
			increment_module_pref("points",1);
			output("`n`n`n`c`&You gain 1 quest point!`n");
			output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
			addnav("Attack the Stranger!","runmodule.php?module=cryingfairy&op=attack");
		}else{
			output("You give `^%s gold`& to the strange man as part of your installment plan.",$pay);
			output("`n`n`)'Very nice.  You only owe `^%s more gold`) and you'll have yourself a genuine `#unicorn horn`),'`& he tells you.",get_module_setting("unicorn")-get_module_pref("unicornpay"));
			addnav("Pay More","runmodule.php?module=cryingfairy&op=bunicorn");
			addnav("Return","runmodule.php?module=raide");
		}
	}
?>