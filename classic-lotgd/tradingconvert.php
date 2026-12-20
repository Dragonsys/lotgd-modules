<?php
function tradingconvert_getmoduleinfo(){
	$info = array(
		"name"=>"Trading Converter",
		"version"=>"5.0",
		"author"=>"DaveS",
		"category"=>"Converter",
		"download"=>"",
		"prefs"=>array(
			"trading,title",
			"allprefs"=>"Preferences for trading,viewonly|",
		),	
	);
	return $info;
}
function tradingconvert_install(){
	module_addhook("superuser");
	$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
	$res = db_query($sql);
	for ($i=0;$i<db_num_rows($res);$i++){
		$row = db_fetch_assoc($res);
		$id=$row['acctid'];
		$allprefs=unserialize(get_module_pref('allprefs',"tradingconvert",$id));
		$allprefs['fox']=get_module_pref("fox","trading",$id);
		$allprefs['fish']=get_module_pref("fish","trading",$id);
		$allprefs['worms']=get_module_pref("worms","trading",$id);
		$allprefs['bat']=get_module_pref("bat","trading",$id);
		$allprefs['newt']=get_module_pref("newt","trading",$id);
		$allprefs['dog']=get_module_pref("dog","trading",$id);
		$allprefs['frog']=get_module_pref("frog","trading",$id);
		$allprefs['wort']=get_module_pref("wort","trading",$id);
		$allprefs['heads']=get_module_pref("heads","trading",$id);
		$allprefs['wool']=get_module_pref("wool","trading",$id);
		$allprefs['cloth']=get_module_pref("cloth","trading",$id);
		$allprefs['leather']=get_module_pref("leather","trading",$id);
		$allprefs['foxprice']=get_module_pref("foxprice","trading",$id);
		$allprefs['fishprice']=get_module_pref("fishprice","trading",$id);
		$allprefs['wormsprice']=get_module_pref("wormsprice","trading",$id);
		$allprefs['batprice']=get_module_pref("batprice","trading",$id);
		$allprefs['newtprice']=get_module_pref("newtprice","trading",$id);
		$allprefs['dogprice']=get_module_pref("dogprice","trading",$id);
		$allprefs['frogprice']=get_module_pref("frogprice","trading",$id);
		$allprefs['wortprice']=get_module_pref("wortprice","trading",$id);
		$allprefs['headsprice']=get_module_pref("headsprice","trading",$id);
		$allprefs['woolprice']=get_module_pref("woolprice","trading",$id);
		$allprefs['clothprice']=get_module_pref("clothprice","trading",$id);
		$allprefs['leatherprice']=get_module_pref("leatherprice","trading",$id);
		$allprefs['foxavail']=get_module_pref("foxavail","trading",$id);
		$allprefs['fishavail']=get_module_pref("fishavail","trading",$id);
		$allprefs['wormsavail']=get_module_pref("wormsavail","trading",$id);
		$allprefs['batavail']=get_module_pref("batavail","trading",$id);
		$allprefs['newtavail']=get_module_pref("newtavail","trading",$id);
		$allprefs['dogavail']=get_module_pref("dogavail","trading",$id);
		$allprefs['frogavail']=get_module_pref("frogavail","trading",$id);
		$allprefs['wortavail']=get_module_pref("wortavail","trading",$id);
		$allprefs['headsavail']=get_module_pref("headsavail","trading",$id);
		$allprefs['woolavail']=get_module_pref("woolavail","trading",$id);
		$allprefs['clothavail']=get_module_pref("clothavail","trading",$id);
		$allprefs['leatheravail']=get_module_pref("leatheravail","trading",$id);
		$allprefs['dailytrades']=get_module_pref("dailytrades","trading",$id);
		$allprefs['shop']=get_module_pref("shop","trading",$id);
		set_module_pref("allprefs",serialize($allprefs),"tradingconvert",$id);
	}
	output("`b`nPLEASE DO NOT UNINSTALL THIS MODULE YET.");
	output("`nYou should now UNINSTALL the OLD trading module.");
	output("`nAfter you have uninstalled the Old trading Module, Copy the new trading to your module directory and install it.");
	output("`nThen go to the grotto to Converters: Convert trading.`n`n`b");
	return true;
}
function tradingconvert_uninstall(){
	return true;
}
function tradingconvert_dohook($hookname,$args){
	switch($hookname){
		case "superuser":
			addnav("Converters");
			addnav("Convert trading","runmodule.php?module=tradingconvert&op=super");
		break;
	}
	return $args;
}
function tradingconvert_run(){
	global $session;
	$op = httpget('op');
	page_header("trading Converter");
	if ($op=="super"){
		$sql = "SELECT acctid FROM ".db_prefix("accounts")."";
		$res = db_query($sql);
		for ($i=0;$i<db_num_rows($res);$i++){
			$row = db_fetch_assoc($res);
			$id=$row['acctid'];
			$allprefs=get_module_pref("allprefs","tradingconvert",$id);
			set_module_pref("allprefs",$allprefs,"trading",$id);
		}
		output("Conversion Complete.  You may now Uninstall the trading Converter Module.");
		addnav("Navigation");
		addnav("Return to the Grotto","superuser.php");
		addnav("Manage Modules","modules.php");
		villagenav();
	}
page_footer();
}
?>