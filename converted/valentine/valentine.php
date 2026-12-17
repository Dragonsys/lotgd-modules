<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function valentine_getmoduleinfo(){
	$info = array(
		"name"=>"Valentine",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/valentine/valentine.zip",
		"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"settings"=>array(
			"Valentine - Settings,title",
			"valentineday"=>"Day the valentine appears (month-day),string,10|2-14",
		),
		"prefs"=>array(
			"Valentine - User Preferences,title",
			"valentine"=>"Count,int|0",
		),
	);
	return $info;
}

function valentine_install(){
	// The event chance is a plain number; the collect-events hook gives it its 1.1.2 value (see valentine_chance()).
	module_addeventhook("forest", "return 100;");
	module_addeventhook("village", "return 100;");
	module_addhook("newday");
	module_addhook("collect-events");
	return true;
}

/** Is today the day set in the settings (month-day, as 2-14)? A setting that is not a month and a day is never today. */
function valentine_today(): bool {
	$parts = explode("-", trim((string)get_module_setting("valentineday", "valentine")));
	if (count($parts) !== 2) return false;
	$month = trim($parts[0]);
	$day = trim($parts[1]);
	if (!ctype_digit($month) || !ctype_digit($day)) return false;
	return (int)$month === (int)date("n") && (int)$day === (int)date("j");
}

/** The chance of the event: 100 on Valentine's Day for a player who has not said yes yet, else 0. */
function valentine_chance($hook = '') {
	global $session;
	if (!valentine_today()) return 0;
	$test = (int)get_module_pref('valentine','valentine',(int)($session['user']['acctid'] ?? 0));
	return ($test>0?0:100);
}

function valentine_uninstall(){
	return true;
}

function valentine_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
			if ((int)get_module_pref('valentine','valentine')!=1) break;
			$gems = e_rand(1,5);
			output("You find a note on your pillow as you awake: `n`n\"`qThank you for the time we had ... it was a wonderful Valentine's Day.... here is something to make you remember me.`nLove,...`7\"`n`n`@You find %s gems in the envelope!`n`n",$gems);
			$session['user']['gems'] = (int)$session['user']['gems'] + $gems;
			set_module_pref('valentine',0,'valentine'); //gift received
			break;
		case "collect-events":
			// 1.1.2 asked valentine_chance() for the chance on every draw. Resurrection takes only a plain number,
			// so the event keeps its number and is switched off here outside Valentine's Day. An event the game
			// blocked (chance 0) stays blocked.
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'valentine' && ($event['rawchance'] ?? 0) > 0) {
					if (valentine_chance() <= 0) {
						$args[$index]['rawchance'] = 0;
						$changed = true;
					}
				}
			}
			if ($changed) {
				$sum = 0;
				foreach ($args as $event) $sum += (is_array($event) ? ($event['rawchance'] ?? 0) : 0);
				foreach ($args as $index=>$event) {
					if (!is_array($event)) continue;
					$raw = $event['rawchance'] ?? 0;
					if ($sum == 0) {
						$args[$index]['normchance'] = 0;
					} else {
						$args[$index]['normchance'] = round($raw/$sum*100,3);
						if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
					}
				}
			}
			break;
	}
	return $args;
}

function valentine_runevent($type, $link = ""){
	global $session;
	$op = (string)httpget('op');
	$from = $type.".php?";
	addnav("Actions");
	// The preference the game does not have (1.1.2 kept it with the account): the opposite sex, as the game's partner is.
	$prefs = $session['user']['prefs'] ?? array();
	if (is_array($prefs) && isset($prefs['sexuality']) && is_numeric($prefs['sexuality'])) {
		$attracted_to = (int)$prefs['sexuality'];
	} else {
		$attracted_to = ((int)$session['user']['sex'] == SEX_MALE) ? SEX_FEMALE : SEX_MALE;
	}

	switch ($op) {
		case "no":
			output("`7You walk away from that highly suspicious .... hood.");
			$session['user']['specialinc'] = "";
			break;
		case "yes":
			$hair=translate_inline(array('`^golden','`qbronze','`)black','`6brown','`$cherry','`4red','`7ashen'));
			$eyes=translate_inline(array('hazel','`)black','`&white','`$red','`qorange','`@green','`2emerald'));
			$gender=($attracted_to==SEX_MALE?"man":"woman");
			$hair_pick=e_rand(0,count($hair)-1);
			$eyes_pick=e_rand(0,count($eyes)-1);

			output("`7As the figure lifts his/her/its hood, you swallow down a lump of anxiety and wait what happens...`n`n");

			output("`qBefore you stands the most beautiful %s you've ever seen!`nThe %s`q hair flows freely around a face made by the heavens ... %s`q eyes look on you, and penetrate your very soul...`n`n",translate_inline($gender),$hair[$hair_pick],$eyes[$eyes_pick]);

			output("Hand in hand you two walk away and spend the rest of the day and evening together ...`n`n");
			set_module_pref("valentine",1,"valentine"); //gift coming in

			output("`c`b`\$H`qappy `\$V`qalentine's Day!`b`c`n`n");
			$session['user']['specialinc'] = "";
			break;
		default:
			$session['user']['specialinc'] = "module:valentine";
			output("`7You are approached by a figure cloaked in red - you can't even see the face under a very long hood.`n`nAs you grow suspicious, you hear a voice like golden honey flowing down a waterfall of milk:`n`n\"`\$Will you be my valentine?\"`7`n`nPuzzled, you realize he/she/it wants an answer.");
			addnav("Yes, I want to",$from."op=yes");
			addnav("No.",$from."op=no");

	}

}

function valentine_run(){
}
