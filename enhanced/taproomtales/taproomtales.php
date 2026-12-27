<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Taproom Tales
Author: Eric Baugh
Version: 1.0.0
About: Inn flavour: new things for the patrons to gossip about, and a back door to the inn's yard where something small and odd is always going on.
Translation Ready
*/

/** How long the names the gossip uses are kept before they are looked up again, in seconds (15 minutes). */
const TAPROOMTALES_CACHE_SECONDS = 900;

/** How many players and masters one lookup keeps. A few, so that the player who is listening can be left out. */
const TAPROOMTALES_CACHE_PLAYERS = 8;
const TAPROOMTALES_CACHE_MASTERS = 4;

function taproomtales_getmoduleinfo(){
	$info = array(
		"name"=>"Taproom Tales",
		"version"=>"1.0.0",
		"author"=>"Eric Baugh",
		"category"=>"Inn",
		"description"=>"Inn flavour: more things for the patrons to gossip about, and a back door to the inn's yard where a small, odd scene is always going on. A few of the scenes change something small, a few times a day.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/taproomtales/taproomtales.zip",
		"settings"=>array(
			"Taproom Tales - Gossip,title",
			"playertopic"=>"Let the patrons gossip about a random other player now and then,bool|1",
			"namecache"=>"Names the gossip uses (filled in by the module and renewed every 15 minutes),viewonly|",
			"Taproom Tales - The back door,title",
			"coingold"=>"Gold in a coin found in the yard,int,0,1000|1",
			"piehp"=>"Percent of maximum hit points that a leftover pie heals,int,0,100|10",
			"dailyeffects"=>"Scenes that change something (gold or a charm point or hit points or a forest fight) for each player each day (0 for none),int,0,50|3",
		),
		"prefs"=>array(
			"Taproom Tales,title",
			"effects"=>"Back-door scenes that changed something today (cleared at the new day),int|0",
		),
	);
	return $info;
}

function taproomtales_install(){
	module_addhook("innchatter");
	module_addhook("inn");
	module_addhook("scene");
	module_addhook("newday");
	module_addhook("dragonkill");
	module_addhook("namechange");
	return true;
}

function taproomtales_uninstall(){
	return true;
}

/** True when the picture of the module is in its folder (the module works without its picture). */
function taproomtales_has_picture(string $name): bool {
	return is_file(__DIR__ . '/../assets/taproomtales/' . $name);
}

/**
 * The names the gossip draws on: a few players and a few masters, looked up at most once every 15 minutes and kept in the
 * module's setting "namecache". Dragon kills and name changes empty it. Players are only looked up while the gossip about
 * players is on. The player who is listening is never taken out of it here; the caller leaves that player out of the pick.
 *
 * @return array{at:int, p:bool, players:list<array{0:int,1:string}>, masters:list<string>}
 */
function taproomtales_names(bool $needplayers): array {
	$now = time();
	$c = json_decode((string)get_module_setting("namecache", "taproomtales"), true);
	if (is_array($c) && isset($c['at'], $c['players'], $c['masters']) && (int)$c['at'] > 0 && $now >= (int)$c['at']
		&& $now - (int)$c['at'] < TAPROOMTALES_CACHE_SECONDS && (!$needplayers || !empty($c['p']))) {
		return $c;
	}
	$players = array();
	if ($needplayers) {
		$rows = db_query("SELECT acctid, name FROM " . db_prefix("accounts") . " WHERE locked=0 ORDER BY RAND() LIMIT " . (int)TAPROOMTALES_CACHE_PLAYERS);
		if (is_array($rows)) foreach ($rows as $row) {
			$name = (string)($row['name'] ?? '');
			if ($name !== '') $players[] = array((int)$row['acctid'], $name);
		}
	}
	$masters = array();
	$rows = db_query("SELECT creaturename FROM " . db_prefix("masters") . " ORDER BY RAND() LIMIT " . (int)TAPROOMTALES_CACHE_MASTERS);
	if (is_array($rows)) foreach ($rows as $row) {
		$name = (string)($row['creaturename'] ?? '');
		if ($name !== '') $masters[] = $name;
	}
	$c = array('at'=>$now, 'p'=>$needplayers, 'players'=>$players, 'masters'=>$masters);
	set_module_setting("namecache", json_encode($c), "taproomtales");
	return $c;
}

