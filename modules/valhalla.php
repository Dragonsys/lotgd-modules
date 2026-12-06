<?php
/*
Vallhalla mod - part of the Valhalla mod by Sixf00t4 and Niksolo
made for http://sixf00t4.com/dragon2
*/
function valhalla_getmoduleinfo(){
	$info = array(
		"name"=>"valhalla",
		"author"=>"<a href='http://www.sixf00t4.com' target=_new>Sixf00t4</a>",
		"version"=>"20050909b",
		"category"=>"Underworld",
		"download"=>"http://dragonprime.net/users/sixf00t4/valhalla.zip",
		"description"=>"Good people go to Valhalla instead of the shades.",
		"vertxtloc"=>"http://dragonprime.net/users/sixf00t4/",
        "settings"=>array(
			"Valhalla - Settings,title",
			"howgood"=>"how many good points needed to go to Valhalla?,int|66",
			"useez"=>"Use EZ creatures2 format?,bool|0",
		),
		"requires"=>array(
			"alignment"=>"1.0|By Lonnyl, available on DragonPrime",
		),
		"prefs-creatures"=>array(
			"valhalla"=>"Does this Creature exist in Valhalla,bool|0",
		),
	);
	return $info;
}

function valhalla_install(){
	module_addhook("footer-news");
	module_addhook("footer-shades");
	module_addhook("footer-graveyard");
	module_addhook("footer-list");
	module_addhook("charstats");
	return true;
}

function valhalla_uninstall(){
	return true;
}
                
function valhalla_dohook($hookname, $args){
	require_once("modules/alignment/func.php");
	global $session;
	$howgood=get_module_setting("howgood");
	switch($hookname){
		case "footer-news":
			$variable = 0;
			if (is_module_active('alignment')) $variable = get_align();
			if ($variable >= $howgood && $session['user']['alive']==0 && $session['user']['race'] != 'Vampire'){
				blocknav("graveyard.php");
				blocknav("shades.php");
				if($session['user']['sex'] == 1) addnav("`!`bYou're dead, Jane!`b`0");
				else addnav("`!`bYou're dead, Jim!`b`0");
				addnav("Ascend to Valhalla","runmodule.php?module=valhalla&location=valhalla");
			}
		break;
		case "footer-shades":
			$variable = 0;
			if (is_module_active('alignment')) $variable = get_align();
			if ($variable >= $howgood && $session['user']['race'] != 'Vampire') redirect("runmodule.php?module=valhalla&location=valhalla");
		break;
		case "charstats":
			$u = $session['user'];
		break;
		case "footer-graveyard":
			$variable = 0;
			if (is_module_active('alignment')) $variable = get_align();
			if ($variable >= $howgood) redirect("runmodule.php?module=valhalla&location=ancienthall");
		break;
		case "footer-list":
			$variable = 0;
			if (is_module_active('alignment')) $variable = get_align();
			if ($variable >= $howgood && $session['user']['alive']==0){
				blocknav("graveyard.php");
				addnav("Return to Valhalla","runmodule.php?module=valhalla&location=valhalla");
			}
		break;
	}
	return $args;
}

