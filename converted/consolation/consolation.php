<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// this is a module that should offer a consolation prize
// to players that have exactly 99 favor with ramius

// credit goes to atrus    for feedback and minor text improvements
// credit goes to jt traub for feedback and final touches

require_once("lib/villagenav.php");

function consolation_getmoduleinfo()
{
	$info = array(
		"name"=>"Consolation Prize",
		"category"=>"Graveyard",
		"author"=>"dying<br>Converted by Eric Baugh",
		"version"=>"1.1.0",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/consolation/consolation.zip",
		"settings"=>array(
			"Consolation Prize Settings,title",
			"tormentsgiven"=>"Number of torments player is given after being awarded with the consolation prize,range,1,50,1|10"
		)
	);
	return $info;
}

function consolation_install()
{
	// 1.1.2 offered the prize on the "ramiusfavors" hook (the list after "Question Ramius"). Resurrection never fires that
	// hook, so the offer is on the Mausoleum page, which does ("mausoleum").
	module_addhook("mausoleum");

	module_addhook("scene");
	return true;
}

function consolation_uninstall()
{
	return true;
}

/** Whether the player may ask for the prize now: dead, exactly 99 favor and no torments left. */
function consolation_eligible(): bool
{
	global $session;
	return empty($session['user']['alive']) && (int)$session['user']['deathpower'] === 99 && (int)$session['user']['gravefights'] === 0;
}

function consolation_dohook($hookname, $args)
{
	global $session;

	switch ($hookname) {
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'consolation') {
			$args['file'] = 'assets/consolation/scene.webp';
			$args['alt'] = translate_inline("Graveyard: Consolation Prize");
		}
		break;
	case "mausoleum":
		if (consolation_eligible()) {
			addnav("Ramius Favors");
			addnav("Ask for a Consolation Prize", "runmodule.php?module=consolation");
		}
		break;
	}
	return $args;
}

/** The state the request form is bound to: the player, the favor, the torments, the level and the setting. */
function consolation_context(): string
{
	global $session;
	return (int)$session['user']['acctid'].":ask:".(int)$session['user']['deathpower'].":".(int)$session['user']['gravefights'].":".(int)$session['user']['level'].":".max(0, (int)get_module_setting("tormentsgiven", "consolation"));
}

function consolation_run()
{
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$deathoverlord = getsetting("deathoverlord", '`$Ramius');
	$url = "runmodule.php?module=consolation&op=ask";
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$way = array("Return to the Mausoleum", "graveyard.php?op=enter");

	$done = false;
	if ($post) {
		$refusal = "You did not receive a consolation prize. Nothing was changed.";
		// The day's torments come back at the new day, so a form from before the rollover is no longer a request for the prize.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "Consolation Prize", $refusal, $session['user']['alive'] ? null : $way);
		}
		resurrection_consume_action("consolation-ask", consolation_context());
		try {
			resurrection_player_mutation(function () {
				global $session;
				// The conditions the offer was made on, checked again.
				if (!consolation_eligible()) throw new DomainException('Not eligible.');
				debuglog("`&is awarded a consolation prize by `\$Ramius`&.");
				$session['user']['deathpower'] = 0;
				$session['user']['gravefights'] = max(0, (int)get_module_setting("tormentsgiven", "consolation"));
				$session['user']['soulpoints'] = 5 * (int)$session['user']['level'] + 50;
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Consolation Prize", $refusal, $session['user']['alive'] ? null : $way);
		}
		$done = true;
	}

	page_header("Consolation Prize");

	output("`)Frustrated with your inability to amass a mere 100 favor with all the chances you had to torment the creatures of the graveyard, you ask `\$Ramius`) for a consolation prize.`n`n");

	if ($done) {
		output("`\$Ramius`)' face hardens as he examines your worthless soul.");
		output("His icy stare runs shivers over your body as you become painfully aware of the sheer boldness of your request.");
		output("Indeed, with your inexcusable ineptitude, you should have considered yourself lucky that `\$Ramius`) even granted you an audience.`n`n");

		output("`)After a long pause, `\$Ramius`) takes in a deep breath, and mutters his decision.");
		output("\"`7Alright, you pathetic fool, a consolation prize I shall grant you.");
		output("However, know that, after this, you shall have no more favor with me.`)\"`n`n");

		output("`)You wait in eager anticipation as `\$Ramius`) reaches deep into his midnight cloak and pulls out a little stuffed bunny with pristine white fur.");
		output("He tosses the plushie to you nonchalantly, and with a stern tone in his rumbling voice, he commands you to leave his presence.`n`n");

		output("`)Feeling uplifted with the awarding of your new prize, you contentedly walk back into the dreary graveyard, your new stuffed bunny wrapped in your arms.");
		output("As you are too tired to feel like doing anything else, you wander towards the nearest tombstone and curl yourself behind it.");
		output("After giving your new little bunny a gentle pat on the head, you quickly fall asleep.`n`n");

		output("`)Hours later, as you wake up happy and refreshed, you find yourself surrounded by a group of young forlorn faces.");
		output("Apparently, the poor spirits of the dead children of the graveyard discovered your newfound toy while you were asleep, and their expressions are making it clear that your consolation prize is something they greatly desire to have.`n`n");

		output("`)Taking pity on the unfortunate souls, you hand over your stuffed bunny to the children, and their faces all light up in joy and appreciation of your generosity.");
		output("Watching the children run away with their new plaything, you smile in empathy.`n`n");

		output("`)As you turn to head back to tormenting the creatures of the graveyard, you catch sight of `\$Ramius`), who was apparently watching you as he was making his rounds.");
		output("Although he quickly turns away, you feel certain that you caught a glimpse of what may have been a rare smile, if but only for an instant.");

		addnav("Continue", "graveyard.php");
	} elseif (consolation_eligible()) {
		resurrection_checkday_on_rollover();
		output("`\$%s`) looks you over and waits to hear whether you really mean it.`n`n", $deathoverlord);
		rawoutput(resurrection_content_form($url, "consolation-ask", consolation_context())
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Ask for the Consolation Prize"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Return to the Mausoleum", "graveyard.php?op=enter");
		addnav("Return to the Graveyard", "graveyard.php");
	} else {
		output("`\$%s`) looks you over and shakes his head.", $deathoverlord);
		output("\"`7I have no consolation prize for you.`)\"");
		if ($session['user']['alive']) {
			villagenav();
		} else {
			addnav("Return to the Mausoleum", "graveyard.php?op=enter");
			addnav("Return to the Graveyard", "graveyard.php");
		}
	}

	page_footer();
}
