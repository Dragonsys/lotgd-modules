<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

/* Sichae's Apple Bobbing */
/* ver 4.1 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/* Based on Sichae's Apple Stand ver 4.0 by Chris Vorndran */
/* 21st Sept 2004 */

function applebob_getmoduleinfo(){
    $info = array(
        "name"=>"Sichae's Apple Bobbing",
        "version"=>"5.1.0",
        "author"=>"Chris Vorndran & Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"Village",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/applebob/applebob.zip",
        "settings"=>array(
            "Apple Bobbing - Settings,title",
			"eatallowed"=>"How many apples may the player eat?,int|3",
			"cost"=>"Price to play?,int|2",
			"applebobloc"=>"Where does the stand appear,string,50|".getsetting("villagename", LOCATION_FIELDS)
        ),
        "prefs"=>array(
            "Apple Bobbing - User Preferences,title",
			"eattoday"=>"How much has the user eaten today?,int|0",
        )
    );
    return $info;
}

function applebob_install(){
	module_addhook("changesetting");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("scene");
    return true;
}

function applebob_uninstall(){
    return true;
}

function applebob_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "scene":
   		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'applebob') {
   			$args['file'] = 'assets/applebob/scene.webp';
   			$args['alt'] = translate_inline("Village: Sichae's Apple Bobbing");
   		}
   		break;
   	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("applebobloc", "applebob")) {
				set_module_setting("applebobloc", $args['new'] ?? '', "applebob");
			}
		}
	break;
   	case "newday":
		set_module_pref("eattoday",0,"applebob");
	break;
	case "village":
		if ($session['user']['location'] == get_module_setting("applebobloc", "applebob")) {
            tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
            tlschema();
			addnav("A?Sichae's Apple Bobbing","runmodule.php?module=applebob");
		}
		break;
	}
    return $args;
}

function applebob_context(int $cost, int $eaten): string {
	global $session;
	return (string)$session['user']['acctid'].":bob:".$cost.":".$eaten;
}

