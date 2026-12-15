<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function taxation_getmoduleinfo(){
	$info = array(
		"name"=>"Taxation System",
		"version"=>"3.0.2",
		"author"=>"Sneakabout<br>Converted by Eric Baugh",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/taxation/taxation.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"settings"=>array(
			"Taxation System Settings,title",
			"taxon"=>"Is the tax active?,bool|0",
			"taxfree"=>"How much do you get tax-free?,int|5000",
			"lowrate"=>"What is the low rate (percentage)?,range,0,100,1|15",
			"highrate"=>"What is the high rate (percentage)?,range,0,100,1|30",
			"highlow"=>"What is the top limit for the low rate?,int|10000",
			"redistribution"=>"Is there an upper gold limit?,bool|0",
			"highestgold"=>"What is the gold limit?,int|25000",
			"taxman"=>"Is the taxman in the forest active?,bool|0",
			"rebate"=>"Is there a rebate?,bool|0",
		),
		"prefs"=>array(
            "taxavoidance"=>"Has this player avoided tax?,bool|0",
            "taxpaid"=>"How much tax has this player paid?,int|0",
            // The forest encounter id of the Tax Office Guard fight this player was handed (empty when none).
            "encounter"=>"Tax Office Guard fight in progress (forest encounter id),viewonly",
        )
	);
	return $info;
}

function taxation_install(){
	module_addeventhook("forest","return 100;");
	// 1.1.2's validatesettings hook no longer fires on Resurrection (its settings editor checks types only).
	module_addhook("newday");
	// The guard fight runs on the forest's own combat route; these hooks add the guard's own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("creatureportrait");
	return true;
}

function taxation_uninstall(){
	return true;
}

/** The townfinance module's treasury, when that module is active (it is not part of Resurrection). */
function taxation_treasury($change){
	if (!is_module_active("townfinance")) return;
	$totalcash=(float)get_module_setting("totalcash","townfinance");
	$totalcash+=$change;
	set_module_setting("totalcash",$totalcash,"townfinance");
}

/** A townfinance setting (notaxtown, hightaxtown), or "" when townfinance is not active. */
function taxation_townsetting($name){
	if (!is_module_active("townfinance")) return "";
	return (string)get_module_setting($name,"townfinance");
}

/** The player's home city from the cities module, or "" when cities is not active. */
function taxation_homecity(){
	if (!is_module_active("cities")) return "";
	return (string)get_module_pref("homecity","cities");
}

