<?php
global $session;
$myname=$session['user']['name'];
//LET'S TURN ALL CATEGORIES OFF FIRST

//SCROLLS
	$ti_magiccat_scrolls=0;

//POTIONS
	$ti_magiccat_potions=0;

//MISC
	$ti_magiccat_misc=0;	

modulehook ("ti_magic");  

// STARTING CHECK FOR MODULES THAT ARE SUPPORTED BY DEFAULT

//BEGIN SPECIAL MOTION POTION FUNCTIONS
function magic_potions() {
	$p = get_module_pref('potions','movepotion');
	$p = explode('|@^@|',$p);
	$x = array();
	foreach ($p as $val) {
		if ($val!='') {
			$x[]=$val;
		}
	}
	return $x;
}

function magic_potionshow() {
	$potions = magic_potions();
	$potion = "";
	$x = count(get_module_pref('potions','movepotion'));
	$y = 0;
	$z = $x-1;
	$string="".translate_inline("")."";
	$loc = get_module_pref('loc','movepotion');
	foreach ($potions as $loc) {
		$y++;
		$string .= "Motion Potion - $loc`n";
		if ($y==$z) {
			$string.=" ".translate_inline("and")." ";
		} elseif ($y==$x) {
			$string.="";
		} else {
			$string.="";
		}
	}
	output_notl($string);
}

//END SPECIAL MOTION POTION FUNCTIONS

		//BEGIN CHECK AND DISPLAY FOR OCEAN QUEST BY DAVES
		if (is_module_installed("oceanquest")) {
			$allprefs=unserialize(get_module_pref('allprefs','oceanquest'));
			if ($allprefs['freed']==0 and $allprefs['magicscroll']==1) {
				$ti_magiccat_scrolls=1;
				$poly=1;
			}
		}

		//BEGIN CHECK AND DISPLAY FOR DART POTION BY CORTALUX, Modified by DaveS
		if (is_module_installed("dartpotion")) {
			if (get_module_pref('datPot','dartpotion')>0) {
				$ti_magiccat_potions=1;
				$dart=1;
			}
		}

		//BEGIN CHECK AND DISPLAY FOR DEATHS DOOR POTION BY CORTALUX, Modified by DaveS
		if (is_module_installed("deathdoorpotion")) {
			if (get_module_pref('detPot','deathdoorpotion')>0) {
				$ti_magiccat_potions=1;
				$death=1;
			}
		}

		//BEGIN CHECK AND DISPLAY FOR HEAL POTION BY CORTALUX
		if (is_module_installed("potions")) {
			if (get_module_pref('potion','potions')>0) {
				$ti_magiccat_potions=1;
				$heal=1;
			}
		}
	
		//BEGIN CHECK AND DISPLAY FOR MARRIAGE POTION BY CORTALUX, Modified by DaveS
		if (is_module_installed("marriagepotion")) {
			if (get_module_pref('marPot','marriagepotion')>0) {
				$ti_magiccat_potions=1;
				$marriage=1;				
			}
		}
		
		//BEGIN CHECK AND DISPLAY FOR MOVE POTION BY CORTALUX, Modified by DaveS
		if (is_module_installed("movepotion")) {
			if (get_module_pref('potions','movepotion')!='') {
				$ti_magiccat_potions=1;
				$move=1;
			}
		}
		
		//BEGIN CHECK AND DISPLAY FOR NOTION POTION BY CORTALUX, Modified by DaveS
		if (is_module_installed("notionpotion")) {
			if (get_module_pref('notPot','notionpotion')>0) {
				$ti_magiccat_potions=1;
				$notion=1;
			}
		}
		
		//BEGIN CHECK AND DISPLAY FOR RECHARGE POTION BY CORTALUX, Modified by DaveS
		if (is_module_installed("rechargepotion")) {
			if (get_module_pref('recPot','rechargepotion')>0) {
				$ti_magiccat_potions=1;
				$recharge=1;				
			}
		}
		
		//BEGIN CHECK AND DISPLAY FOR REVERSE POTION BY CORTALUX, Modified by DaveS
		if (is_module_installed("reversepotion")) {
			if (get_module_pref('revPot','reversepotion')>0) {
				$ti_magiccat_potions=1;
				$reverse=1;
			}
		}

