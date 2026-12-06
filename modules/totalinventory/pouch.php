<?php
global $session;
$myname=$session['user']['name'];
//LET'S TURN ALL CATEGORIES OFF FIRST

//CURRENCY
	$ti_pouchcat_currency=0;

//HEALING HERBS
	$ti_pouchcat_healingherbs=0;

//LEGAL DOCUMENTS
	$ti_pouchcat_legal=0;

//JEWELRY
	$ti_pouchcat_jewelry=0;

//RUNES
	$ti_pouchcat_runes=0;

//MISC
	$ti_pouchcat_misc=0;

modulehook ("ti_pouch");   

// STARTING CHECK FOR MODULES THAT ARE SUPPORTED BY DEFAULT

	//BEGIN CHECK FOR APOTHECARY/CLINIC BY SHADOWRAVEN
	if (is_module_installed("clinic")) {
		$amount1 = get_module_pref("amount1","clinic");
 		$amount2 = get_module_pref("amount2","clinic");
		$amount3 = get_module_pref("amount3","clinic");
        		$amount4 = get_module_pref("amount4","clinic");
		$amount5 = get_module_pref("amount5","clinic");
        		$amount6 = get_module_pref("amount6","clinic");
        		$amount7 = get_module_pref("amount7","clinic");
		$amount8 = get_module_pref("amount8","clinic");
        		$amount9 = get_module_pref("amount9","clinic");
        		$amount10 = get_module_pref("amount10","clinic");
		$amount11 = get_module_pref("amount11","clinic");
        		$amount12 = get_module_pref("amount12","clinic");
        		$amount13 = get_module_pref("amount13","clinic");
		$amount14 = get_module_pref("amount14","clinic");
        		$amount15 = get_module_pref("amount15","clinic");
        		$amount16 = get_module_pref("amount16","clinic");
		$name1 = "Angelica stems";
        		$name2 = "Arrowleaf clover";
        		$name3 = "Mandrake root";
	        	$name4 = "Mugwort";
        		$name5 = "Ragwort";
        		$name6 = "Patchouli";
	        	$name7 = "Nux oil";
        		$name8 = "Comfrey root";
        		$name9 = "Castor root";
	        	$name10 = "Charcoal";
        		$name11 = "Burdock Root";
        		$name12 = "Blood root";
	        	$name13 = "Anise seeds";
        		$name14 = "Balm of Gilead";
        		$name15 = "Lavender";
	        	$name16 = "Bat guano";
		if ($amount1>=1 or $amount2>=1 or $amount3>=1 or $amount4>=1 or $amount5>=1 or $amount6>=1 or $amount7>=1 or $amount8>=1 or $amount9>=1 or $amount10>=1 or $amount11>=1 or $amount12>=1 or $amount13>=1 or $amount14>=1 or $amount15>=1 or $amount16>=1) {
				$clinic=1;
				$ti_pouchcat_healingherbs=1;
			}
	}

	//BEGIN CHECK FOR CORE GOLD AND GEMS
	if ($session['user']['gold']>=1) {
		$goldpouch=1;
		$ti_pouchcat_currency=1;
	}
	if ($session['user']['gems']>=1) {
		$gemspouch=1;
		$ti_pouchchat_currency=1;
	}

	//BEGIN CHECK FOR GOLD AND GEMS IN BANK
	if ($session['user']['goldinbank']>=1) {
		$goldbank=1;
		$ti_pouchcat_legal=1;
	}
	if (is_module_installed("bankmod")) {
		$bankgems=get_module_pref("gemsinbank","bankmod");
		if ($bankgems>=1) { 
			$gembank=1;
			$ti_pouchcat_legal=1;
		}
	}

	//BEGIN CHECK AND DISPLAY FOR OCEAN QUEST BY DAVES
	if (is_module_installed("oceanquest")) {
		$allprefs=unserialize(get_module_pref('allprefs',"oceanquest"));
		//The Decree
		if ($allprefs['notray']==1 or $allprefs['healed']==1 or $allprefs['piece1']==1 or $allprefs['piece2']==1 or $allprefs['piece3']==1 or $allprefs['piece4']==1) {
			$ti_pouchcat_legal=1;
			$decree=1;
		}
		//Pilinorian Pass
		if ($allprefs['pass']==1||$allprefs['pass']==2 and $allprefs['freed']==0) {
			$ti_pouchcat_legal=1;
			$pass=1;
		}
		//Copper Ring
		if ($allprefs['opencave']!=1){
			if ($allprefs['copperring']==1) {
				$ti_pouchcat_jewelry=1;
				$copperring=1;
			}
		//Iron Star
			if ($allprefs['ironstar']==1) {
				$ti_pouchcat_jewelry=1;
				$ironstar=1;
			}
		}
	}

	//BEGIN CHECK AND DISPLAY FOR RUNES SCAVENGING BY CHRIS VORNDRAN
	if (is_module_installed("runes")) {
				$nameone = get_module_setting('first','runes');
				$nametwo = get_module_setting('second','runes');
				$namethree = get_module_setting('third','runes');
				$namefour = get_module_setting('fourth','runes');
				$amnt1 = get_module_pref('amnt1','runes');
				$amnt2 = get_module_pref('amnt2','runes');
				$amnt3 = get_module_pref('amnt3','runes');
				$amnt4 = get_module_pref('amnt4','runes');
				if ($amnt1>=1 or $amnt2>=1 or $amnt3>=1 or $amnt4>=1) {
					$ti_pouchcat_runes=1;
					$runedisplay=1;
				}
	}

