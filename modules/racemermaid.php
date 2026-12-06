<?php
///This file was altered from the racehuman written by Eric Stevens
///What it adds: Adds the "mermaid" race to your race selections.
///Mermaid abilities: Less turns, more creature EXP.
///Also adds "Atlantis" to your cities list.
///BUG ALERT! For some damn reason the "Green Dragon" race ASSUMES that Atlantis is it's home town...
///So the Weapons/Armory shop and Blurspring are here. This is rare, but known to happen ocassionally.
///V1.1: Corrected exp glitch, fixed EXP ratio to a much lower boost, dropped another turn.


function racemermaid_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Mermaid",
		"version"=>"1.1",
		///Version 1.0 had a few glitchy issues, AND had WAY too high of an EXP bonus.
		"author"=>"Adam Churchill",
		"category"=>"Races",
		"download"=>"http://www.dragonprime.net, view the races category",
		"settings"=>array(
			"Mermaid Race Settings,title",
			"villagename"=>"Name for the Mermaid village|Atlantis",
			"minedeathchance"=>"Chance for Mermaids to die in the mine,range,0,100,1|90",
		),
	);
	return $info;
}

function racemermaid_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("villagetext");
	module_addhook("stabletext");
	module_addhook("travel");
	module_addhook("charstats");
	module_addhook("validlocation");
	module_addhook("validforestloc");
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("raceminedeath");
	module_addhook("stablelocs");
	module_addhook("racenames");
	return true;
}

