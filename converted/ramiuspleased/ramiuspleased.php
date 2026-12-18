<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Details:
 * This is a module that resurrects every third user if Ramius is 'pleased'
 * Otherwise, he doubles your favour (if he is pleased)
Version Log:
 v1.0:
 o Seems to be Stable
*/
require_once("lib/http.php");
require_once("lib/villagenav.php");
require_once("lib/addnews.php");

function ramiuspleased_getmoduleinfo(){
	$info = array(
		"name"=>"Ramius is Pleased",
		"author"=>"`@CortalUX`0<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Graveyard",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ramiuspleased/ramiuspleased.zip",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"settings"=>array(
			"Ramius is Pleased,title",
			"pleased"=>"Is Ramius pleased?,bool|0",
			"favor"=>"Allow increase of favor?,bool|0",
			"count"=>"Count so far?,int|0",
		),
		"prefs"=>array(
			"Ramius is Pleased,title",
			"ttoday"=>"Times today?,int|0",
			"bonus"=>"Favor Ramius added today (taken back at the new day),int|0",
			"owed"=>"Favor Ramius lent for a resurrection (taken back at the new day if unused),int|0",
		),
	);
	return $info;
}
function ramiuspleased_install(){
	// 1.1.2 doubled the favor on "footer-graveyard" (after a won torment, from a global that Resurrection no longer has) and
	// sent the next visitor of the Mausoleum on with a redirect. Here the win itself is the hook ("battle-victory") and the
	// Mausoleum shows the offer ("mausoleum").
	module_addhook("mausoleum");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}
function ramiuspleased_uninstall(){
	return true;
}

/** Whether the player can take the free resurrection now: Ramius pleased, the count reached, a clean same-day death. */
function ramiuspleased_ready(){
	global $session;
	if ((int)get_module_setting('pleased','ramiuspleased')!=1 || (int)get_module_setting('count','ramiuspleased')<3) return false;
	return empty($session['user']['alive']) && (string)$session['user']['badguy']==="" && (string)$session['user']['specialinc']===""
		&& (string)$session['user']['lastnewday']===gmdate('Y-m-d', gametime());
}

function ramiuspleased_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'ramiuspleased') {
				$args['file'] = 'assets/ramiuspleased/scene.webp';
				$args['alt'] = translate_inline("Graveyard: Ramius is Pleased");
			}
			break;
		case "mausoleum":
			// 1.1.2 sent the next visitor straight to the resurrection with a redirect, which locked every dead player out of
			// the Mausoleum until someone took it. It is offered here instead.
			if (ramiuspleased_ready()) {
				output("`n`n`\$Ramius`@ is so pleased, he will resurrect you now if you wish.");
				addnav("Ramius Favors");
				addnav("Be resurrected by a pleased Ramius","runmodule.php?module=ramiuspleased&op=resurrect");
			}
		break;
		case "newday":
			if (($args['resurrection'] ?? '')=='true') {
				// The ritual itself charges its 100 favor and checks it: nothing may touch the favor in it. What was lent for
				// it is spent.
				set_module_pref('owed',0,'ramiuspleased');
				break;
			}
			$take = max(0,(int)get_module_pref('owed','ramiuspleased')) + max(0,(int)get_module_pref('bonus','ramiuspleased'));
			if ($take>0) {
				output("`n`\$Ramius`@ took back the favour he added, and now that you left him.. he has set it back to normal!");
				$session['user']['deathpower']=max(0,(int)$session['user']['deathpower']-$take);
			}
			set_module_pref('owed',0,'ramiuspleased');
			set_module_pref('bonus',0,'ramiuspleased');
			set_module_pref('ttoday',0,'ramiuspleased');
		break;
		case "battle-victory":
			// A torment won in the graveyard while Ramius is pleased: he adds as much favor as the torment gave (1.1.2 doubled
			// the whole of the player's favor each time, which grew without limit).
			if (($args['type'] ?? '')=="graveyard" && (int)get_module_setting('pleased','ramiuspleased')==1
				&& (int)get_module_setting('count','ramiuspleased')<3 && (int)get_module_setting('favor','ramiuspleased')==1) {
				$gain = max(0,(int)($args['creatureexp'] ?? 0));
				if ($gain>0) {
					set_module_pref('ttoday',(int)get_module_pref('ttoday','ramiuspleased')+1,'ramiuspleased');
					set_module_pref('bonus',(int)get_module_pref('bonus','ramiuspleased')+$gain,'ramiuspleased');
					$session['user']['deathpower']=(int)$session['user']['deathpower']+$gain;
					output("`n`\$Ramius`@ doubles your favor!");
				}
			}
		break;
		case "battle-defeat":
			if (($args['type'] ?? '')=="forest" && (int)get_module_setting('pleased','ramiuspleased')==1) {
				$count = (int)get_module_setting('count','ramiuspleased');
				// The news is made once, when the count reaches 3; the count stops there until someone takes the resurrection.
				if ($count<3) {
					$count++;
					set_module_setting('count',$count,'ramiuspleased');
					if ($count>=3) {
						addnews("`\$Ramius`@ is so pleased, he will resurrect the next user to see him.");
					}
				}
			}
		break;
	}
	return $args;
}

