<?php
/*
Starbucks-Tim Hortons Coffee Shop
File Name:	coffeeshop.php
Author:	Gordo (Bradinn) - based upon coding from modules by Chris Vorndran (Sichae)
     modified by Derek Tombrello (RebelTaz)
Date:	Aug 09 2008
Version: 1.0 

From original tims.php module:
"Tim Hortons is a module put together from Player requests, looking for a little
home town flavour in their modules. This version incorporates Tim Hortons popular Roll Up
The Rim to Win contest. Various fixes in basic code as well as a new navigation structure.
Thanks to Sichae for his help and suggestions for writing cleaner code."

I (RebelTaz) edited this fantastic module to allow the option of naming the coffee house
either StarBucks or Tim Hortons since I was unfamiliar with the Tim Hortons franchise. In 
the process, I also noticed several errors in the original coding. First, there was a typo 
in the Half Dozen Glazed cost variable that resulted in a badnav.php error - on my server 
at least. Second, the cost of the Extra Large Double Double wasn't being deducted from your 
gold on hand. Finally, if you had less gold on hand than the minimum required to make a 
purchase, you were unable to play the Roll Up the Rim contest. I know that Starbucks doesn't 
have a Roll Up the Rim contest, but I liked that idea, so I left it.

*/
require_once("lib/http.php");
require_once("lib/villagenav.php");
function coffeeshop_getmoduleinfo(){
	$info = array(
		"name"=>"Coffee Shop",
		"author"=>"Bradinn mod by RebelTaz",
		"version"=>"1.1",
		//Note comments at top of code for credits and version information
		"category"=>"Village",
		"download"=>"http://www.RobotsAndComputers.com/LoGD/mods/coffeeshop.zip",
		"vertxtloc"=>"http://www.RobotsAndComputers.com",
		"settings"=>array(
			"Coffee Shop Module Settings,title",
				"shopname"=>"Name of the Coffee Shop,enum,0,Starbucks,1,Tim Hortons|0",
				"waitress"=>"Name of the waitress?,text|Betty",
				"allow"=>"Amount of visits to Coffee Shop allowed per day,int|1",
				"shoploc"=>"Where does Coffee Shop appear,location|".getsetting("villagename", LOCATION_FIELDS),
				"hook"=>"Hook to a single city?,bool|0",
				"(Select no to have Coffee Shop appear in all cities),note",
			),
			"prefs"=>array(
			"Coffee Shop Module Preferences,title",
				"times"=>"How many times has a coffee or doughnuts been bought today,int|0",
				"rollup"=>"roll up the rim to win,int|0",
			)
		);
	return $info;
}
function coffeeshop_install(){
	module_addhook("village");
	module_addhook("changesetting");
	module_addhook("newday");
	return true;
}
function coffeeshop_uninstall(){
	return true;
}
function coffeeshop_dohook($hookname,$args){
	global $session;
	$times=get_module_pref("times");

    if(get_module_setting("shopname")=="0"){
	$shopname = "Starbucks";
    }elseif (get_module_setting("shopname")=="1"){
	$shopname = "Tim Hortons";
    }

	switch($hookname){
	case "changesetting":
    if ($args['setting'] == "villagename") {
    if ($args['old'] == get_module_setting("shoploc")) {
       set_module_setting("shoploc", $args['new']);
       }
    }
    break;
  	case "village":
			tlschema($args['schemas']['marketnav']);
			addnav($args['marketnav']);
			tlschema();
			$shoploc = get_module_setting('shoploc');
			$hook = get_module_setting('hook');
			if (get_module_setting('hook')==0||get_module_setting('shoploc')==$session['user']['location']&&get_module_setting('hook')==1) {
				addnav(array("%s Coffee Shop",$shopname),"runmodule.php?module=coffeeshop&op=enter");
	}
        break;
    case "newday":
    	if ($times>0){
    output("`n`n`QYou feel the Caffeine of Starbucks coffee leave your body...`n");
		$times=get_module_pref("times");
        set_module_pref("times",0);
        break;
   }
}
return $args;
}
function coffeeshop_run(){
	global $session;
    $times = get_module_pref("times");
    $waitress = get_module_setting("waitress");
    $allow = get_module_setting("allow");
    $theygold = $session['user']['gold'];
    $theygems = $session['user']['gems'];
    $dbldblcost = 5*$session['user']['level'];
    $blksugcost = 10*$session['user']['level'];
    $icecapcost = 20*$session['user']['level'];
    $lattecost = 5*$session['user']['level'];
    $hafdozcost = 5*$session['user']['level'];
    $dozdgncost = 10*$session['user']['level'];
    $timbitcost = 20*$session['user']['level'];

    $op = httpget("op");

    if(get_module_setting("shopname")=="0"){
	$shopname = "Starbucks";
    }elseif (get_module_setting("shopname")=="1"){
	$shopname = "Tim Hortons";
    }

    page_header(array("%s Coffee Shop",color_sanitize($shopname)));
    
    if($op=="enter" && $times<$allow){
	   	output("`4 You step through the glass doors of the shop, and immediately the warm intoxicating aromas fill your nose.");
	   	output("`4 Warm soothing smell of coffee brewing in the vats, hot and fresh, and the warm baked goodness of doughnuts wafting through the air. `n`n");
		output("`7 Behind the counter a number of buxom young elven girls are waiting on customers. You step up to the counter and a lovely young elf approaches.");
		output("`7 Her nametag reads `\$%s`7 and she smiles a beaming smile at you.`n`n",$waitress);
		output("`Q\"How may I help you today?\"`4 She looks positively radiant about the idea of bringing you something from the vast selection.");
		addnav(array("Browse %s Menu",$shopname),"runmodule.php?module=coffeeshop&op=browse");
    }elseif ($op=="browse"){
		output("`4 On the wall above the counter sits a large menu.");
		output("`4 You glance up, taking in the vast array of items that await your pallet.");
		output("`\$ %s`4 watches you, waiting for your decision.`n`n",$waitress);
		output("`Q\"What can I get you today?\"`4 she asks you.");
		addnav("Coffee");
		addnav(array("C?Extra Large Double Double (`^%s gold`0)",$dbldblcost), "runmodule.php?module=coffeeshop&op=dbldbl");
		addnav(array("S?Black/triple sugar (`^%s gold`0)",$blksugcost),"runmodule.php?module=coffeeshop&op=blksug");
		addnav(array("L?Ice Cap (`^%s gold`0)",$icecapcost),"runmodule.php?module=coffeeshop&op=icecap");
		addnav(array("T?Non dairy, Non Fat Latte (`^%s gold`0)",$lattecost),"runmodule.php?module=coffeeshop&op=latte");
		addnav(array("C?1/2 Doz. Doughnuts (`^%s gold`0)",$hafdozcost), "runmodule.php?module=coffeeshop&op=hafdoz");
		addnav(array("S?1 Dozen Doughnuts (`^%s gold`0)",$dozdgncost),"runmodule.php?module=coffeeshop&op=dozdgn");
		addnav(array("L?Family pack of Doughnut Holes (`^%s gold`0)",$timbitcost),"runmodule.php?module=coffeeshop&op=timbit");
		addnav("Leave");
		villagenav();
	}elseif ($theygold<$dbldblcost and $op<>"rollup"){
		output("`\$ %s`4 looks at you with sympathy in her luminous eyes.`n",$waitress); 
		output("`Q \"I am so sorry, but you do not have enough Gold to afford the food here. You must have at least `%%s `Qgold for an coffee.",$dbldblcost);
		output("`4 She smiles sadly at you as she points you towards the door.");
		villagenav();
	}elseif ($times>=$allow and $op<>"rollup"){
		output("`4 \"I'm very sorry, but I am afraid that we have completely run out of Coffee and Doughnuts today.\"`n");
		output("`Q \"Perhaps you should try back tomorrow...\"");
		villagenav();
	}elseif ($op=="dbldbl"){
		output("`& \"One Extra Large Doube Double. Enjoy!\" `n`n");
		output("`7 `n`nYou suck back your Extra Large Double Double with pleasure.");
		output("`7 You feel ENERGIZED!`n");
		output("`7 You feel like you could face a few `@extra`7 monsters in the forest!`n`n");
		output("`7 You `@gain`7 THREE turns!");
		debuglog("gained turns from drinking a %s coffee",$shopname);
		$session['user']['turns']+=3;
		$session['user']['gold']-=$dbldblcost;
		$times=get_module_pref("times")+1;
        set_module_pref("times",$times);
        addnav("Roll up the rim","runmodule.php?module=coffeeshop&op=rollup");
        villagenav();
	}elseif ($op=="blksug"){
		output("`& \"One Extra Large Black coffee with triple sugar, this will keep you awake today! Enjoy!\" `n`n");
		output("`7 `n`nYou suck back your Extra Large Black coffee with triple sugar and can feel your heart beating in your chest.");
		output("`7 You feel Totally buzzed on caffeine!`n");
		output("`7 You feel like you could face a few `@extra`7 monsters in the forest! And with more strength!`n`n");
		output("`7 You `@gain`7 FIVE turns, and some hit points!");	
		debuglog("gained bonus from eating at %s",$shopname);
		$session['user']['turns']+=5;
		$session['user']['hitpoints']=($session['user']['hitpoints']*1.15);
		$session['user']['gold']-=$blksugcost;
		$times=get_module_pref("times")+1;
        set_module_pref("times",$times);
        addnav("Roll up the rim","runmodule.php?module=coffeeshop&op=rollup");
        villagenav();
	}elseif ($op=="icecap"){
		output("`& \"One %s Ice Cappucino, the perfect thing for a hot day of monster bashing! Enjoy!\" `n`n",$shopname);
		output("`7 `n`nSo deliciously cold......so wonderfully chocolatty. This is heaven in a glass!!!!");
		output("`7 You feel Like you could take on the world!`n");
		output("`7 You feel so refreshed you could face a few `@extra`7 monsters in the forest! And with more strength than ever!`n`n");
		output("`7 You `@gain`7 FIVE turns, and some hit points!");
		debuglog("gained bonus from eating at %s",$shopname);
		$session['user']['turns']+=5;
		$session['user']['hitpoints']=($session['user']['hitpoints']*2.15);
		$session['user']['gold']-=$icecapcost;
		$times=get_module_pref("times")+1;
        set_module_pref("times",$times);
        addnav("Roll up the rim","runmodule.php?module=coffeeshop&op=rollup");
        villagenav();
   	}elseif ($op=="latte"){
		output("`& \"One Non-Fat, Non Dairy Latte coming up! I guess you can order whatever you want to.\" `n`n");
		output("`7 `n`nYou sip your effeminate european coffee like a sandal wearing, tree hugging, dope smoking friend of nature that you must be, ordering a drink like that......You should be ashamed.");
		debuglog("gained bonus from eating at %s",$shopname);
		$session['user']['gold']-=$lattecost;
		$times=get_module_pref("times")+1;
        set_module_pref("times",$times);
        addnav("Roll up the rim","runmodule.php?module=coffeeshop&op=rollup");
        villagenav();
	}elseif ($op=="hafdoz"){
		output("`& \"One Half Dozen Doughnuts there Buddy. Enjoy!\" `n`n");
		output("`7 `n`nYou nibble your way through your doughnuts with extreme pleasure.");
		output("`7 You feel pleasantly sated`n");
		output("`7 You feel like you could face a few `@extra`7 monsters in the forest!`n`n");
		output("`7 You `@gain`7 THREE turns!");
		debuglog("gained bonus from eating at %s",$shopname);
		$session['user']['turns']+=3;
		$session['user']['gold']-=$hafdozcost;
		$times=get_module_pref("times")+1;
        set_module_pref("times",$times);
        villagenav();
	}elseif ($op=="dozdgn"){
		output("`& \"One dozen assorted doughnuts, always fresh at %s! Enjoy!\" `n`n",$shopname);
    		output("`7 `n`nYou work your way through the fresh doughnutty goodness with glee.");
		output("`7 You are on a complete sugar high!`n");
		output("`7 You feel like you could face a few `@extra`7 monsters in the forest! And with more strength!`n`n");
		output("`7 You `@gain`7 FIVE turns, and some hit points!");					
		debuglog("gained bonus from eating at %s",$shopname);
		$session['user']['turns']+=5;
		$session['user']['hitpoints']=($session['user']['hitpoints']*1.15);
		$session['user']['gold']-=$dozdgncost;
		$times=get_module_pref("times")+1;
        set_module_pref("times",$times);
        villagenav();
	}elseif ($op=="timbit"){
		output("`& \"One Family pack of %s Doughnut Holes! Enjoy!\" `n`n",$shopname);
		output("`7 `n`nYou don't know how you manage it, but you get them all down the family pack always looks so small on the shelf, but OOOOHHHH so very good!!!!");
		output("`7 You feel imbued with doughnutty goodness!`n");
		output("`7 You feel so well fed you could face a few `@extra`7 monsters in the forest! And with more strength than ever!`n`n");
		output("`7 You `@gain`7 FIVE turns, and some hit points!");	
		debuglog("gained bonus from eating at %s",$shopname);
		$session['user']['turns']+=5;
		$session['user']['hitpoints']=($session['user']['hitpoints']*2.15);
		$session['user']['gold']-=$timbitcost;
		$times=get_module_pref("times")+1;
        set_module_pref("times",$times);
        villagenav();
	}elseif ($op=="rollup"){
		output("`4 Once you finish your coffee, you carefully roll up the cups rim, looking for those happy little words that tell you......`n`n");
		debuglog("rolled up the rim to win");
        $rollup=(e_rand(1,10));
    	if ($rollup>=5){
		output("`& \"You are a WINNER!!!!!!!!!!!!!!!\" `n`n");
		output("`4 Congratulations, you are a winner in the %s Roll Up the Rim to Win contest!",$shopname);
		output("`4 You receive warm smiles from the counter girls.");
		output("`4 as they hand you your newly acquired winners buff.");
		$session['user']['spirits'] = 2;
		debuglog("gained coffee buff from drinking %s coffee, spirits set to 2.",$shopname);
        villagenav();        
			apply_buff('Coffee Shop',
				array(
					"name"=>(array("`^%s coffee",$shopname)),
					"rounds"=>20,
					"wearoff"=>"The caffeine slowly disappates in your blood...",
					"atkmod"=>.8,
					"defmod"=>1.6,
					"roundmsg"=>"`^You can feel the caffeine from the coffee in your blood and it empowers you!",
									)
						);
    }elseif ($rollup<5){
		output("`& \"Sorry, you are not a winner. Better luck next time\" `n`n");
		debuglog("was not a winner in Roll Up the Rim to Win");
        villagenav();
}
}
page_footer();
}
?>		