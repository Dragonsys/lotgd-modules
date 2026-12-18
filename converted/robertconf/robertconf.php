<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function robertconf_getmoduleinfo(){
	$info = array(
		"name"=>"Confections Shop",
		"author"=>"Chris Vorndran, idea: Robert<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/robertconf/robertconf.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"settings"=>array(
			"Confections Settings,title",
				"max"=>"How many confections can a person purchase?,int|10",
				"cost"=>"Cost per confection,int|10",
				"tophp"=>"Maximum HP that one can gain,int|4",
				"who"=>"What is the name of the owner?,text|Robert",
				"Please no colour codes.,note",
				"If a person goes over this Tummy Aches will occur.,note",
				"oust"=>"How long is a person not allowed to go in after getting a tummy ache (game days),range,1,10,1|2",
				"shoploc"=>"Location of the shop (village name),string,25|".getsetting("villagename",LOCATION_FIELDS),
				"cycle"=>"What confections are being served?,enum,0,cookies,1,tarts,2,pastries,3,sugarbombs|0",
		),
		"prefs"=>array(
			"Confections Prefs,title",
				"amnt"=>"How many confections have been bought?,int|0",
				"totalhp"=>"How much HP (total) has the person gained,int|0",
				"tummy"=>"Does the person have a tummy ache?,bool|0",
				"daysleft"=>"How many days left? (if the person had a tummy ache),int|0",
		),
	);
	return $info;
}
function robertconf_install(){
	module_addhook("village");
	module_addhook("newday-runonce");
	module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("scene");
	return true;
}
function robertconf_uninstall(){
	return true;
}
function robertconf_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'robertconf') {
				$args['file'] = 'assets/robertconf/scene.webp';
				$args['alt'] = translate_inline("Village: Confections Shop");
			}
			break;
		case "village":
			if ($session['user']['location'] == get_module_setting("shoploc", "robertconf")){
				tlschema($args['schemas']['marketnav'] ?? 'village');
				addnav($args['marketnav'] ?? 'Market Street');
				tlschema();
				addnav(array("%s's Confections",get_module_setting("who", "robertconf")),"runmodule.php?module=robertconf&op=enter");
			}
			break;
		case "changesetting":
			if (($args['setting'] ?? '') == "villagename"){
				if (($args['old'] ?? '') == get_module_setting("shoploc", "robertconf")){
					set_module_setting("shoploc", $args['new'] ?? '', "robertconf");
				}
			}
			break;
		case "newday-runonce":
			$next = (int)get_module_setting("cycle", "robertconf") + 1;
			set_module_setting("cycle",($next > 3 ? 0 : $next),"robertconf");
			break;
		case "newday":
			$hp = (int)get_module_pref("totalhp", "robertconf");
			// The ban ends on the new day that finds no days left; 1.1.2 printed the "allowed once more" line to everyone.
			$wasbanned = (int)get_module_pref("tummy", "robertconf");
			if ($wasbanned && (int)get_module_pref("daysleft", "robertconf") > 0){
				increment_module_pref("daysleft",-1,"robertconf");
				$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] - $hp;
				if ($session['user']['hitpoints'] <= 0) $session['user']['hitpoints'] = 1;
				output("`n`@Still having your stomach ache, you lose `\$%s `@%s in pain.`n",
					$hp,translate_inline($hp==1?"hitpoint":"hitpoints"));
			}
			if((int)get_module_pref("daysleft", "robertconf") <= 0){
				set_module_pref("tummy",0,"robertconf");
				if ($wasbanned) output("`n`@As you have been resting for `^%s `@days, you are now allowed to visit the candy shop once more.`n",get_module_setting("oust", "robertconf"));
				set_module_pref("totalhp",0,"robertconf");
			}
			set_module_pref("amnt",0,"robertconf");
			break;
		}
	return $args;
}

/** The confection being served and its price. */
function robertconf_item(): array {
	$confections = array(translate_inline("cookie"),translate_inline("tart"),translate_inline("pastry"),translate_inline("sugarbomb"));
	$cycle = (int)get_module_setting("cycle", "robertconf");
	return array(
		"name"=>$confections[$cycle] ?? $confections[0],
		"cost"=>max(0, (int)get_module_setting("cost", "robertconf")),
	);
}

function robertconf_context(int $cost): string {
	global $session;
	return (string)$session['user']['acctid'].":buy:".$cost;
}

/** The "buy one" form: a POST with the game's one-use token. */
function robertconf_form(string $label, int $cost): string {
	return resurrection_content_form("runmodule.php?module=robertconf&op=purchase", "robertconf-buy", robertconf_context($cost), resurrection_presentation('inline-form'))
		. "<button class='".resurrection_button_class(true)."'>".htmlspecialchars(full_sanitize($label), ENT_QUOTES, 'UTF-8')."</button></form>";
}

