<?php
page_header("Schatzkammer");
		output("`c`b %s `QSchatzkammer`b`c`n`n", $session['user']['name']);
		
		if ($neudukaten < $schatzgröße) {
			output("`7Du öffnest eine deiner Schatztruhen mit dem rostigen alten Schlüssel.`n");
			output("In deine Schatztruhe deponierst du `6%s Dukaten`7.`n", $dukaten);
			output("Insgesamt hast du in deinen Schatztruhen jetzt `6%s Dukaten`7 zusammengespart.", $neudukaten);
			output("Einen kleinen Moment lang vergißt du alles um dich herum und fragst dich ob das wirklich richtig war.`n`n");
			output("Du schließt deine Schatztruhe wieder sorgfältig ab, und wirfst noch einen letzten Blick auf die daneben stehenden Truhen.");
			output("Dann öffnest du die schwere antike Eichentüre, auf der mittig ein goldenes Schild mit der Beschriftung `QAusgang`7 angebracht ist.");
			output("Zügig durchquerst du den Raum mit dem Steinpodest und begibst dich wieder durch die antiken Gewölbekeller in Richtung Clan Hallen.");
		
			addnav("Zurück zum Clan","clan.php");
		}
		if ($neudukaten >= $schatzgröße) {
			output("`7Du öffnest eine deiner Schatztruhen mit dem rostigen alten Schlüssel.`n");
			output("In deine Schatztruhe deponierst du `6%s Dukaten`7.`n`n", $dukaten);
			output("`2\"GLÜCKWUNSCH %s\"`7, schreit dich wie aus dem Nichts der Schatzmeister `2%s`7 dich an.", $session['user']['name'], $schatzmeister);
			output("Unwillkürlich zuckst du zusammen und überlegst dir einen kleinen Moment lang, ob du den vorlauten Zwerg erschlagen solltest...");
			output("Doch dann spricht der Zwerg `2\"Dein Vermögen gleicht dem, was die alten ehrwürdigen Zwerge zu schätzen gewußt hätten\"`7.");
			output("`2\"Du hast dir eine Belohnung redlich verdient\"`7, spricht er und macht einen großen Schritt auf dich zu.`n`n");
			output("`QEr zwinkert dir kurz zu, und im nächsten Moment fühlst du dich `@STÄRKER`Q.`n");
			output("`7Wie von Magie geleitet gehst du zurück zum Clan.");
			if ($session['user']['level'] > 1) {
				require_once("lib/battle-skills.php");
				$session['user']['attack']++;
				$session['user']['defense']++; 
			}
			set_module_pref('schatzmenge', 0);
			set_module_pref('sparungen', get_module_pref('sparungen')+1);
			set_module_pref('bonus', 0);
		
			addnav("Zurück zum Clan","clan.php");
		}
		page_footer();
?>