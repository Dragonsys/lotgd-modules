<?php
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	if ($op==""){
		set_module_pref("encounter",1);
		if (get_module_pref("agreed")==0 || get_module_pref("agreed")==-1){
			$session['user']['specialinc']="module:cryingfairy";
			output("`%You're wandering through the forest when you see a suspicious flittering by a tree.  You go to investigate and a fairy the size of a young child drops a wrench that lands on your foot.");
			output("`n`n`#'OW!'`% you exclaim.  Your foot throbs");
			if ($session['user']['hitpoints']>1){
				output("and you `\$lose a hitpoint`%.");
				$session['user']['hitpoints']--;
			}else output("but it doesn't seem to be a serious injury.");
			output("You give the fairy a dirty look but she seems not to take notice.`n`n");
			output("She starts to look around and notices her wrench at your feet.  `5'Could you be a dear and hand me my wrench?'`% she asks.");
			output("`n`nBeing the kind soul that you are, you give the wrench to her and ask her what she's doing.");
			output("`n`n`5'Doing? I'm not doing anything,'`% she says somewhat hesitantly.`n`n");
			output("`#'Well actually, it looks like you're building something,'`% you say.");
			output("`n`nWill you offer to help?");
			if (get_module_pref("agreed")==0){
				increment_module_pref("points",1);
				output("`n`n`n`c`&You gain 1 quest point!`n");
				output("You now have 1 of 150 Possible Points`c");
			}
			addnav("Yes","forest.php?op=yes");
			addnav("No","forest.php?op=no");
		}elseif (get_module_pref("agreed")==1 || get_module_pref("agreed")==2){
			output("`%You run into Lexa and she seems shocked to see you.  With a nervous laugh and hesitation in her voice,she says `5'How are things going? If you have some of the materials, why don't you stop by at the Machine and drop them off.'");
			output("`n`n`%Before you know it, she's gone in a very peculiar flutter.`n`nYou try to find out what she was doing and");
			switch(e_rand(1,4)){
				case 1:
					output("all you see are a patch of purple flowers called `iMemory Saps`i.");
					output("`n`nNow why would she be gathering those??");
				break;
				case 2:
					output("you see a very heavy-looking rock that has fairy sized handprints on it.");
					output("`n`nWhat would a small fairy need with a large rock?");
				break;
				case 3:
					output("you find a piece of paper.  The words are faded, but you think you can make out the words: `ienslave`i, `isucker`i, and the phrase `ido my dirty work`i.");
					output("`n`nYou laugh and wonder what poor sucker she's planning on enslaving to do her dirty work.");
				break;
				case 4:
					output("you don't see anything.");
				break;
			}
			forest(true);
		}else{
			output("`^Fortune smiles on you! You find a `%gem`^!");
			$session['user']['gems']++;
			debuglog("found a gem in the forest.");
			forest(true);
		}
	}
	if ($op=="yes"){
		output("`%Seeing that the fairy may have taken on more than she can handle, you offer to help.");
		output("`n`nSuddenly, the fairy's eyes brighten.  `5'Oh, that would be wonderful! By the way, my name is `%Lexa`5.  Well, here let me show you what I need you to do...'");
		output("`n`n`%She flies to a backpack and pulls out a large sheet of paper listing materials.");
		output("`%Lexa starts to read them off the following items:`n`n");
		if (get_module_setting("squares")>0) output("`q%s Squares of Wood from the Lumberyard`n",get_module_setting("squares"));
		if (get_module_setting("blocks")>0) output("`5%s Blocks of Stone from the Quarry`n",get_module_setting("blocks"));
		if (get_module_setting("metal3")>0) output("`&%s Grams of Mithril from the Metal Mine`n",get_module_setting("metal3"));
		if (get_module_setting("metal2")>0) output("`Q%s Grams of Copper from the Metal Mine`n",get_module_setting("metal2"));
		if (get_module_setting("metal1")>0) output("`)%s Grams of Iron Ore from the Metal Mine`n",get_module_setting("metal1"));
		output("`\$An Anesthetic Salve from the Healer`n`!A Magic Jewel from the Weapons Store`n`^A Bucket of Pure Sand from the Gardens`n`#A Unicorn Horn`n");
		output("`n`n`%You look at the list and then look back at Lexa.  You realize that this is going to be quite a quest.");
		output("`n`n`5'Meet me back here for more details.  I'll leave a trail for you to follow so you can find where I'll be building the Machine.'`% Lexa explains.");
		output("`n`n`%Realizing that this is going to be a lot of work and cost a lot of money, you ask Lexa what you're going to get for all your efforts.");
		output("`n`n`%She looks a little confused, but recovers. `5'Oh, don't worry.  You will receive a reward greater than any I can describe.  You're just going to have to trust me.'");
		output("`n`n`%And with that, you find yourself back in the forest with a new quest!");
		set_module_pref("agreed",1);
		increment_module_pref("points",1);
		output("`n`n`n`c`&You gain 1 quest point!`n");
		output("You now have 2 of 150 Possible Points`c");
		$session['user']['specialinc']="";
		forest(true);
	}
	if ($op=="no"){
		output("`%You tell the fairy that that if she doesn't need any help you'll be on your way.  She looks extremely disappointed and saddened.");
		set_module_pref("agreed",-1);
		$session['user']['specialinc']="";
		require_once("lib/forest.php");
		forest(true);	
	}
?>