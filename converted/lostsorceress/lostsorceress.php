<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Based on code from several other modules, such as wellenutorf and pitofdoom
// Updated to work with the new version of Basic Alignment

// Resurrection: the alignment module's func.php is loaded only where it is used, and only while that module is active
// (1.1.2 loaded it unconditionally here, a fatal error without the alignment module's folder).
function lostsorceress_getmoduleinfo(){
	$info = array(
		"name"=>"Lost Sorceress",
		"version"=>"3.0.1",
		"author"=>"shadowblack<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lostsorceress/lostsorceress.zip",
    "vertxtloc"=>"http://dragonprime.net/users/shadowblack/",
		"description"=>"",
    "settings"=>array(
      "Lost Sorceress Settings,title",
      "buff1"=>"Does Strength Potion survive new day?,bool|0",
      "buff2"=>"Does Weakness Potion survive new day?,bool|0",
      "buff3"=>"Does Berserk Rage survive new day?,bool|0",
      "Alignment Setting,title",
      "These sttings will take effect only if you have alignment.php installed and active,note",
      "affect"=>"Does this special affect alignment?,bool|1",
      "alignbad"=>"Alignment points lost being evil,int|1",
      "aligngood"=>"Alignment points gained for being good,int|1",
      "alignneut"=>"Alignemnt points gained/lost for being neutral,int|1",
       ),
	);
	return $info;
}

function lostsorceress_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function lostsorceress_uninstall(){
	return true;
}

function lostsorceress_dohook($hookname,$args){
	return $args;
}

