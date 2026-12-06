<?php


function heididonateall_getmoduleinfo(){
    $info = array(
        "name"=>"Heidi Donate All",
        "version"=>"1.0",
        "author"=>"Qwyxzl",
        "category"=>"Village",
        "download"=>"http://www.geocities.com/qwyxzl/heididonateall.zip",
        "requires"=>array(
			"heidi"=>"1.0|core module"
		),
        "settings"=>array(
        	"Total donation - Settings,title",
        	"dkmin"=>"At what dk can a player donate all their money?,int|0",
			"levelmin"=>"At what level can a player donate all their money?,range,1,15,1|10",
			"dkmax"=>"At what dk does the option to donate all their money disappear(0 for never)?,int|0"
        )
    );
    return $info;
}


function heididonateall_install(){	
	module_addhook("footer-heidi");
    return true;
}


function heididonateall_uninstall(){
    return true;
}


function heididonateall_dohook($hookname,$args){
    switch($hookname){
		case "footer-heidi":
			if(heididonateall_available()){
				addnav("Donate all", "runmodule.php?module=heididonateall&op=confirm");
			}
			break;
	}
	return $args;
}


function heididonateall_available(){
	global $session;
	$dk = $session['user']['dragonkills'];
	$min = get_module_setting("dkmin");
	$max = get_module_setting("dkmax");
	
	if($max != 0){
		if($min < 0){
			$min = 0;
		}
		if($max < $min){
			return false;
		}
		if($dk < $min){
			return false;
		}
		if($dk == $min){
			if($dk < get_module_setting("levelmin")){
				return false;
			}
		}
		if($dk > $max){
			return false;
		}
	}
	return true;
}


//most of the output from this section comes straight from Heidi
function heididonateall_buff($donation){
	global $session;

	//copied from heidi
	$addgold=get_module_pref("heidi", "addgold");
	$addgold*=round(min(1,$session['user']['dragonkills'])*max(1,$session['user']['dragonkills']*0.5/$session['user']['maxhitpoints']));
	$addgold-=max(1000,$session['user']['maxhitpoints']);
	if ($addgold<=0) $addgold=10*$session['user']['level'];
	
	if($donation >= $addgold){
		output("`7Heidi concentrates on a small candle for several moments, whispering words you cannot understand.`n`n");
		output("\"`&Somewhere, come the morning fair, someone less fortunate shall wake up with a gift of gold.`7`n`n");
		output("`&The pleasure in giving, be within you today!`7\" she exclaims.`n`n");
		$rounds = 15;
		for($x = 1000; $x < 1000000; $x *= 10){
			$temp = min(10, floor($donation / $x));
			$donation -= $temp * $x;
			$rounds += $temp;
		}
		//stays heidi so you cant double dip this buff
		apply_buff('heidi', array(
			"name"=>"`QUnselfishness`0",
			"rounds"=>$rounds,
			"defmod"=>1.05,
			"survivenewday"=>1,
			"roundmsg"=>"`QGiving to others makes you feel empowered.`0",
			"schema"=>"module-heidi",
		));
	}else if($donation > 0){
		output("`7Heidi concentrates on a small candle for several moments, whispering words you cannot understand.`n`n");
		output("\"`&Your donation is appreciated, child. But it is not enough for thee to be granted a boon.`7\"`n`n");
		output("\"`&Somewhere, come the morning fair, someone less fortunate shall wake up with a gift of gold.`7\" she exclaims.`n`n");
	}else{
		output("`7Heidi eyes you with concern.`n`n");
		output("\"`&Child, ye be trying to give, when ye have not the affluence to give.`7`n`n");
		output("`&Take comfort, for the mother sees inside thy heart today.`7\"`n`n");
		output("You're not so sure you understand who this mother is, but you realize that you haven't enough gold to donate what the well requests, and so you leave quietly.`n`n");
	}
}


function heididonateall_run(){
	global $session;

	page_header("Heidi's Place");
	switch(httpget('op')){
		case "confirm":
			output("`7\"`&Are you sure that you really want to donate all of your money, my child? You will have three choices.`7\"");
			output("`n`n\"`&You may donate all the money you have on hand.`7\"");
			output("`n`n\"`&You may donate all the money you have in the bank.`7\"");
			output("`n`n\"`&You may donate all the money you have, both on hand and in the bank.`7\" Heidi says.");
			addnav("On hand", "runmodule.php?module=heididonateall&op=hand");
			addnav("Bank", "runmodule.php?module=heididonateall&op=bank");
			addnav("All", "runmodule.php?module=heididonateall&op=all");
			addnav("Don't donate", "runmodule.php?module=heidi&op=");
			break;
		case "hand":
			heididonateall_buff($session['user']['gold']);
			$session['user']['gold'] = 0;
			addnav("Continue", "runmodule.php?module=heidi&op=");
			break;
		case "bank":
			heididonateall_buff($session['user']['goldinbank']);
			$session['user']['goldinbank'] = 0;
			addnav("Continue", "runmodule.php?module=heidi&op=");
			break;
		case "all":
			heididonateall_buff($session['user']['gold'] + $session['user']['goldinbank']);
			$session['user']['gold'] = 0;
			$session['user']['goldinbank'] = 0;
			addnav("Continue", "runmodule.php?module=heidi&op=");
			break;
	}
	page_footer();
}


?>