//BEGIN POUCH DISPLAY

	//STARTING DISPLAY OF THE CURRENCY SUB CATEGORY
	if ($ti_pouchcat_currency==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Currency");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING THE GOLD AND GEMS IN POUCH
		if ($goldpouch==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Gold In Pouch - %s`n",$session['user']['gold']);
			rawoutput("</font>");
		}
		if ($gemspouch==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Gems In Pouch - %s`n",$session['user']['gems']);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE CURRENCY SUB CATEGORY
		if ($ti_pouchcat_currency==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_pouch_currency"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE CURRENCY SUB CATEGORY

	//STARTING DISPLAY OF THE HEALING HERBS SUB CATEGORY
	if ($ti_pouchcat_healingherbs==1) {
		rawoutput("<font color=#800000><center><br><b><u>");
		output("Healing Herbs");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING HEALING HERBS FROM THE APOTHECARY MODULE
		if ($clinic==1) {
			rawoutput("<font color=#000000 size=1>");
        			if ($amount1 > 0) output("%s - %s `n",$name1,$amount1);
                        		if ($amount2 > 0) output("%s - %s `n",$name2,$amount2);
                        		if ($amount3 > 0) output("%s - %s `n",$name3,$amount3);
                        		if ($amount4 > 0) output("%s - %s `n",$name4,$amount4);
                        		if ($amount5 > 0) output("%s - %s `n",$name5,$amount5);
                        		if ($amount6 > 0) output("%s - %s `n",$name6,$amount6);
                        		if ($amount7 > 0) output("%s - %s `n",$name7,$amount7);
                        		if ($amount8 > 0) output("%s - %s `n",$name8,$amount8);
	                        	if ($amount9 > 0) output("%s - %s `n",$name9,$amount9);
                  	      	if ($amount10 > 0) output("%s - %s `n",$name10,$amount10);
                        		if ($amount11 > 0) output("%s - %s `n",$name11,$amount11);
	                        	if ($amount12 > 0) output("%s - %s `n",$name12,$amount12);
                  	      	if ($amount13 > 0) output("%s - %s `n",$name13,$amount13);
                        		if ($amount14 > 0) output("%s - %s `n",$name14,$amount14);
	                        	if ($amount15 > 0) output("%s - %s `n",$name15,$amount15);
                  	      	if ($amount16 > 0) output("%s - %s `n",$name16,$amount16);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE HEALING HERBS SUB CATEGORY
		if ($ti_pouchcat_healingherbs==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_pouch_healingherbs"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE HEALING HERBS SUB CATEGORY

	//STARTING DISPLAY OF THE LEGAL DOCUMENTS SUB CATEGORY
	if ($ti_pouchcat_legal==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Legal Documents");
		rawoutput("</b></u></center></font>");
	}
	
		//DISPLAYING THE GOLD AND GEMS IN THE BANK VIA BANK NOTES
		if ($goldbank==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Bank Note - %s gold in bank`n",$session['user']['goldinbank']);
			rawoutput("</font>");
		}
		if ($gembank==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Bank Note - %s gems in bank`n",$bankgems);
			rawoutput("</font>");
		}
	
		//STARTING DISPLAY FOR THE DECREE IN OCEAN QUEST BY DAVES
		if ($decree==1) {
			//The Decree
			rawoutput("<font color=#000000 size=1>");
			if ($allprefs['notary']==1) output("A Decree of Passage`n");
				elseif ($allprefs['healed']==1 && $allprefs['notarized']<>1) output("A Healed Decree of Passage`n");
					else{
   						if ($allprefs['piece1']==1) output("1st Piece of the Decree of Passage`n");
   						if ($allprefs['piece2']==1) output("2nd Piece of the Decree of Passage`n");
   						if ($allprefs['piece3']==1) output("3rd Piece of the Decree of Passage`n");
   						if ($allprefs['piece4']==1) output("4th Piece of the Decree of Passage`n");
					}
			rawoutput("</font>");
		}

		//STARTING DISPLAY FOR THE PILORIAN PASS IN OCEAN QUEST BY DAVES
		if ($pass==1) {
			//Pilinorian Pass
			rawoutput("<font color=#000000 size=1>");
			if ($allprefs['pass']==1||$allprefs['pass']==2) output("A Pilinorian Pass");
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE LEGAL DOCUMENTS SUB CATEGORY
		if ($ti_pouchcat_legal==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_pouch_healingherbs"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE LEGAL DOCUMENTS SUB CATEGORY

	//STARTING DISPLAY OF THE JEWELRY SUB CATEGORY
	if ($ti_pouchcat_jewelry==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Jewelry");
		rawoutput("</b></u></center></font>");
	}
		
		//STARTING DISPLAY FOR THE COPPER RING & IRON STAR IN OCEAN QUEST BY DAVES
		if ($coppering==1) {
				rawoutput("<font color=#000000 size=1>");
				output("Copper Ring`n");
				rawoutput("</font>");
		}
   		if ($ironstar==1) {
				rawoutput("<font color=#000000 size=1>");
				output("Iron Star`n");
				rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE JEWELRY SUB CATEGORY
		if ($ti_pouchcat_jewelry==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_pouch_jewelry"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE JEWELRY SUB CATEGORY

	//STARTING DISPLAY OF THE RUNES SUB CATEGORY
	if ($ti_pouchcat_runes==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Runes");
		rawoutput("</b></u></center></font>");
	}

		//STARTING DISPLAY FOR RUNES SCAVENGING BY CHRIS VORNDRAN
		if ($runedisplay==1) {
			rawoutput("<font color=#000000 size=1>");
			if ($amnt1>=1) output("Arcane %s Rune - %s`n",$nameone,$amnt1);
			if ($amnt2>=1) output("Arcane %s Rune - %s`n",$nametwo,$amnt2);
			if ($amnt3>=1) output("Arcane %s Rune - %s`n",$namethree,$amnt3);
			if ($amnt4>=1) output("Arcane %s Rune - %s`n",$namefour,$amnt4);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE RUNES SUB CATEGORY
		if ($ti_pouchcat_runes==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_pouch_runes"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE RUNES SUB CATEGORY

	//STARTING DISPLAY OF THE MISC SUB CATEGORY
	if ($ti_pouchcat_misc==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Misc");
		rawoutput("</b></u></center></font>");
	}
		//DISPLAYING OTHER MODULES DISPLAY IN THE MISC SUB CATEGORY
		if ($ti_pouchcat_misc==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_pouch_misc"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE MISC SUB CATEGORY
		

	//DISPLAYING CUSTOM CATEGORIES AND DISPLAYS
	modulehook ("ti_pouch_cust");

//ENDING POUCH  DISPLAY  
?>