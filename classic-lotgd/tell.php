<?php
/*

Modul: tell.php

Aufgefriemelt von der ollen Helpdeskschlampe Landfloh. 

Version-Infos:
 	V0.1 - Erster Versuchsballon
 	V0.2 - Korrigierte Version, Gold sollte nicht mehr auf null gesetzt werden.
 		   >if Schleife um ein "=" ergänzt, mit 1 "=" wäre es eine zuweisung, weshalb Gold auf 0 gesetzt wurde.
 		   >zuweisung "+=" bei Goldverteilung geändert auf $session['user']['gold']=$session + round($session['user']['level']*30
 		   >Zeilenumbrüche nach event eingeführt. Darstellung sollte jetzt korrekt sein.
 	V1.0 - Bugs sind beseitigt. 
 	
 		   
In hingebungsvoller Andacht, für's Schweizervolke :-))
 	
 	*/


function tell_getmoduleinfo(){
	$info = array(
		"name"=>"Mieser kleiner Heckenschütze",
		"author"=>"`)Landfloh",
		"version"=>"1.0",
		"category"=>"Forest Specials",
		"download"=>"hier gibts nix zu downloaden",
	);
	return $info;
}

function tell_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}
function tell_uninstall(){
	return true;
}

function tell_runevent($type){
	global $session;
	require_once("lib/http.php");
	require_once('lib/e_rand.php');
	$op = httpget('op');

	$session['user']['specialinc'] = "module:tell";
	$from = "forest.php?";

	page_header("Mieser kleiner Heckenschütze");

	switch ($op) {
		case "":
		output("<embed src=\"media/win.mid\" width=10 height=10 autostart=true loop=false hidden=true volume=100>",true);
		output("`cMieser kleiner Heckenschütze`c`n`n");
		output("`#Du spazierst so gemütlich durch den Wald, denkst nichts böseres als du sonst tust, 
		und fühlst dich richtig wohl, so inmitten dieser abartigen Kreaturen, die dir ab und zu über'n Weg laufen.");
		output("Du siehst eine kleine hohle Gasse, mit Vertiefungen auf der Seite, die wohl von Karrenrädern stammen müssen.`n");
		output("Irgendwie erinnert dich das an eine Geschichte.... aber sie fällt dir leider nicht ein. Doch deine Neugier
		ist geweckt.");
		output("Einerseits hättest du jetzt noch Bock auf ein paar Gegner, um diese niederzumetzeln, andererseits... 
		diese verdammte Gasse lässt dich nicht los, irgendwie muss das untersucht werden...`n`n");
		output("`&`nWillst durch die hohle Gasse gehen oder weiter nach Kreaturen Ausschau halten?");
		addnav("Hohle Gasse");

		addnav("Au ja!", $from."op=gasse");
		addnav("Och nööö...", $from."op=nichts");
		break;
	}
	
	
	
	if ($op=="gasse"){
		switch(e_rand(1,10)){
			case 1:
			case 2: 
        	case 3:
        	case 4:
        	case 5:
			output("`c`b`#Durch diese hohle Gasse wirst du gehen...`b`c`n`n");
			output("`@`n`nDie Neugier ist stärker, und du befindest dich schon auf halbem Wege durch die hohle Gasse.`n
			Die Vögel zwitschern, vertraute Waldgeräusche lassen dich abschweifen, in vergangenen Tagen schwelgen. ");
			output("`n`nPlötzlich bemerkst du ein Geräusch. Es hört sich wie ein Flirren an, da muss irgendwoher etwas schnelles 
			unterwegs sein.`n");
			output("Du spürst einen Schmerz in der Bauchgegend. Wie du herunterschaust, steckt da ein kleiner Pfeil einer Armbrust.`n
			Im Gebüsche raschelt's ein blödes Gekicher ist zu hören, und eilige Schritte entfernen sich.`n`n");
			output("`n`nDu machst dir gar keine Mühe, diesen miesen Heckenschützen zu verfolgen, 
			`n es ist klar wer das war: Der kleine, unterbelichtete Wilhelm Tell, der seit seiner Begegnung mit einem gewissen Gessler
			`ndie Wälder unsicher macht. Scheinbar ist er irgendwie hängen geblieben der arme...`n`n");
			
			//Falls Spieler nur noch 1 Lebenspunkt hat (also fast tot ist)
			
			if ($session['user']['hitpoints']==1) {
				output("`6Die Wunde brennt. Doch hat er dich nicht wirklich tief erwischt, gottseidank. Du gehst zurück in den 
				dir bekannten Wald. Den Tell wirst du irgendwann mal dann zur Rede stellen.. oder gleich die Schlucht hinunter werfen.`n`n`n");
				$session['user']['hitpoints']=1;
				$session['user']['specialinc']="";
			}
			
			
			//Falls spieler mehr als 1 Lebenspunkt hat.(also noch welche verlieren kann);-))
			
			else {
			output("`2Der Pfeil trifft dich mitten in die Brust. Blut spritzt aus der Wunde, wie du den Pfeil rausziehst, und es tut höllisch weh.`n");
			output("`nDer Schmerz ist fast unerträglich... du `4verlierst `2fast alle Lebenspunkte.`n`n`n");
			$session['user']['hitpoints']=1;
			$session['user']['specialinc']="";
			}
			
			break;
			case 6:
			case 7:
			case 8:
			case 9:
			output("`c`b`#Du gehst durch die hohle Gasse`b`c`n`n");
			output("`@Gegner scheinen hier keine zu sein. Aber da war mal ein Kampf. Zumindest findest du einen abgebrochenen,
			blutverschmierten Pfeil am Boden, es ist ein Pfeil einer Armbrust, wie ihn Wilhelm Tell verwendet, wenn er wieder mal");
			output(" feige hinter einem Gebüsch lauert, bis sich ein geeignetes Opfer findet, für einen Heckenschuss.`n`n");
			
			//Falls Spieler kein Gold hat
			if ($session['user']['gold']==0) {
				output("`2Tell war sogar zu blöde, den Goldbeutel zu entdecken, den sein Opfer fallen lassen hat. Du 
				findest ganze `4%s `2Goldstückchen.`n`n`n",round($session['user']['level']*30));
				$session['user']['gold']= $session['user']['gold']+round($session['user']['level']*30);
				$session['user']['specialinc']="";
			}
			
			//Falls Spieler Gold hat
			else {
			output("`2Tell war sogar zu blöde, den Goldbeutel zu entdecken, den sein Opfer fallen lassen hat. Du
			findest `4%s `2Goldstückchen.`n`n`n",round($session['user']['gold']*0.15));
			$session['user']['gold']=$session['user']['gold']+round($session['user']['gold']*1.15);
			$session['user']['specialinc']="";
			}
			break;
			case 10:
			output("`c`b`#Du gehst durch die Gasse`b`c`n`n");
			output("`@Hier scheint lange niemand mehr gewesen zu sein, früher war das ein wichtiger Handelsweg. Vor dir am Boden
			siehst du etwas zwischen den Blättern hervorglitzern.`n`n");
			output("`2Du findest `4einen `2Edelstein.`n`n`n");
			$session['user']['gems']++;
			$session['user']['specialinc']="";
			break;
			}
		}
	if ($op=="nichts"){
		output("`n`&Du hast jetzt echt keinen Bock darauf, irgendwelche hohlen Gassen zu untersuchen, ausserdem könnte dort
		der durchgeknallte Wilhelm Tell auflauern. Dir ist, als habe sowas letzthin jemand erzählt, und du machst dich vom Acker.`n`n`n");
		$session['user']['specialinc']="";
	}
	return $args;
}
	
function tell_run(){
}

?>
