<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function homepagenotifier_getmoduleinfo(){
$info = array(
	"name"=>"Homepagenotifier",
	"description"=>"You can enter text that is displayed on your homepage with stats",
	"version"=>"2.0.1",
	"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
	"override_forced_nav"=>true,
	"category"=>"Administrative",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/homepagenotifier/homepagenotifier.zip",
	"settings"=>array(
		"Homepage notifier Module - Settings,title",
		"If you leave this empty there won't be a text,note",
		"End a line with a backtick and the letter n to make a line break in the text (colours and HTML allowed too),note",
		"hometext"=>"Text you want to have on your homepage,textarea",
		"showstats"=>"Show stats like player with most dks etc on the page?,bool|1",
		),

	);
	return $info;
}

function homepagenotifier_install(){
	if (!is_module_active('homepagenotifier')){
		output_notl("`n`c`b`QNotifier Module - Installed`0`b`c");
	}else{
		output_notl("`n`c`b`QNotifier Module - Updated`0`b`c");
	}
	module_addhook_priority("index",100);
	return true;
}

function homepagenotifier_uninstall(){
	output_notl("`n`c`b`QNotifier Module - Uninstalled`0`b`c");
	return true;
}

function homepagenotifier_dohook($hookname, $args){
	switch ($hookname) {
		case "index":
			$text=(string)get_module_setting("hometext");
			$show=get_module_setting("showstats");
			if ($show) {
				// Accounts locked, or staff hidden from the leaderboard, are left out. The mask is bound, not written into the SQL.
				$mask=(int)SU_HIDE_FROM_LEADERBOARD;
				$sql="SELECT name FROM ".db_prefix("accounts")." WHERE locked=0 AND (superuser & ?) = 0 ORDER BY dragonkills DESC LIMIT 1";
				$result=db_query_cached($sql,"homepage_notifier_stats_dk",900,array($mask));
				$row=db_fetch_assoc($result);
				if (is_array($row)) output("`QThe most dragons has slain: `&%s`0`n",(string)($row['name'] ?? ''));
				$sql="SELECT name, (goldinbank+gold) as data FROM ".db_prefix("accounts")." WHERE locked=0 AND (superuser & ?) = 0 ORDER BY data DESC LIMIT 1";
				$result=db_query_cached($sql,"homepage_notifier_stats_gold",900,array($mask));
				$row=db_fetch_assoc($result);
				if (is_array($row)) output("`QThe warrior with most cash is: `&%s`0`n",(string)($row['name'] ?? ''));
				$sql="SELECT name FROM ".db_prefix("accounts")." WHERE locked=0 AND (superuser & ?) = 0 ORDER BY gems DESC LIMIT 1";
				$result=db_query_cached($sql,"homepage_notifier_stats_gems",900,array($mask));
				$row=db_fetch_assoc($result);
				if (is_array($row)) output("`QThe warrior with most gems at hand is: `&%s`0`n",(string)($row['name'] ?? ''));
				output_notl("`n");
			}
			if ($text!='') {

				output_notl($text,true);
			}
			break;
	}
	return $args;
}

function homepagenotifier_run(){
}
