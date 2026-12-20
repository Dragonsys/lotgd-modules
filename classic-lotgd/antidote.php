<?php
/*Name: Poison Healing
Author: Seekey - based on the work from Eth "Spring a soul"
Version: 1.0
About: You can buy a Antidote at the Gypsy. This one is written because I have made a buff named "poisonbuff". 
You can simply change the Name of the Buff to any other one in the Settings. 
Thanks to Iori for the Name Change Idea into the Settings Area. 
Translation Ready
*/
require_once("common.php");
require_once("lib/http.php");
function antidote_getmoduleinfo(){
	$info = array(
		"name"=>"Gypsy Addon - Poison Healing",
		"version"=>"1.0",
		"author"=>"Seekey - Name Settings Idea by Iori",
		"category"=>"Gypsy",
		"download"=>"Auf Anfrage",
		"settings"=>array(
            "Poison Healing - Settings,title",
			"costgems"=>"How much gems for Healing the Poison?,int|3",
			"costgold"=>"How much gold for Healing the Poison?,int|300",
			"buffname"=>"Name of the bad buff.,text|poisonbuff", 
        ),
	);
	return $info;
}

function antidote_install(){
	module_addhook("gypsy");
	return true;
}

function antidote_uninstall(){
	return true;
}

function antidote_dohook($hookname,$args){
	global $session;
	$from = "runmodule.php?module=antidote&";
	$buffname = get_module_setting("buffname");
			if (has_buff($buffname)) {            
			addnav("Healing");
            addnav("Get a Antidote", $from."op=free&what=ask");
            }
	return $args;
}

function antidote_runevent($type,$link){}
function antidote_run(){
	global $session;
	page_header("Antidote");
	$from = "runmodule.php?module=antidote&";
	$op = httpget('op');
	$costgems = get_module_setting("costgems");
	$costgold = get_module_setting("costgold");
	if ($op == "free"){
		switch (httpget('what')){
			case "ask":
			output("`5The old woman grows a sinister grin.`n`n");
			output("`5\"So, you are infected and have a poison in your vains,\" she says.");
			output("`5\"I can sell you an Antidote, but this will cost you `%%s `5gems and `^%s`5 of your gold`5.\"`n`n", $costgems, $costgold);
			if ($session['user']['gems']<$costgems){
				output("`3You are ashamed to find you cannot afford the old woman's price.`n`n");
				}elseif($session['user']['gold']<$costgold){
				output("`3You are ashamed to find you cannot afford the old woman's price.`n`n");
			}else{
				addnav("Agreed",$from."op=free&what=agree");
			}
			
			break;
			case "agree":
			$session['user']['gems']-=$costgems;
			$session['user']['gold']-=$costgold;
			output("`5Pocketing your gems, the old Woman give you a small bottle.");
			output(" `5You open it and drink.`n`n");
			$buffname = get_module_setting("buffname");
			strip_buff($buffname);			$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
			output("\"`5It is done, %s,\" she rasps. \"Now you can go back and fight your monsters.`n`n", translate_inline($session['user']['sex']?"my pretty":"my handsome"));
		break;
		}
		addnav("Go Back", "gypsy.php");
	}
	page_footer();
}
//}
?>