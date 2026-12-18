<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

require_once("lib/villagenav.php");
require_once("lib/http.php");

function thiefden_getmoduleinfo() {
    $info = array(
        "name"=>"The Thieves Den and Upstairs",
        "version"=>"2.1.0",
        "author"=>"Sneakabout<br>Converted by Eric Baugh",
        "category"=>"Inn",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/thiefden/thiefden.zip",
        "settings"=>array(
            "Thieves Den and Upstairs - Settings,title",
            "traintimes"=>"How many times can you train each day?,int|3",
			"traincost"=>"How much does it cost to train per specialty level? (this is the lower limit.),int|200",
			"storelockcost"=>"How much does it cost to get the key to the storeroom (per level)?,int|500",
			"inviscost"=>"How much does the potion of invisibility cost?,int|10",
			"poisoncost"=>"How much does the vial of poison cost?,int|8",
			"dkclear"=>"Do the thief items clear on Dragon Kill?,bool|1",
			"truegemcost"=>"How much does the Truesight Gem cost?,int|15",
			"pvpdrug"=>"Can the players buy more PvP fights here?,bool|1",
			"pvpdruggemcost"=>"How much do PvP fights cost in gems?,int|4",
			"pvpdruggoldcost"=>"How much do PvP fights cost in gold?,int|1500",
			"pvpdrugbuff"=>"How long do the side-effects last on new day per dose?,int|35",
			"pvpdrugamount"=>"How many doses can they take each day?,int|2",
        ),
        "prefs"=>array(
            "Thieves Den and Upstairs - User Preferences,title",
			"hastrained"=>"How many times has this person trained today?,int|0",
			"invispotions"=>"How many potions of invisibility does this person have?,int|0",
			"poisonvials"=>"How many poison vials does this person have?,int|0",
			"storekey"=>"Does this person have a key to Cedrik's Storeroom?,bool|0",
			"truegem"=>"Does this person have a Truesight Gem?,bool|0",
			"pvpdrugs"=>"How many doses of the PvP drug have they taken?,int|0",
			"shopdoor"=>"Is the door to Randall's room open (set while visiting),viewonly",
			"encounter"=>"Inn guard fight in progress (forest encounter id),viewonly",
        )
    );
    return $info;
}

function thiefden_install(){
	module_addhook("footer-inn");
	module_addhook("newday");
	module_addhook("dragonkill");
	module_addhook("footer-runmodule");
	module_addhook("forest");
	module_addhook("village");
	module_addhook("creatureencounter");
	// The inn guard's fight runs on the forest's own combat route; these hooks add its own outcome.
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	module_addhook("scene");
	return true;
}

function thiefden_uninstall(){
    return true;
}

/** A whole-number preference of this module. */
function thiefden_get(string $name): int {
	return (int)get_module_pref($name, "thiefden");
}

function thiefden_set(string $name, int $value): void {
	set_module_pref($name, $value, "thiefden");
}

/** A whole-number setting of this module, never below 0. */
function thiefden_setting(string $name): int {
	return max(0, (int)get_module_setting($name, "thiefden"));
}

/** Whether the module Randall's training needs is on, and the player's skill in it. */
function thiefden_skill(): int {
	if (!is_module_active("specialtythiefskills")) return 0;
	return max(0, (int)get_module_pref("skill", "specialtythiefskills"));
}

/** Whether this module's fight is the one that just ended (see the forest hand-over in README). */
function thiefden_isours(array $args): bool {
	global $options;
	$encounter = (string)get_module_pref("encounter", "thiefden");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the guard was beaten (the gem roll follows the victory hook). */
function thiefden_won(?bool $set = null): bool {
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function thiefden_dohook($hookname,$args){
    global $session;
    switch($hookname){
		case "scene":
			// Not on its 'goods' and 'use' pages: they happen in another place and keep that place's scene.
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'thiefden' && !in_array(($_GET['op'] ?? ''), array('goods', 'use'), true)) {
				$args['file'] = 'assets/thiefden/scene.webp';
				$args['alt'] = translate_inline("Inn: The Thieves Den and Upstairs");
			}
			break;
		case "newday":
		set_module_pref("hastrained",0,"thiefden");
		set_module_pref("truegem",0,"thiefden");
		set_module_pref("shopdoor",0,"thiefden");
		$pvpdrugs = thiefden_get("pvpdrugs");
		if ($pvpdrugs > 0) {
			output("`n`\$As you pry your eyelids apart, your whole body regrets whatever that stuff Randall sold to you was.");
			output("You can barely stand, and you'll ache for hours!`0`n");
			$session['user']['turns'] = max(0, (int)$session['user']['turns'] - $pvpdrugs);
			apply_buff('pvpdrugbuff',array(
				"name"=>"`%Aching Limbs",
				"rounds"=>(thiefden_setting("pvpdrugbuff")*$pvpdrugs),
				"wearoff"=>"Your joints stop screaming.",
				"atkmod"=>0.8,
				"defmod"=>0.8,
				"roundmsg"=>"Your muscles protest your movement!",
				"schema"=>"module-thiefden"
			));
			set_module_pref("pvpdrugs",0,"thiefden");
		}
		// A mark left by a fight that ended another way (fled) goes, unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "thiefden");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "thiefden");
		}
		break;
		case "creatureencounter":
		// The Truesight Gem: 35% more gold from a creature. 1.1.2 handled this hook but never registered it.
		if (thiefden_get("truegem")) {
			$args['creaturegold'] = (int)round((float)($args['creaturegold'] ?? 0) * 135 / 100);
		}
		break;
		case "dragonkill":
		// 1.1.2 named this hook dragonkilltext, which never fires here.
		set_module_pref("shopdoor",0,"thiefden");
		if (get_module_setting("dkclear","thiefden")) {
			set_module_pref("invispotions",0,"thiefden");
			set_module_pref("poisonvials",0,"thiefden");
			set_module_pref("storekey",0,"thiefden");
		}
		break;
		case "village":
		// Leaving Randall's room (every way out is the village) shuts its door again.
		if (thiefden_get("shopdoor")) set_module_pref("shopdoor",0,"thiefden");
		break;
		case "forest":
		// Resurrection's fight screen offers only the three bundled specialties' abilities, so the potion and the
		// vial are used before the fight, from this page.
		if (thiefden_get("invispotions") > 0 || thiefden_get("poisonvials") > 0) {
			addnav("Randall's Goods");
			addnav("Use Randall's Goods","runmodule.php?module=thiefden&op=goods");
		}
		break;
		case "footer-inn":
		$act=httpget("act");
		$op=httpget("op");
		// The bartender's list is shown only after a successful bribe; a refused visit to it gets no link.
		$listed = ($act=="listupstairs") && (!function_exists("resurrection_inn_bribed") || resurrection_inn_bribed());
		if (($listed OR(($session['user']['boughtroomtoday'])&&($op=="room")))&&($session['user']['turns']>0)) {
            output("To one side, a dark narrow stairway leads to the maze of passages which Cedrik calls an Inn. You could take this chance to explore them, though it could take a while.");
			addnav("Prowl the Corridors","runmodule.php?module=thiefden&op=prowl");
		}
		break;
		case "footer-runmodule":
		// The Break-in module is not among the modules Resurrection runs: this link shows only where it is installed.
		if (!is_module_active("breakin")) break;
		$op=httpget("op");
		$module=httpget("module");
		if (($module=="breakin")&&($op=="force")&&($session['user']['turns']>0)) {
			output("To the other side, a dark narrow stairway leads to the maze of passages which Cedrik calls an Inn. You could take this chance to explore them, though it could take a while.");
			addnav("Prowl the Corridors","runmodule.php?module=thiefden&op=prowl");
		}
		break;
		case "battle-victory":
		if (!thiefden_isours($args)) break;
		clear_module_pref("encounter", "thiefden");
		thiefden_won(true);
		output("The guard falls to the floor, bleeding from the many wounds you gave him. You quickly grab his gold pouch and run back to the village.");
		$goldgain = (int)e_rand(90, max(90, (int)$session['user']['level']*100));
		output("`n`nYou gain %s gold!",$goldgain);
		$session['user']['gold'] = (int)$session['user']['gold'] + $goldgain;
		debuglog("gained $goldgain gold from a guard in the inn.");
		break;
		case "battle-defeat":
		if (!thiefden_isours($args)) break;
		clear_module_pref("encounter", "thiefden");
		debuglog("was killed by a guard in the Inn.");
		break;
		case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (thiefden_won()) {
			thiefden_won(false);
			$args['chance'] = 2147483647;
		}
		break;
		}
    return $args;
}

