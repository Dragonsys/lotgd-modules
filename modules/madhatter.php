<?php
/*
History Log:
 v1.0:
 o Stable
 v1.1:
 o REINSTALL IMMEDIATELY!!!
*/
function madhatter_getmoduleinfo(){
	$info = array(
		"name"=>"The Mad Hatter",
		"version"=>"1.1",
		"author"=>"`@CortalUX",
		"category"=>"Forest Specials",
		"vertxtloc"=>"http://dragonprime.net/users/CortalUX/",
		"download"=>"http://dragonprime.net/users/CortalUX/madhatter.zip",
		"settings"=>array(
			"Mad Hatter - Settings,title",
			"cost"=>"How much gold should it cost at the least for this hatter to increase your hat?,int|1900",
			"fail"=>"Chance for the hat to 'fail'?,range,1,100,1|20",
		),
		"prefs"=>array(
			"Mad Hatter - Preferences,title",
			"hatter"=>"Seen the mad hatter?,bool|0",
		),
	);
	return $info;
}

function madhatter_chance() {
	global $session;
	if (get_module_pref('hatter','madhatter',$session['user']['acctid'])==1) return 0;
	return 100;
}

function madhatter_install(){
	module_addeventhook("forest","require_once(\"modules/madhatter.php\"); return madhatter_chance();");
	module_addhook("newday");
	return true;
}

function madhatter_uninstall(){
	return true;
}

function madhatter_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
			set_module_pref("hatter",0);
		break;
	}
	return $args;
}

function madhatter_runevent($type) {
	global $session;
	$session['user']['specialinc']="module:madhatter";
	$op = httpget('op');
	if ($op=='') {
		set_module_pref("hatter",1);
		output("`7Stumbling around the forest, you hear a kind of manic giggling...`n");
		output("Looking around, you see a strange little dwarf all dressed in green... with a gigantic hat!`n");
		output("As you slowly edge away, he notices you and begins to talk..`n`3\"`&I'm much better than Deimos! He is to me as a flea! Give me yer gold, because this is getting pretty old, and I see that you don't trust me!`3\"");
		addnav("Edge away again..","forest.php?op=edge");
		if (is_module_active('haberdasher')) {
			addnav(array("Buy a hat..",get_module_setting('percent')),"forest.php?op=hatbuy");
		}
		addnav("Attack!","forest.php?op=attack");
	} elseif ($op=='edge') {
		madhatter_edge();
	} elseif ($op=='hatbuy') {
		madhatter_hatbuy();
	} elseif ($op=='attack'||$op=="fight"||$op=="run") {
		madhatter_battle();
	}
}

function madhatter_edge() {
	global $session;
	output("`6Thinking the madhatter to be a psycho, you slowly edge away..`n");
	$num = e_rand(1,10);
	switch ($num) {
		case "1":
		case "2":
		case "3":
		case "4":
			switch (e_rand(1,3)) {
				case "1":
					$session['user']['gold']=0;
					$session['user']['gems']++;
					output("`@He notices you ignoring him, and hits you over the head... everything turns dark..");
					output("`nWaking up, all your gold is gone, and you have a hard stone, pressing against you in your shoe...");
					output("`nLooking in your shoe, it's a Gem!");
					debuglog("gained a Gem and lost all gold when they attempted to edge away from the mad hatter",false,false,"madhatter",0);
				break;
				case "2":
					$session['user']['gold']=100;
					$session['user']['gems']++;
					output("`@He notices you ignoring him, and drops a hundred gold in his rush to hit you over the head... everything turns dark..");
					output("`nWaking up, all your gold is gone except that hundred gold, and you have a hard stone, pressing against you in your shoe...");
					output("`nLooking in your shoe, it's a Gem!");
					debuglog("gained a Gem and lost all gold except 100 when they attempted to edge away from the mad hatter",false,false,"madhatter",0);
				break;
				case "3":
					$session['user']['gold']=0;
					$session['user']['gems']=0;
					output("`@He notices you ignoring him, and hits you over the head... everything turns dark..");
					output("`nWaking up, everything is gone...");
					debuglog("lost all gold and gems when they attempted to edge away from the mad hatter",false,false,"madhatter",0);
				break;
			}
			$session['user']['specialinc']="";
		break;
		case "5":
		case "6":
		case "7":
			output("`@The mad hatter notices you walking away, and attacks!");
			httpset('op', 'attack',true);
			madhatter_battle();
		break;
		case "8":
		case "9":
		case "10":
			output("`@He notices you ignoring him, and rushes to whack you.. flying off, you land in a river..");
			output("Harming yourself, you stamp on a shiny stone while getting out.. `%It's a Gem!");
			$session['user']['gems']++;
			$session['user']['hitpoints']=5;
			debuglog("lost all hitpoints except 5 when they attempted to edge away from the mad hatter. The user then gained a gem",false,false,"madhatter",1);
		break;
	}
}

