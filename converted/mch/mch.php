<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function mch_getmoduleinfo(){
	$info = array(
		"name"=>"Mass Companion Healing",
		"version"=>"2.0.1",
		"author"=>"Iori<br>Converted by Eric Baugh",
		"category"=>"Companions",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mch/mch.zip",
		"settings"=>array(
			"Mass Companion Healing,title",
			"all"=>"Is mass healing available everywhere?,bool|1",
			"avail"=>"City where mass healing is offered when it is not offered everywhere (village name),string,25|".getsetting("villagename", LOCATION_FIELDS),
			"Make sure if you specify a city that it has a mercenary camp or equivalent.,note",
			"req"=>"How many companions must a player have at least in order to see the mass healing option?,int|2",
			"disp"=>"Display which companions have been healed?,bool|1",
		),
	);
	return $info;
}
function mch_install(){
	module_addhook("header-mercenarycamp");
	module_addhook("scene");
	return true;
}

function mch_uninstall(){
	return true;
}

/** Is mass healing offered where the signed-in player is? */
function mch_here(){
	global $session;
	return (bool)get_module_setting("all", "mch") || (string)get_module_setting("avail", "mch") === (string)($session['user']['location'] ?? '');
}

/**
 * The offer for the signed-in player's companions now: array(cost, count, names) for the injured companions that can be
 * healed, or null when there are none. The cost is the game's own formula for one companion, over all of them together.
 */
function mch_quote(){
	global $session, $companions;
	$hp = 0;
	$maxhp = 0;
	$names = array();
	if (!is_array($companions)) return null;
	foreach ($companions as $name => $companion) {
		if (!is_array($companion)) continue;
		if ((int)($companion['hitpoints'] ?? 0) < (int)($companion['maxhitpoints'] ?? 0) && empty($companion['cannotbehealed'])) {
			$hp += (int)$companion['hitpoints'];
			$maxhp += (int)$companion['maxhitpoints'];
			$names[] = $name;
		}
	}
	$healed = $maxhp - $hp;
	if ($healed <= 0 || $names === array()) return null;
	$cost = (int)round(log((int)$session['user']['level']+1) * ($healed + 10)*1.33);
	return array($cost, count($names), $names);
}

function mch_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "scene":
			// The healing page has a banner of its own; no other page does.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'mch') {
				$args['file'] = 'assets/mch/scene.webp';
				$args['alt'] = translate_inline('The camp surgeon');
			}
			break;
		case "header-mercenarycamp":
			if (mch_here() && (string)httpget('op') === "") {
				$navtext = "Heal all companions";
				$url = "runmodule.php?module=mch";
				$req = max(1, (int)get_module_setting("req", "mch"));
				$quote = mch_quote();
				if ($quote !== null && $quote[1] >= $req) {
					if ((int)$session['user']['gold'] >= $quote[0]) {
						addnav(array("%s `&(`^%s gold`&)`0", translate_inline($navtext), $quote[0]), $url);
					} else {
						addnav(array("`)%s`) (%s gold)`0", translate_inline($navtext), $quote[0]), "");
					}
				}
			}
			break;
	}
	return $args;
}

function mch_run(){
	global $session, $companions;
	require_once("lib/content_editor.php");
	require_once("lib/service_authority.php");
	$title = "Heal";
	if (empty($session['loggedin'])) {
		resurrection_refuse_page(403, "Sign in to heal your companions.", $title, "Sign in to heal your companions. Nothing was changed.");
	}
	if (!mch_here()) {
		resurrection_refuse_page(403, "Not available here.", $title, "Healing all of your companions is not offered here. Nothing was changed.", array("Return to the camp", "mercenarycamp.php"));
	}
	$url = "runmodule.php?module=mch";
	$posted = resurrection_service_posted();
	$req = max(1, (int)get_module_setting("req", "mch"));
	$quote = mch_quote();
	$offered = ($quote !== null && $quote[1] >= $req);
	$context = $offered ? resurrection_service_context("mch-heal", "all", array($quote[0])) : "";
	$done = null;
	if ($posted) {
		try {
			resurrection_service_fields();
			if (!$offered) throw new DomainException("Nothing to heal.");
			resurrection_consume_action("mch-heal", $context);
			$done = resurrection_player_mutation(function () use ($req) {
				global $session, $companions;
				$now = mch_quote();
				if ($now === null || $now[1] < $req) throw new DomainException("Nothing to heal.");
				if ((int)$session['user']['gold'] < $now[0]) return null;
				foreach ($now[2] as $name) $companions[$name]['hitpoints'] = $companions[$name]['maxhitpoints'];
				$session['user']['gold'] = (int)$session['user']['gold'] - $now[0];
				debuglog("spent {$now[0]} gold on healing all companions", false, false, "healcompanion", $now[0]);
				return $now;
			});
		} catch (Throwable $error) { resurrection_service_failure($error, 'the camp'); }
	}
	page_header($title);
	if ($posted && $done !== null) {
		output("`&You let your companions rest and recuperate here for a while.`n`n");
		output_notl("`n");
		if ((int)get_module_setting("disp", "mch") === 1) {
			foreach ($done[2] as $name) output("`c`&%s `Ris fully healed!`0`c", $companions[$name]['name'] ?? $name);
		}
		output("`n`n`&You happily pay `^%s gold`& for this service.", $done[0]);
	} elseif ($posted) {
		output("`3The surgeon shakes his head then shrugs before turning away.`n");
		output("You are left standing with your empty purse.`n");
		output("No healing for someone who cannot pay.`n");
	} elseif (!$offered) {
		output("`&Your companions need no healing right now.`n");
	} elseif ((int)$session['user']['gold'] < $quote[0]) {
		output("`&The surgeon names the price for healing all of your companions: `^%s gold`&.`n", $quote[0]);
		output("`3You do not have that much gold.`n");
	} else {
		output("`&You let your companions rest and recuperate here for a while.`n`n");
		output("`&Healing all of your companions will cost `^%s gold`&.`n`n", $quote[0]);
		resurrection_service_form($url, "mch-heal", $context, array("%s `&(`^%s gold`&)`0", translate_inline("Heal all companions"), $quote[0]));
	}
	addnav("Navigation");
	addnav("Back","mercenarycamp.php");
	page_footer();
}