/** Hands the inn guard to the forest as an ordinary stored forest fight; false (nothing stored) when it would not accept one now. */
function thiefden_startfight(): bool {
	global $session;
	require_once("lib/forest_combat.php");
	$session['user']['specialinc'] = "";
	try {
		resurrection_forest_state(true);
	} catch (DomainException $e) {
		return false;
	}
	$health = max(1, (int)round($session['user']['maxhitpoints']*0.8, 0));
	$encounter = bin2hex(random_bytes(16));
	$badguy = array(
		"creatureid"=>2147483647,
		"creaturename"=>translate_inline("Inn Guard"),
		"creatureweapon"=>translate_inline("Sharp Sword"),
		"creaturelevel"=>max(1, (int)$session['user']['level']),
		"creaturehealth"=>$health,
		"creaturemaxhealth"=>$health,
		"creatureattack"=>max(0, (int)round($session['user']['attack']*0.8, 0)),
		"creaturedefense"=>max(0, (int)round($session['user']['defense']*0.8, 0)),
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
		resurrection_forest_state();
	} catch (DomainException $e) {
		$session['user']['badguy'] = "";
		return false;
	}
	set_module_pref("encounter", $encounter, "thiefden");
	return true;
}

/** Locks this player's rows of this module's preferences and drops the cached copy, so a mutation reads current values. */
function thiefden_lockprefs(): void {
	global $session;
	$uid = (int)$session['user']['acctid'];
	db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "thiefden"));
	unset($GLOBALS['module_prefs'][$uid]['thiefden']);
}

/** What a form is bound to: the player, the action and the things the action reads. */
function thiefden_context(string $op): string {
	global $session;
	return implode(":", array((int)$session['user']['acctid'], $op, (int)$session['user']['level'], (int)$session['user']['turns'],
		thiefden_get("hastrained"), thiefden_get("storekey"), thiefden_get("truegem"), thiefden_get("pvpdrugs"),
		thiefden_get("invispotions"), thiefden_get("poisonvials"), thiefden_get("shopdoor")));
}

/** A one-button form for an action of this module. */
function thiefden_form(string $op, string $label): void {
	rawoutput(resurrection_content_form("runmodule.php?module=thiefden&op=".$op, "thiefden-".$op, thiefden_context($op))
		. "<button class='" . resurrection_button_class(true) . "'>"
		. htmlspecialchars(translate_inline($label), ENT_QUOTES, 'UTF-8') . "</button></form>");
}

/** The refusal of a form that is no longer good, in the game's frame with the way back. */
function thiefden_refuse(string $message, ?array $way = null): never {
	resurrection_refuse_page(409, $message, "The Thieves Den", $message, $way);
}

