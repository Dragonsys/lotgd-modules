<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function gewtom_getmoduleinfo(){
	$info = array(
		"name"=>"Get even with the old man",
		"version"=>"2.0.2",
		"author"=>"Damien<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gewtom/gewtom.zip",
		"settings"=>array(
			"Get even with the old man Settings, title",
			"bribecost"=>"Price of the bribe,int|200",
		),
		"prefs"=>array(
			"Get even with the old man User Preferences, title",
			"hasbeaten"=>"Player has beaten the old man,bool|0",
			"hasaccused"=>"Player has accused the old man,bool|0",
			"hasplayed"=>"Player has played the dice game,bool|0",
			"losses"=>"Amount of gold a player has lost to the old man,int|0",
			"lastlose"=>"Amount of gold a player lost last time to the old man,int|0",
			"lastgame"=>"Last dice game counted (wager id),viewonly",
		),
		// It needs game_dice and darkhorse, which Resurrection bundles: listing them here makes the game refuse
		// the install before it writes the module row (the install function keeps its own check as well). It hooks
		// no page the dragon point page runs, so a "requires" entry is safe here (see README).
		"requires"=>array(
			"game_dice"=>"1.0|core_module",
			"darkhorse"=>"1.0|core_module",
		),
	);
	return $info;
}

function gewtom_install(){
	if(!is_module_installed("game_dice") || !is_module_installed("darkhorse")){
	   output("`^This module requires `4game_dice `^and `4darkhorse`^ modules to be installed!");
	   return false;
	}
	module_addhook("header-forest");
	module_addhook("footer-forest");
	module_addhook("footer-runmodule");
	module_addhook("newday");
	module_addeventhook("forest", "return 100;");
	return true;
}

function gewtom_uninstall(){
	return true;
}

/** The player's Dark Horse wager as the game stores it (in specialmisc), or an empty array. */
function gewtom_wager(){
	global $session;
	try {
		$state = \Resurrection\Game\DarkHorseState::read((string)$session['user']['specialmisc'], (int)$session['user']['acctid']);
	} catch (DomainException|InvalidArgumentException $error) {
		return array();
	}
	return is_array($state) ? $state : array();
}

function gewtom_dohook($hookname, $args){
	global $session;
	switch ($hookname){
	case "header-forest":
	     // An active wager is left alone, so the player can still finish or abandon it at the old man's table.
	     if(httpget("op")=="oldman" && $session['user']['specialinc']=="module:darkhorse" && !(gewtom_wager()['active'] ?? false)){
	        if((int)get_module_pref("hasbeaten","gewtom")==1 or (int)get_module_pref("hasaccused","gewtom")==1){
	           httpset("op","oldmanishurt");
	           addnav("Return to the Main Room","forest.php?op=tavern");
		}
	     }
	break;

	case "footer-forest":
	     if(httpget("op")=="oldmanishurt"){
	        if((int)get_module_pref("hasbeaten","gewtom")==1){
		   output("The old man is still angry with you because of the beating. He refuses to make any kind of business with you.`n");
		   output("Maybe you should try again another day...`n");
		}
		else{
	           if((int)get_module_pref("hasaccused","gewtom")==1){
		      output("The old man can't believe that you're even trying to talk with him after those cheating accuses you made him earlier in the forest!`n");
		      output("Maybe you should try again another day...`n");
		   }
		}
	     }
	break;

	case "footer-runmodule":
	     // Resurrection's dice game takes the stake when the bet is placed and settles it when the player keeps a
	     // roll (a POST form). Each settled dice wager is counted once, by its id: a loss adds the stake to losses.
	     if(httpget("module")=="game_dice"){
	        $state = gewtom_wager();
	        if(($state['game'] ?? '')==='game_dice' && ($state['stage'] ?? '')==='complete' && ($state['settled'] ?? false)
	           && (string)($state['id'] ?? '')!=='' && (string)$state['id']!==(string)get_module_pref("lastgame","gewtom")){
	           set_module_pref("lastgame",(string)$state['id'],"gewtom");
	           set_module_pref("hasplayed",1,"gewtom");
	           if(($state['result'] ?? '')==='loss' && (int)$state['wager']>0){
	              $lastlose = (int)$state['wager'];
	              set_module_pref("lastlose",$lastlose,"gewtom");
	              set_module_pref("losses",(int)get_module_pref("losses","gewtom")+$lastlose,"gewtom");
	           }
	        }
	     }
	break;

	case "newday":
	     set_module_pref("hasbeaten",0,"gewtom");
	     set_module_pref("hasaccused",0,"gewtom");
	break;
 	}
	return $args;
}

