<?php

//Idee und Umsetzung    
//Morpheus aka Apollon  
//fuer lotgd.at       
//Umsetzung fuer 1.0.X BansheeElhayn
//Mail to Morpheus@magic.ms or Apollon@magic.ms or Agent.Herby@web.de

function wolkeninsel_getmoduleinfo() {
	$info = array(
		"name"=>"Die Wolkeninsel",
		"version"=>"1.0",
		"author"=>"Apollon und BansheeElhayn",
		"category"=>"Burg",
		"download"=>"http://dragonprime.net/users/Apollon/",
		"requires"=>array(
		"burg"=>"1.2 by Apollon",
		),
	);
	return $info;
}

function wolkeninsel_install() {
		output("Die Wolkeninsel wird installiert.");
		module_addhook("burg");
		module_addhook("burg_beschreibung");
		module_addhook("moderate");
		return true;
}

function wolkeninsel_uninstall() {
	output("Die Wolkeninsel wird deinstalliert.");
	return true;
}

function wolkeninsel_dohook($hookname, $args) {
	global $session;
	switch($hookname) {
		
		case ("burg"):
		addnav("In den Burggarten","runmodule.php?module=wolkeninsel");
		break;
		
		case ("burg_beschreibung"):
		output("`nEin kleiner, unbefestigter Weg fuehrt vom Burghof in den Burggarten, der scheinbar sehr liebevoll angelegt wurde.");
		output("Die Wege sind von bluehenden Blumenfeldern und sorgsam zugeschnittenen Baeumchen eingefasst und am Ende des Hauptweges liegt ein kristallklarer Teich mit einem Steg, der in dessen Mitte zu fuehren scheint, die Du aber, wegen des auf dem Teich liegenden Nebels, nicht erkennen kannst.`n");
		break;

		case "moderate":
		$args['wolkeninsel'] = translate_inline("Wolkeninsel");
		break;
		
	}
	return $args;
}

function wolkeninsel_run() {
	global $session;
	$op=httpget('op');
	require_once "common.php";
	require_once("lib/commentary.php"); 

	page_header("Der Burggarten");
        output("`c`b`@Der Burggarten`b`c`n");
	if ($op=="") {
        output("`@Du gehst am Ufer des Teiches entlang bis zu einem kleinen, schmalen Steg, der zu einer Insel im Teich fuehrt, die staendig im Nebel liegt und deshalb vom Ufer nicht gesehen werden kann.");
        output("Vorsichtig gehst Du, Schritt fuer Schritt, ueber den Steg bis hin zur Insel, auf der ein voellig anders Wetter zu herrschen scheint als in der uebrigen Welt und sich nie aendert.");
        output("Der Himmel ueber Dir ist klar und blau, die Sonne scheint");
	switch(e_rand(1,10)) {
		
		case 1:
		output("und die Voegel singen froehlich ihre Lieder, waehrend kleine `^Feen `@lustig dazu tanzen.`n`n");
		break;
		
		case 2:
		output("und Du gehst ueber dieses wundervolle Fleckchen Erde, jeden Schritt geniessend, zum `&Pavillon`@.`n`n");
		$session['user']['charm']+=1;//Eine heimliche Belohnung fuer RPler
		break;
		
		case 3:
		output("und ein `4Eichhoernchen `@kreuzt Deinen Weg, sieht Dich verschmitzt an und laeuft lustig quiekend zum naechsten Baum.`n`n");
		break;
		
		case 4:
		output("und 2 `&Schwaene `@watscheln verliebt ueber die Wiese bis zum Teich, in dem sie schliesslich gemeinsam davon schwimmen.`n`n");
		break;
		
		case 5:
		output("und eine `6Entenmutter `@fuehrt ihre Jungen, quer ueber die Wiese, zu ihrer ersten Schwimmstunde zum Teich.`n`n");
		break;
		
		case 6:
		output("und die Luft ist klar und warm, wie an einem schoenen `6Sommertag`@.`n`n");
		break;
		
		case 7:
		output("und Dein `\$Herz `@beginnt hoeher zu schlagen bei diesem wundervollen, traumhaft schoenen Anblick.`n`n");
		$session['user']['charm']+=1;//Eine heimliche Belohnung fuer RPler
		break;
		
		case 8:
		output("und Du fuehlst Dich, als ob Du soeben hier `6neu geboren`@ worden waerst im Paradies.`n`n");
		break;
		
		case 9:
		output("und Du glaubst, auf der Insel der `^Goetter`@ zu sein, so wunderschoen und ruhig wie dieser Ort ist.`n`n");
		$session['user']['hitpoints']*=1.01;//Eine heimliche Belohnung fuer RPler
		break;
		
		case 10:
		output("und Du fuehlst Dich `6seelig `@und zufrieden, diesen wundervollen Ort gefunden zu haben.`n`n");
		break;
		
		}
	addnav("Wandern");
	addnav("Weiter","runmodule.php?module=wolkeninsel&op=insel");
	}
	
	else if ($op=="insel") {
		page_header("Die Wolkeninsel");
		output("`c`b`@Die Wolkeninsel`b`c`n");
        output("In der Mitte der Insel steht ein kleiner Pavillon, umringt von Baeumen auf einer Wiese, durch die ein sanfter Wind weht und Geschichten erzaehlt von der Liebe.");
        output("Am Ufer ist ein Strand aus feinem, weissem Sand der zum Baden einlaedt. Der Boden unter Dir scheint so sanft und weich, dass Du glaubst, auf Wolken zu wandeln.`n");
        output("ueberall bluehen Blumen in den schoensten Farben und ein kleines Rinnsal bahnt sich, lustig plaetschernd, seinen Weg zum See, waehrend Du hier und da kleine Feen sehen kannst, die sich im lustigen Tanze in der Luft bewegen.");
        output("In der Ferne kannst Du 2 Einhoerner erkennen, die friedlich nebeneinander grasen, waehrend ihr Junges lustige Kapriolen macht.`n`n");
        output("`2Eine der Feen, die hier umherschwirren, erinnert dich daran, dass der Ort ein Platz fuer Rollenspiel ist, und dass dieser Bereich vollstaendig auf charakterspezifische Kommentare beschraenkt ist.`n`n");
        addcommentary();
        viewcommentary("wolkeninsel","Hier fluestern",20,"fluestert");
        addnav("Wandern");
        addnav("Zurueck zum Burghof","runmodule.php?module=burg");
        page_footer();
	}
page_footer();

}
?>