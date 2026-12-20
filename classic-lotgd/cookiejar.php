<?php
function cookiejar_getmoduleinfo(){
	$info = array(
		"name"=>"Cookie Jar",
		"version"=>"3.9",
		"author"=>"Night",
		"category"=>"Made By Night",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1399",
		"settings"=> Array(
			"Cookie Jar Settings,title",
			"attempts"=>"How many times are they allowed to try to steal per day?,int|1",
			"totalattempts"=>"How many times can they steal in one dk?,int|65",
			"totalattemptsever"=>"How many times can they ever steal?,int|755",
			"EXP Settings,title",
			"expgotten"=>"How much EXP can be gained(MULTIPLIER)?,floatrange,0,1,.1|.1",
			"Turn Settings,title",
			"minturnsgotten"=>"Min turns to gain?,int|1",
			"maxturnsgotten"=>"Max turns to gain?,int|3",
			"minturnsthatcountasalot"=>"Min turns you can get that count as alot?,int|6",
			"maxturnsthatcountasalot"=>"Max turns you can get that count as alot?,int|10",
			"pvpfightgain"=>"How many PvP fights can you gain?,int|2",
			"gaingravefightmin"=>"Min gravefights to gain?,int|2",
			"gaingravefightmax"=>"Max gravefights to gain?,int|5",
			"Curency Settings,title",
			"mingoldfromkinkyginderbread"=>"Min gold you get from Ginger Bread?,int|400",
			"maxgoldfromkinkyginderbread"=>"Max gold you get from Ginger Bread?,int|600",
			"mingoldyoucanfindinbrownbag"=>"Min gold you can get from brown bag?,int|600",
			"maxgoldyoucanfindinbrownbag"=>"Max gold you can get from brown bag?,int|1000",
			"minfindfavor"=>"Min favor to get?,int|10",
			"maxfindfavor"=>"Max favor to get?,int|40",
			"mindonationpoints"=>"Min donation points to gain if you have donated?,int|5",
			"maxdonationpoints"=>"Max donation points to gain if you have donated?,int|25",
			"minfindgems"=>"Min gems to find?,int|1",
			"maxfindgems"=>"Max gems to find?,int|4",
			"Armor&Weapon Settings,title",
			"eatweaponvalue"=>"How much does the weapon devalue-percent-?,floatrange,10,90,10|10",
			"eatarmorvalue"=>"How much does the armor devalue-percent-?,floatrange,10,90,10|10",
			"newwepname"=>"Name of weapon?,text|Cookie Sword",
			"newarmname"=>"Name of armor?,text|Cookie Sheild",
			"Random Settings,title",
			"mincharmyoulooseforbeingugly"=>"Min charm that you can loose?,int|2",
			"maxcharmyoulooseforbeingugly"=>"Max charm that you can loose?,int|7",
			"ageforoatmeal"=>"How many days older can you get?,int|4",
			"cookienewtitle"=>"New title you can get?,text|Cookie Monster",
			"yoursosexyigrantyoucharm"=>"Min charm you can gain?,int|3",
			"yoursosexyigrantyoumorecharm"=>"Max charm you can gain?,int|12",
			"HP Settings,title",
			"hitpointsgained "=>"Hitpoints to gain?,int|35",
			"maxhitpointsgained"=>"Maxhitpoints to gain?,int|2",
			"gainhitpointspermin"=>"Min hitpoints to gain(MULTIPLIER)?,floatrange,1,1.5,.1|1.1",
			"gainhitpointspermax"=>"Max hitpoints to gain(MULTIPLIER)?,floatrange,1.5,2,.1|1.6",
		),
		"prefs"=> Array(
			"Cookie Jar - User Settings,title",
			"attempts"=>"How many times have they stollen today?,int|0",
			"totalattempts"=>"Total Attempts this DK?,viewonly",
			"totalattemptsever"=>"Total Attempts stollen ever?,viewonly",
		),
	);
	return $info;
}