function taxation_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "newday":
		// Drop a mark left by a guard fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter","taxation");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter","taxation");
		}
		$taxon=(int)get_module_setting("taxon");
		if ($taxon==1) {
			$taxfree=(int)get_module_setting("taxfree");
			$highlow=(int)get_module_setting("highlow");
			$redistribution=(int)get_module_setting("redistribution");
			$highestgold=(int)get_module_setting("highestgold");
			$taxpaid=(int)get_module_pref("taxpaid");
			$rebate=(int)get_module_setting("rebate");
			// 1.1.2 left these unset on some paths and then read them.
			$taxloss=0;
			$taxrebate=0;
			$notax=0;
			// Without the cities and townfinance modules both sides were empty and compared equal, so every player
			// would have been both taxed extra and exempt; now only a real town match counts.
			$homecity=taxation_homecity();
			$hightaxtown=taxation_townsetting("hightaxtown");
			$notaxtown=taxation_townsetting("notaxtown");
			if ($homecity!="" && $homecity==$hightaxtown) {
				output("`n`^Because of your town's status, you have to pay extra tax!`n");
				$taxfree=0;
				$highlow=0;
			}
			if ($homecity!="" && $homecity==$notaxtown) {
				output("`n`^Because of your town's preferred status, you do not have to pay tax!`n");
				$notax=1;
			} elseif (($session['user']['goldinbank']<$taxfree)) {
				output("`n`7The taxman checks the bank and finds that you have no significant assets!");
				if ($rebate==1){
					$taxrebate=(int)round(min(max($taxpaid * 0.01,10),500));
					$session['user']['goldinbank']+=$taxrebate;
					output("`n`7You have been granted a tax rebate of %s!",$taxrebate);
					debuglog("gained $taxrebate gold from a tax rebate");
					$taxpaid-=$taxrebate;
				}
				set_module_pref("taxavoidance",0);
			} elseif ($session['user']['goldinbank']<$highlow) {
				$lowrate=(int)get_module_setting("lowrate");
				$taxablebalance=($session['user']['goldinbank']-$taxfree);
				$taxloss=(int)round(max(($taxablebalance * $lowrate * 0.01),2));
				output("`n`7The taxman checks the bank and finds that you have taxable assets! You are forced to pay %s gold into the treasury!`n`0",$taxloss);
				$session['user']['goldinbank']-=$taxloss;
			} elseif ($redistribution==0) {
				$lowrate=(int)get_module_setting("lowrate");
				$lowtaxablebalance=($highlow-$taxfree);
				$lowtax=(int)round(max(($lowtaxablebalance * $lowrate * 0.01),2));
				$highrate=(int)get_module_setting("highrate");
				$hightaxablebalance=($session['user']['goldinbank']-$highlow);
				$hightax=(int)round(max(($hightaxablebalance * $highrate * 0.01),2));
				$taxloss=($hightax+$lowtax);
				output("`n`7The taxman checks the bank and finds that you have extensive taxable assets! You are forced to pay %s gold into the treasury!`n`0",$taxloss);
				$session['user']['goldinbank']-=$taxloss;
			} elseif (($redistribution==1)&&($session['user']['goldinbank']>$highestgold)) {
				$taxloss=($session['user']['gold'] + $session['user']['goldinbank']);
				$session['user']['gold'] -= (int)round($session['user']['gold']*.10);
				$session['user']['goldinbank'] -= (int)round($session['user']['goldinbank']*.10);
				output("`n`7The taxman checks the bank and gets buried in your money! He takes 10%% of your gold!`n`0");
				set_module_pref("taxavoidance",0);
			}
			// "goldinhand" is not an account field; 1.1.2 read it as empty, so any gold above 1000 counts.
			if (($session['user']['gold']>(int)($session['user']['goldinhand'] ?? 0))&&($session['user']['gold']>1000)&&($notax==0)) {
				output("`n`&The taxman doesn't notice the gold hidden in your pouches - you don't get taxed on that!`n`0");
				set_module_pref("taxavoidance",1);
			}
			$taxpaid+=$taxloss;
			taxation_treasury($taxloss*0.9-$taxrebate);
			set_module_pref("taxpaid",$taxpaid);
		}
		break;
	case "battle-victory":
		if (!taxation_isours($args)) break;
		clear_module_pref("encounter","taxation");
		taxation_won(true);
		output("`n`&The guard falls to the floor, bleeding from the many wounds you gave him. You quickly grab his gold pouch and run into the forest.");
		$goldgain=(int)round(e_rand(90,($session['user']['level']*100)),0);
		output("`n`nYou gain %s gold!`n`n",$goldgain);
		$session['user']['gold']+=$goldgain;
		debuglog("gained $goldgain gold from a guard in the tax offices.");
		break;
	case "battle-defeat":
		if (!taxation_isours($args)) break;
		clear_module_pref("encounter","taxation");
		break;
	case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (taxation_won()) {
			taxation_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// The guard has no portrait of its own; show the humanoid fallback while its fight is this player's.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter","taxation");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'humanoid';
		}
		break;
	}
	return $args;
}

/**
 * Hands the Tax Office Guard to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function taxation_startfight(): bool {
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
	$health = max(1, (int)round($session['user']['maxhitpoints']*0.5, 0));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		// No row in the creatures table: the highest id the forest accepts, which no real creature will have.
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("Tax Office Guard"),
		"creaturelevel"=>max(1, (int)$session['user']['level']),
		"creatureweapon"=>translate_inline("Cost-Effective Sword"),
		"creatureattack"=>(int)round($session['user']['attack']*0.8, 0),
		"creaturedefense"=>(int)round($session['user']['defense']*0.8, 0),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		// The original paid its own gold on a win (see the battle-victory hook) and no experience.
		"creaturegold"=>0,
		"creatureexp"=>0,
		"creaturewin"=>translate_inline("The guard's sword pierces you as you breath your last... you are dead! The guard takes your gold and leaves! Your soul drifts to the shades."),
		"playerstarthp"=>(int)$session['user']['hitpoints'],
		"diddamage"=>0,
	);
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($badguy),
		"options"=>array(
			"type"=>"forest",
			"encounter"=>$encounter,
			// The original gave no extra turn for a flawless win.
			"denyflawless"=>"This was not a fight you went looking for, so it earns no extra turn.",
		),
	));
	try {
		// The same check the forest's fight page applies to the stored fight.
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "taxation");
	// The original spent a forest turn when the fight began.
	$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
	return true;
}

/** Whether the battle that just ended is the guard fight this module handed to the forest. */
function taxation_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "taxation");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the guard was beaten (the gem roll follows the victory hook). */
function taxation_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

