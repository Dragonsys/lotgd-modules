<?php
//hook list
//castlelib
//castlelibbook
//castlechapel
//castledrawroom
//castlebedroom
//castlediningroom
//castlebathroom
//castlekitchen
//castlestorage
//castlenursery
//castlekeep
//castleguestroom
//castlentower
//castlestower
//castlewtower
//castleetower
//castlegardens
//castleballroom
//castleattic
//castlebasement
function lonnycastle_getmoduleinfo(){
	$info = array(
		"name"=>"Lonny's Castle",
		"version"=>"2.03",
		"author"=>"`#Lonny Luberts<br />`2Contributions by `!Hex",
		"category"=>"PQcomp",
		"download"=>"http://www.pqcomp.com/modules/mydownloads/visit.php?cid=3&lid=10",
		"vertxtloc"=>"http://www.pqcomp.com/",
		"prefs"=>array(
			"Lonny's Castle Module User Preferences,title",
			"lonnycastle"=>"Castle Level,int|0",
			"commons"=>"Castle Location,int|0",
			"searches"=>"Castle Searches,int|20",
			"pqevent"=>"Event Message,text|",
			"pqspecial"=>"Castle Special,bool|1",
			"superuser"=>"Player is Superuser,bool|0",
		),
		"settings"=>array(
			"Lonny's Castle Module Settings,title",
			"castleloc"=>"Where does the Castle appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"dsearch"=>"Daily searches,int|20",
			"indexstats"=>"Show Village Idiot on Login screen,bool|1",
		),
	);
	return $info;
}

function lonnycastle_install(){
	if (!is_module_active('lonnycastle')){
		output("`4Installing Lonny's Castle Module.`n");
	}else{
		output("`4Updating Lonny's Castle Module.`n");
	}
	module_addhook("charstats");
	module_addhook("newday");
	module_addhook("village");
	module_addhook("everyhit");
	module_addhook("biostat");
	module_addhook("village-desc");
	module_addhook("index");
	return true;
}

function lonnycastle_uninstall(){
	output("`4Un-Installing Lonny's Castle Module.`n");
	return true;
}

