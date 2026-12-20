<?php
function morgue_getmoduleinfo(){
	$info = array(
		"name"=>"Morgue",
		"version"=>"1.1",
		"author"=>"`#Lonny Luberts, translated and enriched by `6LandFloh`#",
		"category"=>"PQcomp",
		"download"=>"Auf Anfrage",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"prefs"=>array(
			"Morgue Module User Prefs,title",
            "died"=>"How user died message,text|",
            "killdate"=>"Date Killed,text|",
        ),
        "settings"=>array(
			"Morgue Module Einstellungen,title",
			"mourgeloc"=>"Wo soll das Leichenschauhaus stehen,location|".getsetting("villagename", LOCATION_FIELDS),
		),
	);
	return $info;
}

function morgue_install(){
	if (!is_module_active('morgue')){
		output("`4Installing Morgue Module.`n");
	}else{
		output("`4Updating Morgue Module.`n");
	}
	module_addhook("newday");
	module_addhook("village");
	module_addhook("battle-defeat");
	module_addhook("battle-victory");
	module_addhook("news-intercept");
	module_addhook("shades");
	return true;
}

function morgue_uninstall(){
	output("`4Un-Installing Morgue Module.`n");
	return true;
}

function morgue_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "village":
		if ($session['user']['location'] == get_module_setting("mourgeloc")){
			tlschema($args['schemas']['marketnav']);
			addnav($args['marketnav']);
			tlschema();
			addnav("Leichenschauhaus","runmodule.php?module=morgue");
		}
	break;
	case "battle-defeat":
		global $badguy;
		$diedhow = translate_inline("`# - Todesursache:  ");
		$diedhow .= $badguy['creaturename'];
		$diedhow .= translate_inline("`# in ");
		$diedhow .= $session['user']['location'];
		$diedhow .= "`#.";
		set_module_pref("died",$diedhow);
		set_module_pref("killdate",date("Y-m-d h:m:s"));
	break;
	case "battle-victory":
		global $badguy;
		if ($badguy['type'] == 'pvp'){
			$diedhow = translate_inline("`# - Killed by ");
			$diedhow .= $session['user']['name'];
			$diedhow .= translate_inline("`# in ");
			$diedhow .= $session['user']['location'];
			$diedhow .= "`#.";
			set_module_pref("died",$diedhow,"morgue",$badguy['acctid']);
			set_module_pref("killdate",date("Y-m-d h:m:s"),"morgue",$badguy['acctid']);
		}
	break;
	case "newday":
		clear_module_pref("died");
		clear_module_pref("killdate");
	break;
	case "shades":
	case "news-intercept":
		if (!get_module_pref("killdate")) set_module_pref("killdate",date("Y-m-d h:m:s"));
	break;
	}
	return $args;
}

function morgue__runevent($type){
	
}

function morgue_run(){
global $session;
$op = httpget('op');
page_header("Leichenschauhaus");
output("`#Du betrittst das Leichenschauhaus. Ein modriger Geruch steigt dir in die Nase!`n");
output("`n`#Eine Unzahl an Pritschen steht hier im karg beleuchteten Saal. Überall liegen die Toten, sie haben kleine Zettelchen am linken grossen Zeh.`n");
output("`#Du liest die Zettelchen, weil es dich interessiert, wer da so alles vor sich hin gammelt.`n`n");
output("`c`b`2`n`n....:::DIE GEFALLENEN:::....`n`n`b`c");
$sql = "SELECT name,acctid,location FROM ".db_prefix("accounts")." INNER JOIN ".db_prefix("module_userprefs")." ON userid=acctid where alive = 0 AND modulename = 'morgue' AND setting = 'killdate' AND value > 0 ORDER BY value DESC LIMIT 50";
$result = db_query($sql);
if (db_num_rows($result) > 49) output("`2Hier hats nur Platz für 50 Leichen, die anderen wurden aus Platzmangel verbrannt.`n");
for ($i=1;$i<db_num_rows($result)+1;$i++){
	$row = db_fetch_assoc($result);
	$diedhow = get_module_pref("died","morgue",$row['acctid']);
	if ($diedhow == ""){
		$diedhow = translate_inline(" - Herkunft ");
		$diedhow .= $row['location'];
		$diedhow .=translate_inline(" Todesursache unbekannt.");
		
	}
	output_notl(($i%2?"`3":"`#").$i.") ".$row['name'].($i%2?"`3":"`#").$diedhow."`n`0");
}
if (db_num_rows($result) > 49){
	//bury the dead ones
	$sql2 = "SELECT acctid,name FROM ".db_prefix("accounts")." INNER JOIN ".db_prefix("module_userprefs")." ON userid=acctid where alive = 0 AND modulename = 'morgue' AND setting = 'killdate' AND value > 0 ORDER BY value DESC LIMIT 51,18446744073709551615";
	$result2 = db_query($sql2);
	for ($i=0;$i<db_num_rows($result2);$i++){
		$row2 = db_fetch_assoc($result2);
		clear_module_pref("died","morgue",$row2['acctid']);
		clear_module_pref("killdate","morgue",$row2['acctid']);
		//need more messages
		$randmess = array(
			1=>translate_inline("`^Die würmer haben ein weiteres Festmahl!"),
			2=>translate_inline("`^Ein weiteres Menu für die Würmer!"),
			3=>translate_inline("`^Ein weiterer hat ins Gras gebissen."),
			4=>translate_inline("`^Die Maden haben Hochsaison!"),
			5=>translate_inline("`^Tot, aber nicht vergessen.  Yet!"),
			6=>translate_inline("`^Rund um das Grab ist das Gras abgestorben. ").$row2['name'].translate_inline("`^ hätte mehr baden sollen"),
			7=>$row2['name'].translate_inline("`^ sagte einst dazu `3\"Sterben macht mir nix aus, das einzige ist der steife Nacken am nächsten Tag, der regt mich auf.\""),
			8=>$row2['name'].translate_inline("`^ hat unheimlich viele Erfahrungen was den Tod anbelangt."),
			9=>translate_inline("`^R.I.P."),
		);
		$m = e_rand(1,9);
		addnews("`^Der Leichenbestatter hat heute den Körper von %s `^begraben! %s",$row2['name'],$randmess[$m]);
	}
}
villagenav();
page_footer();
}
?>