/** Forgets the kept names, so that the next bit of gossip looks them up again. */
function taproomtales_forget_names(): void {
	set_module_setting("namecache", "", "taproomtales");
}

/** The fixed topics, said as "something about ...". */
function taproomtales_flavour_topics(): array {
	return array(
		"whether the Green Dragon has a sweet tooth",
		"the price of ale going up again",
		"who keeps leaving the stable door open",
		"a bard who only knows half a song",
		"a goat that was seen on the roof of the privy, and nobody will say how",
		"whose turn it is to buy the next round, which nobody agrees on",
		"the best way to polish a helmet without looking foolish",
		"a knight who is said to have fainted at a spider",
		"whether soup counts as a drink",
		"a left boot that has been behind the bar since spring",
		"a cat who seems to have taken the mice's side",
		"a farmer's turnip of truly unreasonable size",
		"who is secretly the best at darts",
		"a rumour that the roads were shorter last year",
		"a goblin who charges a toll on a bridge that is not his",
		"a wager on how long a man can stand on one leg",
		"a hat that nobody can explain",
		"the right way to hold a mug so the handle stays on",
		"somebody's cousin who met a dragon once and came home with only a sunburn",
		"why the good chair by the fire is always taken",
		"the cook's secret ingredient, which the cook swears is thyme",
		"a wizard whose spells never quite match his announcements",
	);
}

/**
 * Adds the module's topics to the inn's list of things the patrons talk about. $me is the acctid of the player who is
 * listening, who never hears about themselves.
 */
function taproomtales_topics(array $chats, int $me): array {
	foreach (taproomtales_flavour_topics() as $topic) $chats[] = translate_inline($topic);
	$village = (string)getsetting("villagename", "");
	if ($village !== "") $chats[] = sprintf(translate_inline("whether %s has always smelled like this"), $village);
	// The weather module, when it is on, keeps today's weather in its setting.
	if (function_exists('is_module_active') && is_module_active("weather")) {
		$weather = trim((string)get_module_setting("weather", "weather"));
		if ($weather !== "") $chats[] = sprintf(translate_inline("the weather, which everybody agrees is %s today"), $weather);
	}
	$wantplayers = (int)get_module_setting("playertopic", "taproomtales") === 1;
	$names = taproomtales_names($wantplayers);
	if ($names['masters']) {
		$master = $names['masters'][e_rand(0, count($names['masters']) - 1)];
		$chats[] = sprintf(translate_inline("%s, who is said to shout at the training dummies"), $master);
	}
	if ($wantplayers) {
		$others = array();
		foreach ($names['players'] as $player) if ((int)$player[0] !== $me) $others[] = $player[1];
		if ($others) {
			$name = $others[e_rand(0, count($others) - 1)];
			$templates = array(
				"%s`0, and a story that gets bigger every time it is told",
				"what %s`0 was seen doing by the well",
				"%s`0, who somebody swears owes them a drink",
			);
			$chats[] = sprintf(translate_inline($templates[e_rand(0, count($templates) - 1)]), $name);
		}
	}
	return $chats;
}

function taproomtales_dohook($hookname, $args){
	global $session;
	switch ($hookname) {
	case "innchatter":
		$args = taproomtales_topics($args, (int)$session['user']['acctid']);
		break;
	case "inn":
		addnav("Things to do");
		addnav("S?Step out the back door", "runmodule.php?module=taproomtales");
		break;
	case "scene":
		if (($args['script'] ?? "") === "runmodule.php" && ($_GET['module'] ?? "") === "taproomtales" && taproomtales_has_picture('scene.webp')) {
			$args['file'] = 'assets/taproomtales/scene.webp';
			$args['alt'] = translate_inline("The inn's back yard");
		}
		break;
	case "newday":
		set_module_pref("effects", 0, "taproomtales");
		break;
	case "dragonkill":
	case "namechange":
		// A player may be new, gone or called something else now: look the names up again.
		taproomtales_forget_names();
		break;
	}
	return $args;
}

/**
 * The scenes of the back door. "effect" names what a scene changes, if anything: coin (gold), mud (a charm point), pie
 * (hit points) or rat (a forest fight). The rest are only to look at.
 */
