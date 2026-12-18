<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");
require_once("lib/villagenav.php");

function rewardtheshadows_getmoduleinfo(){
	$info = array(
		"name"=>"Reward the Shadows",
		"version"=>"2.1.0",
		"author"=>"Night<br>Converted by Eric Baugh",
		"category"=>"Made By Night",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rewardtheshadows/rewardtheshadows.zip",
		"settings"=> Array(
			"Reward the Shades Settings,title",
				"attempts"=>"How many times are they allowed to reap a reward?,int|1",
				"mingravefights"=>"Min gravefights to get?,int|2",
				"maxgravefights"=>"Max gravefights to get?,int|4",
				"minfavor"=>"Min favor to get?,int|10",
				"maxfavor"=>"Max favor to get?,int|50",
				"newweapon"=>"Name of the new Weapon?,text|Shadow Sword",
				"newarmor"=>"Name of the new Armor?,text|Shadow Cape",
			),
		"prefs"=> Array(
			"Reward the Shades User Settings,title",
			"attempts"=>"How many times has the user attempted today?,int|0",
		),
	);
	return $info;
}

function rewardtheshadows_install(){
		module_addhook("footer-shades");
        module_addhook("newday");
        module_addhook("scene");
 return true;
}

function rewardtheshadows_uninstall(){
	return true;
}

function rewardtheshadows_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'rewardtheshadows') {
				$args['file'] = 'assets/rewardtheshadows/scene.webp';
				$args['alt'] = translate_inline("Shades: Reward the Shadows");
			}
			break;
		case "footer-shades":
			addnav("Things to do");
			addnav("Flourishing Spirits","runmodule.php?module=rewardtheshadows");
		break;
		case "newday":
			set_module_pref("attempts",0,"rewardtheshadows");
		break;
	}
return $args;
}

/** The state the gift form is bound to: the player, the tries used and the tries allowed. */
function rewardtheshadows_context(){
	global $session;
	return (int)$session['user']['acctid'].":gimmie:".(int)get_module_pref("attempts","rewardtheshadows").":".max(0,(int)get_module_setting("attempts","rewardtheshadows"));
}

/** A whole number setting, at least 0. */
function rewardtheshadows_number($setting){
	return max(0,(int)get_module_setting($setting,"rewardtheshadows"));
}