//STARTING MAGIC ITEMS  DISPLAY

	//STARTING DISPLAY OF THE SCROLLS SUB CATEGORY
	if ($ti_magiccat_scrolls==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Scrolls");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING SCROLLS FOR OCEAN QUEST BY DAVES
		if ($poly==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Scroll - Spell of Polymorph");
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE SCROLLS SUB CATEGORY
		if ($ti_magiccat_scrolls==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_magic_scrolls"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE SCROLLS SUB CATEGORY

	//STARTING DISPLAY OF THE POTIONS SUB CATEGORY
	if ($ti_magiccat_potions==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Potions");
		rawoutput("</b></u></center></font>");
	}

		//DISPLAYING ITEMS FOR DART POTION BY CORTALUX, Modified by DaveS
		if ($dart==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Dart Potions - %s`n",get_module_pref('datPot','dartpotion'));
			rawoutput("</font>");
		}
				
		//DISPLAYING ITEMS FOR DEATHS DOOR POTION BY CORTALUX, Modified by DaveS
		if ($death==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Deaths Door Potions - %s`n",get_module_pref('detPot','deathdoorpotion'));
			rawoutput("</font>");
		}
							
		//DISPLAYING ITEMS FOR HEAL POTION BY CORTALUX
		if ($heal==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Healing Potions - %s`n",get_module_pref('potion','potions'));
			rawoutput("</font>");
		}
		
		
		//DISPLAYING ITEMS FOR MARRIAGE POTION BY CORTALUX, Modified by DaveS
		if ($marriage==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Marriage Potions - %s`n",get_module_pref('marPot','marriagepotion'));
			rawoutput("</font>");
		}
		
		//DISPLAYING ITEMS FOR MOVE POTION BY CORTALUX, Modified by DaveS
		if ($move==1) {
				if (get_module_pref('potions','movepotion')!='') {
					rawoutput("<font color=#000000 size=1>");
					magic_potionshow();
					rawoutput("</font>");
				}
		}
		
		//DISPLAYING ITEMS FOR NOTION POTION BY CORTALUX, Modified by DaveS
		if ($notion==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Notion Potions - %s`n",get_module_pref('notPot','notionpotion'));
			rawoutput("</font>");
		}
		
		//BEGIN CHECK AND DISPLAY FOR RECHARGE POTION BY CORTALUX, Modified by DaveS
		if ($recharge==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Recharge Potions - %s`n",get_module_pref('recPot','rechargepotion'));
			rawoutput("</font>");
		}
		
		//BEGIN CHECK AND DISPLAY FOR REVERSE POTION BY CORTALUX, Modified by DaveS
		if ($reverse==1) {
			rawoutput("<font color=#000000 size=1>");
			output("Reverse Potions - %s`n",get_module_pref('revPot','reversepotion'));
			rawoutput("</font>");
		}
		
		//DISPLAYING OTHER MODULES DISPLAY IN THE POTIONS SUB CATEGORY
		if ($ti_magiccat_potions==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_magic_potions"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE POTIONS SUB CATEGORY

	//STARTING DISPLAY OF THE MISC SUB CATEGORY
	if ($ti_magiccat_misc==1) {
		rawoutput("<font color=#800000><center><b><u><br>");
		output("Misc");
		rawoutput("</b></u></center></font>");
	}
		//DISPLAYING OTHER MODULES DISPLAY IN THE MISC SUB CATEGORY
		if ($ti_magiccat_misc==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_magic_misc"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE MISC SUB CATEGORY		

	//DISPLAYING CUSTOM CATEGORIES AND DISPLAYS
	modulehook ("ti_magic_cust");

//ENDING MAGIC ITEMS DISPLAY
?>