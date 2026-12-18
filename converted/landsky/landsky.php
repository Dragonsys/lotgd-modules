<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//home display settings&&user pref by Lonny Luberts
function landsky_getmoduleinfo(){
	$info = array(
		"name"=>"The Sky",
		"version"=>"2.0.1",
		"author"=>"`@CortalUX`&, with modifications by `#Lonnyl`0<br>Converted by Eric Baugh",
		"category"=>"General",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/landsky/landsky.zip",
		"settings"=>array(
			"The Sky - General,title",
			"moonBlock"=>"Should the Moons module be blocked during the day?,bool|1",
			"showhome"=>"Show the Sky on Home Page,enum,0,No,1,Above Login,2,Below Login|0",
		),
		"prefs"=>array(
			"The Sky - General,title",
			"user_showsky"=>"View the Sky in the Village,bool|1",
		),
	);
	return $info;
}

function landsky_install(){
	if (!is_module_active('landsky')) {
		output("`n`Q`b`cInstalling the Land Sky Module.`c`b`n");
	}else{
		output("`n`Q`b`cUpdating the Land Sky Module.`c`b`n");
	}
	module_addhook("everyhit");
	module_addhook("village-desc");
	module_addhook("forest-desc");
	module_addhook("journey-desc");
	module_addhook("footer-home");
	module_addhook("index");
	module_addhook("shades");
	module_addhook("graveyard-desc");
	return true;
}

function landsky_uninstall(){
	output("`n`Q`b`cUninstalling the Land Sky Module.`c`b`n");
	return true;
}

function landsky_dohook($hookname,$args){
	global $session;
	if ($hookname=='everyhit') {
		if ((int)get_module_setting('moonBlock')==1&&landsky_word()!=0&&landsky_word()!=4) {
			blockmodule('moons');
		}
		return $args;
	}
	$r=array("racedwarf","racespecialtyreptile");
	if ($hookname == "village-desc") {
		foreach ($r as $mod) {
			if (is_module_active($mod)) {
				if ((string)($session['user']['location'] ?? '')==(string)get_module_setting('villagename', $mod)) {
					return $args;
				}
			}
		}
	}
	if (file_exists('images/landsky/sky.png')) {
		$showhome = (int)get_module_setting("showhome");
		if ($showhome == 0&&($hookname == "footer-home" or $hookname == "index")) return $args;
		if ($showhome == 1&&$hookname == "footer-home") return $args;
		if ($showhome == 2&&$hookname == "index") return $args;
		if ($hookname == "village-desc"&&(int)get_module_pref("user_showsky") == 0) return $args;
		$array=landsky_calc();
		if (landsky_c()) {
			$status=array(0=>"Night",1=>"Morning",2=>"Noon",3=>"Afternoon",4=>"Evening");
		} else {
			if ($hookname=='graveyard-desc') rawoutput('<br>');
			$status=array(0=>"Night of the Soul",1=>"Morn' of Death",2=>"Torment",3=>"Eternal Pain",4=>"Rebirth");
		}
		foreach ($status as $key=>$label) $status[$key]=translate_inline($label);
		rawoutput("<br><table border='1' align='center'><tr valign='center'><td align='center'>");
		// 1.1.2 cropped the picture with an inline style (a 50 pixel window on a wider picture, moved by the time of
		// day), which the game's Content Security Policy refuses. The same window is an SVG whose view box is the
		// window; the pictures are loaded from the game's own folder, which the policy allows.
		$pic = "images/landsky/".landsky_image();
		$w = (int)$array['width'];
		$h = (int)$array['height'];
		$off = (int)$array['offset'];
		rawoutput("<svg xmlns='http://www.w3.org/2000/svg' width='50' height='".$h."' viewBox='".$off." 0 50 ".$h."' role='img' aria-label='".htmlspecialchars(translate_inline("The sky.."), ENT_QUOTES, 'UTF-8')."'>");
		if (file_exists($pic."_bg.png")) {
			for ($tile=0;$tile<3;$tile++) {
				rawoutput("<image href='".$pic."_bg.png' x='".($off+24*$tile)."' y='0' width='24' height='".$h."'/>");
			}
		}
		rawoutput("<image href='".$pic.".png' x='0' y='0' width='".$w."' height='".$h."' preserveAspectRatio='none'/>");
		rawoutput("</svg>");
		rawoutput("</td></tr></table>");
		$num=landsky_word();
		if (landsky_c()) {
			if ($hookname == "index"&&$showhome == 1) output_notl("`c");
			output_notl("`^`c`b%s`b`c`n",$status[$num]);
			if ($hookname == "index"&&$showhome == 1) output_notl("`c");
		} else {
			output_notl("`3`c`b%s`b`c`n",$status[$num]);
		}
		if ((int)get_module_setting('moonBlock')==1&&landsky_word()!=0&&landsky_word()!=4&&is_module_active('moons')&&$hookname!='footer-home'&&$hookname!='shades'&&$hookname!='graveyard-desc') {
			$num=0;
			if ((int)get_module_setting('moon1','moons')==1) $num++;
			if ((int)get_module_setting('moon2','moons')==1) $num++;
			if ((int)get_module_setting('moon3','moons')==1) $num++;
			if ($num>1) {
				output("`nIt is too bright to make out the moons.");
			} elseif ($num==1) {
				output("`nIt is too bright to make out the moon.");
			}
		}
	}
	return $args;
}

function landsky_run(){
}

function landsky_calc() {
	if (function_exists('getimagesize')&&file_exists('images/landsky/sky.png')) {
		$size = getimagesize("images/landsky/sky.png");
		$width = (int)($size[0] ?? 800);
		$height = (int)($size[1] ?? 50);
	} else {
		$width = 800;
		$height = 50;
	}
	$width+=50;
	require_once('lib/datetime.php');
	$time=gametimedetails();
	$bit=$width/86400;
	$pix=$bit*$time['secssofartoday'];
	$pix=(int)round($pix);
	$array=array('height'=>$height,'width'=>$width,'offset'=>$pix);
	return $array;
}

function landsky_word() {
	require_once('lib/datetime.php');
	$num=0;
	$if = (int)date("G",(int)gametime());
	if ($if<4||$if>=19) {
		$num=0;
	} elseif ($if>=4&&$if<12) {
		$num=1;
	} elseif ($if==12) {
		$num=2;
	} elseif ($if>12&&$if<=17) {
		$num=3;
	} elseif ($if>15&&$if<19) {
		$num=4;
	}
	return $num;
}

function landsky_image() {
	global $session;
	if (landsky_c()) {
		$key="sky";
	} else {
		$key="deadsky";
	}
	return $key;
}

function landsky_c() {
	global $session;
	if (($session['user']['alive'] ?? false)||!($session['user']['loggedin'] ?? false)) return true;
	return false;
}
