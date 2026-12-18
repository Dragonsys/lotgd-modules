<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// Many thanks to Talisman for helping with translation info
// Hopefully I've got it all good now but looking forward to feedback

require_once("lib/villagenav.php");
require_once("lib/http.php");

function lowspirits_getmoduleinfo() {
	$info = array(
		"name"=>"Low Spirits",
		"version"=>"2.1.0",
		"author"=>"Deedee and Mentaloid<br>Converted by Eric Baugh",
		"category"=>"Inn",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lowspirits/lowspirits.zip",
		"settings"=>array(
			"Low Spirits,title",
			"cost"=>"How many gems does this action cost,int|2",
			"wenches"=>"Names offered to male players (comma separated),string,255|Ruby,Sophia,Eliza,Charity,Elvira",
			"gigolos"=>"Names offered to female players (comma separated),string,255|Bertram,Cecil,Horatio,Victor,Cosmo",
			"excuses"=>"Lines for a second visit on the same day (colon separated),textarea|I've got a headache:I'm too tired:These dragon attacks just have me feeling too nervous:I think Cedrik slipped something in my drink that made me sleepy:I'm not in the mood",
			"excuses2"=>"Lines when spirits are already very high (colon separated),textarea|you're in very high spirits, I think you should be the one cheering me up!:come back tomorrow and try again, you're already in very high spirits today and don't need cheering up:I'm just not up to cheering your spirits today"
		),
		"prefs"=>array(
			"Low Spirits,title",
			"been"=>"How many times have they been cheered up today,int|0",
		),
	);
	return $info;
}

function lowspirits_install() {
	module_addhook("inn");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function lowspirits_uninstall() {
	return true;
}

/** The companions this player can be offered: the setting's names, plus the staff's own that 1.1.2 always added. */
function lowspirits_names(): array {
	global $session;
	if ((int)$session['user']['sex'] == SEX_MALE) {
		$victims = (string)get_module_setting("wenches", "lowspirits");
		$victims .= ',Daydream,Saucy';
	} else {
		$victims = (string)get_module_setting("gigolos", "lowspirits");
		$victims .= ',Whitlock,Marcus,MightyE,Kendaer,Talisman';
	}
	$names = array();
	foreach (explode(',', $victims) as $name) {
		$name = trim($name);
		if ($name !== '') $names[] = $name;
	}
	return $names;
}

function lowspirits_dohook($hookname,$args) {
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'lowspirits') {
			$args['file'] = 'assets/lowspirits/scene.webp';
			$args['alt'] = translate_inline("Inn: Low Spirits");
		}
		break;
	case "inn":
		addnav("Things to do");
		$victims = lowspirits_names();
		if ($victims) {
			$victim = $victims[e_rand(0,count($victims)-1)];
			addnav(array("Spend time upstairs with %s",$victim), "runmodule.php?module=lowspirits&victim=".rawurlencode($victim));
		}
		break;
	case "newday":
		set_module_pref("been",0,"lowspirits");
		break;
	}
	return $args;
}

function lowspirits_context(string $partner): string {
	global $session;
	return (string)$session['user']['acctid'].":cheer:".$partner.":".(int)get_module_pref("been", "lowspirits").":".max(0,(int)get_module_setting("cost", "lowspirits"));
}

/** A line chosen from a colon-separated setting. */
function lowspirits_line(string $setting): string {
	$lines = array_values(array_filter(explode(':', (string)get_module_setting($setting, "lowspirits")), fn ($l) => trim($l) !== ''));
	return $lines ? trim($lines[e_rand(0,count($lines)-1)]) : '';
}

function lowspirits_run() {
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	// The name of the companion comes in the address: it is used only when it is one of the names on offer.
	$names = lowspirits_names();
	$partner = trim((string)httpget('victim'));
	if (!in_array($partner, $names, true)) $partner = $names ? $names[e_rand(0,count($names)-1)] : '';
	$visits = 1;
	$cost = max(0, (int)get_module_setting("cost", "lowspirits"));
	$iname = getsetting("innname", LOCATION_INN);
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=lowspirits&op=cheer&victim=".rawurlencode($partner);
	$op = (string)httpget('op');
	$home = "runmodule.php?module=lowspirits&victim=".rawurlencode($partner);

	$done = null;
	if ($op == "cheer" && $post) {
		$refusal = "You did not go upstairs. Nothing was changed.";
		// The day's visit restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, $iname, $refusal, array("Return to the Inn", "inn.php"));
		}
		resurrection_consume_action("lowspirits-cheer", lowspirits_context($partner));
		try {
			$done = resurrection_player_mutation(function () use ($partner, $cost, $visits) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "lowspirits"));
				unset($GLOBALS['module_prefs'][$uid]['lowspirits']);
				$been = (int)get_module_pref("been", "lowspirits");
				// The checks the page made, made again now.
				if ($been >= $visits) throw new DomainException('Already been today.');
				if ((int)$session['user']['gems'] < $cost) throw new DomainException('No gems.');
				set_module_pref("been", $been + 1, "lowspirits");
				$spirits = (int)$session['user']['spirits'];
				if ($spirits > 1) {
					// 1.1.2 used the visit up without taking gems.
					return array("high", lowspirits_line("excuses2"), 0);
				}
				$floor = min(2, $spirits + 1);
				$newspirit = e_rand($floor, 2);
				$gain = max(0, $newspirit - $spirits);
				$session['user']['turns'] = (int)$session['user']['turns'] + $gain;
				$session['user']['spirits'] = $newspirit;
				$session['user']['gems'] = (int)$session['user']['gems'] - $cost;
				debuglog("spent $cost gems on ".($partner !== '' ? $partner : 'a companion')." upstairs in the inn and gained $gain forest fights.");
				return array("cheered", "", $gain);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, $iname, $refusal, array("Return to the Inn", $home));
		}
	}

	tlschema("inn");
	page_header($iname);
	output("`5`c`b%s`b`c", $iname);
	tlschema();

	if ($done !== null) {
		if ($done[0] == "high") {
			output("`n`@%s says,`n`n \"Sorry %s`@, %s`@\"`0",$partner,$session['user']['name'],$done[1]);
		} else {
			output("`n`@%s takes your %s gems and shows you to a quiet room upstairs, saying \"I'm so glad you came up to see me %s`@.\"`0",$partner,$cost,$session['user']['name']);
			output("`n`n`@%s cheers up your spirits with good company, a warm meal and a few songs by the fire.  Your resolve to `\$fight `@until the Dragon is dead has been increased along with your spirits!`0",$partner);
		}
	} elseif ((int)get_module_pref("been", "lowspirits") >= $visits) {
		output("`n`@%s says,`n`n \"Sorry %s`@, %s`@, so I can't cheer you up today.\"`0",$partner,$session['user']['name'],lowspirits_line("excuses"));
	} elseif ((int)$session['user']['gems'] < $cost) {
		output("`n`@%s says,`n`n \"Sorry %s`@, you don't have enough gems to go upstairs.\"`0",$partner,$session['user']['name']);
	} else {
		resurrection_checkday_on_rollover();
		output("`n`@%s smiles and says,`n`n \"Would you like some company upstairs, %s`@?  A quiet room is `^%s gems`@.\"`0`n`n",$partner,$session['user']['name'],$cost);
		rawoutput(resurrection_content_form($url, "lowspirits-cheer", lowspirits_context($partner))
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(sprintf(translate_inline("Pay %s gems"), $cost), ENT_QUOTES, 'UTF-8') . "</button></form>");
	}

	addnav("Where to?");
	addnav("I?Return to the Inn","inn.php");
	villagenav();
	page_footer();
}
