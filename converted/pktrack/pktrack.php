<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function pktrack_getmoduleinfo(){
	$info = array(
		"name"=>"PK Tracking",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pktrack/pktrack.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will track the amount of PKs (Player Kills) that a user has, and generate a Hall of Fame page from the information.",
		"settings"=>array(
			"PK Tracking Settings,title",
			"wo"=>"Which heading does this fall under,enum,0,Vital Info,1,Personal Info,2,Extra Info|0",
			"losses"=>"Record losses in favour of the defender's pk count?,bool|0",
			"pp"=>"Display how many results in the HoF page,int|50",
			"shz"=>"Show people with zero PKs,bool|1",
			"dispad"=>"Show superusers in HoF listing,enum,0,Yes,1,No|1",
			"This applies to even those that have the 'Account Never Expires' Flag,note",
		),
		"user_prefs"=>array(
			"PK Tracking Prefs,title",
			"user_showpk"=>"Show Player Kills in Info area,bool|1",
		),
		"prefs"=>array(
			"PK Tracking Prefs,title",
			"user_showpk"=>"Show Player Kills in Info area,bool|1",
			"count"=>"Amount of PKs (Player Kills),int|0",
		),
		);
	return $info;
}
function pktrack_install(){
	module_addhook("charstats");
	module_addhook("pvpwin");
	module_addhook("pvploss");
	module_addhook("footer-hof");
	module_addhook("biostat");
	module_addhook("scene");
	return true;
	}
function pktrack_uninstall(){
	return true;
}
function pktrack_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'pktrack') {
				$args['file'] = 'assets/pktrack/scene.webp';
				$args['alt'] = translate_inline("Hall of Fame: PK Tracking");
			}
			break;
		case "charstats":
			if (get_module_pref("user_showpk") == 1){
				$wo = (int)get_module_setting("wo");
				if ($wo == 1) $title = translate_inline("Personal Info");
				elseif ($wo == 2) $title = translate_inline("Extra Info");
				else $title = translate_inline("Vital Info");
				$name = translate_inline("Player Kills");
				$count = (int)get_module_pref("count");
				setcharstat($title,$name,$count);
			}
			break;
		case "pvpwin":
			if (($args['options']['type'] ?? '') == 'pvp') increment_module_pref("count");
			break;
		case "pvploss":
			if (!get_module_setting("losses")) break;
			$defender = (int)($args['badguy']['acctid'] ?? 0);
			if (($args['options']['type'] ?? '') == 'pvp' && $defender > 0) increment_module_pref("count",1,"pktrack",$defender);
			break;
		case "biostat":
			$char = (int)($args['acctid'] ?? 0);
			$cpk = (int)get_module_pref("count","pktrack",$char);
			output("`^Player Kills: `@%s`0",$cpk);
			output_notl("`n");
			break;
		case "footer-hof":
			addnav("Warrior Rankings");
			addnav("Player Kills","runmodule.php?module=pktrack&op=hof");
			break;
		}
	return $args;
}
function pktrack_run(){
	global $session;
	$op = httpget('op');
	$page = httpget('page');
	if (get_module_setting("shz") == 1){
		$f = 0;
	}else{
		$f = 1;
	}
	$params = array((string)$f);
	if (get_module_setting("dispad") == 1){
		$g = "AND ((superuser & ?) = 0)";
		$params[] = (int)SU_HIDE_FROM_LEADERBOARD;
	}else{
		$g = "";
	}
	$mu = db_prefix("module_userprefs");
	$ac = db_prefix("accounts");

	switch ($op){
		case "hof":
			page_header("Hall of Fame");
			$pp = max(1, (int)get_module_setting("pp"));
			$pageoffset = (int)$page;
			if ($pageoffset > 0) $pageoffset--;
			$pageoffset *= $pp;
			$sql = "SELECT COUNT(userid) AS c FROM $mu , $ac
					WHERE acctid = userid
					AND modulename = 'pktrack'
					AND setting = 'count'
					AND value >= ? $g";
			$result = db_query($sql, true, $params);
			$row = db_fetch_assoc($result);
			$total = (int)($row['c'] ?? 0);
			$sql = "SELECT $mu.value, $ac.name, $ac.level FROM $mu , $ac
					WHERE acctid = userid
					AND modulename = 'pktrack'
					AND setting = 'count'
					AND value >= ? $g
					ORDER BY (value+0) DESC LIMIT ?, ?";
			$result = db_query($sql, true, array_merge($params, array($pageoffset, $pp)));
			$rank = translate_inline("Rank");
			$name = translate_inline("Name");
			$pk = translate_inline("Player Kills");
			$ran = translate_inline("In PvP Range?");
			rawoutput("<big>");
			output("`c`b`^Fiercest Warriors in the Land`b`c`0`n");
			rawoutput("</big>");
			rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'>");
			rawoutput("<tr class='trhead'><td>".htmlspecialchars($rank, ENT_QUOTES, 'UTF-8')."</td><td>".htmlspecialchars($name, ENT_QUOTES, 'UTF-8')."</td><td>".htmlspecialchars($pk, ENT_QUOTES, 'UTF-8')."</td><td>".htmlspecialchars($ran, ENT_QUOTES, 'UTF-8')."</td></tr>");
			if (db_num_rows($result)>0){
				$i = $pageoffset;
				while($row = db_fetch_assoc($result)){
					$i++;
					if ($row['name']==$session['user']['name']){
						rawoutput("<tr class='trhilight'><td>");
					} else {
						rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td>");
					}
					output_notl("%s.", $i);
					rawoutput("</td><td>");
					output_notl("`&%s`0",$row['name']);
					rawoutput("</td><td>");
					output_notl("`c`@%s`c`0",(int)$row['value']);
					rawoutput("</td><td>");
					if ($row['level'] <= ($session['user']['level']+2) && $row['level'] >= ($session['user']['level']-1)){
						$q = translate_inline("Yes");
					}else{
						$q = translate_inline("No");
					}
					if ($row['name'] == $session['user']['name']) $q = translate_inline("N/A");
					output_notl("`c`@%s`c`0",$q);
					rawoutput("</td></tr>");
				}
			}
			rawoutput("</table>");
			if ($total>$pp){
				addnav("Pages");
				for ($p = 0; $p < $total; $p += $pp){
					addnav(array("Page %s (%s-%s)", ($p/$pp+1), ($p+1), min($p+$pp,$total)), "runmodule.php?module=pktrack&op=hof&page=".($p/$pp+1));
				}
			}
		break;
		default:
			page_header("Hall of Fame");
		break;
	}
addnav("Other");
addnav("Back to HoF", "hof.php");
villagenav();
page_footer();
}