/** The shop's intro text, the prices and the buttons. */
function thiefden_shopmenu(bool $first): void {
	global $session;
	$pvpdrug = (int)get_module_setting("pvpdrug", "thiefden");
	if ($first) {
		output("`3You nervously edge into the room, eyes searching for a threat somewhere in a room which seems sparse, with a small rack of potions and vials near the bed and a selection of books on a small table.");
		output("As you close the door behind you, someone clears their throat to your left and you almost jump out of your skin as you whip round to see who it is.");
		output("In one corner of the room, shrouded in shadows and obscured by the coat and hat hanging on the door is a red-headed man, presumably the \"Randall\" mentioned in the code on the jamb.");
		output("`n`nHe straightens up, somehow keeping his face concealed throughout, and says, \"`\$Greetings, sneaksman.... you're past the lock, so you may well be worth my time, take a look around, tell me what you want... if you've the funds for it.`3\"");
		output("With that he leans back, further into the shadows. As you look around the room, he watches you from the darkness, assessing you.");
	} else {
		output("`3Your transaction with Randall completed, you look around the room for what else there is to buy.");
	}
	output("In the room you can see the tools of your trade, almost-hidden beneath innocent-looking objects, one of which interests you in particular, a key with a label reading \"Storeroom\" on it and the number `^%s`3 as well.",(thiefden_setting("storelockcost")*(int)$session['user']['level']));
	output("On the rack of potions you can see potions of concealment and vials of poison neatly racked into rows and with tags of `^%s gems`3 and `^%s gems`3 respectively, with a few small prisms stacked beneath labelled with \"TrueSight\" and `^%s gems`3.",thiefden_setting("inviscost"),thiefden_setting("poisoncost"),thiefden_setting("truegemcost"));
	if ($pvpdrug) output("Near the rack of potions, a pestle and mortar looks out of place, with dried roots next to it, and papers with the crushed powder nearby.");
	output("Randall seems to know a lot about thievery, you could probably learn a lot from him, if he chose to teach you... and you made it worth his while.`n`n");
	addnav("Shop Options");
	modulehook("thiefshop");
	if (thiefden_get("hastrained") < thiefden_setting("traintimes") && $session['user']['specialty']=="TS" && is_module_active("specialtythiefskills")) thiefden_form("train", "Purchase Training");
	if (!thiefden_get("storekey")) thiefden_form("storekey", "Storeroom Key");
	thiefden_form("invisibility", "Potion of Concealment");
	thiefden_form("poison", "Vial of Poison");
	if (!thiefden_get("truegem")) thiefden_form("truegem", "Gem of Truesight");
	if ($pvpdrug && thiefden_get("pvpdrugs") < thiefden_setting("pvpdrugamount")) addnav("Strange Powder","runmodule.php?module=thiefden&op=pvpdrugcheck");
	villagenav();
}

/** What the prowl rolled, the storeroom's outcome codes, and the things they changed (an array the page prints). */
function thiefden_prowl(): array {
	global $session;
	thiefden_lockprefs();
	if ((int)$session['user']['turns'] < 1) throw new DomainException('No forest fight left.');
	$session['user']['turns'] = (int)$session['user']['turns'] - 1;
	$rand = e_rand(1,10);
	$res = array("roll"=>$rand);
	switch ($rand) {
	case 1: case 2: case 3: case 4: case 5:
		$skill = thiefden_skill();
		if (!$skill) {
			$res['door'] = "nokey";
		} else {
			$need = e_rand(5,16);
			if ($skill < $need) {
				$res['door'] = "hard";
			} else {
				$res['door'] = "open";
				thiefden_set("shopdoor", 1);
			}
		}
		break;
	case 7:
		$res['lost'] = (int)$session['user']['gold'];
		debuglog("lost all gold on hand ({$session['user']['gold']}) to some angry bodyguards.");
		$session['user']['hitpoints'] = 1;
		$session['user']['gold'] = 0;
		break;
	case 8:
		$session['user']['charm'] = (int)$session['user']['charm'] + 2;
		break;
	case 9:
		$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 2);
		break;
	case 10:
		$gold = (int)e_rand(10, max(10, (int)$session['user']['level']*20));
		$session['user']['gold'] = (int)$session['user']['gold'] + $gold;
		$res['gold'] = $gold;
		debuglog("gained $gold gold from the Inn.");
		// The guard costs another forest fight, when there is one.
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
		$res['fight'] = thiefden_startfight();
		break;
	}
	return $res;
}

/** Cedrik's storeroom: applies the roll and says what happened. */
function thiefden_storeroom(): array {
	global $session;
	thiefden_lockprefs();
	$rand = e_rand(1,12);
	$haskey = (bool)thiefden_get("storekey");
	$level = max(1, (int)$session['user']['level']);
	$res = array("key"=>$haskey, "rand"=>$rand);
	$drunk = function () {
		if (is_module_active("drinks")) set_module_pref("drunkeness",100,"drinks");
	};
	$guilt = function () {
		if (is_module_active("breakin")) set_module_pref("guilt",2,"breakin");
	};
	$tire = function () use (&$session) {
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
	};
	$sober = function (string $name, array $buff) {
		apply_buff($name, $buff + array("schema"=>"module-thiefden"));
	};
	$away = function () {
		// Cities (not in Resurrection) gives the places a drunk can wake up in.
		$vloc = modulehook('validforestloc', array());
		if (is_array($vloc) && count($vloc) > 0) {
			$key = array_rand($vloc);
			$GLOBALS['session']['user']['location'] = $key;
		}
	};
	$happybuff = array("name"=>"`&Total Drunkeness","rounds"=>30,"wearoff"=>"You can see straight again!","atkmod"=>1.4,"defmod"=>0.9,
		"roundmsg"=>"You may be unable to stand up straight, but seeing that you're outnumbered, you fight furiously!");
	$sadbuff = array("name"=>"`3Total Drunkeness","rounds"=>30,"wearoff"=>"You can see straight again!","atkmod"=>0.75,"defmod"=>0.9,
		"roundmsg"=>"You can't even stand up straight, let alone fight in this condition.");
	if ($haskey) {
		thiefden_set("storekey", 0);
		if ($rand <= 3) {
			$res['out'] = "happy";
			$drunk(); $session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] * 2); $tire();
			$sober('blotto', $happybuff); $away();
		} elseif ($rand <= 6) {
			$res['out'] = "hangover";
			$drunk(); $session['user']['hitpoints'] = max(1, (int)floor((int)$session['user']['hitpoints'] * 0.5)); $tire();
			$sober('unhappydrunk', $sadbuff); $away();
		} elseif ($rand == 7) {
			$res['out'] = "stash";
			$gold = (int)e_rand(100, $level*100);
			$gems = (int)e_rand(2,5);
			$res['gold'] = $gold; $res['gems'] = $gems;
			$session['user']['gold'] = (int)$session['user']['gold'] + $gold;
			$session['user']['gems'] = (int)$session['user']['gems'] + $gems;
			$drunk(); $session['user']['hitpoints'] = max(1, (int)floor((int)$session['user']['hitpoints'] * 1.5));
			$sober('happydrunk', array("name"=>"`&Drunkeness","rounds"=>15,"wearoff"=>"You can see straight again!","atkmod"=>1.2,"defmod"=>0.95,
				"roundmsg"=>"You may be unable to stand up straight, but seeing that you're outnumbered, you fight furiously!"));
			debuglog("gained $gold gold and $gems gems from Cedrik's storeroom.");
		} elseif ($rand == 8) {
			$res['out'] = "takings";
			$gold = (int)e_rand(200, $level*500);
			$res['gold'] = $gold;
			$session['user']['gold'] = (int)$session['user']['gold'] + $gold;
			debuglog("gained $gold gold from Cedrik's storeroom.");
		} elseif ($rand <= 10) {
			$res['out'] = "pouch";
			$gold = (int)e_rand(100, $level*100);
			$res['gold'] = $gold;
			$session['user']['gold'] = (int)$session['user']['gold'] + $gold;
			debuglog("gained $gold gold from Cedrik's storeroom.");
		} else {
			$res['out'] = "thrown";
			$drunk(); $guilt(); $session['user']['hitpoints'] = 2; $tire();
		}
	} else {
		if ($rand <= 5) {
			$res['out'] = "locked";
			$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 1);
			$tire();
		} elseif ($rand <= 8) {
			$res['out'] = "smash-happy";
			$drunk(); $guilt(); $session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] * 2); $tire();
			$sober('happydrunk', $happybuff); $away();
		} elseif ($rand == 9) {
			$res['out'] = "open";
			$gold = (int)e_rand(100, $level*100);
			$res['gold'] = $gold;
			$session['user']['gold'] = (int)$session['user']['gold'] + $gold;
			debuglog("gained $gold gold from Cedrik's storeroom.");
		} elseif ($rand == 10) {
			$res['out'] = "smash-hangover";
			$drunk(); $guilt(); $session['user']['hitpoints'] = max(1, (int)floor((int)$session['user']['hitpoints'] * 0.5)); $tire();
			$sober('unhappydrunk', $sadbuff); $away();
		} else {
			$res['out'] = "smash-thrown";
			$drunk(); $guilt(); $session['user']['hitpoints'] = 2; $tire();
		}
	}
	return $res;
}