/** The tax office's confiscation of a known tax avoider (the same on both ways in). */
function taxation_confiscate(){
	global $session;
	$taxloss=($session['user']['gold']+$session['user']['goldinbank']*0.5);
	$session['user']['goldinbank']=(int)round($session['user']['goldinbank']*0.5);
	$session['user']['gold']=0;
	addnav("Return to the Forest","forest.php");
	$session['user']['specialinc'] = "";
	$taxpaid=(int)get_module_pref("taxpaid");
	$taxpaid+=(int)round($taxloss);
	taxation_treasury($taxloss);
	set_module_pref("taxpaid",$taxpaid);
	set_module_pref("taxavoidance",0);
}

/** The current tax rules, as the parchment shows them. */
function taxation_rules(){
	$taxfree=get_module_setting("taxfree");
	$highlow=get_module_setting("highlow");
	$redistribution=(int)get_module_setting("redistribution");
	$highestgold=get_module_setting("highestgold");
	$lowrate=get_module_setting("lowrate");
	$highrate=get_module_setting("highrate");
	$notaxtown=taxation_townsetting("notaxtown");
	$hightaxtown=taxation_townsetting("hightaxtown");
	output("Current Tax Protocols: Official Viewing only.`n`nGeneral Tax-Free Allowance: %s gold.`nLow Tax Rate Allowance: %s gold.`n",$taxfree,$highlow);
	output("Low Tax Rate: %s percent.`nHigh tax Rate: %s percent.`n",$lowrate,$highrate);
	if ($redistribution==1) output("Gold Redistribution Level: %s gold.`n",$highestgold);
	if ($notaxtown!="") output("Town Exemption: %s.`n",$notaxtown);
	if ($hightaxtown!="") output("Town for Punitive Taxation: %s.`n",$hightaxtown);
}

/** The thief's take from the tax office: gold for the player, out of the treasury. */
function taxation_steal($min,$max){
	global $session;
	$goldgain=e_rand($min,$max);
	$session['user']['gold']+=$goldgain;
	debuglog("gained $goldgain gold from the tax offices");
	taxation_treasury(-$goldgain);
	return $goldgain;
}

/** Chased off by the guards: half the hitpoints and a forest turn. */
function taxation_chased(){
	global $session;
	$session['user']['hitpoints']=(int)round($session['user']['hitpoints']*0.5);
	$session['user']['turns']=max(0, (int)$session['user']['turns']-1);
}

