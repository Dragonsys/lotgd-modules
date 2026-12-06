<?php
/**************
Name: Gargoyle
Author: Jonathan Newton Based on Fairy Dragon by Eth - ethstavern(at)gmail(dot)com
Version: 1.1
Release Date: 01-22-2005
About: Find a little Gargoyle, make him/her your companion.
	   He fights by your side, learns magic spells, accompanies
	   you just about everywhere, too. 

*****************/
require_once("lib/http.php");
require_once("lib/villagenav.php");
require_once("lib/buffs.php");

function gargoyle_getmoduleinfo(){
    $info = array(
        "name"=>"Gargoyle",
        "version"=>"1.1",
        "author"=>"Jonathan Newton",
        "category"=>"Pets",
        "download"=>"http://dragonprime.net/users/Ender/gargoyle.zip",
        "vertxtloc"=>"http://dragonprime.net/users/Ender/",
        "settings"=>array(
            "Gargoyle - Main Settings,title",
			"defaultname"=>"What is the default name for the Gargoyle,text|Spike",
            "gargoylechance"=>"Raw Chance of finding a Gargoyle,range,0,100,5|10",
            "gargoyledk"=>"How many DK's needed to possess Gargoyle?,int|0",
            "maxgg"=>"How many Gargoyles are available?,int|10",
            "totalgg"=>"How many Gargoyles are in play at the moment?,int|0",
            "gglifespan"=>"Initial lifespan (in game days) of Gargoyle,int|15",
            "ggnamemax"=>"Maximum characters for Gargoyle name,int|12",
            "canlose"=>"Chance to lose Gargoyle on DK?,bool|0",
            "Gargoyle - Battle Settings,title",
            "ggauto"=>"Can Gargoyle attack automatically?,bool|1",
            "ggexp"=>"Experience points rewarded after battle,int|50",
            "ggexpgain"=>"Gain a use point per how many exp points?,int|1000",
            "mindamage"=>"Min damage of attack,int|5",
            "maxdamage"=>"Max damage of attack,int|8",
            "Gargoyle - Magic Settings,title",
            "ggusesmax"=>"Base times Gargoyle can use his magic per day,int|5",
            "ggusescap"=>"Max times Gargoyle can use his magic per day,int|15",
            "ggbonus"=>"Can Gargoyle cast protective aura on player?,bool|1",
            "This deals with his first spell: Stimulating Stake,note",
            "ggexp1"=>"Exp points to gain Stimulating Stake?,int|500",
            "sp1min"=>"Min damage Stimulating Stake,int|5",
            "sp1max"=>"Max damage Stimulating Stake,int|8",
            "This deals with his second spell: Magical Healing,note",
            "ggexp2"=>"Exp points to gain Magical Healing?,int|1000",
            "This deals with his third spell: Sandstorm,note",
            "ggexp3"=>"Exp points to gain Sandstorm,?,int|2000",
            "sp3num"=>"How man Sand particles are cast?,int|4",
            "sp3min"=>"Min Damage per particle,int|7",
            "sp3max"=>"Max damage per particle,int|18",
            "Immortality ignores the age of the critter - as he no longer can die of old age,note",    
            "ggimmortalexp"=>"How much Experience needed to become immortal?,int|10000",
        ),
        "prefs"=>array(
         	"Gargoyle - User Settings,title",
         	"foundgargoyle"=>"Found one yet?,bool|0",
            "gargoylename"=>"What's it's name?|Pip",
            "gargoyleage"=>"Pet's Age?,int|0",
            "gargoyleexp"=>"Pet's Experience?,int|0",
            "gargoylelifespan"=>"Lifespan of Gargoyle in Game Days,int|15",
            "ggsex"=>"Gargoyle Sex,enum,0,Male,1,Female",
            "broughtgift"=>"Has it brought you a gift today?,bool|0",                 
            "ggperm"=>"Is Gargoyle immortal?,bool|0",
            "Gargoyle - Magic Settings,title",
            "gguses"=>"Magic uses per day,int|5",
            "gggift"=>"Seen immortal message yet?,bool|0",
        )
    );
    return $info;
}
function gargoyle_install(){
	module_addeventhook("forest", "require_once(\"modules/gargoyle.php\"); return gargoyle_test();");
    module_addhook("village");
	module_addhook("gardens");
	module_addhook("forest");
	module_addhook("newday");
	module_addhook("charstats");
	module_addhook("graveyard-desc");	
	module_addhook("biostat");
	module_addhook("dragonkill");
	module_addhook("battle");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	return true;
}
function gargoyle_uninstall(){
	return true;
}
function gargoyle_reset($id){
	global $session;
	$maxuses = get_module_setting("ggusesmax");
	$tgg = get_module_setting("totalgg");
	$lifespan = get_module_setting("gglifespan");
	set_module_pref("foundgargoyle", 0);
	set_module_pref("gargoyleage", 0);
	set_module_pref("gguses", $maxuses);
	set_module_pref("ggperm", 0);
	set_module_pref("gargoyleexp", 0);
	set_module_pref("gggift", 0);
	set_module_pref("gargoylelifespan", $lifespan);
	set_module_setting("totalgg", $tgg-1);
	set_module_setting("maxgg",get_module_setting("maxgg")+1);
	return true;
}
function gargoyle_test(){
	global $session;	
	$chance = get_module_setting("gargoylechance","gargoyle");
 if (get_module_pref("foundfairydragon","fairydragon") == 1) return 0;
 if (get_module_pref("foundgargoyle","gargoyle") == 1) return 0;
	return $chance; 
}
function gargoyle_dohook($hookname,$args){
    global $session; 
    $haspet = get_module_pref("foundgargoyle");
    $petname = get_module_pref("gargoylename");
    $petage = get_module_pref("gargoyleage");
    $petlifespan = get_module_pref("gargoylelifespan");
    $petexp = get_module_pref("gargoyleexp");
    $petexpbonus = get_module_setting("ggexp");
    $halfgrown =  round($petlifespan/2); 
    $maxuses = get_module_setting("ggusesmax");
    $neardeath = abs($petlifespan-2);    
    $immortal = get_module_pref("ggperm");
    $exploss = round($petexp*.25); 
    $ggsex = get_module_pref("ggsex");
	switch($hookname){
	case "graveyard-desc":
	if ($haspet==1){
		$event = e_rand(1,4);
		switch($event){
			case 1:
			output("`n`n%s`2, quite afraid, hides in your backpack as you float about the graveyard.`n", $petname);
			break;
			case 2:
			output("`n`n%s `2looks about the underworld in a trance-like state.", $petname);
			break;
			case 3:
			output("`n`n`2Feeling bolder,%s `2snarls as another shade floats by.`n", $petname);
			break;
			case 4:
			output("`n`n`2%s `2is clearly annoyed at being dead. `n", $petname);
			break;
		}	
	}
	break;
	case "dragonkill":
	if ($haspet==1){
		$sex = translate_inline($ggsex?"her":"him");
		if (get_module_setting("canlose") && e_rand(1,3) == 1){		
			output("`n`2You stop and pause a moment as you see a `%small, brightly colored creature `2flying off into the forest at a frenzied pace.");
			output(" `2You have a vague feeling that you once knew that little critter.");
			output(" `2Shrugging your shoulders, you continue on your way.`n`n");
			gargoyle_reset($session['user']['acctid']);
		}else{
			output("`n`2You stop and stare a moment at the strange little creature that has landed upon your shoulder.");
			output(" It gives a concerned squeak, and stares at you quizically.");
			output(" You have a vague feeling of knowing this critter, and decide to continue on your way with %s in tow.`n`n",$sex);
			//even though you get to keep him, he loses some of his experience.
			set_module_pref("gargoyleexp", $exploss);
		}
	}
	break;
	case "battle":
	$uses = get_module_pref("gguses");
	if ($haspet==1){
		if ($args['type'] == "dragon") {
			output("`@%s `2 seems visibly nervous at the sight of the `qThe Keeper of the Underworld!`n", $petname);
		}else if ($args['type'] == "graveyard") {
			output("`@%s `2seems paralyzed at the sight of the undead fiend before you.`n", $petname);
		}else if ($args['type'] == "pvp") {
			output("`@%s `2flies off to one side as you prepare to do battle with a fellow warrior.`n", $petname);
		}else if ($args['type'] == "train"){
			output("`@%s `2flies off to one side as you prepare to do battle with your master.`n", $petname);
		}else{
			output("`@%s `2perches on your shoulder, awaiting the chance to do battle.`n", $petname);
		}
		//apply pet's attack/buff only in battle
		//apply whatever other types you'd like here. Or remove. Either way...
		if ($args['type']=="forest" || $args['type'] == "dragon"){	
			if (get_module_setting("ggauto") == 1){
				$min = get_module_setting("mindamage");
				$max = get_module_setting("maxdamage");	
				apply_buff('ggattack', array(
					"startmsg"=>"$petname `5growls as {badguy} draws closer.",
					"name"=>"$petname's `^Attack",
					"rounds"=>-1,
					"wearoff"=>"",
					"minioncount"=>1,
					"effectmsg"=>"$petname `5viciously snaps at {badguy} and causes `^{damage}`5 damage.",
					"effectnodmgmsg"=>"{badguy} `5narrowly dodges $petname's`5 snapping jaws.",
					"effectfailmsg"=>"{badguy} `5narrowly dodges $petname's`5 snapping jaws.",
					"minbadguydamage"=>$min,
					"maxbadguydamage"=>$max,
					"schema"=>"gargoyle"
				));
			}
		}															
	}	
	break;
	case "battle-victory":	
	if ($haspet==1){	
	strip_buff("ggattack");
	//reward pet with some experience points...
	$petexptotal = round($petexpbonus+$session['user']['level']);
	$sex = translate_inline($ggsex?"her":"his");
	output("%s `@squeaks in delight over your victory.`n", $petname);
		//let's only reward him/her for battles they fought in
		if ($args['type']=="forest" || $args['type'] == "dragon"){
			set_module_pref("gargoyleexp", $petexp+$petexptotal);
			output("%s `@is also awarded `^%s experience points `@for %s role in the battle!`n", $petname, $petexptotal, $sex);
		}
	}
	break;
	case "battle-defeat":	
	if ($haspet == 1) strip_buff("ggattack");
	break;
	//this is going to be long...
	case "newday":		
	$sex = translate_inline($ggsex?"she":"he");
	$sex2 = translate_inline($ggsex?"her":"his");
	$sex3 = translate_inline($ggsex?"herself":"himself");
	if ($haspet == 1){		
		if ($immortal == 1) set_module_pref("gargoyleage", 0);
		else{ set_module_pref("gargoyleage", get_module_pref("gargoyleage")+1);}
		//if Gargoyle dies...
		if ($petage==$petlifespan){
		output("`n`@You are deeply saddened to find that %s `@has passed away!",$petname);
		output(" As a result, you don't feel much like adventuring today.`0`n");
		gargoyle_reset($session['user']['acctid']);
		$session['user']['turns'] = round($session['user']['turns']*.50);
		addnews("`2Sad news today, for %s's `2pet `5Gargoyle `2has passed away.", $session['user']['name']);
		//otherwise...
		}else{
			//this is where he becomes immortal!
			if (!get_module_pref("ggperm")){
				if (get_module_pref("gargoyleexp")>=get_module_setting("ggimmortalexp")) {
					set_module_pref("ggperm", 1);
					if ($message==0){
						output("`n`b`@Amazing! %s `@has learned a new spell to make %s immortal!`b`n", $petname, $sex3);
						set_module_pref("gggift", 1);
					}
				}
			}
			//as he ages, he can cast a spell on you. He also gains these abilities if he's immortal
	    	if ($petage>=$halfgrown OR $immortal==1){
		    	if (e_rand(1,3)==1 && get_module_setting("ggbonus") == 1){
					output("`n%s `2then suprises you by casting a protective aura around you!`n", $petname);
					apply_buff('ggaura', array(
					"name"=>"`^$petname's `^Aura",
					"rounds"=>-1,
					"wearoff"=>".",
					"defmod"=>1.15,			
					"roundmsg"=>"",
					));
				}
			}	
			//end special gift	
			if ($petage>=$neardeath){
				output("`n%s `2seems to be moving a little slower today as %s emerges from your pack.",$petname, $sex);
				output(" Looking into %s eyes, %s seems much older and powerful.`n", $sex2, $sex2);
			}else{
	    	output("`n`5%s `2gives a yawn as %s sticks %s head from your pack.",$petname, $sex, $sex2);
			output(" Soon, %s is perched upon your shoulder, ready for the day's adventure.`0`n", $sex);
    	} 	 
		set_module_pref("broughtgift", 0); 				
		$message = get_module_pref("gggift");
		$giftexp = get_module_setting("ggimmortalexp");
		$expgain = get_module_setting("ggexpgain");
		$usecap = get_module_setting("ggusescap");
		set_module_pref("gguses", $maxuses);
		//calculates number of extra magic uses Gargoyle gains...
		$bonususes = floor($petexp/$expgain);	
		//set number of uses here...
		set_module_pref("gguses", get_module_pref("gguses")+$bonususes);
		//then run a check to see if they go over the allowed cap
		$gguc = get_module_pref("gguses");
		if ($gguc>$usecap){
			//if so, reset uses to maximum cap		
			set_module_pref("gguses", $usecap);
		}
		//then continue on as normal
		 if (is_module_active('alignment')) {
                    set_module_pref('alignment',get_module_pref('alignment','alignment') -5,'alignment');
               
        output("`n`@You become evil by living with this pet`&`n");
}
		$totaluses = get_module_pref("gguses");
		output("`n`5You can call upon %s `5to use %s special powers in battle `^%s `5times today!`n",$petname,$sex2,$totaluses); 				
		}		
	}  		
	break;
	case "charstats": 	
	$sex = translate_inline($ggsex?"Female":"Male");
    	if ($haspet==1){
	    $totaluses = get_module_pref("gguses");
	    addcharstat("Companion Pet Info");
    	addcharstat("Pet", "`5Gargoyle");
    	if ($session['user']['alive']){	addcharstat("Pet Name", $petname);	    	
    	}else{ addcharstat("Pet Name", "$petname's Ghost"); }
      	if ($immortal==1){ addcharstat("Pet Age", "`6Immortal"); 
      	//note - don't remove the color codes!    	
		}else if  ($petage==0){ addcharstat("Pet Age", "Newborn");
    	}else if ($petage==1){ addcharstat("Pet Age", sprintf_translate("`@%s Day", $petage));
    	}else if ($petage<$halfgrown){ addcharstat("Pet Age", sprintf_translate("`@%s Days", $petage));
    	}else if ($petage>=$neardeath){	addcharstat("Pet Age", sprintf_translate("`\$%s Days", $petage));	    
	    }else{	addcharstat("Pet Age", sprintf_translate("%s Days", $petage)); }
	    addcharstat("Gender", "$sex");
        if ($totaluses==1){ addcharstat("Magic Points", "`\$$totaluses Use Left");			
		}else if ($totaluses==0){ addcharstat("Magic Points", "None");
        }else{ addcharstat("Magic Points", "$totaluses Uses Left"); }		
		addcharstat("Experience", "$petexp");
        }
    break;
    case "biostat":
    	$ownspet = get_module_pref("foundgargoyle", "gargoyle", $args['acctid']);
		$pettype = "`5Gargoyle";
		if ($ownspet==1){
			output("`^Pet: `@%s`n",$pettype);
		}
		break;
    case "village":
    $petsex = translate_inline($ggsex?"her":"his");
    if ($haspet==1){
	    $event = e_rand(1,6);
	    $broughtgift = get_module_pref("broughtgift");	   		    
	    switch ($event){
		    case 1:	
		    if ($broughtgift==0){			
	    		output("`n%s `2takes off and returns moments later with something small clutched in %s jaws! Perhaps you", $petname, $petsex);
				$navop = translate_inline("should take a look");		
	   			rawoutput("<a href='runmodule.php?module=gargoyle&op=mouth'> [$navop].</a><br>");
	    		addnav("", "runmodule.php?module=gargoyle&op=mouth");
			}else{
				output("`n%s `2gives a small yawn and looks about the area in a sleepy stupor.`0`n", $petname);
			}			    	    
		    break;
		    case 2:
		    output("`n`2%s `2sits upon your shoulder, gazing about the town as you walk on through.`0`n", $petname);
		    break;
		    case 3:
		     output("`n`2Muffled snoring sounds can be heard from your backpack as %s `2enjoys a brief nap.`0`n", $petname);
		    break;
		    case 4:
		    output("`n`2As you wander about town, %s `2suddenly flies off.", $petname);
			output(" A startled scream is heard moments later followed by a `5brightly colored blur `2that suddenly buries itself in your backpack.`0`n");	    
		    break;
		    case 5:
		    output("`n`2%s `2looks somewhat bored as you wander around town doing your errands.`0`n", $petname);
		    break;
		    case 6:
		    output("`n`2Villagers in passing stop to stare in wonder at your little `5Gargoyle`2.");
			output(" %s `2seems to find this quite amusing.`0`n", $petname);
		    break;
	    }	    	 	   	
    } 
    break;
    case "gardens":
    $petsex = translate_inline($ggsex?"she":"he");
    if ($haspet==1){
	    $event = e_rand(1,4);
	    switch($event){
		    case 1:
		    output("%s `2hunts for mice in the flower patches as you stroll through the gardens.`0`n`n", $petname);
		    break;
		    case 2:
		   	output("%s `2flushes out a `&small white rabbit `2and proceeds to give chase throughout the gardens.`n`n", $petname);
		    break;
		    case 3:
		    output("`2As you stop to smell the `\$roses`2, %s `2decides to make a meal out of a gargoyle!`n`n", $petname);
	 		addnews("%s's `2pet was seen `@devouring `2a `5gargoyle `2in the gardens!", $session['user']['name']);
		    break;
		    case 4:
		    output("%s `2has a sneezing fit as %s hunts for mice among a patch of daisies.`n`n", $petname, $petsex);
		    break;
	    }	    		
    }
    break;  
    case "fightnav-specialties":
		$uses = get_module_pref("gguses");
		$script = $args['script'];
		$ggskillname = translate_inline("`5Gargoyle Powers");
		$gg1 = translate_inline("`\$Stim`4ulat`\$ing `4St`\$ak`4e");
		$gg2 = translate_inline("`3Ma`#gi`3cal `#He`3al`#ing");
		$gg3 = translate_inline("`^Sa`6nd `6St`^or`6m");
		$sp1 = get_module_setting("ggexp1");
		$sp2 = get_module_setting("ggexp2");
		$sp3 = get_module_setting("ggexp3");
		if ($uses > 0 && $haspet==1 && $petexp>=$sp1 OR $immortal==1 && $uses > 0) {
			addnav(array("%s`0", $ggskillname), "");
			addnav(array("&#149; %s`7 (%s)`0", $gg1, 1), $script."op=fight&gg=1", true);
		}
		if ($uses > 1 && $haspet==1 && $petexp>=$sp2 OR $immortal==1 && $uses > 1){
			addnav(array("&#149; %s`7 (%s)`0", $gg2, 2), $script."op=fight&gg=2", true);
		}
		if ($uses > 4 && $haspet==1 && $petexp>=$sp3 OR $immortal==1 && $uses > 4){
			addnav(array("&#149; %s`7 (%s)`0", $gg3, 5), $script."op=fight&gg=5", true);
		}
	break;  
	case "apply-specialties":
	if ($haspet==1){
	$gg = httpget('gg');
	$petname = get_module_pref("gargoylename");
		if (get_module_pref("gguses") >= $gg){
				switch($gg){
				case 1:			
				$min = get_module_setting("sp1min");
				$max = get_module_setting("sp1max");	
				apply_buff('gg1', array(
						"startmsg"=>"$petname `5shoots a multicolored stake of energy at {badguy}!",
						"name"=>"$gg1",
						"rounds"=>1,
						"wearoff"=>"",
						"minioncount"=>1,
						"effectmsg"=>"$petname's `5searing stake hits  {badguy} for `^{damage}`5 points of damage.",
						"minbadguydamage"=>$min,
						"maxbadguydamage"=>$max,
						"schema"=>"gargoyle"
					));
				break;
				case 2:
				apply_buff('gg2', array(
						"startmsg"=>"$petname `^ casts a healing aura around you!",
						"name"=>"$gg2",
						"rounds"=>1,
						"wearoff"=>"",
						"regen"=>$session['user']['level']*10,
						"effectmsg"=>"$petname's `^aura heals you for `6{damage}`^ points.",
						"effectnodmgmsg"=>"$petname's `^aura fails as you have no wounds to heal.",
						"schema"=>"gargoyle"
					));
				break;
				case 3:
				break;
				case 4:
				break;
				case 5:
				$num = get_module_setting("sp3num");
				$min = get_module_setting("sp3min");
				$max = get_module_setting("sp3max");
				apply_buff('gg5', array(
						"startmsg"=>"$petname `^summons forth a Swirling ball of sand!",
						"name"=>"$gg3",
						"rounds"=>1,
						"wearoff"=>"",
						"minioncount"=>$num,
						"effectmsg"=>"`^A particle of sand hits {badguy} for `6{damage}`^ points of damage.",
						"minbadguydamage"=>$min,
						"maxbadguydamage"=>$max,
						"effectfailmsg"=>"{badguy} `^narrowly dodges $petname's `^sand storm.",
						"schema"=>"gargoyle"
					));
				break;			
			}
			set_module_pref("gguses", get_module_pref("gguses") - $gg);
		}
	}	
	break;
   	}
   	return $args;
}
function gargoyle_runevent($type) {
	global $session;
	$from = "runmodule.php?module=gargoyle&";
	if ($type == "forest") $from = "forest.php?";	
	$haspet = get_module_pref("foundgargoyle");
    $petname = get_module_pref("gargoylename");
    $maxgg = get_module_setting("maxgg");
    $totalgg = get_module_setting("totalgg");
    $dk = $session['user']['dragonkills'];
    $dkneeded = get_module_setting("gargoyledk");
    $ggsex = get_module_pref("ggsex");
    $petsex = translate_inline($ggsex?"she":"he");
    $petsexc = translate_inline($ggsex?"She":"He");
    $petsex2 = translate_inline($ggsex?"her":"him");
    $petsex3 = translate_inline($ggsex?"her":"his");
    $namemax = get_module_setting("ggnamemax");
    $session['user']['specialinc'] = "module:gargoyle";
    $op = httpget('op');    
    output_notl("`n");
	switch ($type) {	
	case forest:	
		if ($op=="" || $op=="search") {	
			//this is just for admins really, in case they click the specials link and already have a critter
			if ($haspet == 1){
				output("`2Returning to the glen you found %s `2in, you look around and find nothing of interest.`n`n", get_module_pref("gargoylename"));
				addnav("Ditch the gargoyle",$from."op=ditch");
				//$session['user']['specialinc']="";	
				addnav("Back to Forest",$from."op=leave");
			}else{
				//if they haven't found one yet
				output("`2While questing through the forest, you happen upon a small, tranquil glen.");
				output(" `2Deciding this would be a good time for a nap, you begin walking towards the lone oak tree that grows within it's center.`n`n");								
				//if max number of Gargoyles have been found...
				if ($totalgg>=$maxgg){
					output("`2Not noticing anything out of the ordinary, you settle in for a long and comfortable nap.`n`n");					
					output("`2Upon waking up, you feel a strange aura emanating from the glen.");
					output(" `2There's something special about this place, you conclude, as you gather your things and depart.`n`n");
					//$session['user']['hitpoints'] = $session['user']['maxhitpoints'];					
					$session['user']['specialinc']="";	
					//otherwise, if they don't have enough dragonkills to own a pet...				
				}else if ($dk<$dkneeded){
					output("`2However, as you walk towards the tree, a small, darkly-colored object suddenly flits out from a thick bush nearby.");
					output(" `2Before you can judge what the creature might be, it is gone; leaving you a tiny bit spooked.");
					output(" You decide now would not be a good time for a nap.`n`n ");
					$session['user']['specialinc']="";									
				//otherwise, give em one!
				}else{
					output("`2However, as you walk towards the tree, a small, darkly-colored object suddenly flits out from a thick bush nearby.");
					output(" `2It alights upon your shoulder, and stares at you with a bemused smirk upon it's tiny snout.`n`n");
					output("`2The small creatures looks quite like a miniature gargoyle; no bigger then a chicken and covered in iridescent scales.");
					output(" You once heard a bard at an inn describe a similar creature.");
					output(" He referred to it as a `5Gargoyle`2, said to be quite legendary...and mischievous.`n`n");
					output("`2The little gargoyle appears to be quite eager to join you in your journeys.");
					output(" Would you like to take it along with you?");
					addnav("Take Gargoyle", $from . "op=take");
					addnav("Leave It Behind", $from . "op=leave");	
				}		
			}
		}else if ($op == "ditch"){
			output("`2For whatever reasons, you decide to leave %s `2behind in the glen.`n`n", $petname);
			gargoyle_reset($session['user']['acctid']);
			$session['user']['specialinc']="";				
		}else if ($op=="take"){
			//let's set a random gender here...
			if (e_rand(0,1) == 0){set_module_pref("ggsex", 1); }
			else{set_module_pref("ggsex", 0); }
			$ggsex = get_module_pref("ggsex");
			$petsex = translate_inline($ggsex?"she":"he");
    		$petsexc = translate_inline($ggsex?"She":"He");
    		$petsex2 = translate_inline($ggsex?"her":"him");
    		$petsex3 = translate_inline($ggsex?"her":"his");
			$gender = get_module_pref("ggsex");
			output("`n`2Deciding to take the little critter with along with you, you stop and pause a moment.");
			output(" %s doesn't have a name. Perhaps you should give %s one?`n`n", $petsexc, $petsex3);
			output("`6Maximum of `^%s `6letters and you can use colors in `^%s`6 name as well.`2`n`n", $namemax, $petsex2);
			//naming time!
			rawoutput("<form action='forest.php?op=name' method='POST'>");
			rawoutput("<input name='gargoylename' id='gargoylename' width='10' maxlength='$namemax'>");
			rawoutput("<input type='submit' class='button' value='".translate_inline("Name gargoyle")."'>");
			rawoutput("</form>");			
			addnav("", $from . "op=name");			
			addnav("Leave It Behind Instead", $from . "op=leave");	
		}else if ($op=="name"){
			$name = httppost('gargoylename');
			$defaultname = get_module_setting("defaultname");
			$lifespan = get_module_setting("gglifespan");
			$maxuses = get_module_setting("ggusesmax");
			//in case the player enters no name, this will assign a default name
			if ($name=="") set_module_pref("gargoylename", $defaultname);
			else set_module_pref("gargoylename", $name);
			//			
			set_module_pref("foundgargoyle", 1);
			set_module_pref("gargoyleexp", 0);
			set_module_pref("gargoylelifespan", $lifespan);
			set_module_pref("gguses", $maxuses);
			set_module_setting("maxgg", get_module_setting("maxgg")-1);
			if (get_module_setting("maxgg")<0) set_module_setting("maxgg",0);
			set_module_setting("totalgg", $totalgg +1);
			//				
			$newname = get_module_pref("gargoylename");
			$petsexc = translate_inline($ggsex?"She":"He");
			$petsex2 = translate_inline($ggsex?"herself":"himself");
			output("`n`2You decide to name your new pet `b%s`b`2.", $newname);
			output(" %s `2squeaks in delight, and promptly buries %s in your backpack.", $petsexc, $petsex2);
			output(" You just hope the little gargoyle is pack-trained...`n`n");
			addnews("%s`2 discovered a `5Gargoyle `2in the `@Forest `2today!", $session['user']['name']);
			$session['user']['specialinc']="";
		}else if ($op=="leave"){	
			output("`n`2You decide it would be in your best interest to leave the little gargoyle behind in the glen.");
			output(" You're not one for causing trouble, and there's no telling what mischief this rascal could bring.`n`n");		
			$session['user']['specialinc']="";			
		}
		break;							
	}	
}
function gargoyle_run(){
	global $session;
	page_header("Gargoyle Antics");
	$op = httpget("op");
	$from = "runmodule.php?module=gargoyle&";
	$chance = (e_rand(1,3));
	$petname = get_module_pref("gargoylename");
	$broughtgift = get_module_pref("broughtgift");
	$ggsex = get_module_pref("ggsex");
	$petsex = translate_inline($ggsex?"she":"he");
	if ($op=="mouth"){		
		output("`c`b`2Gargoyle Antics`b`c`n`n");
		output("`2Leaning down, you get a closer look at what's clutched in %s's `2jaw.`n`n", $petname);
		switch ($chance){
			case 1:
			output("%s `2drops a `\$gleaming gemstone `2at your feet!",$petname);
			output(" Seems to be your lucky day.");
			output(" You then wonder where the little gargoyle stole it from...`n`n ");
			$session['user']['gems']++;
			break;
			case 2:
			output("`2It appears to be something furry and...`n`n");
			output("%s `2drops a dead mouse at your feet and looks up at you with an impish smirk.", $petname);
			output(" While you're hungry, you're not `ithat`i hungry. Yugh...`n`n");
			break;
			case 3:
			output("`2Something small and golden is held in %s's `2mouth.",$petname);
			output(" Without hesitation, %s drops the `^gold coin `2in your hand.", $petsex);
			output(" You wonder where %s found it as you stuff it into your coin pouch.`n`n", $petsex);
			$session['user']['gold']++;
			break;			
		}
		set_module_pref("broughtgift", 1);		
		villagenav();					
	}	
page_footer();
}
?>
