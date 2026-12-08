<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function losegem_getmoduleinfo(){
	$info = array(
		"name"=>"Lose Gems",
		"version"=>"2.0.1",
		"author"=>"Kevin Hatfield - Arune, modified by DaveS<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/losegem/losegem.zip",
		"settings"=>array(
			"losegem"=>"Lose Percentage OR Number of gems:,enum,0,Percentage,1,Number|Percentage",
			"percentage"=>"Percentage of gems to lose:,range,0,100,1|5",
			"number"=>"How many gems to lose:,int|2",
		),
	);
	return $info;
}

function losegem_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function losegem_uninstall(){
	return true;
}

function losegem_dohook($hookname,$args){
	return $args;
}

function losegem_runevent($type){
	global $session;
	$decrease=(int)get_module_setting("number");
	if ((int)get_module_setting("losegem")==0) $decrease=(int)round($session['user']['gems']*(int)get_module_setting("percentage")/100);
	elseif ((int)get_module_setting("number")>$session['user']['gems'] || $decrease > $session['user']['gems']) $decrease=$session['user']['gems'];
	output("`^Tripping you suddenly free fall down a large cliff!`n`n `@Luckily you");
	if ($decrease<0) $decrease=0;
	if ($decrease==0) output("lived and seem no worse for wear!`0");
	elseif ($decrease==1 && $decrease<$session['user']['gems']) output("lived...`n`n`%But now you can't find one of your gems!`0");
	elseif ($decrease>1 && $decrease<$session['user']['gems']) output("lived... `n`n`%But now you can't find %s of your gems!`0",$decrease);
	elseif ($decrease>=$session['user']['gems']) output("lived... `n`n`%But now you can't find your gems!`0");
	$session['user']['gems']=max(0,$session['user']['gems']-$decrease);
	debuglog("lost $decrease gems in the forest");
}

function losegem_run(){
}
