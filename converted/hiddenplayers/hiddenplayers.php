<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function hiddenplayers_getmoduleinfo(){
    $info = array(
        "name"=>"Hidden Players",
        "author"=>"Sixf00t4 - edit from XChrisX's onlinelist<br>Converted by Eric Baugh",
        "version"=>"2.0.1",
        "category"=>"Administrative",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hiddenplayers/hiddenplayers.zip",
        "vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
        "allowanonymous" => 1,
        "prefs"=>array(
            "Hidden preferences,title",
            "hidden"=>"Is user hidden?,bool|0",
        ),
    );
    return $info;
}

function hiddenplayers_install(){
    module_addhook("onlinecharlist");
    return true;
}

function hiddenplayers_uninstall(){
    return true;
}

function hiddenplayers_dohook($hookname, $args){
    switch($hookname) {
        case "onlinecharlist":
        	$args['handled'] = true;
			$list_players = "";
			$onlinecount_players = 0;
            $sql="SELECT name,acctid,alive,location,sex,level,laston,loggedin,lastip,uniqueid FROM " . db_prefix("accounts") . " WHERE locked=0 AND loggedin=1 AND laston > ? ORDER BY level DESC";
			$result = db_query($sql, true, array(date("Y-m-d H:i:s",strtotime("-".(int)getsetting("LOGINTIMEOUT",900)." seconds"))));
			$count = db_num_rows($result);
			$list_players = appoencode(sprintf(translate_inline("`bCharacters Online`n(%s Player):`b`n"),$count));
			for ($i=0;$i<$count;$i++){
				$row = db_fetch_assoc($result);
				if (get_module_pref("hidden", "hiddenplayers", $row['acctid']) == false) {
                $list_players .= appoencode("`^{$row['name']}`n");
                $onlinecount_players++;
                }
			}
			db_free_result($result);
			if ($onlinecount_players == 0)
				$list_players .= appoencode(translate_inline("`inone`i"));

			$args['list'] = $list_players;
			$args['count'] = $onlinecount_players;
            break;
    }
    return $args;
}

function hiddenplayers_run() {
}
