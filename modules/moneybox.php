<?php

require_once("lib/villagenav.php");
require_once("lib/http.php");

function moneybox_getmoduleinfo(){
	$info = array(
		"name"=>"Money Box",
		"version"=>"D14-M05-Y2008",
		"author"=>"Dan Hall",
		"category"=>"Village",
		"download"=>"",
		"settings"=>array(
			"capacity"=>"How much money is needed before the box pays out,int|2000",
			"maxcapacity"=>"The maximum capacity of the Money Box,int|1000000",
			"contents"=>"Current contents of the box,int|0",
			"location"=>"Where does the Money Box appear?,location|".getsetting("villagename", LOCATION_FIELDS),
			"lastjackpot"=>"Last jackpot won,int|0",
			"lastwinner"=>"Name of the last jackpot winner|Nobody...yet",
			"moneyplayed"=>"Money parted from fools,int|0",
			"moneypaid"=>"Money paid out to lucky bastards,int|0",
			"moneykept"=>"Money removed from the economy,int|0",
		),
		//note to admins - don't screw with these prefs, they're only there so that we know whether to warn a player that someone else won the jackpot while they were playing
		"prefs"=>array(
			"playercontents"=>"Contents of the Money Box before this player played,int|0",
		),
	);
	return $info;
}
function moneybox_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("newday");
	return true;
}
function moneybox_uninstall(){
	return true;
}
function moneybox_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "village":
		if ($session['user']['location'] == get_module_setting("location")) {
			tlschema($args['schemas']['fightnav']);
			addnav($args['fightnav']);
			tlschema();
			addnav("Money Box","runmodule.php?module=moneybox&op=examine");
		}
		break;
   	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == get_module_setting("location")) {
				set_module_setting("location", $args['new']);
			}
		}
		break;
	}
	return $args;
}
function moneybox_run(){
	global $session;
	page_header("The Money Box");
	switch (httpget("op")){
		case "examine":
			// Tell the player what the deal with the Money Box is, and try to part them from their money
			$counter=number_format(get_module_setting("contents"));
			$maxcapacity=number_format(get_module_setting("maxcapacity"));
			output("`0A cheerful-looking man stands by an enormous metal cylinder with a hatch at the bottom.  A handful of flustered-looking contestants are gathered around the machine, pumping shiny silver Requisition tokens into the slots situated every few inches around its circumference.  The attendant looks up as you approach, and gives you a friendly grin.  \"Care to try?\" he asks.`n`nYou look at the contestants eagerly throwing their money into the box.  \"What's the deal?\" you ask.`n`n\"And you may well ask, my good man!  You may well ask indeed!\"  The man leads you over to the big metal container.  \"Every time a coin goes in, the counter down there increments.\" he points towards a large mechanical counter on the front of the machine, currently reading `b`$%s`b`0.  \"When the value on that counter exceeds the value on a hidden counter inside the machine, the hatch at the bottom of the machine opens up, and the last player who put in a coin gets absolutely `iflooded`i in Requisition tokens.\"  He chuckles heartily.  \"Of course, five per cent of the jackpot is kept inside the machine so there's a reason for other people to play, and another five per cent goes to my bank acc... um, charity.  The visible counter then gets reset to zero, and the hidden counter spins over to a new random number between one and %s.  So, there's up to %s lovely Requisition tokens to be won at any given time!  Well, do you fancy a go?\"`n`nYou eye the machine with suspicion and a little curiosity.", $counter, $maxcapacity, $maxcapacity);
			//add navs
			addnav("Sure, what can it hurt?","runmodule.php?module=moneybox&op=play");
			addnav("Gambling's a mug's game.  I'll give it a miss.","village.php");
			break;
		case "play":
			$counter=get_module_setting("contents");
			$counterdisplay=number_format($counter);
			$lastwinner=get_module_setting("lastwinner");
			$lastprize=get_module_setting("lastjackpot");
			$lastprizedisplay=number_format($lastprize);
			output("The counter reads `b`4%s`b`0.  The last winner was %s, who walked away with `b%s`b Requisition tokens.  How much do you want to play?`n",$counterdisplay, $lastwinner, $lastprizedisplay);
			// Add navs, making sure they've got enough money for each option
			if ($session['user']['gold'] > 1){
				addnav("1 Req","runmodule.php?module=moneybox&op=processplay&amt=1");
			}
			if ($session['user']['gold'] > 10){
				addnav("10 Req","runmodule.php?module=moneybox&op=processplay&amt=10");
			}
			if ($session['user']['gold'] > 100){
				addnav("100 Req","runmodule.php?module=moneybox&op=processplay&amt=100");
			}
			if ($session['user']['gold'] > 1000){
				addnav("1,000 Req","runmodule.php?module=moneybox&op=processplay&amt=1000");
			}
			if ($session['user']['gold'] > 10000){
				addnav("10,000 Req","runmodule.php?module=moneybox&op=processplay&amt=10000");
			}
			addnav("That's enough.","village.php");
			//synchronise counters
			set_module_pref("playercontents",get_module_setting("contents"));
			break;
		case "processplay":
			//how much did they put in?
			$played=httpget('amt');
			//take the money, add debug of said
			$session['user']['gold']-=$played;
			debuglog("put $played into the Money Box");
			//increment the contents
			set_module_setting("contents",get_module_setting("contents")+$played);
			//do the output message
			output("You put your money into the slot, and hear it hit the pile of money inside.  The counter increments with a soft click.`n`n");
			//update the record of how much in total has gone in
			set_module_setting("moneyplayed",get_module_setting("moneyplayed")+$played);
			//warn the player if another player has just won the jackpot
			if (get_module_setting("contents")<get_module_pref("playercontents")){
				$lastwinner=get_module_setting("lastwinner");
				$lastprize=get_module_setting("lastjackpot");
				$lastprizedisplay=number_format($lastprize);
				output("Moments later, you hear the hatch open on the opposite side of the machine.  %s has just put a coin in, and now the lucky sod is smirking over a pile of `b%s`b Requisition tokens!`n`n", $lastwinner, $lastprizedisplay);
			}
			//process a win
			if (get_module_setting("contents")>get_module_setting("capacity")){
				//figure out 90% of the pot, and call it prizepaid
				$prizepaid=floor(get_module_setting("contents")*0.9);
				$prizepaiddisplay=number_format($prizepaid);
				//tell the player how much they've won
				output("With a metallic WHOOSH, the hatch opens and a small mountain of Requisition tokens fall out of the machine!  Picking them all up, you count `b%s`b in total.`n`n",$prizepaiddisplay);
				//set the last-win information
				set_module_setting("lastjackpot",$prizepaid);
				set_module_setting("lastwinner",$session['user']['name']);
				//pay the player
				$session['user']['gold']+=$prizepaid;
				//figure out how much is left inside the machine
				$remainingmoney=floor(get_module_setting("contents")*0.05);
				set_module_setting("contents",$remainingmoney);
				//set a new capacity
				$newcapacity=e_rand(1,get_module_setting("maxcapacity"));
				set_module_setting("capacity",$newcapacity);
				//update master statistics
				set_module_setting("moneypaid",get_module_setting("moneypaid")+$prizepaid);
				//we can re-use the remainingmoney variable here, because it's five per cent of the capacity, same amount as the money left in
				set_module_setting("moneykept",get_module_setting("moneykept")+$remainingmoney);
				//create debuglog entry
				debuglog("won $prizepaid from the Money Box");
				//add news entry
				addnews("%s won %s Requisition at the Money Box.",$session['user']['name'],$prizepaiddisplay);
			}
			//Show the player the counter, regardless of whether they won or not, and update things so that their own modulepref counter is the same
			set_module_pref("playercontents",get_module_setting("contents"));
			$counter=get_module_setting("contents");
			$counterdisplay=number_format($counter);
			output("The counter now reads `b`4%s`b`0.`n`n",$counterdisplay);
			// Add the same navs again, making sure they've got enough money for each option
			if ($session['user']['gold'] > 1){
				addnav("1 Req","runmodule.php?module=moneybox&op=processplay&amt=1");
			}
			if ($session['user']['gold'] > 10){
				addnav("10 Req","runmodule.php?module=moneybox&op=processplay&amt=10");
			}
			if ($session['user']['gold'] > 100){
				addnav("100 Req","runmodule.php?module=moneybox&op=processplay&amt=100");
			}
			if ($session['user']['gold'] > 1000){
				addnav("1,000 Req","runmodule.php?module=moneybox&op=processplay&amt=1000");
			}
			if ($session['user']['gold'] > 10000){
				addnav("10,000 Req","runmodule.php?module=moneybox&op=processplay&amt=10000");
			}
			addnav("That's enough.","village.php");
			break;
	}
	page_footer();
}
?>