<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function newbiepaycheck_getmoduleinfo(){
	$info = array(
		"name"=>"Newbie Paycheck",
		"author"=>"Maynard Price<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newbiepaycheck/newbiepaycheck.zip",
		"category"=>"Newday",
		"description"=>"Give new players a daily paycheck that gets smaller over time",
		"settings"=>array(
			"Newbie Paycheck Settings,title",
			"payment1"=>"How much gold per level per day for age interval 1-5?,int|125",
			"payment2"=>"How much gold per level per day for age interval 6-10?,int|100",
			"payment3"=>"How much gold per level per day for age interval 11-15?,int|75",
			"payment4"=>"How much gold per level per day for age interval 16-20?,int|50",
			"turns"=>"A player with more than this many turns on a new day gets a check,int|6",
			"gamename"=>"The acronym of your game which is displayed once to new players,text|LoGD",
			"dk"=>"Only players at or lower than this many dks will get the paycheck,int|4",
		),
	);
	return $info;
}

function newbiepaycheck_install(){
	module_addhook("newday");
	return true;
}

function newbiepaycheck_uninstall(){
	return true;
}

function newbiepaycheck_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "newday":
		if($session['user']['age'] == 1 && $session['user']['dragonkills'] == 0){
				$gamename = get_module_setting("gamename");
				output("Welcome to %s! Because you are new, you will recieve a paycheck to help you along. Don't get too dependant on it though, as it will decrease over time.",$gamename);	
		}
	if($session['user']['dragonkills'] <= (int)get_module_setting("dk")){
	
		if((int)get_module_setting("turns") < $session['user']['turns']){
			$pay1 = (int)get_module_setting("payment1");
			$pay2 = (int)get_module_setting("payment2");
			$pay3 = (int)get_module_setting("payment3");
			$pay4 = (int)get_module_setting("payment4");			
				if($session['user']['age'] <= 6){
					$newgold1 = max(0, (int)$session['user']['gold'] + (int)$session['user']['level'] * $pay1);
					$session['user']['gold'] = $newgold1;
					output("You recieve your daily paycheck of %s gold, you now have %s gold.",$pay1,$newgold1);
				}
				elseif($session['user']['age'] <= 11){
					$newgold2 = max(0, (int)$session['user']['gold'] + (int)$session['user']['level'] * $pay2);
					$session['user']['gold'] = $newgold2;
					output("You recieve your daily paycheck of %s gold, you now have %s gold.",$pay2,$newgold2);
				}
				elseif($session['user']['age'] <= 16){
					$newgold3 = max(0, (int)$session['user']['gold'] + (int)$session['user']['level'] * $pay3);
					$session['user']['gold'] = $newgold3;
					output("You recieve your daily paycheck of %s gold, you now have %s gold.",$pay3,$newgold3);
				}
				elseif($session['user']['age'] <= 21){
					$newgold4 = max(0, (int)$session['user']['gold'] + (int)$session['user']['level'] * $pay4);
					$session['user']['gold'] = $newgold4;
					output("You recieve your daily paycheck of %s gold, you now have %s gold.",$pay4,$newgold4);
				}
		}
		else {
			output("You don't get a paycheck after a ressurection!");
		}
	}
	break;
}
	return $args;
}
