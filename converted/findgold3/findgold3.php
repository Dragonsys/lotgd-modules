<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
# Intended to be an ADDITIONAL Find Gold forest event
function findgold3_getmoduleinfo(){
	$info = array(
		"name"=>"Find Gold III",
		"version"=>"2.0.1",
		"author"=>"`2Robert, `7based on Eric Stevens Findgold`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findgold3/findgold3.zip",
		"settings"=>array(
			"Find Gold III - forest event Settings,title",
			"mingold"=>"Minimum gold to find (multiplied by level),range,0,50,1|10",
			"maxgold"=>"Maximum gold to find (multiplied by level),range,20,150,1|50"
		),
	);
	return $info;
}
function findgold3_install(){
	module_addeventhook("forest","return 100;");
	module_addeventhook("travel","return 20;");
	return true;
}
function findgold3_uninstall(){
	output("`^ Un-installing Find Gold III - a forest event module");
	return true;
}
function findgold3_dohook($hookname,$args){
	return $args;
}
function findgold3_runevent($type,$link){
	global $session;
	$min = $session['user']['level']*(int)get_module_setting("mingold");
	$max = $session['user']['level']*(int)get_module_setting("maxgold");
	$gold = (int)e_rand($min, $max);
	switch(e_rand(1,12)){
		case 1: output("`n`n`2 A small boy who is lost in the forest gives you`^ %s gold`2  for escorting him back home.`0", $gold); break;
		case 2: output("`n`n`2 You scare off a bandit who is beating up a Merchant.`n`n The grateful Merchant rewards you with `^ %s gold`2!`0", $gold); break;
		case 3: output("`n`n`2 A Merchant's cart has a broken wheel, you offer your time to assist in repairs. `n`n The Merchant gives you `^ %s gold `2 for your assistance.`0", $gold); break;
		case 4: output("`n`n`2 A wounded Warrior offers you `^ %s gold `2to escort him to a Healers Hut.`n`n You gladly accept and hope he will do the same for you one day.`0", $gold); break;
		case 5: output("`n`n`2 You see travelers being robbed, you scare off the bandit and the travelers reward you with %s gold!`0", $gold); break;
		case 6: output("`n`n`2 You found an old chest under some shrubbery.`n`n Opening it you discover`^ %s gold`2.`0", $gold); break;
		case 7: output("`n`n`2 Near a sign post you discover a fallen Warrior who still has her pouch. `n`n Opening the pouch you find`^ %s gold `2within it.`0", $gold); break;
		case 8: output("`n`n`2 You escort a Maiden to her parents Hovel in the forest, they reward you with`^ %s gold`2.`0", $gold); break;
		case 9: output("`n`n`2 Travelers reward you with`^ %s gold `2for escorting them to their destination.`0", $gold); break;
		case 10: output("`n`n`2 You found an Abandoned Hovel.`n`n Searching the place, you discover a hidden pouch with `^ %s gold `2in it.`0", $gold); break;
		case 11: output("`n`n`2 A Warrior with a fatal wound hands you her pouch.`n`n Sadly, she passes on before she can tell you what to do with the `^ %s gold `2in it.`0", $gold); break;
		case 12: output("`n`n`2 A Farmboy offers you `^ %s gold `2if you teach him how to defend himself.`n`n You cheerfully accept his payment and teach him a trick or two.`0", $gold); break;
	}
	$session['user']['gold']+=$gold;
	debuglog("received $gold gold from Find Gold III event");
}
function findgold3_run(){
}
