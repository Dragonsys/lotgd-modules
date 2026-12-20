<?php
function arcadegame_getmoduleinfo(){
	$info = array(
		"name"=>"Arcade Game",
		"version"=>"0.7",
		"author"=>"Maeher",
		"category"=>"Inn",
		"download"=>"",
		"settings"=>array(
			"name"=>"Name of the Game,text|Space Invaders",
			"price"=>"Price for playing the game,int|10",
			"playcount"=>"Times the Arcade can be played per day,int|3",
			"minchange"=>"Minimum gold gained by hitting the machine.(multiplied by the users level),int|5",
			"maxchange"=>"Maximum gold gained by hitting the machine.(multiplied by the users level),int|15",
			"chance"=>"The chance of winning the Jackpot is 1/n,int|600",
			"jackpot"=>"The Jackpot,int|0",
	),
		"prefs"=>array(
			"played"=>"How many times did they play today?,int|0",
	),
	);
	return $info;
}

function arcadegame_install(){
	module_addhook("inn");
	module_addhook("newday");
	return true;
}

function arcadegame_uninstall(){
	return true;
}

function arcadegame_dohook($hookname,$args){
	switch($hookname){
		case "inn":
			if (!get_module_pref("guilt","breakin") || !get_module_setting("guilt","breakin")) {
				addnav("Arcade-Game");
				addnav(array("Play %s (`^%s gold`0)",get_module_setting("name"),get_module_setting("price")),"runmodule.php?module=arcadegame&op=play");
				addnav("Hit it!","runmodule.php?module=arcadegame&op=hit");
			}
			break;
		case "newday":
			set_module_pref("played",0);
			break;
	}
	return $args;
}

function arcadegame_run(){
	global $session;
	page_header("The Arcade Game");
	output("`)`b`cThe Arcade Game`c`b");
	switch (httpget("op")){
		case "play":
			if(get_module_pref("played") < get_module_setting("playcount")){
				if($session['user']['gold'] >= get_module_setting("price")){
					set_module_pref("played",get_module_pref("played")+1);
					$session['user']['gold']-=get_module_setting("price");
					set_module_setting("jackpot",get_module_setting("jackpot")+get_module_setting("price"));
					output("`n`c`%The jackpot is `^%s gold`%.`c`n`n",get_module_setting("jackpot"));
					if(e_rand(1,get_module_setting("chance"))==1){
						output("`%You play your best game ever.`n`n You win the `@`bJACKPOT`b`% of `^%s gold`%.",get_module_setting("jackpot"));
						$session['user']['gold']+=get_module_setting("jackpot");
						addnews("%s`@ has won the jackpot of `^%s gold`@ at the inn's arcade game.",$session['user']['name'],get_module_setting("jackpot"));
						set_module_setting("jackpot", 0);
					}else{
						$random=e_rand(1,8);
						switch($random){
							case 1:
								output("`%You are very bored.");
								if($session['user']['turns'] > 0){
									output("`n`%You lose a forestfight.");
									$session['user']['turns']--;
								}else{
								output("`n`%If you still had forestfights left, you would loose one.");
								}
								break;
							case 2:
								output("`%You feel energized by the stirring story of the Game.");
								output("`%You gain a forestfight.");
								$session['user']['turns']++;
								break;
							case 3:
								output("`n`%After a few minutes of playing, the game is over and you realize, you just payed for playing a demo-version.`n`nYou are very angry about that.");
								apply_buff('Videogame Rage',array(
									"name"=>"`#Videogame Rage",
									"rounds"=>15,
									"defmod"=>0.8,
									"atkmod"=>1.2,
									"roundmsg"=>"`#You are in a rage caused by Videogames.",
									"schema"=>"module-arcadegame",
									));
								break;
							default:
								output("`%You play the game, and for a few minutes you can flee the real life.");
						}
					}
					if(get_module_pref("played")>=get_module_setting("playcount")){
						output("`%`n`nWhen you walk away from the game, you bump into another guest and he spills his Ale over the machine.");
						output("`n`%You hear something sparkle inside the machine and you can smell smoke in the air. The game is dead.");
						output("`n`n`%Because Cedrik is not able to fix it, he places an `5'Out of order!'`%-sign on the machine.");
					}
					addnav(array("Play again (`^%s gold`0)",get_module_setting("price")),"runmodule.php?module=arcadegame&op=play");
				}else{
					output("`%You fumble in your pockets for `^10 gold`%. As your search does not succeed, you sadly walk away.");
				}
			}else{
				output("`%A sign on the arcade game reads `5'Out of order!'");
			}
			break;
		case "hit":
			output("`%You hit the machine hard.");
			if(get_module_pref("played")<get_module_setting("playcount")){
				$random=e_rand(1,6);
				switch($random){
					case 1:
						output("`%You hear some rattling from the machine and take a closer look at the change slot.");
						$gold = $session['user']['level']*e_rand(get_module_setting("minchange"),get_module_setting("maxchange"));
						if(get_module_setting("jackpot") < $gold){
							$gold = get_module_setting("jackpot");
						}
						if($gold > 0){
							output("`n`n`%You get `^%s gold`%.",$gold);
							$session['user']['gold']+=$gold;
							set_module_setting("jackpot",get_module_setting("jackpot")-$gold);
						}else{
							output("`n`n`%The change slot is empty. You are a bit dissapointed.");
						}
						addnav(array("Play %s (`^%s gold`0)",get_module_setting("name"),get_module_setting("price")),"runmodule.php?module=arcadegame&op=play");
						break;
					default:
						output("`%The screen flickers for a moment and then faints black. The game is dead.`nYou should walk away, before anybody notices.");
						output("`n`n`%As you stand by the bar looking very innocent, one of the guest complains about the broken game. `n Because Cedrik is not able to fix it, he places an `5'Out of order!'`%-sign on the machine.");
						set_module_pref("played",get_module_setting("playcount"));
						break;
				}
			}else{
				output("`n`n`%Nothing happens.");
			}
			break;
	}
	addnav("Hit it!","runmodule.php?module=arcadegame&op=hit");
	addnav("Back to the Inn","inn.php");
	page_footer();
}
?>