<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function onlinelist_getmoduleinfo(){
    $info = array(
        "name"=>"Alternative Sorting",
        "author"=>"Christian Rutsch<br>Converted by Eric Baugh",
        "version"=>"2.0.1",
        "category"=>"Administrative",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/onlinelist/onlinelist.zip",
        "allowanonymous" => 1,
    );
    return $info;
}

function onlinelist_install(){
    module_addhook("onlinecharlist");
    return true;
}

function onlinelist_uninstall(){
    return true;
}

/**
 * The names the list shows, as "`^name`n" lines. When the hiddenplayers module is active, accounts whose "hidden"
 * preference of that module is set are left out (it is that module's own test: a false preference shows the account).
 *
 * @return array{0: string, 1: int} the names and how many there are
 */
function onlinelist_names(array $rows, bool $skiphidden): array {
    $names = "";
    $shown = 0;
    foreach ($rows as $row) {
        if ($skiphidden && get_module_pref("hidden", "hiddenplayers", (int)$row['acctid'])) continue;
        $names .= appoencode("`^{$row['name']}`n");
        $shown++;
    }
    return array($names, $shown);
}

function onlinelist_dohook($hookname, $args){
    switch($hookname) {
        case "onlinecharlist":
        	$args['handled'] = true;
			$since = date("Y-m-d H:i:s",strtotime("-".(int)getsetting("LOGINTIMEOUT",900)." seconds"));
			$skiphidden = (bool)is_module_active("hiddenplayers");

			$sql="SELECT acctid,name,alive,location,sex,level,laston,loggedin,lastip,uniqueid FROM " . db_prefix("accounts") . " WHERE locked=0 AND loggedin=1 AND superuser > 0 AND laston > ? ORDER BY superuser DESC, level DESC";
			$result = db_query($sql, true, array($since));
			$rows = array();
			while ($row = db_fetch_assoc($result)) $rows[] = $row;
			db_free_result($result);
			list($names, $onlinecount_mods) = onlinelist_names($rows, $skiphidden);
			$list_mods = appoencode(sprintf(translate_inline("`bOnline Staff`n(%s Staff Member):`b`n"),$onlinecount_mods)) . $names;
			if ($onlinecount_mods == 0)
				$list_mods .= appoencode(translate_inline("`iNone`i"));

			$sql="SELECT acctid,name,alive,location,sex,level,laston,loggedin,lastip,uniqueid FROM " . db_prefix("accounts") . " WHERE superuser = 0 AND locked=0 AND loggedin=1 AND laston > ? ORDER BY level DESC";
			$result = db_query($sql, true, array($since));
			$rows = array();
			while ($row = db_fetch_assoc($result)) $rows[] = $row;
			db_free_result($result);
			list($names, $onlinecount_players) = onlinelist_names($rows, $skiphidden);
			$list_players = appoencode(sprintf(translate_inline("`bCharacters Online`n(%s Players):`b`n"),$onlinecount_players)) . $names;
			if ($onlinecount_players == 0)
				$list_players .= appoencode(translate_inline("`iNone`i"));

			$args['list'] = $list_mods . "<br>" . $list_players;
			$args['count'] = $onlinecount_mods + $onlinecount_players;
            break;
    }
    return $args;
}

function onlinelist_run() {
}
