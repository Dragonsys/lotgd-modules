<?php

	output("`n`c`b`%Lexa's Machine`c`b`n`%");
	if ($op2==""){
		output("`%Lexa asks you what materials you have.");
	}else{
		if ($op2<=5){
			if ($op2==1){
				$module="lumberyard";
				$item="squares";
				$material=translate_inline("`qSquares of Wood");
			}elseif ($op2==2){
				$module="quarry";
				$item="blocks";
				$material=translate_inline("`5Blocks of Stone");
			}else{
				$module="metalmine";
				if ($op2==3){
					$material=translate_inline("`&Grams of Mithril");
					$item="metal3";
				}elseif ($op2==4){
					$material=translate_inline("`QGrams of Copper");
					$item="metal2";
				}else{
					$material=translate_inline("`)Grams of Iron Ore");
					$item="metal1";
				}
			}
			$allprefs=unserialize(get_module_pref('allprefs',$module));
		}
		if ($op2<=5 && $op3==""){
			if ($allprefs[$item]>0){
				output("`%You have `^%s %s`%. Lexa says she needs `^%s`% more %s`% for the machine and asks you how many would you like to give.",$allprefs[$item],$material,get_module_setting($item)-get_module_pref($item),$material);
				output("<form action='runmodule.php?module=cryingfairy&op=give&op2=$op2&op3=give' method='POST'>",true);
				output("<input name='give' id='give'><input type='submit' class='button' value='Give'></form>",true);
				addnav("","runmodule.php?module=cryingfairy&op=give&op2=$op2&op3=give");
			}else{
				output("`%Lexa looks at you quizzically. `5'Umm... You don't have any %s`5.  Maybe you need to go out and gather a little before you try to give some to me.'",$material);
			}
		}elseif($op2<=5 && $op3=="give"){
			$give = httppost('give');
			if ($give<0) $give=0;
			if ($give>$allprefs[$item]) $give=$allprefs[$item];
			if ($give>get_module_setting($item)-get_module_pref($item)) $give=get_module_setting($item)-get_module_pref($item);
			if ($give==0) output("`%Lexa looks at you strangely.  `5'Perhaps I misunderstood.  Why would you offer me nothing?'`% she says.");
			else{
				increment_module_pref($item,$give);
				$allprefs[$item]-=$give;
				set_module_pref('allprefs',serialize($allprefs),$module);
				output("`%Lexa gladly accepts `^%s %s`% from you.",$give,$material);
				if (get_module_pref($item)>=get_module_setting($item)){
					output("`5'I don't need any more %s`5. Thank you!'",$material);
					increment_module_pref("points",5);
					output("`n`n`n`c`&You gain 5 quest point!`n");
					output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
				}else output("`5'Thank you so much.  Now I only need `^%s`5 more %s`5.'",get_module_setting($item)-get_module_pref($item),$material);
			}
		}elseif ($op2==6){
			if (get_module_pref("salve")<=4) output("`%Lexa reminds you that you have to go to the healer to get the `\$Anesthetic Salve`%!");
			elseif (get_module_pref("salve")==5){
				output("`%Lexa takes the salve from you with a happy glint in your eye. `5'You didn't try any of this did you? No, of course not... it's still sealed.  Excellent.  Excellent.'");
				output("`n`n`%You feel happy to have completed that task.");
				set_module_pref("salve",6);
				increment_module_pref("points",1);
				output("`n`n`n`c`&You gain 1 quest point!`n");
				output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
			}
		}elseif ($op2==7){
			if (get_module_pref("jewel")==0) output("`%Lexa reminds you that you have to go to the Weapons Store to get the `!Magic Jewel`%!");	
			elseif (get_module_pref("jewel")==1){
				output("`%Lexa gladly accepts the `!Magic Jewel`% and her eyes light up.  She seems... is it fair to say... giddy?");
				output("`n`nShe thanks you and you feel a sense of accomplishment... one more task completed!");
				set_module_pref("jewel",2);
				output("`n`n`n`c`&You gain 2 quest point!`n");
				increment_module_pref("points",2);
				output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
			}
		}elseif ($op2==8){
			if (get_module_pref("sand")==0) output("`%Lexa tells you to go to the `@Beach`% and collect a `^Bucket of Sand`%.");
			elseif (get_module_pref("sand")==1){
				output("`%You happily present your `^bucket of sand`% and wait for the happy `5'Thank you'`% that you expect. It doesn't come.");
				output("`%Lexa takes a look at the sand and cringes.  `5'This sand is HORRIBLE!!! What did you do, just shovel it up randomly off the beach??'");
				output("`%Sheepishly, you admit that that's exactly what you did.");
				output("`n`n`5'You have to go back and meticulously pick out the pure gypsum.'`% She explains in detail what she's looking for.");
				output("`n`nYou realize that this may take a couple of days to do. You probably should get back to work.");
			}elseif(get_module_pref("sand")<9) output("You bring your partially-filled bucket and show it to Lexa.  She gives her approval and sends you back to the Beach to get some more.");
			elseif (get_module_pref("sand")==9){
				output("`%After spending hours upon hours at the beach, you present your bucket to Lexa.  She smiles her approval.  Task completed!");
				set_module_pref("sand",10);
				increment_module_pref("points",1);
				output("`n`n`n`c`&You gain 1 quest point!`n");
				output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
			}
		}elseif ($op2==9){
			if (get_module_pref("unicorn")<4){
				output("`%You explain that finding this `#Unicorn Horn`% is not easy.  Can she at least give you a hint??");
				output("`n`nLexa tells you that you just have to keep looking around the village until you find someone shady enough to deal in `#Unicorn Horns`%.");
				output("`n`nIt's back to work!");
			}elseif (get_module_pref("unicorn")==4){
				output("`%You present your very expensive `#Unicorn Horn`% to Lexa and she seems extremely pleased.");
				output("`n`nYou've finished the task successfully!");
				set_module_pref("unicorn",5);
				increment_module_pref("points",2);
				output("`n`n`n`c`&You gain 2 quest point!`n");
				output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
			}
		}
	}
	addnav("Give Materials");
	$count=0;
	if (get_module_pref("squares")<get_module_setting("squares")) addnav("`qWood","runmodule.php?module=cryingfairy&op=give&op2=1");
	else $count++;
	if (get_module_pref("blocks")<get_module_setting("blocks")) addnav("`5Stone","runmodule.php?module=cryingfairy&op=give&op2=2");
	else $count++;
	if (get_module_pref("metal3")<get_module_setting("metal3")) addnav("`&Mithril","runmodule.php?module=cryingfairy&op=give&op2=3");
	else $count++;
	if (get_module_pref("metal2")<get_module_setting("metal2")) addnav("`QCopper","runmodule.php?module=cryingfairy&op=give&op2=4");
	else $count++;
	if (get_module_pref("metal1")<get_module_setting("metal1")) addnav("`)Iron Ore","runmodule.php?module=cryingfairy&op=give&op2=5");
	else $count++;
	if (get_module_pref("salve")<=5) addnav("`\$Anesthetic Salve","runmodule.php?module=cryingfairy&op=give&op2=6");
	else $count++;
	if (get_module_pref("jewel")<=1) addnav("`!Jewel","runmodule.php?module=cryingfairy&op=give&op2=7");
	else $count++;
	if (get_module_pref("sand")<=9) addnav("`^Sand","runmodule.php?module=cryingfairy&op=give&op2=8");
	else $count++;
	if (get_module_pref("unicorn")<=4) addnav("`#Unicorn Horn","runmodule.php?module=cryingfairy&op=give&op2=9");
	else $count++;
	if ($count==9){
		set_module_pref("agreed",3);
		addnav("Continue");
		addnav("The Next Step","runmodule.php?module=cryingfairy&op=gathered");
	}else{
		addnav("Return");
		addnav("Back to the Machine","runmodule.php?module=cryingfairy&op=enter");
	}
?>