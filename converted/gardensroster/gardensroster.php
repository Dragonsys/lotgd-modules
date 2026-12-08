<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function gardensroster_getmoduleinfo(){
	$info = array(
		"name"=>"Gardens Roster",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"category"=>"Gardens",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardensroster/gardensroster.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"prefs"=>array(
			"ingardens"=>"Is this user in the Gardens?,bool|0",
		),
	);
	return $info;
}
function gardensroster_install(){
	module_addhook("gardens");
	module_addhook("village");
	// module_addhook("footer-runmodule");
	return true;
}
function gardensroster_uninstall(){
	return true;
}
function gardensroster_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "village":
		// case "footer-runmodule":
			set_module_pref("ingardens",0);
			break;
		case "gardens":
			set_module_pref("ingardens",1);
			$sql = "SELECT name FROM ".db_prefix("accounts")." INNER JOIN ".db_prefix("module_userprefs")." ON acctid=userid WHERE modulename=? AND setting=? AND value=? AND loggedin=1 AND laston > ?";
			$cutoff = date("Y-m-d H:i:s",time()-(int)getsetting("LOGINTIMEOUT",300));
			$res = db_query($sql, true, ['gardensroster', 'ingardens', '1', $cutoff]);
			$parsing = "";
			while($row = db_fetch_assoc($res)){
				$name = $row['name'];
				if ($name == $session['user']['name']) $name = translate_inline("Yourself");
				$parsing = sprintf("%s`@%s%s", $parsing, $parsing == "" ? "" : ", ",$name);
			}
			if ($parsing != "") {
				output("`@Looking around the Gardens you see... ");
				output_notl($parsing);
				output_notl("`n");
			}
			break;
		}
	return $args;
}
