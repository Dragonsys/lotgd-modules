<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Cartographer
Author: Eric Baugh
Version: 1.0.1
About: A map shop in every village. Each player's map fills in as they find villages and roads; places can be bought from
and sold to the cartographer. It works on top of the Villages module.
Translation Ready
*/
function mapmaker_getmoduleinfo(){
	$info = array(
		"name"=>"Cartographer",
		"version"=>"1.0.1",
		"author"=>"Eric Baugh",
		"category"=>"Village",
		"description"=>"A map shop in every village. Each player has a map that fills in as they visit villages and travel the roads between them, drawn automatically from the villages the game has. The cartographer sells maps of places a player has not found and buys the first notes on places he has no map of. It needs the Villages module.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/mapmaker/mapmaker.zip",
		"settings"=>array(
			"Cartographer - Prices,title",
			"buyprice"=>"Gold a map of one place costs,int,0,1000000|150",
			"sellprice"=>"Gold paid for the first notes on a place the cartographer has no map of (never more than a map costs),int,0,1000000|75",
			"Cartographer - Stock and links,title",
			"startall"=>"The cartographer starts with a map of every place (so players have nothing to sell him),bool|0",
			"travellink"=>"Show a link to the map on the Villages travel page,bool|1",
		),
		"prefs"=>array(
			"Cartographer,title",
			"lastvillage"=>"ID of the village the player was last in (kept by the Cartographer),viewonly|0",
		),
	);
	return $info;
}

function mapmaker_install(){
	module_addhook("village");
	module_addhook("pre-travel");
	module_addhook("scene");
	module_addhook("villages-deleted");
	module_addhook("delete_character");
	module_addhook("game-reset");
	module_addhook("faq-entries");
	// The tables: what each player has found (villages and roads), and the shop's stock. A table that is there is kept, so
	// an upgrade runs this function again without losing anything.
	$tables = array(
		db_prefix("mapmaker_known") => "CREATE TABLE " . db_prefix("mapmaker_known") . " (
			acctid int(11) unsigned NOT NULL default '0',
			villageid int(11) unsigned NOT NULL default '0',
			how varchar(10) NOT NULL default 'visit',
			found datetime NOT NULL,
			PRIMARY KEY (acctid,villageid),
			INDEX (villageid)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
		db_prefix("mapmaker_roads") => "CREATE TABLE " . db_prefix("mapmaker_roads") . " (
			acctid int(11) unsigned NOT NULL default '0',
			a int(11) unsigned NOT NULL default '0',
			b int(11) unsigned NOT NULL default '0',
			PRIMARY KEY (acctid,a,b)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
		db_prefix("mapmaker_atlas") => "CREATE TABLE " . db_prefix("mapmaker_atlas") . " (
			villageid int(11) unsigned NOT NULL default '0',
			soldby int(11) unsigned default NULL,
			added datetime NOT NULL,
			PRIMARY KEY (villageid)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
	);
	foreach ($tables as $name => $sql) {
		if (!db_table_exists($name)) db_query($sql);
	}
	// The shop starts with the main village. Without the Villages module there is none to find yet; the shop adds it when it opens.
	if (is_module_active("villages")) {
		require_once("modules/lib/mapmaker.php");
		mapmaker_atlas_ensure(mapmaker_places());
	}
	return true;
}

function mapmaker_uninstall(){
	// Everything the module stores is its own: the three tables. The players' preference goes with the module.
	db_query("DROP TABLE IF EXISTS " . db_prefix("mapmaker_known"));
	db_query("DROP TABLE IF EXISTS " . db_prefix("mapmaker_roads"));
	db_query("DROP TABLE IF EXISTS " . db_prefix("mapmaker_atlas"));
	return true;
}

function mapmaker_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "scene":
		// The shop shows its banner when the picture is there; the module works without it.
		if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'mapmaker' && empty($args['file'])
				&& in_array($_GET['op'] ?? 'shop', array('shop', 'buy', 'sell'), true) && is_file(__DIR__ . '/../assets/mapmaker/scene.webp')) {
			$args['file'] = 'assets/mapmaker/scene.webp';
			$args['alt'] = translate_inline("The Cartographer");
		}
		break;
	case "village":
		// Every village has the shop; the map is the player's own. Nothing happens while the Villages module is off.
		if (empty($session['user']['acctid']) || empty($session['user']['alive']) || !is_module_active("villages")) break;
		require_once("modules/lib/mapmaker.php");
		mapmaker_discover();
		tlschema($args['schemas']['marketnav'] ?? 'village');
		addnav($args['marketnav'] ?? 'Market Street');
		tlschema();
		addnav(" ?The Cartographer", "runmodule.php?module=mapmaker&op=shop");
		break;
	case "pre-travel":
		// The Villages travel page: a link to just the map.
		if (empty($session['user']['acctid']) || empty($session['user']['alive']) || !is_module_active("villages")) break;
		if ((int)get_module_setting("travellink") !== 1) break;
		addnav("Maps");
		addnav(" ?Your map", "runmodule.php?module=mapmaker&op=map");
		break;
	case "villages-deleted":
		require_once("modules/lib/mapmaker.php");
		mapmaker_forget_village((int)($args['villageid'] ?? 0));
		break;
	case "delete_character":
		require_once("modules/lib/mapmaker.php");
		mapmaker_forget_player((int)($args['acctid'] ?? 0));
		break;
	case "game-reset":
		require_once("modules/lib/mapmaker.php");
		mapmaker_reset_all();
		break;
	case "faq-entries":
		// Asked for visitors too: nothing per player is read here, only the shop's settings. 'page' => true gives the module
		// its own F.A.Q. page (petition.php?op=faqmodules&module=mapmaker), titled by 'pagetitle'.
		require_once("modules/lib/mapmaker.php");
		$entries = mapmaker_faq_entries();
		if (count($entries) > 0) {
			$args['entries'] = array_merge(is_array($args['entries'] ?? null) ? $args['entries'] : array(), $entries);
			$args['page'] = true;
			$args['pagetitle'] = "Cartographer: Frequently Asked Questions";
		}
		break;
	}
	return $args;
}

function mapmaker_run(){
	require_once("modules/lib/mapmaker.php");
	mapmaker_page();
}
