<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
History Log:
 v1.0:
 o Stable
 v1.1:
 o REINSTALL IMMEDIATELY!!!
*/
function madhatter_getmoduleinfo(){
	$info = array(
		"name"=>"The Mad Hatter",
		"version"=>"2.0.2",
		"author"=>"CortalUX<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/madhatter/madhatter.zip",
		"settings"=>array(
			"Mad Hatter - Settings,title",
			"cost"=>"How much gold should it cost at the least for this hatter to increase your hat?,int|1900",
			"fail"=>"Chance for the hat to 'fail'?,range,1,100,1|20",
		),
		"prefs"=>array(
			"Mad Hatter - Preferences,title",
			"hatter"=>"Seen the mad hatter?,bool|0",
			// The forest encounter id of the fight this player was handed (empty when none).
			"encounter"=>"Fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function madhatter_chance() {
	global $session;
	if ((int)get_module_pref('hatter','madhatter',$session['user']['acctid'])==1) return 0;
	return 100;
}

function madhatter_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called madhatter_chance(); the collect-events hook below
	// now gives the event that same chance (0 or 100) on every draw.
	module_addeventhook("forest","return 100;");
	module_addhook("newday");
	module_addhook("collect-events");
	// The fight runs on the forest's own combat route; these hooks add the hatter's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	return true;
}

function madhatter_uninstall(){
	return true;
}

/** Hand the fight to the forest. False (nothing stored) when the forest would not start one now. */
function madhatter_startfight(): bool {
	global $session;
	require_once("lib/forest_combat.php");
	// The event ends here: the forest's combat route refuses to run while an event is pending.
	$session['user']['specialinc'] = "";
	try {
		// The forest's own entry check: signed in, alive, hitpoints above 0, no event, no stored fight.
		resurrection_forest_state(true);
	} catch (DomainException $e) {
		return false;
	}
	$level = (int)$session['user']['level']-1;
	if ($level<=0) $level=1;
	$health = max(1, (int)round($session['user']['maxhitpoints']*0.75,0));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("`@Mad Hatter`0"),
		"creaturelevel"=>$level,
		"creatureweapon"=>translate_inline("`^G`@i`^g`@a`^n`@t`^i`@c `^H`@a`^t"),
		"creatureattack"=>(int)$session['user']['attack'],
		"creaturedefense"=>(int)$session['user']['defense'],
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		// The original paid no experience and its own gold (paid by the victory hook).
		"creaturegold"=>0,
		"creatureexp"=>0,
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>translate_inline("Slaying the Mad Hatter earns you no extra turn."),
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "madhatter");
	return true;
}

/** Whether the battle that just ended is the fight this module handed to the forest. */
function madhatter_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "madhatter");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the fight was won (the gem roll follows the victory hook). */
function madhatter_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function madhatter_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
			set_module_pref("hatter",0,"madhatter");
			// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
			$encounter = (string)get_module_pref("encounter", "madhatter");
			if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
				clear_module_pref("encounter", "madhatter");
			}
		break;
		case "collect-events":
			// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
			// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'madhatter' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = max(0, min(100, madhatter_chance()));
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
		case "battle-victory":
			if (!madhatter_isours($args)) break;
			clear_module_pref("encounter", "madhatter");
			madhatter_won(true);
			output("`n`6The Mad Hatter lies slain... you'll stick to Deimos next time!`n");
			if ($session['user']['hitpoints'] <	$session['user']['maxhitpoints']) $session['user']['hitpoints']=$session['user']['maxhitpoints'];
			addnews("`%%s`@ slew the `7Mad Hatter`@, and found a pile of gold in his hat!",$session['user']['name']);
			$gold = e_rand(1500,3000);
			output("`n`@Liking his hat, you pick it up and some gold falls out!!`n`^You gain `&%s`^ gold!",$gold);
			output("While walking to the village, you see some mushrooms.... they taste great, and you feel healthy.`n");
			debuglog("gained gold when they slew the mad hatter",false,false,"madhatter",$gold);
			$session['user']['gold']+=$gold;
		break;
		case "battle-defeat":
			if (!madhatter_isours($args)) break;
			clear_module_pref("encounter", "madhatter");
			// The death, gold and experience loss and the news line are the forest's.
		break;
		case "alter-gemchance":
			// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows to "never".
			if (madhatter_won()) {
				madhatter_won(false);
				$args['chance'] = 2147483647;
			}
		break;
		case "creatureportrait":
			// The battle card: the hatter has no portrait of his own; show the humanoid fallback while his fight is this
			// player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
			$creature = $args['creature'] ?? array();
			// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
			// carry this module's encounter id too, as the newday hook checks.
			$encounter = (string)get_module_pref("encounter", "madhatter");
			if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
				(string)($creature['creatureid'] ?? '') === '2147483647' &&
				$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
				$args['type'] = 'humanoid';
			}
		break;
	}
	return $args;
}

function madhatter_runevent($type) {
	global $session;
	$session['user']['specialinc']="module:madhatter";
	$op = (string)httpget('op');
	if ($op=='' || $op=='search') {
		set_module_pref("hatter",1,"madhatter");
		output("`7Stumbling around the forest, you hear a kind of manic giggling...`n");
		output("Looking around, you see a strange little dwarf all dressed in green... with a gigantic hat!`n");
		output("As you slowly edge away, he notices you and begins to talk..`n`3\"`&I'm much better than Deimos! He is to me as a flea! Give me yer gold, because this is getting pretty old, and I see that you don't trust me!`3\"");
		addnav("Edge away again..","forest.php?op=edge");
		// The optional Haberdasher tie-in (haberdasher is not part of Resurrection; without it there is no hat to buy).
		if (is_module_active('haberdasher')) {
			addnav("Buy a hat..","forest.php?op=hatbuy");
		}
		addnav("Attack!","forest.php?op=attack");
	} elseif ($op=='edge') {
		madhatter_edge();
	} elseif ($op=='hatbuy' && is_module_active('haberdasher')) {
		madhatter_hatbuy();
	} elseif ($op=='attack') {
		madhatter_battle();
	} else {
		// No other step: the event ends.
		$session['user']['specialinc']="";
	}
}

