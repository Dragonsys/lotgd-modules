<?php

function yggdrasil_getmoduleinfo(){
	$info = array(
		"name"=>"Yggdrasil - The Tree Of Life",
		"author"=>"`6Chris Vorndran,(Ramius Crystals) `%K`1alisiin `6Modifications",
		"version"=>"1.01",
		"category"=>"Valhalla Specials",
		"download"=>"Contact Admin For Release",
		"description"=>"Gem Dump. Gem is traded for favor.",
		"settings"=>array(
			"Yggdrasil - General Settings,title",
				"take"=>"Take Torments/Turns in exchange for favor?,bool|0",
				"amnt"=>"How many torments/turns?<br> `iif above statement is true`i,int|1",
				"max"=>"How many gems can be given daily?,int|3",
				"range"=>"Which two numbers will the favor be chosen out of?,int|5-20",
				"Make sure that the above values is set up in a `^`ix-x`i`0 formula.,note",
				"where"=>"Where does it exist?,location|".getsetting("villagename",LOCATION_FIELDS),
			),
		"prefs"=>array(
			"Yggdrasil Prefs,title",
				"times"=>"How many times has this been used?,int|0",
			),
		);
	return $info;
}
function yggdrasil_install(){
	module_addhook("newday");
	module_addhook("village");
	module_addhook("changesetting");
	return true;
}
function yggdrasil_uninstall(){
	return true;
}
function yggdrasil_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "village":
			if ($session['user']['location'] == get_module_setting("where")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Yggdrasil, The Tree of Life","runmodule.php?module=yggdrasil&op=enter");
			}
			break;
		case "changesetting":
			if ($args['setting'] == "villagename"){
				if ($args['old'] == get_module_setting("where")){
					set_module_setting("where",$args['new']);
				}
			}
			break;
		case "newday":
			set_module_pref("times",0);
			break;
		}
	return $args;
}
function yggdrasil_run(){
	global $session;
	$op = httpget('op');
	$max = get_module_setting("max");
	$times = get_module_pref("times");
	page_header("Yggdrasil The Tree Of Life");
	addnav("Options");	
	switch($op){
		case "enter":
			if ($session['user']['gems'] >= 1){
				output("`)You see Yggdrasil, the Tree of Life, in front of you.");
				output("You begin to concentrate.");
				output("A flash of inspiration comes over you, and you approach the base of Yggdrasil.");
				output("A voice comes to you, apparently from nowhere...`n`n");
				if ($times < $max){
					output("\"`#Will you offer up a gem in homage to Odin?`)\"");
					addnav("Offer Gem","runmodule.php?module=yggdrasil&op=exchange");
				}else{
					output("You have already shown your devotion, noble warrior.");

				}
			}else{
				output("You have nothing to offer.");
				output("Noticing that you have no gems, you understand why you are unable to approach Yggdrasil.");
			}
			break;
		case "exchange":
			$d = httpget('d');
			switch($d){
				case "yes":
					$range = explode("-",get_module_setting("range"));
					$favor = e_rand($range[0],$range[1]);
					debug("Bottom ".$range[0]." Top ".$range[1]." Rand ".$favor);
					output("You place a gem from your pouch at the base of Odin, and praise him.");
					output("Instantly, you feel more power surging into you.");
					output("`n`nYou have gained `\$%s `)favor with `#Odin`)!",$favor);
					if (get_module_setting("take")){
						if ($session['user']['alive']){
							$session['user']['turns']-=get_module_setting("amnt");
							$turns = translate_inline(get_module_setting("amnt")==1?"Forest Fight":"Forest Fights");
						}else{
							$session['user']['gravefights']-=get_module_setting("amnt");
							$turns = translate_inline(get_module_setting("amnt")==1?"Gravefight":"Gravefights");
						}
						output("`n`nBut, you have lost `^%s `)%s!",
								get_module_setting("amnt"),
								$turns
							);
					}
					$session['user']['gems']--;
					$session['user']['deathpower']+=$favor;
					debuglog("traded 1 gem for $favor favor");
					$times++;
					set_module_pref("times",$times);
					break;
				case "no":
					output("`)You turn around, and begin to walk you.");
					output("`#Odin `)is quite displeased with you, and spits at your shadow.");
					break;
				default:
					output("You approach Yggdrasil warily.");
					output("You are inspired to place a gem at the base of Yggdrasil");
					output("as an offering to Odin.");
					addnav("Give Gem","runmodule.php?module=yggdrasil&op=exchange&d=yes");
					addnav("Don't Give Gem","runmodule.php?module=yggdrasil&op=exchange&d=no");
					break;
				}
			break;
		}
addnav("Leave");
if ($session['user']['alive']){
	villagenav();
}else{
addnav("Return to Valhalla","runmodule.php?module=valhalla&op=enter");

}
page_footer();
}
?>