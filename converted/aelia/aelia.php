<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	Modified by MarcTheSlayer
	01/07/09 - v1.3
	+ 1 Bug fix, added locations setting and small alterations.
*/
function aelia_getmoduleinfo() {
	$info = array(
		"name" => "Aelia's Gem Shop",
		"author" => "Aelia, minor update by Iori<br>Converted by Eric Baugh",
		"version" => "2.1.0",
		"category" => "Village",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aelia/aelia.zip",
		"settings" => array(
			"aelialoc"=>"What is the Gem Shops location? (village name),string,25|".getsetting('villagename', LOCATION_FIELDS),
			"allowed" => "Amount of site points allowed to be bought per DK,int|200",
			"rate" => "Number of Gems per donation point,int,1,1000|2",
		),
		"prefs" => array(
			"thisdk" => "Amount of site points bought this DK,int|0",
			"totalbought" => "Total site points bought from the shop,int|0",
		),
	);
	return $info;
}

function aelia_install()
{
	module_addhook("village");
	module_addhook("dragonkill");
	module_addhook("scene");
	return true;
}

function aelia_uninstall()
{
	return true;
}

function aelia_dohook($hookname, $args)
{
	if ($hookname === "scene") {
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'aelia') {
			$args['file'] = 'assets/aelia/scene.webp';
			$args['alt'] = translate_inline("Village: Aelia's Gem Shop");
		}
		return $args;
	}
	global $session;
	if ($hookname == "village")
	{
		if ($session['user']['location'] == get_module_setting('aelialoc', 'aelia'))
		{
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav("A?Aelia's Gem Shoppe", "runmodule.php?module=aelia");
		}
	}
	elseif ($hookname == "dragonkill")
	{
		clear_module_pref("thisdk", "aelia");
	}

	return $args;
}

/** The amounts of points the shop sells at once. */
function aelia_amounts(): array {
	return array(10, 100);
}

/** The shop's limits as they stand now: the points allowed per DK, bought this DK, and the gems asked for one point. */
function aelia_state(): array {
	return array(
		"allowed"=>max(0, (int)get_module_setting("allowed", "aelia")),
		"thisdk"=>max(0, (int)get_module_pref("thisdk", "aelia")),
		// Never below 1 gem a point: a rate of 0 would hand out donation points for nothing.
		"rate"=>max(1, (int)get_module_setting("rate", "aelia")),
	);
}

function aelia_context(int $amt, int $needed): string {
	global $session;
	return (string)$session['user']['acctid'].":buy:".$amt.":".$needed;
}

/** One POST button for each amount that keeps the points bought this DK within the limit. */
function aelia_forms(string $url): string {
	$s = aelia_state();
	$html = "";
	foreach (aelia_amounts() as $amt) {
		if ($s['thisdk'] + $amt <= $s['allowed']) {
			$needed = $s['rate'] * $amt;
			// One token scope for each button: the game keeps a single token per scope, so two forms on a page would
			// otherwise replace each other's token.
			$label = full_sanitize(sprintf_translate("Pay %s Gems", $needed));
			$html .= resurrection_content_form($url."&op=pay&amt=".$amt, "aelia-".$amt, aelia_context($amt, $needed), resurrection_presentation('inline-form'))
				. "<button class='".resurrection_button_class()."'>".htmlspecialchars($label, ENT_QUOTES, 'UTF-8')."</button></form> ";
		}
	}
	return $html;
}

function aelia_run()
{
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/villagenav.php");

	$home = "runmodule.php?module=aelia";
	$op = (string)httpget('op');
	$amt = (int)httpget('amt');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	// 1.1.2 took the gems on the GET of op=pay&amt=<any number>. Buying is now a POST of one of the shop's own amounts.
	if ($op == "pay" && (!$post || !in_array($amt, aelia_amounts(), true))) $op = "";

	$bought = false;
	$poor = false;
	$spent = 0;
	if ($op == "pay")
	{
		$refusal = "You did not buy any points. Nothing was changed.";
		$s = aelia_state();
		resurrection_consume_action("aelia-".$amt, aelia_context($amt, $s['rate'] * $amt));
		try {
			resurrection_player_mutation(function () use ($amt, &$spent) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				// Lock the shop's preference rows, then read them fresh: the limit is checked against what is stored now.
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
					true, array("aelia", $uid));
				unset($GLOBALS['module_prefs'][$uid]['aelia']);
				$s = aelia_state();
				if ($s['thisdk'] + $amt > $s['allowed']) throw new DomainException('Over the limit.');
				$needed = $s['rate'] * $amt;
				if ((int)$session['user']['gems'] < $needed) throw new DomainException('Not enough gems.');
				$session['user']['gems'] = (int)$session['user']['gems'] - $needed;
				$session['user']['donation'] = (int)$session['user']['donation'] + $amt;
				debuglog("spent $needed gems to buy $amt donation points");
				set_module_pref("thisdk", $s['thisdk'] + $amt, "aelia");
				set_module_pref("totalbought", (int)get_module_pref("totalbought", "aelia") + $amt, "aelia");
				$spent = $needed;
			});
		} catch (DomainException $error) {
			if ($error->getMessage() !== 'Not enough gems.') {
				resurrection_refuse_page(409, $refusal, "Aelia's Gem Shoppe", $refusal, array("Return to Aelia's Gem Shoppe", $home));
			}
			$poor = true;
		}
		$bought = !$poor;
	}

	page_header("Aelia's Gem Shoppe");

	if ($poor)
	{
		output("`n`2Aelia looks at you sternly and says, \"`7You don't have enough gems!`2\"");
	}
	elseif ($bought)
	{
		output("`2You spend `%%s gems `2and buy `\$%s donation points`2!", $spent, $amt);
	}
	else
	{
		$s = aelia_state();
		output("`2This is Aelia's Gem Shop. Here, you can exchange gems for donation points at a rate of %s to 1.`nYou can purchase a maximum of %s donation points every Dragonkill, and you have already purchased %s %s this DK.`n", $s['rate'], $s['allowed'], $s['thisdk'], ($s['thisdk']==1?translate_inline('point'):translate_inline('points')));
	}

	// 1.1.2: addnav("Pay N Gems", ...&op=pay&amt=N), GET links that took the gems.
	$forms = aelia_forms($home);
	if ($forms !== "") {
		output_notl("`n`n`b%s`b`n", translate_inline("Options"));
		rawoutput($forms);
	}
	villagenav();

	page_footer();
}
