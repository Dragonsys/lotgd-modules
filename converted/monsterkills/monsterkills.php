<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function monsterkills_getmoduleinfo(){
	$info = array(
		"name"=>"Keep Track of Monster Kills",
		"author"=>"Sixf00t4<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/monsterkills/monsterkills.zip",
//		"vertxtloc"=>"http://www.legendofsix.com/",
		"description"=>"Keeps a running count of monsters killed in the forest",
		"settings"=>array(
			"monsterkills Settings,title",
				"reset"=>"Reset Count on DK?,bool|1",
				"list"=>"How many should be shown in HoF?,int|25",
		),
		"prefs"=>array(
		    "monsterkills user preferences,title",
			"kills"=>"Current monster kills,int|0",
		),
	);
	return $info;
}

function monsterkills_install(){
	module_addhook("battle-victory");
	module_addhook("footer-hof");
	module_addhook("dragonkill");
	module_addhook("scene");
    return true;
}

function monsterkills_uninstall(){
        return true;
}

function monsterkills_dohook($hookname,$args){
	global $session;

    switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'monsterkills') {
				$args['file'] = 'assets/monsterkills/scene.webp';
				$args['alt'] = translate_inline("Hall of Fame: Keep Track of Monster Kills");
			}
			break;
		case "dragonkill":
			if(get_module_setting("reset","monsterkills")){
				set_module_pref("kills",0,"monsterkills");
			}
			break;

		case "footer-hof":
			addnav("Warrior Rankings");
			addnav("Most Monster Kills", "runmodule.php?module=monsterkills");

		break;

		case "battle-victory":
			if(($args['type'] ?? '')=="forest"){
				increment_module_pref("kills",1,"monsterkills");
			}
		break;
	}
	return $args;
}
function monsterkills_run(){
	global $session;
	require_once("lib/villagenav.php");
	page_header("Most Monster Kills");
	$acc = db_prefix("accounts");
	$mp = db_prefix("module_userprefs");
	$sql = "SELECT a.name AS name,
		a.acctid AS acctid,
		m.value AS kills,
		m.userid FROM $mp m INNER JOIN $acc a
		ON a.acctid = m.userid
		WHERE m.modulename = 'monsterkills'
		AND m.setting = 'kills'
		AND m.value > 0 ORDER BY (m.value+0)
		DESC, a.acctid ASC LIMIT ?";
	$result = db_query($sql, true, array(max(1, (int)get_module_setting("list","monsterkills"))));
	$rank = htmlspecialchars(translate_inline("Kills"), ENT_QUOTES, 'UTF-8');
	$name = htmlspecialchars(translate_inline("Name"), ENT_QUOTES, 'UTF-8');
	output("`n`b`c`@Most`\$ Monster `@Kills`n`n`c`b");
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'".resurrection_presentation("grid-fit").">");
	rawoutput("<tr class='trhead'><td align=center>$name</td><td align=center>$rank</td></tr>");
	$i = 0;
	while (($row = db_fetch_assoc($result)) && is_array($row)){
		if ($row['name']==$session['user']['name']){
			rawoutput("<tr class='trhilight'><td>");
		}else{
			rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td align=left>");
		}
		output_notl("%s",$row['name']);
		rawoutput("</td><td align=right>");
		output_notl("%s",$row['kills']);
		rawoutput("</td></tr>");
		$i++;
	}
	rawoutput("</table>");
	addnav("Back to HoF", "hof.php");
	villagenav();
	page_footer();
}
