<?php
/*
Dieses Modul ist für alle Admins, die nicht möchten das irgendelche Spammer ihren Server bevölkern. 
Ich widme es Feyaria und Pamina, die mir Inspiritation, Hilfe und eine unverzichtbare Stütze sind.
Einige Zeilen dieses Moduls sind von changenamealert.php. 
Danke an dying für die Vorlage.
Translation Ready
*/
require_once("lib/names.php");

function schafweide_getmoduleinfo(){
	$info = array(
		"name"=>"Schafweide",
		"version"=>"0.1",
		"author"=>"Seekey nach Ideen und mit Hilfe von Feyaria und Pamina",
		"category"=>"Administrative",
		"download"=>"Auf Anfrage",
		"settings"=>array(
			"Name Change Alert Settings,title",
			"alertnum"=>"Spieler deren Name geändert wurde und die Zahl niedriger oder gleich der folgenden ist, landen auf der Weide, int|0",

		),
		"prefs"=>array(
			"Name Change Alert Preferences,title",
			"alerthit"=>"Befindet sich der Spieler auf der Weide?,bool|0",
			"changetext"=>"Soll der Kommentar Text des Spielers verändert werden,bool|1"

		),
		"requires"=>array(
			"changename"=>"1.13|by Shannon Brown, distributed with the core code"
		)
	);
	return $info;
}

function schafweide_install(){
	module_addhook("moderate");
	module_addhook("forest");
	module_addhook("village");
	module_addhook("commentary");
	module_addhook("footer-prefs");

	return true;
}

function schafweide_uninstall(){
	return true;
}

function schafweide_munge($in) {
	$out = $in;
	$out = str_replace("."," *blöök*. ",$out);
	$out = str_replace(", ",", *blöök* ",$out);
	$out = str_replace("s ","s *määh*  ",$out);
	$out = str_replace("ß ","ß *määh*  ",$out);
	$out = str_replace("t ","t *määh*  ",$out);
	$out = str_replace("e ","e *määh*  ",$out);
	$out = str_replace("a ","a *määh*  ",$out);
	$out = str_replace("d ","d *määh*  ",$out);
	$out = str_replace("n ","n *määh*  ",$out);
 	return $out;
}

