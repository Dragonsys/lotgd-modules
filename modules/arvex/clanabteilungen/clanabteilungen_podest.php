<?php
page_header("Steinpodest");
		output("`c`b`QSteinpodest`b`c`n`n");
		output("Du steigst auf das Podest aus Stein, die Fackeln flammen auf und blenden leicht.");
		output("Ein Zwerg schreitet in der Vertiefung gegenüber durch die massive Wand hindurch, und kommt auf dich zu.");
		output("Er bleibt genau auf der Hälfte zwischen dir und der Vertiefung stehen.`n`n");
		output("`2\"Hi-ho %s, willkommen im Gewölbekeller.\"`7, so begrüßt dich der Schatzmeister `2%s`7.",($session['user']['name']), $schatzmeister);
		output("`2\"Ich bin der Schatzmeister und verwalte deine Dukaten auf eine besondere Art und Weise\"`7, erklärt er dir.");
		output("`2\"Du sparst hier für die Ewigkeit ...\"`7, kichert, und macht eine künstlerische Atempause.");
		output("`2\" ... lange ... sehr lange kannst du hier sparen\"`7, erklärt er dir und überreicht ein Pergament an dich.`n`n");
		output("Auf dem Pergament steht in goldenen Lettern:`n");
		output("`6Heiliger und Magischer Ort, verwaltet vom Schatzmeister `2%s`6.`n", $schatzmeister);
		output("Dieser Ort wurde von den ältesten Zwergen vor Urzeiten erschaffen.`n");
		output("Mehre dein Vermögen, vergrößere deine Besitztümer, und der Schatzmeister `2%s`6 wird dich Belohnen.`n", $schatzmeister);
		output("Spare hier ein Vermögen von `^%s`6 an!`n`n", $schatzgröße);
		output("`7Du rollst das Pergament wieder zusammen und überlegst wie du dich entscheiden sollst.");
		
		addnav("Optionen");
		addnav("Dukaten anhäufen", "runmodule.php?module=clanabteilungen&op=keller&act=dukaten");
		if ($vertiefung == 0) addnav("Vertiefung untersuchen", "runmodule.php?module=clanabteilungen&op=keller&act=vertiefung");
		addnav("Zurück zum Clan","clan.php");
		page_footer();
?>