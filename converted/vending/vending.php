<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function vending_getmoduleinfo(){
	$info = array(
		"name"=>"Vending Machine",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"1.0.1",
		"category"=>"Village Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/vending/vending.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Player finds a vending machine, and can get certain boons from the machine.",
			"settings"=>array(
				"cost"=>"Cost of a Soda from the Vending Machine,int|50",
			),
			"prefs"=>array(
				"count"=>"Has user had a soda today?,bool|0",
			),
		);
	return $info;
}
function vending_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 gave the event 50, or 0 once the player had bought a soda
	// today; the collect-events hook below does that on every draw.
	module_addeventhook("village","return 50;");
	module_addhook("newday");
	module_addhook("collect-events");
	return true;
}
function vending_uninstall(){
	return true;
}
function vending_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "newday":
			set_module_pref("count",0,"vending");
			break;
		case "collect-events":
			// Give this event the chance 1.1.2's computed event chance gave it (0 once a soda was bought today, else
			// 50), then share the draw out again as module_collect_events() does. A blocked event (rawchance 0)
			// stays at 0.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'vending' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = ((int)get_module_pref("count","vending") ? 0 : 50);
					$changed = true;
				}
			}
			if ($changed) {
				$sum = 0;
				foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
				foreach ($args as $index=>$event) {
					if (!is_array($event)) continue;
					$raw = $event['rawchance'] ?? 0;
					if ($sum == 0) {
						$args[$index]['normchance'] = 0;
					} else {
						$args[$index]['normchance'] = round($raw/$sum*100,3);
						if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
					}
				}
			}
			break;
	}
	return $args;
}
function vending_runevent($type){
	global $session;
	$op = httpget('op');
	$cost = max(0, (int)get_module_setting("cost","vending"));
	$session['user']['specialinc'] = "";
	$from = "village.php?";
	$str1 = translate_inline("`@more than enough gold for a soda");
	$str2 = translate_inline("`@just enough gold for a soda");
	$str3 = translate_inline("`@not enough gold for a soda");
		if ($session['user']['gold'] > $cost){
			$str = $str1;
			$nav = 1;
		}elseif($session['user']['gold'] == $cost){
			$str = $str2;
			$nav = 1;
		}else{
			$str = $str3;
			$nav = 0;
		}
	switch ($type){
		case "village":
			switch ($op){
				case "":
					$session['user']['specialinc'] = "module:vending";
					output("`@In the center of %s Square, you see a rather large vending machine.",$session['user']['location']);
					output("You wander over, and then thumb through the cash in your pocket.");
					output("You see a small sign stating, \"`2Sodas for `^%s `2Gold\"`@",$cost);
					output("Rifling in your pocket, you notice that you have `^%s `@Gold.",$session['user']['gold']);
					output("Which is %s`@.",$str);
					if ($nav == 1) addnav("Acquire Soda",$from."op=vend");
					addnav("Walk Off",$from."op=quit");
					break;
				case "vend":
					$session['user']['specialinc'] = "";
					// 1.1.2 did not check the gold again here. A player who no longer has the price (another tab)
					// would have gone below 0 gold, which the database refuses.
					if ($session['user']['gold'] < $cost){
						output("`@You rifle through your pockets again and find you cannot afford a soda after all, so you walk away from the Vending Machine.");
						break;
					}
					$session['user']['gold']-=$cost;
					set_module_pref("count",1,"vending");
					output("`@You insert `^%s `@Gold into the Vending Machine.",$cost);
					output("You hear the clanking around, and then a long buzzing noise.");
					switch (e_rand(1,5)){
						case 1:
						$val = (int)round($session['user']['maxhitpoints']/max(1, (int)$session['user']['level']));
							output("`@The can hits the bottom of the Vending Machine, and explodes.");
							output("A shard of metal comes out, and strikes you.");
							output("You lose `\$%s `@Hitpoints.",$val);
							$session['user']['hitpoints']-=$val;
							if ($session['user']['hitpoints'] < 1) $session['user']['hitpoints'] = 1;
							debuglog("lost $val hitpoints to exploding can.");
							break;
						case 2:
							output("`@The can hits the bottom of the Vending Machine, and you pick it up.");
							output("You pop it open, and see a tiny glimmer at the bottom of the can.");
							output("You quickly drain the soda, and see a `%GEM `@at the bottom.");
							$session['user']['gems']++;
							debuglog("got a gem from vending machine");
							break;
						case 3:
						$val = e_rand(1,3);
							output("`@The can hits the bottom of the Vending Machine, and you lift it out.");
							output("Drinking it quickly, the sugar and caffeine goes into your blood stream.");
							output("This makes you feel energetic, allowing for `#%s `@more Forest %s.",$val,translate_inline($val==1?"Fight":"Fights"));
							$session['user']['turns']+=$val;
							debuglog("got $val forest fights from vending machine");
							break;
						case 4:
						$val = $cost*(int)$session['user']['level'];
							output("`@You look down, and see no can drop out.");
							output("You swiftly kick the machine, and all of a sudden - gold starts pouring into the streets.");
							output("Quickly counting, you find `^%s `@Gold.",$val);
							$session['user']['gold']+=$val;
							debuglog("got $val gold from vending machine");
							break;
						case 5:
							output("`@You look down, and see no can fall out.");
							output("So, you pull out your `&%s `@and push it through the Vending Machine.",$session['user']['weapon']);
							output("From there, millions of cans pour out, crushing you instantly.");
							output("You peek your hand out from under the pile, and grab onto a small tree root.");
							output("You pull yourself out, badly bruised, and bleeding heavily.");
							output("You had survived death, but lost all of your gold on hand.");
							addnews("%s was crushed underneath a mountain of Soda Cans.",$session['user']['name']);
							$session['user']['hitpoints']=1;
							$session['user']['gold']=0;
							break;
					}
					break;
				case "quit":
					output("`@You look around, and trife in your pockets.");
					output("Not wishing to part with your gold, you put your pocketbook away, and walk away from the Vending Machine.");
					$session['user']['specialinc'] = "";
					break;
			}
		break;
	}		
}