function lostsorceress_runevent($type){
	global $session;
	// I assume this event only shows up in the forest
	$from = "forest.php?";
	$op = httpget('op');
	$session['user']['specialinc'] = "module:lostsorceress";
	$buff1 = get_module_setting("buff1");
	$buff2 = get_module_setting("buff2");
	$buff3 = get_module_setting("buff3");
	if (is_module_active('cities')){
  $word1=$word3="capital";
  $word2=" nearest";
	$word4="city";
  }else{
  $word1=$word3=$word4="village";
  $word2="";
  };
	if ($op==""){
	output("`7While you walk around in the forest searching for something to kill you hear a girl crying.`n");
	output("You check it out and find a young and obviously inexperienced sorceress, who with tears in her eyes asks you to bring her to the %s.`n",$word1);
	addnav("Help her",$from."op=help");
	addnav("Leave her",$from."op=no");
	addnav("Rob her",$from."op=rob");
	}elseif ($op=="no"){
	if (is_module_active("alignment") && get_module_setting("affect")){
	require_once("modules/alignment/func.php");
	output("`n`c`^You feel `&`bNeutral`b`^.`n`n`%`c");
	if (get_align()<=(int)get_module_setting("evilalign",'alignment')){
	$alignneut=(int)get_module_setting("alignneut","lostsorceress");
	set_module_pref('alignment',get_align() + $alignneut,'alignment');
  }elseif(get_align()>=(int)get_module_setting("goodalign",'alignment')){
  $alignneut=(int)get_module_setting("alignneut","lostsorceress");
	set_module_pref('alignment',get_align() - $alignneut,'alignment');
	}
	}
  output("`7You point with your hand towards the%s village and tell her to go in that direction.`n",$word2);
  output("After that you go on your way without another look at the young sorceress.`n");
  $session['user']['specialinc'] = "";
  }elseif($op=="rob"){
  if (is_module_active("alignment") && get_module_setting("affect")){
  require_once("modules/alignment/func.php");
  output("`n`c`^You feel `\$`bEVIL`b`^!`c`n");
  $alignbad=(int)get_module_setting("alignbad");
  set_module_pref('alignment',get_align() - $alignbad,'alignment');
  }
  output("`7You look the sorceress up and down and smile evilly when you get an idea.`n");
  output("You decide that there is no need to bring her anywhere - you can claim your future reward right here.`n");
  output("The sorceress' eyes grow wide when your fist impacts with her stomach, leaving her out of breath.`n");
  output("Your victim watches helplessly as you rummage through her things.`n");

  $loot=(e_rand(1,16));
	switch($loot){
  Case 1:
  Case 2:
  Case 3:
  Case 4:

  output("After searching through the sorceress' things you find a small (and quite well hidden) leather pouch.`n");
  output("Alas, it turns out to be completely empty.`n");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
	break;

  Case 5:

  output("After searching through the sorceress' things you find a small (and quite well hidden) leather pouch.`n");
  output("You smile when you feel something firm inside it.`n");
  $gold = (e_rand(100,1000));
	output("You empty the contents of the pouch in your palms and find `^%s gold pieces!`n", $gold);
	$session['user']['gold']+=$gold;
  debuglog("Gained $gold gold after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	$session['user']['specialinc'] = "";
	break;

  Case 6:

  output("After searching through the sorceress' things you find a small (and quite well-hidden) leather pouch.`n");
  output("You smile when you feel something firm inside it.`n");
  $gems = (e_rand(1,3));
	output("You empty the contents of the pouch in your palms and find `%%s Gems!`n", $gems);
	$session['user']['gems']+=$gems;
  debuglog("Gained $gems gems after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	$session['user']['specialinc'] = "";
	break;

  Case 7:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
  output("You drink the vial's contents... and feel a little more robust!`n");
	$session['user']['maxhitpoints']++;
  debuglog("Gained 1 permanent hit point after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	$session['user']['specialinc'] = "";
	break;

  Case 8:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
  output("You drink the vial's contents... and feel a little less robust!`n");
	$session['user']['maxhitpoints'] = max(0, (int)$session['user']['maxhitpoints'] - 1);
  debuglog("Lost 1 permanent hit point after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	$session['user']['specialinc'] = "";
	break;

  Case 9:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
  output("You drink the vial's contents... and feel more charming!`n");
	$session['user']['charm']++;
  debuglog("Gained a charm point after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	$session['user']['specialinc'] = "";
	break;

  Case 10:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
  output("You drink the vial's contents... and feel less charming!`n");
	$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 1);
  debuglog("Lost a charm point after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	$session['user']['specialinc'] = "";
	break;

  Case 11:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
  output("You drink the vial's contents... and feel ready to kill another monster! You get an extra forest fight.`n");
	$session['user']['turns']++;
  debuglog("Gained a forest fight after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	$session['user']['specialinc'] = "";
	break;

  Case 12:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
  output("You drink the vial's contents... and feel too tired to fight! You LOSE a forest fight!`n");
	$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
  debuglog("Lost a forest fight after robbing a lost sorceress.");
	output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
	break;

  Case 13:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
	output("You drink the vial's contents... and feel a little stronger!`n");

			     $strengthpotion = array(
				          "name"=>"`!Strength Potion",
				          "rounds"=>100,
				          "wearoff"=>"`!The potion's effect ends.",
				          "atkmod"=>1.1,
                  "defmod"=>1.1,
                  "survivenewday"=>$buff1,
				          "roundmsg"=>"`!You feel a little stronger!",
				          "schema"=>"module-lostsorceress"
			      );
			      apply_buff("strengthpotion",$strengthpotion);
			      $session['user']['specialinc'] = "";
			      output(" `n");
            output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
	break;

  Case 14:

  output("After searching through the sorceress' things you find a well-hidden glass vial with some dark liquid in it.`n");
  output("You ask the sorceress about the vial, but she stubbornly refuses to tell you despite all of your threats.`n");
  output("You shrug and decide that it won't kill you to swallow the dark liquid.`n");
  output("You drink the vial's contents... and feel weaker!`n");

			     $weaknesspotion = array(
				          "name"=>"`\$Weakness Potion",
				          "rounds"=>100,
				          "wearoff"=>"`\$The potion's effect ends.",
				          "atkmod"=>0.5,
                  "defmod"=>0.5,
                  "survivenewday"=>$buff2,
				          "roundmsg"=>"`\$You feel weakened!",
				          "schema"=>"module-lostsorceress"
			      );
			      apply_buff("weaknesspotion",$weaknesspotion);
			      $session['user']['specialinc'] = "";
			      output(" `n");
            output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  break;

  Case 15:

  output("After searching through the sorceress' things you find a small (and very well-hidden) vial full of some glowing dust.`n");
  output("You decide it must be magic dust, however the sorceress refuses to tell you if it really is.`n");
  output("After a moment of hesitation you shower yourself with the dust. At first nothing happens, but then a strange feeling passes over you...`n");
  $dust = (e_rand(1,10));
  switch($dust){
  Case 1:
  Case 2:

  output("Suddenly you feel healthier than ever before!`n");
  output("All your wounds close and you feel you can take more beating than just seconds ago!");
  $hpgain = (e_rand(5,10));
  output("You receive `\$%s extra hit points.`n", $hpgain);
  $session['user']['maxhitpoints'] += $hpgain;
  if ($session['user']['hitpoints']<$session['user']['maxhitpoints'])
  {$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
  debuglog("Received $hpgain permanent hit points after robbing a lost sorceress.");
  };
  output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
  break;

  Case 3:

  output("Suddenly you feel sick!`n");
  output("When the feeling passes you feel permanently weakened...");
  if ($session['user']['maxhitpoints']>=$session['user']['level']*10+10){
  $hploss = (e_rand(5,10));
  output("You loose `\$%s permanent hit points.`n", $hploss);
  $session['user']['maxhitpoints'] = max(0, (int)$session['user']['maxhitpoints'] - $hploss);
  debuglog("Lost $hploss permanent hit points after robbing a lost sorceress.");
  }else{
  // 1.1.2 passed the undefined $hploss here (a warning, fatal on Resurrection); the text has no placeholder.
  output("You loose `\$1 permanent hit point.`n");
  $session['user']['maxhitpoints'] = max(0, (int)$session['user']['maxhitpoints'] - 1);
  debuglog("Lost 1 permanent hit point after robbing a lost sorceress.");
  }
  output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
  break;

  Case 4:

  output("Nothing seems to happen.`n");
  output("Yet, for reasons you can't explain, you feel more charming.`n");
  $charmgain = (e_rand(3,5));
  output("You receive `^%s charm points.`n", $charmgain);
  $session['user']['charm'] += $charmgain;
  debuglog("Received $charmgain Charm after robbing a lost sorceress.");
  output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
  break;

  Case 5:
  Case 6:

  output("Suddenly your mind is filled with visions of things that are happening around the world!`n");
  output("It takes you a while to recover from the visions.`n");
  output("When it is all over you have lost the time for a fight, but have gained some experience.`n");
  $session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
  $expgain = (e_rand($session['user']['level']*10,$session['user']['level']*100));
  output("You receive %s experience.`n", $expgain);
  $session['user']['experience'] += $expgain;
  debuglog("Received $expgain experience and lost a forest fight after robbing a lost sorceress.");
  output(" `n");
  output("`7After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
  break;

  Case 7:

  output("Suddenly your soul leaves your body and goes to the land of the dead.`n");
  output("There Ramius tells you that he will send you back to the land of the living if you torture a few of the newcomers in his domain.`n");
  output("Seeing no other choice you do as he asks and start performing the task you have received.`n");
  output("It takes you some time to finish, but when you do, Ramius is very pleased and reunites your soul with your body.`n");
  $expgain = (e_rand($session['user']['level']*10,$session['user']['level']*100));
  output("You loose the time for 2 forest fights, but gain some favor with Ramius as well as %s experience.`n", $expgain);
  $session['user']['turns'] = max(0, (int)$session['user']['turns'] - 2);
  $session['user']['experience'] += $expgain;
  $session['user']['deathpower'] += 50;
  debuglog("Received $expgain experience and 50 favor but lost 2 forest fights after robbing a lost sorceress.");
  output(" `n");
  output("After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
  break;

  Case 8:
  Case 9:

  output("Slowly rage starts filling you...`n");
  output("In a matter of seconds you are overtaken by the rage.`n");
  output("You feel certain you can kill anything and that nothing can hurt you.`n");
  		     $berserkrage = array(
				          "name"=>"`4Berserk Rage",
				          "rounds"=>100,
				          "wearoff"=>"`4The rage leaves you at last.",
				          "atkmod"=>2,
                  "defmod"=>0.5,
                  "survivenewday"=>$buff3,
				          "roundmsg"=>"`4You feel rage burning in your veins!",
				          "schema"=>"module-lostsorceress"
			      );
			      apply_buff("berserkrage",$berserkrage);
			  output(" `n");
        output("After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
        $session['user']['specialinc']="";
  break;

  Case 10:

  output("Suddenly you start choking!`n");
  output("You desperately try to think of something, anything you can do, but it is already too late. In just a few seconds you loose consciousness...`n");
  output("When you wake up you discover you are no longer in the land of the living!`n");
  output("You have died!`n");
  output("You loose 10% of your experience.`n");
  output("You may continue playing again tomorrow.`n");
				$session['user']['alive'] = false;
				$session['user']['hitpoints'] = 0;
				$session['user']['experience'] = (int)round($session['user']['experience'] * 0.9);
				$session['user']['gold'] = 0;
				addnav("Daily News","news.php");
				$session['user']['specialinc'] = "";
        addnews("%s was last seen while attempting to rob a lost sorceress.",$session['user']['name']);
        debuglog("Died after attempting to rob a lost sorceress.");
  break;
  }
	break;

  Case 16:

  output("After searching through the sorceress' things you find a small (and quite well-hidden) leather pouch.`n");
  output("You smile when you feel something firm inside it.`n");
	output("You empty the contents of the pouch in your palms and find a small eerily glowing gem.`n");
  $favor = (e_rand(1,5));
  output("Your soul feels as if its capacity for torment has been increased.`n");
	output("You get the strange feeling that Ramius is pleased...`n");
  $session['user']['deathpower']+=$favor;
  $session['user']['gravefights']++;
  debuglog("Received 1 grave fight and $favor favor after robbing a lost sorceress.");
  output(" `n");
  output("After thoroughly searching through your victim's things, making sure you found everything of interest, you have some fun with the sorceress, then leave her there and go on your way.`n");
  $session['user']['specialinc'] = "";
  break;
  }

  }else {
  if (is_module_active("alignment") && get_module_setting("affect")){
  require_once("modules/alignment/func.php");
  output("`n`c`^You feel `@`bGOOD`b`^!`c`n");
  $aligngood=(int)get_module_setting("aligngood");
  set_module_pref('alignment',get_align() + $aligngood,'alignment');
  }
  output("`7She looks so desperate and sad that your heart almost breaks.`n");
	output("You decide you can't just abandon her here in the forest and agree to show her the way.`n");
  output("The trip to the %s takes far less time than you expected.`n",$word3);
	output("When the two of you reach the %s you bring the young sorceress to the %s square.`n",$word3,$word4);

	$reward=(e_rand(1,10));
	switch($reward){
	Case 1:
	Case 2:
	Case 3:
	Case 4:

	output("The young sorceress thanks you wholeheartedly and then leaves, leaving you alone.`n");
	output("The only reward you receive is her gratitude.`n");
	$session['user']['specialinc'] = "";
	break;

	Case 5:

	output("The young sorceress thanks you and leaves, but not without giving you a small gift to show her gratitude.`n");
	output("Before she leaves she gives you a small leather pouch.`n");
	$gold = (e_rand(100,1000));
	output("You empty the contents of the pouch in your palms and find `^%s gold pieces!`n", $gold);
	$session['user']['gold']+=$gold;
  debuglog("Received $gold gold as a reward for helping a lost sorceress.");
	$session['user']['specialinc'] = "";
	break;

	Case 6:

	output("The young sorceress thanks you and leaves, but not without giving you a small gift to show her gratitude.`n");
	output("Before she leaves she gives you a small leather pouch.`n");
	$gems = (e_rand(1,3));
	output("You empty the contents of the pouch in your palms and find `%%s Gems!`n", $gems);
	$session['user']['gems']+=$gems;
  debuglog("Received $gems gems as a reward for helping a lost sorceress.");
	$session['user']['specialinc'] = "";
	break;

	Case 7:

	output("The young sorceress thanks you and leaves, but not without giving you a small gift to show her gratitude.`n");
	output("Before she leaves she gives you a glass vial with some dark liquid in it.`n");
	output("After you drink the vial's contents you feel a little more robust.`n");
	$session['user']['maxhitpoints']++;
  debuglog("Gained 1 permanent hit point as a reward for helping a lost sorceress.");
	$session['user']['specialinc'] = "";
	break;

	Case 8:

	output("The young sorceress thanks you and leaves, but not without giving you a small gift to show her gratitude.`n");
	output("Before she leaves she gives you a glass vial with some dark liquid in it.`n");
	output("After you drink the vial's contents you feel more charming.`n");
	$session['user']['charm']++;
  debuglog("Gained a charm point as a reward for helping a lost sorceress.");
	$session['user']['specialinc'] = "";
	break;

	Case 9:

	output("The young sorceress thanks you and leaves, but not without giving you a small gift to show her gratitude.`n");
	output("Before she leaves she gives you a glass vial with some dark liquid in it.`n");
	output("After you drink the vial's contents you feel ready to kill another monster.`n");
	$session['user']['turns']++;
  debuglog("Received a forest fight as a reward for helping a lost sorceress.");
	$session['user']['specialinc'] = "";
	break;

	Case 10:

	output("The young sorceress thanks you and leaves, but not without giving you a small gift to show her gratitude.`n");
	output("Before she leaves she gives you a glass vial with some dark liquid in it.`n");
	output("After you drink the vial's contents you feel a little stronger.`n");

			     $strengthpotion = array(
				          "name"=>"`!Strength Potion",
				          "rounds"=>100,
				          "wearoff"=>"`!The potion's effect ends.",
				          "atkmod"=>1.1,
                  "defmod"=>1.1,
                  "survivenewday"=>$buff1,
				          "roundmsg"=>"`!You feel a little stronger!",
				          "schema"=>"module-lostsorceress"
			      );
			      apply_buff("strengthpotion",$strengthpotion);
			      $session['user']['specialinc']="";
  break;

  };

  output(" `n");
  output("`7You turn around to leave... and suddenly find yourself back in the forest!`n");
  output("You briefly wonder what happened. A farewell gift from the sorceress, perhaps?`n");
  output("Then you shrug and go looking for something to kill.`n");
}
}

function lostsorceress_run(){
}
