<?php
	$rand=e_rand(180,224)/100;
	$badguy = array(
		"creaturename"=>"`)Shady Stranger",
		"creaturelevel"=>16,
		"creatureweapon"=>"a sharp dagger",
		"creatureattack"=>$session['user']['attack']*2,
		"creaturedefense"=>$session['user']['defense']*2,
		"creaturehealth"=>round($session['user']['maxhitpoints']*$rand),
		"type"=>"cryingfairy");
	$session['user']['badguy']=createstring($badguy);
	apply_buff('shady',array(
		"name"=>"Shadows",
		"roundmsg"=>"The Shady Stranger summons six slick shadows to slice you!",
		"effectmsg"=>"`)You are hit by one of the shadows for `4{damage}`) points!",
		"effectnodmgmsg"=>"You dodge one of the shadows!",
		"rounds"=>20,
		"wearoff"=>"The sun disperses the shadows!",
		"minioncount"=>6,
		"maxgoodguydamage"=>$session['user']['level'],
		"schema"=>"cryingfairy"
	));
	
	require("cryingfairy_fight.php");
?>