/** One purchase at Randall's. The checks the page made are made again; "poor" outcomes cost nothing but what the story says. */
function thiefden_buy(string $op): array {
	global $session;
	thiefden_lockprefs();
	$gold = (int)$session['user']['gold'];
	$gems = (int)$session['user']['gems'];
	switch ($op) {
	case "train":
		if ($session['user']['specialty'] != "TS" || !is_module_active("specialtythiefskills")) throw new DomainException('Not a thief.');
		if (thiefden_get("hastrained") >= thiefden_setting("traintimes")) throw new DomainException('Trained enough today.');
		require_once("lib/increment_specialty.php");
		$multiply = e_rand(10,20)/10;
		$skill = thiefden_skill();
		$cost = (int)round($multiply * thiefden_setting("traincost") * $skill);
		if (!$gold) return array("out"=>"nogold");
		if ($skill > 35) return array("out"=>"expert");
		if ($gold < $cost) {
			debuglog("lost $gold gold asking for training.");
			$session['user']['gold'] = 0;
			return array("out"=>"robbed");
		}
		$session['user']['gold'] = $gold - $cost;
		debuglog("spent $cost gold on training");
		// The specialty module prints its own line; it is kept to show after the lecture.
		$mark = strlen((string)($GLOBALS["output"] ?? ""));
		increment_specialty("`3");
		$extra = substr((string)($GLOBALS["output"] ?? ""), $mark);
		$GLOBALS["output"] = substr((string)($GLOBALS["output"] ?? ""), 0, $mark);
		thiefden_set("hastrained", thiefden_get("hastrained") + 1);
		return array("out"=>"trained", "low"=>$skill < 8, "extra"=>$extra);
	case "storekey":
		if (thiefden_get("storekey")) throw new DomainException('Has the key.');
		$cost = thiefden_setting("storelockcost") * (int)$session['user']['level'];
		if ($gold < $cost) return array("out"=>"poor");
		thiefden_set("storekey", 1);
		$session['user']['gold'] = $gold - $cost;
		debuglog("spent $cost gold on a key");
		return array("out"=>"bought");
	case "truegem":
		if (thiefden_get("truegem")) throw new DomainException('Has the gem.');
		// 1.1.2 compared the gold with the price in gems.
		$cost = thiefden_setting("truegemcost");
		if ($gems < $cost) return array("out"=>"poor");
		thiefden_set("truegem", 1);
		$session['user']['gems'] = $gems - $cost;
		debuglog("spent $cost gems on a Truesight Gem");
		return array("out"=>"bought");
	case "invisibility":
		$cost = thiefden_setting("inviscost");
		if ($gems < $cost) return array("out"=>"poor");
		thiefden_set("invispotions", thiefden_get("invispotions") + 1);
		$session['user']['gems'] = $gems - $cost;
		debuglog("spent $cost gems on an invisibility potion.");
		return array("out"=>"bought");
	case "poison":
		$cost = thiefden_setting("poisoncost");
		if ($gems < $cost) return array("out"=>"poor");
		thiefden_set("poisonvials", thiefden_get("poisonvials") + 1);
		$session['user']['gems'] = $gems - $cost;
		debuglog("spent $cost gems on a vial of poison.");
		return array("out"=>"bought");
	case "pvpdrug":
		if (!get_module_setting("pvpdrug","thiefden")) throw new DomainException('Not on sale.');
		if (thiefden_get("pvpdrugs") >= thiefden_setting("pvpdrugamount")) throw new DomainException('Doses taken.');
		$gemcost = thiefden_setting("pvpdruggemcost");
		$goldcost = thiefden_setting("pvpdruggoldcost");
		// 1.1.2 asked for the gold only and could take the gems below 0.
		if ($gold < $goldcost || $gems < $gemcost) return array("out"=>"poor");
		$session['user']['playerfights'] = (int)$session['user']['playerfights'] + 1;
		$session['user']['gold'] = $gold - $goldcost;
		$session['user']['gems'] = $gems - $gemcost;
		debuglog("spent $goldcost gold and $gemcost gems on a PvP from Randall.");
		thiefden_set("pvpdrugs", thiefden_get("pvpdrugs") + 1);
		return array("out"=>"bought");
	}
	throw new DomainException('Unknown purchase.');
}

