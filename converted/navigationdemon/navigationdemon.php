<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Details:
 * This module checks the amount of navigations a user has and allows them to fix their navigations if they have 0
 * You can also set a price to pay for users to summon the demon at any time
History Log:
 * Version 1.0:
   o Seems stable
 * Version 1.1:
   o Works with LotGD 1.0
*/
require_once('lib/villagenav.php');

function navigationdemon_getmoduleinfo(){
	$info = array(
		"name"=>"Navigation Demon",
		"version"=>"2.0.1",
		"author"=>"`@CortalUX`0<br>Converted by Eric Baugh",
		"category"=>"General",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/navigationdemon/navigationdemon.zip",
		"settings"=>array(
			"Navigation Demon - Settings,title",
			"price"=>"Price to fix navigation?,int|1500",
			"(users can do this for free if their navigations are definately broken- but you can allow users to break out of a specialinc in the forest or the village- for a fee),note",
			"(set the price to 0 to turn off),note",
		),
		"prefs"=>array(
			"Navigation Demon - Information,title",
			"times"=>"Amount of times that the demon has been summoned?,int|0",
		),
	);
	return $info;
}

function navigationdemon_install(){
	if (!is_module_active('navigationdemon')){
		output("`n`c`b`QNavigation Demon Module - Installed`0`b`c");
	}else{
		output("`n`c`b`QNavigation Demon Module - Updated`0`b`c");
	}
	module_addhook("everyfooter");
	module_addhook("charstats");
	module_addhook("scene");
	return true;
}

function navigationdemon_uninstall(){
	output("`n`c`b`QNavigation Demon Module - Uninstalled`0`b`c");
	return true;
}

/** The form that summons the demon: it changes the player's state, so it is a POST with the game's tokens. */
function navigationdemon_form($op, $attributes = '', $label = ''){
	global $session;
	require_once('lib/content_editor.php');
	$url = "runmodule.php?module=navigationdemon&op=".$op;
	$context = (int)$session['user']['acctid'].":navigationdemon-".$op;
	if ($label === '') $label = translate_inline("Summon the Navigation Demon!");
	return resurrection_content_form($url, "navigationdemon-".$op, $context, $attributes)
		. "<button class=\"".resurrection_button_class($op === 'fix')."\">".htmlspecialchars($label, ENT_QUOTES, 'UTF-8')."</button></form>";
}

function navigationdemon_dohook($hookname,$args){
	global $session,$SCRIPT_NAME;
	switch ($hookname) {
		case "scene":
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'navigationdemon') {
				$args['file'] = 'assets/navigationdemon/scene.webp';
				$args['alt'] = translate_inline("A Dark Vial");
			}
		break;
		case "everyfooter":
			// 1.1.2 offered a link to anyone on a page with no navigation. A signed-in player is the one who can use it.
			if (!empty($session['user']['loggedin']) && !empty($session['user']['acctid'])) {
				$x = navcount();
				if ($x<=0) {
					rawoutput("<div class='rz-center'>");
					output("`n`n`@%s`n%s`n", translate_inline("Your navigations appear to be corrupt."), str_replace("%s","`#CortalUX`@",translate_inline("Potion Master %s gave you a demon summoning Vial.. maybe this will help.")));
					rawoutput(navigationdemon_form("fix"));
					rawoutput("</div>");
				}
			}
		break;
		case "charstats":
			$price = (int)get_module_setting('price');
			if ($price>0&&(int)($session['user']['gold'] ?? 0)>=$price) {
				$script = substr((string)$SCRIPT_NAME,0,(int)strrpos((string)$SCRIPT_NAME,"."));
				if ($script=='village'||$script=='forest') {
					if (($session['user']['specialinc'] ?? '')!=''||($session['user']['specialmisc'] ?? '')!='') {
						$t = translate_inline("Navigation");
						$y = sprintf(translate_inline("Summon the Navigation Demon! (%s gold)"), number_format($price));
						addcharstat("Extra Info");
						addcharstat($t, navigationdemon_form("payfix", resurrection_presentation('inline-form'), $y));
					}
				}
			}
		break;
	}
	return $args;
}

