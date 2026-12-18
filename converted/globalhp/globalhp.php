<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// mail ready
// addnews ready
// translator ready
function globalhp_getmoduleinfo(){
	$info = array(
		"name"=>"Global Hitpoint Limits",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/globalhp/globalhp.zip",
		"settings"=>array(
			"Global Hitpoint Settings,title",
			"The first option will completely override the second.  You must set it to true if you want to allow any HP to carry over DK.,note",
			"carrydk"=>"Do any max hitpoints gained carry across DKs?,bool|1",
			"othercarry"=>"Do unaccounted for max hitpoints gained carry across DKs?,bool|1",
		),
	);
	return $info;
}

function globalhp_install(){
	module_addhook_priority("hprecalc", 100);
	module_addhook("superuser");
	return true;
}

function globalhp_uninstall(){
	return true;
}

function globalhp_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "hprecalc":
		if (!get_module_setting("carrydk")) {
			$args['extra'] = 0;
		} elseif (!get_module_setting("othercarry")) {
			// See what is not already accounted for.  Other modules will
			// have adjusted total to account for their stuff.
			$extra = (int)$args['total'] - (int)$args['base'];
			$args['extra'] = (int)$args['extra'] - $extra;
		}
		break;
	case "superuser":
		if((int)($session['user']['superuser'] ?? 0) & SU_MEGAUSER) {
			addnav("Mechanics");
			addnav("Reset Hitpoints", "runmodule.php?module=globalhp&op=reset&admin=true");
		}
		break;
	}
	return $args;
}

function globalhp_runevent($type)
{
}

// What the reset would do to each account: the dragon points it spent on hitpoints (5 each), on attack and on defense,
// and the gems refunded for the extra hitpoints bought beyond them. Cedrik's potion prices are those of the cedrikspotions
// module (a missing module gives a price of 2 and one hitpoint a potion).
function globalhp_plan(){
	$rows = db_query("SELECT acctid,level,name,gems,maxhitpoints,hitpoints,dragonpoints FROM " . db_prefix("accounts") . " ORDER BY acctid");
	if (get_module_setting("random", "cedrikspotions")) {
		$min = (float)get_module_setting("minrand", "cedrikspotions");
		$max = (float)get_module_setting("maxrand", "cedrikspotions");
		$cost = ($min + $max) / 2;
	} else {
		// Just in case they have disabled the cedrik potion mod we have a nice default
		$cost = (float)get_module_setting("maxcost", "cedrikspotions");
		if (!$cost) $cost = 2;
	}
	$vital = (float)get_module_setting("vitalgain", "cedrikspotions");
	if ($vital <= 0) $vital = 1;
	$plan = array();
	foreach ($rows as $row) {
		$dp = array();
		if ((string)$row['dragonpoints'] !== '') {
			try {
				$dp = unserialize((string)$row['dragonpoints'], array("allowed_classes"=>false));
			} catch (\Throwable $error) {
				$dp = array();
			}
		}
		if (!is_array($dp)) $dp = array();
		$extra = 0; $att = 0; $def = 0;
		foreach ($dp as $val) {
			if ($val == "hp") $extra += 5;
			if ($val == "de") $def++;
			if ($val == "at") $att++;
		}
		$tot = (int)$row['level'] * 10;
		$diff = (int)$row['maxhitpoints'] - ($tot + $extra);
		$gems = ((int)$row['maxhitpoints'] == $tot) ? 0 : (int)round($diff * $cost / $vital, 0);
		if ($gems < 0) $gems = 0;
		$plan[] = array("acctid"=>(int)$row['acctid'], "name"=>(string)$row['name'], "tot"=>$tot, "gems"=>$gems, "diff"=>$diff,
			"att"=>$att, "def"=>$def, "changes"=>((int)$row['maxhitpoints'] != $tot));
	}
	return $plan;
}

