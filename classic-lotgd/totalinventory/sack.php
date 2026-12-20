<?php
global $session;
$myname=$session['user']['name'];
//LET'S TURN ALL CATEGORIES OFF FIRST

//BUILDING MATERIALS
	$ti_sackcat_buildingmaterials=0;

//VILLAGE TRADER ITEMS
	$ti_sackcat_villagetrader=0;

//SOUVENIRS
	$ti_sackcat_souvenirs=0;

//MISC
	$ti_sackcat_misc=0;

modulehook ("ti_sack"); 

//STARTING CHECK FOR MODULES THAT ARE SUPPORTED BY DEFAULT

	//BEGIN CHECK AND DISPLAY FOR LUMBERYARD BY DAVES
	if (is_module_installed("lumberyard")) {
		$allprefs=unserialize(get_module_pref('allprefs','lumberyard'));
		$squares=$allprefs['squares'];
		if ($squares >= '1') { 
			$ti_sackcat_buildingmaterials=1;
			$lumber=1;
		}
	}

	//BEGIN CHECK AND DISPLAY FOR QUARRY BY DAVES
	if (is_module_installed("quarry")) {
		$allprefs=unserialize(get_module_pref('allprefs','quarry'));
		$blocks=$allprefs['blocks'];
		if ($blocks >= '1') { 
			$ti_sackcat_buildingmaterials=1;
			$stone=1;
		}
	}

	//BEGIN CHECK AND DISPLAY FOR METALMINE BY DAVES
	if (is_module_installed("metalmine")) {
		$allprefs=unserialize(get_module_pref('allprefs','metalmine'));
		$metal1=$allprefs['metal1'];
		$metal2=$allprefs['metal2'];
		$metal3=$allprefs['metal3'];
		if ($squares>=1 or $blocks>=1 or $metal1>=1 or $metal2>=1 or $metal3>=1) {
			$ti_sackcat_buildingmaterials=1;
			$metal=1;
		}
	}

	//BEGIN CHECK AND DISPLAY FOR TRADING MODIFICATIONS BY LONNYL, MODIFICATION BY DAVES
	if (is_module_installed("trading")) { 
		$allprefs=unserialize(get_module_pref('allprefs','trading'));
		$wool=$allprefs['wool'];
		if ($wool=="") $wool=0;
		$cloth=$allprefs['cloth'];
		if ($cloth=="") $cloth=0;	
		$leather=$allprefs['leather'];
		if ($leather=="") $leather=0;
		if ($wool >= '1' or $cloth >= '1' or $leather >= '1') {
			$ti_sackcat_villagetrader=1;
			$villagetrader=1;
		}
	}

	//BEGIN CHECK AND DISPLAY FOR BEAR HOF BY DAVES
	if (is_module_installed("bearhof")) { 
		$bearkills = get_module_pref("bearkills","bearhof");
		if ($bearkills >=1) {
			$ti_sackcat_souveniers=1;
			$bear=1;
		}
	}			

//STARTING SACK  DISPLAY

	//STARTING DISPLAY OF THE BUILDING MATERIALS SUB CATEGORY
	if ($ti_sackcat_buildingmaterials==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Building Materials");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING WOOD FOR LUMBERYARD BY DAVES
		if ($lumber==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Wood - %s %s`n",$squares,translate_inline($squares>1?"squares":"square"));
			rawoutput("</font>");
		}

		//DISPLAYING STONE FOR QUARRY BY DAVES
		if ($stone==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Stone - %s %s`n",$blocks,translate_inline($blocks>1?"blocks":"block"));
			rawoutput("</font>");
		}

		//DISPLAYING METAL FOR METAL MINE BY DAVES
		if ($metal==1) {
			rawoutput("<font color=#000000 size=1>");
			if ($metal1 >= '1') output("Iron Ore - %s %s`n",$metal1,translate_inline($metal1>1?"grams":"gram"));
			if ($metal2 >= '1') output("Copper - %s %s`n",$metal2,translate_inline($metal2>1?"grams":"gram"));
			if ($metal3 >= '1') output("Mithril - %s %s`n",$metal2,translate_inline($metal3>1?"grams":"gram"));
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE BUILDING MATERIALS SUB CATEGORY
		if ($ti_sackcat_buildingmaterials==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_sack_buildingmaterials"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE BUILDING MATERIALS SUB CATEGORY

	//STARTING DISPLAY OF THE VILLAGE TRADER ITEMS SUB CATEGORY
	if ($ti_sackcat_villagetrader==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Village Trader Items");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING ITEMS FROM THE TRADING MODULE
		if ($villagetrader==1) {
			rawoutput("<font color=#000000 size=1>");
			if ($wool != '0') output("Wool - %s`n",$wool);
			if ($cloth != '0') output("Cloth - %s`n",$cloth);
			if ($leather != '0') output("Leather - %s`n",$leather);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE VILLAGE TRADER ITEMS SUB CATEGORY
		if ($ti_sackcat_villagetrader==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_sack_villagetrader"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE VILLAGE TRADER ITEMS SUB CATEGORY

	//STARTING DISPLAY OF THE SOUVENIRS SUB CATEGORY
	if ($ti_sackcat_souvenirs==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Souvenirs");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING BEAR CLAWS FOR BEAR HOF BY DAVES
		if ($bear==1) {
			rawoutput("<font color=#000000 size=1>");
			if ($bearkills>0) output("Bear Claws - %s,$bearkills");
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE SOUVENIERS SUB CATEGORY
		if ($ti_sackcat_souvenirs==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_sack_souvenirs"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE SOUVENIRS SUB CATEGORY

	//STARTING DISPLAY OF THE MISC SUB CATEGORY
	if ($ti_sackcat_misc==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Misc");
		rawoutput("</b></u></center></font>");
	}
		//DISPLAYING OTHER MODULES DISPLAY IN THE MISC SUB CATEGORY
		if ($ti_sackcat_misc==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_sack_misc"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE MISC SUB CATEGORY		

	//DISPLAYING CUSTOM CATEGORIES AND DISPLAYS
	modulehook ("ti_sack_cust");

//ENDING SACK  DISPLAY
?>