function cookiejar_install(){
	  module_addhook("village");
        module_addhook("newday");
        module_addhook("dragonkill");
 return true;
}

function cookiejar_uninstall(){
	return true;
}

function cookiejar_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
		if(get_module_setting("attempts") > get_module_pref("attempts") && get_module_setting("totalattempts") > get_module_pref("totalattempts") && get_module_setting("totalattemptsever") > get_module_pref("totalattemptsever")){
			addnav("Fun Player Stuff");
			addnav("The Cookie Jar","runmodule.php?module=cookiejar");
		}
		break;
		case "newday":
			set_module_pref("attempts",0);
		break;
		case "dragonkill":
			set_module_pref("totalattempts",0);
		break;
	}
return $args;    
}

function cookiejar_run(){
	global $session;
	$op = httpget('op');
	page_header("The Cookie Jar");
	if ($op==""){
		output("`6You walk up to the large Cookie Jar.`n");
		output("Inside of the Cookie Jar you see many diffrent types of Cookies. Legend once said something about Staff Members eating once a day here to get their powers.");
		output("`nWhat the powers are? Who knows. Legend was killed when he tried to take a cookie...");
		output("Will you take the chance? Will you steal a cookie? ");
		tlschema("nav");
		addnav("Steal a Cookie","runmodule.php?module=cookiejar&op=reachinthere");
		addnav("Back Away Slowly","village.php");
		tlschema();
		}else if ($op=="reachinthere"){
			increment_module_pref("attempts");
			increment_module_pref("totalattempts");
			increment_module_pref("totalattemptsever");
			switch(e_rand(1,32)){
				case 1:
					$min = get_module_setting("minturnsgotten");
					$max = get_module_setting("maxturnsgotten");
					$turns = e_rand($min, $max);
					output("`0You reach in to the cookie jar and pull out a Bar Cookie. The squareness of it shocks you.");
					output("`nYou eat the Bar Cookie with pride, the carmel topping on it sticking to the top of your mouth...");
					output("`n`nYou gain `^%s`0 Turns!!", $turns);
					$session['user']['turns'] +=$turns;
					debuglog("got $turns turns from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 2:
					$mhpgain = get_module_setting("maxhitpointsgained");
					output("`0You reach in to the cookie jar and pull out a Drop cookie. The simplicity of it shocks you.");
					output("`nYou eat the Drop cookie with pride, savoring the sweet taste...");
					output("`n`nYou gain `^%s`0 Maxhitpoints!!", $mhpgain);
					$session['user']['maxhitpoints'] +=$mhpgain;
					debuglog("got $mhpgain max hp from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 3:
					$hpgain = get_module_setting("hitpointsgained");
					output("`0You reach in to the cookie jar and pull out a Chocolate Chip Cookie. The smell that is comming from it is");
					output("mouth watering.");
					output("`nYou eat the Chocolate Chip Cookie, the crisp taste can not be described with words...");
					output("`n`nYou gain `^%s`0 Hitpoints!!", $hpgain);
					$session['user']['hitpoints'] +=$hpgain;
					debuglog("got $hpgain hp from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 4:
					$exp = get_module_setting("expgotten");
					$expgain = round($session['user']['experience']*$exp);
					output("`^You reach in to the cookie jar and pull out a Biscotti. You look it over confused, isn't a Biscotti a biscuit?");
					output("`nYou eat the Biscotti, you silently crunch on it.");
					output("`n`nYou gain `^%s`0 points of Experience!!",$expgain);
					$session['user']['experience'] +=$expgain;
					debuglog("got $expgain exp from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 5:
					$title = get_module_setting("cookienewtitle");
					output("`0You reach in to the cookie jar and pull out a Peanut Butter Cookie. You wonder how long it has been in there..");
					output("`nOh well... You eat the Peanut Butter Cookie, still pondering how long it has been in there.");
					output("`n`nYou get the title of `b`^%s`0`b!!",$title);
					$session['user']['title'] =$title;
					debuglog("got $title title from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 6:
					$aged = get_module_setting("ageforoatmeal");
					output("You reach in to the cookie jar and pull out a Oatmeal Cookie. It seems to have raisens in it.");
					output("`nYou eat the Oatmeal Cookie, trying to remeber what raisns are...");
					output("`n`nYou feel older!!");
					$session['user']['age'] +=$aged;
					debuglog("aged $aged days older from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 7:
					output("You reach in to the cookie jar and pull out a Snickerdoodle. Such a strange shape of it!");
					output("`nYou eat the Snickerdoodle, you wonder if anyone is watching you eat the Snickerdoodle...");
					output("`n`nSomething has changed withen you!!");
					if ($session['user']['sex'] ==0){
					$session['user']['sex'] =1;
					}else{
					$session['user']['sex'] =0;
					}
					debuglog("sex change from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 8:
					$mineroticgold = get_module_setting("mingoldfromkinkyginderbread");
					$maxeroticgold = get_module_setting("maxgoldfromkinkyginderbread");
					$eroticgold = e_rand($mineroticgold, $maxeroticgold);
					output("`0You reach in to the cookie jar and pull out a Gingerbread Man. For some reason you get erotic ideas when you look at it...");
					output("`nYou devour the Gingerbread Man; you finish it off without getting any ideas.");
					output("`n`nThe Gingerbread Man had you as a lover in his Will! You gain `^%s`0 gold(this gold is being deposited in to your bank account)!!", $eroticgold);
					$session['user']['goldinbank'] +=$eroticgold;
					debuglog("got $eroticgold gold from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 9:
					$minbaggold = get_module_setting("mingoldyoucanfindinbrownbag");
					$maxbaggold = get_module_setting("maxgoldyoucanfindinbrownbag");
					$brownbaggold = e_rand($minbaggold, $maxbaggold);
					output("`0You reach in to the cookie jar and pull out a Spritzgebäck. You wonder how long it took to make.");
					output("`nYou devour the Spritzgebäck, wondering if you should ask an Admin.");
					output("You start walking away from the jar but something catches your eye.");
					output("`n`nIts a brown back... With `^%s`0 gold in it!", $brownbaggold);
					output("You gain `^%s`0 gold!!", $brownbaggold);
					$session['user']['gold'] +=$brownbaggold;
					debuglog("got $brownbaggold gold from the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 10:
					$wepname = get_module_setting("newwepname");
					output("`0You reach in to the cookie jar and pull out a Oreo. Yum yum.");
					output("`nYou pull apart the two cookies and eat the inside, then you toss the rest a few feet away from you.");
					output("`n`nThe rest of the cookie landed on your weapon! Your weapon is now a `^%s`0!!", $wepname);
					$session['user']['weapon'] =$wepname;
					debuglog("wepon name chaned to $wepname at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 11:
					$minlotsofturns = get_module_setting("minturnsthatcountasalot");
					$maxlotsofturns = get_module_setting("maxturnsthatcountasalot");
					$lotsofturns = e_rand($minlotsofturns, $maxlotsofturns);
					output("`0You reach in to the cookie jar and pull out a Krusczyki. You stand in awe.");
					output("`nYou know this will help you out a ton! You eat the cookie quickly.");
					output("`n`nYou gain `^%s`0 turns!!", $lotsofturns);
					$session['user']['turns'] +=$lotsofturns;					
					debuglog("got $lotsofturns turns at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 12:
					output("You reach in to the cookie jar and pull out a Rosette. You gasp!");
					output("`nIt is the omen of death! It is the rosette!");
					output("`n`nYou are dead!!");
					$session['user']['hitpoints'] =0;
					debuglog("killed at the cookie jar");
					tlschema("nav");
					addnav("The Graveyard","graveyard.php");
					tlschema();
				break;
				
				case 13:
					$mincharmlost = get_module_setting("mincharmyoulooseforbeingugly");
					$maxcharmlost = get_module_setting("maxcharmyoulooseforbeingugly");
					$hahayourugly = e_rand($mincharmlost, $maxcharmlost);
					output("`0You reach in to the cookie jar and pull out a Fattigmann. You look at it as though it is covered with eyes!");
					output("`nYou shrug and eat it anyway.!");
					output("`n`nYou loose `^%s`0 Charm!!", $hahayourugly);
					$session['user']['charm'] -=$hahayourugly;
					debuglog("losy $hahayourugly charm at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 14:
					$pvpg = get_module_setting("pvpfightgain");
					output("`0You reach in to the cookie jar and pull out a Biscuit. You recall Legend saying that these are Nights favorate type.");
					output("`nYou wonder what powers it will give you, you eat it as though it is the last food on earth!");
					output("`n`nYou gain `^%s`0 Player Fight!!", $pvpg);
					$session['user']['playerfights'] +=$pvpg;
					debuglog("gained $pvpg pvp fights at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 15:
					$mindp = get_module_setting("mindonationpoints");
					$maxdp = get_module_setting("maxdonationpoints");
					$dp = e_rand($mindp, $maxdp);
					output("`0You reach in to the cookie jar and pull out a Shortbread Cookie. You recall a old rhyme... Amandas little baby likes shortnin' bread, Amandas little baby likes shortnin'");
					output("shortnin', Amandas little babys like shortnin' bread...");
					output("`nYou eat the Shortbread Cookie wondering who the hell Amanda is!");
					output("`n`nYou gain `^%s`0 Donation Points!!", $dp);
					$session['user']['donation'] +=$dp;
					debuglog("got $dp donation points at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
				break;
				
				case 16:
					output("You reach in to the cookie jar and pull out a Fortune cookie.");
					output("`nYou eat the Shortbread Cookie, you wonder if Fortune cookies are actually cookies!");
					output("`n`nToday Fortune is not on your side: Your Dead!!");
					$session['user']['hitpoints'] =0;
					debuglog("killed at the cookie jar");
					tlschema("nav");
					addnav("The Graveyard","graveyard.php");
					tlschema();
				break;
				
				case 17:
					$degrade = get_module_setting("eatweaponvalue");
					$degradenum = round($session['user']['weaponvalue']/$degrade);
					output("`0You reach in to the cookie jar and pull out some cookie dough.");
					output("`nYou dont eat the dough... it looks old. What you do is throw it over your shoulder.");
					output("`n`nIt lands on your `^`%s`0 degrading your `^%s`0 value!", $session['user']['weapon']);
					$session['user']['weaponvalue'] -=$degradenum;
					debuglog("wepon devalued $degradenum gold at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;			

				case 18:
					$degrade = get_module_setting("eatarmorvalue");
					$degradenum = round($session['user']['armorvalue']/$degrade);
					output("`0You reach in to the cookie jar and pull out some cookie dough.");
					output("`nYou dont eat the dough... it looks old. What you do is throw it over your shoulder.");
					output("`n`nIt lands on your `^`%s`0 degrading your `^%s`0 value!", $session['user']['armor']);
					$session['user']['armorvalue'] -=$degradenum;
					debuglog("armor devalued $degradenum gold at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;	
				
				case 19:
					$mingem = get_module_setting("mindfindgems");
					$maxgem = get_module_setting("maxfindgem");
					$gemadd = e_rand($mingem, $maxgem);
					output("`0You reach in to the cookie jar and pull out... GEMS!");
					output("`nYou gain `^%s`0 gems!",$gemadd);
					$session['user']['gems'] +=$gemadd;
					debuglog("gained $gemadd gems at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;	
				
				case 20:
					$armname = get_module_setting("newarmname");
					output("`0You reach in to the cookie jar and pull out a Oreo. Yum yum.");
					output("`nYou pull apart the two cookies and eat the inside, then you toss the rest a few feet away from you.");
					output("`n`nThe rest of the cookie landed on your armor! Your armor is now a `^%s`0!!", $armname);
					$session['user']['armor'] =$armname;
					debuglog("ar,pr renamed to $armname at the cookiejar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 21:
					$minhp = get_module_setting("gainhitpointspermin");
					$maxhp = get_module_setting("gainhitpointspermax");
					$addhp = e_rand($minhp, $maxhp);
					$hpgain = round($session['user']['hitpoints']*$addhp);
					output("`0You reach in to the cookie jar and pull a dark, black cookie that hisses in your hand...");
					output("`nYou, with much fright eat the cookie.");
					output("`n`nYUCK!  At least you gain `^%s`0 hitpoints!", $hpgain);
					$session['user']['hitpoints'] +=$hpgain;
					debuglog("gained $hpgain hitpoints at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 22:
					$mingf = get_module_setting("gaingravefightmin");
					$maxgf = get_module_setting("gaingravefightmax");
					$addgf = e_rand($mingf, $maxgf);
					output("`0You reach in to the cookie jar and pull pile of dirt... Huh?");
					output("`nLooks like a pile of dirt, tastes like dirt.. So it must be dirt.");
					output("`n`nNot thinking, you eat it. You gain `^%s`0 gravefights", $addgd);
					$session['user']['gravefights'] +=$addgf;
					addnews("`^%s`0 was seen eating  `bdirt`b out of a Cookie Jar!", $session['user']['name']);
					debuglog("gained $addgf gravefights at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 23:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a weight.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYou gain `^1`0 point of Attack!");
					$session['user']['attack'] +=1;
					debuglog("gained 1 point of attack at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 24:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a weight.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYou loose `^1`0 point of Attack!");
					$session['user']['attack'] -=1;
					debuglog("lost 1 point of attack at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 25:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a rock.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYou gain `^1`0 point of Defense!!");
					$session['user']['defense'] +=1;
					debuglog("gained 1 point of defense at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 26:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a rock.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYou loose `^1`0 point of Defense!!");
					$session['user']['defense'] -=1;
					debuglog("lost 1 point of defense at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 27:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a sword.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYour `^%s`0 is sharper!!", $session['user']['weapon']);
					$session['user']['weapondmg'] +=1;
					debuglog("weapon  gained 1 point of attack at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 28:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a sword.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYour `^%s`0 is broken !!", $session['user']['weapon']);
					$session['user']['weapondmg'] -=1;
					debuglog("weapon  lost 1 point of attack at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 29:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a sheild.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYour `^%s`0 is stronger!!", $session['user']['armor']);
					$session['user']['armordef'] +=1;
					debuglog("armor  gained 1 point of defense at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 30:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a sheild.");
					output("`nA Magic cookie maybe? You eat it and...");
					output("`n`nYour `^%s`0 is broken!!", $session['user']['armor']);
					$session['user']['armordef'] -=1;
					debuglog("armor  lost 1 point of defense at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 31:
					$mincharm = get_module_setting("yoursosexyigrantyoucharm");
					$maxcharm = get_module_setting("yoursosexyigrantyoumorecharm");
					$charm = e_rand($mincharm, $maxcharm);
					output("`0You reach in to the cookie jar and pull out a vial? Vials are cookies?");
					output("`nOh well, you pop off the cap and down the contents of the vial.");
					output("`n`nYou gain `^%s`0 charm!!", $charm);
					$session['user']['charm'] +=$charm;
					debuglog("gained $charm charm at the cookie jar");
					tlschema("nav");
					addnav("Go to The Village","village.php");
					tlschema();
				break;
				
				case 32:
					output("`0You reach in to the cookie jar and pull out a cookie that looks like a cloud.");
					output("`nYou wonder what this is. You eat it and feel as though...");
					output("`n`nYou have a new day!!");
					debuglog("got new day from the cookie jars");
					tlschema("nav");
					addnav("NEW DAY","newday.php");
					tlschema();
				break;
				}     
			}
		page_footer();
}
?>