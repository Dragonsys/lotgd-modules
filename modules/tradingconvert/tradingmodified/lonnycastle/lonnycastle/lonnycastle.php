<?php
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
	output("`7Warriors in the Castle:`n");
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
	if ($j==0) output("`2No one`7 . .`6");
	output(".");
	output("`n`2-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-`n");
	output("`n`c`b`&The Biggest Castle in the Village`0`b`c`n`n");
	output("`5You enter the Castle and find yourself in the Great Hall`n");
	output("The Castle is huge, you see many rooms off of the great hall.`n");
	output("You see a Chapel, Library, Drawing room, Bedroom, Bathroom, Ballroom, Dining room, ");
	output("Kitchen, Storage room, Nursery, Keep, Guest room and stairs leading to the 4 Towers.`n");
	output("You also notice a Doorway Leading to the Gardens at the other end of the Great Hall.`n`n");
	rawoutput("<center><IMG SRC=\"modules/lonnycastle/castle.gif\"><BR>\n");
	output_notl("`n`n`n`n");
	rawoutput("<div style=\"text-align: left;\"><small><a href=\"http://www.pqcomp.com\" target=\"_blank\">Castle Module by Lonny @ http://www.pqcomp.com</a><br>");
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
	include("modules/lonnycastle/lonnycastlechapel.php");
}
if ($op == "library"){
	include("modules/lonnycastle/lonnycastlelibrary.php");
}
if ($op == "drawroom"){
	include("modules/lonnycastle/lonnycastledrawroom.php");
}
if ($op == "bedroom"){
	include("modules/lonnycastle/lonnycastlebedroom.php");
}
if ($op == "bathroom"){
	include("modules/lonnycastle/lonnycastlebathroom.php");
}
if ($op == "diningroom"){
	include("modules/lonnycastle/lonnycastlediningroom.php");	
}
if ($op == "kitchen"){
	include("modules/lonnycastle/lonnycastlekitchen.php");
}
if ($op == "storage"){
	include("modules/lonnycastle/lonnycastlestorage.php");
}
if ($op == "nursery"){
	include("modules/lonnycastle/lonnycastlenursery.php");
}
if ($op == "keep"){
	include("modules/lonnycastle/lonnycastlekeep.php");
}
if ($op == "guestroom"){
	include("modules/lonnycastle/lonnycastleguestroom.php");
}
if ($op == "ntower"){
	include("modules/lonnycastle/lonnycastlentower.php");
}
if ($op == "stower"){
	include("modules/lonnycastle/lonnycastlestower.php");
}
if ($op == "wtower"){
	include("modules/lonnycastle/lonnycastlewtower.php");
}
if ($op == "etower"){
	include("modules/lonnycastle/lonnycastleetower.php");
}
if ($op == "water"){
	include("modules/lonnycastle/lonnycastlewater.php");
}
if ($op == "gardens"){
	include("modules/lonnycastle/lonnycastlegardens.php");	
}
if ($op == "ballroom"){
	include("modules/lonnycastle/lonnycastleballroom.php");
}
if ($op == "attic"){
	include("modules/lonnycastle/lonnycastleattic.php");
}
if ($op == "basement"){
	include("modules/lonnycastle/lonnycastlebasement.php");
}
if ($op == "jump"){
	include("modules/lonnycastle/lonnycastlejump.php");
}
page_footer();
?>