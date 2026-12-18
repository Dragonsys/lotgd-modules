<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/* ver 1.0 by Matt Mullen matt@mattmullen.ent */
/* Thanks to Shannon Brown's code to guide in LoGD API */
/* 28 August 2005 */

function talentwagon_getmoduleinfo(){
	$info = array(
		"name"=>"TalentWagon",
		"version"=>"2.1.0",
		"author"=>"matt@mattmullen.net<br>Converted by Eric Baugh",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/talentwagon/talentwagon.zip",
		"settings"=>array(
			"justice"=>"Amount of justice (not used by the module),range,1,10,1|5",
			"talentwagonloc"=>"Where does the talent wagon appear,string,50|".getsetting("villagename", LOCATION_FIELDS)
		),
		"prefs"=>array(
			"workedtoday"=>"Has the user worked today,bool|0"
		)
	);
	return $info;
}

function talentwagon_install(){
	module_addhook("changesetting");
	module_addhook("village");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function talentwagon_uninstall(){
	return true;
}

function talentwagon_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'talentwagon') {
			$args['file'] = 'assets/talentwagon/scene.webp';
			$args['alt'] = translate_inline("Village: TalentWagon");
		}
		break;
	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("talentwagonloc", "talentwagon")) {
				set_module_setting("talentwagonloc", $args['new'] ?? '', "talentwagon");
			}
		}
		break;

	case "village":
		if ($session['user']['location'] == get_module_setting("talentwagonloc", "talentwagon")) {
			tlschema($args['schemas']['marketnav'] ?? 'village');
			addnav($args['marketnav'] ?? 'Market Street');
			tlschema();
			addnav("Talent Wagon","runmodule.php?module=talentwagon");
		}
		break;
	case "newday":
		set_module_pref("workedtoday",0,"talentwagon");
		break;

	}

	return $args;
}

/** The two jobs on offer today: they follow the player's age in days (0 Minstrel, 1 Actor, 2 Dancer, 3 Piper). */
function talentwagon_jobs(): array {
	global $session;
	$job1 = (int)$session['user']['age'] % 4;
	$job2 = $job1 + 1;
	if ($job2 > 3) $job2 = 0;
	return array($job1, $job2);
}

/** Whether the board offers work: charm 4 to 40, and either no job yet today or more than 1 forest fight left. */
function talentwagon_offers(): bool {
	global $session;
	$charm = (int)$session['user']['charm'];
	if ($charm < 4 || $charm > 40) return false;
	return !(int)get_module_pref("workedtoday", "talentwagon") || (int)$session['user']['turns'] > 1;
}

function talentwagon_context(int $type): string {
	global $session;
	return (string)$session['user']['acctid'].":job:".$type.":".(int)$session['user']['age'].":".(int)get_module_pref("workedtoday", "talentwagon");
}

