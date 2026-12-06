<?php
function reindeer_getmoduleinfo(){
	$info = array(
		"name" => "Lost Reindeer",
		"author" => "`b`&Ka`6laza`&ar`b ",
		"version" => "1.0",
		"Download" => "http://dragonprime.net/index.php?module=Downloads;catd=11",
		"category" => "Village",
		"description" => "Hunt for Santas lost Reindeer",
		"settings"=>array(
			"Reindeer Settings,title",
			"gold"=>"How much gold per reindeer?,int|50",
			"finish"=>"How much gold when find all?,int|100",
			"who"=>"ID of player which reindeer will appear in,int|1",
			),
		"prefs" => array(
			"number" => "How many have they found?, int|",
			"seen"=>"Seen today?,bool|0",
			),
		);
	return $info;
}
function reindeer_install(){
	module_addhook("footer-gardens");
	module_addhook_priority("biostat",1);
	module_addhook("dragonkilltext");
	module_addhook("footer-armor");
	module_addhook("potion");
	module_addhook("footer-hof");
	module_addhook("lodge");
	module_addhook("footer-prefs");
	module_addeventhook("forest","require_once(\"modules/reindeer.php\"); return reindeer_chance();");
	module_addhook("newday");
	module_addhook("village");
	return true;
}
function reindeer_uninstall(){
	return true;
}
function reindeer_chance(){
	global $session;
	$u=&$session['user'];
    if (get_module_pref('number','reindeer',$u['acctid'])<>9 || get_module_pref('seen','reindeer',$u['acctid'])==1) return 0;
    else return 50;
}
function reindeer_dohook($hookname,$args){
	global $session;
	$u=&$session['user'];
	$n=get_module_pref("number");
	$s=get_module_pref("seen");
	$g=get_module_setting("gold");
	switch ($hookname){
		case "footer-gardens":
			if ($n==1 && $s==0){
				output_notl("`n`n");
				output("`4You have found Dasher, Congratulations!!!");
				output_notl("`n`n");
				set_module_pref("number",2);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Dasher!!!",$u['name']);
			}
			break;
		case "biostat":
			$char = httpget('char');
			$sql = "SELECT acctid FROM ".db_prefix("accounts")." WHERE login='$char'";
			$res = db_query($sql);
			$row = db_fetch_assoc($res);
			$id = $row['acctid'];
			$who=get_module_setting("who");
			if ($id==$who && $n==2 && $s==0){
				output_notl("`n`n");
				output("`^You have found Dancer, Congratulations!!!");
				output_notl("`n`n");
				set_module_pref("number",3);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Dancer!!!",$u['name']);
			}
			if ((get_module_pref("number","reindeer",$id))==10){
				output("%s `^has found all Santas Reindeer",$u['name']);
				output_notl("`n");
			}
			break;
		case "dragonkilltext":
			if ($n==3 && $s==0){
				output_notl("`n`n");
				output("`^You have found Prancer, Congratulations!!!");
				output_notl("`n`n");
				set_module_pref("number",4);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Prancer!!!",$u['name']);
			}
			break;
		case "footer-armor":
			if ($n==4 && $s==0){
				output_notl("`n`n");
				output_notl("`n`n");
				output("`^You have found Vixen, Congratulations!!!");
				output_notl("`n`n");
				output_notl("`n`n");
				set_module_pref("number",5);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Vixen!!!",$u['name']);
			}
			break;
		case "potion":
			if ($n==5 && $s==0){
				output_notl("`n`n");
				output("`^You have found Comet, Congratulations!!!");
				output_notl("`n`n");
				set_module_pref("number",6);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Comet!!!",$u['name']);
			}
			break;
		case "footer-hof":
			if ($n==6 && $s==0){
				output_notl("`n`n");
				output("`^You have found Cupid, Congratulations!!!");
				output_notl("`n`n");
				set_module_pref("number",7);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Cupid!!!",$u['name']);
			}
			break;
		case "lodge":
			if ($n==7 && $s==0){
				output_notl("`n`n");
				output("`^You have found Donner, Congratulations!!!");
				output_notl("`n`n");
				set_module_pref("number",8);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Donner!!!",$u['name']);
			}
			break;
		case "footer-prefs":
			if ($n==8 && $s==0){
				output_notl("`n`n");
				output("`^You have found Blitzen, Congratulations!!!");
				output_notl("`n`n");
				output_notl("`n`n");
				output("Only One Reindeer to go");
				set_module_pref("number",9);
				set_module_pref("seen",1);
				$u['gold']+=$g;
				addnews("%s`^ has found Blitzen!!!",$u['name']);
			}
			break;
		case "village":
			addnav($args['gatenav']);
			addnav("`&S`4a`&n`4t`&a","runmodule.php?module=reindeer&op=santa");
			break;
		case "newday":
			if ($s==1){
				set_module_pref("seen",0);
			}
			break;
	}
	return $args;
}
function reindeer_runevent(){
	global $session;
	$u=&$session['user'];
	$n=get_module_pref("number");
	$s=get_module_pref("seen");
	$g=get_module_setting("gold");
	$u['specialinc']="module:reindeer";
	page_header("Santas Reindeer");
	$op=httpget('op');
	if ($op==""||$op=="search"){
		output("Stumbling through the forest, you see something glowing a faint red light in the distance.  Following the light, you find Rudolph!!");
		output_notl("`n`n");
		output("`^Congratulations!!!");
		output_notl("`n`n");
		output("You've finally found all of Santas reindeer.`0 Perhaps another visit to Santa is in order?");
		set_module_pref("number",10);
		$u['gold']+=$g;
		addnav("Forest","forest.php");
		$u['specialinc']="";
	}
	page_footer();
}
function reindeer_run(){
	global $session;
	$u=&$session['user'];
	page_header("Santa");
	$n=get_module_pref("number");
	$g=get_module_setting("gold");
	$f=get_module_setting("finish");
	$op=httpget('op');
	if ($op=="santa"){
		if ($n==0){
			output("Entering a door, you see a jolly figure in a red suit... Wait a moment, he's not that jolly!!");
			output_notl("`n`n");
			output("Wondering whats the matter, you ask.. and promptly get told, about how all his reindeer have disappeared, he has no idea where they've gone, but if you'll help get them back he'll give you %s gold per reindeer, plus a bonus of %s at the end",$g,$f);
			output_notl("`n`n");
			output("Not having to think too hard about it, you agree to help find the reindeer, knowing it won't be easy");
			set_module_pref("number",1);
		}elseif ($n==10){
			output("Santa looks very jolly now.  Congratulations you've found ALL his reindeer for him, now the presents will definately get delivered this year");
			output_notl("`n`n");
			output("You also notice your pockets feel a little heavier, and realise Santa gave you the bonus he promised");
			$u['gold']+=$f;
			set_module_pref("number",11);
			addnews("%s has found all of The Missing Reindeer",$u['name']);
		}elseif($n==11){
			output("You already found all the reindeer");
		}else{
			$n=$n-1;
			output("You've found %s Reindeer",$n);
		}
		villagenav();
	}
	page_footer();
}
?>