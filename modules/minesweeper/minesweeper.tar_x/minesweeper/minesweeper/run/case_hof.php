<?php
function minesweeper_run_hof (){
	// Copied from 1.1.1 hof.php
	require_once ("lib/villagenav.php");
	global $session, $from, $to, $page, $playersperpage, $totalplayers;
	tlschema("hof");
	$setting = "begin";
	switch (httpget("type")) {
		case "b":
			$setting = "begin";
			$type = "Beginner";
			break;
		case "i":
			$type = "Intermediate";
			$setting = "inter";
			break;
		case "e":
			$type = "Expert";
			$setting = "exper";
			break;
	}
	$superusermask = SU_HIDE_FROM_LEADERBOARD;
	$standardwhere = "(accounts.locked=0 AND (accounts.superuser & $superusermask) = 0) AND accounts.acctid = userprefs.userid AND userprefs.modulename = 'minesweeper'";
	
	page_header("Hall of Fame");
	modulehook("header-hof");
	checkday();
	
	addnav("Other");
	villagenav();
	$playersperpage = 50;
	
	$op = httpget('op');
	if ($op == "")
		$op = "kills";
	$subop = httpget('subop');
	if ($subop == "")
		$subop = "most";
	
	$sql = "SELECT count(accounts.acctid) AS c FROM " . db_prefix("accounts") . " AS accounts INNER JOIN " . db_prefix("module_userprefs") . " AS userprefs WHERE $standardwhere";
	$extra = " AND userprefs.setting = '$setting' AND userprefs.value > 0";
	$result = db_query($sql . $extra);
	$row = db_fetch_assoc($result);
	$totalplayers = $row['c'];
	
	$page = (int)httpget('page');
	if ($page == 0)
		$page = 1;
	$pageoffset = $page;
	if ($pageoffset > 0)
		$pageoffset --;
	$pageoffset *= $playersperpage;
	$from = $pageoffset + 1;
	$to = min($pageoffset + $playersperpage, $totalplayers);
	$limit = "$pageoffset,$playersperpage";
	
	addnav("Warrior Rankings");
	addnav("Dragon Kills", "hof.php?op=kills&subop=$subop&page=1");
	addnav("Gold", "hof.php?op=money&subop=$subop&page=1");
	addnav("Gems", "hof.php?op=gems&subop=$subop&page=1");
	addnav("Charm", "hof.php?op=charm&subop=$subop&page=1");
	addnav("Toughness", "hof.php?op=tough&subop=$subop&page=1");
	addnav("Resurrections", "hof.php?op=resurrects&subop=$subop&page=1");
	addnav("Dragon Kill Speed", "hof.php?op=days&subop=$subop&page=1");
	addnav("Sorting");
	addnav("Best", "runmodule.php?module=minesweeper&type=" . httpget("type") . "&op=$op&subop=most&page=$page");
	addnav("Worst", "runmodule.php?module=minesweeper&type=" . httpget("type") . "&op=$op&subop=least&page=$page");
	if ($totalplayers > $playersperpage) {
		addnav("Pages");
		for ($i = 0; $i < $totalplayers; $i += $playersperpage) {
			$pnum = ($i / $playersperpage + 1);
			$min = ($i + 1);
			$max = min($i + $playersperpage, $totalplayers);
			if ($page == $pnum) {
				addnav(array ("`b`#Page %s`0 (%s-%s)`b", $pnum, $min, $max), "runmodule.php?module=minesweeper&type=" . httpget("type") . "&op=$op&subop=$subop&page=$pnum");
			} else {
				addnav(array ("Page %s (%s-%s)", $pnum, $min, $max), "runmodule.php?module=minesweeper&type=" . httpget("type") . "&op=$op&subop=$subop&page=$pnum");
			}
		}
	}
	
	if ($subop == "least") {
		$order = "ASC";
		$meop = "<=";
	} else {
		$order = "DESC";
		$meop = ">=";
	}
	
	$sql = "SELECT accounts.name,userprefs.value AS data1 FROM " . db_prefix("accounts") . " AS accounts INNER JOIN " . db_prefix("module_userprefs") . " AS userprefs WHERE $standardwhere AND userprefs.setting = '$setting' AND userprefs.value > 0 ORDER BY data1 $order, accounts.level $order, accounts.experience $order, accounts.acctid $order LIMIT $limit";
	$me = "SELECT count(userprefs.userid) AS count FROM " . db_prefix("module_userprefs") . " AS userprefs INNER JOIN " . db_prefix("accounts") . " AS accounts WHERE $standardwhere AND userprefs.setting = '$setting' AND userprefs.value $meop " . (get_module_pref($setting));
	$adverb = "fastest";
	if ($subop == "least")
		$adverb = "slowest";
	$title = "The $adverb mine sweepers in the land";
	$headers = array ("$type Times");
	$tags = array ("seconds");
	$table = array ($title, $sql, false, false, $headers, $tags);
	
	if (! function_exists("display_table")) {
		require_once "modules/minesweeper/display_table.php";
	}
	
	if (isset($table) && is_array($table)) {
		call_user_func_array("display_table", $table);
		if ($me > "" && $totalplayers) {
			$meresult = db_query($me);
			$row = db_fetch_assoc($meresult);
			$pct = round(100 * $row['count'] / $totalplayers, 0);
			if ($pct < 1)
				$pct = 1;
			output("`c`7You rank within around the top `&%s`7%% in this listing.`0`c", $pct);
		}
	}
	modulehook("footer-hof");
}
?>