function rewardtheshadows_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=rewardtheshadows&op=gimmie";
	$allowed = rewardtheshadows_number("attempts");

	// Only the dead walk among the shades.
	if (!empty($session['user']['alive'])){
		page_header("The Flourishing Spirits");
		output("`)The shades pay no attention to the living.");
		villagenav();
		page_footer();
	}

	$gift = null;
	if ($op=="gimmie" && $post){
		$refusal = "You did not take a gift. Nothing was changed.";
		// The tries start again at the new day, so a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()){
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "The Flourishing Spirits", $refusal, array("Return to the Shades","shades.php"));
		}
		resurrection_consume_action("rewardtheshadows-gimmie", rewardtheshadows_context());
		try {
			$gift = resurrection_player_mutation(function () use ($allowed) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "rewardtheshadows"));
				unset($GLOBALS['module_prefs'][$uid]['rewardtheshadows']);
				$used = (int)get_module_pref("attempts","rewardtheshadows");
				// 1.1.2 let one more try through than the setting allows (> where >= was meant).
				if ($used >= $allowed) return array("been");
				// A try is used up once, whatever the box holds (1.1.2 counted most of them twice).
				set_module_pref("attempts",$used+1,"rewardtheshadows");
				$roll = e_rand(1,5);
				switch($roll){
					case 2:
						$min = rewardtheshadows_number("minfavor");
						$max = rewardtheshadows_number("maxfavor");
						$favor = e_rand(min($min,$max), max($min,$max));
						$session['user']['deathpower'] = (int)$session['user']['deathpower'] + $favor;
						debuglog("gained $favor favor at rewardtheshadows");
						return array("favor",$favor);
					case 3:
						$min = rewardtheshadows_number("mingravefights");
						$max = rewardtheshadows_number("maxgravefights");
						$gravefights = e_rand(min($min,$max), max($min,$max));
						$session['user']['gravefights'] = (int)$session['user']['gravefights'] + $gravefights;
						debuglog("gained $gravefights gravefights at rewardtheshadows");
						return array("gravefights",$gravefights);
					case 4:
						// 1.1.2 compared (==) here instead of assigning, so the weapon was never renamed.
						$wep = mb_substr((string)get_module_setting("newweapon","rewardtheshadows"),0,50,'UTF-8');
						$session['user']['weapon'] = $wep;
						debuglog("weapon is now $wep from rewardtheshadows");
						return array("weapon",$wep);
					case 5:
						$def = mb_substr((string)get_module_setting("newarmor","rewardtheshadows"),0,50,'UTF-8');
						$session['user']['armor'] = $def;
						debuglog("armor is now $def from rewardtheshadows");
						return array("armor",$def);
				}
				return array("offended");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "The Flourishing Spirits", $refusal, array("Return to the Shades","shades.php"));
		}
	}

	page_header("The Flourishing Spirits");
	if ($gift === null){
		if ($op=="gimmie" && (int)get_module_pref("attempts","rewardtheshadows") >= $allowed){
			// A bare GET of the gift, or one with no tries left.
			output("`)Before the Spirit gives you the gift it gives you a strange look.");
			output(" `&\"`4HEY! You have been here already! Begone!`&\"`)");
			output("You rush out of there before the Spirit gets mad...");
			addnav("To the Shades","shades.php");
		}else{
			resurrection_checkday_on_rollover();
			output("`)You float to a near Mausoleum, seekings a dead adventure.");
			output("As you near the Mausoleum a small voice whispers out to you, `&\"`4Over here... Come over here...`&\"`). Hoping that this is the adventure you are looking for, you float over.");
			output("The voice calls out to you again, tellings you to hurry up. You start to rush over...`n`n As you get there you wonder where the voice is comming from; out of nowhere,");
			output(" a spirit-like hand lands on your ghostly shoulder. `&\"`4Would you care for a small gift...?`&\"`).`nYou sigh, thinking that this would be your big adventure. You nod though, thinking a gift is what you deserve.");
			output("The Spirit begins talking again,  `&\"`4Great! Over my adventures here in the Graveyard and the Shades, I have aquired many things that I have no use for. So I will give you a random box, and in that random box is a gift!`&\"`)");
			output("`n`nDo you take a Gift?");
			if ((int)get_module_pref("attempts","rewardtheshadows") >= $allowed){
				output("`n`n`)The Spirit gives you a strange look. `&\"`4HEY! You have been here already! Begone!`&\"`)");
			}else{
				rawoutput("<p>".resurrection_content_form($url, "rewardtheshadows-gimmie", rewardtheshadows_context())
					. "<button class='" . resurrection_button_class(true) . "'>"
					. htmlspecialchars(translate_inline("Yes, Gimmie"), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
			}
			tlschema("nav");
			addnav("No, Let me Go","shades.php");
			tlschema();
		}
	}elseif ($gift[0] == "been"){
		output("`)Before the Spirit gives you the gift it gives you a strange look.");
		output(" `&\"`4HEY! You have been here already! Begone!`&\"`)");
		output("You rush out of there before the Spirit gets mad...");
		addnav("To the Shades","shades.php");
	}elseif ($gift[0] == "offended"){
		output("`)The Spirit looks shocked because you said `&'`!Yes, Gimmie.`&'`) with so much greed in your voice!");
		output("After a few moments the Spirit says, `&\"`4'Gimmie'!? Is that how you talk to a `bSPIRIT`b that is willing to `bGIVE`b you something!?");
		output("I would think not! Begone!\"`)`nFearing the Spirit you should flee to the Shades!");
		tlschema("nav");
		addnav("Flee!","shades.php");
		tlschema();
	}else{
		output("The Spirit says, `&\"`4Great. Here is your Box, when you want your Gift, you may open it up and see what you have gotten.`&\"`)");
		output("The Spirit leaves you now to open up your Gift. You wonder to yourself, what could a Spirit collect down here?");
		output("You shrug it off and begin to open up the Gift, the Gift is in a Black Bag and the tissue paper in the bag is Black with White Skulls on it.");
		output("`)`n`nYou reach your hand in to the bag and pull your gift out.");
		if ($gift[0] == "favor"){
			output("The gift is a pair of red crystals, as you hold the crystals you feel as though you have more Favor with the Overlord of Death.");
			output("You gain `^%s`) Favor!", $gift[1]);
		}elseif ($gift[0] == "gravefights"){
			output("The gift is a pair of red crystals, as you hold the crystals you feel as though you have more time to Torment the Creatures of the Underworld.");
			output("You gain `^%s`) Torments!", $gift[1]);
		}elseif ($gift[0] == "weapon"){
			output("The gift is a %s`)! You swing it around to see if it feels right.", $gift[1]);
			output("Your weapon is now a  `^%s`)!", $gift[1]);
		}else{
			output("The gift is a %s`)! You put it on to see if it feels right.", $gift[1]);
			output("Your armor is now a  `^%s`)!", $gift[1]);
		}
		tlschema("nav");
		addnav("The Shades","shades.php");
		tlschema();
	}
	page_footer();
}
