<?php
function charmshop_getmoduleinfo(){
	$info = array(
        	"name"=>"Charmed One's Shop",
		"author"=>"<a href='http://www.theforbiddenrealmrpg.com' target=_new>Seeker</a>",
		"version"=>"1.1",
		"category"=>"Village",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1311",
		"settings"=>array(
			"Charm Shop Settings,title",
			"ffgain"=>"Number of forest fights to gain,range,2,10,2|10",
			"timesallowed"=>"Number of times a player can visit,range,1,3,1|1",
			"minidk"=>"How many DKs till shop will become available?,int|0",
			"location"=>"Where does the Charm Shop appear,location|".getsetting("villagename", LOCATION_FIELDS)
		),	
		"prefs"=>array(
		    "Charm Shop User Preferences,title",
			"timestoday"=>"How many times has the player visited The Charmed One's Shop today,int|0",
		)
	);
	return $info;
}

function charmshop_install(){
	module_addhook("village");
	module_addhook("newday");
	return true;
}

function charmshop_uninstall(){
	return true;
}

function charmshop_dohook($hookname,$args){
    global $session;
    switch($hookname) {
    	case "village":
		if ($session['user']['location'] == get_module_setting("location")	
    		&& $session['user']['dragonkills'] >= get_module_setting("minidk")){	
			tlschema($args['schemas']['marketnav']);
			addnav($args['marketnav']);
			tlschema();
			addnav("Charmed One's Shop","runmodule.php?module=charmshop");
		}		
		break;
	case "newday":
		set_module_pref("timestoday",0);
		break;
	}
    return $args;
}

function charmshop_run() {
	global $session;
	$op = httpget('op');
	$timesallowed = get_module_setting("timesallowed");
	$timestoday = get_module_pref("timestoday");
    $ffgain = get_module_setting("ffgain");
	page_header("The Charmed One's Shop");
	rawoutput("<fontsize='+3'>");
	output("`c`b`i`2The Charmed One's Shop`c`b`i`n`n");
	rawoutput("</font");
	
	if($op=="") {
		if ($timesallowed <= $timestoday) {
			output("`@You enter the shop with Leowyatt watching every move you make");
			output("`@Leowyatt points to the door, beckoning you too leave");
			output("`@You now notice that you have already been here today and can't return until the newday");	
		} else {
			output("`@You find your way into a store entitled The Charmed One's Shop.");
			output("`@Behind the register stands the manager with a book and a strange looking cloak.");
			output("`@Leowyatt, the manager, smiles at you and welcomes you to his shop.");
			addnav("Look");
			addnav("Charmed Ones Cloak","runmodule.php?module=charmshop&op=cloak");
			addnav("The Book of Shadows","runmodule.php?module=charmshop&op=book");
		}		
	} elseif ($op=="cloak") {
		output("`@You choose to look at The Charmed One's Cloak");
		output("`@Leowyatt leads you to the rack with the a couple of cloaks on it and hands you the longer of the two.");
		output("`@He tells you a short history of the fabric and offers you to try it on.");
		output("`@You slide it on and tighten the string at the top and you start to feel woozy and fall over unconcious.");
		output("`@You wake up feeling like you can conquer the world!");
		output("`n`n`!You have gained a buff to use for a while.");
		$rounds = $ffgain + 10;
		$atkmod = 1+($ffgain / 100);
		$leobuff = array(
					"name"=>"`!Leowyatt's Protection",
					"rounds"=>($ffgain + 10),
					"wearoff"=>"`!Leowyatt has stopped protecting you.",
					"atkmod"=>(1+($ffgain / 100)),
					"roundmsg"=>"`!You know that Leowyatt is protecting you!",
					"schema"=>"module-charmshop"
		);
		apply_buff("leobuff",$leobuff);
		increment_module_pref("timestoday");
	} elseif ($op=="book") {
		output("`@You choose to look at The Book of Shadows.");
		output("`@Leowyatt leads you to his own personal library where a book is hidden inside a case.");
		output("`@You glance at it as Leowyatt turns the pages of the delicate book.");
		output("`@Your knowledge of the world has increased.");
		output("`n`n`!You have gained %s turns!",$ffgain);
		$session['user']['turns']+=$ffgain;
		increment_module_pref("timestoday");
	}
	addnav("Return");
	villagenav();
	page_footer();
}
?>