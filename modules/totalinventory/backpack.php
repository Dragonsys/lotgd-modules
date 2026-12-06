<?php
global $session;
$myname=$session['user']['name'];
//LET'S TURN ALL CATEGORIES OFF FIRST

//VILLAGE TRADER ITEMS
	$ti_backpackcat_villagetrader=0;

//MINING TOOLS
	$ti_backpackcat_miningtools=0;

//TRADE ITEMS FROM PILINORIA
	$ti_backpackcat_pilinoria=0;

//FISHING EQUIPMENT
	$ti_backpackcat_fishingequipment=0;

//MISC
	$ti_backpackcat_misc=0;

//RATIONS
	$ti_backpackcat_rations=0;

modulehook ("ti_backpack");   

// STARTING CHECK FOR MODULES THAT ARE SUPPORTED BY DEFAULT
		
	//BEGIN CHECK FOR TRADING MODIFICATIONS BY LONNYL, MODIFICATION BY DAVES
	if (is_module_installed("trading")) { 
		$trading=1;
		$allprefs=unserialize(get_module_pref('allprefs','trading'));
		$fox=$allprefs['fox'];
		if ($fox=="") $fox=0;
		$fish=$allprefs['fish'];
		if ($fish=="") $fish=0;
		$worms=$allprefs['worms'];
		if ($worms=="") $worms=0;
		$bat=$allprefs['bat'];
		if ($bat=="") $bat=0;
		$newt=$allprefs['newt'];
		if ($newt=="") $newt=0;
		$dog=$allprefs['dog'];
		if ($dog=="") $dog=0;
		$frog=$allprefs['frog'];
		if ($frog=="") $frog=0;
		$wort=$allprefs['wort'];
		if ($wort=="") $wort=0;
		$heads=$allprefs['heads'];
		if ($heads=="") $heads=0;
		if ($fox >= '1' or $fish >= '1' or $worms >= '1' or $bat >= '1' or $newt >= '1' or $dog >= '1' or $frog >= '1' or $wort >= '1' or $heads >= '1') $ti_backpackcat_villagetrader=1;
	}

	//BEGIN CHECK FOR METALMINE BY DAVES
	if (is_module_installed("metalmine")) {
		$mining=1;
		$allprefs=unserialize(get_module_pref('allprefs','metalmine'));	
		$pickaxe=$allprefs['pickaxe'];
		$helmet=$allprefs['helmet'];
		if ($pickaxe==1) $type1="General ";
		elseif ($pickaxe==2) $type1="Standard ";
		elseif ($pickaxe==3) $type1="Quality ";
		if ($helmet==1) $type2="General ";
		elseif ($helmet==2) $type2="Standard ";
		elseif ($helmet==3) $type2="Quality ";
		if ($pickaxe==0) $pick="None";
		else $pick="Pickaxe";
		if ($helmet==0) $helm="None";
		else $helm="Helmet";
		$pickaxestat=$type1.$pick;
		$helmetstat=$type2.$helm;
		if($pickaxe>=1 or $helmet>=1) $ti_backpackcat_miningtools=1;
		if($helmet>0){
   			if ($allprefs['oil']<250) $helmetstat=$type2.$helm." (Full Oil)";
   				elseif ($allprefs['oil']<750) $helmetstat=$type2.$helm." (Medium Oil)";
   				elseif ($allprefs['oil']<1000) $helmetstat=$type2.$helm." (Low Oil)";
   				else $helmetstat=$type2.$helm." (No Oil)";
		}
	}
	
	//BEGIN CHECK FOR OCEAN QUEST BY DAVES
	if (is_module_installed("oceanquest")) { 
		$allprefs=unserialize(get_module_pref('allprefs',"oceanquest"));
		if ($allprefs['tradeitem']>0) {
			$ti_backpackcat_pilinoria=1;
			$pilinoriaitems=1;
			$itemarray=array("",get_module_setting("item1","oceanquest"),get_module_setting("item2","oceanquest"),get_module_setting("item3","oceanquest"),get_module_setting("item4","oceanquest"),get_module_setting("item5","oceanquest"));
		}
		if ($allprefs['pole']>=1 or $allprefs['bait']>=1 or $allprefs['fishbook']>=1) {
			$ti_backpackcat_fishingequipment=1;
			$fishingequipment=1;
		}
		if ($allprefs['coconut']==1) {
			$ti_backpackcat_misc=1;
			$misc=1;
		}
	}
	
	//BEGIN CHECK FOR USE CHOW BY LONNYL
	if (is_module_installed("usechow")) { 
		$uchow = get_module_pref('chow','usechow');
		$chow = "";
		$no=0;
		$mychow = array();
		for ($i=0;$i<6;$i+=1){
			if ($uchow>$i){
				$mychow[$i]=substr(strval($uchow),$i,1);
			}
			if ($mychow[$i]=="1") $no=1;
			if ($mychow[$i]=="2") $no=1;
			if ($mychow[$i]=="3") $no=1;
			if ($mychow[$i]=="4") $no=1;
			if ($mychow[$i]=="5") $no=1;
			if ($mychow[$i]=="6") $no=1;
			if ($mychow[$i]=="7") $no=1;
		}
		if ($no=="1") {
			$ti_backpackcat_rations=1;
			$rations=1;	
		}
	}	
	

