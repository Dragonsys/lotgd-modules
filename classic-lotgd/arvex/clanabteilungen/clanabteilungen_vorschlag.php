<?php
page_header("Vorschlagzimmer");
			output("`c`b`QVorschlagzimmer`b`c`n`n");
			output("`7Du tritts durch eine, selbst für Zwerge, wirklich kleine Tür in einen noch kleiner wirkenden Raum.");
			output("Erstaunt darüber, dass selbst in diesem Raum noch ein kleiner wackliger Tisch untergebracht wurde schaust du dich weiter um.");
			output("Überall in diesem Raum liegen leere und beschriebene Zettel herum, sei es auf dem Boden, an der Wand, hinter der Tür oder auf dem Tisch.");
			output("Erst jetzt bemerkst du ein sehr kunstvolles und edel verziertes Schild über dem Tisch:`n`n");
			output("`QWillkommen im Vorschlagzimmer`n`n`7");
			output("Darunter befindet sich ein, wahrscheinlich damit es nicht verloren geht, sorgfältig eingerahmtes Pergament.");
			output("Es ist für dich etwas schwierig die Schrift zu entziffern, da es sich um eine längst nicht mehr gesprochene Sprache handelt.");
			output("Schlußendlich hast du einen Teil davon entziffern können und reimst dir daraus folgenden Inhalt zusammen:`n`n");
			output("`QHier kannst du Vorschläge hinterlassen`n");
			output("Nimm dir einen Zettel und hinterlasse deinen Vorschlag`n");
			output("Sei dir bewußt darüber, dass dein Vorschlag überlesen werden kann`n");
			output("Sei dir bewußt darüber, dass dein Vorschlag bewußt ignoriert werden kann`n");
			output("Gezeichnet: `4Die ehrwürdige Clanführung`7`n`n");
			output("Nun liegt es ganz an dir, ob du den Mumm hast einen Vorschlag hier zu hinterlassen, obwohl dieser ignoriert werden könnte.`n`n`n");
			output("`@Bereits eingereichte Vorschläge:`n");
			
			require_once("lib/commentary.php");
			addcommentary();
                	viewcommentary ("Clan - Vorschlag", "Vorschläge", 15, "sagt");
                	if ($session['user']['clanrank'] >= CLAN_MEMBER){
				addnav("Abteilungen");
				addnav("Vorschlagzimmer", "runmodule.php?module=clanabteilungen&op=vorschlag");
				addnav("Gewölbekeller", "runmodule.php?module=clanabteilungen&op=gewoelbe");
				addnav("Zurück zum Clan","clan.php");
			}
			page_footer();
?>