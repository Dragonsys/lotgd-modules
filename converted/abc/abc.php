<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function abc_getmoduleinfo(){
	$info = array(
		"name"=>"Aravis' Talismans",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"description"=>"A shoppe that sells Talismans. A Talisman will revive a character upon death.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/abc/abc.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"settings"=>array(
			"Aravis' Talismans Settings,title",
				"favor"=>"How much favor does a Talisman cost?,int|100",
				"max"=>"Chance (%) that a Talisman will malfunction?,range,0,10,1|5",
				"tloss"=>"How many turns are lost upon Talisman Ressurection?,range,1,10,1|6",
				"pvp"=>"Does a Talisman ressurect a PvP-death?,bool|1",
				"mindk"=>"What is the minimum DK before this shop will appear to a user?,int|0",
				"abcloc"=>"Where is Aravis stationed? (village name),string,25|".getsetting("villagename", LOCATION_FIELDS),
			),
		"prefs"=>array(
			"Aravis' Talismans Prefs,title",
				"has"=>"Does the user have a Talisman?,bool|0",
			),
		);
	return $info;
}
function abc_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("battle-defeat");
	module_addhook("scene");
	return true;
}
function abc_uninstall(){
	return true;
}
function abc_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "scene":
			// Not on its 'res' page: it happens in another place and keeps that place's scene.
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'abc' && ($_GET['op'] ?? '') !== 'res') {
				$args['file'] = 'assets/abc/scene.webp';
				$args['alt'] = translate_inline("Village: Aravis' Talismans");
			}
			break;
		case "changesetting":
			if (($args['setting'] ?? '') == "villagename"){
				if (($args['old'] ?? '') == get_module_setting("abcloc", "abc")){
					set_module_setting("abcloc", $args['new'] ?? '', "abc");
				}
			}
			break;
		case "village":
			if ($session['user']['location'] == get_module_setting("abcloc", "abc")
			&& (int)$session['user']['dragonkills'] >= (int)get_module_setting("mindk", "abc")){
				tlschema($args['schemas']['fightnav'] ?? 'village');
				addnav($args['fightnav'] ?? 'Blades Boulevard');
				tlschema();
				addnav("Aravis' Talismans","runmodule.php?module=abc&op=enter");
			}
			break;
		case "battle-defeat":
			if ((int)get_module_pref("has", "abc")){
				if (!(int)get_module_setting("pvp", "abc") && ($args['type'] ?? '') == "pvp"){
					// do nothing... :P
				}elseif((string)httpget('module') != "battlearena"){
					// This is to make sure that Battle Arena deaths don't take away the Talisman. :P
					blocknav("news.php");
					blocknav("shades.php");
					addnav("Continue","runmodule.php?module=abc&op=res");
				}
			}
			break;
		}
	return $args;
}

/** The shop's way home: the village, or the Shades for the dead. */
function abc_context(string $op): string {
	global $session;
	return (string)$session['user']['acctid'].":".$op;
}

