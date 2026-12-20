<?php
function stones_getmoduleinfo(){
	$info = array(
		"name"=>"Stones",
		"version"=>"1.0",
		"author"=>"Simon A. Scherr",
		"category"=>"Der kleine Angler",
		"download"=>"http://dragonprime.net/users/vokainer/",
		"vertxtloc"=>"http://dragonprime.net/users/vokainer/",
		"settings"=>array(
			"stones - Main,title",	
			"allcities"=>"Is Der kleine Angler in all the towns/cities?,bool|1",
			"Anglerloc"=>"Otherwise where does Der kleine Angler appear?,location|".getsetting("villagename", LOCATION_FIELDS)
			),
			"prefs"=>array(	
			"threw"=>"Been challaged yet?,bool|0",				
		),	
	);
	return $info;
}
function stones_install(){		
	module_addhook("newday");
	module_addhook("changesetting");
	module_addeventhook("village","\$challaged=get_module_pref(\"challaged\", \"stones\");return (\$threw?0:35);");			
	return true;
}
function stones_uninstall(){
	return true;
}


function stones_dohook($hookname,$args){
	global $session;
	$allowall = get_module_setting("allcities");
	switch ($hookname) {
		case "newday":	
		break;
		case "changesetting":
		if ($allowall == 1){
        	if ($args['setting'] == "villagename") {
            	if ($args['old'] == get_module_setting("Anglerloc")) {
                	set_module_setting("Anglerloc", $args['new']);
            	}
        	}
    	}
    	break;	
	}
	return $args;
}

function stones_runevent($type){
	global $session;
	$loc = $session['user']['location'];
	$newhitpoints= round ($session['user']['hitpoints']*0.75);
	$from = "village.php?";
	$session['user']['specialinc'] = "module:stones";
	$op = httpget('op');
	$loc = $session['user']['location'];
	$goldonhand = get_module_setting("goldonhand");
	$bribe = get_module_setting("goldbribe");
	$bribe = round($session['user']['gold']*$bribe/100);
	
	if ($op == ""){
	
		
			output("`n`2You walk trough the village. Thinking on these or that you don't see that Der kleine Angler stands a few meters next to you. ", $loc);
			output(" `2You walk as before not recordnizing Der kleine Angler.`n`n");
			output("`2Suddenly Der kleine Angler starts throwing stones on you.`n`n");
			output("`2You run as fast as you can. More and more stones are hitting you. More an more stones are hitting you. You go on running. `n`n");
			output("`2Suddenly is Der kleine Angler away. You think `@ Ufff. This stuoid Angler. Why can't nobody stop him. He's just making terror. `n`n");
			addnav("Options");
			addnav("Next",$from."op=next"); }
	
	else if ($op == "next")
		   	{		
			$session['user']['hitpoints']=$newhitpoints;
			$session['user']['turns']=round($session['user']['turns']*.50);
			addnews("`2Der kleine Angler threw stones on %s in `^%s. ",$session['user']['name'],$loc);
			output("You were hit by so many stones that you lost many of you life points. ", $title);
					require_once("lib/names.php");
					$newname = change_player_title($title);
					$session['user']['title'] = $title;
					$session['user']['name'] = $newname;
					$session['user']['specialinc'] = "";	
			$expbonus = round(($session['user']['experience']/20+10));
			
			$session['user']['experience']+=$expbonus;
						
			output("`3You've learned  that you  have to be more carefully. For this realization you gain `#%s experience.`n`n", $expbonus);					
			}							
		}
	
function stones_run(){	
}
?>