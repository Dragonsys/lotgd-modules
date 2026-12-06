<?php
$vertiefung = get_module_pref("vertiefung");
		page_header("Gewölbekeller");
		output("`c`b`QGewölbekeller`b`c`n`n");
		output("`7Du steigst eine schmale, aus Stein gehauene, Treppe in den Gewölbekeller deines Clans herunter.");
		output("Am Fußende der Treppe stehst du in absoluter Schwärze, doch wie aus Gewohnheit tastet du an der linken Wand nach den dort hängenden Fackeln.");
		output("Du ziehst eine aus der Halterung und unmittelbar danach entzündet sie sich auf magische Weise.");
		output("Vor dir erstreckt sich nicht ein einfacher Gewölbekeller, sondern ein beinahe antikes Labyrinth.`n`n");
		output("Die Wände des Gewölbekellers sind in regelmäßigen Abständen mit Facken gespickt, die sich immer wenn du in Reichweite kommst selber entzünden und dir so den Weg ausleuchten.");
		output("Der Boden ist über Millenien hinweg mit Moos zugewachsen und bildet so einen natürlichen Teppich.");
		output("Die Wände sind nicht gänzlich mit Moos bewachsen und so kannst du noch die Struktur der altertümlichen von Hand gehauenen Quader erkennen.`n`n");
		output("Langsam, ganz langsam gehst du den dir bekannten Weg entlang.");
		output("`Q\"Was war das?\"`7denkst du dir, hast du da ein Geräusch gehört oder Spielen dir deine Sinne hier unten nur einen Streich?");
		output("Du beschleunigst deine Schritte etwas, bis du vor einer schweren massiven Holztüre stehst.`n`n");
		output("Deine Fackel verlischt in dem Moment, wo du die schwere Holztüre öffnest.");
		output("Der Raum in dem du dich jetzt befindest ist, im Gegensatz zu den vorherigen Gängen, sehr gut ausgeleuchtet und bietet dank seiner quadratischen Form, mehr Platz.");
		output("Mittem im Raum befindet sich ein kleines aus Stein gehauenes Podest, und genau gegenüber der Eingangstüre befindet sich eine rechteckige Vertiefung in der Wand.");
		
		addnav("Optionen");
		addnav("Aufs Podest steigen","runmodule.php?module=clanabteilungen&op=keller&act=podest");
		if ($vertiefung == 0) addnav("Vertiefung untersuchen","runmodule.php?module=clanabteilungen&op=keller&act=vertiefung");
		addnav("Zurück zum Clan","clan.php");
		page_footer();
?>