function taproomtales_scenes(): array {
	return array(
		array('id'=>"peelings", 'effect'=>"", 'text'=>"You push the door open with your hip and find the cook in mid-swing, tipping a bucket of potato peelings onto the heap by the wall. \"Compost,\" she says, before you can ask, \"and not a word about the soup.\" You do not say a word about the soup."),
		array('id'=>"barrel", 'effect'=>"", 'text'=>"A man is asleep in the rain barrel with only his boots and one hopeful hand above the rim. He snores in a slow, bubbling way that sends little ripples across the water. Whoever put the lid down beside him has a kind heart and poor judgement."),
		array('id'=>"dog", 'effect'=>"", 'text'=>"A scruffy stray plants itself in front of you and looks at your pockets with enormous sorrow. You tell it you have no bread. It does not believe you, and it follows you round the yard just in case."),
		array('id'=>"stars", 'effect'=>"", 'text'=>"The sky over the rooftops has cleared, and the stars are out in force. You lean on the wall for a while and pick out one that looks like a ladle, one that looks like a crooked sword and, if you squint, one that looks very much like the innkeeper."),
		array('id'=>"rain", 'effect'=>"", 'text'=>"It is raining in the yard, the soft unhurried kind that gets into everything. The overhang keeps most of it off you. The gutter has settled into a steady drip that you could build a whole song on, if you were a better bard than you are."),
		array('id'=>"cat", 'effect'=>"", 'text'=>"A fat ginger cat sits on the woodpile like a magistrate. She looks at you, looks at the door, and decides that you are neither dinner nor interesting, which seems fair."),
		array('id'=>"coin", 'effect'=>"coin", 'text'=>"Something winks at you from between two cobbles. You crouch, you scrape, you swear a little, and you work out a coin that somebody must have dropped on their way to being sick behind the stable."),
		array('id'=>"mud", 'effect'=>"mud", 'text'=>"You step out in a fine mood and the yard is not what you expected. The mud is deep, wet and has opinions. Your foot goes one way, the rest of you goes another, and you sit down in front of the whole stable."),
		array('id'=>"pie", 'effect'=>"pie", 'text'=>"The cook is sitting on an upturned crate with her boots off and a tin on her knee. She looks you up and down, sighs, and hands you a slice of leftover pie. \"Don't tell the others,\" she says. \"There isn't enough for the others.\""),
		array('id'=>"rat", 'effect'=>"rat", 'text'=>"A rat the size of a loaf has been living by the door and you have stepped on its tail. It lets you know about this at once, with its teeth, in your ankle, and then it is gone behind the barrels with an air of having made a point."),
		array('id'=>"laundry", 'effect'=>"", 'text'=>"Somebody has strung a washing line from the stable to the drainpipe, and the innkeeper's shirts hang along it in a row, each as flat and tired as the last. One of them flaps its sleeve at you in the wind. You wave back, because it seems rude not to."),
		array('id'=>"kegs", 'effect'=>"", 'text'=>"A tower of empty kegs leans against the wall, and a bold sparrow has made its home in the topmost one. It tells you off at length for standing so close to the front door of its house."),
		array('id'=>"herbs", 'effect'=>"", 'text'=>"A row of cracked pots along the sill holds the inn's herbs: thyme, sage and something that nobody remembers planting, which is doing better than all the rest."),
		array('id'=>"goat", 'effect'=>"", 'text'=>"A goat is standing on the roof of the privy. Nobody can say how it got there, and the goat is not telling. It watches you with the calm of someone who has already got to the top."),
		array('id'=>"bread", 'effect'=>"", 'text'=>"The wind has turned, and the whole yard smells of the baker's morning loaves. You stand there breathing it in until a carter going by asks if you are quite well. You say you are, which is the truth, and rather better than that."),
		array('id'=>"bard", 'effect'=>"", 'text'=>"Somewhere over the wall, a bard is practising the same four bars of a song, over and over. Every time he gets to the fifth bar he stops, swears quietly and begins again. You catch yourself humming the part he is missing, and then wish you had not."),
	);
}

/**
 * Picks the scene for a visit: any scene while the player may still have a change today, otherwise one of the scenes that
 * only change the view.
 */
