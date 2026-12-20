<?php
// translator ready
// addnews ready

function racehorse_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Equine",
		"version"=>"1.1",
		"author"=>"Rowne Mastaile",
		"category"=>"Races",
		"download"=>"",
		"settings"=>array(
			"Equine Race Settings,title",
			"villagename"=>"Name for the Equine village|Breyar",
			"minedeathchance"=>"Chance for Equines to die in the mine,range,0,100,1|90",
		),
	);
	return $info;
}

function racehorse_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("villagetext");
	module_addhook("stabletext");
	module_addhook("travel");
	module_addhook("charstats");
	module_addhook("validlocation");
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("raceminedeath");
	module_addhook("stablelocs");
	module_addhook("equinetravel");
	return true;
}

function racehorse_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Equine to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Equine'";
	db_query($sql);
	if ($session['user']['race'] == 'Equine')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racehorse_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Equine";
	switch($hookname){
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
		}
		break;
	case "changesetting":
		// Ignore anything other than villagename setting changes
		if ($args['setting'] == "villagename" && $args['module']=="racehorse") {
			if ($session['user']['location'] == $args['old'])
				$session['user']['location'] = $args['new'];
			$sql = "UPDATE " . db_prefix("accounts") .
				" SET location='" . $args['new'] .
				"' WHERE location='" . $args['old'] . "'";
			db_query($sql);
			if (is_module_active("cities")) {
				$sql = "UPDATE " . db_prefix("module_userprefs") .
					" SET value='" . $args['new'] .
					"' WHERE modulename='cities' AND setting='homecity'" .
					"AND value='" . $args['old'] . "'";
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
		output("`0<a href='newday.php?setrace=$race$resline'>On the open grasslands of %s</a>, the gathering of `&equines`0; you were always praised for being one of the fastest of the herd and because of this, you were entrusted with many important tasks and even awarded the oppurtunity for trade, being so swift.`n`n", $city, true);
		addnav("`&Equine`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`&As an equine, your speed and swiftness cannot be matched, you can travel greater distances than any other race.`n`^You gain more travel points!");
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					//new farmthing, set them to wandering around this city.
					set_module_setting("newest-$city",
							$session['user']['acctid'],"cities");
				}
				set_module_pref("homecity",$city,"cities");
				$session['user']['location']=$city;
			}
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racehorse_checkcity();
			$args['turnstoday'] .= ", Race (Equine): 1";
			output("`n`&Because you are an Equine you gain `^20 `&extra travel points for today!`n`0");
		}
		break;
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
		racehorse_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, The Gathering of Equines`b`c`n`7This is %s, the home of the Horse-kind and it's not really like any other you've ever seen, there are many huts of different sizes but they're sparse and spread out over a wide area, making this both one of the biggest and yet, most strangely empty cities you've ever been in.  The villagers don't seem to mill about as they would in other town, instead they scoot past you, relocating items and taking things from or adding to nearby crates.  Very rarely do you catch a glimpse of one of them sleeping, standing or doing anything other than running.`n", $city, $city);
			$args['schemas']['text'] = "module-racehorse";
			$args['clock']="`n`7A clunky looking Mustelid-made sundial rested precariously against a stack of nearby crates reads `&%s`7.`n";
			$args['schemas']['clock'] = "module-racehorse";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7A smaller contraption next to it reads `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racehorse";
			}
			$args['title']=array("%s, Gathering of Equines", $city);
			$args['schemas']['title'] = "module-racehorse";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racehorse";
			$args['talk']="`n`&Nearby some villagers talk:`n";
			$args['schemas']['talk'] = "module-racehorse";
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
				$args['newest']="`n`7As you wander your new home, you feel the occasional brisque breeze blow past you which you attribute to an equine on one of their runs.";
			} else {
				$args['newest']="`n`7Wandering the village, caught up in the whirlwind of equine movement, is `&%s`7.";
			}
			$args['schemas']['newest'] = "module-racehorse";
			$args['section']="village-$race";
			$args['stablename']="Swifthoof's Irrelevancies";
			$args['schemas']['stablename'] = "module-racehorse";
			$args['gatenav']="Village Boundaries";
			$args['schemas']['gatenav'] = "module-racehorse";
			unblocknav("stables.php");
		}
		break;
	case "stabletext":
		if ($session['user']['location'] != $city) break;
		$args['title'] = "Swifthoof's Irrelevancies";
		$args['schemas']['title'] = "module-racehorse";
		$args['desc'] = "`6One of the larger huts of the grasslands holds a number of pens containing creatures of all shapes and sizes, which might be attributed as mounts.  Of course, these Equines being what they are they probably don't actually require mounts but they might be good for sale ... quite why this trader is doing that here however instead of in one of the other cities is not quite conceivable.  As you approach, Swifthoof shnorts, \"`^Ehhh, another slow one, so what do you need, %s?`6\", he asks in condescending, whickered tones.";
		$args['schemas']['desc'] = "module-racehorse";
		$args['lad']="friend";
		$args['schemas']['lad'] = "module-racehorse";
		$args['lass']="friend";
		$args['schemas']['lass'] = "module-racehorse";
		$args['nosuchbeast']="`6\"`^I don't gots one of those, whatever `ithat`i is.`6\", Swifthoof mutters.";
		$args['schemas']['nosuchbeast'] = "module-racehorse";
		$args['finebeast']=array(
			"`6\"`^That beast is pretty fast.  It's almost as fast as I am.  ... but not quite.`6\", explains Swifthoof.`n`n",
			"`6\"`^Merrick thinks he knows it all but he has no idea how to bring the potential of speed from his mounts.  None at all.`6\", Swifthoof boasts.`n`n",
			"`6\"`^This one's a beefy brute, it might not help its speed but it could probably take more of a beating ...`6\". he comments in passing.`n`n",
			"`6\"`^Whilst I dislike reliance on mounts, I can assure you that I care deeply for my creatures and I'm sure that none could share the level of bond that I do with some of them.`6\". explains Swifthoof.`n`n",
			"`6\"`^No matter what the price, we Equine are too proud to swindle, it will be an honest price`6\", notes Swifthoof adamantly.`n`n",
			);
		$args['schemas']['finebeast'] = "module-racehorse";
		$args['toolittle']="`6Swifthoof looks over the gold and gems you offer and snorts loudly, \"`^Obviously you misheard my price.  This %s will cost you `&%s `^gold  and `%%s`^ gems and not a penny less.`6\"";
		$args['schemas']['toolittle'] = "module-racehorse";
		$args['replacemount']="`6Patting %s`6 on the rump, you hand the reins as well as the money for your new creature, and Swifthoof hands you the reins of a `&%s`6.";
		$args['schemas']['replacemount'] = "module-racehorse";
		$args['newmount']="`6You hand over the money for your new creature, and Swifthoof hands you the reins of a new `&%s`6.";
		$args['schemas']['newmount'] = "module-racehorse";
		$args['nofeed']="`6\"`^No %s, I don't stock feed here.  I will not explain myself.  Perhaps you should look elsewhere to feed your creature.`6\"";
		$args['schemas']['nofeed'] = "module-racehorse";
		$args['nothungry']="`&%s`6 picks briefly at the food and then ignores it.  Swifthoof, being the honest Equine that he is, shakes his head and hands you back your gold.";
		$args['schemas']['nothungry'] = "module-racehorse";
		$args['halfhungry']="`&%s`6dives into the provided food and gets through about half of it before stopping.  \"`^Well, it wasn't as hungry as you thought.`6\" says Swifthoof as he hands you back all but %s gold.";
		$args['schemas']['halfhungry'] = "module-racehorse";
		$args['hungry']="`6%s`6 seems to inhale the food provided.  %s`6, the greedy creature that it is, then goes snuffling at Swifthoof's pockets for more food.`nSwifthoof shakes his head in disbelief and collects `&%s`6 gold from you.";
		$args['schemas']['hungry'] = "module-racehorse";
		$args['mountfull']="`n`6\"`^Well, %s, your %s`^ was truly hungry today, but we've got it full up now.  Come back tomorrow if it hungers again, and I shall see to your beast's needs.`6\", states Swifthoof flatly.";
		$args['schemas']['mountfull'] = "module-racehorse";
		$args['nofeedgold']="`6\"`^No, there is just not enough money to pay for food here.`6\"  Swifthoof turns his back on you, and you lead %s away to find other places for feeding.";
		$args['schemas']['nofeedgold'] = "module-racehorse";
		$args['confirmsale']="`n`n`6Swifthoof eyes your mount up and down, checking it over carefully.  \"`^Are you quite sure you wish to part ways with your companion?  It seems to have formed a strong bond with you.`6\"";
		$args['schemas']['confirmsale'] = "module-racehorse";
		$args['mountsold']="`6With but a single tear, you hand over the reins to your %s`6 to Swifthoof.  The tear dries quickly, and the %s in hand helps you quickly overcome your sorrow.";
		$args['schemas']['mountsold'] = "module-racehorse";
		$args['offer']="`n`n`6Swifthoof strokes your creature's flank and offers you `&%s`6 gold and `%%s`6 gems for %s`6.";
		$args['schemas']['offer'] = "module-racehorse";
		break;
	case "stablelocs":
		tlschema("mounts");
		$args[$city]=sprintf_translate("The Village of %s", $city);
		tlschema();
		break;
	case "equinetravel":
		if ($session['user']['race'] == "Equine") $args['available'] += 20;		
		break;
	}
	return $args;
}

function racehorse_checkcity(){
	global $session;
	$race="Equine";
	$city=get_module_setting("villagename");
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function racehorse_run(){

}
?>
