<?php
function sturns_getmoduleinfo(){
	$info = array(
		"name"=>"Save turns",
		"author"=>"`%Simon Welsh`0",
		"download"=>"http://simon.geek.nz/logd/kickmes_modules/sturns.php",
		"vertxtloc"=>"http://simon.geek.nz/",
		"settings"=>array(
			"limit"=>"Max amount of days to bank, or 0 for no limit,int|0",
			"count"=>"Number of days,viewonly|0",
		),
		"prefs"=>array(
			"turns"=>"Nummber of days,int|0",
		),
		"category"=>"General",
		"version"=>"1.0"
	);
	return $info;
}
function sturns_install(){
	module_addhook("newday-runonce");
	module_addhook("newday");
	module_addhook("footer-village");
	module_addhook("footer-news");
	return true;
}
function sturns_uninstall(){
	return true;
}
function sturns_dohook($where,$args){
	switch($where){
		case "newday-runonce":
			increment_module_setting("count");
		break;
		case "newday":
			if((get_module_setting("count") - get_module_pref("turns")) > get_module_setting("limit") && get_module_setting("limit") > 0) {
				set_module_pref("turns", get_module_setting("count") - get_module_setting("limit"));
			}
			if(!httpget("resurrection")) {
				increment_module_pref("turns");
			}
		break;
		case "footer-village":
		case "footer-news":
			if(get_module_pref("turns") < get_module_setting("count")) {
				addnav("/?Newday","newday.php");
			}
		break;
	}
	return $args;
}
?>