function madhatter_hatbuy() {
	global $session;
	$op = httpget('op');
	$num = e_rand(1,100);
	$chance = get_module_setting('fail');
	if ($session['user']['gold']<get_module_setting('cost')) {
		output("`@The Mad Hatter`3 shrieks, \"`&THAT ISN'T ENOUGH GOLD FOR A HATTY HAT HAT!!`3\"`n");
		httpset('op', 'attack',true);
		madhatter_battle();
	} else {
		if ($num<=$chance) {
			output("`@The Mad Hatter`3 attempts to increase your hat size... and fails!`nNot wanting to anger him, you comment that it's very nice..");
			$losepercent=5;
			$hatgold=get_module_pref("hatgold",'haberdasher');
			if (($losepercent > 0) && ($hatgold > 0)){
				$losepercent/=100;
				$loseamount=floor($hatgold*$losepercent);
				$hatgold-=$loseamount;
				if ($hatgold <= get_module_setting("lowesthat",'haberdasher')) {
					output("`n`nOnce you are far enough away from the Mad Hatter, you remove your hat.. it's rubbish!");
					$hatgold = 0;
				}else{
					output("`n`nOnce you are far enough away from the Mad Hatter, you look at your hat.. it's not too bad...");
				}
				set_module_pref("hatgold",$hatgold,'haberdasher');
			}
		} else {
			output("`@The Mad Hatter`3 attempts to increase your hat size... and succeeds!`nGrinning, you comment that it's very nice..");
			$gold=get_module_pref("hatgold","haberdasher")+$session['user']['gold'];
			$base=get_module_setting("sizebase","haberdasher");
			$start=get_module_setting("lowesthat","haberdasher");
			if ($gold < $start) {
				$hatsize=0;
			} else {
				$hatsize = floor((log($gold)-log($start))/log($base))+1;
			}
			if ($hatsize == 0) {
				set_module_pref("hatgold",0,"haberdasher");
			}
			set_module_pref("hatsize",$hatsize,"haberdasher");
			output("`n`nOnce you are far enough away from the Mad Hatter, you look at your hat.. it's not too bad...");
		}
		$session['user']['gold']=0;
	}
}

function madhatter_battle() {
	$op = httpget("op");
	global $session;
	if ($op=="attack"){
		$dkb = round($session['user']['dragonkills']*.1);
		$level = $session['user']['level']-1;
		if ($level<=0) $level=1;
		$badguy = array(
			"creaturename"=>"`@Mad Hatter`0",
			"creaturelevel"=>$level,
			"creatureweapon"=>"`^G`@i`^g`@a`^n`@t`^i`@c `^H`@a`^t",
			"creatureattack"=>$session['user']['attack'],
			"creaturedefense"=>$session['user']['defense'],
			"creaturehealth"=>round($session['user']['maxhitpoints']*0.75,0),
			"diddamage"=>0,
			"type"=>"madhatter");
		$session['user']['badguy']=createstring($badguy);
		$op="fight";
		httpset('op', "fight");
	}
	if ($op=="run"){
		output("`@The Mad Hatter hurls himself at you! No chance to run!");
		$op="fight";
		httpset('op', "fight");
	}
	if ($op=="fight"){
		$battle=true;
	}
	if ($battle){
		include("battle.php");
		if ($victory){
			output("`n`6The Mad Hatter lies slain... you'll stick to Deimos next time!`n");
			if ($session['user']['hitpoints'] <	$session['user']['maxhitpoints']) $session['user']['hitpoints']=$session['user']['maxhitpoints'];
			$badguy=array();
			$session['user']['badguy']="";
			addnews("`%%s`@ slew the `7Mad Hatter`@, and found a pile of gold in his hat!",$session['user']['name']);
			$session['user']['specialinc']="";
			$session['user']['specialmisc']="";
			$gold = e_rand(1500,3000);
			output("`n`@Liking his hat, you pick it up and some gold falls out!!`n`^You gain `&%s`^ gold!",$gold);
			output("While walking to the village, you see some mushrooms.... they taste great, and you feel healthy.");
			debuglog("gained gold when they slew the mad hatter",false,false,"madhatter",$gold);
			$session['user']['gold']+=$gold;
		}elseif ($defeat){
			require_once("lib/taunt.php");
			$taunt = select_taunt_array();
			addnews("`%%s`@ attempted to slay the `7Mad Hatter`@ evil Squirrels, but was slain by a `%Gigantic Hat`@!`n%s",$session['user']['name'],$taunt);
			$session['user']['specialinc']="";
			$session['user']['specialmisc']="";
			addnav("Daily news","news.php");
			$session['user']['alive']=false;
			debuglog("lost gold when they were slain by the mad hatter",false,false,"madhatter",-$session['user']['gold']);
			$session['user']['gold']=0;
			$session['user']['hitpoints']=0;
			$session['user']['experience']=round($session['user']['experience']*.9,0);
			$session['user']['badguy']="";
			output("`b`&You have been slain by `%%s`&!!!`n",$badguy['creaturename']);
			output("`4All gold on hand has been lost!`n");
			output("`410% of experience has been lost!`b`n");
			output("You may begin fighting again tomorrow.");
			$badguy=array();
		}else{
			fightnav(true,true);
		}
	}
}

function madhatter_run(){
}
?>