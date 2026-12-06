<?php
page_header("Der verzauberte See");
		output("`c`b`#Der verzauberte See`b`c`n`n");
		output("Du wanderst weiter die verschlungenen Pfade entlang und gelangst an einen kleinen See.");
		output("Das Sonnenlicht spiegelt sich auf den Wellen, die leise an den kleinen Sandstrand vor die plätschern.");
		output("Schattenspendende Weiden säumen sein Ufer, durch deren Blätter die Sonne malerische Schatten wirft.");
		output("Du wirst von einer inneren Ruhe erfasst, als du die Schönheit deiner Umgebung wahrnimmst.`n`n");
		output("`3Eine der Feen, die hier umherschwirren, erinnert dich daran, dass der See ein Platz für Rollenspiel ist, und dass dieser Bereich vollständig auf charakterspezifische Kommentare beschränkt ist.`n`n");
		addcommentary();
		viewcommentary("see","Hier flüstern",20,"flüstert");
		addnav("Wandern");
		addnav("Zurück zum Garten","gardens.php");
?>