// 1.1.2 kept this event in modules/lib/taxation_event.php; it is now part of the module file.
function taxation_runevent($type,$link) {
	global $session;
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:taxation";

	$taxavoidance=(int)get_module_pref("taxavoidance");
	$taxman=(int)get_module_setting("taxman");
	$op = (string)httpget('op');

	if ($taxman==0) {
		output("`@As you wander through the bracken you spy what seems to be large building through the trees.");
		output("You cautiously walk closer, to find that it is a grand building, with clerks rushing past windows carrying huge amounts of parchment.");
		output("However, before you can investigate further a guard walks up to you and shoves you back into the woods, with a warning not to go here again.");
		output("You decide to leave this place, to search in other parts of the forest.");
		addnav("Return to the Forest","forest.php");
		$session['user']['specialinc'] = "";
	} elseif ($op=="" || $op=="search") {
		output("`@As you wander through the bracken you spy what seems to be large building through the trees.");
		output("You cautiously walk closer, to find that it is a grand building, with clerks rushing past windows carrying huge amounts of parchment and sacks of gold.");
		output("Though the building looks interesting, you notice guards patrolling the clearing.");
		output("`n`nDo you want to look further and investigate this strange building?");
		addnav("Enter the Building",$from."op=enter");
		addnav("Snoop Around the Outside",$from."op=snoop");
		// 1.1.2's link was "op==leave", which matched no step.
		addnav("Return to the Forest",$from."op=leave");
	} elseif ($op=="leave") {
		output("`2You decide to leave this place, to search in other parts of the forest.");
		addnav("Return to the Forest","forest.php");
		$session['user']['specialinc'] = "";
	} elseif ($op=="enter") {
		output("`&You decide that your best chance to get past the guards is to stride in through the front doors.");
		if ($taxavoidance==1) {
			output("However, you are immediately grabbed by the guards, and are dragged through a high hall into a large office at the top of the building.");
			output("A large, rotund, balding man with a brown suit a couple of sizes too small for him coughs at you from behind a desk before saying, `n`n\"");
			output("`^Well! It seems that someone has been investigating the tax offices, eh? Well! Well indeed! Well... I don't know! What are we to do with you?");
			output("`&\"`n`nA small minion scuttles up to the official and whispers in his ear for a few seconds, the fat man nodding to his words, before leaving a stack of papers on his desk and scuttling off.");
			output("`n\"`^Well! Well, well ,well! It seems that by this.... *detailed* audit of your assets, you have been concealing some things from the tax office!");
			output("Bit foolish to come walking in here when you have back-taxes due.... well, I think that a confiscation order is appropriate, yes. Hand over the gold, we will deal with your bank account immediately.`&\"");
			output("`n`nWhile you think of resisting for a moment, the burly guards either side of the door seem very well trained, and you grudgingly hand over your loot before being forcefully expelled from the building.");
			output("Cursing the tax system, you walk back to the edges of the forest, swearing to never go there again.");
			taxation_confiscate();
		} else {
			$randevent=(int)round(e_rand(1,15),0);
			switch ($randevent) {
				case 1:
				case 2:
				case 3:
				output("However, you are instantly recognised as an intruder by the guards (probably because of your lack of paper) and they chase you off, swords drawn.");
				output("By the time you have outrun them, you are exhausted, and your back bleeding from several places! You stagger back to the village, hurt and tired.");
				taxation_chased();
				break;
				case 4:
				case 5:
				case 6:
				output("Whilst you get past the guards relatively easily, probably through your deception of holding one of the pieces of parchment scattered around, the inside of the building is chaos.");
				output("Though there is plenty of gold around, it is moving so fast that you are barely able to get a handful before people start looking at you suspiciously.");
				$goldgain=taxation_steal(20,300);
				output("`n`nYou hastily exit the building, %s gold richer.",$goldgain);
				break;
				case 7:
				case 8:
				output("Whilst you get past the guards relatively easily, probably through your deception of holding one of the pieces of parchment scattered around, the inside of the building is chaos.");
				output("You spot an unattended coffer of gold though, and quickly exit the building, the stolen goods under your cloak.");
				$goldgain=taxation_steal(300,900);
				output("`n`nYou hastily leave the clearing, %s gold richer.",$goldgain);
				break;
				case 9:
				case 10:
				output("You seem to be mistaken for somebody else as you enter the building and you are shown through the crowded hall filled with parchment and gold to a small back chamber, sadly not filled with gold, but only parchment.");
				output("The small slimy man who showed you through seems to be waiting for a response, and you glance at the parchment in front of you. It reads:`n`n");
				taxation_rules();
				output("`nYou hastily nod and mutter something about everything being in order as the underling beams at you. You quickly leave the building to digest the information you have just acquired.");
				break;
				case 11:
				case 12:
				case 13:
				case 14:
				case 15:
				// 1.1.2 read "taxpaid" as a module setting (always empty); it is the player's preference.
				$taxpaid=(int)get_module_pref("taxpaid");
				output("Whilst you get past the guards relatively easily, probably through your deception of holding one of the pieces of parchment scattered around, you are immediately grabbed by a civil servant and led through the halls, past all the gold to a small office in the back of the building.");
				output("He grabs the piece of parchment in your hand and studies it for a moment before going through a pile of scrolls on a nearby desk.");
				output("He smiles as he finds one in particular, and puts it into your hand without a word then leads you back out of the building, again without an opportunity to get any of the gold, and chucks you out of the door before you can do anything.");
				output("As you wander back to the forest, you notice that the scroll has your name on it. It has records of a series of payments on it, with a total at the bottom of %s gold.",$taxpaid); // Find personal Tax Records.
				break;
			}
		addnav("Return to the Forest","forest.php");
		$session['user']['specialinc'] = "";
		}
	} elseif ($op=="snoop") {
		output("`7You decide that entering the building would be too risky, so you take a look around the outside.");
		if ($taxavoidance==1) {
			output("However, you immediately get caught by the guards, and are dragged through a high hall into a large office at the top of the building.");
			output("A large, rotund, balding man with a brown suit a couple of sizes too small for him coughs at you from behind a desk before saying, `n`n\"");
			output("`^Well! It seems that someone has been investigating the tax offices, eh? Well! Well indeed! Well... I don't know! What are we to do with you?");
			output("`7\"`n`nA small minion scuttles up to the official and whispers in his ear for a few seconds, the fat man nodding to his words, before leaving a stack of papers on his desk and scuttling off.");
			output("`n\"`^Well! Well, well ,well! It seems that by this.... *detailed* audit of your assets, you have been concealing some things from the tax office!");
			output("Bit foolish to come poking round here when you have back-taxes due.... well, I think that a confiscation order is appropriate, yes. Hand over the gold, we will deal with your bank account immediately.`7\"");
			output("`n`nWhile you think of resisting for a moment, the burly guards either side of the door seem very well trained, and you grudgingly hand over your loot before being forcefully expelled from the building.");
			output("Cursing the tax system, you walk back to the edges of the forest, swearing to never go there again.");
			taxation_confiscate();
		} else {
			$continue=0;
			$randevent=(int)round(e_rand(1,15),0);
			switch ($randevent) {
				case 1:
				case 2:
				case 3:
				case 4:
				output("However, you are instantly spotted by the guards (probably because of the lack of cover in the clearing) and they chase you off, swords drawn.");
				output("By the time you have outrun them, you are exhausted, and your back bleeding from several places! You stagger back to the village, hurt and tired.");
				taxation_chased();
				break;
				case 5:
				case 6:
				case 7:
				case 8:
				case 9:
				output("Whilst you get past the guards relatively easily, there seems to be nothing of value around the outside of the building.");
				output("Though there is plenty of gold around, you are only able to pinch a small pouch of gold through an open window which was lying on a desk.");
				$goldgain=taxation_steal(20,300);
				output("`n`nYou hastily leave the clearing, %s gold richer.",$goldgain);
				break;
				case 10:
				case 11:
				output("Whilst you get past the guards relatively easily, there seems to be nothing of value around the outside of the building.");
				output("You hit jackpot when a forgetful civil servant puts a small sack of gold down near an open window, which is quickly acquired by you.");
				$goldgain=taxation_steal(300,900);
				output("`n`nYou hastily leave the clearing, %s gold richer.",$goldgain);
				break;
				case 12:
				case 13:
				case 14:
				output("Whilst you get past the guards relatively easily, there seems to be nothing of value around the outside of the building.");
				output("However, you notice an important-looking piece of paper through a window, and quickly read it. It says:`n`n");
				taxation_rules();
				output("`nPondering what you have seen, you slip through the guards and back into the forest.");
				break;
				case 15:
				output("As you try to sneak past the guards, you hear a twig snap behind you, and whip round to find a guard standing there, sword drawn! He has a hefty bag of gold at his waist.... you must fight him!");
				// 1.1.2 ran this fight on the module's own page (runmodule.php?module=taxation&fight=guard); it is now
				// handed to the forest as an ordinary forest fight.
				if (!taxation_startfight()) {
					output("`n`nBefore he can strike, a bell rings inside the building and the guard hurries off to his post.");
				} else {
					addnav("Fight the guard","forest.php?op=fight");
					$continue=1;
				}
				break;
			}
		$session['user']['specialinc'] = "";
		if ($continue==0) {
			addnav("Return to the Forest","forest.php");
		}
		}
	}
}

function taxation_run(){
}
