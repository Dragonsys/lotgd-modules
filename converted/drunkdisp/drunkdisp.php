<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function drunkdisp_getmoduleinfo(){
  	$info = array(
    		"name"=>"Drunk Display",
    		"version"=>"2.0.1",
    		"author"=>"`!Hex`0<br>Converted by Eric Baugh",
    		"category"=>"Stat Display",
    		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/drunkdisp/drunkdisp.zip",
    		"settings"=>array(
    			"Drunk List Values,title",
    			"sober"=>"Sober,text|Stone Cold Sober",
    			"drunk0"=>"drunk0,text|quite sober",
    			"drunk1"=>"drunk1,text|barely buzzed",
    			"drunk2"=>"drunk2,text|fairly buzzed",
    			"drunk3"=>"drunk3,text|almost drunk",
    			"drunk4"=>"drunk4,text|barely drunk",
    			"drunk5"=>"drunk5,text|solidly drunk",
    			"drunk6"=>"drunk6,text|sloshed",
    			"drunk7"=>"drunk7,text|hammered",
    			"drunk8"=>"drunk8,text|wasted",
    			"drunk9"=>"drunk9,text|really wasted",
    			"drunk10"=>"drunk10,text|nearly dead"
    		)
  	);
  	return $info;
}

function drunkdisp_install(){
	if (!is_module_installed("drinks")) {
    	output("`\$ERROR: `2The DRINKS module is not installed - Get it!");
    	return false;
	}
	module_addhook("charstats");
  	return true;
}

function drunkdisp_uninstall(){
  	return true;
}

function drunkdisp_dohook($hookname,$args){
	
	global $session;
	
	switch($hookname){
		case "charstats":
			$drunkpref = (int)get_module_pref('drunkeness','drinks');
			if($drunkpref == -1){
				$drunkval = -1;
			}else{
				$drunkval = (int)round($drunkpref/10);
			}
			
			if($drunkval == -1){
				setcharstat("Extra Info", "Sobriety", "`&" . get_module_setting('sober'));
			}else{
				if($drunkval < 4){
					$color = "`@";
				}elseif($drunkval > 6){
					$color = "`\$";
				}else{
					$color = "`^";
				}
				setcharstat("Extra Info", "Sobriety", $color . get_module_setting('drunk' . $drunkval));
			};
			
		break;
	}
	
  	return $args;
}

function drunkdisp_runevent($type){
  	return;
}

function drunkdisp_run(){
}

