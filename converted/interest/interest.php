<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//How to increase/decrease Bonus Interest in a module:
//Add the following line to increase Bonus Interest by 1 percentage point:
//increment_module_pref("interest",1,"interest");
//Add the following line to decrease Bonus Interest by 1 percentage point:
//increment_module_pref("interest",-1,"interest");

function interest_getmoduleinfo(){
	$info = array(
		"name"=>"Bonus Interest",
		"version"=>"2.0.1",
		"author"=>"DaveS, idea by tarepanda<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/interest/interest.zip",
		"settings"=>array(
			"Bonus Interest,title",
			"Note: If you want to turn off the Standard Interest You will need to go set: Game Settings: Bank Settings: 'Over what amount of gold does the bank cease paying interest?' to 1,note",
			"newday"=>"Award Bonus Interest only on system newdays or every newday?,enum,0,System Newdays,1,Every Newday|0",
			"dk"=>"Reset Bonus Interest amount with each dk?,bool|0",
			// Resurrection defaults: 3 and 10000 (the original's 10% doubled the core's 1-10% daily rate).
			"max"=>"Max Bonus Interest Rate (%),int|3",
			"gib"=>"Over what amount of gold does the bank cease paying Bonus interest? (0 for unlimited),int|10000",
			"forest"=>"Chance to encounter Elessa the Banker in the forest:,range,1,100,1|100",
			"help"=>"Amount of gold needed to give Elessa to increment Bonus Interest?,int|300",
		),
		"prefs"=>array(
			"Bonus Interest Preferences,title",
			"paid"=>"Is player due their interest today if tied to system newday?,bool|0",
			"interest"=>"What bonus interest rate should the player receive today?,int|0",
			"forest"=>"Has the player had the forest encounter today?,int|0",
		),
	);
	return $info;
}
function interest_chance() {
	if ((int)get_module_pref("forest",'interest')==1) $ret=0;
	else $ret= (int)get_module_setting('forest','interest');
	return $ret;
}
function interest_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called interest_chance(); the collect-events hook
	// below now gives the event that same chance on every draw.
	module_addeventhook("forest","return 100;");
	module_addhook("footer-bank");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("dragonkill");
	module_addhook("collect-events");
	return true;
}
function interest_uninstall(){
	return true;
}
function interest_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "footer-bank":
			$op = httpget('op');
			if ((int)get_module_pref("interest")>0 && $op==""){
				output("`n`n`6You ask about your `iBonus Interest Rate`i and `@Elessa`6 tells you that currently you're at `^%s%%`6.",(int)get_module_pref("interest"));
			}
		break;
		case "newday-runonce":
			// Only on system new days (the setting, not a pref as in 1.1.2). Every player with a bonus rate becomes due,
			// including those who have no stored "paid" row yet (1.1.2 only updated existing rows, so they were never paid).
			if ((int)get_module_setting("newday","interest")==0){
				$table = db_prefix("module_userprefs");
				db_query("INSERT INTO $table (modulename,setting,userid,value) SELECT ?,?,userid,? FROM $table WHERE modulename=? AND setting=? ON DUPLICATE KEY UPDATE value=?",
					true, array("interest","paid","1","interest","interest","1"));
			}
		break;
		case "newday":
			if ((int)get_module_pref("paid")==1 || (int)get_module_setting("newday")==1){
				set_module_pref("paid",0);
				if ((int)get_module_pref("interest")>(int)get_module_setting("max")) set_module_pref("interest",(int)get_module_setting("max"));
				$interest=(int)get_module_pref("interest");
				if ($interest > 0) {
					output("`n`6Since you developed a relationship with the banker, you receive a special interest rate for today of `^%s%%`6.`n",$interest);
					$gold=(int)round(($interest/100)*(int)$session['user']['goldinbank']);
					$gib=(int)get_module_setting("gib");
					if ((int)$session['user']['goldinbank']>=$gib && $gib>0){
						output("Unfortunately, the bank will not pay Bonus Interest on accounts equal or greater than `^%s`6 to retain solvency.`n", $gib);
					}elseif ($gold>0){
						output("You gain `^%s gold`6 in interest today.`n",$gold);
						$session['user']['goldinbank']+=$gold;
					}else{
						output("Unfortunately, you don't have enough gold in the bank to earn any interest on.`n");
					}
				}
			}
			set_module_pref("forest",0);
		break;
		case "dragonkill":
			if ((int)get_module_setting("dk")==1) set_module_pref("interest",0);
		break;
		case "collect-events":
			// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
			// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'interest' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = max(0, min(100, interest_chance()));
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
function interest_runevent($type) {
	global $session;
	$op = httpget('op');
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:interest";
	$help = max(0, (int)get_module_setting("help","interest"));
	if ($op=="give"){
		$give=$help;
		if ((int)$session['user']['gold'] < $give) {
			// The gold was counted when she asked; this keeps the gift from ever taking more than the player has.
			output("`6You reach for your purse, but you no longer have `^%s gold`6 to give.`n`n`@'Never mind,'`6 says `@Elessa`6, and she wanders off.",$give);
			$session['user']['specialinc']="";
			return;
		}
		output("`6Feeling generous, you hand over `^%s gold`6 to `@Elessa`6 and she smiles.`n`n`@'Thank you!",$give);
		increment_module_pref("interest",1,"interest");
		$session['user']['gold']=max(0,(int)$session['user']['gold']-$give);
		if ((int)get_module_pref("interest","interest")==1) {
			output("I'm going to give you a special gift,' Elessa `6 explains. `@'I'm going to give a `iBonus Interest Rate`i to you.");
			output("Starting tomorrow, you'll gain an additional `^1%`@ interest on all the money you have in the bank.");
		}else{
			output("I'm going to increase your `iBonus Interest Rate`i another point,' Elessa `6 explains. `@'It's now up to `^%s%%`@!",(int)get_module_pref("interest","interest"));
		}
		if ((int)get_module_setting("dk","interest")==1) output("Remember, this Bonus Interest Rate will reset back to zero when you kill the `bGreen Dragon`b.");
		output("Thank you once again,'`6 she says.");
		output("`n`nIt seems like you've helped save the bank!");
		debuglog("incremented Bonus Interest Rate by giving $give gold to Elessa in the Forest.");
		addnews("%s `6 helped save the bank by giving money to `@Elessa`6.",$session['user']['name']);
		$session['user']['specialinc']="";
	}elseif($op=="dont"){
		output("`6Not feeling like you want to help a bank by giving it money, you decline to give any money.`n`n");
		if ((int)get_module_pref("interest","interest")>0) {
			output("`@'I'm very disappointed in you,'`6 says `@Elessa`6. `@'In fact, I think I'm going to decrease your Current Bonus Interest by a point.'");
			increment_module_pref("interest",-1,"interest");
			if ((int)get_module_pref("interest","interest")<=0) output("`n`n`6She hands you a slip of paper and you read that your Bonus Interest Rate is now zero.");
			else  output("`n`n`6She hands you a slip of paper and you read that your Bonus Interest Rate is now `^%s%%`6.",(int)get_module_pref("interest","interest"));
		}
		$session['user']['specialinc']="";
	}else{
		if ((int)$session['user']['gold']>=$help && (int)get_module_pref("interest","interest")<(int)get_module_setting("max","interest")){
			output("`6You are wandering through the forest when you see a forlorn-appearing woman pacing back and forth.");
			output("`n`n`#'What's the matter?'`6 you ask.");
			output("`n`nThe woman turns and you instantly recognize her as `@Elessa the Banker`6.  She looks at you for a second, almost as if she's questioning whether to tell you her problems or not.");
			output("She finally gives in and starts to tell you her story.");
			output("`n`n`@'I'm a little concerned about the bank's solvency.  One of our biggest investors has just withdrawn their funds. I'm trying to raise money.  Would you be willing to donate `^%s gold`@ to help?'`6 she asks.",$help);
			addnav("Give her the Gold", $from."op=give");
			addnav("Don't give her any Gold",$from."op=dont");
		}else{
			if ($help>250) $max=250;
			else $max=$help;
			$gold=(int)e_rand(1,max(1,$max));
			$session['user']['gold']+=$gold;
			if ((int)$session['user']['turns']>0) {
				$session['user']['turns']--;
				output("`6You find `^%s gold`6 scattered on the forest floor.  You `@spend a turn`6 picking up all the money.",$gold);
				debuglog("gained $gold gold by spending a turn picking up gold on the forest floor.");
			} else {
				// No turn left to spend (1.1.2 took one anyway, below 0).
				output("`6You find `^%s gold`6 scattered on the forest floor and pick up all the money.",$gold);
				debuglog("gained $gold gold picking up gold on the forest floor.");
			}
			$session['user']['specialinc']="";
		}
		set_module_pref("forest",1,"interest");
	}
}
function interest_run(){
}