function robertconf_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/villagenav.php");
	$op = (string)httpget('op');
	$who = (string)get_module_setting("who", "robertconf");
	$item = robertconf_item();
	$cycle = $item['name'];
	$cost = $item['cost'];
	$gen = translate_inline($session['user']['sex']==0?"his":"her");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=robertconf&op=enter";
	// 1.1.2 took the gold on the GET of op=purchase. Buying is now a POST with a one-use token.
	if ($op == "purchase" && !$post) $op = "enter";

	$state = "";   // "bought", "poor" or "banned" after a purchase
	$gain = 0;
	$ache = false;
	if ($op == "purchase") {
		$refusal = "You did not buy a confection. Nothing was changed.";
		// The daily count resets at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Confections Shop", $refusal, array("Return to the shop", $home));
		}
		resurrection_consume_action("robertconf-buy", robertconf_context($cost));
		try {
			resurrection_player_mutation(function () use ($cost, &$gain, &$ache, $gen) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
					true, array("robertconf", $uid));
				unset($GLOBALS['module_prefs'][$uid]['robertconf']);
				// The shop is closed to a player with a tummy ache (1.1.2 trusted the nav flow).
				if ((int)get_module_pref("tummy", "robertconf") || (int)get_module_pref("daysleft", "robertconf") > 0) throw new DomainException('Banned.');
				if ((int)$session['user']['gold'] < $cost) throw new DomainException('Not enough gold.');
				$gain = e_rand(1,max(1,(int)get_module_setting("tophp", "robertconf")));
				$amnt = (int)get_module_pref("amnt", "robertconf") + 1;
				set_module_pref("amnt",$amnt,"robertconf");
				set_module_pref("totalhp",(int)get_module_pref("totalhp", "robertconf")+$gain,"robertconf");
				$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] + $gain;
				$session['user']['gold'] = (int)$session['user']['gold'] - $cost;
				if ($amnt > (int)get_module_setting("max", "robertconf")){
					$ache = true;
					set_module_pref("tummy",1,"robertconf");
					addnews("%s `2screamed bloody murder until the healer came and relieved %s tummy ache."
						,$session['user']['name'],$gen);
					set_module_pref("daysleft",(int)get_module_setting("oust", "robertconf"),"robertconf");
				}
			});
			$state = "bought";
		} catch (DomainException $error) {
			if ($error->getMessage() === 'Not enough gold.') $state = "poor";
			elseif ($error->getMessage() === 'Banned.') $state = "banned";
			else resurrection_refuse_page(409, $refusal, "Confections Shop", $refusal, array("Return to the shop", $home));
		}
	} else {
		// The shop's front step begins a new day when one is due, so the buy form is never one the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header(array("%s's Confections",$who));

	$days = (int)get_module_pref("daysleft", "robertconf");
	$tummy = (int)get_module_pref("tummy", "robertconf");
	if ($op == "purchase" && $state == "bought"){
		output("`2%s `2hands you your `Q%s`2, which you gobble down quickly.",$who,$cycle);
		output("Stifling a burp, you can feel yourself feeling a bit stronger.");
		output("`n`n`^You gained `\$%s `^%s.`n",$gain,translate_inline($gain==1?"hitpoint":"hitpoints"));
		if ($ache){
			output("`nYou clutch your stomach and fall into a fit of pain.");
			output("You awaken, writing in pain.");
			output("It feels as if your stomach is going to burst open and you find yourself screaming for help.");
			output("The healer runs in and bids you away from any candy for %s days.`n",get_module_setting("oust", "robertconf"));
		}else{
			// 1.1.2: addnav(array("Purchase another %s",...), "...&op=purchase"), a GET that took the gold.
			rawoutput(robertconf_form(sprintf_translate("Purchase another %s", ucfirst($cycle)), $cost));
		}
	}elseif ($op == "purchase" && $state == "poor"){
		output("`2%s `2reaches for your gold, but is unable to find the correct amount.",$who);
		output("\"`@Please return once you have the correct amount of gold.`2\"");
	}elseif ($op == "purchase" && $state == "banned"){
		output("`2%s `2takes one look at you, seeing the crumbs mussed in with your hair and points to the door.",$who);
		output("\"`@Get out.`2\"");
	}else{
		if ($days <= 0 && !$tummy){
			output("`2%s `2greets you with a warm smile as you enter into his shop.",$who);
			output("\"`@Welcome to my store... would you care to purchase a `Q%s`@ for `^%s `@gold?`2\"",$cycle,$cost);
			rawoutput("<br>".robertconf_form(sprintf_translate("%s (%s gold)", ucfirst($cycle), $cost), $cost));
		}else{
			output("`2%s `2takes one look at you, seeing the crumbs mussed in with your hair and points to the door.",$who);
			output("\"`@Get out.`2\"");
		}
	}
	addnav("Leave");
	villagenav();
	page_footer();
}
