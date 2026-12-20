<?php
/*
Letzte Änderung am 01.05.05 von Michael Jandke

*********************************************************
*	Diese Datei sollte aus fertigkeiten.zip stammen.	*
*														*
*	Achtung: Wer diese Dateien benutzt, verpflichtet	*
*	sich, alle Module, die er für das Fertigkeiten-		*
*	system entwickelt frei und öffentlich zugänglich	*
*	zu machen! Jegliche Veränderungen an diesen Dateien *
*	müssen ebenfalls veröffentlicht werden!				*
*														*
*	Näheres siehe: dokumentation.txt					*
*														*
*	Wir entwickeln für Euch - Ihr entwickelt für uns.	*
*														*
*	Jegliche Veränderungen an diesen Dateien 			*
*	müssen ebenfalls veröffentlicht werden - so sieht 	*
*	es die Lizenz vor, unter der LOTGD veröffentlicht	*
*	wurde!												*
*														*
*	Zuwiderhandlungen können empfindliche Strafen		*
*	nach sich ziehen!									*
*														*
*	Zudem bitten wir darum, dass Ihr uns eine kurze		*
*	Mail an folgende Adresse zukommen lasst, in der		*
*	Ihr	uns die Adresse des Servers nennt, auf dem das	*
*	Fertigkeitensystem verwendet wird:					*
*	cern AT quantentunnel.de							*
*	(Spamschutz " AT " durch "@" ersetzen)				*
*														*
*	Das komplette Fertigkeitensystem ist zuerst auf		*
*	http://www.green-dragon.info erschienen.			*
*														*
*********************************************************

Händler für den PdV, der Items zur permanenten Verbesserung der Fertigkeitswerte anbietet
Die Chance auf sein Erscheinen sollte niedrig angesetzt werden, die Preise für die Items dagegen sehr hoch!

To Do:	- alternative currencies?
		- Option für Verlieren nach Dk einbauen? (wäre nur sinnvoll im Zusammenhang mit niedrigeren Preisen)
		- Textausarbeitung, Textformatierung, Rechtschreibung, Namen etc.
		- alles anders machen: er hat eine bestimmte, zufällige Auswahl aus allen Items dabei, diese werden alle angezeigt
		- am besten bei newday-runonce diese Auswahl treffen
		- noch eine begrenzte Stückzahl einbauen?
		- bei Items die über dem erlaubten Bonuswert liegen [Anschauen] machen, ansonsten [Kaufen]
*/

function fertitemhaendler_getmoduleinfo(){
	$info = array(
		"name"=>"PdV - Spezialhändler, Fertigkeitenitems",
		"version"=>"0.1",
		"author"=>"Michael Jandke",
		"category"=>"Der Platz der Voelker",
		"download"=>"",
		"requires"=>array(
			"wettkampf"=>"1.0|Platz der Völker von Oliver Wellinghoff",
			"fertigkeiten"=>"1.0|Grundmodul für Fertigkeitswerte von Oliver Wellinghoff und Michael Jandke",
		),
		"settings"=>array(
			"fertitemhaendler Einstellungen,title",
			"goldcost"=>"Wieviel Gold kostet ein Gegenstand (* Bonuslevel),int|12000",
			"gemcost"=>"Wieviele Edelsteine kostet ein Gegenstand (* Bonuslevel)?,int|12",
			
			"chance"=>"Wie groß ist die Chance dass er während des Festes erscheint (in Prozent)?,range,0,100,1|40",
			"appear"=>"Ist der Stand gerade anwesend (nur während Fest)?,bool|0",
		),
		"prefs"=>array(
			"fertitemhaendler Spielereinstellungen,title",// Warum mache ich das ganze nicht in ein Array?
			"bogen"=>"Modifikator auf Bogenschießen durch hier gekaufte Items,int|0",
			"klettern"=>"Modifikator auf Klettern durch hier gekaufte Items,int|0",
			"kochen"=>"Modifikator auf Kochen durch hier gekaufte Items,int|0",
			"musik"=>"Modifikator auf Musik und Gesang durch hier gekaufte Items,int|0",
			"reiten"=>"Modifikator auf Reiten durch hier gekaufte Items,int|0",
			"schleichen"=>"Modifikator auf Schleichen und Verstecken durch hier gekaufte Items,int|0",
			"schwimmen"=>"Modifikator auf Schwimmen und Tauchen durch hier gekaufte Items,int|0",
			
			""=>"Array mit den Fertigkeitsmodifikatoren durch dieses Modul,viewonly|{a:7:}",
		),
	);
	return $info;
}

