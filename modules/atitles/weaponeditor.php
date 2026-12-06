<?php
// translator ready
// addnews ready
// mail ready
require_once("common.php");
require_once("lib/showform.php");
require_once("lib/http.php");

check_su_access(SU_EDIT_EQUIPMENT);

tlschema("weapon");

page_header("Alternate Weapon Editor");
$weaponlevel = (int)httpget("level");
require_once("lib/superusernav.php");
superusernav();

addnav("Editor");
addnav("Alternate Weapon Editor Home","runmodule.php?module=atitles&mode=weaponeditor&level=$weaponlevel");

addnav("Add a weapon","runmodule.php?module=atitles&mode=weaponeditor&op=add&level=$weaponlevel");
$values = array(1=>48,225,585,990,1575,2250,2790,3420,4230,5040,5850,6840,8010,9000,10350);
rawoutput("<h3>");
if ($weaponlevel == 1) {
	output("`&Weapons for 1 Dragon Kill`0");
} else {
	output("`&Weapons for %s Dragon Kills`0",$weaponlevel);
}
rawoutput("<h3>");

$weaponarray=array(
	"Weapon,title",
	"weaponid"=>"Weapon ID,hidden",
	"weaponname"=>"Weapon Name",
	"damage"=>"Damage,range,1,15,1",
	"align"=>"Alignment,enum,-1,Evil,0,Neutral,1,Good",
	"race"=>"Race,text"
);
$op = httpget('op');
$id = httpget('id');
if($op=="edit" || $op=="add"){
	if ($op=="edit"){
		$sql = "SELECT * FROM " . db_prefix("aweapons") . " WHERE weaponid='$id'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
	}else{
		$sql = "SELECT max(damage+1) AS damage FROM " . db_prefix("aweapons") . " WHERE level=$weaponlevel";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
	}
	rawoutput("<form action='runmodule.php?module=atitles&mode=weaponeditor&op=save&level=$weaponlevel' method='POST'>");
	addnav("","runmodule.php?module=atitles&mode=weaponeditor&op=save&level=$weaponlevel");
	showform($weaponarray,$row);
	rawoutput("</form>");
}else if($op=="del"){
	$sql = "DELETE FROM " . db_prefix("aweapons") . " WHERE weaponid='$id'";
	db_query($sql);
	$op = "";
	httpset("op", $op);
}else if($op=="save"){
	$weaponid = (int)httppost("weaponid");
	$damage = httppost("damage");
	$weaponname = httppost("weaponname");
	$align = httppost("align");
	$race = httppost("race");
	if ($weaponid>0){
		$sql = "UPDATE " . db_prefix("aweapons") . " SET weaponname=\"$weaponname\",damage=\"$damage\",value=" .  $values[$damage].",align=\"$align\",race=\"$race\" WHERE weaponid='$weaponid'";
	}else{
		$sql = "INSERT INTO " . db_prefix("aweapons") . " (level,damage,weaponname,value,align,race) VALUES ($weaponlevel,\"$damage\",\"$weaponname\",".$values[$damage].",\"$align\",\"$race\")";
	}
	db_query($sql);
	//output($sql);
	$op = "";
	httpset("op", $op);
}
if ($op==""){
	$sql = "SELECT max(level+1) as level FROM " . db_prefix("aweapons");
	$res = db_query($sql);
	$row = db_fetch_assoc($res);
	$max = $row['level'];
	for ($i=0;$i<=$max;$i++){
		if ($i == 1)
			addnav("Weapons for 1 DK","runmodule.php?module=atitles&mode=weaponeditor&level=$i");
		else
			addnav(array("Weapons for %s DKs",$i),"runmodule.php?module=atitles&mode=weaponeditor&level=$i");
	}
	$sql = "SELECT * FROM " . db_prefix("aweapons") . " WHERE level=$weaponlevel ORDER BY damage";
	$result= db_query($sql);
	$ops = translate_inline("Ops");
	$name = translate_inline("Name");
	$cost = translate_inline("Cost");
	$damage = translate_inline("Damage");
	$level = translate_inline("Level");
	$align = translate_inline("Alignment");
	$race = translate_inline("Race");
	$edit = translate_inline("Edit");
	$del = translate_inline("Del");
	$delconfirm = translate_inline("Are you sure you wish to delete this weapon?");

	rawoutput("<table border=0 cellpadding=2 cellspacing=1 bgcolor='#999999'>");
	rawoutput("<tr class='trhead'><td>$ops</td><td>$name</td><td>$cost</td><td>$damage</td><td>$level</td><td>$align</td><td>$race</td></tr>");
	for ($i=0;$i<db_num_rows($result);$i++){
		$row = db_fetch_assoc($result);
		rawoutput("<tr class='".($i%2?"trdark":"trlight")."'>");
		rawoutput("<td>[<a href='runmodule.php?module=atitles&mode=weaponeditor&op=edit&id={$row['weaponid']}&level=$weaponlevel'>$edit</a>|<a href='runmodule.php?module=atitles&mode=weaponeditor&op=del&id={$row['weaponid']}&level=$weaponlevel' onClick='return confirm(\"Are you sure you wish to delete this weapon?\");'>$del</a>]</td>");
		addnav("","runmodule.php?module=atitles&mode=weaponeditor&op=edit&id={$row['weaponid']}&level=$weaponlevel");
		addnav("","runmodule.php?module=atitles&mode=weaponeditor&op=del&id={$row['weaponid']}&level=$weaponlevel");
		rawoutput("<td>");
		output_notl($row['weaponname']);
		rawoutput("</td><td>");
		output_notl($row['value']);
		rawoutput("</td><td>");
		output_notl($row['damage']);
		rawoutput("</td><td>");
		output_notl($row['level']);
		rawoutput("</td><td>");
		output_notl($row['align']);
		rawoutput("</td><td>");
		output_notl($row['race']);
		rawoutput("</td>");
		rawoutput("</tr>");
	}
	rawoutput("</table>");
}
page_footer();
?>
