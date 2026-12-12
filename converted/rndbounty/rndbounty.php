<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//random bounty for 0.9.8 by Lonny Luberts of http://www.pqcomp.com
//converted from 0.9.7 module
//drop in modules folder and install from module manager

function rndbounty_getmoduleinfo(){
	$info = array(
		"name"=>"Random Bounty",
		"version"=>"2.0.1",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rndbounty/rndbounty.zip",
		"vertxtloc"=>"http://www.pqcomp.com/",
		// No "requires" entry: the bounty table is Dag Durnick's (dag, bundled with Resurrection). While dag is not
		// active the collect-events hook keeps this event from being drawn, and the event itself does nothing.
		"settings"=>array(
			"Random Bounty Settings,title",
			"max"=>"Maximum Bounty (Multiplied by user level),int|1000",
		),
	);
	return $info;
}

function rndbounty_install(){
	module_addeventhook("forest", "return 100;");
	module_addhook("collect-events");
	return true;
}

function rndbounty_uninstall(){
	return true;
}

function rndbounty_dohook($hookname,$args){
	switch ($hookname) {
		case "collect-events":
			// Without Dag Durnick there is no bounty table and nobody to pay a bounty: the event gets chance 0. The
			// draw is then shared out again as module_collect_events() does.
			if (is_module_active("dag")) break;
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'rndbounty' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = 0;
					$changed = true;
				}
			}
			if ($changed) {
				$sum = 0;
				foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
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

function rndbounty_runevent($type){
	global $session;
	if (!is_module_active("dag")) {
		// Only reachable through a developer's event trigger: no bounty table to write to.
		output("`2You hear distant shouting, but whatever the authorities were after, it was not you.");
		return;
	}
	// The bounty column is a positive whole number (dag refuses to pay out a stored bounty below 1).
    $bount = (int)e_rand(100,((int)get_module_setting('max','rndbounty')*(int)$session['user']['level']));
	$bount = min(2147483647, max(1, $bount));
	output("`4The authorities have placed a bounty of %s gold on your head!`n",$bount);
	$user = $session['user']['name'];
	addnews("`4The authorities have placed a bounty of %s gold on %s .`n",$bount,$user);
	// modified code from dag.php By Andrew Senger
	$setdate = time();
	//took out the set time into the future.... the person was just told about the bounty
	db_query("INSERT INTO ". db_prefix("bounty") . " (amount, target, setter, setdate) VALUES (?,?,0,?)", true,
		array($bount, (int)$session['user']['acctid'], date("Y-m-d H:i:s",$setdate)));
	$result = db_query("SELECT SUM(amount) AS total FROM " . db_prefix("bounty") . " WHERE status=0 AND target=?", true,
		array((int)$session['user']['acctid']));
	$row = db_fetch_assoc($result);
	$total = is_array($row) ? (int)($row['total'] ?? 0) : 0;
	output("`2You currently have a bounty of %s on your head.",$total);


}
function rndbounty_run(){
}
