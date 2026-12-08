<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Module Name:  losebankgold.php
Category:  Forest Specials
Worktitle:  Lose Bank Gold
Author:  DaveS
Date: April 13, 2006

Description:
Inspired by the core and Arune's Lose Gold/Lose Gems modules, this module has players lose
their bank gold through an event in the forest.

*/
function losebankgold_getmoduleinfo(){
	$info = array(
		"name"=>"Lose Bank Gold",
		"version"=>"4.0.1",
		"author"=>"DaveS<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/losebankgold/losebankgold.zip",
		"settings"=>array(
			"losegold"=>"Lose Percentage OR Amount of gold:,enum,0,Percentage,1,Amount|Percentage",
			"percentage"=>"Percentage of gold to lose:,range,0,100,1|5",
			"numberlow"=>"Amount of gold to lose minimum:,int|100",
			"numberhigh"=>"Amount of gold to lose maximum:,int|1000",
			"inform"=>"Inform player of loss by YoM or In Event?,enum,0,YoM,1,In Event|YoM",
		),
	);
	return $info;
}

function losebankgold_install(){
	module_addeventhook("forest", "return 100;");
	return true;
}

function losebankgold_uninstall(){
	return true;
}

function losebankgold_dohook($hookname,$args){
	return $args;
}

function losebankgold_runevent($type){
	global $session;
	$decrease=get_module_setting("number");
	if ((int)get_module_setting("losegold")==0) $decrease=(int)round((int)$session['user']['goldinbank']*(int)get_module_setting("percentage")/100);
	else{
		$decrease=(int)e_rand((int)get_module_setting("numberlow"),(int)get_module_setting("numberhigh"));
		if ($decrease > $session['user']['goldinbank']) $decrease=$session['user']['goldinbank'];
	}
	output("`@You're hit on the head from behind and lose conciousness!`n`n `^Luckily you don't suffer any injuries!`\$");
	if ($decrease<0) $decrease=0;
	$session['user']['goldinbank']-=$decrease;
	if ($decrease>0){
		debuglog("lost $decrease gold in bank in the forest");
		if ((int)get_module_setting("inform")==0){
			output("`n`nHowever, you have a very bad feeling about this... Maybe you should check your mail.`0");
			require_once("lib/systemmail.php");
			$id = $session['user']['acctid'];
			$name = $session['user']['name'];	
			$subj = sprintf("`^Bank Notice");
			if ($decrease==$session['user']['goldinbank']) $body = sprintf("`^Dear %s`^,`n`nWe are sorry to inform you that someone appeared at the bank wearing a mask with your appearance.  They were able to withdraw `bALL YOUR GOLD`b and escape!  We apologize, but since we don't want to take responsibility for it, we aren't going to.  Too bad for you!`n`nSincerely,`n`nBank Management",$name);
			else $body = sprintf("`^Dear %s`^,`n`nWe are sorry to inform you that someone appeared at the bank wearing a mask with your appearance.  They were able to withdraw `b%s gold`b and escape.  We apologize, but since we don't want to take responsibility for it, we aren't going to.  Too bad for you!`n`nSincerely,`n`nBank Management",$name,$decrease);
			systemmail($id,$subj,$body);
		}else{
			output("`n`nUnfortunately, a bank representative comes to you to inform you that someone appeared at the bank wearing a mask with your appearance.  The person was able to withdraw");
			if ($decrease==$session['user']['goldinbank']) output("`^ALL YOUR GOLD`\$ and escape!");
			else output("`^%s gold`\$ and escape.",$decrease);
			output("`n`nHe apologizes but states there is nothing the bank can do.`0");
		}
	}
}

function losebankgold_run(){
}