function fertitemhaendler_install(){
	module_addhook("pdvstände");
	module_addhook("newday-runonce");
	module_addhook("fert-mod");
	return true;
}

function fertitemhaendler_uninstall(){
	return true;
}

function fertitemhaendler_dohook($hookname,$args){
	
	switch ($hookname) {
	case "newday-runonce":
		if (get_module_setting("fest","wettkampf")==1) {
			$chance = get_module_setting("chance","fertitemhaendler");
			if (e_rand(1,100)<=$chance) set_module_setting("appear",1,"fertitemhaendler");
			else set_module_setting("appear",0,"fertitemhaendler");
			debug("fertitemhaendler appear = ".get_module_setting("appear"));
		}
		break;
	case "pdvstände":
		$werte = array(	"name"=>"xyz, der Spezialitätenhändler",		// Text der im Link erscheinen soll
						"appear"=>get_module_setting("appear","fertitemhaendler"));	// Abfrage ob anwesend oder nicht
		$args['fertitemhaendler'] = $werte;
		break;
	case "fert-mod":
		$modarray = array("bogen"=>0,"klettern"=>0,"kochen"=>0,"musik"=>0,"reiten"=>0,"schleichen"=>0,"schwimmen"=>0);
		foreach ($modarray as $key=>$val) {
			$val = get_module_pref($key,"fertitemhaendler");
			$modarray[$key]=$val;
		}
		$args['fertitemhaendler'] = $modarray;
		//debug("Fertitemhaendler Args = ");
		//debug($modarray);
		break;
	}
	return $args;
}

function fertitemhaendler_runevent($type, $link) {
}

