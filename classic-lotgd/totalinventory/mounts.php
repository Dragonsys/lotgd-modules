<?php
global $session;
$myname=$session['user']['name'];
//LET'S TURN ALL CATEGORIES OFF FIRST

//MOUNTS
	$ti_mountscat_mounts=0;

//PETS
	$ti_mountscat_pets=0;

//COMPANIONS
	$ti_mountscat_companions=0;

modulehook ("ti_mounts");  

// STARTING CHECK FOR MODULES THAT ARE SUPPORTED BY DEFAULT

	//CHECK FOR CORE MOUNTS
	$mount=$playermount['mountname'];
	if ($mount=="") {
		$ti_mountscat_mounts=0;
		}else{ 
			$ti_mountscat_mounts=1;
			$mymount=1;
	}
	
	//BEGIN CHECK AND DISPLAY FOR MINING PETS IN THE METALMINE BY DAVES
	if (is_module_installed("metalmine")) {
		$allprefs=unserialize(get_module_pref('allprefs','metalmine'));
		if ($allprefs['canary']!="") $canary=$allprefs['canary'];
		else $canary="None";
		if ($canary=="None") {
			$minepet=0;
			 }else{ 
				$minepet=1;
				$ti_mountscat_pets=1;
		}
	}		

//STARTING MOUNT/PETS/COMPANIONS  DISPLAY

	//STARTING DISPLAY OF THE MOUNTS SUB CATEGORY
	if ($ti_mountscat_mounts==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Mounts");
		rawoutput("</b></u></center></font>");
	}

		//BEGIN DISPLAY OF THE PLAYER'S MOUNT
		if ($mymount==1) {
			rawoutput("<font color=#000000 size=1>");
			output("%s`n",$mount);
			rawoutput("</font>");	
		}		

		//DISPLAYING OTHER MODULES DISPLAY IN THE MOUNTS SUB CATEGORY
		if ($ti_mountscat_mounts==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_mounts_mounts"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE MOUNTS SUB CATEGORY

	//STARTING DISPLAY OF THE PETS SUB CATEGORY
	if ($ti_mountscat_pets==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Pets");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING MINING PET FOR METALMINE BY DAVES
		if ($minepet==1) {
			rawoutput("<font color=#000000 size=1>");
			output("%s the Canary",$canary);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE PETS SUB CATEGORY
		if ($ti_mountscat_pets==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_mounts_pets"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE PETS SUB CATEGORY

	//STARTING DISPLAY OF THE COMPANIONS SUB CATEGORY
	if ($ti_mountscat_companions==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Companions");
		rawoutput("</b></u></center></font>");
	}
		//DISPLAYING OTHER MODULES DISPLAY IN THE COMPANIONS SUB CATEGORY
		if ($ti_mountscat_companions==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_mounts_companions"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE COMPANIONS SUB CATEGORY

	//DISPLAYING CUSTOM CATEGORIES AND DISPLAYS
	modulehook ("ti_mounts_cust");
	
//ENDING MOUNT/PETS/COMPANION  DISPLAY
?>