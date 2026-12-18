<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//Logd 0.9.8 autoresurrection module
//Created by Damien(JV)
//Tested with pre-rel 7 and later

function autoresurrection_getmoduleinfo(){
	$info = array(
		"name"=>"AutoResurrection",
		"author"=>"Damien<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/autoresurrection/autoresurrection.zip",
		"settings"=>array(
			"Resurrection settings,title",
			"deadtime_nodks"=>"How many days a player has to be dead until automatic resurrection (DKs=0),range,1,30,1|4",
			"deadtime_dks"=>"How many days a player has to be dead until automatic resurrection (DKs>0),range,1,30,1|4",
		),
		"prefs"=>array(
		        "Resurrection user preferences,title",
			"deadflag"=>"Has died,bool|0",
			"timeofdead"=>"Time of dead,int|0",
		),
	);
	return $info;
}

function autoresurrection_install(){
	module_addhook("footer-shades");
	module_addhook("footer-graveyard");
	module_addhook("newday-runonce");
	module_addhook("newday");
	module_addhook("footer-news");
	module_addhook("battle-victory");
        return true;
}

function autoresurrection_uninstall(){
        return true;
}

/** Record the time of death of the signed-in player when none is recorded yet. */
function autoresurrection_mark_dead(){
	if ((int)get_module_pref("deadflag", "autoresurrection")==0){
		set_module_pref("deadflag",1,"autoresurrection");
		set_module_pref("timeofdead",time(),"autoresurrection");
	}
}

/** The countdown line of the Shades and the graveyard. */
function autoresurrection_countdown(){
	global $session;
	if((int)$session['user']['dragonkills']>0)
		output("`n`n`\$ You'll be automatically resurrected in %s days (real time).", get_module_setting("deadtime_dks", "autoresurrection"));
	else
		output("`n`n`\$ You'll be automatically resurrected in %s days (real time).", get_module_setting("deadtime_nodks", "autoresurrection"));
}

function autoresurrection_dohook($hookname,$args){
	global $session;

        switch($hookname){

	case "footer-shades":
	     //If a player ends up to the shades straight after dying(e.g. dying in a module?)
	     if(empty($session['user']['alive'])){
	        autoresurrection_mark_dead();
	     }
	     autoresurrection_countdown();
	break;

	case "footer-graveyard":
	     //If a player ends up to the graveyard straight after dying(e.g. dying in a module?)
	     if(empty($session['user']['alive'])){
	        autoresurrection_mark_dead();
	     }
	     autoresurrection_countdown();
	break;

	case "footer-news":
	     //Sometime after dying a player has to go to the shades via news(forest dying or pvp dying)
	     if(!empty($session['loggedin']) and empty($session['user']['alive'])){
	        autoresurrection_mark_dead();
	     }
	     //This is here because a player might have been killed in pvp and when he/she logs in again he/she is alive again
	     //so we need to zero the values(after login player comes first to news page, at least it did when I tested this)
	     if(!empty($session['loggedin']) and !empty($session['user']['alive']) and (int)get_module_pref("deadflag", "autoresurrection")==1){
		set_module_pref("deadflag",0,"autoresurrection");
	        set_module_pref("timeofdead",0,"autoresurrection");
	     }
	break;

	case "battle-victory":
	     //if a player is killed by someone in a pvp fight we need to set values for it
	     if(($args['type'] ?? '')==='pvp' and (int)($args['acctid'] ?? 0)>0){
	        $victim = (int)$args['acctid'];
	        set_module_pref("timeofdead",time(),"autoresurrection",$victim);
	        set_module_pref("deadflag",1,"autoresurrection",$victim);
	     }

	break;

	case "newday":
	     //Zero time of dead and deadflag if a player is resurrected by himself(new day or ramius)
	     set_module_pref("deadflag",0,"autoresurrection");
	     set_module_pref("timeofdead",0,"autoresurrection");
	break;

	case "newday-runonce":
	     //current date and time in seconds
	     $currenttime = time();
	     //How many days a player must be dead until autom. resurrection
	     $deadtime_nodks = (int)get_module_setting("deadtime_nodks", "autoresurrection");
	     $deadtime_dks = (int)get_module_setting("deadtime_dks", "autoresurrection");
	     //The ids of the players to bring back
	     $revive = array();
	     //Fetch all players who are dead at the moment
	     $result = db_query("SELECT acctid,dragonkills FROM ".db_prefix("accounts")." WHERE alive=0");
	     foreach($result as $row){
		   //We have different setting for people with DKs and people without DKs
		   if((int)$row['dragonkills']>0)
		      $deadtime = $deadtime_dks;
		   else
                      $deadtime = $deadtime_nodks;

		   //Fetch time of dead for each player.
		   $timeofdead = (int)get_module_pref("timeofdead","autoresurrection",(int)$row['acctid']);

		   //If current date&time - date&time of dead >= autom. res. days
		   if((int)(((($currenttime-$timeofdead)/60)/60)/24)>=$deadtime){
		      //Add player to the list
		      $revive[] = (int)$row['acctid'];
		      //Zero player's time of dead and deadflag
		      set_module_pref("timeofdead",0,"autoresurrection",(int)$row['acctid']);
		      set_module_pref("deadflag",0,"autoresurrection",(int)$row['acctid']);
		      //debuglog("resurrected automatically",$row['acctid']);
		   }//end if

	     }//end foreach

	     //If one of more players resurrected
	     if(count($revive)>0){
		//Run the query, in lots so a long list stays small
		foreach(array_chunk($revive, 200) as $part){
		   db_query("UPDATE ".db_prefix("accounts")." SET alive=1 WHERE acctid IN (".implode(",", array_fill(0, count($part), "?")).")", true, $part);
		}
		//Add information about new targets into daily news
		addnews("Some of us are once again back in the book of the living.");
	     }

	break;

	}

	return $args;
}
