<?php
	output("`n`c`b`%Lexa's Machine`c`b`n`%");
	if ($op2==""){
		if (get_module_pref("research")>=9){
			output("`%Lexa asks you to take the `!Magic Jewel`% and place it on the pedastal.  You instantly sense something very wrong.  There's a bead of sweat that runs down Lexa's forehead and her hand shakes very slightly.");
			output("`n`nYou try to think of a way to trick Lexa but nothing seems possible right now.  Instead, you accept the `!Magic Jewel`% and act eager to work with her.");
			output("`n`n`5'Remember, it's very delicate, so do NOT drop it.  You'll need to plunge your arm down deep through the sand.");
			output("At the bottom you'll feel a slot to place the `!Jewel`5.  Once you've done that, just hold it there so I can cast the spell.  You'll be my slav... err... I mean... saviour.'");
			addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=resj1");
		}else{
			output("`%Trusting Lexa, you agree to place the `!Magic Jewel`% into the pedastal.");
			output("`n`nLexa looks extremely excited and hands you the `!Jewel`%.  `5'Remember, it's very delicate, so do NOT drop it.  You'll need to plunge your arm down deep through the sand.");
			output("At the bottom you'll feel a slot to place the `!Jewel`5.  Once you've done that, just hold it there so I can cast the spell.  You'll be my slav... err... I mean... saviour.'");
			addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=noresj1");
		}
	}elseif ($op2=="noresj1"){
		output("`%You take the `!Jewel`% and start to walk towards the machine.  You get to the threshold and your mind starts to scream at you.");
		output("`n`n`iRUN AWAY!!`i`n`n");
		output("The impulse is overwhelming.");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=noresj2");
	}elseif ($op2=="noresj2"){
		output("`%You turn to see Lexa holding the `#Unicorn Horn`% and her eyes are shrouded dark.  A sinister aura surrounds her and you start to realize that your life may be at risk.");
		output("`n`n`5'Go on, you're almost there!'`% she urges.");
		output("Your legs lock up.  You can't. You drop the `!Jewel`%  and start to run.");
		output("`n`n`5'COWARD! You won't get away so easily!'`% Lexa cries.");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=noresj3");
	}elseif ($op2=="noresj3"){
		output("`%A sharp pain strikes you in the back and you can glance backwards only long enough to see Lexa's hands as they finish the motions to cast a spell.  Your feet carry you but the pain is spreading.");
		output("`n`nFinally, you're away from the machine and the danger.");
		output("`n`nYou have to sit down and think this through carefully.");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=noresj4");
	}elseif ($op2=="noresj4"){
		output("`%Clearly, this is more dangerous than you ever anticipated. Your muscles ache throughout your body.  The spell that Lexa cast on you takes hold and you can barely stand.");
		output("The safest bet is probably to give Lexa about %s days off; check back and see if she'll let you try again.",get_module_setting("wait"));
		output("`n`nHowever, next time you'll be prepared!");
		$rounds=min(10*get_module_setting("research")*(9-get_module_pref("research")),300);
		apply_buff('lexacurse',array(
			"name"=>"Lexa's Curse",
			"rounds"=>$rounds,
			"wearoff"=>"`4Lexa's curse fades!",
			"atkmod"=>.5,
			"defmod"=>.5,
			"survivenewday"=>1,
			"roundmsg"=>"You can barely function under Lexa's Curse.",
		));
		set_module_pref("agreed",5);
		addnav("Return to the Internet","forest.php");
	}elseif($op2=="resj1"){
		output("`%You take the `!Jewel`% and start to walk towards the machine.  You get to the threshold and turn to glance at Lexa.");
		output("`n`nShe pulls out the `#unicorn horn`% and aims it at the machine, sending you on. `5'Keep going. You know what you have to do,'`% she urges.");
		output("`n`nAs you cross into the machine, the room seems to grow unnaturally dark.  The sand in the pedastal has a strange glow.");
		output("`n`nYou stop and you suddenly realize you don't have a plan. What can you do??");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=resj2");
	}elseif($op2=="resj2"){
		output("`%Still not having a plan, you stare at the pedastal for what seems like hours.  Soon enough, Lexa walks over to you.");
		output("`n`n'`5What are you doing? Why aren't you putting the `!crystal`5 into the sand?'`% she asks.");
		output("`n`nShe pantomines the action and you suddenly realize exactly what you have to do.");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=resj3");
	}elseif($op2=="resj3"){
		output("`%With the slowest of movements you let the `!crystal`% slip from your hands onto the ground and you hold your breath.");
		output("`n`nLexa is appalled and screams, `5'What are you doing? That `!crystal`5 is very fragile! Did you break it?!?'`%");
		output("`n`nShe runs over to it and picks it up gently and starts to look at it carefully. You make your move!");
		output("`n`nSuddenly, you're behind her. Before she has a chance to react, you've grabbed the arm holding the `!crystal`% and wrench the `@unicorn horn`% out of the other!");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=resj4");
		increment_module_pref("points",4);
		output("`n`n`n`c`&You gain 4 quest points!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
	}elseif($op2=="resj4"){
		output("`%Using all your strength, you twist Lexa's arm and drive it into the sand.  Lexa, so stunned at the turn of events, barely struggles.");
		output("With the `#unicorn horn`% in your other hand, you feel the magic of the machine begin to build. The `#horn`% directs your arm in a large sweeping motion as the magic is unleashed.");
		output("`n`nSuddenly, the machine goes pitch black.  All you feel is Lexa's body pressed against yours and the fear of the unknown sweeping through you.");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=resj5");
	}elseif($op2=="resj5"){
		output("`%Just as quickly as the lights dimmed, they suddenly explode in sparks.  Each beam flying into the air, touching the `#unicorn horn`% before diving into Lexa's body.  The `#unicorn horn`% turns into dust.");
		output("`n`nThe lights return to normal and Lexa's body collapses into yours.  Did you kill her? What has happened?`n`n");
		output("You hold her, afraid she's dead, afraid she's alive.");
		output("`n`nTime slows to a halt until you feel the faintest stir.  Lexa looks up at you and blinks several times.");
		addnav("Continue","runmodule.php?module=cryingfairy&op=jewel&op2=resj6");
	}elseif($op2=="resj6"){
		global $playermount;
		output("`5'%s,'`% she stutters,`5 'Thank you for protecting me. I know I was trying to enslave you, but this is much better. I am yours now, but the spell has left me greatly weakened.'",translate_inline($session['user']['sex']?"Mistress":"Master"));
		output("`n`n`%You start to think back to everything that's happened... control spells, irreversibilty, enslavement...  These were all part of Lexa's plan against you. Through your quick wit you were able to turn the tables and  cast the spell on her.");
		output("`n`nSuddenly, Lexa's body seems to lighten and fade.  It contracts into a point of light; nothing but a `&Wisp`%.`n`n");
		if ($session['user']['hashorse']>0) output("The `&Wisp`% will replace your %s`%.",$playermount['mountname']);
		output("This is the first form of Lexa, for the imprisoned soul of a fairy grows as the strength of her master grows.`n`n");
		output("If you are patient, she will eventually become `bthe most powerful assistant in all the land`b.");
		output("`n`b`\$Please note: If you decline taking the `&Wisp`\$ now, you will never get another chance!`b");
		addnav("Accept `&Wisp`0","runmodule.php?module=cryingfairy&op=jewel&op2=resj7");
		addnav("Decline `&Wisp`0","forest.php");
		increment_module_pref("points",10);
		set_module_pref("agreed",6);
		output("`n`n`n`c`&You gain 10 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
		output("`c`b`n`nCongratulations! You have finished Lexa's Machine Quest!`c`b");
	}elseif($op2=="resj7"){
		output("`%You leave your %s behind, taking the `&Wisp`% with you.",$playermount['mountname']);
		set_module_pref("upgrade",0,"mountupgrade");
		set_module_pref("upgradetext","","mountupgrade");
		set_module_pref("metdks",0,"mountupgrade");
		set_module_pref("metlevels",0,"mountupgrade");
		set_module_pref("metdays",0,"mountupgrade");
		set_module_pref("metffs",0,"mountupgrade");
		$mountid=get_module_setting("mountid");
		//Modified from Lonny Luberts' Garland's Stable
		$sql = "SELECT * FROM ".db_prefix("mounts")." where mountid=$mountid";
		$result = db_query($sql);
		$mount = db_fetch_assoc($result);
		$session['user']['hashorse']=$mount['mountid'];
		$session['bufflist']['mount']=unserialize($mount['mountbuff']);
		addnav("Quest Over");
		addnav("Return to the Internet","forest.php");
	}
?>