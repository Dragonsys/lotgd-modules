<?php
function riversword_getmoduleinfo(){
	$info = array(
	"name"=>"River Sword",
	"author"=>"`4Kara Abbott",
	"version"=>"1.0",
	"category"=>"Forest Specials",
	"description"=>"Find a Sword in the River after DK",
	"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1389",
	"settings"=>array(
	"RiverSword Settings,title",
	"minimum"=>"Minimum dragonkills to find a sword?,int|1",
	"Dragons killed today effects the chance of this event occuring,note",
	"today"=>"Number of dragons killed today,viewonly",
	"chance"=>"chance of this special happening,range,0,100|25",
	"maximum"=>"Maximum Level able to find a sword?,int|7",
	"The amount entered will adjust their current weapon up or down by this amount ie current weapon value 15 adjust 3 will make the River Sword 12 or 18 randomly,note",
	"value"=>"Adjust current weapon by?,int|3",
	),
	"prefs"=>array(
	"RiverSword Preferences,title",
	"seen"=>"Seen this special today?,bool|",
	),
	);
	return $info;
}
function riversword_chance(){
	global $session;
	$chance = get_module_setting("chance","riversword");
	if (get_module_pref('seen','riversword',$session['user']['acctid'])==1) return 0;
	if (get_module_setting('maximum','riversword')<$u['level']) return 0;
	if (get_module_setting('minimum','riversword')<$u['dragonkills']) return 0;
	if (get_module_setting('today','riversword')==0) return 0;
  else return $chance;
}
function riversword_install(){
	module_addeventhook("forest","require_once(\"modules/riversword.php\"); return riversword_chance();");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("dragonkilltext");
	return true;
}
function riversword_uninstall(){
	return true;
}
function riversword_dohook($hookname,$args){
	switch ($hookname){
		case "newday":
			clear_module_pref("seen");
		break;
		case "newday-runonce":
			$sql = "UPDATE ".db_prefix("module_settings")." SET value=0 WHERE modulename = 'riversword' AND setting='today'";
			$res = db_query($sql);
		break;
		case "dragonkilltext":
			set_module_setting("today",(get_module_setting("today","riversword")+1),"riversword");
	}
	return $args;
}
function riversword_runevent(){
	global $session;
	$op=httpget('op');
	page_header("The River");
	$session['user']['specialinc']="module:riversword";
	if ($op=="" || $op=="search"){
		output("Wandering past the river looking for some dangerous creature to kill, something glints beneath its surface.  Stopping to take a closer look you peer into the riverbed.");
		output_notl("`n`n");
		output("It looks like a sword!!");
		output_notl("`n`n");
		output("It's a long way down though, maybe, just maybe, if you use your current weapon, it should reach and you can drag this one to shore.  Then you'll have TWO weapons to pick from.");
		addnav("Try to Reach the Weapon","runmodule.php?module=riversword&op=reach");
		addnav("Return to the Forest","forest.php");
		set_module_pref("seen",1);
	}
	$session['user']['specialinc']="";
	page_footer();
}
function riversword_run(){
	global $session;
	$op=httpget('op');
	$u=&$session['user'];
	$adjust=get_module_setting("value");
	page_header("The River");
	if ($op=="reach"){
		output("Drawing your sword you lean over and ever so carefully try to reach the sword you can see below the surface.");
		switch(e_rand(1,3)){
			case 1:
			output("Suddenly you sneeze and drop your weapon.  Watching it hit the bottom you know there's no way you can reach it now, you can't swim.");
			output_notl("`n`n");
			output("You kick a nearby rock which brings tears to your eyes and a shattering pain through your foot.  Maybe you broke something");
			$hp=$u['hitpoints']*0.5;
			$u['hitpoints']-=$hp;
			$u['weapon']="fists";
			$u['weapondmg']=0;
			$u['weaponvalue']=0;
			addnews("%s `2was too greedy for their own good in the forest",$u['name']);
			case 2:
			case 3:
			output("Slowly you drag the new sword closer to the edge of the river, it's within reach....");
			output_notl("`n`n");
			output("Placing your current weapon carefully beside you, you reach down and grab the sword.  Ecstatically you jump and dance around having secured this new prize, when in the excitement, you accidentally kick your current weapon.");
			output_notl("`n`n");
			output("With a look of horror, you watch your (now old) weapon slide beneath the surface, falling to your belly, you frantically grasp at it.  Only to find your hand being slapped ferociously by a water sprite.  Apparently you just stole their treasure and they're not happy with you.");
			output_notl("`n`n");
			output("You console yourself with having a new weapon anyway and decide to take a look at it.  It appears to be alright, a little rusty in places, but you're sure you can fix that");
			output_notl("`n`n");
			output("Pulling out your whetstone, you start to work on the blade.");
			$rand=e_rand(1,2);
			if ($rand==1){
				output("  Unfortunately some parts of the blade are a little too rusty and a piece chips off");
				$u['weapon']="Rusty River Sword`0";
				$u['weapondmg']-=$adjust;
				if ($u['weapondmg']<0){
					$u['weapondmg']=0;
				}
			}else{
				output(" You manage to clean the blade up and its a pretty good weapon.  Better than your other one");
				$u['weapon']="River Sword`0";
				$u['weapondmg']+=$adjust;
			}
			output("Hefting your new Sword you head back to the forest");
			addnews("%s `2has found a new sword in the forest",$u['name']);
			set_module_setting("today",get_module_setting("today","riversword")-1,"riversword");
			break;
		}
		addnav("Return to the Forest","forest.php");
		$u['specialinc']="";
	}
	page_footer();
}
?>