/** Using one of Randall's goods before a fight. */
function thiefden_use(string $item): array {
	thiefden_lockprefs();
	if ($item == "invis") {
		if (thiefden_get("invispotions") < 1) throw new DomainException('None left.');
		if (has_buff('potinvis')) return array("out"=>"active");
		apply_buff('potinvis',array(
			"startmsg"=>"`&You quickly quaff the potion and fade out of {badguy}'s sight.",
			"name"=>"`&Invisibility",
			"rounds"=>6,
			"wearoff"=>"The potion wears off.",
			"roundmsg"=>"{badguy} cannot see you, and swings wildly!",
			"badguyatkmod"=>0,
			"schema"=>"module-thiefden"
		));
		thiefden_set("invispotions", thiefden_get("invispotions") - 1);
		return array("out"=>"used");
	}
	if ($item == "poison") {
		if (thiefden_get("poisonvials") < 1) throw new DomainException('None left.');
		if (has_buff('vialpois')) return array("out"=>"active");
		apply_buff('vialpois',array(
			"startmsg"=>"`@You apply some poison to your {weapon}.",
			"name"=>"`@Poison Attack",
			"rounds"=>3,
			"wearoff"=>"Your victim's blood has washed the poison from your {weapon}.",
			"atkmod"=>2.5,
			"roundmsg"=>"Your attack is multiplied!",
			"schema"=>"module-thiefden"
		));
		thiefden_set("poisonvials", thiefden_get("poisonvials") - 1);
		return array("out"=>"used");
	}
	throw new DomainException('Unknown item.');
}

