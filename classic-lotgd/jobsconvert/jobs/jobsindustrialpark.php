<?php
	page_header("Industrial Park");
	output("`c`b`&The Industrial Park`c`n`b");
	output("You find yourself standing in the nexus of busy workers.  You see many types of buildings; each with their own benefit to the community.");
	output("`n`nVillagers new to the area seem to be entering the 'Job Services' building. Other villagers are leaving the Industrial Market carrying all different types of goods that they recently purchased.");
	output("`n`nYou see other villagers rushing to their jobs at the Farm, the Mill, the Textile Mill, the Brewery, the Foundry, and the Wood Shop.");
	output("`n`nWhat will you do today?");
	addnav("The Market");
	addnav("Industrial Market","runmodule.php?module=jobs&place=market");
	addnav("Human Resources Department");
	addnav("Job Services","runmodule.php?module=jobs&place=jobservice");
	addnav("Jobs");
	addnav("Farm","runmodule.php?module=jobs&place=farm");
	addnav("Mill","runmodule.php?module=jobs&place=mill");
	addnav("Textile Mill","runmodule.php?module=jobs&place=textile");
	addnav("Brewery","runmodule.php?module=jobs&place=brewery");
	addnav("Foundry","runmodule.php?module=jobs&place=foundry");
	addnav("Wood Shop","runmodule.php?module=jobs&place=wood");
	addnav("Other");
	villagenav();
	page_footer();
?>