<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");
require_once("lib/villagenav.php");

function funkwagnalls_getmoduleinfo(){
	$info = array(
		"name"=>"Funk & Wagnalls",
		"author"=>"Deedee & Mentaloid<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/funkwagnalls/funkwagnalls.zip",
		"description"=>"Allows a user to be able to spend a configurable amount of gems & gold to buy an enchanted mayo jar.  Fan tribute to Johnny Carson.",
		"settings"=>array(
			"Funk & Wagnalls,title",
			"minlevel"=>"Minimum level to buy,int|15",
			"maxgold"=>"Maximum gold stored,int|3000",
			"costgold"=>"Cost in gold,int|3000",
			"costgems"=>"Cost in gems,int|15"
		),
		"prefs"=>array(
			"Funk & Wagnalls,title",
			"jarexists"=>"Does this person own a jar,int|0",
			"jarvalue"=>"value of jar,int|3000"
		)
		);
	return $info;
}
function funkwagnalls_install(){
	module_addhook("village");
	module_addhook("scene");
	return true;
}
function funkwagnalls_uninstall(){
	return true;
}
function funkwagnalls_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'funkwagnalls') {
				$args['file'] = 'assets/funkwagnalls/scene.webp';
				$args['alt'] = translate_inline("Village: Funk & Wagnalls");
			}
			break;
		case "village":
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav("Funk & Wagnalls","runmodule.php?module=funkwagnalls&op=enter");
			break;
		}
	return $args;
}

/** The shop's terms as whole numbers; the price of a jar is the gold it holds plus the gold fee. */
function funkwagnalls_terms(): array {
	$maxgold = max(0, (int)get_module_setting('maxgold', 'funkwagnalls'));
	return array(
		"minlevel"=>(int)get_module_setting('minlevel', 'funkwagnalls'),
		"maxgold"=>$maxgold,
		"costgold"=>max(0, (int)get_module_setting('costgold', 'funkwagnalls')),
		"costgems"=>max(0, (int)get_module_setting('costgems', 'funkwagnalls')),
		"reqgold"=>max(0, (int)get_module_setting('costgold', 'funkwagnalls')) + $maxgold,
	);
}

function funkwagnalls_context(string $op, array $t): string {
	global $session;
	return (string)$session['user']['acctid'].":".$op.":".$t['reqgold'].":".$t['costgems'].":".$t['maxgold'];
}

/** A button in a POST form with the game's one-use token; one token scope for each op. */
function funkwagnalls_form(string $op, string $label, array $t): string {
	return resurrection_content_form("runmodule.php?module=funkwagnalls&op=".$op, "funkwagnalls-".$op, funkwagnalls_context($op, $t))
		. "<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline($label), ENT_QUOTES, 'UTF-8')."</button></form>";
}

