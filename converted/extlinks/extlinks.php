<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

define("EXTLINK_NONE", 0);
define("EXTLINK_INDEX", 1);
define("EXTLINK_VILLAGE", 2);
define("EXTLINK_SHADES", 4);

/** The choices for a link's display locations: every combination of the three, stored as the sum of their values. */
function extlinks_locations(): string {
	return "enum,0,Nowhere,1,Index page,2,Village,3,Index page and Village,4,Shades,5,Index page and Shades,6,Village and Shades,7,Index page and Village and Shades";
}

function extlinks_getmoduleinfo(){
	$info = array(
		"name"=>"External Links",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"allowanonymous"=>true,
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/extlinks/extlinks.zip",
		"settings"=>array(
			"External Links Settings,title",
			"Link 1,title",
			"link1heading"=>"Nav heading for Link 1,text|Forums",
			"link1title"=>"Text for Link 1,text|LoGD Main Forums",
			"link1link"=>"URL for Link 1,text|http://lotgd.net/forum",
			"link1show"=>"Link 1 display locations,".extlinks_locations()."|7",
			"Link 2,title",
			"link2heading"=>"Nav heading for Link 2,text|",
			"link2title"=>"Text for Link 2,text|",
			"link2link"=>"URL for Link 2,text|",
			"link2show"=>"Link 2 display locations,".extlinks_locations()."|0",
			"Link 3,title",
			"link3heading"=>"Nav heading for Link 3,text|",
			"link3title"=>"Text for Link 3,text|",
			"link3link"=>"URL for Link 3,text|",
			"link3show"=>"Link 3 display locations,".extlinks_locations()."|0",
			"Link 4,title",
			"link4heading"=>"Nav heading for Link 4,text|",
			"link4title"=>"Text for Link 4,text|",
			"link4link"=>"URL for Link 4,text|",
			"link4show"=>"Link 4 display locations,".extlinks_locations()."|0",
			"Link 5,title",
			"link5heading"=>"Nav heading for Link 5,text|",
			"link5title"=>"Text for Link 5,text|",
			"link5link"=>"URL for Link 5,text|",
			"link5show"=>"Link 5 display locations,".extlinks_locations()."|0",
		),
	);
	return $info;
}

function extlinks_install(){
	module_addhook("village");
	module_addhook("footer-shades");
	module_addhook("index");
	return true;
}

function extlinks_uninstall(){
	return true;
}

function extlinks_dohook($hookname,$args){
	$testloc = EXTLINK_NONE;
	switch($hookname){
	case "village":
		$testloc = EXTLINK_VILLAGE;
		break;
	case "footer-shades":
		$testloc = EXTLINK_SHADES;
		break;
	case "index":
		$testloc = EXTLINK_INDEX;
		break;
	default: return $args;
	}
	if ($testloc == EXTLINK_NONE) return $args;
	for ($i = 1; $i <= 5; $i++) {
		$pref = "link$i";
		$loc = (int)get_module_setting($pref."show");
		// This link isn't shown here.
		if (($loc & $testloc) == 0) continue;
		$head = (string)get_module_setting($pref."heading");
		if ($head !== "") addnav(array("%s", $head));
		$title = (string)get_module_setting($pref."title");
		$link = (string)get_module_setting($pref."link");
		if ($title && $link) addnav(array("%s", $title), $link, false, true, "");
	}
	return $args;
}

function extlinks_run(){
}
