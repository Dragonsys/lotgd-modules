<?php
# Far East Marvels by Robert Riochas
# http://www.maddrio.com
# For LotGD version 1.x
# Translation Fixes by Chris Vorndran
# v1.2 adds DK requirement, admin settable

require_once("lib/http.php");
require_once("lib/villagenav.php");

function marvels_getmoduleinfo(){
	$info = array(
	"name"=>"Far East Marvels",
	"version"=>"1.2",
	"author"=>"`2Robert",
	"category"=>"Village",
	"download"=>"http://dragonprime.net/index.php?topic=2215.0",
	"settings"=>array(
		"Far East Marvels - Settings,title",
		"marvelsperday"=>"Visits to shop allowed each day,int|1",
		"grizzly"=>"Price of attack - Grizzly Claw,range,1,100,1|10",
		"quill"=>"Price of defense - Porcupine Quill,range,1,100,1|10",
		"beets"=>"Price of turns - Sugar Beets,range,1,100,1|10",
		"rhino"=>"Price of temp HP - NOT MAXHP! - Rhino Horn,range,1,100,1|10",
		"rose"=>"Price of charm - Rose Petals,range,1,100,1|10",
		"minturns"=>"Minimum turns sugar beets give,range,1,25,1|1",
		"maxturns"=>"Maximum turns sugar beets give,range,1,50,1|2",
		"minhp"=>"Minimum hp rhino horn give,range,1,100,1|5",
		"maxhp"=>"Maximum hp rhino horn give,range,1,200,1|10",
		"mincharm"=>"Minimum charm rose petals give,range,1,25,1|1",
		"maxcharm"=>"Maximum charm rose petals give,range,1,50,1|2",
		"Far East Marvels - Location,title",
		"marvelsloc"=>"Where does the Marvels Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
		"mindk"=>"What is the minimum DK before this shop will appear to a user?,int|0"
		),
	"prefs"=>array(
		"totaltoday"=>"How many marvels did they buy today?,int|0",
		"attkpaid"=>"Total attack 'grizzly claw' gave today.,int|0",
		"defpaid"=>"Total defense 'porcupine quill' gave today.,int|0",
		"turnspaid"=>"Total turns 'sugar beets' gave today,int|0",
		"hppaid"=>"Total temp hp got today from 'rhino horn'.,int|0",
		"charmpaid"=>"Total charm 'rose petals' bought today.,int|0",
		"totaldk"=>"Total times the player used this shop.,int|0"
		)
	);
	return $info;
}

function marvels_install(){
	debug("Installing Far East Marvels `n");
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("newday");
return true;
}

function marvels_uninstall(){
	debug("Uninstalling Far East Marvels `n");
	return true;
}