function schafweide_munge2($in) {
	$out = $in;
	$out = str_replace("."," *schluck*. ",$out);
	$out = str_replace(", ",", *grübel* ",$out);
	$out = str_replace("ß ","ß *ermahn*  ",$out);
	$out = str_replace("e ","e *niest*  ",$out);
	$out = str_replace("a ","a *brumm*  ",$out);
	$out = str_replace("d ","d *hust*  ",$out);
	$out = str_replace("n ","n *räusper*  ",$out);
 	return $out;
}
function schafweide_dohook($hookname,$args){
	global $session;$REQUEST_URI;
	$userid = $session[user][acctid];
	$argsid = $args[acctid];
	$argsname = $args[login];
	switch($hookname){
	case "moderate":
		$args['schafweide'] = "Schafweide";
		break;
	case "commentary":
	$ct=get_module_setting("changetext");
	$alert=	get_module_pref("alerthit");
	$locate = "runmodule.php?module=schafweide&";

		$alert = get_module_pref("alerthit");
		if ($alert == 1) {
			$args['commenttalk'] = "{$args['commenttalk']} blökend ";
		}
		$commentline = $args['commentline'];
		if (substr($commentline, 0, 1) != ":" &&
				substr($commentline, 0, 2) != "::" &&
				substr($commentline, 0, 3) != "/me" &&
				$alert == 1) {
			$args['commentline'] = schafweide_munge($commentline, $alert);
			}
		break;	
		
		case "footer-prefs":
		$alert=	get_module_pref("alerthit");
		if ($alert == 1) {
		addnav("Schafweide", "runmodule.php?module=schafweide&user=$userid&return=".$_SERVER['REQUEST_URI']);
		blocknav("", true);
		unblocknav("runmodule.php?module=schafweide&user=$userid&return=".$_SERVER['REQUEST_URI']);

		blocknav("stables.php");
		blocknav("village.php");
		}
		break;

	case "village":
		set_module_pref("alerthit",0);
		blocknav("runmodule.php?module=schafweide");
		if ($alert == 1) {
		blocknav("stables.php");
		//die stables.php muss hier geblockt werden, weil sie seltsamerweise als einziges angezeigt wird
		}
		
	case "forest":
		addnav("Besonderes");
		addnav("Schafweide","runmodule.php?module=schafweide");
		$name = get_player_basename();
		$basename = get_module_setting("basename", "changename");
		$maxnum = get_module_setting("alertnum");

		if (strstr($name,$basename) == $name) {
			$suffix = substr($name, strlen($basename));
			if (preg_match("/[^1234567890]/", $suffix) == 0) {
				if (isset($suffix[0])) {
					if ($suffix[0] != '0') {
						if ($suffix <= $maxnum) {
						set_module_pref("alerthit",1);
							$pfhstring = translate_inline("Petition for Help");
							output("`n`n`b`\$WARNUNG:`& Euer Name wurde durch die Götter geändert und Ihr über Ye Olde Mail aufgefordert per Petititon einen neuen Namen einzureichen. Wenn Ihr der Aufforderung nicht nachkommt, werden die Götter Euren Charakter löschen. Bitte benutzt %sPetition für Hilfe%s so schnell wie möglich, um der Aufforderung nachzukommen und einen neuen, in diese Welt passenden, Namen einzureichen.", "<a href='petition.php' target='_blank'>", "</a>", true);
							output("Bis dahin werdet Ihr Euch mit der Schafweide begnügen müssen. Nutzt dort die Gelegenheit um das RP und die Regeln dieser Welt besser kennen zu lernen. Vielen Dank.`n`n`b");
							output("`\$Anmerkung:`& Es empfiehlt sich auch regelmäßig das Ye Olde Mail Postfach zu kontrollieren, dieses findet sich oben rechts auf jeder Seite.`0`n`n");
							blocknav("", true);
							unblocknav("runmodule.php?module=schafweide");
							blocknav("forest.php");
							blocknav("stables.php");
							page_footer();
						}
					}
				}
			}
		}
	}
	return $args;
}
function schafweide_run(){
	global $session;
	require_once("lib/forest.php");
	require_once("lib/commentary.php");
	require_once("lib/http.php");
	addcommentary();
	page_header("Schafweide");
	$op = httpget('op');
	$alert=	get_module_pref("alerthit");
	if (!op=="") {
	output("`5`c`bDie Schafweide`b`c`n");
	output("`5Urplötzlich befindest du dich auf einer ausladenden `@Wei`2deflä`@che`5. Dichter `)Nebel`5 umgibt sie an allen Seiten, so dass eine Flucht für `4Un`5wi`%ss`5en`4de`& Schafe`7 unmöglich wird.`n`n");
	output("Überall auf der Weide grasen `&Schafe`7 und du befindest dich mittendrin. Als Schaf hast du natürlich keine Ahnung warum du hier bist. Vielleicht solltest du die Gelegenheit nutzen und dich mit den Regeln dieser Welt vertraut machen.");
	output("Wer nicht als Schaf hier gelandet ist, kann sich als `QSc`Thäf`Qer`7 versuchen und anderen helfen richtig in Nuya anzukommen. Denn die `vM`Vagi`ve`7 dieses Ortes kann ein Schaf schnell in ein anderes Wesen verwandeln, wenn man sich ein wenig Mühe gibt.");
	if ($alert==1){
	output("`n`n`b`\$WARNUNG:`& Euer Name wurde durch die Götter geändert und Ihr über Ye Olde Mail aufgefordert per Petititon einen neuen Namen einzureichen. Wenn Ihr der Aufforderung nicht nachkommt, werden die Götter Euren Charakter löschen. Bitte benutzt %sPetition für Hilfe%s so schnell wie möglich, um der Aufforderung nachzukommen und einen neuen, in diese Welt passenden, Namen einzureichen.", "<a href='petition.php' target='_blank'>", "</a>", true);
	output("Bis dahin werdet Ihr Euch mit der Schafweide begnügen müssen. Nutzt dort die Gelegenheit um das RP und die Regeln dieser Welt besser kennen zu lernen. Vielen Dank.`n`n`b");
	output("`\$Anmerkung:`& Es empfiehlt sich auch regelmäßig das Ye Olde Mail Postfach zu kontrollieren, dieses findet sich oben rechts auf jeder Seite.`0`n`n");
	}
	output("`n`n`3Überall hört man das Blöken der Schafe:`n`n");
	viewcommentary("schafweide","Sagen",25,"sagt");
	addnav("Zurück in den Nebel","forest.php");

	if ($alert==1){
	blocknav("forest.php");
	addnav("F?F.A.Q.", "petition.php?op=faq",false,true);
	addnav("R?Regeln dieser Welt", "runmodule.php?module=creationaddon&op=terms",false,true);
	addnav("E?Einstellungen","prefs.php");
	addnav("Log out","login.php?op=logout");
	}
	page_footer();
}


	}
?>
