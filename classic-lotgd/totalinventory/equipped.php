<?php
global $session;
$myname=$session['user']['name'];
//LET'S TURN ALL CATEGORIES OFF FIRST

//WEAPONS
	$ti_equippedcat_weapons=0;

//ARMOR
	$ti_equippedcat_armor=0;

//MISC
	$ti_equippedcat_misc=0;

//WORN
	$ti_equippedcat_worn=0;

modulehook ("ti_equipped");   

// STARTING CHECK FOR MODULES THAT ARE SUPPORTED BY DEFAULT

//BEGIN EQUIPPED DISPLAY

	//STARTING DISPLAY OF THE WEAPONS SUB CATEGORY
	$ti_equippedcat_weapons=1;
	if ($ti_equippedcat_weapons==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Weapons");
		rawoutput("</b></u></center></font>");
	}	

		//DISPLAYING THE CORE WEAPON
		rawoutput("<font color=#000000 size=1>");
		output("%s`n",$session['user']['weapon']);
		rawoutput("</font>");

		//DISPLAYING OTHER MODULES DISPLAY IN THE WEAPONS SUB CATEGORY
		if ($ti_equippedcat_weapons==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_equipped_weapons"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE WEAPONS SUB CATEGORY

	//STARTING DISPLAY OF THE ARMOR SUB CATEGORY
	$ti_equippedcat_armor=1;
	if ($ti_equippedcat_armor==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Armor");
		rawoutput("</b></u></center></font>");
	}	

		//DISPLAYING THE CORE ARMOR
		rawoutput("<font color=#000000 size=1>");
		output("%s`n",$session['user']['armor']);
		rawoutput("</font>");

		//DISPLAYING OTHER MODULES DISPLAY IN THE ARMOR SUB CATEGORY
		if ($ti_equippedcat_armor==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_equipped_armor"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE ARMOR SUB CATEGORY

	//STARTING DISPLAY OF THE MISC SUB CATEGORY
	if ($ti_equippedcat_misc==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Misc");
		rawoutput("</b></u></center></font>");
	}
		//DISPLAYING OTHER MODULES DISPLAY IN THE MISC SUB CATEGORY
		if ($ti_equippedcat_misc==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_equipped_misc"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE MISC SUB CATEGORY

	//STARTING DISPLAY OF THE WORN SUB CATEGORY
	if ($ti_equippedcat_worn==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Worn");
		rawoutput("</b></u></center></font>");
	}
		//DISPLAYING OTHER MODULES DISPLAY IN THE WORN SUB CATEGORY
		if ($ti_equippedcat_worn==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_equipped_worn"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE WORN SUB CATEGORY

	//DISPLAYING CUSTOM CATEGORIES AND DISPLAYS
	modulehook ("ti_equipped_cust");

//ENDING EQUIPPED  DISPLAY






?>