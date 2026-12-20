<?php

		output("<big><big>`c`4- - - Die Henkerstube - - -`c</big></big>`n`n",true);
		output("`3Du betrittst eine dunkle Kammer, die lediglich von Fackeln erhellt wird. Die kargen Wände des Raumes erstrahlen im diffusen Licht der tanzenden");
		output("`3Flammen der einzelnen Fackeln. Der Feuerschein wirft die Gegenstände der Raumeinrichtung in verzerrten Schatten an die Wände. Alles in Allem");
		output("`3ein recht ungemütlicher Platz um sich aufzuhalten.`n`n");
		if ($henkerkampf==0) {
		output("`3Doch, noch bevor Du ausgiebig darüber nachgedacht hast, ob Du den Raum nicht lieber schnell wieder verlassen solltest, spürst Du den");
		output("`3kalten Stahl einer großen Zweihänderaxt in Deinem Genick.");
		output("`3Du erstarrst vor Schreck und bist unfähig auch nur die Lippen zu einem Schrei zu formen. Hinter Dir hörst Du eine tiefe, rauhe Stimme:`n");
		if ($henkerbestohlen) {
			output("`6\"Ihr traut Euch wirklich in mein Quartier, nachdem Ihr mir bei Eurer feigen Flucht am Galgen letztens Gold gestohlen habt?\"`3,");
			output("donnert der Henker. Ungläubig, dass er sich noch an Dich erinnert, verziehst Du das Gesicht zu einem letzten Grinsen. Dann fällt die Axt");
			output("und schneidet Dich in zwei Hälften.`n`n");
			output("`4Du bist TOT.`nDu verlierst 5 Prozent Deiner Erfahrung und all Dein Gold.`n");
			output("Deine Seele macht einen Ausflug in die Unterwelt.`n`n");
			$session['user']['experience']*=0.95;	
			if ($bounty>0) {
				output("`4Dein einziger Vorteil liegt wohl darin, dass der Henker auch Dein Kopfgeld kassiert und Du Dich nunmehr weniger vor");
				output("`4Deinen Mitspielern zu fürchten brauchst.`n");
				addnews("`2%s `4wurde vom Henker am Galgen aufgeknüpft.`nDie `^%s Goldstücke Kopfgeld `4hat dieser natürlich auch kassiert.",$session['user']['name'],$bounty);
				$kopfgeldloeschen = "UPDATE ". db_prefix("bounty") ." SET status=1 WHERE target=".$session['user']['acctid'];
				db_query($kopfgeldloeschen);
			}
			if ($alignja){
				output("`4Außerdem wird dadurch Dein Ruf etwas geläutert und Du steigst in Deiner Gesinnung ein wenig.");
				set_module_pref("alignment",$align+2,"alignment");
			}
			$session['user']['alive']=false;
			$session['user']['hitpoints']=0;
			$session['user']['gold']=0;
			set_module_pref("henkerbestohlen",0);
			addnav("Neuigkeiten");
			addnav("Tägliche News","news.php");
		} else {
			output("`6\"Wer es wagt meine Räume zu betreten muss entweder besonders mutig oder besonders dumm sein. Freiwillig kommt nicht einmal das Vieh");
			output("`6zur Schlachtbank. Da Ihr jedoch nicht ausseht als wärt Ihr besonders dumm, gebe ich Euch eine Chance. Erklärt mir, was Euch zu mir führt!\"");
			output("`n`n`3Langsam spürst Du, wie Leben in Deine Glieder zurückkehrt und das, schon eingefroren geglaubte, Blut wieder in Deinen Adern zu fließen");
			output("`3beginnt. Dein Herz pocht wie wild und Du drehst Dich langsam, mit zitternden Knien um. Hinter Dir steht, mit der Axt in den Händen und");
			output("`3seiner Kapuze über dem Kopf, `4der Henker %s`3. Durch die Sehschlitze seiner Kapuze kannst Du seine Augen erkennen, doch scheinen die Pupillen",$henkername);
			output("`3schwarz wie Ebenholz und von der Größe eines Groschen zu sein. Alles in Allem ein stämmiger Kerl von gut und gerne 2 Metern Größe und 300 Pfund");
			output("`3Lebendgewicht. Den Urkunden an der Wand nach zu urteilen, hat er bereits in seinen früheren Jahren unzählige Male den `@grünen Drachen");
			output("`3bezwungen und wurde vor etlichen Jahren von seinem Lehnsherrn %s für seine 1000. Hinrichtung geehrt. Ein übler Typ also, mit dem Du Dich besser",$lehnsherr);
			output("`3nicht anlegen solltest.`n`n");
			output("`2Du überlegst Dir, was Du nun anfangen sollst.");
			addnav("Auswahl");
			addnav("Kopfgeld abzahlen","runmodule.php?module=henkerstube&op=kopfgeld");
			addnav("Rasse wechseln","runmodule.php?module=henkerstube&op=rasse");
			if (is_module_active("battlearena")) addnav("Arenapunkte einsetzen","runmodule.php?module=henkerstube&op=arena");
			addnav("Sonstiges");
			addnav("Einfach gehen","runmodule.php?module=henkerstube&op=gehen");
			addnav("Ziehe Deine Waffe","runmodule.php?module=henkerstube&op=waffe");
		}
		} else {
			output("`4Da Du, nachdem Du den Henker für heute außer Gefecht gesetzt hast, hier nichts mehr zu erwarten hast, gehst Du gelangweilt zum Richtplatz zurück.");
			addnav("Zurück");
			addnav("`4Zurück zum Richtplatz`0","runmodule.php?module=richtplatz");
		}
		
?>