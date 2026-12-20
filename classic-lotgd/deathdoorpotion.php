<?php
/*
Details:
 * This allows users to buy death door potions, to exit the underworld
History Log:
 * Version 1.0
  o Seems Stable
 * Version 1.1:
  o Didn't show the cost correctly
 * Version 1.2:
  o Now uses the 'potionshop' module
 * Version 1.3:
  o Debugged and Restrictions added by DaveS
*/

function deathdoorpotion_getmoduleinfo(){
	$info = array(
		"name"=>"Death Door Potions",
		"version"=>"1.3",
		"author"=>"`@CortalUX, Modified by DaveS",
		"category"=>"Potions",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=345",
		"settings"=>array(
			"Death Door Potions - Settings,title",
			"expire"=>"Have the Death Door Potion expire at the system newday?,bool|0",
			"limit"=>"Limit players to only purchasing one Death Door Potion per system newday?,bool|1",
			"detbuy"=>"Allow users to buy Death Door potions?,bool|1",
			"pCost"=>"Cost of Death Door potions?,int|15000",
			"adminPotion"=>"Admin have unlimited access to Death Door potions?,bool|1",
			"(admin are those that can edit users),note",
		),
		"prefs"=>array(
			"Potions - Preferences,title",
			"detPot"=>"Does the player have a Death Door Potion?,bool|0",
			"usedtoday"=>"Used the Death Door Potion today?,bool|0",
		),
		"requires"=>array(
			"potionshop"=>"1.0|`@CortalUX, http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=341",
		),
	);
	return $info;
}

function deathdoorpotion_install(){
	if (!is_module_active('deathdoorpotion')) {
		output("`n`Q`b`cInstalling Death Door Potions Module.`c`b`n");
	}else{
		output("`n`Q`b`cUpdating Death Door Potions Module.`c`b`n");
	}
	module_addhook("newday-runonce");
	module_addhook("backpack");
	module_addhook("charstats");
	module_addhook("potionshop-list");
	module_addhook("newday");
	return true;
}

function deathdoorpotion_uninstall(){
	output("`n`Q`b`cUninstalling Death Door Potions Module.`c`b`n");
	return true;
}

function deathdoorpotion_dohook($hookname,$args){
	global $session,$SCRIPT_NAME;
	switch($hookname){
		case "backpack":
			if (get_module_pref('check_show','potionshop')) {
				if (get_module_pref('detPot')>0) {
					output("`n`^You have `@%s`^ Death Door Potions...`n",get_module_pref('detPot'));
				}
			}
		break;
		case "charstats":
			$potion="";
			if (get_module_setting('adminPotion')==1&&$session['user']['superuser']&SU_EDIT_USERS) {
				set_module_pref('detPot',1);
			}
			if (get_module_pref('detPot')>0) {
				$op = httpget('op');
				if ($session['user']['alive']==true || $op=="search" || $op=="fight" || $op=="run") {
					$c = translate_inline("Death Door Potions cannot be used here");
					$potion .="<div style='cursor: help;display:compact;' onMouseover=\"ddrivetip('$c', 'ffdf7b')\"; onMouseout=\"hideddrivetip()\">";
					$potion .="<img src=\"./images/deathdoorpotion/potionclear.gif\" title=\"$c\" alt=\"$c\">";
					$potion .="</div>";
				} else {
					$x = get_module_pref('detPot');
					$y = 0;
					$c = translate_inline("Drink the Death Door Potion...");
					while ($x>0) {
						$y++;
						$x--;
						$potion.="<a style='border:0;' border='0' onMouseover=\"ddrivetip('$c', '94f394')\"; onMouseout=\"hideddrivetip()\" style='border:0;' href=\"runmodule.php?module=deathdoorpotion&op=use\"><img src=\"./images/deathdoorpotion/potion.gif\" style='border:0;' title=\"$c\" alt=\"$c\"></a>";
						addnav("","runmodule.php?module=deathdoorpotion&op=use");
						if ($y>=3) {
							$y=0;
							$potion.="\n<br/>";
						}
					}
				}
			}
			addcharstat("Click and use Items");
			if ($potion!="") addcharstat("Death Door Potions", $potion);
		break;
		case "potionshop-list":
			if (get_module_setting('detbuy')==1) {
				$price = get_module_setting('pCost');
				if ($price<=0) $price = 1;
				$det=array();
				$det['gold']=$price;
				$det['name']=translate_inline("Death's Door Potions");
				$det['link']="runmodule.php?module=deathdoorpotion&op=shop";
				$det['avail']=translate_inline("In Stock");
				$det['nav']=translate_inline("Buy a `\$Death's Door`0 Potion");
				if (get_module_setting("expire")==1) $det['effects']=translate_inline("Opens a door from death to the realm of the living but expires if not used today.");
				else $det['effects']=translate_inline("Opens a door from death, to the realm of the living.");
				$args[]=$det;
			}
		break;
		case "newday":
			if (httpget('dpotion')=='true'){
				addnews("`&%s`& has been resurrected with a `%Death's Door Potion`&.",$session['user']['name']);
			}
		break;
		case "newday-runonce":
			$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='usedtoday' and modulename='deathdoorpotion'";
			db_query($sql);
			if (get_module_setting("expire")==1){
				$sql = "update ".db_prefix("module_userprefs")." set value=0 where value<>0 and setting='detPot' and modulename='deathdoorpotion'";
				db_query($sql);
			}
		break;
	}
	return $args;
}

function deathdoorpotion_run(){
	global $session;
	$op = httpget('op');
	switch ($op) {
		case "use":
			page_header("You swig a potion..");
			increment_module_pref('detPot',-1);
			set_module_pref("usedtoday",1);
			output("`@The ethereal potion seems yet more real down here... how so, you do not know.. drinking it, light burns you, and your flesh solidifies...");
			$session['user']['restorepage']="news.php?c=1";
			addnav("Follow the Light","newday.php?dpotion=true&resurrection=true");
		break;
		case "shop":
			page_header("Magical Potion Shoppe");
			$price = get_module_setting('pCost');
			if ($price<=0) $price = 1;
			if ($session['user']['gold']>=$price) {
				if (get_module_pref("detPot")>0 && get_module_setting("limit")==1){
					output("`3\"`&Oh, you already have one Death's Door Potion.  That's all you can use in a day.`3\"");
				}elseif (get_module_pref("usedtoday")==1 && get_module_setting("limit")==1){
					output("`3\"`&Oh, you can only use one Death's Door Potion per day.  Using more than one is too much of a shock to the system.`3\"");
				}else{
					set_module_pref("detPot",1);
					$session['user']['gold']-=$price;
					output("`@Handing %s gold to %s, he hands you an Ethereal looking Death's Door Potion... as you place it in your %s`@ it seems somewhat Ethereal...",$price,"`#CortalUX`@",$session['user']['armor']);
					if (get_module_setting("expire")==1) output("`n`n`3\"One last warning, the potion expires at the next newday.`3\"");
				}
			} else {
				output("%s stares at you.`n`3\"`&Ye do not have enough gold!`3\"","`#CortalUX`@");
			}
			modulehook("potionshop-navs");
		break;
	}
	page_footer();
}
?>