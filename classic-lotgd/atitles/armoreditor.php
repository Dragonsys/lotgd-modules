<?php
// translator ready
// addnews ready
// mail ready
require_once("common.php");
require_once("lib/showform.php");
require_once("lib/http.php");

check_su_access(SU_EDIT_EQUIPMENT);

tlschema("armor");

page_header("Alternate Armor Editor");
$armorlevel = (int)httpget('level');
require_once("lib/superusernav.php");
superusernav();
addnav("Alternate Armor Editor");
addnav("Alternate Armor Editor Home","runmodule.php?module=atitles&mode=armoreditor&level=$armorlevel");

addnav("Add armor","runmodule.php?module=atitles&mode=armoreditor&op=add&level=$armorlevel");
$values = array(1=>48,225,585,990,1575,2250,2790,3420,4230,5040,5850,6840,8010,9000,10350);
output("`&<h3>Armor for %s Dragon Kills</h3>`0",$armorlevel,true);

$armorarray=array(
	"Armor,title",
	"armorid"=>"Armor ID,hidden",
	"armorname"=>"Armor Name",
	"defense"=>"Defense,range,1,15,1",
	"align"=>"Alignment,enum,-1,Evil,0,Neutral,1,Good",
	"race"=>"Race,text"
);
$op = httpget('op');
$id = httpget('id');
if($op=="edit" || $op=="add"){
	if ($op=="edit"){
		$sql = "SELECT * FROM " . db_prefix("aarmor") . " WHERE armorid='$id'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
	}else{
		$sql = "SELECT max(defense+1) AS defense FROM " . db_prefix("armor") . " WHERE level=$armorlevel";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
	}
	rawoutput("<form action='runmodule.php?module=atitles&mode=armoreditor&op=save&level=$armorlevel' method='POST'>");
	addnav("","runmodule.php?module=atitles&mode=armoreditor&op=save&level=$armorlevel");
	showform($armorarray,$row);
	rawoutput("</form>");
}else if($op=="del"){
	$sql = "DELETE FROM " . db_prefix("aarmor") . " WHERE armorid='$id'";
	db_query($sql);
	//output($sql);
	$op = "";
	httpset("op", $op);
}else if($op=="save"){
	$armorid = httppost('armorid');
	$armorname = httppost('armorname');
	$defense = httppost('defense');
	$align = httppost('align');
	$race = httppost('race');
	if ($armorid>0){
		$sql = "UPDATE " . db_prefix("aarmor") . " SET armorname=\"$armorname\",defense=\"$defense\",value=".$values[$defense].",align=\"$align\",race=\"$race\" WHERE armorid='$armorid'";
	}else{
		$sql = "INSERT INTO " . db_prefix("aarmor") . " (level,defense,armorname,value,align,race) VALUES ($armorlevel,\"$defense\",\"$armorname\",".$values[$defense].",\"$align\",\"$race\")";
	}
	db_query($sql);
	$op = "";
	httpset("op", $op);
}
if ($op==""){
	$sql = "SELECT max(level+1) AS level FROM " . db_prefix("aarmor");
	$res = db_query($sql);
	$row = db_fetch_assoc($res);
	$max = $row['level'];
	for ($i=0;$i<=$max;$i++){
		if ($i == 1)
			addnav(array("Armor for %s DK",$i),"runmodule.php?module=atitles&mode=armoreditor&level=$i");
		else
			addnav(array("Armor for %s DKs",$i),"runmodule.php?module=atitles&mode=armoreditor&level=$i");
	}
	$sql = "SELECT * FROM " . db_prefix("aarmor") . " WHERE level=$armorlevel ORDER BY defense";
	$result= db_query($sql);
	$ops = translate_inline("Ops");
	$name = translate_inline("Name");
	$cost = translate_inline("Cost");
	$defense = translate_inline("Defense");
	$level = translate_inline("Level");
	$align = translate_inline("Alignment");
	$race = translate_inline("Race");
	$edit = translate_inline("Edit");
	$del = translate_inline("Del");
	$delconfirm = translate_inline("Are you sure you wish to delete this armor?");
	
	rawoutput("<table border=0 cellpadding=2 cellspacing=1 bgcolor='#999999'>");
	rawoutput("<tr class='trhead'><td>$ops</td><td>$name</td><td>$cost</td><td>$defense</td><td>$level</td><td>$align</td><td>$race</td></tr>");
	for ($i=0;$i<db_num_rows($result);$i++){
		$row = db_fetch_assoc($result);
		rawoutput("<tr class='".($i%2?"trdark":"trlight")."'>");
		rawoutput("<td>[<a href='runmodule.php?module=atitles&mode=armoreditor&op=edit&id={$row['armorid']}&level=$armorlevel'>$edit</a>|<a href='runmodule.php?module=atitles&mode=armoreditor&op=del&id={$row['armorid']}&level=$armorlevel' onClick='return confirm(\"$delconfirm\");'>$del</a>]</td>");
		addnav("","runmodule.php?module=atitles&mode=armoreditor&op=edit&id={$row['armorid']}&level=$armorlevel");
		addnav("","runmodule.php?module=atitles&mode=armoreditor&op=del&id={$row['armorid']}&level=$armorlevel");
		rawoutput("<td>");
		output_notl($row['armorname']);
		rawoutput("</td><td>");
		output_notl($row['value']);
		rawoutput("</td><td>");
		output_notl($row['defense']);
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
