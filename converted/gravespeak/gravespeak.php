<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

//Adapted some code for the multiple village selection from the scry.php
require_once("lib/http.php");
require_once("lib/villagenav.php");

function gravespeak_getmoduleinfo(){
	$info = array(
		"name"=>"Grave Speak",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"1.1.0",
		"category"=>"Graveyard",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravespeak/gravespeak.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Allows for dead players to be able to speak to the living.",
		"settings"=>array(
			"Grave Speak Settings,title",
			"cost"=>"Cost to speak from dead to living (in favor),int|30",
			"take"=>"Does access get taken away after one visits the commentary area,bool|0",
		),
		"prefs"=>array(
			"Grave Speak Prefs,title",
			"access"=>"Does this user have access to talk to the living,bool|0",
			"visit"=>"Is this user in the middle of the visit that took their access away,bool|0",
		)
		);
	return $info;
}
function gravespeak_install(){
	// 1.1.2 put the purchase on the "ramiusfavors" hook. Resurrection never fires it; the Mausoleum's "mausoleum" hook does.
	module_addhook("mausoleum");
	module_addhook("footer-shades");
	module_addhook("shades");
	module_addhook("graveyard");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}
function gravespeak_uninstall(){
	return true;
}
function gravespeak_dohook($hookname,$args){
	global $session;
	$cost = max(0, (int)get_module_setting("cost","gravespeak"));
	switch ($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'gravespeak') {
				$args['file'] = 'assets/gravespeak/scene.webp';
				$args['alt'] = translate_inline("Shades: Grave Speak");
			}
			break;
		case "mausoleum":
			if (empty($session['user']['alive']) && (int)$session['user']['deathpower'] >= $cost){
				addnav("Ramius Favors");
				addnav(array("Access Mortal Realm (%s Favor)",$cost),"runmodule.php?module=gravespeak&op=purchase");
			}
			break;
		case "footer-shades":
			if (empty($session['user']['alive']) && (int)get_module_pref("access","gravespeak") == 1){
				addnav("Places");
				addnav("Speak to the Living","runmodule.php?module=gravespeak&op=changeup");
			}
			break;
		case "shades":
		case "graveyard":
			// Back in the Shades or the graveyard, the visit that used the pass up is over.
			if ((int)get_module_pref("visit","gravespeak") == 1) set_module_pref("visit",0,"gravespeak");
			break;
		case "newday":
			if ((int)get_module_pref("access","gravespeak") == 1){
				set_module_pref("access",0,"gravespeak");
			}
			if ((int)get_module_pref("visit","gravespeak") == 1){
				set_module_pref("visit",0,"gravespeak");
			}
			break;
		}
	return $args;
}

/** The state a form is bound to: the player, the step, the favor, the cost and the pass. */
function gravespeak_context(string $step, string $target = ''){
	global $session;
	return (int)$session['user']['acctid'].":$step:".(int)$session['user']['deathpower'].":".max(0, (int)get_module_setting("cost","gravespeak")).":".(int)get_module_pref("access","gravespeak").":".(int)get_module_pref("visit","gravespeak").":$target";
}

/** The two navs every page of the module ends with. */
function gravespeak_return(){
	addnav("Return");
	addnav("Return to the Shades","shades.php");
	addnav("Return to the Graveyard","graveyard.php");
}

