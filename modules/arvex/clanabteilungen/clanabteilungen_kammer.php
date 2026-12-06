<?php
page_header("Schatzkammer");
		output("`c`b %s `QSchatzkammer`b`c`n`n", $session['user']['name']);
		output("`7Mit dem rostigen Schlüssel öffnest du wiederwartend ohne Probleme die schwere Eichentür und tritts in den dahinter liegenden Raum ein.");
		output("Die Wände sind mit erdfarbenen Vorhängen verkleidet und geben dem Raum eine warme Atmosphäre.");
		output("Von der Decke hängt ein gewaltiger Leuchter herunter in dem gut an die Hundert Kerzen brennen.`n`n");
		output("Auf dem Boden, entlang der Wände stehen mehrere massive aus Adamit bestehende Schatztruhen");
		output("Insgesamt hast du in deinen Schatztruhen schon `6%s Dukaten`7 zusammengespart.", $schatzmenge);
		output("Vielleicht, denkst du dir, schaffst du es eines Tages insgesamt `6%s Dukaten`7 zusammen zu tragen um vom Schatzmeister die Belohnung zu erhalten.`n`n", $schatzgröße);
		output("Du schaust dir einige Zeit deine Reichtümer an und entsinnst dich, weswegen du eigentlich hier herkamst.");
		output("Dessen bewußt, dass deine Reichtümer diesen Raum nie wieder verlassen werden, kannst du nur die Dukaten die du bei dir trägst in den Schatztruhen deponieren.");
		
		addnav("Optionen");
		addnav("Dukaten deponieren", "runmodule.php?module=clanabteilungen&op=keller&act=deponieren");
		addnav("Raum verlassen", "runmodule.php?module=clanabteilungen&op=keller&act=verlassen");
		page_footer();
?>