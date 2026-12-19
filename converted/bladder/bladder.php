<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//contribs - mprowler
//add bathroom to inn... admin on/off
function bladder_getmoduleinfo(){
	$info = array(
		"name"=>"Bladder",
		"version"=>"3.0.1",
		"author"=>"Lonny Luberts<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bladder/bladder.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"prefs"=>array(
			"Bladder Module User Preferences,title",
			"bladder"=>"Bladder Level,int|0",
			"emptied"=>"Emptied Bladder today,bool|0",
			"usedouthouse"=>"Used the inn toilet today,bool|0",
			"danced"=>"Did the peepee dance in the village today,bool|0",
		),
		"settings"=>array(
			"Bladder Module Settings,title",
			"newday"=>"Bladder Increase on New Day,int|2",
			"inntoilet"=>"Add a toilet to the inn?,bool|0",
		),
	);
	return $info;
}

function bladder_install(){
	module_addhook("charstats");
	module_addhook("dragonkill");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("forest");
	module_addhook("inn");
	module_addhook("scene");
	return true;
}

function bladder_uninstall(){
	return true;
}

/** Whether the bundled outhouse says the player used it today (and the bladder has not been emptied for it yet). */
function bladder_outhouse_used(){
	return is_module_active('outhouse') && get_module_pref("usedouthouse","outhouse") && !get_module_pref('emptied', "bladder");
}

function bladder_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		// The toilet page has a banner of its own; no other page does.
		if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'bladder') {
			$args['file'] = 'assets/bladder/scene.webp';
			$args['alt'] = translate_inline("The Head");
		}
		break;
	case "charstats":
	    if ($session['user']['alive'] == 1){
			// The bar is full at 20; a negative level (after an accident) shows as empty.
			$pct = max(0, min(100, (int)round(min(20, (int)get_module_pref('bladder', "bladder")) / 20 * 100)));
			$bladder = "`b`\$" . $pct . "%`b";
			$bladder .= "<div class='rz-statbar-track'><div class='rz-statbar-fill rz-fill-" . resurrection_fill_percent($pct) . "'></div></div>";
			setcharstat("Vital Info","Bladder",$bladder);
     	}
   break;
	case "dragonkill":
		set_module_pref('bladder', 0, "bladder");
	break;
	case "newday":
		if ((int)get_module_pref('bladder', "bladder")>20){
			output("`3You find that you couldn't hold it and wet yourself in your sleep!`n");
			$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 2);
			addnews("%s wet the bed!",$session['user']['name']);
			set_module_pref('bladder', -2, "bladder");
		}
		set_module_pref('bladder', (int)get_module_pref('bladder', "bladder") + (int)get_module_setting('newday', "bladder"), "bladder");
		set_module_pref('emptied', 0, "bladder");
		set_module_pref('usedouthouse', 0, "bladder");
		set_module_pref('danced', 0, "bladder");
	break;
	case "village":
		if (bladder_outhouse_used()){
			set_module_pref('bladder', 0, "bladder");
			set_module_pref('emptied', 1, "bladder");
		}
		if ((int)get_module_pref('bladder', "bladder")>19){
			if ((int)get_module_pref('bladder', "bladder")>24){
				rawoutput(resurrection_presentation('larger'));
				output("`4`bYou find that you couldn't hold it and wet yourself!`b");
				rawoutput(resurrection_presentation('larger-end'));
				$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 2);
				addnews("%s wet their pants!",$session['user']['name']);
				if (is_module_active('odor')) {
					set_module_pref('odor',(int)get_module_pref('odor', 'odor') + 5,'odor');
				}
				set_module_pref('bladder', -2, "bladder");
			}else{
				rawoutput(resurrection_presentation('larger'));
				output("`4`bYou have to go potty really bad!`b");
				rawoutput(resurrection_presentation('larger-end'));
				// One dance a day at most, so a reload cannot fill the village chat with them.
				if (!get_module_pref('danced', "bladder") && e_rand(1,100) > 90){
					set_module_pref('danced', 1, "bladder");
					injectcommentary((string)($args['section'] ?? "village"), "", "::does the peepee dance.");
				}
			}
		}
	break;
	case "forest":
		if (bladder_outhouse_used()){
			set_module_pref('bladder', 0, "bladder");
			set_module_pref('emptied', 1, "bladder");
		}
	break;
	case "inn":
		if (get_module_setting("inntoilet", "bladder")) addnav("The Head","runmodule.php?module=bladder");
	break;
}
	return $args;
}

function bladder_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/service_authority.php");
	$title = "The Head";
	$back = array("Back to the Inn","inn.php");
	if (empty($session['loggedin']) || empty($session['user']['alive'])) {
		resurrection_refuse_page(403, "There is no toilet for you here.", $title, "There is no toilet for you here. Nothing was changed.");
	}
	if (!get_module_setting("inntoilet", "bladder")) {
		resurrection_refuse_page(404, "The inn has no toilet.", $title, "The inn has no toilet. Nothing was changed.", $back);
	}
	$url = "runmodule.php?module=bladder&op=tinkle";
	$context = (int)$session['user']['acctid'] . ":bladder-tinkle:" . (int)get_module_pref('usedouthouse', "bladder") . ":" . (int)get_module_pref('bladder', "bladder");
	$posted = resurrection_service_posted();
	$result = null;
	if ($posted) {
		try {
			if ((string)httpget("op") !== "tinkle") throw new InvalidArgumentException("Unknown step.");
			resurrection_service_fields();
			resurrection_consume_action("bladder-tinkle", $context);
			$result = resurrection_player_mutation(function () use ($context) {
				global $session;
				if ((int)get_module_pref('usedouthouse', "bladder") !== 0) throw new DomainException("Already used today.");
				set_module_pref("usedouthouse", 1, "bladder");
				$drunk = is_module_active('drinks') ? (int)get_module_pref('drunkeness','drinks') : 0;
				if ($drunk > 0){
					set_module_pref('drunkeness', (int)floor($drunk * .9), 'drinks');
					set_module_pref('bladder', 0, 'bladder');
					return "sober";
				}
				if ((int)get_module_pref('bladder', "bladder") > 0){
					set_module_pref('bladder', 0, 'bladder');
					return "better";
				}
				return "none";
			});
		} catch (InvalidArgumentException $error) {
			resurrection_refuse_page(400, "Invalid request.", $title, "That did not work. Nothing was changed.", $back);
		} catch (DomainException $error) {
			resurrection_refuse_page(409, "You have already been.", $title, "You have already used the toilet today. Nothing was changed.", $back);
		} catch (Throwable $error) {
			\Resurrection\Http\FailureLog::record($error);
			resurrection_refuse_page(500, "Nothing was changed.", $title, "That did not work. Nothing was changed.", $back);
		}
	}
	page_header($title);
	if ($result !== null) {
		output("You use the fine facilities here.`n");
		if ($result === "sober") {
			output("`&You feel a little more sober!`n`0");
		} elseif ($result === "better") {
			output("`&You feel a little better now.`n");
		} else {
			output("`&Try as you might, you cannot summon even a drop.`n");
		}
	} elseif (!get_module_pref("usedouthouse", "bladder")) {
		output("`2You step into the Head.  The odor in here just about knocks you over. ");
		output("Best to get your business done and get back to more enjoyable activities. `n`n");
		resurrection_service_form($url, "bladder-tinkle", $context, translate_inline("Tinkle"));
	} else {
		output("`2You really don't have anything left to relieve today!");
	}
	addnav($back[0], $back[1]);
	page_footer();
}
