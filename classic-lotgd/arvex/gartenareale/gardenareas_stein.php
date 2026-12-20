<?php
page_header("Steingarten der Wünsche");
		output("`c`b`^Steingarten der Wünsche`b`c`n`n");
		output("Durch ein kleines Waldstück gelangst du in den Steingarten.");
		output("Auf einer kleinen Anhöhe, sind aus Granitfelsen viele kleine und große Becken gefertigt worden, durch die das Wasser sanft hinunter plätschert.");
		output("Zwischen den Felsen wachsen seltene Blumen und ganz oben auf der Anhöhe steht ein kleiner Pavillon, der vor Wind und Wetter schützt.");
		output("Die friedliche Stimmung hier, lässt dich all deine Sorgen vergessen.`n`n");
		output("`6Eine der Feen, die hier umherschwirren, erinnert dich daran, dass der See ein Platz für Rollenspiel ist, und dass dieser Bereich vollständig auf charakterspezifische Kommentare beschränkt ist.`n`n");
		addcommentary();
		viewcommentary("stein","Hier flüstern",20,"flüstert");
		addnav("Wandern");
		addnav("Zurück zum Garten","gardens.php");
?>