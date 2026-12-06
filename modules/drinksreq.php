<?php

function drinksreq_getmoduleinfo(){
	$info = array(
		"name"=>"Drink DK Requirement",
		"version"=>"1.0",
		"author"=>"Iori",
		"category"=>"Inn",
		"download"=>"On the Internet",
		"requires"=>array(
			"drinks"=>"- Exotic Drinks Module, distributed with Core",
		),
		"prefs-drinks"=>array(
			"Drink DK Requirement,title",
			"mindk"=>"Minimum DK required to purchase this drink,int|0",
			"maxdk"=>"Maximum DK before this drink is unavailable,int|0",
			"Leave as 0 to disable,note",
		),
	);
	return $info;
}

function drinksreq_install(){
	module_addhook("drinks-check");
	return true;
}

function drinksreq_uninstall() {
	return true;
}

function drinksreq_dohook($hookname,$args) {
	global $session;
	if ($hookname == "drinks-check") {
		$id=$args['drinkid'];
		$mindk = get_module_objpref("drinks",$id,"mindk");
		$maxdk = get_module_objpref("drinks",$id,"maxdk");
		if ($session['user']['dragonkills'] < $mindk || ($maxdk > 0 && $session['user']['dragonkills'] > $maxdk)) {
			blocknav("runmodule.php?module=drinks&act=buy&id=$id");
		}
	}
	return $args;
}
?>