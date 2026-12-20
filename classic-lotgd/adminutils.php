<?php
//Lisstrielle vers 0.01 BETA Daily News Addition and trash collector
function adminutils_getmoduleinfo(){
	$info = array(
		"name"=>"Admin Utilities",
		"version"=>"0.02 BETA",
		"author"=>"`# By Lisstrielle",
		"category"=>"Administrative",
		"download"=>"",
		"vertxtloc"=>"",
		"settings"=>array(
			"Trash Collector Settings,title",
			"trashword1"=>"Auto remove petition if body contains this word 1:,text|viagra",
			"trashword2"=>"Auto remove if body contains this word 2:,text|cialis",
			"trashword3"=>"Auto remove if body contains this word 3:,text|levitra",
			"trashcount"=>"Trash cleaned up by trash collector,int|0",
			"removetrash"=>"Remove trash on newday?,bool|1",
			"For this configuration one must have a core setting change allowing status 8 petitions,note"
		),
	);
	return $info;
}

function adminutils_install(){
	if (is_module_active('adminutils')){
		output("`4Updating Adminutil Module.`n");
	}
	module_addhook("superuser");
	module_addhook("newday");
	module_addhook("footer-news");
	return true;
}

function adminutils_uninstall(){
	output("`4Un-installing Adminutil Module.`n");
	return true;
}

function adminutils_dohook($hookname,$args){
	global $session;
	if ($hookname == "footer-news"){
		if ($session['user']['superuser'] & SU_MEGAUSER) {
			addnav("Superuser");
			addnav("Add Daily News Item","runmodule.php?module=adminutils&mode=addnews");
		}
	} elseif ($hookname=="newday") {
		if (get_module_setting('removetrash')){
			if ($session['user']['superuser']) {
				$trashword1=get_module_setting('trashword1');
				if ($trashword1) $trashwordcompare=translate_inline("body LIKE '%".get_module_setting('trashword1')."%'");
				$trashword2=get_module_setting('trashword2');
				if ($trashword2) $trashwordcompare=$trashwordcompare.translate_inline(" OR body LIKE '%".get_module_setting('trashword2')."%'");
				$trashword3=get_module_setting('trashword3');
				if ($trashword3) $trashwordcompare=$trashwordcompare.translate_inline(" OR body LIKE '%".get_module_setting('trashword3')."%'");

				$sql = "SELECT COUNT(*) as count FROM " . db_prefix("petitions") . " WHERE $trashwordcompare OR (status = '8')";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				$trash=$row['count'];
				$alltrash=get_module_setting('trashcount')+$trash;
				set_module_setting('trashcount',$alltrash);
				output("`n`$ Emptying the trash for superusers.  Items Removing: ".$trash." Total items removed to date: ".$alltrash."`n");

				$sql2 = "DELETE FROM " . db_prefix("petitions") . " WHERE $trashwordcompare OR (status = '8')";
				db_query($sql2);
			}
		}
	}elseif ($hookname == "superuser"){
		if ($session['user']['superuser'] & SU_MEGAUSER) addnav("Admin Utilities");
		if (is_module_active('larpchar') && ($session['user']['superuser'] & SU_MEGAUSER)) addnav("LARP Utilities","runmodule.php?module=larpchar&op=editor");
		if ($session['user']['superuser'] & SU_MEGAUSER) addnav("Add Daily News Item","runmodule.php?module=adminutils&mode=addnews");
		if ($session['user']['superuser'] & SU_MEGAUSER) addnav("Empty Trash","runmodule.php?module=adminutils&mode=removetrash");
	}
return $args;
}

function adminutils_run(){
	global $session,$DB_NAME,$_SERVER;
	$op = httpget('op');
	$mode = httpget('mode');
	if ($mode == "addnews"){
		include("modules/adminutils/addnews.php");
	} elseif ($mode == "removetrash"){
		include("modules/adminutils/removetrash.php");
	}
	page_footer();	
}

?>
