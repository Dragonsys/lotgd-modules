<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/*
 * Title:       New Day Bar
 * Date:	Sep 06, 2004
 * Version:	1.2
 * Author:      Joshua Ecklund
 * Email:       m.prowler@cox.net
 * Purpose:     Add a countdown timer for the new day to "Personal Info"
 *              status bar.
 *
 * --Change Log--
 *
 * Date:    	Jul 30, 2004
 * Version:	1.0
 * Purpose:     Initial Release
 *
 * Date:        Aug 01, 2004
 * Version:     1.1
 * Purpose:     Various changes/fixes suggested by JT Traub (jtraub@dragoncat.net)
 *
 * Date:        Sep 06, 2004
 * Version:     1.2
 * Purpose:     Updated to use functions included in 0.9.8-prerelease.3
 *
 */

function newdaybar_getmoduleinfo(){
	$info = array(
		"name"=>"New Day Bar",
		"version"=>"2.0.1",
		"author"=>"Joshua Ecklund<br>Converted by Eric Baugh",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newdaybar/newdaybar.zip",
		"category"=>"Stat Display",
		"settings"=>array(
			"New Day Bar Module Settings,title",
			"showtime"=>"Show time to new day,bool|1",
			"showbar"=>"Show time as a bar,bool|1",
		)
	);
	return $info;
}

function newdaybar_install(){
	module_addhook("charstats");
	return true;
}

function newdaybar_uninstall(){
	return true;
}

function newdaybar_dohook($hookname,$args){
	global $session;

	switch($hookname){
		case "charstats":
			require_once("lib/datetime.php");

			$details = gametimedetails();
			$secsperday = (float)$details['secsperday'];
			$secsleft = max(0, (int)round((float)$details['realsecstotomorrow']));

			$newdaypct = ($secsperday > 0) ? (int)round($details['realsecstotomorrow'] / $secsperday * 100) : 0;

			// Hours, minutes and seconds worked out directly (1.1.2 formatted a timestamp with the date function, which is
			// only right in UTC and wraps after 24 hours).
			$newdaytxt = sprintf("%d%s %02d%s %02d%s", intdiv($secsleft, 3600), "h", intdiv($secsleft % 3600, 60), "m", $secsleft % 60, "s");

			if ($newdaypct > 100) { $newdaypct = 100; }
			elseif ($newdaypct < 0) { $newdaypct = 0; }

			$ccode = "`@";
			$stat = "Next day";

			$showtime = get_module_setting("showtime", "newdaybar");
			$showbar  = get_module_setting("showbar", "newdaybar");
			$new = "";

			if (!$showtime && !$showbar) $new="`b`\$hidden`b";
			if ($showtime) $new .= $ccode . $newdaytxt;
			if ($showbar) {
				// The game's own bar classes (the fill is one of rz-fill-0 to rz-fill-100): no inline style.
				$new .= "<div class='rz-statbar-track'><div class='rz-statbar-fill rz-fill-" . resurrection_fill_percent($newdaypct) . "'></div></div>";
			}
			setcharstat("Personal Info", $stat, $new);
			break;
	}
	return $args;
}

function newdaybar_run(){

}
