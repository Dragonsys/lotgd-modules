<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function cora_getmoduleinfo()
{
 $info = array(
	"name"=>"Cora in the Forest",
	"author"=>"`@Nightborn`0<br>Converted by Eric Baugh",
	"version"=>"2.0.2",
	"category"=>"Forest Specials",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/cora/cora.zip",
	"settings"=>array(
	"Cora - Settings,title",
	"loss"=>"Experience lost to Cora's treatment (percent),range,1,20,1|5",
	"fightexp"=>"Experience gained from the fight (percent),range,1,20,1|8",
	"coraname"=>"Name of Cora (colour codes allowed),text|Cora",
	"Note: she should be female... otherwise the texts may need adjusting with the translation tool,note",
  ),
	"prefs"=>array(
	"Cora - User Preferences,title",
	// The forest encounter id of the Cora fight this player was handed (empty when none).
	"encounter"=>"Fight in progress (forest encounter id),viewonly",
  ),
  );
 return $info;
}
function cora_install()
{
 module_addeventhook("forest", "return 100;");
 // The fight runs on the forest's own combat route; these hooks add Cora's own outcome.
 module_addhook("battle-victory");
 module_addhook("battle-defeat");
 module_addhook("alter-gemchance");
 module_addhook("newday");
 module_addhook("creatureportrait");
 if (is_module_active("cora")) output_notl("`c`bModule Cora updated`b`c`n`n");
 return true;
}
function cora_uninstall()
{
 return true;
}