/** The state the form is bound to: the player, the favor, the count and the pleased setting. */
function ramiuspleased_context(){
	global $session;
	return (int)$session['user']['acctid'].":resurrect:".(int)$session['user']['deathpower'].":".(int)get_module_setting('count','ramiuspleased').":".(int)get_module_setting('pleased','ramiuspleased').":".(int)get_module_pref('owed','ramiuspleased');
}

function ramiuspleased_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=ramiuspleased&op=resurrect";
	$way = array("Return to the Mausoleum","graveyard.php?op=enter");

	if (!empty($session['user']['alive'])) {
		page_header("Resurrection");
		output("`n`\$Ramius`@ has no business with the living.");
		villagenav();
		page_footer();
	}
	switch ($op) {
		case "resurrect":
			$done = false;
			if ($post) {
				$refusal = "Ramius did not resurrect you. Nothing was changed.";
				// A resurrection needs the day of the death, so a form from before the rollover is not honoured after it.
				if (resurrection_day_rolled_over()) {
					resurrection_require_post();
					resurrection_refuse_page(409, $refusal, "Resurrection", $refusal, $way);
				}
				resurrection_consume_action("ramiuspleased-resurrect", ramiuspleased_context());
				try {
					resurrection_player_mutation(function () {
						global $session;
						// One player takes it: the count is read under a lock and reset here.
						db_query("SELECT value FROM ".db_prefix("module_settings")." WHERE modulename=? AND setting=? FOR UPDATE", true, array("ramiuspleased", "count"));
						unset($GLOBALS['module_settings']['ramiuspleased']);
						if (!ramiuspleased_ready()) throw new DomainException('Ramius is not pleased.');
						set_module_setting('count',0,'ramiuspleased');
						// The ritual asks 100 favor and takes it; 1.1.2's free resurrection took it from whoever had less and
						// left them at 0. The favor short of 100 is lent now and taken back at the new day if it is not used.
						$need = max(0, 100-(int)$session['user']['deathpower']);
						$session['user']['deathpower'] = (int)$session['user']['deathpower'] + $need;
						set_module_pref('owed',$need,'ramiuspleased');
						addnews("`\$Ramius`@ is so pleased with `^%s`0`@ that he offers to resurrect %s.",$session['user']['name'],translate_inline($session['user']['sex']?"her":"him"));
					});
				} catch (DomainException $error) {
					resurrection_refuse_page(409, $refusal, "Resurrection", $refusal, $way);
				}
				$done = true;
			}
			page_header("Resurrection");
			if ($done) {
				output("`n`\$Ramius`@ is so pleased with you, he resurrects you upon sight!");
				output("`n`nHe sees to it that you have the favor the ritual asks, and bids you to go through with it now.");
				addnav("Continue","newday.php?resurrection=true");
			} elseif (ramiuspleased_ready()) {
				resurrection_checkday_on_rollover();
				output("`n`\$Ramius`@ is so pleased, he will resurrect you now.`n`n");
				rawoutput(resurrection_content_form($url, "ramiuspleased-resurrect", ramiuspleased_context())
					. "<button class='" . resurrection_button_class(true) . "'>"
					. htmlspecialchars(translate_inline("Accept Ramius' offer"), ENT_QUOTES, 'UTF-8') . "</button></form>");
				addnav("Return to the Mausoleum","graveyard.php?op=enter");
				addnav("Return to the Shades","shades.php");
			} else {
				output("`n`\$Ramius`@ is not pleased enough to resurrect you now.");
				addnav("Return to the Mausoleum","graveyard.php?op=enter");
				addnav("Return to the Shades","shades.php");
			}
			page_footer();
		break;
	}
	page_header("Resurrection");
	output("`n`\$Ramius`@ looks at you and says nothing.");
	addnav("Return to the Shades","shades.php");
	page_footer();
}