function applebob_run() {
    global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget('op');
	$cost = max(0, (int)get_module_setting("cost", "applebob"));
	$eatallowed = (int)get_module_setting("eatallowed", "applebob");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=applebob";
	// 1.1.2 took the gold on the GET of op=bob. Bobbing is now a POST with a one-use token.
	if ($op == "bob" && !$post) $op = "";

	$result = "";
	$colour = "";
	if ($op == "bob") {
		$refusal = "You did not bob for an apple. Nothing was changed.";
		// The daily count restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Sichae's Apple Bobbing Stand", $refusal, array("Return to the stand", $home));
		}
		resurrection_consume_action("applebob-bob", applebob_context($cost, (int)get_module_pref("eattoday", "applebob")));
		try {
			$outcome = resurrection_player_mutation(function () use ($cost, $eatallowed) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "applebob"));
				unset($GLOBALS['module_prefs'][$uid]['applebob']);
				// The checks the stand's page made, made again now.
				$eattoday = (int)get_module_pref("eattoday", "applebob");
				if ($eattoday >= $eatallowed) throw new DomainException('Full.');
				if ((int)$session['user']['gold'] < $cost) throw new DomainException('Not enough gold.');
				$eattoday++;
				set_module_pref("eattoday", $eattoday, "applebob");
				$session['user']['gold'] = (int)$session['user']['gold'] - $cost;
				debuglog("spent $cost gold on an apple.");
				$applechance = e_rand(1,10);
				$colour = e_rand(1,4);
				if ($applechance == 1) {
					apply_buff('sichae',array("name"=>"`!Blue Apple Mystique","rounds"=>20,"defmod"=>1.03,"roundmsg"=>"`!The Blue Apple's power tingles in your bones."));
					return array("blue", $colour);
				} elseif ($colour == 4) {
					set_module_pref("eattoday", $eatallowed, "applebob");
					apply_buff('sichae',array("name"=>"`!Poison Apple","rounds"=>20,"defmod"=>0.97,"roundmsg"=>"`!Strange hallucinations taunt you as you fight."));
					return array("poison", $colour);
				}
				// Don't let it heal them too far
				if ((int)$session['user']['hitpoints'] <= (int)$session['user']['maxhitpoints'] * 1.1) {
					$session['user']['hitpoints'] = (int)round((int)$session['user']['hitpoints'] * 1.05);
					return array("healed", $colour);
				}
				return array("plain", $colour);
			});
			$result = $outcome[0];
			$colour = (string)$outcome[1];
		} catch (DomainException $error) {
			if ($error->getMessage() === 'Full.') $result = "full";
			elseif ($error->getMessage() === 'Not enough gold.') $result = "broke";
			else resurrection_refuse_page(409, $refusal, "Sichae's Apple Bobbing Stand", $refusal, array("Return to the stand", $home));
		}
	} else {
		// The stand's front step begins a new day when one is due, so the form is never one the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	$eattoday = (int)get_module_pref("eattoday", "applebob");
	page_header("Sichae's Apple Bobbing Stand");
	output("`&`c`bApple Bobbing Stand`b`c");
	if ($result == "full" || ($result == "" && $eattoday >= $eatallowed)){
		output("`7Much as you'd like to play, your stomach protests fitfully.");
		villagenav();
	}elseif ($result == "broke" || ($result == "" && (int)$session['user']['gold'] < $cost)){
		output("`7Much as you'd like to play, your purse doesn't yield enough to pay for the privilege.");
		villagenav();
	}elseif ($result == ""){
		output("`7You begin to approach the Apple Bob, peering into the barrels with interest.");
		output("Inside are apples of red, yellow and green.");
		output("Sichae stands with her hands on her hips, and regards you with a mysterious smile.`n`n");
		output("Her silken garments of jade and blue swish in the cool breeze, and her lithe muscles flex as she pads over to where you stand.`n`n");
		output("`&\"Ah! A visitor to the realms!");
		output("So you think you can do this, do you?");
		output("It shall be amusing to see you try.\"`n`n");
		output("`7She arches her delicate neck back, and laughs a deep and beautiful sound, that immediately makes you relax.");
		output("She motions to the barrel in front of you.");
		output("`&\"%s gold to show me what talent you posess.",$cost);
		output("And one of the apples is special indeed...\"");
		applebob_button($cost, $eattoday, "Try your luck (%s gold)");
		villagenav();
	}else{
		output("`7You hand Sichae your %s gold, and place your hands on the edge of the barrel.",$cost);
		output("Taking a deep breath, you plunge your head forwards into the chilly water, and vainly attempt to grab hold of an apple with your teeth.");
		output("You finally emerge from the water, gasping for breath.");
		output("Sichae smiles at your success.`n`n");
		output("`&\"Well done, fair warrior!\"`n`n");
		$name = array("1"=>translate_inline("`4red"), "2"=>translate_inline("`2green"), "3"=>translate_inline("`^yellow"));
		if ($result == "blue"){
			output("`7She grins mischievously, `&\"'Tis a rare warrior that plucks the hallowed blue apple!");
			output("There you have my finest achievement.");
			output("Go forth and slay all in your path, enchanted one!\"`n`n");
			output("`7Your jaw slackens in astonishment at the thought of a blue apple, but you manage to catch the fruit in one hand as it falls.");
			output("As you do, its delicious flavor hits you with surprise.");
			output("Your muscles tingle and a warm buzz flows into your very bones.`n`n");
			output("You feel `5mystical!");
		}elseif ($result == "poison"){
			output("`7As she says this though, you realize that something is very odd about this apple.");
			output("It looks and tastes just like an ordinary green apple, but you begin to feel very strange.`n`n");
			output("Bizarre creatures appear before your eyes.");
			output("You realize that someone has poisoned the apple!`n`n");
			output("All of the imaginary monsters from your nightmares close in on you, and you feel the terrifying urge to flee this place!");
		}else{
			output("`7You grin around your %s `7apple and enjoy its crisp flavor.", $name[$colour] ?? $name["1"]);
			if ($result == "healed") output("`@You feel healthy!");
		}
		// The poison apple fills the day's allowance, so no further try is offered.
		applebob_button($cost, (int)get_module_pref("eattoday", "applebob"), "Try again (%s gold)");
		villagenav();
	}
	page_footer();
}

/** The button for another try, when the day's allowance and the gold still allow one. */
function applebob_button(int $cost, int $eaten, string $label): void {
	global $session;
	if ($eaten >= (int)get_module_setting("eatallowed", "applebob") || (int)$session['user']['gold'] < $cost) return;
	// 1.1.2: addnav(array("Try again (%s gold)",$cost), "...&op=bob"), a GET that took the gold.
	rawoutput("<p>".resurrection_content_form("runmodule.php?module=applebob&op=bob", "applebob-bob", applebob_context($cost, $eaten))
		. "<button class='".resurrection_button_class(true)."'>"
		. htmlspecialchars(full_sanitize(sprintf_translate($label, $cost)), ENT_QUOTES, 'UTF-8') . "</button></form></p>");
}
