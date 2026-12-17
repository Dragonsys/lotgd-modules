<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function regdate_getmoduleinfo(){
	 $info = array(
		"name"=>"Registration Date",
		"author"=>"Sixf00t4, and CortalUX.<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/regdate/regdate.zip",
//		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"settings"=>array(
			"Registration Date - Settings,title",
			"allowBio"=>"Allow users to see registration dates in bios?,bool|1",
			"allowAdmin"=>"Allow admin to see registration dates in bios (overrides the user setting for admin)?,bool|1",
			"(you can also look in their userprefs),note",
			"numInacc"=>"Number of inaccurate rows?,hidden|0",
		),
		"prefs"=>array(
			"Registration Date,title",
			"regdate"=>"What date did this user register upon?,viewonly|",
			"regtime"=>"When time did this user register?,viewonly|",
			"check_show"=>"Show registration dates in bios?,bool|1",
		),
	 );
	return $info;
}

function regdate_install(){
	if (!is_module_active('regdate')){
		output("`n`c`b`QRegistration Date Module - Installed`0`b`c");
		$sql = "SELECT acctid FROM `".db_prefix("accounts")."` ORDER BY acctid DESC LIMIT 1;";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		set_module_setting("numInacc",(int)($row['acctid'] ?? 0));
		$sql = "SELECT count(acctid) AS c FROM `".db_prefix("accounts")."`;";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		output("`n`c`^%s `@users will never have registration times.`nIt will be active from now on. New users will have them.`c",(int)($row['c'] ?? 0));
	}else{
		output("`n`c`b`QRegistration Date Module - Updated`0`b`c");
	}
	module_addhook("checkuserpref");
	module_addhook("biostat");
	module_addhook("process-create");
	module_addhook("player-login");
	return true;
}

function regdate_uninstall(){
	output("`n`c`b`QRegistration Date Module - Uninstalled`0`b`c");
	return true;
}

/** May the viewer see registration dates in bios (the setting, or an administrator with the setting for them)? */
function regdate_allowed(){
	global $session;
	if (get_module_setting("allowBio","regdate")==1) return true;
	return get_module_setting("allowAdmin","regdate")==1 && ((int)($session['user']['superuser'] ?? 0) & SU_GIVES_YOM_WARNING);
}

function regdate_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "checkuserpref":
			$args['allow']=false;
			if (($args['name'] ?? '')=="check_show") {
				if (regdate_allowed()) {
					$args['allow']=true;
				}
			}
		break;
		case "biostat":
			if (regdate_allowed()) {
				if (get_module_pref('check_show','regdate')==1) {
					$x=(int)get_module_setting("numInacc","regdate");
					$id=(int)($args['acctid'] ?? 0);
					$date=(string)get_module_pref('regdate','regdate',$id);
					$time=(string)get_module_pref('regtime','regdate',$id);
					// Accounts from before the module, and any account with no stored date or time, are Unknown.
					if ($id<=$x || trim($date)=='' || trim($date)=='0') $date=translate_inline("Unknown");
					if ($id<=$x || trim($time)=='' || trim($time)=='0') $time=translate_inline("Unknown");
					output("`^Registration Date: `@%s`n",$date);
					output("`^Registration Time: `@%s`n",$time);
				}
			}
		break;
		case "process-create":
			$id=(int)($args['acctid'] ?? 0);
			if ($id>0) {
				if (get_module_pref('regdate','regdate',$id)=='') set_module_pref("regdate",date("d-m-Y",time()),"regdate",$id);
				if (get_module_pref('regtime','regdate',$id)=='') set_module_pref("regtime",date("H:i:s",time()),"regdate",$id);
			}
		break;
		case "player-login":
			if (get_module_pref('regdate','regdate')=='') set_module_pref("regdate",date("d-m-Y",time()),"regdate");
			if (get_module_pref('regtime','regdate')=='') set_module_pref("regtime",date("H:i:s",time()),"regdate");
		break;
	}
	return $args;
}

function regdate_run(){
}