function taproomtales_pick(int $used, int $cap): array {
	$scenes = taproomtales_scenes();
	if ($used >= $cap) $scenes = array_values(array_filter($scenes, fn ($s) => $s['effect'] === ""));
	return $scenes[e_rand(0, count($scenes) - 1)];
}

/**
 * Applies what the scene changes, to the player in $session, and says what happened. Nothing counts when nothing changed
 * (no charm left to lose, hit points full, no forest fight left, a coin worth nothing).
 *
 * @return array{0:bool, 1:string} whether something changed, and the line for the page
 */
function taproomtales_apply(array $scene): array {
	global $session;
	switch ($scene['effect']) {
	case "coin":
		$gold = max(0, (int)get_module_setting("coingold", "taproomtales"));
		if ($gold < 1) return array(false, translate_inline("`7Up close it is only a brass button, and you leave it for the next dreamer.`0"));
		$session['user']['gold'] = (int)$session['user']['gold'] + $gold;
		debuglog("found $gold gold in the inn's back yard");
		return array(true, sprintf(translate_inline("`^You pocket %s gold.`0"), $gold));
	case "mud":
		if ((int)$session['user']['charm'] < 1) return array(false, translate_inline("`7Nobody can think of a charm point you have left to lose, so all you lose is your dignity.`0"));
		$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 1);
		return array(true, translate_inline("`4You lose a charm point.`0"));
	case "pie":
		$max = (int)$session['user']['maxhitpoints'];
		$now = (int)$session['user']['hitpoints'];
		$heal = (int)round($max * max(0, min(100, (int)get_module_setting("piehp", "taproomtales"))) / 100);
		if ($heal > 0) $heal = max(1, $heal);
		$heal = min($heal, max(0, $max - $now));
		if ($heal < 1) return array(false, translate_inline("`7You are far too well to need it, but you eat it anyway and do not regret a crumb.`0"));
		$session['user']['hitpoints'] = $now + $heal;
		return array(true, sprintf(translate_inline("`^The pie heals %s hit points.`0"), $heal));
	case "rat":
		if ((int)$session['user']['turns'] < 1) return array(false, translate_inline("`7You have no forest fights left to spoil, so the rat gets only a mouthful of boot.`0"));
		$session['user']['turns'] = max(0, (int)$session['user']['turns'] - 1);
		return array(true, translate_inline("`4You lose a forest fight while you hobble about and get your breath back.`0"));
	}
	return array(false, "");
}

/** The back door: the page with the door, and the scene a step outside shows. A scene is rolled by a POST with a one-use token. */
function taproomtales_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$iname = getsetting("innname", LOCATION_INN);
	$url = "runmodule.php?module=taproomtales&op=step";
	$context = (string)$session['user']['acctid'] . ":taproomtales";
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$shown = null;
	if ($op === "step" && $post) {
		resurrection_consume_action("taproomtales", $context);
		try {
			$shown = resurrection_player_mutation(function () {
				$cap = max(0, (int)get_module_setting("dailyeffects", "taproomtales"));
				$used = max(0, (int)get_module_pref("effects", "taproomtales"));
				$scene = taproomtales_pick($used, $cap);
				list($changed, $line) = taproomtales_apply($scene);
				if ($changed) set_module_pref("effects", $used + 1, "taproomtales");
				return array($scene, $line);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, "You did not step outside. Nothing was changed.", $iname, "You did not step outside. Nothing was changed.", array("Return to the Inn", "inn.php"));
		}
	}
	page_header($iname);
	addnav("I?Return to the Inn", "inn.php");
	if ($shown === null) {
		output("`n`n`7The back door of the inn sticks a little, as it always has. Through the crack you can smell cold air, wet stone and, faintly, supper.`n`n");
		$label = translate_inline("Step outside");
	} else {
		output("`n`n`7%s`n`n", translate_inline($shown[0]['text']));
		if ($shown[1] !== "") output("%s`n`n", $shown[1]);
		$label = translate_inline("Open the door again");
	}
	rawoutput(resurrection_content_form($url, "taproomtales", $context)
		. "<button class='" . resurrection_button_class(true) . "'>"
		. htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</button></form>");
	page_footer();
}
