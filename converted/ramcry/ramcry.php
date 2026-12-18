<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

require_once("lib/http.php");
require_once("lib/villagenav.php");

function ramcry_getmoduleinfo(){
	$info = array(
		"name"=>"Ramius' Crystals",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Graveyard",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ramcry/ramcry.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Gem Dump. Gem is traded for favor.",
		"settings"=>array(
			"Ramius' Crystals - General Settings,title",
				"take"=>"Take Torments/Turns in exchange for favor?,bool|0",
				"amnt"=>"How many torments/turns? (only if the above is on),int|1",
				"max"=>"How many gems can be given daily?,int|3",
				"range"=>"Which two numbers will the favor be chosen out of? (written x-x),string,10|5-20",
			"Ramius' Crystals - Living Settings,title",
				"living"=>"Does this shop exist in the living realm?,bool|0",
				"where"=>"If yes then where does it exist?,string,50|".getsetting("villagename",LOCATION_FIELDS),
			),
		"prefs"=>array(
			"Ramius' Crystals Prefs,title",
				"times"=>"How many times has this been used?,int|0",
			),
		);
	return $info;
}
function ramcry_install(){
	// 1.1.2 put the dead players' link on the "ramiusfavors" hook. Resurrection never fires it; the Mausoleum's "mausoleum"
	// hook does.
	module_addhook("mausoleum");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("scene");
	return true;
}
function ramcry_uninstall(){
	return true;
}
function ramcry_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'ramcry') {
				$args['file'] = 'assets/ramcry/scene.webp';
				$args['alt'] = translate_inline("Graveyard: Ramius' Crystals");
			}
			break;
		case "village":
			if (get_module_setting("living","ramcry")){
				if ($session['user']['location'] == get_module_setting("where","ramcry")){
					tlschema($args['schemas']['marketnav'] ?? 'village');
					addnav($args['marketnav'] ?? 'Market Street');
					tlschema();
					addnav("Ramius' Crystals","runmodule.php?module=ramcry&op=enter");
				}
			}
			break;
		case "changesetting":
			if (($args['setting'] ?? '') == "villagename"){
				if (($args['old'] ?? '') == get_module_setting("where","ramcry")){
					set_module_setting("where",(string)($args['new'] ?? ''),"ramcry");
				}
			}
			break;
		case "mausoleum":
			addnav("Ramius Favors");
			addnav("a?Ramius' Crystals","runmodule.php?module=ramcry&op=enter");
			break;
		case "newday":
			set_module_pref("times",0,"ramcry");
			break;
		}
	return $args;
}

/** The favor range written x-x in the setting: two whole numbers, low first (5-20 when the setting is not that). */
function ramcry_range(): array {
	if (preg_match('/\A\s*(\d+)\s*-\s*(\d+)\s*\z/', (string)get_module_setting("range","ramcry"), $x)){
		$low = (int)$x[1];
		$high = (int)$x[2];
	}else{
		$low = 5;
		$high = 20;
	}
	return array(min($low,$high), max($low,$high));
}

/** The state the exchange form is bound to. */
function ramcry_context(): string {
	global $session;
	return (int)$session['user']['acctid'].":give:".(int)$session['user']['gems'].":".(int)$session['user']['deathpower'].":".(int)get_module_pref("times","ramcry").":".(int)get_module_setting("max","ramcry").":".(int)$session['user']['alive'];
}