function globalhp_run(){
	global $session, $dbinfo;
	check_su_access(SU_MEGAUSER);
	require_once("lib/superusernav.php");
	require_once("lib/content_editor.php");
	require_once("lib/admin_table.php");
	$op = httpget("op");
	$url = "runmodule.php?module=globalhp&op=confirm&admin=true";
	$me = (int)$session['user']['acctid'];
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if ($op == "confirm" && !$posted) $op = "reset";
	if ($op == "confirm") {
		// The reset is made against the list the page showed: a list that changed since is refused.
		$plan = globalhp_plan();
		$context = $me . ":" . hash("sha256", json_encode($plan));
		if (array_key_exists('confirmed', $_POST)) resurrection_consume_action("globalhp-run", $context);
		else resurrection_consume_action("globalhp", $context);
	}
	page_header("Reset User Hitpoints");
	superusernav();
	if ($op == "confirm") {
		resurrection_staff_question($url, "Reset User Hitpoints", translate_inline("Reset every player's hitpoints and dragon points?"),
			translate_inline("All accounts"), array(
				translate_inline("Every account whose maximum hitpoints are not its level times 10 is set to level times 10 and refunded gems for the extra hitpoints."),
				translate_inline("Every account's dragon points are cleared and taken back off attack and defense, and every player gets a new day to spend them again."),
				translate_inline("The extra hitpoints preferences of all modules are deleted. This cannot be undone."),
			), translate_inline("Reset all hitpoints"), "runmodule.php?module=globalhp&op=reset&admin=true", array("globalhp-run", $context));
		// Confirmed. All or nothing: one transaction, every account locked first.
		$connection = $dbinfo['connection'];
		$connection->beginTransaction();
		try {
			db_query("SELECT acctid FROM " . db_prefix("accounts") . " ORDER BY acctid FOR UPDATE");
			$plan = globalhp_plan();
			if ($me . ":" . hash("sha256", json_encode($plan)) !== $context) throw new DomainException("The list changed.");
			foreach ($plan as $p) {
				db_query("UPDATE " . db_prefix("accounts") . " SET maxhitpoints=IF(?,?,maxhitpoints), hitpoints=IF(?,?,hitpoints), gems=gems+?, attack=GREATEST(0,CAST(attack AS SIGNED)-?), defense=GREATEST(0,CAST(defense AS SIGNED)-?), lasthit=NULL, lastnewday='', dragonpoints='' WHERE acctid=?",
					true, array($p['changes'] ? 1 : 0, $p['tot'], $p['changes'] ? 1 : 0, $p['tot'], $p['gems'], $p['att'], $p['def'], $p['acctid']));
				if ($p['changes']) {
					debuglog("Refunded {$p['gems']} gems for {$p['diff']} extra hitpoints.", false, $p['acctid']);
					output("`^Refunding `%%d gems`^ to `#%s`^ for `@%d hitpoints`^.`n", $p['gems'], $p['name'], $p['diff']);
				}
			}
			// Okay.. all of that is done, now remove all 'extrahps' from the preferences table just in case.
			db_query("DELETE from " . db_prefix("module_userprefs") . " WHERE setting  = 'extrahps'");
			// Okay.. wipe all tynan buffs.
			db_query("DELETE from " . db_prefix("module_userprefs") . " WHERE modulename='tynan'");
			$connection->commit();
		} catch (\Throwable $error) {
			if ($connection->inTransaction()) $connection->rollBack();
			\Resurrection\Http\FailureLog::record($error);
			resurrection_refuse_page(409, "Nothing was changed.", "Reset User Hitpoints", "The reset did not run and nothing was changed.",
				array("Return to the list", "runmodule.php?module=globalhp&op=reset&admin=true"));
		}
		output("`n`@Done: every player has a new day and must spend the dragon points again.`n");
	} else {
		output("`\$Resetting all user hitpoints is a dangerous thing and could seriously upset your users!`n`n");
		output("Only continue if you are sure.`n`n");
		$plan = globalhp_plan();
		foreach ($plan as $p) {
			if (!$p['changes']) continue;
			output("`^Would refund `%%d gems`^ to `#%s`^ for `@%d hitpoints`^.`n", $p['gems'], $p['name'], $p['diff']);
		}
		output("`n`2Dragon points are cleared for all %s accounts.`n", count($plan));
		$context = $me . ":" . hash("sha256", json_encode($plan));
		rawoutput(resurrection_content_form($url, "globalhp", $context)
			. "<button type='submit' class='button'>" . htmlspecialchars(translate_inline("Continue?"), ENT_QUOTES, 'UTF-8') . "</button></form>");
	}
	page_footer();
}