function gravespeak_run(){
	global $session;
	require_once("lib/commentary.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$cost = max(0, (int)get_module_setting("cost","gravespeak"));
	$take = ((int)get_module_setting("take","gravespeak") == 1);
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$way = array("Return to the Shades","shades.php");

	// A living player has no business here.
	if (!empty($session['user']['alive'])){
		page_header("Graveyard Speaking");
		output("`\$Ramius`) pays no attention to the living.");
		villagenav();
		page_footer();
	}

	if ($op == "purchase"){
		$url = "runmodule.php?module=gravespeak&op=purchase";
		$bought = false;
		if ($post){
			$refusal = "You did not buy access to the mortal realm. Nothing was changed.";
			// The new day takes the pass away, so a form from before the rollover is not honoured after it.
			if (resurrection_day_rolled_over()){
				resurrection_require_post();
				resurrection_refuse_page(409, $refusal, "Graveyard Speaking", $refusal, $way);
			}
			resurrection_consume_action("gravespeak-purchase", gravespeak_context("purchase"));
			try {
				$bought = resurrection_player_mutation(function () use ($cost) {
					global $session;
					$uid = (int)$session['user']['acctid'];
					db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "gravespeak"));
					unset($GLOBALS['module_prefs'][$uid]['gravespeak']);
					// The checks the page made, made again now.
					if ((int)get_module_pref("access","gravespeak") != 0) return false;
					if ((int)$session['user']['deathpower'] < $cost) throw new DomainException('Not enough favor.');
					$session['user']['deathpower'] = (int)$session['user']['deathpower'] - $cost;
					set_module_pref("access",1,"gravespeak");
					return true;
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Graveyard Speaking", $refusal, array("Return to the Mausoleum", "graveyard.php?op=enter"));
			}
		}
		page_header("Graveyard Speaking");
		if ($bought){
			output("`\$Ramius looks at you with a smirk.");
			output(" \"`)So, you have such a longing for the Living Realm, that you chose to come to me?`\$\"");
			output(" He grins and traces a finger down his cheek.");
			output(" \"`)Well, I guess this can be arranged, for `&%s Favor`).`\$\"`n`n",$cost);
			output("Ramius walks up to you and hands you a small coupon, and then steals away `&%s Favor`\$.",$cost);
			output("He then points towards the Shades, \"`)There is where you shall find your link to the Living World.`\$\"");
			if ($take){
				output("`n`n`\$Ramius notes that once you go into this commentary area, your access shall be revoked, and you must purchase a new pass.");
			}
		}elseif ((int)get_module_pref("access","gravespeak") != 0){
			output("`\$Ramius looks at you and arches a brow.");
			output(" \"`)You have already purchased your pass to the real world... why do you come back here?`\$\"");
			output("He points towards the Shades.");
		}elseif ((int)$session['user']['deathpower'] < $cost){
			output("`\$Ramius looks at you and arches a brow.");
			output(" \"`)You do not have the favor for a pass to the real world.`\$\"");
		}else{
			resurrection_checkday_on_rollover();
			output("`\$Ramius looks at you with a smirk.");
			output(" \"`)So, you have such a longing for the Living Realm, that you chose to come to me?`\$\"");
			output(" He grins and traces a finger down his cheek.");
			output(" \"`)Well, I guess this can be arranged, for `&%s Favor`).`\$\"`n`n",$cost);
			rawoutput(resurrection_content_form($url, "gravespeak-purchase", gravespeak_context("purchase"))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(sprintf(translate_inline("Pay %s favor"), $cost), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
		gravespeak_return();
		addnav("M?Return to the Mausoleum","graveyard.php?op=enter");
		page_footer();
	}

	// The commentary pages ("changeup" lists the places or shows the village, "speak" shows the one chosen).
	if ($op != "changeup" && $op != "speak"){
		page_header("Graveyard Speaking");
		output("`\$Ramius`) looks at you and says nothing.");
		gravespeak_return();
		page_footer();
	}
	$access = ((int)get_module_pref("access","gravespeak") == 1);
	$visit = ((int)get_module_pref("visit","gravespeak") == 1);
	$cities = is_module_active("cities");
	$city = getsetting("villagename", LOCATION_FIELDS);

	// Where to look: the main village, or (with the Cities module) one of the villages it knows.
	$area = "village";
	$village = $city;
	$vloc = array();
	if ($cities){
		$vloc[$city] = "village";
		$vloc = modulehook("validlocation", $vloc);
		ksort($vloc);
		if ($op == "speak"){
			$want = (string)httpget("area");
			$wantname = (string)httpget("village");
			if (isset($vloc[$wantname]) && (string)$vloc[$wantname] === $want && preg_match('/\A[A-Za-z0-9_-]{1,20}\z/', $want)){
				$area = $want;
				$village = $wantname;
			}
		}
	}
	$selecting = ($cities && $op == "changeup");
	$url = "runmodule.php?module=gravespeak&op=".$op;
	if ($op == "speak" && $cities) $url .= "&area=".rawurlencode($area)."&village=".rawurlencode($village);

	// The pass: needed to look and to post. With "take" on, the first look uses it up and the visit goes on until the player leaves.
	if (!$visit && !$access){
		page_header("Graveyard Speaking");
		output("`\$Ramius looks at you and arches a brow.");
		output(" \"`)You have no pass to the real world... why do you come here?`\$\"");
		output("He points towards the Shades.");
		gravespeak_return();
		addnav("M?Return to the Mausoleum","graveyard.php?op=enter");
		page_footer();
	}
	if (!$visit && $take && !$selecting){
		// Looking in uses the pass up, so it is a form of its own, as is any other change.
		if (!$post){
			page_header("Graveyard Speaking");
			resurrection_checkday_on_rollover();
			output("`\$Ramius`) reminds you that your pass is good for one look into the mortal realm, and that it is gone once you have used it.`n`n");
			rawoutput(resurrection_content_form($url, "gravespeak-enter", gravespeak_context("enter", $area))
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Use the pass"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			gravespeak_return();
			page_footer();
		}
		$refusal = "You did not look into the mortal realm. Nothing was changed.";
		if (resurrection_day_rolled_over()){
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Graveyard Speaking", $refusal, $way);
		}
		resurrection_consume_action("gravespeak-enter", gravespeak_context("enter", $area));
		try {
			resurrection_player_mutation(function () {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "gravespeak"));
				unset($GLOBALS['module_prefs'][$uid]['gravespeak']);
				if ((int)get_module_pref("access","gravespeak") != 1) throw new DomainException('No pass.');
				set_module_pref("access",0,"gravespeak");
				set_module_pref("visit",1,"gravespeak");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Graveyard Speaking", $refusal, $way);
		}
	}

	// Comments posted from this page.
	addcommentary();
	page_header("Graveyard Speaking");
	if ($selecting){
		output("`\$Ramius appears next to you and arches a brow.");
		output(" \"`)To which city do you wish to speak?`\$\"");
		foreach($vloc as $loc=>$val) {
			addnav("Projecting");
			addnav(array("Project in %s", $loc), "runmodule.php?module=gravespeak&op=speak&area=".rawurlencode($val)."&village=".rawurlencode($loc));
		}
	}else{
		output("`\$While staring into the mortal realm, you are able to make out the people of %s:`n`n",$village);
		viewcommentary($area,"Project",25,"speaks from beyond");
	}
	gravespeak_return();
	page_footer();
}
