<?php
	include("battle.php");  
	if ($victory){
		$expbonus=$session['user']['dragonkills']*4;
		$expgain =($session['user']['level']*44+$expbonus);
		$session['user']['experience']+=$expgain;
		output("`n`&You handily defeat the `)Shady Stranger`& but you're still mad that he would try to steal from you.`n`n");
		output("You go through his things and grab the `#Unicorn Horn`& which is rightfully yours.  Just for good measure, you go through his pockets trying to find all the gold he has.");
		output("Despite having given him all that money, he only has `^1000 gold`&.");
		$session['user']['gold']+=1000;
		debuglog("gained 1000 gold and $expgain experience by defeating a Shady Character for the Crying Fairy Quest.");
		output("`n`n`&You gain `^1000 gold`&, `#%s experience`&, and the `#Unicorn Horn`&.`n`n",$expgain);
		set_module_pref("unicorn",4);
		increment_module_pref("points",2);
		output("`n`n`n`c`&You gain 2 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
		addnav("Continue","runmodule.php?module=raide");
		strip_buff("shady");
	}elseif($defeat){
		require_once("lib/taunt.php");
		$taunt = select_taunt_array();
		$exploss = round($session['user']['experience']*.1);
		output("`n`&The `)Shady Stranger`& gives you a thorough thrashing.  He laughs and doesn't even seem intimidated at you.");
		output("`n`n`#'I'm going to get you!' `& you exclaim before the light dims.  The last words you hear are from him.");
		output("`n`n`)'I'll be waiting for you.  You don't scare me in the least.'");
		output("`n`n`&He steals all your gold.`n");
		output(" You lose `^%s `&experience.`n",$exploss);
		output("`n`c`bYou may begin fighting again tomorrow.`c`b");
		addnav("Daily news","news.php");
		$session['user']['experience']-=$exploss;
		$session['user']['alive'] = false;
		$session['user']['hitpoints'] = 0;
		$session['user']['gold']=0;
		set_module_pref("unicorn",2);
		strip_buff("shady");
		addnews("%s `&was killed by a `)Shady Character`&.",$session['user']['name'],$taunt);
		debuglog("was killed by a shady character and lost all gold and $exp experience in the Crying Fairy Quest.");
	}else{
		require_once("lib/fightnav.php");
		fightnav(true,false,"runmodule.php?module=cryingfairy");
	}
?>