function ramcry_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$max = max(0, (int)get_module_setting("max","ramcry"));
	$take = (int)get_module_setting("take","ramcry");
	$amnt = max(0, (int)get_module_setting("amnt","ramcry"));
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$alive = !empty($session['user']['alive']);
	$home = $alive ? array("Return to the Village", "village.php") : array("Return to the Mausoleum", "graveyard.php?op=enter");
	$url = "runmodule.php?module=ramcry&op=give";

	$result = null;
	if ($op == "give"){
		$refusal = "You did not give a gem to Ramius. Nothing was changed.";
		if (!$post){
			// A bare GET of the exchange only shows it.
			$op = "exchange";
		}else{
			// The day's trades restart at the new day, so a form from before the rollover is not honoured after it.
			if (resurrection_day_rolled_over()){
				resurrection_require_post();
				resurrection_refuse_page(409, $refusal, "Ramius' Crystals", $refusal, $home);
			}
			resurrection_consume_action("ramcry-give", ramcry_context());
			try {
				$result = resurrection_player_mutation(function () use ($max, $take, $amnt) {
					global $session;
					$uid = (int)$session['user']['acctid'];
					db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "ramcry"));
					unset($GLOBALS['module_prefs'][$uid]['ramcry']);
					$times = (int)get_module_pref("times","ramcry");
					// The conditions the offer was made on, checked again.
					if ((int)$session['user']['gems'] < 1) throw new DomainException('No gem.');
					if ($times >= $max) throw new DomainException('Traded enough today.');
					list($low, $high) = ramcry_range();
					$favor = e_rand($low, $high);
					$lost = 0;
					$what = "";
					if ($take){
						// Only what the player has is taken: turns and torments never go below 0.
						if (!empty($session['user']['alive'])){
							$lost = min($amnt, (int)$session['user']['turns']);
							$session['user']['turns'] = (int)$session['user']['turns'] - $lost;
							$what = ($amnt == 1 ? "Forest Fight" : "Forest Fights");
						}else{
							$lost = min($amnt, (int)$session['user']['gravefights']);
							$session['user']['gravefights'] = (int)$session['user']['gravefights'] - $lost;
							$what = ($amnt == 1 ? "Gravefight" : "Gravefights");
						}
					}
					$session['user']['gems'] = (int)$session['user']['gems'] - 1;
					$session['user']['deathpower'] = (int)$session['user']['deathpower'] + $favor;
					debuglog("traded 1 gem for $favor favor");
					set_module_pref("times",$times + 1,"ramcry");
					return array($favor, $lost, $what);
				});
			} catch (DomainException $error) {
				resurrection_refuse_page(409, $refusal, "Ramius' Crystals", $refusal, array("Return to Ramius' Crystals", "runmodule.php?module=ramcry&op=enter"));
			}
		}
	}

	page_header("Ramius' Crystals");
	addnav("Options");

	if ($result !== null){
		list($favor, $lost, $what) = $result;
		output("`\$Ramius `)lunges forward, and steals a gem from your pouch.");
		output("Instantly, you feel more power surging into you.");
		output("`n`nYou have gained `\$%s `)favor with `\$Ramius`)!",$favor);
		if ($take && $lost > 0){
			output("`n`nBut, you have lost `^%s `)%s!", $lost, translate_inline($what));
		}
	}else switch($op){
		case "enter":
			if ((int)$session['user']['gems'] >= 1){
				output("`)You enter a dark celler, beneath the Mausoleum.");
				output("Seeing that there is no light around, you begin to concentrate.");
				output("A small flame emits light from your hand, and you walk deeper in.");
				output("`\$Ramius `)sneaks up behind you, noticing a jingling in your gem pouch.`n`n");
				if ((int)get_module_pref("times","ramcry") < $max){
					output("He strides a bit closers...");
					output("\"`\$Might I be able to nick a gem or more?`)\"");
					addnav("Hear More","runmodule.php?module=ramcry&op=exchange");
				}else{
					output("But, he merely slinks by you, proceeding onto a more wanton fervor.");
					output("You shake your fist at him, and frown.");
				}
			}else{
				output("`\$Ramius `)casts his glance on you, but no shimmer returns to him.");
				output("Noticing that you have no gems, you understand why he doesn't wish to speak with you.");
			}
			break;
		case "exchange":
			if ((string)httpget('d') == "no"){
				output("`)You turn around, and begin to walk you.");
				output("`\$Ramius `)is quite displeased with you, and spits at your shadow.");
			}elseif ((int)$session['user']['gems'] < 1){
				output("`\$Ramius `)casts his glance on you, but no shimmer returns to him.");
				output("Noticing that you have no gems, you understand why he doesn't wish to speak with you.");
			}elseif ((int)get_module_pref("times","ramcry") >= $max){
				output("But, he merely slinks by you, proceeding onto a more wanton fervor.");
				output("You shake your fist at him, and frown.");
			}else{
				resurrection_checkday_on_rollover();
				output("`\$Ramius `)ushers you further in, and eyes your gem pouch warily.");
				output("\"`\$You know I be wanting them gems...");
				output("Now, why don't you be a good little mortal, and hand them over...`)\"`n`n");
				rawoutput(resurrection_content_form($url, "ramcry-give", ramcry_context())
					. "<button class='" . resurrection_button_class(true) . "'>"
					. htmlspecialchars(translate_inline("Give Gem"), ENT_QUOTES, 'UTF-8') . "</button></form>");
				addnav("Don't Give Gem","runmodule.php?module=ramcry&op=exchange&d=no");
			}
			break;
		}
	addnav("Leave");
	if ($alive){
		villagenav();
	}else{
		addnav("Return to Mausoleum","graveyard.php?op=enter");
		addnav("Return to the Graveyard","graveyard.php");
	}
	page_footer();
}