function fertitemhaendler_run(){
	global $session;
	checkday();
	$from = "runmodule.php?module=fertitemhaendler&";
	$op = httpget('op');
	$bonus = min(5,floor($session['user']['dragonkills']/20)+1);	// das ist der maximal erlaubte Bonus für den Spieler, z.Z. 0-19 +1, 20-39 +2, 40-59 +3, 60-79 +4, ab 80 +5
	debug("Bonus = ".$bonus);
	//$bonus = -alternative Formel hier-
	$goldcost = get_module_setting("goldcost");// * $bonus;
	$gemcost = get_module_setting("gemcost");
	$alleitems = array(
		1=>array(
			"bogen"=>"Kurzbogen +1",
			"klettern"=>"klettern +1",
			"kochen"=>"kochen +1",
			"musik"=>"musik +1",
			"reiten"=>"reiten +1",
			"schleichen"=>"schleichen +1",
			"schwimmen"=>"schwimmen +1"
		),
		2=>array(
			"bogen"=>"Bogen +2",
			"klettern"=>"klettern +2",
			"kochen"=>"kochen +2",
			"musik"=>"musik +2",
			"reiten"=>"reiten +2",
			"schleichen"=>"schleichen +2",
			"schwimmen"=>"schwimmen +2"
		),
		3=>array(
			"bogen"=>"Langbogen +3",
			"klettern"=>"klettern +3",
			"kochen"=>"kochen +3",
			"musik"=>"musik +3",
			"reiten"=>"reiten +3",
			"schleichen"=>"schleichen +3",
			"schwimmen"=>"schwimmen +3"
		),
		4=>array(
			"bogen"=>"Komposit-Langbogen +4",
			"klettern"=>"klettern +4",
			"kochen"=>"kochen +4",
			"musik"=>"musik +4",
			"reiten"=>"reiten +4",
			"schleichen"=>"schleichen +4",
			"schwimmen"=>"schwimmen +4"
		),
		5=>array(
			"bogen"=>"`2Waldelfen`@-K`2om`@po`2sit`@-`7Langbogen `&+`^5",
			"klettern"=>"klettern +5",
			"kochen"=>"kochen +5",
			"musik"=>"musik +5",
			"reiten"=>"reiten +5",
			"schleichen"=>"schleichen +5",
			"schwimmen"=>"schwimmen +5"
		)
	);
	//debug($alleitems);
	$items = array("bogen"=>0,"klettern"=>0,"kochen"=>0,"musik"=>0,"reiten"=>0,"schleichen"=>0,"schwimmen"=>0);
	foreach ($items as $key => $val) {
		$items[$key] = get_module_pref($key);
	}
	debug("Fertitemhaendler Items am Mann = ");
	debug($items);
	
	page_header("Der sowieso Händler");
	
	if ($op=="") {
		output("Ganz seltener Händler aus fernen Landen, Spezialitäten von allen Völker dabei, natürlich haben die auch ihren Preis...");
		
		output_notl("`n`n<table border=0 cellpadding=2 cellspacing=1 align='center' bgcolor='#999999'>", true);
		rawoutput("<colgroup><col width=250><col width=180><col width=70></colgroup>");
		$a = translate_inline("`bName`b");
		$s = translate_inline("`bPreis`b");
		$ac = translate_inline("`bAktion`b");
		$buy = translate_inline("Kaufen");
		$sell = translate_inline("Verkaufen");
		rawoutput("<tr align='center' class='trhead'><td>");
		output_notl($a);
		rawoutput("</td><td>");
		output_notl($s);
		rawoutput("</td><td>");
		output_notl($ac);
		rawoutput("</td></tr>");
		for ($i=1;$i<=$bonus;$i++) {
			//debug("Test");
			//debug($alleitems[$i]);
			foreach ($alleitems[$i] as $art => $name) {
				//debug("Item Art = ".$items[$art]);
				if ($items[$art]<$i) {
					rawoutput("<tr align='center' class='".($i%2==1?"trlight":"trdark")."'><td>");	// für eine ordentliche abwechselnde Ausgabe müßte man erst ein "Ergebnisarray" erstellen und das dann einfach nur ausgeben
					output_notl("`&%s</td><td>`^%s `7Gold, `5%s `7Edelsteine</td><td>", $name, $goldcost*$i, $gemcost *$i, true);
					output_notl("<a href=\"".$from."op=buy&art=$art&key=".$i."\">[ $buy ]</a>", true);
					addnav("",$from."op=buy&art=$art&key=".$i);
					rawoutput("</td></tr>");
				}
			}
		}
		rawoutput("</table>");
		addnav("Verlassen");
		addnav("Zurück zum Platz der Völker", "runmodule.php?module=wettkampf");
	
	}elseif ($op=="buy") {
		$art = httpget('art');
		$key = httpget('key');
		$preis = $goldcost * $key;
		
		if ($preis<=$session['user']['gold']) {
			output("Herzlichen Glückwunsch zu diesem Kauf!`n`nDu bist nun stolzer Besitzer von %s.", $alleitems[$key][$art]);
			
			set_module_pref($art, $key);
			
			$session['user']['gold'] -= $preis;
			addnav("Mehr kaufen", $from);
			addnav("Verlassen");
			addnav("Zurück zum Platz der Völker", "runmodule.php?module=wettkampf");
		} else {
			output("Du hast nicht genug genug Gold dabei, willst du dir etwas anderes aussuchen?");
			addnav("Anderes aussuchen", $from);
			addnav("Verlassen");
			addnav("Zurück zum Platz der Völker", "runmodule.php?module=wettkampf");
		}
		
	}
	page_footer();
}
?>