<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function forest_ops_getmoduleinfo(){
$info = array(
	"name"=>"Forest Special Ops(=call events)",
	"version"=>"2.1.0",
	"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
	"category"=>"Forest",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forest_ops/forest_ops.zip",
	"settings"=>array(
		"Special Ops Settings,title",
		"dailyuses"=>"How many daily uses?,int|1",
		"Event lists (forest event module names separated by commas; only installed and active modules with a forest event are offered),title",
		"exploration"=>"Exploration,text|abandoncastle,goldmine,keykeeper",
		"lostandfound"=>"Lost Pets,text|mrblack,ladyerwin",
		"sr"=>"Search & Rescue,text|distress",
		"mindbomb"=>"Strategy,text|riddles",
		"runforrestrun"=>"Hunt!,text|rabidwerewolf,fuujinraijin",
		),
	"prefs"=>array(
		"Special Ops Preferences,title",
		"used"=>"How often used?,int|0",
		"event_today"=>"Mission offered today (0 = choose one),int|0",
		),
	);
	return $info;
}

function forest_ops_install(){
	module_addhook("forest");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function forest_ops_uninstall(){
	return true;
}

/** The five missions: number => array(op, nav label). */
function forest_ops_missions(){
	return array(
		5=>array("exploration","Exploration"),
		4=>array("lostandfound","Lost Pets"),
		3=>array("sr","Search & Rescue"),
		2=>array("mindbomb","Strategy"),
		1=>array("runforrestrun","Hunt!"),
	);
}

/** The modules a mission may start now: those in its setting that are active and have a forest event registered. */
function forest_ops_available($op){
	static $active = null;
	if ($active === null) {
		$active = array();
		$rows = db_query("SELECT h.modulename FROM " . db_prefix("module_event_hooks") . " h INNER JOIN " . db_prefix("modules")
			. " m ON m.modulename=h.modulename WHERE m.active=1 AND h.event_type=?", true, array("forest"));
		foreach ($rows as $row) $active[(string)$row['modulename']] = true;
	}
	$list = array();
	foreach (explode(",", (string)get_module_setting($op, "forest_ops")) as $name) {
		$name = trim($name);
		if ($name === "" || $name === "forest_ops" || !preg_match('/\A[A-Za-z][A-Za-z0-9_]*\z/', $name)) continue;
		if (isset($active[$name]) && is_module_active($name)) $list[$name] = $name;
	}
	return array_values($list);
}

/** Picks today's mission among those that can start an event (0 when none can). */
function forest_ops_roll(){
	$choices = array();
	foreach (forest_ops_missions() as $number=>$mission) {
		if (forest_ops_available($mission[0]) !== array()) $choices[] = $number;
	}
	if ($choices === array()) return 0;
	return $choices[e_rand(0, count($choices)-1)];
}

function forest_ops_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'forest_ops') {
				$args['file'] = 'assets/forest_ops/scene.webp';
				$args['alt'] = translate_inline("Forest: Forest Special Ops");
			}
			break;
		case "newday":
			set_module_pref("used",0,"forest_ops");
			set_module_pref("event_today",forest_ops_roll(),"forest_ops");
			break;
		case "forest":
			$used=(int)get_module_pref("used","forest_ops");
			$uses=(int)get_module_setting('dailyuses',"forest_ops");
			if ($used>=$uses) break;
			$missions = forest_ops_missions();
			$today = (int)get_module_pref('event_today',"forest_ops");
			// A new player has no mission before the first new day, and a mission whose events were all turned off
			// has nothing to start: choose one that can.
			if (!isset($missions[$today]) || forest_ops_available($missions[$today][0]) === array()) {
				$today = forest_ops_roll();
				set_module_pref("event_today",$today,"forest_ops");
			}
			if (!isset($missions[$today])) break;
			$left = $uses - $used;
			addnav(array("Special Missions (%s left)",$left));
			addnav(array($missions[$today][1]),"runmodule.php?module=forest_ops&op=".$missions[$today][0]);
			break;
	}
	return $args;
}

function forest_ops_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$missions = array();
	foreach (forest_ops_missions() as $number=>$mission) $missions[$mission[0]] = array($number, $mission[1]);
	$back = array("Return to the forest","forest.php");
	$plain = "No special mission started. Nothing was changed.";
	try {
		$op = \Resurrection\Http\Input::choice($_GET, 'op', array_keys($missions), '');
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, $plain, "Special Missions", $plain, $back);
	}
	$url = "runmodule.php?module=forest_ops&op=".$op;
	$context = (string)$session['user']['acctid'].":".$op.":".(int)get_module_pref("used","forest_ops");
	page_header("Special Missions");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		output("`2You are offered a special mission: `@%s`2.`n`n", translate_inline($missions[$op][1]));
		rawoutput(resurrection_content_form($url, "forest_ops", $context)
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Set out on the mission"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Return to the forest","forest.php");
		page_footer();
	}
	resurrection_consume_action("forest_ops", $context);
	try {
		resurrection_player_mutation(function () use ($op, $missions) {
			global $session;
			if (!$session['user']['alive'] || (int)$session['user']['hitpoints'] <= 0 ||
				(string)$session['user']['specialinc'] !== '' || (string)$session['user']['badguy'] !== '') throw new DomainException();
			if ((int)get_module_pref("used","forest_ops") >= (int)get_module_setting("dailyuses","forest_ops")) throw new DomainException();
			if ((int)get_module_pref("event_today","forest_ops") !== $missions[$op][0]) throw new DomainException();
			$events = forest_ops_available($op);
			if ($events === array()) throw new DomainException();
			// A use counts only when an event is set to start; the forest runs it on the next page.
			$session['user']['specialinc'] = "module:".$events[e_rand(0, count($events)-1)];
			increment_module_pref("used",1,"forest_ops");
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Special Missions", $plain, $back);
	}
	redirect("forest.php");
}
