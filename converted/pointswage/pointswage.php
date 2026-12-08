<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Points Wage
File:   pointswage.php
Author: Red Yates aka Deimos
Date:   03/10/2005

Requested by the jcp:
A module to give staff a wage of donator points.
*/

function pointswage_getmoduleinfo(){
	$info = array(
		"name"=>"Points Wage",
		"version"=>"2.0.1",
		"author"=>"Red Yates<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pointswage/pointswage.zip",
		"settings"=>array(
			"Points Wage Settings,title",
			"period"=>"How many game days between each payday,int|28",
			"day"=>"Day in period,int|0",
		),
		"prefs"=>array(
			"Points Wage Preferences,title",
			"wage"=>"Donation Points Wage,int|0",
			"reason"=>"Reason For Wage|wages"
		),
	);
	return $info;
}

function pointswage_install(){
	module_addhook("newday-runonce");
	module_addhook("validateprefs");
	module_addhook("validatesettings");
	return true;
}

function pointswage_uninstall(){
	return true;
}

function pointswage_dohook($hookname, $args){
	global $session;
	switch ($hookname){
	case "newday-runonce":
		require_once("lib/systemmail.php");
		$day=(int)get_module_setting("day");
		$day++;
		if ($day<(int)get_module_setting("period")){
			set_module_setting("day",$day);
		}else{
			set_module_setting("day",0);
			$sql="SELECT userid, value FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND setting=? AND value <> 0";
			$result=db_query($sql, true, ["pointswage", "wage"]);
			$count=db_num_rows($result);
			for ($i=0; $i<$count; $i++){
				$row=db_fetch_assoc($result);
				$acctid=(int)$row['userid'];
				$wage=(int)$row['value'];
				$sql="UPDATE ".db_prefix("accounts")." SET donation=GREATEST(0, CAST(donation AS SIGNED) + ?) WHERE acctid=?";
				db_query($sql, true, [$wage, $acctid]);
				$reason=(string)get_module_pref("reason", false, $acctid);
				systemmail($acctid,"`QDonation Points Added`0","`QYou have received `^$wage`Q donation points for $reason.`0");
			}
		}
		break;
	case "validateprefs":
	case "validatesettings":
		if (!(((int)($session['user']['superuser'] ?? 0)) & SU_EDIT_DONATIONS)) {
			$args['validation_error']="You do not have Donation Editor access.";
		}
		break;
	}
	return $args;
}

function pointswage_run(){
}
