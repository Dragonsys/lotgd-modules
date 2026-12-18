<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function yggdrasil_getmoduleinfo(){
	$info = array(
		"name"=>"Yggdrasil - The Tree Of Life",
		"author"=>"`6Chris Vorndran,(Ramius Crystals) `%K`1alisiin `6Modifications`0<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Valhalla Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/yggdrasil/yggdrasil.zip",
		"description"=>"Gem Dump. Gem is traded for favor.",
		"settings"=>array(
			"Yggdrasil - General Settings,title",
				"take"=>"Take Torments/Turns in exchange for favor?,bool|0",
				"amnt"=>"How many torments/turns (only used if the above is on)?,int|1",
				"max"=>"How many gems can be given daily?,int|3",
				"range"=>"Which two numbers will the favor be chosen out of? (written x-y),string,15|5-20",
				"Write the favor range as x-y (for example 5-20).,note",
				"where"=>"Where does it exist? (village name),string,25|".getsetting("villagename",LOCATION_FIELDS),
			),
		"prefs"=>array(
			"Yggdrasil Prefs,title",
				"times"=>"How many times has this been used?,int|0",
			),
		);
	return $info;
}
function yggdrasil_install(){
	module_addhook("newday");
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("scene");
	return true;
}
function yggdrasil_uninstall(){
	return true;
}
function yggdrasil_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'yggdrasil') {
				$args['file'] = 'assets/yggdrasil/scene.webp';
				$args['alt'] = translate_inline("Otherworld: Yggdrasil - The Tree Of Life");
			}
			break;
		case "village":
			if ($session['user']['location'] == get_module_setting("where","yggdrasil")){
				tlschema($args['schemas']['marketnav'] ?? 'village');
				addnav($args['marketnav'] ?? 'Market Street');
				tlschema();
				addnav("Yggdrasil, The Tree of Life","runmodule.php?module=yggdrasil&op=enter");
			}
			break;
		case "changesetting":
			if (($args['setting'] ?? '') == "villagename"){
				if (($args['old'] ?? '') == get_module_setting("where","yggdrasil")){
					set_module_setting("where",$args['new'] ?? '',"yggdrasil");
				}
			}
			break;
		case "newday":
			set_module_pref("times",0,"yggdrasil");
			break;
		}
	return $args;
}

/** The favor range as [low, high]: the "x-y" setting, or 5-20 when it is not written that way. */
function yggdrasil_range(): array {
	if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', (string)get_module_setting("range","yggdrasil"), $m)) {
		return array(min((int)$m[1], (int)$m[2]), max((int)$m[1], (int)$m[2]));
	}
	return array(5, 20);
}

function yggdrasil_context(): string {
	global $session;
	return (string)$session['user']['acctid'].":exchange";
}