function gewtom_runevent($type, $link){
	global $session;
	$from = "forest.php?";
	$op = httpget('op');
	$bribecost = max(0, (int)get_module_setting("bribecost","gewtom"));
	$session['user']['specialinc'] = "module:gewtom";

	// The original's runmodule.php pages (examine, beat, bribe) are now steps of this forest event.
	switch($op){
	case "examine":
	     if(e_rand(1,5)<3){
                output("You find also balanced stones and some other cheatin stuff! The old man tries to make up some hasty excuses, but that doesn't convince you at all!`n");
		addnav("Give him a lesson",$from."op=beat");
             }
             else{
                output("You didn't find anything unusual from his stuff and actually that mark in the card is just a piece of mud.`n");
		output("The old man is very insulted of your accusation of cheating. He swears that he'll remember you in the future!");
		addnav(array("Try to bribe him with %s gold",$bribecost),$from."op=bribe");
                set_module_pref("hasaccused",1,"gewtom");
	     }

	     addnav("Return to the forest",$from."op=leave");
	break;

	case "beat":
	     $losses = (int)get_module_pref("losses","gewtom");
	     output("You decide to give the old man a lesson what happens if someone is cheating you.!`n");
	     output("After a few minutes beating the old man cries for mercy and you let him go.");
	     output("The old man runs away.");
	     if($losses>0){
	        $back = (int)round($losses*(e_rand(1,50)/100));
	        output("He drops a bag near to you. You find %s gold!. At least you got some of your losses back.`n",$back);
                $session['user']['gold']+=$back;
                set_module_pref("losses",0,"gewtom");
	     }
	     set_module_pref("hasbeaten",1,"gewtom");
	     $session['user']['specialinc'] = "";
	     addnav("Return to the forest","forest.php");
	break;

	case "bribe":
	     if(e_rand(1,5)<3){
                if($session['user']['gold']>=$bribecost){
		   output("You promise to give him %s gold if he forgets this whole situation. The old man smiles understanding, tooks the gold and wishes a good luck in the games in the future.`n", $bribecost);
		   output("Somehow you aren't so convinced about his innocence.`n");
		   $session['user']['gold']-=$bribecost;
		   set_module_pref("hasaccused",0,"gewtom");
		}
		else{
		   output("The old man accepts your offer of %s gold and everything seems to work out. When you're trying pay him %s gold you notice that you don't even have that much!`n",$bribecost,$bribecost);
		   output("The old man is more angry than ever and leaves immediately.`n");
		   if($session['user']['gold']>0){
		      output("You're in shock and the old man took advantage of it and took the rest of your gold with him. You lose %s gold.`n",$session['user']['gold']);
                      $session['user']['gold']=0;
		   }
		}
             }
             else
                 output("He won't accept your gold and reminds that you shouldn't make such accuses so lightly. He's still angry with you and leaves the place.`n");
	     $session['user']['specialinc'] = "";
	     addnav("Return to the forest","forest.php");
	break;

	case "leave":
	     // "Let him be", "Nah, Forget it" and "Return to the forest" while the event waits for a choice.
	     $session['user']['specialinc'] = "";
	break;

	default:
	if((int)get_module_pref("hasplayed","gewtom")==1){
        if((int)get_module_pref("hasbeaten","gewtom")==0 and (int)get_module_pref("hasaccused","gewtom")==0){
	addnav("Examine his stuff",$from."op=examine");
	addnav("Let him be",$from."op=leave");
	output("You're walking on a path in the forest when suddenly some one crashes straigt on to you. After the first confusion you see the old man from Dark Horse Tavern mumbling and collection his stuff. ");
	output("As a honest and kind person you try to help him by collecting his stuff too but you find something you definitely don't like.");
	output("The old man was carrying a pack of marked playing cards. You become more suspicious when you realize that you've been gambling with him too and he has all this material for cheating.`n");
	output("You don't want to make quick conclusions so you should try to find more evidence of his cheating...");
	}
	else{
	   if((int)get_module_pref("hasbeaten","gewtom")==1){
	      $gold = e_rand(1,100);
	      output("You run into the old man again! He's so afraid of you after the beating you did him last time that he gives you %s gold and runs away!`n",$gold);
	      $session['user']['specialinc'] = "";
	      addnav("Return to the forest","forest.php");
	      $session['user']['gold']+=$gold;
	   }
	   else{
	      if((int)get_module_pref("hasaccused","gewtom")==1){
	         output("You run into the old man again! He's still angry with you after you called him a cheater. This is a good opportunity for you to calm down him.`n");
                 addnav(array("Give him %s gold",$bribecost),$from."op=bribe");
                 addnav("Nah, Forget it",$from."op=leave");
	      }
	   }
	}
	}
	else{
	    output("You're walking on a path in the forest when you see the old man from Dark Horse Tavern. He's having a break and sitting under a huge oak. ");
	    output("You've heard a lot of gossip about him and his cheating in a gambling but that's not really your business anyway because you don't even gamble. Maybe you should start playing...`n");
	    if(e_rand(1,5)<3){
	       output("`nBeing so neutral makes you look better. You gain 1 charm!`n");
	       $session['user']['charm']++;
	    }
	    else{
	       output("`nBeing so neutral makes you feel a better person. You gain 1 forest fight!`n");
	       $session['user']['turns']++;
	    }
	    $session['user']['specialinc'] = "";
	    addnav("Return to the forest","forest.php");
	}
	break;
	}
}

function gewtom_run(){
	// The original's pages are now steps of the forest event; nothing runs here.
	page_header("The old man");
	addnav("Return to the forest","forest.php");
	page_footer();
}