function lonnycastle_dohook($hookname,$args){
	switch($hookname){
		case "village-desc":
			$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE title LIKE '%VillageIdiot%' LIMIT 1";
			$result = db_query($sql);
		    $row = db_fetch_assoc($result);
			$idiot=$row['name'];
			if ($idiot <> "") output("`c`2The village idiot is: %s`2.`c",$idiot);
		break;
		case "index":
			if (get_module_setting("indexstats") == 1){
				$sql = "SELECT name FROM ".db_prefix("accounts")." WHERE title LIKE '%VillageIdiot%' LIMIT 1";
				$result = db_query($sql);
			    $row = db_fetch_assoc($result);
				$idiot=$row['name'];
				if ($idiot <> "") output("`2The village idiot is: %s`2.`n",$idiot);
			}
		break;
		case "newday":
			global $session;
			set_module_pref('pqspecial',1);
			set_module_pref('searches',get_module_setting('dsearch'));
			if (color_sanitize($session['user']['title']) == "Undead") apply_buff('undead',array("name"=>"`4Undead","rounds"=>500,"wearoff"=>"`4All that killing makes you feel a bit more alive.","atkmod"=>1.5,"defmod"=>1.5,"roundmsg"=>"`4You are Undead!","activate"=>"offense"));
		break;
		case "village":
			global $session;
			$town = $session['user']['location'];
			if ($session['user']['location'] == get_module_setting("castleloc")){
			set_module_pref('commons',0);
			tlschema($args['schemas']['tavernnav']);
    		addnav($args['tavernnav']);
    		tlschema();
			addnav(array("%s Castle",$town), "runmodule.php?module=lonnycastle");
			}
		break;
		case "everyhit":
			if (get_module_pref('pqevent') <> ""){
				$message=get_module_pref('pqevent');
				output("`4`c`bSpecial Event: %s`b`c`7`n`n",$message);
				set_module_pref('pqevent',"");
			}
			function find(){
			global $session;
			$a = 13;
			if (is_module_active('trading')) $a = 1;
			$find = e_rand($a,35);
			if (is_module_active('trading')){
			$inventory=0;
			$inventory=get_module_pref('fox','trading');
			$inventory+=get_module_pref('fish','trading');
			$inventory+=get_module_pref('worms','trading');
			$inventory+=get_module_pref('bat','trading');
			$inventory+=get_module_pref('newt','trading');
			$inventory+=get_module_pref('dog','trading');
			$inventory+=get_module_pref('frog','trading');
			$inventory+=get_module_pref('wort','trading');
			$inventory+=get_module_pref('heads','trading');
			$inventory+=get_module_pref('wool','trading');
			$inventory+=get_module_pref('cloth','trading');
			$inventory+=get_module_pref('leather','trading');
			}
			if (is_module_active('alignment')) set_module_pref('alignment',(get_module_pref('alignment','alignment') - 1),'alignment');
			if ($find == 1){
				output("a fox pelt.`n");
				if ($inventory < 50){
					set_module_pref('fox',(get_module_pref('fox','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 2){
				output("a fish eye.`n");
				if ($inventory < 50){
					set_module_pref('fish',(get_module_pref('fish','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 3){
				output("a worm.`n");
				if ($inventory < 50){
					set_module_pref('worms',(get_module_pref('worms','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 4){
				output("a bat wing.`n");
				if ($inventory < 50){
					set_module_pref('bat',(get_module_pref('bat','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 5){
				output("an eye of newt.`n");
				if ($inventory < 50){
					set_module_pref('newt',(get_module_pref('newt','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 6){
				output("a puppy dog tail.`n");
				if ($inventory < 50){
					set_module_pref('dog',(get_module_pref('dog','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 7){
				output("a frog leg.`n");
				if ($inventory < 50){
					set_module_pref('frog',(get_module_pref('frog','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 8){
				output("a container of wort.`n");
				if ($inventory < 50){
					set_module_pref('wort',(get_module_pref('wort','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 9){
				output("a shrunken head.`n");
				if ($inventory < 50){
					set_module_pref('heads',(get_module_pref('heads','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 10){
				output("a bundle of wool.`n");
				if ($inventory < 50){
					set_module_pref('wool',(get_module_pref('wool','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 11){
				output("a bundle of cloth.`n");
				if ($inventory < 50){
					set_module_pref('cloth',(get_module_pref('cloth','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 12){
				output("a bundle of leather.`n");
				if ($inventory < 50){
					set_module_pref('leather',(get_module_pref('leather','trading') +1),'trading');
				}else{
					output("However You do not have enough room to carry this item.");
				}
			}
			if ($find == 13){
				$gold =e_rand(1,100);
				$session['user']['gold']+=$gold;
				output("%s gold.`n",$find);
			}
			if ($find == 14){
				$session['user']['gems']+=1;
				output("a gem!`n");
			}
			if ($find == 15) output("a smelly gym sock.`n");
			if ($find == 16) output("a petrified piece of pony dung.`n");
			if ($find == 17) output("a dead bug.`n");
			if ($find == 18) output("moldy bread crust.`n");
			if ($find == 19) output("rotten potato.`n");
			if ($find == 20) output("dirty underwear.`n");
			if ($find == 21) output("a lump of coal.`n");
			if ($find == 22) output("a dead orc.`n");
			if ($find == 23) output("a piece of doggy poo.`n");
			if ($find == 24) output("a mask for your ugly face.`n");
			if ($find == 25) output("a broken mirror.  At least it's broken now that you looked in it.`n");
			if ($find == 26) output("greasy grimy gopher guts.`n");
			if ($find == 27) output("deoderant. (could this be a sign from above?)`n");
			if ($find == 28) output("a big hairy spider.`n");
			if ($find == 29) output("a rotten egg.`n");
			if ($find == 30) output("an old bone.`n");
			if ($find == 31) output("a dead rat.`n");
			if ($find == 32){
				output("a big fat rat.`n");
				output("`4He bites you! Loose half your hitpoints!");
				$session['user']['hitpoints']*=0.5;
			}
			if ($find == 33) output("a big fat rat.`n");
			if ($find == 34){
				output("a big hairy spider.`n");
				output("`4It bites you! Loose half your hitpoints!");
				$session['user']['hitpoints']*=0.5;
			}
			if ($find == 35){
				if (is_module_active('usechow')) {
				require_once "usechow.php";
				usechow_runevent();
				}else{
					output("nothing. `n");
				}
			}
			}
			break;
	}
	return $args;
}

function lonnycastle_run(){
global $session;
require_once("lib/commentary.php");
$texts=array();
$j=0;
$op = httpget('op');
$op2 = httpget('op2');
$op3 = httpget('op3');
if (get_module_pref('superuser')) set_module_pref('pqspecial',1);
set_module_pref('commons',11);
$town = $session['user']['location'];
page_header("$town Castle");
if ($op == ""){
	output("`7Warriors in the Castle.`n");
	$sql1 = "SELECT userid FROM ".db_prefix("module_userprefs")." WHERE value = '".get_module_pref('commons')."' and modulename = 'lonnycastle' and setting = 'commons' and userid <> '".$session['user']['acctid']."'";
	$result1 = db_query($sql1);
	$sql2 = "SELECT name FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."'";
	$result2 = db_query($sql2);
	$k=db_num_rows($result2);
	for ($i=0;$i<db_num_rows($result1);$i++){
	    $row1 = db_fetch_assoc($result1);
		$sql = "SELECT name,acctid,location FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and acctid = '".$row1['userid']."' and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."' LIMIT 1";
	    $result = db_query($sql);
		$row = db_fetch_assoc($result);
		if ($row['name'] <> $session['user']['name'] and $row['location'] == $session['user']['location']){
			$inchat = $row['name'];
			$j+=1;
			output("%s`7",$inchat);
			if ($i < $k - 2){
				output("`0, ");
			}elseif ($i < $k - 1){
				output("`0 & ");
			}	
		}
	}
if ($j==0) output("`2No one`7..`6");
output(".");
output("`n`2-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-`n");
output("`n`c`b`&The Biggest Castle in the Village`0`b`c`n`n");
output("`5You enter the Castle and find yourself in the Great Hall`n");
output("The Castle is huge, you see many rooms off of the great hall.`n");
output("You see a Chapel, Library, Drawing room, Bedroom, Bathroom, Ballroom, Dining room, ");
output("Kitchen, Storage room, Nursery, Keep, Guest room and stairs leading to the 4 Towers.`n");
output("You also notice a Doorway Leading to the Gardens at the other end of the Great Hall.`n`n");
rawoutput("<IMG SRC=\"images/castle.gif\"><BR>\n");
rawoutput("<div style=\"text-align: left;\"><a href=\"http://www.pqcomp.com\" target=\"_blank\">Castle Module by Lonny @ http://www.pqcomp.com</a><br>");
addnav("Check things out");
addnav("Chapel","runmodule.php?module=lonnycastle&op=chapel");
addnav("Library","runmodule.php?module=lonnycastle&op=library");
addnav("Drawing Room","runmodule.php?module=lonnycastle&op=drawroom");
addnav("Bedroom","runmodule.php?module=lonnycastle&op=bedroom");
addnav("Bathroom","runmodule.php?module=lonnycastle&op=bathroom");
addnav("Ballroom","runmodule.php?module=lonnycastle&op=ballroom");
addnav("Dining Room","runmodule.php?module=lonnycastle&op=diningroom");
addnav("Kitchen","runmodule.php?module=lonnycastle&op=kitchen");
addnav("Storage Room","runmodule.php?module=lonnycastle&op=storage");
addnav("Nursery","runmodule.php?module=lonnycastle&op=nursery");
addnav("Keep","runmodule.php?module=lonnycastle&op=keep");
addnav("Guest Room","runmodule.php?module=lonnycastle&op=guestroom");
addnav("North Tower","runmodule.php?module=lonnycastle&op=ntower");
addnav("South Tower","runmodule.php?module=lonnycastle&op=stower");
addnav("West Tower","runmodule.php?module=lonnycastle&op=wtower");
addnav("East Tower","runmodule.php?module=lonnycastle&op=etower");
addnav("The Gardens","runmodule.php?module=lonnycastle&op=gardens");
addnav("Leave");
addnav("Return to Village","village.php");
}
if ($op == "chapel"){
	include("modules/lib/lonnycastlechapel.php");
}
if ($op == "library"){
	include("modules/lib/lonnycastlelibrary.php");
}
if ($op == "drawroom"){
	include("modules/lib/lonnycastledrawroom.php");
}
if ($op == "bedroom"){
	include("modules/lib/lonnycastlebedroom.php");
}
if ($op == "bathroom"){
	include("modules/lib/lonnycastlebathroom.php");
}
if ($op == "diningroom"){
	include("modules/lib/lonnycastlediningroom.php");	
}
if ($op == "kitchen"){
	include("modules/lib/lonnycastlekitchen.php");
}
if ($op == "storage"){
	include("modules/lib/lonnycastlestorage.php");
}
if ($op == "nursery"){
	include("modules/lib/lonnycastlenursery.php");
}
if ($op == "keep"){
	include("modules/lib/lonnycastlekeep.php");
}
if ($op == "guestroom"){
	include("modules/lib/lonnycastleguestroom.php");
}
if ($op == "ntower"){
	include("modules/lib/lonnycastlentower.php");
}
if ($op == "stower"){
	include("modules/lib/lonnycastlestower.php");
}
if ($op == "wtower"){
	include("modules/lib/lonnycastlewtower.php");
}
if ($op == "etower"){
	include("modules/lib/lonnycastleetower.php");
}
if ($op == "water"){
	include("modules/lib/lonnycastlewater.php");
}
if ($op == "gardens"){
	include("modules/lib/lonnycastlegardens.php");	
}
if ($op == "ballroom"){
	include("modules/lib/lonnycastleballroom.php");
}
if ($op == "attic"){
	include("modules/lib/lonnycastleattic.php");
}
if ($op == "basement"){
	include("modules/lib/lonnycastlebasement.php");
}
if ($op == "jump"){
	include("modules/lib/lonnycastlejump.php");
}
page_footer();
}
?>