/**
 * Hands the fight with Cora to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function cora_startfight(array $enemy): bool
{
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
	// No row in the creatures table: the highest id the forest accepts, which no real creature has.
	$enemy += array("creatureid"=>2147483647, "creaturegold"=>0, "creatureexp"=>0, "diddamage"=>0,
		"playerstarthp"=>(int)$session['user']['hitpoints']);
	$enemy['creaturehealth'] = max(1, (int)$enemy['creaturehealth']);
	$enemy['creaturemaxhealth'] = $enemy['creaturehealth'];
	$encounter = bin2hex(random_bytes(16));
	$session['user']['badguy'] = createstring(array(
		"enemies"=>array($enemy),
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
	set_module_pref("encounter", $encounter, "cora");
	return true;
}

/** Whether the battle that just ended is the Cora fight this module handed to the forest. */
function cora_isours(array $args): bool
{
	global $options;
	$encounter = (string)get_module_pref("encounter", "cora");
	return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
		is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that Cora was beaten (the gem roll follows the victory hook). */
function cora_won(?bool $set = null): bool
{
	static $won = false;
	if ($set !== null) $won = $set;
	return $won;
}

function cora_dohook($hookname,$args)
{
	global $session;
	switch ($hookname) {
	case "battle-victory":
		if (!cora_isours($args)) break;
		clear_module_pref("encounter", "cora");
		cora_won(true);
		$name = (string)($args['creaturename'] ?? '');
		//output("`b`n`#Kommentarlose Löschung entfände der gesamte Verein als geschmacklos und niveaulos. MFG`b");
		//output("`n`@...röchelt sie...");
		output("`n`n`@...%s`@ dies by your hand; somehow you survived her..",$name);
		addnews("%s`^ survived an encounter with %s`^! Congratulations!",$session['user']['name'],$name);
		$exp=(int)get_module_setting("fightexp","cora");
		// Experience is whole and unsigned; 1.1.2's MySQL rounded the float the original added.
		$expgain = (int)round($session['user']['experience']*$exp/100);
		if ($expgain>0) output(" You gain `^%s percent`@ experience!`n",$exp);
		$session['user']['experience']+=$expgain;
		break;
	case "battle-defeat":
		if (!cora_isours($args)) break;
		clear_module_pref("encounter", "cora");
		break;
	case "alter-gemchance":
		// The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
		if (cora_won()) {
			cora_won(false);
			$args['chance'] = 2147483647;
		}
		break;
	case "creatureportrait":
		// The battle screen's card: Cora has no portrait of its own; show the humanoid fallback while her fight
		// is this player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
		$creature = $args['creature'] ?? array();
		// The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
		// carry this module's encounter id too, as the newday hook checks.
		$encounter = (string)get_module_pref("encounter", "cora");
		if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
			(string)($creature['creatureid'] ?? '') === '2147483647' &&
			$encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
			$args['type'] = 'humanoid';
		}
		break;
	case "newday":
		// Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
		$encounter = (string)get_module_pref("encounter", "cora");
		if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
			clear_module_pref("encounter", "cora");
		}
		break;
	}
	return $args;
}
function cora_runevent($type,$link)
{
 global $session;
 $cora=(string)get_module_setting('coraname');
 $session['user']['specialinc'] = "module:cora";
 $op = httpget('op');

 switch ($op)
 {
  case "":
	output("`@ From some distance away you hear wild babbling and decide to get to the bottom of it.");
	output(" You step closer and make out a wildly wriggling, scolding `^%s`0 stuck on a branch.",$cora);
	output(" She sends a torrent of words your way; somewhere in among all those words you make out a \"Please help me down from here\".");
	output_notl("`n`n");
	output("What will you do? ");
	output_notl("`n`n");
	output("`v-> Climb the tree, of course only after protecting yourself well enough with earmuffs against her weapon, the torrent of words");
	output_notl("`n");
	output("-> Seize the moment and pelt the helpless creature with admin quotes");
	output_notl("`n");
	output("-> Give her a bit of a beating and set the world free!");
	output_notl("`n");
	output("->Walk away with a grin on your face");
	addnav("Climb + earmuffs",$link."op=climb");
    addnav("Seize the moment",$link."op=chance");
	addnav("Give her a beating",$link."op=prefight");
   addnav("Walk away grinning",$link."op=walk");
   break;
  case "climb":
   output("`@Well equipped, you escape up a nearby tree and watch for a while.");
   output_notl("`n");
   $randomchance=e_rand(0,5);
   switch ($randomchance) {
		case 0:
			output("But sadly you're out of luck, and the branch beneath you gives way while you're holding your belly with laughter.");
			output_notl("`n");
			$damage=(int)e_rand(0,$session['user']['hitpoints']/2);
			if ($session['user']['hitpoints']-$damage>0) {
				output("You fall down and take %s damage!",$damage);
				$session['user']['hitpoints']-=$damage;
				}
			break;
		case 1:
			output("`kOh no! Your earmuffs have fallen off, and now your ears are flapping!`n");
			output("All you can do is sit there helplessly while you're buried in spam!");
			output_notl("`n`n");
			output("In the end you flee with a ringing in your ears");
			addnews("%s`p was `\$spammed`p in the forest by `^%s`0!!!",$session['user']['name'],$cora);
			apply_buff('coraspam',
				array(
				"name"=>"`)$cora's Whining", //no, this is not tl-ready... but in 1.0.7 you can change this to "name"=>array("`)%s`0's Whining",$cora), and it's ok
				"rounds"=>30,
				"wearoff"=>"You can hear normally again.",
				"atkmod"=>0.8,
				"defmod"=>0.8,
				"roundmsg"=>"$cora's words are ringing in your ears!",
				"schema"=>"module-cora",
				));
			break;
		case 2:
			output("`@After a while you take pity on her and rescue her. She is so grateful that she spends hours thanking you.");
			output_notl("`n`n");
			$loss=(int)e_rand(0,$session['user']['turns']/2);
			if ($session['user']['turns']>0) {
				output("You lose time for %s forest fights!",$loss);
				$session['user']['turns']=max(0, $session['user']['turns']-$loss);
				}
			break;
		case 3:
			output("`kOh no! The branch breaks and you fall flat into a thorn bush.`n");
			output("What's worse, the nagging or the pain...`n`n");
			$loss=e_rand(1,3);
			output("You scratch your face and lose %s charm points!",$loss);
			$session['user']['charm']=max(0, $session['user']['charm']-$loss);
			break;
		case 4:
			output("`pWhoa, she's dropped her purse.... ^^ well, it needs a better owner.");
			output_notl("`n`n");
			$gain=(int)e_rand(1,($session['user']['turns']+$session['user']['level'])*50);
			output("You help yourself to `^%s gold pieces`p.",$gain);
			$session['user']['gold']+=$gain;
			// No break, as in the original: the purse also gives the charm result below.
		case 5:
			output("`^You're enjoying yourself so much that you return to the village with a beaming smile.");
			output_notl("`n`n");
			output("`^You feel `%charming`^!");
			$session['user']['charm']+=e_rand(1,3);
			break;
		}
		$session['user']['specialinc'] = "";
		break;
	case "chance":
		output("`@Of course you seize the moment.");
		output("`n`nFrom `Q\"How to Torment My Users - A Handbook for Admins\"`@ you quote a few holy verses.");
		output_notl("`n`n");
		output("It has the desired effect... soon the whining is enormous.");
		$randomchance=e_rand(0,2);
		switch ($randomchance)
		{
		case 0:
			output("`n`n`@Oh, that hit home, she writhes in mortal agony.");
			output_notl("`n`n");
			output("It hit home so well that you stride off `%charmingly`@.");
			$session['user']['charm']++;
			break;
		case 1:
			output("`k`n`nOops, that backfired: she managed to free herself and is pouncing on you right now.`@");
			output_notl("`n`n");
			output("After several hours she releases you from her \"care\".`n");
			output("Whatever happened, `\$nobody`@ will ever know... You have deliberately erased part of your memory.");
			output_notl("`n`n");
			$loss=(int)get_module_setting('loss');
			output("You lose %s percent of your experience!",$loss);
			// Experience is whole and unsigned; 1.1.2's MySQL rounded the float the original stored.
			$session['user']['experience']=max(0, (int)round($session['user']['experience']*(1-$loss/100)));
			break;
		case 2:
			output("`@Hmm.... after your victory you trot off at a leisurely pace!");
			output_notl("`n`n");
			output("In high spirits you throw yourself into the next adventure.");
			apply_buff('corasstrafe',
			array(
			"name"=>"`^Elation",
			"rounds"=>30,
			"wearoff"=>"The great feeling is gone, $cora forgotten.", //change this like in the comment above
			"atkmod"=>1.2,
			"defmod"=>1.2,
			"roundmsg"=>"Her torment lifts your spirits!",
			"schema"=>"module-cora",
			));
			break;
		}
		$session['user']['specialinc'] = "";
		break;
	case "walk":
		output("`@You decide to flee from this eerie creature as fast as you can and take to your heels.");
		output_notl("`n`n");
		switch (e_rand(0,2)) {
			case 0:
				output("Once she is out of reach, you take a deep breath and are so relieved that you feel the energy for another forest fight");
				$session['user']['turns']++;
				break;
			case 1:
				output("Once she is out of reach, you find some gold!");
				$session['user']['gold']+=(int)e_rand(1,100);
				break;
			case 2:
				output("Oh dear, you really are clumsy. You tripped over %s`0's things.",$cora);
				output_notl("`n`n");
				$damage=(int)e_rand(1,$session['user']['hitpoints']/3);
				if ($session['user']['hitpoints']-$damage>0) {
					output("You lose %s hitpoints!",$damage);
					$session['user']['hitpoints']-=$damage;
				}
				break;
			}
		$session['user']['specialinc'] = "";
		break;
	case "prefight":
		output("`@You want to find out, and approach her with your weapon drawn!");
		$level = (int)$session['user']['level'];
		$enemy = array(
			"creaturename"=>"`%$cora`0", //change this like in the comment above
			"creaturelevel"=>$level+1,
			"creatureweapon"=>"Mega Spam",
			"creatureattack"=>$level+(int)$session['user']['dragonkills']+1,
			"creaturedefense"=>(int)e_rand($session['user']['defense']/2,$session['user']['defense']+e_rand(1,5)),
			"creaturehealth"=>(int)($level*5+round(e_rand($level,($session['user']['maxhitpoints']-$level*5)))),
		);
		if ($level<5) {
			$enemy['creaturename']="`%little $cora"; //change this like in the comment above
			$enemy['creatureweapon']="`%Baby Spam";
		} else if ($level>9) {
			$enemy['creaturename']="`\$mighty $cora"; //change this like in the comment above
			$enemy['creatureweapon']="`%Killer Spam from the 7 Hells";
		}
		// The original's death line; the forest's defeat page shows it.
		$enemy['creaturewin']="`@You are dead, killed by ".$enemy['creaturename']."`@.";
		if (!cora_startfight($enemy)) {
			// The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
			output_notl("`n`n");
			output("`@But before you reach her she wriggles free, drops from the branch and vanishes into the trees, still chattering.");
			addnav("Return to the forest","forest.php");
			break;
		}
		addnav(array("Fight %s`0",$enemy['creaturename']),"forest.php?op=fight");
		break;
 }

}

function cora_run(){
}