function madhatter_edge() {
	global $session;
	output("`6Thinking the madhatter to be a psycho, you slowly edge away..`n");
	$num = e_rand(1,10);
	switch ($num) {
		case "1":
		case "2":
		case "3":
		case "4":
			switch (e_rand(1,3)) {
				case "1":
					$session['user']['gold']=0;
					$session['user']['gems']++;
					output("`@He notices you ignoring him, and hits you over the head... everything turns dark..");
					output("`nWaking up, all your gold is gone, and you have a hard stone, pressing against you in your shoe...");
					output("`nLooking in your shoe, it's a Gem!");
					debuglog("gained a Gem and lost all gold when they attempted to edge away from the mad hatter",false,false,"madhatter",0);
				break;
				case "2":
					$session['user']['gold']=100;
					$session['user']['gems']++;
					output("`@He notices you ignoring him, and drops a hundred gold in his rush to hit you over the head... everything turns dark..");
					output("`nWaking up, all your gold is gone except that hundred gold, and you have a hard stone, pressing against you in your shoe...");
					output("`nLooking in your shoe, it's a Gem!");
					debuglog("gained a Gem and lost all gold except 100 when they attempted to edge away from the mad hatter",false,false,"madhatter",0);
				break;
				case "3":
					$session['user']['gold']=0;
					$session['user']['gems']=0;
					output("`@He notices you ignoring him, and hits you over the head... everything turns dark..");
					output("`nWaking up, everything is gone...");
					debuglog("lost all gold and gems when they attempted to edge away from the mad hatter",false,false,"madhatter",0);
				break;
			}
			$session['user']['specialinc']="";
		break;
		case "5":
		case "6":
		case "7":
			output("`@The mad hatter notices you walking away, and attacks!");
			madhatter_battle();
		break;
		case "8":
		case "9":
		case "10":
			output("`@He notices you ignoring him, and rushes to whack you.. flying off, you land in a river..");
			output("Harming yourself, you stamp on a shiny stone while getting out.. `%It's a Gem!");
			$session['user']['gems']++;
			$session['user']['hitpoints']=5;
			debuglog("lost all hitpoints except 5 when they attempted to edge away from the mad hatter. The user then gained a gem",false,false,"madhatter",1);
		break;
	}
}

function madhatter_hatbuy() {
	global $session;
	$num = e_rand(1,100);
	$chance = (int)get_module_setting('fail','madhatter');
	if ($session['user']['gold']<(int)get_module_setting('cost','madhatter')) {
		output("`@The Mad Hatter`3 shrieks, \"`&THAT ISN'T ENOUGH GOLD FOR A HATTY HAT HAT!!`3\"`n");
		madhatter_battle();
	} else {
		if ($num<=$chance) {
			output("`@The Mad Hatter`3 attempts to increase your hat size... and fails!`nNot wanting to anger him, you comment that it's very nice..");
			$losepercent=5;
			$hatgold=(int)get_module_pref("hatgold",'haberdasher');
			if (($losepercent > 0) && ($hatgold > 0)){
				$losepercent/=100;
				$loseamount=(int)floor($hatgold*$losepercent);
				$hatgold-=$loseamount;
				if ($hatgold <= (int)get_module_setting("lowesthat",'haberdasher')) {
					output("`n`nOnce you are far enough away from the Mad Hatter, you remove your hat.. it's rubbish!");
					$hatgold = 0;
				}else{
					output("`n`nOnce you are far enough away from the Mad Hatter, you look at your hat.. it's not too bad...");
				}
				set_module_pref("hatgold",$hatgold,'haberdasher');
			}
		} else {
			output("`@The Mad Hatter`3 attempts to increase your hat size... and succeeds!`nGrinning, you comment that it's very nice..");
			$gold=(int)get_module_pref("hatgold","haberdasher")+(int)$session['user']['gold'];
			$base=(float)get_module_setting("sizebase","haberdasher");
			$start=(float)get_module_setting("lowesthat","haberdasher");
			// log() of 0 or a base of 1 would divide by zero (an Error on PHP 8): no hat size then.
			if ($gold < $start || $gold <= 0 || $start <= 0 || $base <= 0 || $base == 1) {
				$hatsize=0;
			} else {
				$hatsize = (int)floor((log($gold)-log($start))/log($base))+1;
			}
			if ($hatsize == 0) {
				set_module_pref("hatgold",0,"haberdasher");
			}
			set_module_pref("hatsize",$hatsize,"haberdasher");
			output("`n`nOnce you are far enough away from the Mad Hatter, you look at your hat.. it's not too bad...");
		}
		$session['user']['gold']=0;
	}
}

function madhatter_battle() {
	global $session;
	// The fight is handed to the forest: this page ends the event and links to the forest's fight page.
	if (!madhatter_startfight()) {
		// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
		output("`n`@The Mad Hatter suddenly giggles, claps his hat onto his head and skips off into the trees.`n");
		addnav("Return to the forest","forest.php");
	} else {
		addnav("Fight the Mad Hatter","forest.php?op=fight");
	}
}

function madhatter_run(){
}
