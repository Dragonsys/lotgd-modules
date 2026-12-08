<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function hitcount_getmoduleinfo(){
	$info = array(
		"name"=>"Hit Counter",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"1.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hitcount/hitcount.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will display a small hitcounter on the Index Page.",
		"settings"=>array(
			"Hit Counter Settings,title",
			"count"=>"Current Hit Count,int|100",
			"hook"=>"Where do you wish for this to hook,enum,1,Above Login (Near Statue),2,Below Display Selector|2",
		),
		);
	return $info;
}
function hitcount_install(){
	module_addhook("index");
	module_addhook("footer-home");
	return true;
}
function hitcount_uninstall(){
	return true;
}
function hitcount_dohook($hookname,$args){
	global $session;
	switch ($hookname){
			case "index":
			if (get_module_setting("hook") == 2){
				break;
			}else{
				$count = (int)get_module_setting("count");
				increment_module_setting("count",1,"hitcount");
				rawoutput("<big>");
				output("`n`bCurrent Hit Count: `^%s`n`n`b`0",number_format($count));
				rawoutput("</big>");
			}
				break;

			case "footer-home":
			if (get_module_setting("hook") == 1){
				break;
			}else{
				$count = (int)get_module_setting("count");
				increment_module_setting("count",1,"hitcount");
				rawoutput("<big>");
				output("`c`bCurrent Hit Count: `^%s`n`c`b`0",number_format($count));
				rawoutput("</big>");
			}
				break;
		}
	return $args;
}
function hitcount_run(){
}