function talentwagon_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");

	$op = (string)httpget("op");
	$type = (int)httpget("type");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$home = "runmodule.php?module=talentwagon";
	$navarray = array("M?Minstrel", "A?Actor", "D?Dancer", "P?Piper");
	$names = array("Minstrel", "Actor", "Dancer", "Piper");
	// 1.1.2 did the job on the GET of op=job. Taking a job is now a POST with a one-use token.
	if ($op == "job" && !$post) $op = "";

	$done = null;
	if ($op == "job") {
		$refusal = "You did not take the job. Nothing was changed.";
		// The day's work restarts at the new day: a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "The Talent Wagon", $refusal, array("Return to the wagon", $home));
		}
		resurrection_consume_action("talentwagon-job".$type, talentwagon_context($type));
		try {
			$done = resurrection_player_mutation(function () use ($type, $names) {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT setting FROM ".db_prefix("module_userprefs")." WHERE userid=? AND modulename=? FOR UPDATE", true, array($uid, "talentwagon"));
				unset($GLOBALS['module_prefs'][$uid]['talentwagon']);
				// The checks the board made, made again now: the job is one of today's two, and the player may work.
				if (!in_array($type, talentwagon_jobs(), true)) throw new DomainException('Not offered.');
				if (!talentwagon_offers()) throw new DomainException('Not offered.');
				if ((int)get_module_pref("workedtoday", "talentwagon") == 1) {
					$session['user']['turns'] = (int)$session['user']['turns'] - 2;
					debuglog("burned 2 forest fights on talent wagon " . $names[$type] . " job.");
				}
				set_module_pref("workedtoday", 1, "talentwagon");
				$charm = (int)$session['user']['charm'];
				if ($charm >= 5*(1+$type)) {
					$pay = 20 * ((1+$type) * 2 + (int)$session['user']['level']);
					debuglog("earned " . $pay . " gold for talent wagon " . $names[$type] . " job.");
					$session['user']['gold'] = (int)$session['user']['gold'] + $pay;
					$charmed = false;
					if (e_rand(0,2) && $charm <= 5*(2+$type)) {
						$session['user']['charm'] = $charm + 1;
						debuglog("earned 1 charm for talent wagon" . $names[$type] . "job.");
						$charmed = true;
					}
					return array("win", $pay, $charmed);
				}
				$goldloss = (int)min(50 * (int)$session['user']['level'], round((int)$session['user']['gold'] * 0.5));
				// 1.1.2 could take more hitpoints than the player had and leave a living player at 0 or below.
				$hploss = (int)min(1 + round((int)$session['user']['hitpoints'] * 0.5), max(0, (int)$session['user']['hitpoints'] - 1));
				debuglog("lost " . $goldloss . " gold and " . $hploss . "HP at talent wagon");
				$session['user']['gold'] = (int)$session['user']['gold'] - $goldloss;
				$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] - $hploss;
				return array("lose", $goldloss, $hploss);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "The Talent Wagon", $refusal, array("Return to the wagon", $home));
		}
	} else {
		// The wagon's front step begins a new day when one is due, so the job forms are never ones the rollover refuses.
		resurrection_checkday_on_rollover();
	}

	page_header("The Talent Wagon");
	output("`&`c`bThe Talent Wagon`b`c`n");

	$jobdesc = array("Minstrel needed to entertain young `2trolls `7while their parents kill breakfast.  Lute provided, but not tuned.  The trolls aren't particular about fine music.",
				"Actor needed to play `\$Garnet `2in production of `#I Want To Be Your Canary`2.  Must be somewhat attractive to play opposite Marcus.",
				"Dancer needed to entertain at the `&Boar's Head Inn`2.  Only charming dancers need apply.",
				"Rats have overcome Degolburg!  Surely an increibly skilled piper could relieve the towne of this problem!"
				);

	$jobfail = array("You take the borrowed lute, strum a few bars, and sing.  The young trolls growl, take your lute and beat you with it, and make off with any of your gold they can get!",
					"You stumble through your lines, but when it comes time to kiss Marcus, he turns away in disgust.  The audience pelts you with vegetables, and you think you leave some belongings, including a pouch of gold, as you flee the theatre.",
					"You trip and fall off the stage, falling unconscious!  When you awaken, your gold pouch feels lighter.",
					"The rats crawl out of the woodwork when you start to play your flute, then swarm and attack you!  You run, screaming, dropping gold as you go!"
				);

	$jobsucceed = array("You take the borrowed lute, strum a few bars, and sing.  The trolls love you!",
					"You have a tough time remembering your lines, but manage ok, and the audience gasps when you take a sword in your lover's place.",
					"You practice ahead of time with the other dancers, and you're a bit out of synchronisation, but the patrons seem to like you anyway.",
					"You play your pipe with great skill, leading every rat slowly from the city.  You are a hero!"
				);

	if ($done === null){

		list($job1, $job2) = talentwagon_jobs();

		output("`7You stroll over to the wagon, where a man stands nearby studying a parchment.");

		if ( (int)$session['user']['charm'] < 4 ) {

			output("He looks up, considering you, and speaks:`n`n");
			output("\"`&Sorry, I can only employ charming & talented people here.`7\"`n`n" );

		} elseif ((int)$session['user']['charm'] > 40) {

			output("He looks up, considering you, and speaks:`n`n");
			output("\"`&Woah!  I certainly can't afford to hire someone as `^charming`& as you!`7\"`n`n" );

		} else {

			$wrkd = (int)get_module_pref("workedtoday", "talentwagon");

			if (talentwagon_offers()) {
				output("He looks up, considering you, and speaks:`n`n");
				output("\"`&So, you think you have talent, do ye, %s?`7\"`n`n",($session['user']['sex']?"Lass":"Lad"));
				output("\"`&Well, I do have a couple of jobs to be done.  Take your pick.\"`7`n`n`n`n");

				if ($wrkd) {
					output("`7Tired from working previously, you realize the time you spend working again may rob you of time for `@2 forest fights`7 today.`n`n`n`n");
				}

				foreach (array($job1, $job2) as $job) {
					// 1.1.2: addnav($navarray[$job], "...&op=job&type=$job"), a GET that did the job.
					rawoutput(resurrection_content_form("runmodule.php?module=talentwagon&op=job&type=".$job, "talentwagon-job".$job, talentwagon_context($job))
						. "<button class='".resurrection_button_class(true)."'>"
						. htmlspecialchars(translate_inline($names[$job]), ENT_QUOTES, 'UTF-8') . "</button></form>");
				}

				output("`@* `2%s`7`n`n", $jobdesc[$job1]);
				output("`@* `2%s`7`n", $jobdesc[$job2]);
			} else {
				output("He looks up, considering you, and speaks:`n`n");
				output("\"`&You look too tired today to help me anymore, %s.  Go get some sleep.`7\"`n`n",($session['user']['sex']?"Lass":"Lad"));
			}
		}

	} else {
		if ($done[0] == "win") {
			output("`7%s`7`n", $jobsucceed[$type]);
			output("`7You earn `^%s gold `7for your trouble!", $done[1]);
			if ($done[2]) output ("`7You gain `^1 charm`7 point!`7`n");
		} else {
			output("`7%s`7`n`n", $jobfail[$type]);
			output("`&You `4lose`& %s `^gold`& pieces and %s `2hitpoints`&!`7`n", $done[1], $done[2]);
		}
	}

	villagenav();
	page_footer();

}