function marvels_dohook($hookname,$args){
global $session;
	switch($hookname){
		case "changesetting":
			if ($args['setting'] == "villagename") {
				if ($args['old'] == get_module_setting("marvelsloc")) {
					set_module_setting("marvelsloc", $args['new']);
				}
			}
			break;
		case "village":
			if ($session['user']['location'] == get_module_setting("marvelsloc")
			&& $session['user']['dragonkills'] >= get_module_setting("mindk")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Far East Marvels","runmodule.php?module=marvels&op=enter");
			}
			break;
		case "newday":
			set_module_pref("totaltoday",0);
			set_module_pref("attkpaid",0);
			set_module_pref("defpaid",0);
			set_module_pref("turnspaid",0);
			set_module_pref("rosepaid",0);
			set_module_pref("hppaid",0);
			set_module_pref("charmpaid",0);
			break;
		}
	return $args;
}
function marvels_run(){
	global $session;
	page_header("Far East Marvels");
	output("<h2>`c`b`2Far East Marvels`b`c`n</h2>",true);
	$op = httpget('op');
	$today = get_module_pref("totaltoday");
	$perday = get_module_setting("marvelsperday");
	$grizzly = get_module_setting("grizzly");
	$quill = get_module_setting("quill");
	$beets = get_module_setting("beets");
	$rhino = get_module_setting("rhino");
	$rose = get_module_setting("rose");
	$nogold = "`n`n`4`b You can't afford this, come back when you can.`b";
	// daily use check
	if ($op == "enter"){
		if ($today >= $perday) {
			output("`& Lin Chu `7strokes his goat tee and smiles at you. `n`n");
			output("`6 I hope you enjoy your purchase, come back again tomorrow for another. ");
		}else{
			output("`3 You enter `2`i Far East Marvels`3`i, a small shop barely noticeable as you walk past it. `n");
			output(" Inside is a white haired old man who sports a long Fu Manchu goat tee. `n");
			output("`6 Pleased to have you as my honorable guest`3, Lin Chu says in a pleasant calm voice. `n");
			output("`6 Of all the items in this shop, I have five which may be of interest to you in particular. `n`n");
			output(" This `b`i Grizzly Claw `i`b will give you the power of the mighty bear, `n");
			output(" A  `b`i Porcupine Quill `i`b that is as protective to you as to the Porcupine, `n");
			output("`b`i Sugar Beets `i`b for a quick boost in stamina, `n");
			output("`b`i Rhino Horn `i`b that will blast your vitality, `n");
			output(" And last but not least, the `i`b Rose Petals `i`b that will boost your virility. `n`n");
			output(" Be advised, these items effect everyone differently, so no guarantee on its power in your hands! `n`n");
			output("`3 You look over each item carefully and notice its price: `n");
			output("`&`b Grizzly Claw `b`^%s`& gems. `n",$grizzly);
			output("`&`b Porcupine Quill `b`^%s `& gems. `n",$quill);
			output("`&`b Sugar Beets `b`^%s `& gems. `n",$beets);
			output("`&`b Rhino Horn `b`^%s `& gems. `n",$rhino);
			output("`&`b Rose Petals `b`^%s `& gems. `n",$rose);
			addnav(" Purchase Marvels ");
			addnav("(1) Grizzly Claw","runmodule.php?module=marvels&op=grizzly");
			addnav("(2) Porcupine Quill","runmodule.php?module=marvels&op=quill");
			addnav("(3) Sugar Beets","runmodule.php?module=marvels&op=beets");
			addnav("(4) Rhino Horn","runmodule.php?module=marvels&op=rhino");
			addnav("(5) Rose Petals","runmodule.php?module=marvels&op=rose");
		}
	}elseif ($op == "grizzly"){
		if ($session['user']['gems']>= $grizzly){
			$gamt = e_rand(1,2);
			output("`3 You spend %s gems for the Rhino Horn. `n`n ",$grizzly);
			output(" You feel a sudden growth in your muscles by %s.",$gamt);
			debuglog(" spent $grizzly gems on grizzly claw at marvels shop, gained $gamt attack ");
			$session['user']['attack']+= $gamt;
			$session['user']['gems']-= $grizzly;
			$today ++ ;
			set_module_pref("attkpaid",$gamt);
			set_module_pref("totaltoday",$today);
			set_module_pref("totaldk",$today);
		}else{
			output(" $nogold ");
		}
	}elseif ($op == "quill"){
		if ($session['user']['gems']>= $quill){
			$qamt = e_rand(1,2);
			output("`3 You spend %s gems for the Porcupine Quill. `n`n",$quill);
			output(" You feel your protection is worth  %s more. ",$qamt);
			debuglog(" spent $quill gems on porcupine quill at marvels shop, gained $qamt defense ");
			$session['user']['defense']+= $qamt;
			$session['user']['gems']-= $quill;
			$today ++ ;
			set_module_pref("defpaid",$qamt);
			set_module_pref("totaltoday",$today);
			set_module_pref("totaldk",$today);
		}else{
			output(" $nogold ");
		}
	}elseif ($op == "beets"){
		if ($session['user']['gems']>= $beets){
			$min = get_module_setting("minturns");
			$max = get_module_setting("maxturns");
			$bamt = e_rand($min, $max);
			output("`3 You spend %s gems for the Sugar Beets. `n`n",$beets);
			output(" You feel your stamina rise by %s more. ",$bamt);
			debuglog(" spent $beets gems on sugar beets at marvels shop, gained $bamt turns ");
			$session['user']['turns']+= $bamt;
			$session['user']['gems']-= $beets;
			$today ++ ;
			set_module_pref("turnspaid",$bamt);
			set_module_pref("totaltoday",$today);
			set_module_pref("totaldk",$today);
		}else{
			output(" $nogold ");
		}
	}elseif ($op == "rhino"){
		if ($session['user']['gems']>= $rhino){
			$min = get_module_setting("minhp");
			$max = get_module_setting("maxhp");
			$ramt = e_rand($min, $max);
			output("`3 You spend %s gems for the Rhino Horn. `n`n",$rhino);
			output(" You feel your vitality rise by %s more. ",$ramt);
			debuglog(" spent $rhino gems on rhino horn at marvels shop, gained $ramt temp hp ");
			$session['user']['hitpoints']+= $ramt;
			$session['user']['gems']-= $rhino;
			$today ++ ;
			set_module_pref("hppaid",$ramt);
			set_module_pref("totaltoday",$today);
			set_module_pref("totaldk",$today);
		}else{
			output(" $nogold ");
		}
	}elseif ($op == "rose"){
		if ($session['user']['gems']>= $rose){
			$min = get_module_setting("mincharm");
			$max = get_module_setting("maxcharm");
			$camt = e_rand($min, $max);
			output("`3 You spend %s gems for the Rose Petals. `n`n",$rost);
			output(" You feel your virility rise by %s more. ",$camt);
			debuglog(" spent $rose gems on rose petals at marvels shop, gained $camt charm ");
			$session['user']['charm']+= $camt;
			$session['user']['gems']-= $rose;
			$today ++ ;
			set_module_pref("charmpaid",$camt);
			set_module_pref("totaltoday",$today);
			set_module_pref("totaldk",$today);
		}else{
			output(" $nogold ");
		}
	}

addnav(" exit shoppe ");
if ($op != "enter") addnav("(S) Store Front","runmodule.php?module=marvels&op=enter");
villagenav();
page_footer();
}
?>