function yggdrasil_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$d = (string)httpget('d');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$max = (int)get_module_setting("max","yggdrasil");
	$home = "runmodule.php?module=yggdrasil&op=enter";
	$result = null;

	// Giving the gem takes it and adds favor, so it is a POST with a one-use action token (1.1.2: a GET of d=yes). A
	// GET of d=yes (a reload, a kept page) only shows the offer again.
	if ($op == "exchange" && $d == "yes" && !$post) $d = "";
	if ($op == "exchange" && $d == "yes") {
		$refusal = "You did not give a gem. Nothing was changed.";
		$way = array("Return to the Tree of Life", $home);
		// A press from a page loaded before the day rolled over: the daily count is already reset.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Yggdrasil The Tree Of Life", $refusal, $way);
		}
		resurrection_consume_action("yggdrasil", yggdrasil_context());
		try {
			$result = resurrection_player_mutation(function () use ($max) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
					true, array("yggdrasil", $uid));
				unset($GLOBALS['module_prefs'][$uid]['yggdrasil']);
				// 1.1.2 relied on the link only being offered when allowed; the gem count and the daily limit are checked here.
				if ((int)$session['user']['gems'] < 1) throw new DomainException('No gem.');
				$times = (int)get_module_pref("times","yggdrasil");
				if ($times >= $max) throw new DomainException('Daily limit reached.');
				$range = yggdrasil_range();
				$favor = e_rand($range[0],$range[1]);
				debug("Bottom ".$range[0]." Top ".$range[1]." Rand ".$favor);
				$amnt = 0;
				$turns = "";
				if (get_module_setting("take","yggdrasil")){
					$amnt = max(0, (int)get_module_setting("amnt","yggdrasil"));
					// Turns and grave fights are unsigned columns: only what the player has is taken (1.1.2 went below 0).
					if ($session['user']['alive']){
						$session['user']['turns'] = (int)$session['user']['turns'] - min($amnt, (int)$session['user']['turns']);
						$turns = $amnt==1 ? "Forest Fight" : "Forest Fights";
					}else{
						$session['user']['gravefights'] = (int)$session['user']['gravefights'] - min($amnt, (int)$session['user']['gravefights']);
						$turns = $amnt==1 ? "Gravefight" : "Gravefights";
					}
				}
				$session['user']['gems'] = (int)$session['user']['gems'] - 1;
				$session['user']['deathpower'] = (int)$session['user']['deathpower'] + $favor;
				debuglog(sprintf("traded 1 gem for %s favor", $favor));
				set_module_pref("times",$times + 1,"yggdrasil");
				return array("favor"=>$favor, "take"=>(bool)get_module_setting("take","yggdrasil"), "amnt"=>$amnt, "turns"=>$turns);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Yggdrasil The Tree Of Life", $refusal, $way);
		}
	} else {
		resurrection_checkday_on_rollover();
	}

	page_header("Yggdrasil The Tree Of Life");
	addnav("Options");
	switch($op){
		case "enter":
			$times = (int)get_module_pref("times","yggdrasil");
			if ($session['user']['gems'] >= 1){
				output("`)You see Yggdrasil, the Tree of Life, in front of you.");
				output("You begin to concentrate.");
				output("A flash of inspiration comes over you, and you approach the base of Yggdrasil.");
				output("A voice comes to you, apparently from nowhere...`n`n");
				if ($times < $max){
					output("\"`#Will you offer up a gem in homage to Odin?`)\"");
					addnav("Offer Gem","runmodule.php?module=yggdrasil&op=exchange");
				}else{
					output("You have already shown your devotion, noble warrior.");

				}
			}else{
				output("You have nothing to offer.");
				output("Noticing that you have no gems, you understand why you are unable to approach Yggdrasil.");
			}
			break;
		case "exchange":
			switch($d){
				case "yes":
					if (is_array($result)) {
						output("You place a gem from your pouch at the base of Odin, and praise him.");
						output("Instantly, you feel more power surging into you.");
						output("`n`nYou have gained `\$%s `)favor with `#Odin`)!",$result['favor']);
						if ($result['take']){
							output("`n`nBut, you have lost `^%s `)%s!",
									$result['amnt'],
									translate_inline($result['turns'])
								);
						}
					}
					break;
				case "no":
					output("`)You turn around, and begin to walk you.");
					output("`#Odin `)is quite displeased with you, and spits at your shadow.");
					break;
				default:
					output("You approach Yggdrasil warily.");
					output("You are inspired to place a gem at the base of Yggdrasil");
					output("as an offering to Odin.");
					// 1.1.2: addnav("Give Gem", ...&d=yes), a GET that took the gem.
					rawoutput("<br>".resurrection_content_form("runmodule.php?module=yggdrasil&op=exchange&d=yes", "yggdrasil", yggdrasil_context())
						. "<button class='".resurrection_button_class(true)."'>"
						. htmlspecialchars(translate_inline("Give Gem"), ENT_QUOTES, 'UTF-8') . "</button></form>");
					addnav("Don't Give Gem","runmodule.php?module=yggdrasil&op=exchange&d=no");
					break;
				}
			break;
		}
	addnav("Leave");
	if ($session['user']['alive'] || !is_module_active("valhalla")){
		villagenav();
	}else{
		addnav("Return to Valhalla","runmodule.php?module=valhalla&op=enter");
	}
	page_footer();
}