function thiefden_run() {
    global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$buyops = array("train","storekey","truegem","invisibility","poison","pvpdrug");
	$ops = array_merge(array("prowl","storeroom","entershop","shop","pvpdrugcheck","goods","use"), $buyops);
	if (!in_array($op, $ops, true)) $op = "";
	$shopops = array_merge(array("entershop","shop","pvpdrugcheck"), $buyops);
	$doing = "";
	// 1.1.2 did everything on the GET of a link. What changes the player is now a POST with a one-use token: the
	// prowl, the storeroom, each purchase and the use of a good. A GET of any of them shows the page it comes from.
	if ($post && ($op == "prowl" || $op == "storeroom" || $op == "use" || in_array($op, $buyops, true))) $doing = $op;
	elseif ($op == "storeroom") $op = "";
	elseif (!$post && in_array($op, $buyops, true)) $op = "shop";
	elseif (!$post && $op == "use") $op = "goods";

	$res = null;
	if ($doing !== "") {
		$item = ($doing == "use") ? (string)httpget("item") : "";
		$scopeop = ($doing == "use") ? "use-".$item : $doing;
		$ctx = thiefden_context($scopeop);
		$refusal = "Nothing was changed.";
		// The day's training restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			thiefden_refuse($refusal, array("Return to the inn", "inn.php"));
		}
		resurrection_consume_action("thiefden-".$scopeop, $ctx);
		try {
			$res = resurrection_player_mutation(function () use ($doing, $item, $shopops) {
				global $session;
				if (in_array($doing, array("train","storekey","truegem","invisibility","poison","pvpdrug"), true)) {
					thiefden_lockprefs();
					if (!thiefden_get("shopdoor")) throw new DomainException('Randall is not here.');
					return thiefden_buy($doing);
				}
				if ($doing == "prowl") return thiefden_prowl();
				if ($doing == "storeroom") return thiefden_storeroom();
				return thiefden_use($item);
			});
		} catch (DomainException $error) {
			$way = ($doing == "use") ? array("Return to the forest", "forest.php") : array("Return to the inn", "inn.php");
			thiefden_refuse("That did not happen. ".$refusal, $way);
		}
	} else {
		resurrection_checkday_on_rollover();
		if (in_array($op, $shopops, true) && !thiefden_get("shopdoor")) {
			thiefden_refuse("Randall's door is shut. Nothing was changed.", null);
		}
	}

	// ------------------------------------------------------------------ prowl
	if ($op == "prowl") {
		page_header("Upstairs In The Inn");
		if ($res === null) {
			output("`7A dark narrow stairway leads up to the maze of passages which Cedrik calls an Inn. Exploring them could take a while: it will cost you a forest fight.`n`n");
			if ((int)$session['user']['turns'] > 0) {
				thiefden_form("prowl", "Prowl the Corridors");
			} else {
				output("You are far too tired to go exploring today.");
			}
			addnav("I?Return to the Inn","inn.php");
			villagenav();
			page_footer();
		}
		output("`7You make your way up the staircase and hurry past the first few corridors to be well away of the main room before you start exploring. Within minutes you are lost in a maze of small passages with rooms seemingly numbered at random.");
		switch($res['roll']){
			case 1: case 2: case 3: case 4: case 5:
			if ($res['door'] == "nokey") {
				output("`n`nOnce you start looking around, one door seems to stick out from the others in some way, with curious markings on the door jamb.");
				output("However, since you have no key you cannot get into the room. After a while, you find a way out through the stables and return to the village.");
			} elseif ($res['door'] == "hard") {
				output("`n`nOnce you start looking around, you notice one door as being marked as of interest by another thief, and you can roughly make out some coded markings on the jamb, telling of some kind of store.");
				output("However, although you struggle with the lock for a while, it is simply too difficult for you to open. You leave in frustration, finding a way out through the stables and back to the village.");
			} else {
				output("`n`nOnce you start looking around, you notice one door as being marked as of interest by another thief, and in clear code on the jamb it states that there is a seller of sneaksman's goods inside the room.");
				output("`n`n`&The lock puts up a brief struggle, but you soon hear the tell-tale click of a lock well picked. Do you wish to enter the room?");
				addnav("Enter the Room","runmodule.php?module=thiefden&op=entershop");
			}
			villagenav();
			break;
			case 6:
			output("`n`nThrough these passages you keep following the most worn path, seeking to find something interesting at the end.");
			output("Eventually, after descending through a twisty staircase, you find yourself in front of a sturdy doorway, covered in warning signs, but with the tell-tale aroma of ale wafting from beyond it.");
			output("This is obviously Cedrik's storeroom, filled with alcohol your liver twinges to even think about. However, it could be risky - it was rumoured the last person who broke in ended up as an ingredient in one of Cedrik's drinks.`n`n");
			thiefden_form("storeroom", "Enter the Storeroom");
			villagenav();
			break;
			case 7:
			output("`n`nAfter trying various doors and finding them all locked, you grow frustrated and start trying to force your way into a room which looks to be expensive.");
			output("When the door opens by itself, you realise you may have made a mistake. The presence of most of the bodyguards hired by Cedrik and a distinct atmosphere of coffee and cards leads you to believe that this must be where they go when they relax. And they don't like interruptions.");
			output("After some time which is best described as involving beatings, they throw you out of a window and leave you in the Square, bereft of gold and with a surfeit of bruises.");
			villagenav();
			break;
			case 8:
			output("`n`n`&One door draws your attention as being rather more used than the others, and you push on it to find that it is unlocked!");
			output("Inside you find all sorts of %s things, and %s. You realise that this is %s`&'s room, and catch sight of a diary on a small table.",$session['user']['sex']?"manly":"girly",$session['user']['sex']?"some sheet music":"a pile of slippers",$session['user']['sex']?"`^Seth":"`%Violet");
			output("After some useful reading, you sneak away, sure that you can use what you learnt in attracting %s`&'s attention next time.",$session['user']['sex']?"`^Seth":"`%Violet");
			villagenav();
			break;
			case 9:
			output("`n`nAfter wandering through what seems like endless passages, you start seeing familiar doors and corridors. Determined to find something worth your time, you keep looking and eventually find a strange chute at the end of a corridor.");
			output("You lean in to try and see what lies at the bottom, when someone shoves you from behind and you go tumbling down. After a bruising journey, you land in something soft. Something very smelly.");
			output("Once you manage to dig yourself out, you find that you are in the stables, in the corner filled with the dung of various animals, all of which stinks. You feel less charming as you squelch back to the village!");
			villagenav();
			break;
			case 10:
			output("`n`nLooking through various unlocked rooms, you manage to scavenge %s gold and are about to leave the Inn with your ill-gotten gains when a guard spots you coming out of someone's room!",$res['gold']);
			if (!empty($res['fight'])) {
				output("He rushes towards you, sword drawn - you'll have to fight him!");
				addnav("Fight the guard","forest.php?op=fight");
			} else {
				output("He rushes towards you, sword drawn, but you duck into a side passage and lose him in the maze.");
				addnav("I?Return to the Inn","inn.php");
				villagenav();
			}
			break;
		}
		page_footer();
	}

	// ------------------------------------------------------------------ storeroom
	if ($doing == "storeroom") {
		page_header("Cedrik's Storeroom");
		$key = $res['key'];
		if ($key) {
			output("`2Remembering the key you bought from Randall (at great expense), you fish it out of your pouch and turn it in the lock.");
			output("As you hear the lock click and the door swing open, the key crumbles to dust in your hand. You curse Randall's trickery for a second, before admiring him for his business savvy.");
		}
		switch ($res['out']) {
			case "happy":
			output("You walk into the storeroom, your liver trembling..... so much alcohol........");
			output("`n`n`n`&You wake up in a forest clearing evidently some time later. You can't remember a thing about the last couple of hours, and that must be a good thing, right?");
			output("You stagger back to the edges of the forest, still completely blotto and very cheerful indeed.");
			addnav("Go to the Forest","forest.php");
			break;
			case "hangover":
			output("You walk into the storeroom, your liver trembling..... so much alcohol........");
			output("`n`nInterested in trying some of Cedrik's rarer stock, you go straight for a small keg near the door, and quaff down half the contents in one go...........");
			output("`n`n`n`&You wake up in a forest clearing evidently some time later. You can't remember a thing about the last couple of hours, and from the way your head feels, that's a good thing.");
			output("You stagger back to the edges of the forest, still completely hammered and very unhappy indeed.");
			addnav("Go to the Forest","forest.php");
			break;
			case "stash":
			output("You sneak in, getting very happily drunk indeed, but not drunk enough to dent your searching skills. One keg feels odd when you're drinking from it, and you investigate further....");
			output("After a few minutes of tapping and prying, the bottom falls off to reveal a stash of gold and gems! You stare confused for a moment, before grabbing the wealth and scarpering.");
			output("Later in the square you count your ill-gotten gains and find that you managed to snatch %s gold and %s gems! That'll buy a few beers....",$res['gold'],$res['gems']);
			villagenav();
			break;
			case "takings":
			output("Amazed at your good luck, you creep in to find Cedrik, struggling to lift a gigantic keg of ale!");
			output("Luckily, you think fast and grab the days takings Cedrik left by the door and flee the storeroom.");
			output("Later in the square you count your ill-gotten gains and find that you managed to snatch %s gold! That'll buy a few beers....",$res['gold']);
			villagenav();
			break;
			case "pouch":
			output("Amazed at your good luck, you creep in to find Cedrik, struggling to lift a gigantic keg of ale!");
			output("Luckily, you think fast and grab the pouch of gold Cedrik left by the door and flee the storeroom.");
			output("Later in the square you count your ill-gotten gains and find that you managed to snatch %s gold! That'll buy a few beers....",$res['gold']);
			villagenav();
			break;
			case "thrown":
			output("You walk into the storeroom, your liver trembling..... so much alcohol........");
			output("`n`nYou immediately start quaffing away from the nearest keg, quite unaware of Cedrik watching you from a corner, his face darkening in apoplectic anger.");
			output("However, you become aware of his presence when he grabs you by the scruff of your neck and forcibly throws you out of the inn, through the door, shouting about thieves all the way.");
			output("The wall which \"breaks\" your fall quite takes any enjoyment which you might have gained from the ale, as well as and bones which were still intact.");
			output("You stagger away from the inn, thinking that you had best wait a bit for Cedrik to forget this incident, as well as get that door fixed, before going in there again.");
			villagenav();
			break;
			case "locked":
			output("`3As you go to open the door, your liver trembling in anticipation, you slowly turn the handle and... nothing. The door is locked of course.");
			output("Desperately seeking the precious alcohol, you start battering on the door in vain, as the old oak holds firm.");
			output("Your efforts to open the door are too feeble to open the door.... and too feeble to hide the sound of approaching footsteps!");
			output("You rush upstairs and dive out of a handy window, just in time to avoid Cedrik, going to fetch another cask for his thirsty patrons.");
			output("Tired and covered in dust, you feel and look terrible, but at least you're still alive. You stagger back to the village, determined to drink less in the future.");
			villagenav();
			break;
			case "smash-happy":
			output("`3As you go to open the door, your liver trembling in anticipation, you slowly turn the handle and... nothing. The door is locked of course.");
			output("Desperately seeking the precious alcohol, you start battering on the door, to have the rotten timbers give way before your too-sober might! You are into the storeroom...........");
			output("`n`n`n`&You wake up in a forest clearing evidently some time later. You can't remember a thing about the last couple of hours, and that must be a good thing, right?");
			output("You stagger back to the edges of the forest, still completely blotto and very cheerful indeed.");
			addnav("Go to the Forest","forest.php");
			break;
			case "open":
			output("`3As you go to open the door, your liver trembling in anticipation, you slowly turn the handle and... the door swings open!");
			output("Amazed at your good luck, you creep in to find Cedrik, struggling to lift a gigantic keg of ale!");
			output("Luckily, you think fast and grab the pouch of gold Cedrik left by the door and flee the storeroom.");
			output("Later in the square you count your ill-gotten gains and find that you managed to snatch %s gold! That'll buy a few beers....",$res['gold']);
			villagenav();
			break;
			case "smash-hangover":
			output("`3As you go to open the door, your liver trembling in anticipation, you slowly turn the handle and... nothing. The door is locked of course.");
			output("Desperately seeking the precious alcohol, you start battering on the door, to have the rotten timbers give way before your too-sober might! You are into the storeroom...........");
			output("`n`nInterested in trying some of Cedrik's rarer stock, you go straight for a small keg near the door, and quaff down half the contents in one go....");
			output("`n`n`n`&You wake up in a forest clearing evidently some time later. You can't remember a thing about the last couple of hours, and from the way your head feels, that's a good thing.");
			output("You stagger back to the edges of the forest, still completely hammered and very unhappy indeed.");
			addnav("Go to the Forest","forest.php");
			break;
			case "smash-thrown":
			output("`3As you go to open the door, your liver trembling in anticipation, you slowly turn the handle and... nothing. The door is locked of course.");
			output("Desperately seeking the precious alcohol, you start battering on the door, to have the rotten timbers give way before your too-sober might! You are into the storeroom...........");
			output("You walk into the storeroom, your liver trembling..... so much alcohol........");
			output("`n`nYou immediately start quaffing away from the nearest keg, quite unaware of Cedrik watching you from a corner, his face darkening in apoplectic anger.");
			output("However, you become aware of his presence when he grabs you by the scruff of your neck and forcibly throws you out of the inn, through the door, shouting about thieves all the way.");
			output("The wall which \"breaks\" your fall quite takes any enjoyment which you might have gained from the ale, as well as and bones which were still intact.");
			output("You stagger away from the inn, thinking that you had best wait a bit for Cedrik to forget this incident, as well as get that door fixed, before going in there again.");
			villagenav();
			break;
		}
		page_footer();
	}

	// ------------------------------------------------------------------ the shop
	if ($op == "entershop") {
		page_header("Randall's Shop");
		thiefden_shopmenu(true);
		page_footer();
	}
	if ($op == "shop" && $doing === "") {
		page_header("Randall's Shop");
		thiefden_shopmenu(false);
		page_footer();
	}
	if ($op == "pvpdrugcheck") {
		page_header("Randall's Shop");
		$gemcost = thiefden_setting("pvpdruggemcost");
		$goldcost = thiefden_setting("pvpdruggoldcost");
		if (!get_module_setting("pvpdrug","thiefden") || thiefden_get("pvpdrugs") >= thiefden_setting("pvpdrugamount")) {
			output("`3Randall shakes his head. \"`\$I've nothing more of that for you today.`3\"");
		} else {
			output("`3You go to Randall, asking him about the strange powder and he looks slightly bored as he says, \"`\$Aye, something I've been experimenting with... not too much success as yet, I was trying to get something to keep me alert when I have to work.... long nights.");
			output("I \"acquired\" a strange root from a foreign merchant, he seemed to think it would perk me up, but it turns out it merely gives you a burst of energy, useful if you need to kill someone, but the effects the next day put me off.");
			output("You might want to use it, but be aware of the side effects. It'll cost you too:");
			if ($gemcost) output("%s gems,", $gemcost);
			if ($goldcost) output("%s gold,", $goldcost);
			output("and a terrible feeling the following morning. You'll have to take it now if ye buy, it doesn't travel well.`3\"");
			if ((int)$session['user']['gems']<$gemcost) {
				output("`n`nAlthough you are interested, you just don't have the gems to buy this.");
			} elseif ((int)$session['user']['gold']<$goldcost) {
				output("`n`nAlthough you are interested, you just don't have the gold to buy this.");
			} else {
				output("`n`nAlthough you are interested, you're a bit wary of the side effects. Do you want to buy this stuff?`n`n");
				thiefden_form("pvpdrug", "Take the Powder");
			}
		}
		addnav("Look Around","runmodule.php?module=thiefden&op=shop");
		villagenav();
		page_footer();
	}
	if ($doing !== "" && in_array($doing, $buyops, true)) {
		page_header("Randall's Shop");
		$out = $res['out'];
		switch ($doing) {
		case "train":
			if ($out == "nogold") {
				output("`3You go to ask Randall for training, but remember that you have no gold. Asking him when you can pay for his services could be a better idea.");
			} elseif ($out == "expert") {
				output("`3You go to Randall, and he listens to you with his head on one side before saying, \"`\$There is nothing more I can teach you, sneaksman. You've heard it all before.`3\" Your gold stays in your pouch.");
			} elseif ($out == "robbed") {
				output("`3You go to Randall with your gold pouch open which he lazily takes from you and glances inside.`n`nHe chuckles for a moment before saying, \"`\$Well, you do have some funds I guess, I can teach you a short lesson...");
				output("Lesson One: Never give your gold pouch to anyone, especially if you don't have enough gold to truly interest them...`3\". He throws you the empty pouch back, and you are about to complain when you remember that you are in his territory.");
				output("Nervously looking around for traps, you thank him for the lesson, and pocket your empty pouch, muttering to yourself.");
			} else {
				output("`3You go to Randall with your gold pouch open which he lazily takes from you and glances inside.`n`nHe chuckles for a moment before saying, \"`\$Well, you do have some funds I guess, I can teach you a few things...");
				output("Lesson One: Never give your gold pouch to anyone... anyone except me of course.`3\". He throws you the much lighter pouch back,");
				if ($res['low']) {
					output("and begins to talk at length on the benefits of certain lockpicks, the choice and care of equipment and the use of concealment.");
					output("At the end of the lecture, you know where you've been going wrong, and thank Randall for his time and expertise spent educating you.");
				} else {
					output("and starts to enlighten you on robbing, the use of shadows, use of poisons and all sorts of useful thieving topics.");
					output("At the end of the lecture, you know more about the mechanics of thievery, and you thank Randall for his time and expertise spent educating you.");
				}
				rawoutput((string)($res["extra"] ?? ""));
			}
			break;
		case "storekey":
			if ($out == "poor") {
				output("`3You start to go to Randall, asking about the keys, then notice his gaze go to your gold pouch. You look again at the label on the key, and feel ashamed as you realise that you don't have enough gold.");
				output("Perhaps you should buy something you can afford?");
			} else {
				output("`3You go to Randall, and ask for the key to the storeroom. He nods and says, \"`\$Remember, if you get caught with this.....`3\". You nod, and reply, \"`&Yeah, I know, you don't exist.`3\".");
				output("Both of you blink for a moment before he takes the gold and you get the key. You secure it in your pouch, hoping to run into the fabled storeroom some time so you can use it.");
			}
			break;
		case "truegem":
			if ($out == "poor") {
				output("`3You start to go to Randall, asking about the Truesight Gems, then notice his gaze go to your gems pouch. You look again at the label on the gem, and feel ashamed as you realise that you don't have enough gems.");
				output("Perhaps you should buy something you can afford?");
			} else {
				output("`3You go to Randall, and ask for one of the gems of Truesight. He nods and says, \"`\$This will help you earn gold... spot what others miss. It only lasts for one day, so use it wisely.`3\". You nod, and hand over the gems.");
				output("You secure the gem in your pouch, remembering to look through it when looting bodies.");
			}
			break;
		case "invisibility":
			if ($out == "poor") {
				output("`3You start to go to Randall, asking about the invisibility potion, then notice his gaze go to your gems pouch. You look again at the label on the potion, and feel ashamed as you realise that you don't have enough gems.");
				output("Perhaps you should buy something you can afford?");
			} else {
				output("`3You go to Randall, and ask for the potion of invisibility. He takes the gems from you, and warns you not to use it in here... here has his own ways of detecting thieves.");
				output("You stammer that you hadn't even considered such a thing, while eyeing the rack of potions, before taking the potion and slipping it into your pouch.");
			}
			break;
		case "poison":
			if ($out == "poor") {
				output("`3You start to go to Randall, asking about the vial of poison, then notice his gaze go to your gems pouch. You look again at the label on the vial, and feel ashamed as you realise that you don't have enough gems.");
				output("Perhaps you should buy something you can afford?");
			} else {
				output("`3You go to Randall, and ask for one of the vials of poison, muttering about the price as you hand over the gems.");
				output("He smiles for a moment, then pours a little of the vial onto the table. As the table starts to smoke he explains that his solution is more potent than what you will have been able to come up with on your own.");
				output("Nodding at his demonstration, you pocket the vial with great care.");
			}
			break;
		case "pvpdrug":
			if ($out == "poor") {
				output("`3You ask for the powder, but the money in your pouches has gone! You feel very embarrassed.");
			} else {
				output("`3You ask for the powder, and Randall hands it to you carefully after taking your money.");
				output("Although it smells a little disgusting, having a greenish tinge to it, you down it anyway, and feel energised!");
				output("Randall looks at you almost concerned as strength flows into you.... though you know that it will not feel so good tomorrow.");
				output("`n`n`&You gain a player vs player fight!");
			}
			break;
		}
		addnav("Look Around","runmodule.php?module=thiefden&op=shop");
		villagenav();
		page_footer();
	}

	// ------------------------------------------------------------------ Randall's goods, before a fight
	if ($op == "goods" || $doing == "use") {
		page_header("Randall's Goods");
		if ($doing == "use") {
			$item = (string)httpget('item');
			if ($res['out'] == "active") {
				output("`7Its effect is already on you; another dose would only be wasted.`n`n");
			} elseif ($item == "invis") {
				output("`7You quickly quaff the potion of concealment. You will fade out of your next enemy's sight.`n`n");
			} else {
				output("`7You apply some poison to your weapon. Your next enemy will not enjoy it.`n`n");
			}
		} else {
			output("`7Randall's potions and vials only work for a short while once used, and the heat of a fight is no time to fumble for them. Use one here, and it takes effect in your next fight.`n`n");
		}
		$any = false;
		foreach (array("invis"=>array("invispotions","Potion of Concealment","Use a Potion of Concealment"),
				"poison"=>array("poisonvials","Vial of Poison","Use a Vial of Poison")) as $item=>$info) {
			$have = thiefden_get($info[0]);
			output("`3%s: `^%s`n", translate_inline($info[1]), $have);
			if ($have > 0) {
				$any = true;
				rawoutput(resurrection_content_form("runmodule.php?module=thiefden&op=use&item=".$item, "thiefden-use-".$item, thiefden_context("use-".$item))
					. "<button class='" . resurrection_button_class(true) . "'>"
					. htmlspecialchars(translate_inline($info[2]), ENT_QUOTES, 'UTF-8') . "</button></form>");
			}
		}
		if (!$any) output("`n`7You have nothing of Randall's left.`n");
		addnav("F?Return to the Forest","forest.php");
		villagenav();
		page_footer();
	}

	page_header("How did you get here?");
	output("`@In a shower of sparks and cheap-looking special effects Sneakabout appears before you in a somwehat tatty wizards robe.");
	output("\"`^What are you doing here? Don't you know that you're meant to be shopping at Randall's store? Stop lazing around!`@\"");
	output("With that he disappears back to wherever he came from with a wave of his cloak, obviously through a trapdoor pathetically concealed in the floor.");
	output("`n`nThere is nothing interesting here. Why not go back to the village?");
	addnav("Return to the Village","village.php");
	page_footer();
}
