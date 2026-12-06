<?php
function alignmenthof_getmoduleinfo(){
	$info = array(
		"name"=>"Alignment for HoF",
		"author"=>"danbi",
		"version"=>"1.1",
		"category"=>"General",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1231",
//		"vertxtloc">"",
		"description"=>"Show Alignment in HoF",
		"settings"=>array(
			"alignmenthof Settings,title",
				"pp"=>"How many should be shown in HoF?,int|25",
		),
	);
	return $info;
}

function alignmenthof_install(){
	module_addhook("footer-hof");
    return true;
}

function alignmenthof_uninstall(){
        return true;
}

function alignmenthof_dohook($hookname,$args){

    switch($hookname){
		case "footer-hof":
			addnav("Warrior Rankings");
			addnav("Warriors Alignment", "runmodule.php?module=alignmenthof");
		break;
	}
	return $args;
}
function alignmenthof_run(){
	global $session;
	$page = httpget('page');

	page_header("Hall of Fame: Best Aligned Warriors");
        $pp = get_module_setting("pp");
        $pageoffset = (int)$page;
        if ($pageoffset > 0) $pageoffset--;
        $pageoffset *= $pp;
        $limit = "LIMIT $pageoffset,$pp";
        $sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . "
WHERE modulename = 'alignment'";
        $result = db_query($sql);
        $row = db_fetch_assoc($result);
        $total = $row['c'];
        $count = db_num_rows($result);
        if (($pageoffset + $pp) < $total){
                $cond = $pageoffset + $pp;
        }else{
                $cond = $total;
        }
        $sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'alignment' AND setting='alignment' ORDER BY (value+0) DESC $limit";
        $result = db_query($sql);
        $rank = translate_inline("Rank");
        $name = translate_inline("Name");
        $alignhof = translate_inline("Warrior Alignment");
        $none = translate_inline("None");
        output("`n`b`c`@Best Alligned `$ Warriors `@in the Land`n`c`b");
        rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
        rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$alignhof</td></tr>");
        if (db_num_rows($result)==0){
                output_notl("<tr class='trlight'><td colspan='2' align='center'>`&$none`0</td></tr>",true);
        }
        if (db_num_rows($result)>0){
                for($i = $pageoffset; $i < $cond && $count; $i++) {
                        $row = db_fetch_assoc($result);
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
                        addnav(array("Page %s (%s-%s)", ($p/$pp+1), ($p+1), min($p+$pp,$total)), "runmodule.php?module=alignmenthof&page=".($p/$pp+1));
                }
        }
        addnav("Other");
        addnav("Back to HoF", "hof.php");
        villagenav();
	page_footer();
}

?>