//BEGIN BACKPACK  DISPLAY

	//STARTING DISPLAY OF THE VILLAGE TRADER ITEMS SUB CATEGORY
	if ($ti_backpackcat_villagetrader==1) { 
			rawoutput("<font color=#800000><center><b><br><u>");
			output("Village Trader Items");
			rawoutput("</b></u></center></font>");
	}

		//DISPLAYING ITEMS FROM THE TRADING MODULE
		if ($trading==1) { 
			rawoutput("<font color=#000000 size=1>");
			if ($fox != '0') output("Fox Pelts - %s`n",$fox);
			if ($fish != '0') output("Fish Eyes - %s`n",$fish);
			if ($worms != '0') output("Worms - %s`n",$worms);
			if ($bat != '0') output("Bat Wings - %s`n",$bat);
			if ($newt != '0') output("Eye of Newt - %s`n",$newt);
			if ($dog != '0') output("Puppy Dog Tails - %s`n",$dog);
			if ($frog != '0') output("Frog Legs - %s`n",$frog);
			if ($wort != '0') output("Wort - %s`n",$wort);
			if ($heads != '0') output("Shrunken Heads - %s`n",$heads);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE VILLAGE TRADER SUB CATEGORY
		if ($ti_backpackcat_villagetrader==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_backpack_villagetrader"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE VILLAGE TRADER ITEMS SUB CATEGORY

	//STARTING DISPLAY OF THE MINING TOOLS SUB CATEGORY	
	if ($ti_backpackcat_miningtools==1) { 
			rawoutput("<font color=#800000><center><b><br><u>");
			output("Mining Tools");
			rawoutput("</b></u></center></font>");
	}

		//DISPLAYING ITEMS IN THE METAL MINE MODULE
		if ($mining==1) { 
			rawoutput("<font color=#000000 size=1>");
			if($pickaxe>=1) output("%s`n",$pickaxestat);
			if($helmet>=1) output("%s`n",$helmetstat);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE MINING TOOLS SUB CATEGORY
		if ($ti_backpackcat_miningtools==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_backpack_miningtools"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE MINING TOOLS SUB CATEGORY

	//STARTING DISPLAY OF THE TRADE ITEMS FROM  PILINORIA SUB CATEGORY		
	if ($ti_backpackcat_pilinoria==1) { 
			rawoutput("<font color=#800000><center><b><br><u>");
			output("Trade Items From Pilinoria");
			rawoutput("</b></u></center></font>");
	}

		//DISPLAYING ITEMS IN THE OCEAN QUEST MODULE
		if ($pilinoriaitems==1) { 	
			rawoutput("<font color=#000000 size=1>");
			output("%s",$itemarray[$allprefs['tradeitem']]);
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE TRADE ITEMS FROM PILINORIA SUB CATEGORY
		if ($ti_backpackcat_pilinoria==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_backpack_pilinoria"); 
			rawoutput("</font>");
		}

	//ENDING DISPLAY OF THE TRADE ITEMS FROM  PILINORIA SUB CATEGORY	

	//STARTING THE DISPLAY OF THE FISHING EQUIPMENT CATEGORY
	if ($ti_backpackcat_fishingequipment==1) { 
			rawoutput("<font color=#800000><center><b><br><u>");
			output("Fishing Equipment");
			rawoutput("</b></u></center></font>");
	}

		//DISPLAYING ITEMS IN THE OCEAN QUEST MODULE
		if ($fishingequipment==1) { 
			rawoutput("<font color=#000000 size=1>");
			//Fishing Pole
			if ($allprefs['pole']==1) output("Fishing Pole`n");
			//Bait
			if ($allprefs['bait']==1) output("Fishing Bait`n");
			//Fishing Book
			if ($allprefs['fishbook']==1) output("Fishing Book`n");
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE FISHING EQUIPMENT SUB CATEGORY
		if ($ti_backpackcat_fishingequipment==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_backpack_fishingequipment"); 
			rawoutput("</font>");
		}

	//ENDING THE DISPLAY OF THE FISHING EQUIPMENT CATEGORY

	//STARTING THE DISPLAY FOR THE MISC SUB CATEGORY
	if ($ti_backpackcat_misc==1) { 
			rawoutput("<font color=#800000><center><b><br><u>");
			output("Misc");
			rawoutput("</b></u></center></font>");
	}

		//DISPLAYING ITEMS IN THE OCEAN QUEST MODULE
		if ($misc==1) { 
			rawoutput("<font color=#000000 size=1>");
			if ($allprefs['coconut']==1) output("A Coconut`n");
			modulehook ("ti_backpack_misc"); 
			rawoutput("</font>");
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE MISC SUB CATEGORY
		if ($ti_backpackcat_misc==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_backpack_misc"); 
			rawoutput("</font>");
		}

	//ENDING THE DISPLAY OF THE MISC CATEGORY

	//STARTING THE DISPLAY FOR THE RATIONS SUB CATEGORY
	if ($ti_backpackcat_rations==1) { 
		rawoutput("<font color=#800000><center><b><br><u>");
		output("Rations");
		rawoutput("</b></u></center></font>");		
	}

		//DISPLAYING ITEMS IN THE USE CHOW MODULE
		if ($rations==1) {
			$mychow = array();
			for ($i=0;$i<6;$i+=1){
				if ($uchow>$i){
					$mychow[$i]=substr(strval($uchow),$i,1);
				}
			rawoutput("<font color=#000000 size=1>");
			if ($mychow[$i]=="1") output("A Loaf of Bread`n");
			if ($mychow[$i]=="2") output("A Pork Chop`n");
			if ($mychow[$i]=="3") output("A Ham Steak`n");
			if ($mychow[$i]=="4") output("A Steak`n");
			if ($mychow[$i]=="5") output("A Chicken`n");
			if ($mychow[$i]=="6") output("A Gallon of Milk`n");
			if ($mychow[$i]=="7") output("A Gallon of Water`n");
			rawoutput("</font>");
			}
		}

		//DISPLAYING OTHER MODULES DISPLAY IN THE RATIONS SUB CATEGORY
		if ($ti_backpackcat_rations==1) {
			rawoutput("<font color=#000000 size=1>");
			modulehook ("ti_backpack_rations"); 
			rawoutput("</font>");
		}

	//ENDING THE DISPLAY FOR THE RATIONS SUB CATEGORY
 
	//DISPLAYING CUSTOM CATEGORIES AND DISPLAYS
	modulehook ("ti_backpack_cust"); 

//ENDING BACKPACK  DISPLAY  
?>