function abc_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/villagenav.php");
	$op = (string)httpget('op');
	$favor = max(0, (int)get_module_setting("favor", "abc"));
	$mchance = (int)get_module_setting("max", "abc");
	$g = translate_inline($session['user']['sex']==1?"miss":"mister");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=abc&op=enter";
	$resurl = "runmodule.php?module=abc&op=res";
	$has = (int)get_module_pref("has", "abc");
	// 1.1.2 changed the player on the GET of op=buy and op=res. Both are now forms, sent as a POST with the game's one-use
	// token; a GET of either only shows the shop's page.
	if (($op == "buy" || $op == "res") && !$post) $op = ($op == "res" ? "res" : "enter");

	$result = "";   // "bought", "poor", "revived" or "failed"
	if ($post && $op == "buy"){
		$refusal = "You did not buy a Talisman. Nothing was changed.";
		resurrection_consume_action("abc-buy", abc_context("buy").":".$favor);
		try {
			resurrection_player_mutation(function () use ($favor) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
					true, array("abc", $uid));
				unset($GLOBALS['module_prefs'][$uid]['abc']);
				if (empty($session['user']['alive'])) throw new DomainException('Not alive.');
				// One Talisman at a time.
				if ((int)get_module_pref("has", "abc")) throw new DomainException('Already has one.');
				if ((int)$session['user']['deathpower'] < $favor) throw new DomainException('Not enough favor.');
				$session['user']['deathpower'] = (int)$session['user']['deathpower'] - $favor;
				set_module_pref("has", 1, "abc");
			});
			$result = "bought";
		} catch (DomainException $error) {
			if ($error->getMessage() !== 'Not enough favor.') {
				resurrection_refuse_page(409, $refusal, "Aravis' Talismans", $refusal, array("Return to Aravis' Talismans", $home));
			}
			$result = "poor";
		}
	}elseif ($post && $op == "res"){
		$refusal = "The Talisman did nothing. Nothing was changed.";
		resurrection_consume_action("abc-res", abc_context("res"));
		try {
			resurrection_player_mutation(function () use ($mchance, &$result) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
					true, array("abc", $uid));
				unset($GLOBALS['module_prefs'][$uid]['abc']);
				// 1.1.2 relied on the nav flow: only the dead, and only with a Talisman, may use one.
				if (!empty($session['user']['alive']) || !(int)get_module_pref("has", "abc")) throw new DomainException('No Talisman to use.');
				$i = e_rand(1,100);
				// Either way the Talisman is used up.
				set_module_pref("has", 0, "abc");
				if ($mchance != 0 && $i <= $mchance){
					$result = "failed";
				}else{
					// newday.php?resurrection=true is Ramius's ritual here, which asks for the 100 favor the 1.1.2 new day
					// took (to 0 at the lowest). Without 100 on hand the game would turn the Talisman's wearer away.
					if ((int)$session['user']['deathpower'] < 100) $session['user']['deathpower'] = 100;
					$result = "revived";
				}
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Aravis' Talismans", $refusal, null);
		}
	}

	if ($op == "res"){
		page_header("Pool of Darkness");
	}else{
		page_header("Aravis' Talismans");
	}

	if ($result == "bought"){
		output("`%Aravis`) smiles and claspes her hands together.");
		output("She flies up and then dives behind her counter, retrieving a dank piece of metal.");
		output("`%Aravis`) sets it around your neck, and it slowly swings left and right.");
		output("`n`nShe`) says, \"`%This shall protect you... but be warned... there is a chance that the darkness is too great.");
		output("If that happens, the Talisman may fail... Do not fret, for these Talismans are strong and will not be bested easily...`)\"");
	}elseif ($result == "poor"){
		output("`%Aravis`) gazes upon your aura and shakes her head gently.");
		output("\"`%I am terribly sorry... but you do not have the required spiritual strength to bear the Talisman.");
		output("Please return when you have `^%s `%Favor.`)\"",$favor);
		output("`%Aravis`) notes, \"`%That is `^%s `%more that you need...`)\"",$favor-(int)$session['user']['deathpower']);
	}elseif ($op == "res"){
		if ($result == "") {
			// A GET: the page the death's Continue link opens. The Talisman is used by the form below.
			if (!empty($session['user']['alive']) || !$has){
				output("`)You stand in a small area... nothing happens. You have no Talisman to call upon.");
			}else{
				output("`)You stand in a small area... not knowing which way is up.");
				output("You are surrounded in darkness, as the pit of your stomach falls out...");
				output("Just when you feel that you are about to slip into death, the `&Talisman `)around your neck begins to light up...`n`n");
				rawoutput(resurrection_content_form($resurl, "abc-res", abc_context("res"))
					. "<button class='".resurrection_button_class(true)."'>"
					. htmlspecialchars(translate_inline("Let the Talisman try"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			}
		}else{
			output("`)You stand in a small area... not knowing which way is up.");
			output("You are surrounded in darkness, as the pit of your stomach falls out...");
			output("Just when you feel that you are about to slip into death, the `&Talisman `)around your neck begins to light up...`n`n");
			if ($result == "failed"){
				output("`)Yet, it begins to cough and sputter.");
				output("You frown, as you soul is slowly ripped away by `\$Ramius`).");
			}else{
				output("`)You grin, as the light from the `&Talisman `)enraptures your being.");
				output("Seeing that `\$Ramius`) is pushed away by the light, you slowly swim towards the surface of the blackness.");
				output("Finally you reach the top, and you peek your head above the black.");
				output("Taking in a fresh gulp of air, you feel ready for a newday.");
			}
		}
	}else{
		if (!$has){
			output("`)You push open the door to a small shoppe.");
			output("Entering, you notice a vast array of ornaments amongst the walls.");
			output("Seeing a shining light behind the counter, you walk over.");
			output("`n`nA young girl peeks her head over the counter, \"`%Who is it!?`)\"");
			output("You reply, \"`@This is %s.`)\"",$session['user']['name']);
			output("`n`nAll of a sudden, wings appear on either side of her and `%Aravis`) floats a bit higher, gazing into your eyes.");
			output("\"`%Oh... hello there %s`%.",$g);
			output("My name is Aravis B. Crockford, pleased to meet you... I think...`)\", `%Aravis`) smiles.");
			output("You can see her brow come to a peek and you just continue smiling.");
			output("`n`n\"`%Around here, I sell Talismans.");
			output("In times of great peril, they are said to have powerful regenerative capabilities...`)\"");
			output("`%Aravis `)comes really close to you and whispers, \"`%Even the ability to conquer death...`)\"");
			output("She flies back and stands on the counter, giggling, \"`%So... you want one?!`)\"");
			// 1.1.2: addnav(array("Buy a Talisman (%s Favor)",$favor), "...&op=buy"), a GET that took the favor.
			rawoutput("<br>".resurrection_content_form("runmodule.php?module=abc&op=buy", "abc-buy", abc_context("buy").":".$favor)
				. "<button class='".resurrection_button_class(true)."'>"
				. htmlspecialchars(full_sanitize(sprintf_translate("Buy a Talisman (%s Favor)", $favor)), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}else{
			output("`%Aravis `)smiles cherubically at you, \"`%I am sorry %s, but you have already purchased one of my fine wares...`)\"",$g);
			output("She then flits away from you, smiling softly.");
		}
	}

	if ($result == "revived"){
		addnav("Continue","newday.php?resurrection=true");
		blocknav("shades.php");
	}elseif ($op == "res" && $result == "" && empty($session['user']['alive']) && $has){
		// The dead owner of a Talisman waiting at the Pool: the button above is the way on, as 1.1.2's page rolled at once.
	}else{
		// A Talisman that fails leaves the player dead: the Shades and the news must stay open (1.1.2 blocked the village
		// link here and offered nothing, so a malfunction left the player with no link at all).
		villagenav();
		if (empty($session['user']['alive'])) addnav("Daily news","news.php");
	}
	page_footer();
}
