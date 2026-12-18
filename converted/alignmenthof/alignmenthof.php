<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function alignmenthof_getmoduleinfo(){
	$info = array(
		"name"=>"Alignment for HoF",
		"author"=>"danbi<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/alignmenthof/alignmenthof.zip",
//		"vertxtloc">"",
		"description"=>"Show Alignment in HoF",
		"settings"=>array(
			"alignmenthof Settings,title",
				"pp"=>"How many should be shown in HoF?,int|25",
		),
		// No "requires" entry: it only reads the alignment module's stored prefs (an empty list without it), and it
		// hooks a footer-* hook (see README).
	);
	return $info;
}

function alignmenthof_install(){
	module_addhook("footer-hof");
	module_addhook("scene");
    return true;
}

function alignmenthof_uninstall(){
        return true;
}

function alignmenthof_dohook($hookname,$args){

    switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'alignmenthof') {
				$args['file'] = 'assets/alignmenthof/scene.webp';
				$args['alt'] = translate_inline("Hall of Fame: Alignment for HoF");
			}
			break;
		case "footer-hof":
			addnav("Warrior Rankings");
			addnav("Warriors Alignment", "runmodule.php?module=alignmenthof");
		break;
	}
	return $args;
}
function alignmenthof_run(){
	global $session;
	require_once("lib/villagenav.php");
	$page = (int)httpget('page');

	page_header("Hall of Fame: Best Aligned Warriors");
        $pp = max(1, (int)get_module_setting("pp"));
        $pageoffset = max(0, $page);
        if ($pageoffset > 0) $pageoffset--;
        $pageoffset *= $pp;
        $sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . "
WHERE modulename = ? AND setting = ?";
        $result = db_query($sql, true, array("alignment", "alignment"));
        $row = db_fetch_assoc($result);
        $total = (int)($row['c'] ?? 0);
        $count = db_num_rows($result);
        if (($pageoffset + $pp) < $total){
                $cond = $pageoffset + $pp;
        }else{
                $cond = $total;
        }
        $sql = "SELECT p.value, a.name FROM " . db_prefix("module_userprefs") . " p, " . db_prefix("accounts") . " a WHERE a.acctid = p.userid AND p.modulename = ? AND p.setting = ? ORDER BY (p.value+0) DESC LIMIT ?,?";
        $result = db_query($sql, true, array("alignment", "alignment", (int)$pageoffset, (int)$pp));
        $rank = htmlspecialchars(translate_inline("Rank"), ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars(translate_inline("Name"), ENT_QUOTES, 'UTF-8');
        $alignhof = htmlspecialchars(translate_inline("Warrior Alignment"), ENT_QUOTES, 'UTF-8');
        $none = translate_inline("None");
        output("`n`b`c`@Best Alligned `$ Warriors `@in the Land`n`c`b");
        rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'".resurrection_presentation("grid-fit").">");
        rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$alignhof</td></tr>");
        if (db_num_rows($result)==0){
                rawoutput("<tr class='trlight'><td colspan='3' align='center'>");
                output_notl("`&%s`0", $none);
                rawoutput("</td></tr>");
        }
        if (db_num_rows($result)>0){
                for($i = $pageoffset; $i < $cond && $count; $i++) {
                        $row = db_fetch_assoc($result);
                        // The count can be higher than the rows joined to an account.
                        if (!is_array($row)) break;
                        if ($row['name']==$session['user']['name']){
                                rawoutput("<tr class='trhilight'><td>");
                        }else{
                                rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td>");
                        }
                        $j=$i+1;
                        output_notl("$j.");
                        rawoutput("</td><td>");
                        output_notl("`&%s`0",$row['name']);
                        rawoutput("</td><td>");
                        output_notl("`c`b`Q%s`c`b`0",$row['value']);
                        rawoutput("</td></tr>");
        }
        }
        rawoutput("</table>");
        if ($total>$pp){
                addnav("Pages");
                for ($p=0;$p<$total;$p+=$pp){
                        addnav(array("Page %s (%s-%s)", intdiv($p, $pp)+1, ($p+1), min($p+$pp,$total)), "runmodule.php?module=alignmenthof&page=".(intdiv($p, $pp)+1));
                }
        }
        addnav("Other");
        addnav("Back to HoF", "hof.php");
        villagenav();
	page_footer();
}