function valhalla_run(){
	global $session;
	$location = httpget('location');

if ($location=="" || $location=="ancienthall") {
require_once("common.php");
require_once("lib/systemmail.php");
require_once("lib/http.php");
require_once("lib/buffs.php");
require_once("lib/taunt.php");
require_once("lib/events.php");

if ($session['user']['alive']) {
	redirect("village.php");
}

tlschema("ancienthall");

checkday();

page_header("The Ancient Hall");
$skipancienthalltext = handle_event("Ancient Hall");

strip_all_buffs();
$max = $session['user']['level'] * 5 + 50;
$favortoheal = round(10 * ($max-$session['user']['soulpoints'])/$max);

$op = httpget('op');
if ($op=="search"){
	if ($session['user']['gravefights']<=0){
		output("`\$`bYou can boister no more.`b`0");
		$op="";
		httpset('op', "");
	}else{
		if (module_events("ancienthall", getsetting("gravechance", 0)) != 0) {
			if (!checknavs()) {
				// If we're going back to the ancienthall, make sure to reset
				// the special and the specialmisc
				$session['user']['specialinc'] = "";
				$session['user']['specialmisc'] = "";
				$skipancienthalltext=true;
				$op = "";
				httpset("op", "");
			} else {
				page_footer();
			}
		} else {
			$session['user']['gravefights']--;
  			$battle=true;
if(get_module_setting("useez")>0){ 

$sql = "Select * From ".db_prefix("creatures2")." WHERE creaturelocation='valhalla' ORDER BY rand(".e_rand().") LIMIT 1";

}else{

$sql = "SELECT * FROM ".db_prefix("creatures")." INNER JOIN ".db_prefix("module_objprefs")." ON objid=creatureid WHERE modulename='valhalla' AND objtype='creatures' AND setting='valhalla' AND value='1' ORDER BY rand(".e_rand().") LIMIT 1";

}


$creature = db_query($sql);
  			$badguy = db_fetch_assoc($creature);
			$level = $session['user']['level'];
			$shift = 0;
			if ($level < 5) $shift = -1;
			$badguy['creatureattack'] = 9 + $shift + (int)(($level-1) * 1.5);
			// Make ancienthall creatures easier.
			$badguy['creaturedefense'] = (int)((9 + $shift + (($level-1) * 1.5)));
			$badguy['creaturedefense'] *= .7;
			$badguy['creaturehealth'] = $level * 5 + 50;
			$badguy['creatureexp'] = e_rand(10 + round($level/3),20 + round($level/3));
			$badguy['creaturelevel'] = $level;
			$badguy['type'] = 'ancienthall';
			$session['user']['badguy']=createstring($badguy);
		}
	}
}
if ($op == "fight" || $op == "run"){
	if ($op=="run"){
		if (e_rand(0,2)==1) {
			output("`\$Odin`) can't believe you are backing out.`n`n");
			$favor = 5 + e_rand(0, $session['user']['level']);
			if ($favor > $session['user']['deathpower'])
				$favor = $session['user']['deathpower'];
			if ($favor > 0) {
				output("`)You have `\$LOST `^%s`) favor with `\$Odin`).",$favor);
				$session['user']['deathpower']-=$favor;
			}
			tlschema("nav");
			addnav("G?Return to the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall");
			tlschema();
		} else {
			output("`)As you try to bow out, you are summoned back to the conversation!`n`n");
			$battle=true;
		}
	} else {
		$battle = true;
	}
}

if ($battle){
	//make some adjustments to the user to put them on mostly even ground
	//with the undead guy.
	$originalhitpoints = $session['user']['hitpoints'];
	$session['user']['hitpoints'] = $session['user']['soulpoints'];
	$originalattack = $session['user']['attack'];
	$originaldefense = $session['user']['defense'];
	$session['user']['attack'] =
		10 + round(($session['user']['level'] - 1) * 1.5);
	$session['user']['defense'] =
		10 + round(($session['user']['level'] - 1) * 1.5);

	include("battle.php");

	//reverse those adjustments, battle calculations are over.
	$session['user']['attack'] = $originalattack;
	$session['user']['defense'] = $originaldefense;
	$session['user']['soulpoints'] = $session['user']['hitpoints'];
	$session['user']['hitpoints'] = $originalhitpoints;
	if ($victory) {
		tlschema("battle");
		$msg = translate_inline($badguy['creaturelose']);
		tlschema();
		output_notl("`b`&%s`0`b`n", $msg);
		output("`b`\$You have out gloated %s!`0`b`n", $badguy['creaturename']);
		output("`#You receive `^%s`# favor with `\$Odin`#!`n`0", $badguy['creatureexp']);
		$session['user']['deathpower']+=$badguy['creatureexp'];
		$badguy=array();
		$op = 0;
		httpset('op', "");
		$skipancienthalltext=true;
	}else{
		if ($defeat){
			$taunt = select_taunt_array();
			addnews("`)%s`) has been embarrassed in Valhalla by %s`n%s",$session['user']['name'],$badguy['creaturename'],$taunt);
			output("`b`&You have been embarrassed by `%%s`&!!!`n", $badguy['creaturename']);
			output("You may not boast with any more souls today.");
			$session['user']['gravefights']=0;
			tlschema("nav");
			addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
			tlschema();
		}else{
			tlschema("fightnav");
			addnav("F?Explore the Heavens","runmodule.php?module=valhalla&location=ancienthall&op=fight");
			addnav("R?Flee","runmodule.php?module=valhalla&location=ancienthall&op=run");
			if (getsetting("autofight",0)) {
				addnav("Automatic Fighting");
				addnav("5?For 5 Rounds","runmodule.php?module=valhalla&location=ancienthall&op=fight&auto=five");
				addnav("1?For 10 Rounds","runmodule.php?module=valhalla&location=ancienthall&op=fight&auto=ten");
				if (getsetting("autofightfull", 0)) {
					addnav("U?Until End","runmodule.php?module=valhalla&location=ancienthall&op=fight&auto=full");
				}
			}
			tlschema();
		}
	}
}

if ($op==""){
	if (!$skipancienthalltext) {
		output("`)`c`bThe Ancient Halls`b`c");
		output("You wander through the Ancient Halls of brave vanquished warriors.  You see other noble spirits boistering their achievements when they were alive");
		output("Around you there are torches ablaze and wine a plenty.");
		output("A warrior spirit comes up to you and gives you wine.`n`n");
		output("In the center of the Ancient Hall is an ancient looking temple, pristine and glowing.");
		output("The roof is adorned with golden shingle and adorned with an eagle.");
		output("Above the door, etched in stone, you read `\$Odin, Lord of Valhalla`).");
		modulehook("ancienthall-desc");
	}
	modulehook("ancienthall");

	if ($session['user']['gravefights']) {
		addnav("Look for someone to exchange stories with","runmodule.php?module=valhalla&location=ancienthall&op=search");
	}
	addnav("Places");
	addnav("W?List Warriors","list.php");
	addnav("V?Return to Valhalla","runmodule.php?module=valhalla&location=valhalla");
	addnav("A?Enter the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall&op=enter");
	module_display_events("Ancient Hall", "runmodule.php?module=valhalla&location=ancienthall");
}elseif ($op=="enter"){
	output("`)`b`cThe Ancient Halls`c`b");
	output("You enter the Ancient Halls and find yourself in a warm, blazing marble chamber.");
	output("The air around you smells of wine and food aplenty.");
	output("At the end of the chamber you see Odin sitting on his throne.");
	output("A loud booming voice fills the room.  It is the words of the Lord of Valhalla, `\$Odin`) himself.`n`n");
	output("\"`7You have died honourably.  Yet you feel like you can do more alive.  There are those that overwhelm me with their braggin.  To prove your worth to me out brag these people and shut their mouths.  Should you gain enough of my favor, I will reward you.`)\"");

	addnav("Question `\$Odin`0 about the worth of your soul","runmodule.php?module=valhalla&location=ancienthall&op=question");
	addnav(array("Restore Your Soul (%s favor)", $favortoheal),"runmodule.php?module=valhalla&location=ancienthall&op=restore");
	addnav("Places");
	addnav("V?Land of Valhalla","runmodule.php?module=valhalla&location=valhalla");
	addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
	modulehook("Temple");
}elseif ($op=="restore"){
	output("`)`b`cThe Temple`c`b");
	if ($session['user']['soulpoints']<$max){
		if ($session['user']['deathpower']>=$favortoheal){
			output("`\$Odin`) wonders why you come to him for a breather, but as you have enough favor with him, he grants your request at the cost of `4%s`) favor.", $favortoheal);
			$session['user']['deathpower']-=$favortoheal;
			$session['user']['soulpoints']=$max;
		}else{
			output("`\$Odin`) is puzzled and is bored with you and request you leave the Temple, you must gain more favor with him before he will grant restoration.");
		}
	}else{
		output("`\$Odin`) sighs and mumbles something about, \"`7just 'cause they're braggarts, does that mean they don't have to think?`)\"`n`n");
		output("Perhaps you'd like to actually `ineed`i restoration before you ask for it.");
	}

	addnav("Question `\$Odin`0 about the worth of your soul","runmodule.php?module=valhalla&location=ancienthall&op=question");
	addnav("Places");
	addnav("V?Land of Valhalla","runmodule.php?module=valhalla&location=valhalla");
	addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
}elseif ($op=="resurrection"){
	output("`\$Odin waves his staff as he begins to command the very fabric of life with the help of his Valkyries.`n`n");
	// Note to translators.  The text spoken by Ramius here is backwards
	// English.  You might choose to maintain it in tact, or you might choose
	// to translate it to your language, and reverse the letters that way.  A
	// few words have been replaced with latin counterparts to make it a
	// little harder to identify that they are just backwards english.
	// tu shall have resurrection
	// rise from the dead o servant
	// power over death is mine
	// your life ego grant tu again
	// for ego know tu shall return to me again
	output("\"`)Noitcerruser evah llahs ut...`\$\"  The air begins to dash around you.`n`n");
	output("\"`)Tnavres o htaed eht morf esir.`\$\" Your soul begins to burn with the fury of a warriors heart.`n`n");
	output("\"`)Enim si htaed revo rewop`\$\" Gradually you begin to become aware that the fires are dimming and are replaced by the light that you last saw.`n`n");
	output("\"`)Niaga ut tnarg oge efil ruoy.`\$\" You begin to look around you, and you watch as body materializes slowly.`n`n");
	output("\"`)Niaga em ot nruter llahs ut wonk oge rof.`\$\" With a deep inhale you take your first breath with pride.");

	addnav("Continue","newday.php?resurrection=true");
}elseif ($op=="question"){
	if ($session['user']['deathpower']>=100) {
		output("`\$Odin`) speaks, \"`7You have impressed me indeed.  I shall grant you the ability to visit your foes in the mortal world.`)\"");
		addnav("Odin Favors");
		addnav("H?Haunt a foe (25 favor)","runmodule.php?module=valhalla&location=ancienthall&op=haunt");
		addnav("e?Resurrection (100 favor)","runmodule.php?module=valhalla&location=ancienthall&op=resurrection");
		addnav("Other");
	}elseif ($session['user']['deathpower'] >= 25){
		output("`\$Odin`) speaks, \"`7I am moderately impressed with your efforts.  A minor favor I now grant to you, but continue my work, and I may yet have more power to bestow.`)\"");
		addnav("Odin Favors");
		addnav("H?Haunt a foe (25 favor)","runmodule.php?module=valhalla&location=ancienthall&op=haunt");
		addnav("Other");
	}else{
		output("`\$Odin`) speaks, \"`7I am not yet impressed with your efforts.  Continue my work, and we may speak further.`)\"");
	}
	output("`n`nYou have `6%s`) favor with `\$Odin`).", $session['user']['deathpower']);
	addnav("Question `\$Odin`0 about the worth of your soul","runmodule.php?module=valhalla&location=ancienthall&op=question");
	addnav(array("Restore Your Soul (%s favor)",$favortoheal),"runmodule.php?module=valhalla&location=ancienthall&op=restore");

	addnav("Places");
	addnav("V?Land of Valhalla","runmodule.php?module=valhalla&location=valhalla");
	addnav("A?Return to the Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
	modulehook("Odinfavors");
}elseif ($op=="haunt"){
	output("`\$Odin`) is impressed with your actions, and grants you the power to haunt a foe.`n`n");
	$search = translate_inline("Search");
	rawoutput("<form action='runmodule.php?module=valhalla&location=ancienthall&op=haunt2' method='POST'>");
	addnav("","runmodule.php?module=valhalla&location=ancienthall&op=haunt2");
	output("Who would you like to haunt? ");
	rawoutput("<input name='name' id='name'>");
	rawoutput("<input type='submit' class='button' value='$search'>");
	rawoutput("</form>");
	rawoutput("<script language='JavaScript'>document.getElementById('name').focus()</script>");

	addnav("Places");
	addnav("V?Land of Valhalla","runmodule.php?module=valhalla&location=valhalla");
	addnav("A?The Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
	addnav("T?Return to the Temple","runmodule.php?module=valhalla&location=ancienthall&op=enter");
}elseif ($op=="haunt2"){
	$string="%";
	$name = httppost('name');
	for ($x=0;$x<strlen($name);$x++){
		$string .= substr($name,$x,1)."%";
	}
	$sql = "SELECT login,name,level FROM " . db_prefix("accounts") . " WHERE name LIKE '".addslashes($string)."' AND locked=0 ORDER BY level,login";
	$result = db_query($sql);
	if (db_num_rows($result)<=0){
		output("`\$Odin`) could find no one who matched the name you gave him.");
	}elseif(db_num_rows($result)>100){
		output("`\$Odin`) thinks you should narrow down the number of people you wish to haunt.");
		$search = translate_inline("Search");
		rawoutput("<form action='runmodule.php?module=valhalla&location=ancienthall&op=haunt2' method='POST'>");
		addnav("","runmodule.php?module=valhalla&location=ancienthall&op=haunt2");
		output("Who would you like to haunt? ");
		rawoutput("<input name='name' id='name'>");
		rawoutput("<input type='submit' class='button' value='$search'>");
		rawoutput("</form>");
		rawoutput("<script language='JavaScript'>document.getElementById('name').focus()</script>",true);
	}else{
		output("`\$Odin`) will allow you to try to haunt these people:`n");
		$name = translate_inline("Name");
		$lev = translate_inline("Level");
		rawoutput("<table cellpadding='3' cellspacing='0' border='0'>");
		rawoutput("<tr class='trhead'><td>$name</td><td>$lev</td></tr>");
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			rawoutput("<tr class='".($i%2?"trlight":"trdark")."'><td><a href='runmodule.php?module=valhalla&location=ancienthall&op=haunt3&name=".HTMLEntities($row['login'])."'>");
			output_notl("%s", $row['name']);
			rawoutput("</a></td><td>");
			output_notl("%s", $row['level']);
			rawoutput("</td></tr>",true);
			addnav("","runmodule.php?module=valhalla&location=ancienthall&op=haunt3&name=".HTMLEntities($row['login']));
		}
		rawoutput("</table>",true);
	}

	addnav("Question `\$Odin`0 about the worth of your soul","runmodule.php?module=valhalla&location=ancienthall&op=question");
	addnav(array("Restore Your Soul (%s favor)",$favortoheal),"runmodule.php?module=valhalla&location=ancienthall&op=restore");
	addnav("Places");
	addnav("V?Land of Valhalla","runmodule.php?module=valhalla&location=valhalla");
	addnav("A?The Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
	addnav("T?Return to the Temple","runmodule.php?module=valhalla&location=ancienthall&op=enter");
}elseif ($op=="haunt3"){
	output("`)`c`bThe Temple`b`c");
	$name = httpget('name');
	$sql = "SELECT name,level,hauntedby,acctid FROM " . db_prefix("accounts") . " WHERE login='$name'";
	$result = db_query($sql);
	if (db_num_rows($result)>0){
		$row = db_fetch_assoc($result);
		if ($row['hauntedby']!=""){
			output("That person has already been haunted, please select another target");
		}else{
			$session['user']['deathpower']-=25;
			$roll1 = e_rand(0,$row['level']);
			$roll2 = e_rand(0,$session['user']['level']);
			if ($roll2>$roll1){
				output("You have successfully haunted `7%s`)!", $row['name']);
				$sql = "UPDATE " . db_prefix("accounts") . " SET hauntedby='".addslashes($session['user']['name'])."' WHERE login='$name'";
				db_query($sql);
				addnews("`7%s`) haunted `7%s`)!",$session['user']['name'],$row['name']);
				$subj = array("`)You have been haunted");
				$body = array("`)You have been haunted by `&%s`).",$session['user']['name']);
		 		systemmail($row['acctid'], $subj, $body);
			}else{
				addnews("`7%s`) unsuccessfully haunted `7%s`)!",$session['user']['name'],$row['name']);
				switch (e_rand(0,5)){
				case 0:
					$msg = translate_inline("Just as you were about to haunt `7%s`) good, they sneezed, and missed it completely.");
					break;
				case 1:
					$msg = translate_inline("You haunt `7%s`) real good like, but unfortunately they're sleeping and are completely unaware of your presence.");
					break;
				case 2:
					$msg = translate_inline("You're about to haunt `7%s`), but trip over your ghostly tail and land flat on your, um... face.");
					break;
				case 3:
					$msg = translate_inline("You go to haunt `7%s`) in their sleep, but they look up at you, and roll over mumbling something about eating sausage just before going to bed.");
					break;
				case 4:
					$msg = translate_inline("You wake `7%s`) up, who looks at you for a moment before declaring, \"Neat!\" and trying to catch you.");
					break;
				case 5:
					$msg = translate_inline("You go to scare `7%s`), but catch a glimpse of yourself in the mirror and panic at the sight of a ghost!");
					break;
				}
				output($msg, $row['name']);
			}
		}
	}else{
		output("`\$Odin`) has lost his concentration on this person, you cannot haunt them now.");
	}

	addnav("Question `\$Odin`0 about the worth of your soul","runmodule.php?module=valhalla&location=ancienthall&op=question");
	addnav(array("Restore Your Soul (%s favor)", $favortoheal),"runmodule.php?module=valhalla&location=ancienthall&op=restore");
	addnav("Places");
	addnav("V?Land of Valhalla","runmodule.php?module=valhalla&location=valhalla");
	addnav("A?The Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
	addnav("T?Return to the Temple","runmodule.php?module=valhalla&location=ancienthall&op=enter");
}
page_footer();
}

//------------------------------------------------------------------------------------------------------------------------------------------------------
if ($location=="valhalla") {


require_once("common.php");
require_once("lib/commentary.php");


tlschema("valhalla");

page_header("Land of Valhalla");
addcommentary();
checkday();

if ($session['user']['alive']) redirect("village.php");
output("`\$You walk among the honorable dead warriors now, you are in Valhalla. ");
output("Everywhere around you are the souls of those who have fallen in glorious battle. ");
output("Each one has a story of how they lived.`n`n");
output("Their souls boast their victories in the land of the living:`n");

output("`nAn angelic voice intones, \"`QIt is now %s in the world below.`\$\"`n`n",getgametime());
viewcommentary("valhalla","softly speaks",25,"softly speaks");

addnav("Log out","login.php?op=logout");
addnav("Places");
addnav("A?The Ancient Halls","runmodule.php?module=valhalla&location=ancienthall");
addnav("N?Return to the news","news.php");

tlschema("nav");

if ($session['user']['superuser'] & SU_EDIT_COMMENTS){
	addnav("Superuser");
	addnav(",?Comment Moderation","moderate.php");
}
if ($session['user']['superuser']&~SU_DOESNT_GIVE_GROTTO){
	addnav("Superuser");
  addnav("X?Superuser Grotto","superuser.php");
}
if ($session['user']['superuser'] & SU_INFINITE_DAYS){
	addnav("Superuser");
  addnav("/?New Day","newday.php");
}

tlschema();

page_footer();
}

}
?>