function funkwagnalls_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$t = funkwagnalls_terms();
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=funkwagnalls&op=enter";
	if (strlen($op) < 1) { $op = 'enter';}
	// 1.1.2 changed gold and gems on the GET of op=enchant and op=open, and trusted the nav flow. Both are POSTs now, and
	// each checks again what the entry page checked.
	if (($op == "enchant" || $op == "open") && !$post) $op = 'enter';

	$result = "";
	if ($op == "enchant" || $op == "open") {
		$refusal = ($op == "enchant" ? "You did not enchant a jar. Nothing was changed." : "You did not open the jar. Nothing was changed.");
		resurrection_consume_action("funkwagnalls-".$op, funkwagnalls_context($op, $t));
		try {
			resurrection_player_mutation(function () use ($op, $t) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
					true, array("funkwagnalls", $uid));
				unset($GLOBALS['module_prefs'][$uid]['funkwagnalls']);
				$jar = (int)get_module_pref('jarexists', 'funkwagnalls');
				if ($op == "enchant") {
					if ($jar > 0) throw new DomainException('Has a jar.');
					if ((int)$session['user']['gold'] < $t['reqgold'] || (int)$session['user']['gems'] < $t['costgems']
					|| (int)$session['user']['level'] < $t['minlevel']) throw new DomainException('Not eligible.');
					set_module_pref('jarexists',1,'funkwagnalls');
					set_module_pref('jarvalue',$t['maxgold'],'funkwagnalls');
					$session['user']['gold'] = (int)$session['user']['gold'] - $t['reqgold'];
					$session['user']['gems'] = (int)$session['user']['gems'] - $t['costgems'];
				} else {
					// The jar opens only once the player is below the buying level again, as the entry page said.
					if ($jar < 1 || (int)$session['user']['level'] >= $t['minlevel']) throw new DomainException('Cannot open.');
					$session['user']['gold'] = (int)$session['user']['gold'] + max(0, (int)get_module_pref('jarvalue', 'funkwagnalls'));
					set_module_pref('jarexists',0,'funkwagnalls');
					set_module_pref('jarvalue',0,'funkwagnalls');
				}
			});
			$result = ($op == "enchant" ? "enchanted" : "opened");
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Funk & Wagnalls", $refusal, array("Return to Funk & Wagnalls", $home));
		}
	}

	page_header("Funk & Wagnalls");
	$jarexists = (int)get_module_pref('jarexists', 'funkwagnalls');
	switch ($result == "" ? $op : $result){
		case "enter":
			if ($jarexists > 0) {
				if ((int)$session['user']['level'] >= $t['minlevel']) {
					// user has jar, but can not redeem.
					output("`#You make your way across a front porch strewn with old mayonnaise jars and in to the shop.  `%Carnac The Magnificent `#is nowhere to be seen, so you go about locating your jar.`n`nTo your relief, you find your jar safe and sound on the front porch, where you placed it at noon today.  The enchantment placed upon it is strong and your attempts to weaken the hermetic seal fail.`n`nSuddenly `%Carnac `#appears and the great sooth sayer bids you come back when you have proven yourself as a village hero, and not before!`0");
					// only option is to return to village.
				} else {
					// user has jar, and is sufficiently low enough to redeem.
					output("`#You make your way across a front porch strewn with old mayonnaise jars and in to the shop.  `%Carnac The Magnificent `#is nowhere to be seen, so you gaze at the jars and the strange writing on them.  `n`nTo your astonishment, you find there is a jar with your name on it!`0");
					rawoutput("<br>".funkwagnalls_form("open", "Open Jar", $t));
					// otherwise there is an option to return to village.
				}
			} else {
				//no jar!
				if ((int)$session['user']['gold'] < $t['reqgold']) {
					// user has not enough gold.
					output("`#You make your way across a front porch strewn with old mayonnaise jars and in to the shop.  `%Carnac The Magnificent `#stands before you in a most ornate headdress and informs you that you are unworthy of a jar today.`n`nCome back when you have more `^gold!`0");
					// only option is to return to village.
				} elseif ((int)$session['user']['gems'] < $t['costgems']) {
					// user has not enough gems.
					output('`#You make your way across a front porch strewn with old mayonnaise jars and in to the shop.  `%Carnac The Magnificent `#stands before you in a most ornate headdress and informs you that you are unworthy of a jar today.`n`nCome back when you have more `$gems!`0');
					// only option is to return to village.
				} elseif ((int)$session['user']['level'] < $t['minlevel']) {
					// user is not high enough level.
					output("`#You make your way across a front porch strewn with old mayonnaise jars and in to the shop.  `%Carnac The Magnificent `#stands before you in a most ornate headdress and informs you that you are unworthy of a jar today.`n`nCome back when you have more `^experience `#as a great warrior!`0");
					// only option is to return to village.
				} else {
					// user meets requirements.
					output("`#You make your way across a front porch strewn with old mayonnaise jars and in to the shop.  `%Carnac The Magnificent `#quickly approaches you from a dark corner of the shop, wearing a most elaborate and ornate headdress.  The great `%sooth sayer `#ushers you through a door in the back of the shop you had previously never noticed.`n`n");
					output("Once inside, it is explained to you that for a sum of`^ %s gold `#and`\$ %s gems `#you too may enchant a mayonnaise jar. An enchanted jar holds`^ %s gold `#safely while the realm's bravest warriors seek the `@Green Dragon.`n`n`#Do you choose to enchant a jar at this time warrior?`n",$t['reqgold'],$t['costgems'],$t['maxgold']);
					rawoutput(funkwagnalls_form("enchant", "Enchant Jar", $t));
					// otherwise there is an option to return to village.
				}
			}
		break;
		case "enchanted":
				output("`#As you slowly repeat the chant after `%Carnac `#utters it, the hermetic seal on a mayonnaise jar which has been sealed since noon today on the front porch of this very establishment, pops open with a pop that almost hurts your ears.  You quickly place your gold inside and step away while the jar glows bright for a moment and then all is darkness again.`n`nYou are satisfied that all is well, but just the same make haste to leave this place and return to your mission.`0");
				// only option is to return to town.
		break;
		case "opened":
				output("`#Although you can not remember from whence it came, you repeat a chant from the dark recesses of your mind... at the end of which you hear the hermetic seal on the mayonnaise jar pop.  A flash of light blinds you for a moment, but as your vision returns, you discover a quantity of gold therein!`n`nYou empty it into your leather pouch and pull closed the draw string as you quickly leave this mysterious place.`0");
				// only option is to return to town.
		break;
		default:
		break;
	}
	villagenav();
	page_footer();
}
