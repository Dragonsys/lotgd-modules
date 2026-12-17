<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function findfoolgold_getmoduleinfo(){
	$info = array(
		"name"=>"Find Fools Gold",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findfoolgold/findfoolgold.zip",
		"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
		"category"=>"Holidays|Forest Specials",
		"settings"=>array(
			"Find Fools Gold - Settings,title",
			"foolsday"=>"Day the joke appears (month-day),string,10|4-1",
		),
	);
	return $info;
}

function findfoolgold_install(){
	// The chances are plain numbers; the collect-events hook switches the event off outside the day (see below).
	module_addeventhook("forest", "return 100;");
	module_addeventhook("village", "return 20;");
	module_addhook("collect-events");
	return true;
}

function findfoolgold_uninstall(){
	return true;
}

/** Is today the day set in the settings (month-day, as 4-1)? A setting that is not a month and a day is never today. */
function findfoolgold_today(): bool {
	$parts = explode("-", trim((string)get_module_setting("foolsday", "findfoolgold")));
	if (count($parts) !== 2) return false;
	$month = trim($parts[0]);
	$day = trim($parts[1]);
	if (!ctype_digit($month) || !ctype_digit($day)) return false;
	return (int)$month === (int)date("n") && (int)$day === (int)date("j");
}

function findfoolgold_dohook($hookname,$args){
	switch ($hookname) {
		case "collect-events":
			// 1.1.2 worked the chance out from the date on every draw (100 in the forest and 20 in the village on
			// April 1, else 0). Resurrection takes only a plain number, so the event keeps its number and is
			// switched off here on every other day. An event the game blocked (chance 0) stays blocked.
			if (findfoolgold_today()) break;
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'findfoolgold' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = 0;
					$changed = true;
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

function findfoolgold_runevent($type, $link = ""){
	global $session;
	$op = (string)httpget('op');
	$from = $type.".php?";
	debug(date("m-d"));
	switch ($op) {

		case "continue":
			rawoutput("<div class='rz-center'><h1>");
			output("Lirpa Loof! ;)");
			rawoutput("</h1></div>");
			$session['user']['specialinc'] = "";
			break;
		default:
			$session['user']['specialinc'] = "module:findfoolgold";
			$gold=number_format((int)e_rand(10000,INT_MAX));
			output("`qFortune smiles on you and you find a small bag containing `^%s gold`q!", $gold);
			$gems=number_format((int)e_rand(100,(int)(INT_MAX/1000)));
			output("`n`nAs you wander by, there are also `% %s gems`q in a large bag!",$gems);
			addnav("Navigation");
			addnav("Continue",$from."op=continue");
	}

}

function findfoolgold_run(){
}