function navigationdemon_run(){
	global $session;
	require_once('lib/content_editor.php');
	$op = (string)httpget('op');
	if ($op !== "payfix") $op = "fix";
	$url = "runmodule.php?module=navigationdemon&op=".$op;
	$context = (int)$session['user']['acctid'].":navigationdemon-".$op;
	$price = max(0, (int)get_module_setting('price'));
	page_header("A Dark Vial");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		// A page only shows the form; the demon is called by pressing its button.
		if ($op == "payfix") {
			output("`@A small and unassuming dark black vial hangs in a pouch of the Potion Master. He wants %s gold for it.`n`n", $price);
		} else {
			output("`@A small and unassuming dark black vial lies in your %s`@.`n`n", $session['user']['armor']);
		}
		rawoutput(navigationdemon_form($op, '', $op == "payfix" ? sprintf(translate_inline("Summon the Navigation Demon! (%s gold)"), number_format($price)) : ''));
		if ($session['user']['alive']) villagenav(); else addnav("Return to the Shades","shades.php");
		page_footer();
	}
	resurrection_consume_action("navigationdemon-".$op, $context);
	try {
		resurrection_player_mutation(function () use ($op, $price) {
			global $session;
			if ($op == "payfix") {
				if ($price <= 0) throw new DomainException('The demon is not for hire.');
				if ((int)$session['user']['gold'] < $price) throw new DomainException('Not enough gold.');
				if (($session['user']['specialinc'] ?? '') == '' && ($session['user']['specialmisc'] ?? '') == '') throw new DomainException('Nothing to fix.');
				$session['user']['gold'] = max(0, (int)$session['user']['gold'] - $price);
				output("`@Remembering an ancient chant, you speak..`nOpening a hole into time and space, you place %s gold upon a golden counter, and buy a Transport Potion from %s, which you put within your %s, before remembering why you bought it... you wish you could make gates big enough to step through.`n",$price,"`#CortalUX`@",$session['user']['armor']);
			}
			set_module_pref('times',(int)get_module_pref('times')+1);
			output("`@Removing a small and unassuming dark black vial from within your %s`@, you stare at the swirling grey mist within, noticing for the first time the embossed letters on the strange container... Recalling %s's instructions, you run your fingers upon the characters, and they begin to glow a faint red. Reading the letters, they at first seem to be absolute nonsense.. before they elusively shift into other forms, before you finally manage to understand them..`nReading the vial, you say the instructions aloud.`n`3\"`&If you want to hit the road Jack, hit the floor with me.`3\" you speak...`n`@Throwing the bottle to the floor, the vial shatters with a noise that sounds uncannily like a doorbell.. ding dong.. before spreading into a mist made out of a thousand glass pieces, augmented by the thick oily mist that had been within the broken container.`nA sinisterly booming voice shouts \"`^You rang?`@\"`nNodding nervously, the creature, that you assume to be a transportation demon, sighs, clicks it's fingers, and says \"`^Where'd you wanna go? Hurry up, my link to multimap won't last all day.`@\"`nWondering what this 'multimap' is, you speak the name of %s, before gasping in astonishment as a tripledecker bus appears from a large green whirlwind that erupts from the sky.`nAs you stand looking in amazement, the demon, now dressed as a conductor, waves it's hands, directing the flow of the shardlike mist, which then carries you to the bus, as the demon yells \"`^I couldn't wait all day mate! Time is money, find yerself a seat, get onto the bus.`@\"`nLooking exasperated, the demon shouts vaguely in the direction of a wizardlike group of passengers, staring at a skinny boy with a scar on his forehead, \"`^Oi, potter, move over!`@\"`nOnce you are seated on a slimy, worn, brown leather couch, the demon rings the bell, and the bus starts with a lurch.`nA few moments later, the demon yells, \"`^Next stop %s!`@\" before shoving you out of the door, in the direction of the square. \"`^Next time mate, bring a map!`@\" it sniggers.`nHead a-whirling, the bus seemingly evaporates, and a small black vial drops into your hand, which you then put within your %s`@.",$session['user']['armor'],"`#CortalUX`@",$session['user']['location'],$session['user']['location'],$session['user']['armor']);
			/*
			We reset the specialinc and specialmisc.
			A stored fight (badguy) is left alone: Resurrection keeps a forest fight as stored state that its own pages
			continue (Run is always offered), and 1.1.2 cleared it here, which would let a player walk out of any fight.
			If the user got this error from, say, within the 'worldmap'
			module, or the 'house' module, the location wouldn't be a
			name of a village, however this will be sorted out by
			'village.php' anyway.
			*/
			$session['user']['specialinc']="";
			$session['user']['specialmisc']="";
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, 'The demon did not come. Nothing was changed.', 'A Dark Vial', 'The demon did not come. Nothing was changed.');
	}
	if ($session['user']['alive']) villagenav(); else addnav("Return to the Shades","shades.php");
	page_footer();
}