function racemermaid_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Mermaid to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Mermaid'";
	db_query($sql);
	if ($session['user']['race'] == 'Mermaid')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racemermaid_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Mermaid";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
		}
		break;
	case "changesetting":
		// Ignore anything other than villagename setting changes
		if ($args['setting'] == "villagename" && $args['module']=="racemermaid") {
			if ($session['user']['location'] == $args['old'])
				$session['user']['location'] = $args['new'];
			$sql = "UPDATE " . db_prefix("accounts") .
				" SET location='" . addslashes($args['new']) .
				"' WHERE location='" . addslashes($args['old']) . "'";
			db_query($sql);
			if (is_module_active("cities")) {
				$sql = "UPDATE " . db_prefix("module_userprefs") .
					" SET value='" . addslashes($args['new']) .
					"' WHERE modulename='cities' AND setting='homecity'" .
					"AND value='" . addslashes($args['old']) . "'";
				db_query($sql);
			}
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
			addcharstat("Vital Info");
			addcharstat("Race", translate_inline($race));
		}
		break;
	case "chooserace":
		output("`0<a href='newday.php?setrace=$race$resline'>Deep within the waters of the world, The ocean of lost souls; always swimming this way and that, in fear of the evil beast that preys on merchildren, the `@Green Dragon`0, never to be seen again.`n`n((EXP HOUNDS ONLY! GEM/GOLD MINERS STAY AWAY!))", $city, true);
		addnav("`&Mermaid`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['sex']==SEX_MALE)
		    break;
		if ($session['user']['race']==$race){
			output("`&As a mermaid, you can't move as fast, so you loose a forest fight every day, however, you have your own abilities.`n`^You tend to gain more EXP from battles, due to mystical abilities of the mermaid race.!");
			output("`4Nobody's perfect; Mermaids aren't very good in the mines, they can't walk, and will likely die if they go there.");
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					//new farmthing, set them to wandering around this city.
					set_module_setting("newest-$city",
							$session['user']['acctid'],"cities");
				}
				set_module_pref("homecity",$city,"cities");
				if ($session['user']['age'] == 0)
					$session['user']['location']=$city;
			}
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racehuman_checkcity();
			$args['turnstoday'] .= ", Race (Mermaid): -1";
			$session['user']['turns']-=2;
			output("`n`&Because you are Mermaid, you `^LOSE 2 `& forest fights for today! Sucks for you, don't it?`n`0");
		}
		break;
	case "validforestloc":
	case "validlocation":
		if (is_module_active("cities"))
			$args[$city]="village-$race";
		break;
	case "moderate":
		if (is_module_active("cities")) {
			tlschema("commentary");
			$args["village-$race"]=sprintf_translate("City of %s", $city);
			tlschema();
		}
		break;
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			racemermaid_checkcity();
			$args['creatureexp']=round($args['creatureexp']*1.15,0);
		}	
		break;
	case "travel":
		$capital = getsetting("villagename", LOCATION_FIELDS);
		$hotkey = substr($city, 0, 1);
		tlschema("module-cities");
		if ($session['user']['location']==$capital){
			addnav("Safer Travel");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city");
		}elseif ($session['user']['location']!=$city){
			addnav("More Dangerous Travel");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city&d=1");
		}
		if ($session['user']['superuser'] & SU_EDIT_USERS){
			addnav("Superuser");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city&su=1");
		}
		tlschema();
		break;	
	case "villagetext":
		racemermaid_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, City of the Sea`b`c`n`7You are standing in the heart of %s.  Though called a city, it's really just some buildings under the water. There are no real defences, but not far from here, you can see the oceans roll on for miles.`n", $city, $city);
			$args['schemas']['text'] = "module-racemermaid";
			$args['clock']="`n`7The sea witch in the middle of the town proclaims that it is now `&%s`7.`n";
			$args['schemas']['clock'] = "module-racemermaid";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7A She also notes that the day is `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racemermaid";
			}
			$args['title']=array("%s, City of the Sea", $city);
			$args['schemas']['title'] = "module-racemermaid";
			$args['sayline']="sings";
			$args['schemas']['sayline'] = "module-racemermaid";
			$args['talk']="`n`&Nearby you can here villagers singing:`n";
			$args['schemas']['talk'] = "module-racemermaid";
			$new = get_module_setting("newest-$city", "cities");
			if ($new != 0) {
				$sql =  "SELECT name FROM " . db_prefix("accounts") .
					" WHERE acctid='$new'";
				$result = db_query_cached($sql, "newest-$city");
				$row = db_fetch_assoc($result);
				$args['newestplayer'] = $row['name'];
				$args['newestid']=$new;
			} else {
				$args['newestplayer'] = $new;
				$args['newestid']="";
			}
			if ($new == $session['user']['acctid']) {
				$args['newest']="`n`7As you swim though your new home, you feel your jaw dropping at the wonders around you. You note people staring, and hope they don't plan on eating you.";
			} else {
				$args['newest']="`n`7Swimming through the village, jaw agape, is `&%s`7. Don't they look tasty?";
			}
			$args['schemas']['newest'] = "module-racemermaid";
			$args['section']="village-$race";
			$args['stablename']="The Sea Witch's Bestiary";
			$args['schemas']['stablename'] = "module-racemermaid";
			$args['gatenav']="Whirlpools";
			$args['schemas']['gatenav'] = "module-racemermaid";
			unblocknav("stables.php");
		}
		break;
	case "stabletext":
		if ($session['user']['location'] != $city) break;
		$args['title'] = "The Sea Witch's Bestiary";
		$args['schemas']['title'] = "module-racemermaid";
		$args['desc'] = "`6Just outside the outskirts of the city beneath the ocean, the Sea Witch is entertaining people, fascinated with her strange mounts. \"`^Ahh! how can I help you today, my %s?`6\" She asks in a spooku voice.";
		$args['schemas']['desc'] = "module-racemermaid";
		$args['lad']="friend";
		$args['schemas']['lad'] = "module-racemermaid";
		$args['lass']="friend";
		$args['schemas']['lass'] = "module-racemermaid";
		$args['nosuchbeast']="`6\"`^I'm sorry, I don't stock any such animal.`6\", the Sea witch say apologetically.";
		$args['schemas']['nosuchbeast'] = "module-racemermaid";
		$args['finebeast']=array(
			"`6\"`^Yes, yes, that's one of my finest creations!`6\" says the Sea Witch.`n`n",
			"`6\"`^No being above the sea has a finer specimen than this!`6\" The Sea witch boasts.`n`n",
			"`6\"`^Doesn't this one have fine musculature?`6\" She asks.`n`n",
			"`6\"`^You'll not find a better trained creature on the land!`6\" exclaims the Sea Witch.`n`n",
			"`6\"`^And a bargain this one'd be at twice the price!`6\" booms the Sea Witch.`n`n",
			);
		$args['schemas']['finebeast'] = "module-racemermaid";
		$args['toolittle']="`6the Sea Witch looks over the gold and gems you offer and casts you a threatening glance, \"`^Obviously you misheard my price.  This %s will cost you `&%s `^gold  and `%%s`^ gems and not a penny less. Try and scam me again, and I'll have you for dinner.`6\"";
		$args['schemas']['toolittle'] = "module-racemermaid";
		$args['replacemount']="`6Patting %s`6 on the rump, you hand the reins as well as the money for your new creature, and the Sea Witch hands you the reins of a `&%s`6.";
		$args['schemas']['replacemount'] = "module-racemermaid";
		$args['newmount']="`6You hand over the money for your new creature, and the Sea witch lowers her ugly head, and says a few words making a creature appear. She then hands you the reins of a new `&%s`6.";
		$args['schemas']['newmount'] = "module-racemermaid";
		$args['nofeed']="`6\"`^I'm terribly sorry %s, but I don't stock feed here.  I'm not a common stable after all!  Perhaps you should look elsewhere to feed your creature.`6\"";
		$args['schemas']['nofeed'] = "module-racemermaid";
		$args['nothungry']="`&%s`6 picks briefly at the food and then ignores it.  The Sea Witch, being honest, shakes her ugly head and hands you back your gold.";
		$args['schemas']['nothungry'] = "module-racemermaid";
		$args['halfhungry']="`&%s`6 dives into the provided food and gets through about half of it before stopping.  \"`^Well, %s wasn't as hungry as you thought.`6\" says the Sea Witch as she hands you back all but %s gold.";
		$args['schemas']['halfhungry'] = "module-racemermaid";
		$args['hungry']="`6%s`6 seems to inhale the food provided.  %s`6, the greedy creature that it is, then goes snuffling at the Sea Witch's pockets for more food.`nThe Sea Witch shakes her revolting head in amusement and collects `&%s`6 gold from you.";
		$args['schemas']['hungry'] = "module-racemermaid";
		$args['mountfull']="`n`6\"`^Well, %s, your %s`^ is full up now.  Come back tomorrow if it hungers again, and I'll be happy to sell you more.`6\" says the Sea Witch says with a genial smile.";
		$args['schemas']['mountfull'] = "module-racemermaid";
		$args['nofeedgold']="`6\"`^I'm sorry, but that is just not enough money to pay for food here. Now leave before I feed YOU to your creature.`6\"  The Sea witch turns her back on you, and you lead %s away to find other places for feeding.";
		$args['schemas']['nofeedgold'] = "module-racemermaid";
		$args['confirmsale']="`n`n`6The Sea Witch eyes your mount up and down, checking it over carefully.  \"`^Are you quite sure you wish to part with this creature? It looks so healthy and tasty... er...that is healthy and youthful.`6\"";
		$args['schemas']['confirmsale'] = "module-racemermaid";
		$args['mountsold']="`6With but a single tear, you hand over the reins to your %s`6 to the Sea Witch's henchmen.  The tear dissipates into the waters around you, and the %s in hand helps you quickly overcome your sorrow.";
		$args['schemas']['mountsold'] = "module-racemermaid";
		$args['offer']="`n`n`6The Sea Witch licks your creature's ear and offers you `&%s`6 gold and `%%s`6 gems for %s`6.";
		$args['schemas']['offer'] = "module-racemermaid";
		break;
	case "stablelocs":
		tlschema("mounts");
		$args[$city]=sprintf_translate("The Ocean of %s", $city);
		tlschema();
		break;
	}
	return $args;
}

function racemermaid_checkcity(){
	global $session;
	$race="Mermaid";
	$city=get_module_setting("villagename");
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function racemermaid_run(){

}
///Questions or concerns about this race? check out http://www.dragonprime.net, and pm the username "laurent" or e-mail legend_of_soj@hotmail.com :)
?>
