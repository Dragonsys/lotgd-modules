<?php
// translator ready
// mail ready
// addnews ready
function foursword_getmoduleinfo(){
	$info = array(
		"name"=>"Four Sword",
		"version"=>"V1.0",
		"author"=>"Soj Services w/ coding support from L and Kala of dragonprime.net",
		"category"=>"Forest Specials",
		"download"=>"http://dragonprime.net/",
	);
	return $info;
}

function foursword_install(){
	module_addeventhook("forest", "return 100;");
	module_addeventhook("travel", "return 20;");
	return true;
}

function foursword_uninstall(){
	return true;
}

function foursword_dohook($hookname,$args){
	return $args;
}

function foursword_runevent($type,$link)
{
	global $session;
	output("`2You stumble across an empty field with an odd sword in the middle. A voice warns you that it is cursed.");
	output("`@You grab the sword out of it's pedastal, and find that you have morphed into FOUR VERSIONS OF YOURSELF!");
	if (getsetting("enablecompanions", true)) {
						apply_companion('blueusername', array(
							"name"=>"`1Blue ".$session['user']['name']."`0",
							"hitpoints"=>round($session['user']['hitpoints']*1,0)+0,
							"maxhitpoints"=>round($session['user']['maxhitpoints']*1,0)+0,
							"attack"=>round($session['user']['attack']*1,0)+0,
							"defense"=>round($session['user']['defence']*1,0)+0,
							"dyingtext"=>"`1The Blue one dies, and becomes one with your' soul again.`n",
							"abilities"=>array(
								"fight"=>true,
							),
							"ignorelimit"=>true, // Does not count towards companion limit...
						), true);
						apply_companion('redusername', array(
							"name"=>"`4Red ".$session['user']['name']."`0",
							"hitpoints"=>round($session['user']['hitpoints']*1,0)+0,
							"maxhitpoints"=>round($session['user']['maxhitpoints']*1,0)+0,
							"attack"=>round($session['user']['attack']*1,0)+0,
							"defense"=>round($session['user']['defence']*1,0)+0,
							"dyingtext"=>"`4The red one dies, and becomes one with your' soul again.`n",
							"abilities"=>array(
								"fight"=>true,
							),
							"ignorelimit"=>true, // Does not count towards companion limit...
						), true);
						apply_companion('purpleusername', array(
							"name"=>"`5Purple ".$session['user']['name']."`0",
							"hitpoints"=>round($session['user']['hitpoints']*1,0)+0,
							"maxhitpoints"=>round($session['user']['maxhitpoints']*1,0)+0,
							"attack"=>round($session['user']['attack']*1,0)+0,
							"defense"=>round($session['user']['defence']*1,0)+0,
							"dyingtext"=>"`5The purple one dies, and becomes one with your' soul again.`n",
							"abilities"=>array(
								"fight"=>true,
							),
							"ignorelimit"=>true, // Does not count towards companion limit...
						), true);
						
				}else{
				output("You can't lift the sword out of it's pedastal!");
				output("it seems you are not the hero it is looking for.");
				output("You leave the little forest, hoping to ever see this embarassing place again.");
				break;
			}

}

function foursword_run(){
}
?>
