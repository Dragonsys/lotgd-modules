<?php
//Author: Daniel Kalchev 02/09/2006
require_once("common.php");
require_once("lib/http.php");

check_su_access(SU_EDIT_USERS);

tlschema("atitles");

page_header("Alternate Title Editor");
$op = httpget('op');
$id = httpget('id');
$editarray=array(
	"Titles,title",
	//"titleid"=>"Title Id,hidden",
	"dk"=>"Dragon Kills,int|0",
	"align"=>"Alignment,enum,-1,Evil,0,Neutral,1,Good",
	"race"=>"Race,text",
	"male"=>"Male Title,text|",
	"female"=>"Female Title,text|",
);
addnav("Other");
require_once("lib/superusernav.php");
superusernav();
addnav("Functions");

if ($op=="save") {
	$male = httppost('male');
	$female = httppost('female');
	$dk = httppost('dk');
	$align = httppost('align');
	$race = httppost('race');

	if ((int)$id == 0) {
		$sql = "INSERT INTO ".db_prefix("atitles")." (titleid,dk,align,race,male,female) VALUES ($id,$dk,$align,'$race','$male','$female')";
		$note = "`^New title added.`0";
		$errnote = "`\$Unable to add title.`0";
	}else {
		$sql = "UPDATE " . db_prefix("atitles") . " SET dk=$dk,align=$align,race='$race',male='$male',female='$female' WHERE titleid=$id";
		$note = "`^Title modified.`0";
		$errnote = "`\$Unable to modify title.`0";
	}
	db_query($sql);
	if (db_affected_rows() == 0) {
		output($errnote);
		rawoutput(db_error());
	} else {
		output($note);
	}
	$op = "";
} elseif ($op == "delete") {
	$sql = "DELETE FROM ".db_prefix("atitles")." WHERE titleid='$id'";
	db_query($sql);
	output("`^Title deleted.`0");
	$op = "";
}

if ($op == ""){
	$sql = "SELECT * FROM ".db_prefix("atitles")." ORDER BY dk, titleid";
	$result = db_query($sql);
	if (db_num_rows($result)<1){
		output_notl("");
	}else{
		$row = db_fetch_assoc($result);
	}
	output("`@`c`b-=Alternate Title Editor=-`b`c");
	$ops = translate_inline("Ops");
	$dks = translate_inline("Dragon Kills");
	$alignt = translate_inline("Alignment");
	$racet = translate_inline("Race");
	$mtit = translate_inline("Male Title");
	$ftit = translate_inline("Female Title");
	$edit = translate_inline("Edit");
	$del = translate_inline("Delete");
	$delconfirm = translate_inline("Are you sure you wish to delete this title?");
	rawoutput("<table border=0 cellspacing=0 cellpadding=2 width='100%' align='center'>");
	// reference tag is currently unused
	rawoutput("<tr class='trhead'><td>$ops</td><td>$dks</td><td>$alignt</td><td>$racet</td><td>$mtit</td><td>$ftit</td></tr>");
	$result = db_query($sql);
	$i = 0;
	while($row = db_fetch_assoc($result)) {
		$id = $row['titleid'];
		rawoutput("<tr class='".($i%2?"trlight":"trdark")."'>");
		rawoutput("<td>[<a href='runmodule.php?module=atitles&mode=titleeditor&op=edit&id=$id'>$edit</a>|<a href='runmodule.php?module=atitles&mode=titleeditor&op=delete&id=$id' onClick='return confirm(\"$delconfirm\");'>$del</a>]</td>");
		addnav("","runmodule.php?module=atitles&mode=titleeditor&op=edit&id=$id");
		addnav("","runmodule.php?module=atitles&mode=titleeditor&op=delete&id=$id");
		rawoutput("<td>");
		output_notl("`&%s`0",$row['dk']);
		rawoutput("</td><td>");
		$alignname = "`6Neutral";
		if ($row['align'] < 0)
			$alignname = "`4Evil";
		if ($row['align'] > 0)
			$alignname = "`2Good";
		output_notl("`^%s`0", $alignname);
		rawoutput("</td><td>");
		output_notl("`^%s`0", $row['race']);
		rawoutput("</td><td>");
		output_notl("`2%s`0",$row['male']);
		rawoutput("</td><td>");
		output_notl("`6%s`0",$row['female']);
		rawoutput("</td></tr>");
		$i++;
	}
	rawoutput("</table>");
	//modulehook("titleedit", array());
	addnav("Functions");
	addnav("Add a Title", "runmodule.php?module=atitles&mode=titleeditor&&op=add");
	addnav("Refresh List", "runmodule.php?module=atitles&mode=titleeditor");
	addnav("Reset Users Titles", "runmodule.php?module=atitles&mode=titleeditor&op=reset");
	title_help();
} elseif ($op=="edit" || $op=="add") {
	require_once("lib/showform.php");
	if ($op=="edit"){
		$sql = "SELECT * FROM ".db_prefix("atitles")." WHERE titleid='$id'";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
	} elseif ($op=="add") {
		$row = array('titleid'=>0, 'male'=>'', 'female'=>'', 'dk'=>0, 'align'=>0, 'race'=>'');
		$id = 0;
	}
	rawoutput("<form action='runmodule.php?module=atitles&mode=titleeditor&op=save&id=$id' method='POST'>");
	addnav("","runmodule.php?module=atitles&mode=titleeditor&op=save&id=$id");
	showform($editarray,$row);
	rawoutput("</form>");
	addnav("Functions");
	addnav("Main Alternate Title Editor", "runmodule.php?module=atitles&mode=titleeditor");
	title_help();
} elseif ($op == "reset") {
	require_once("lib/titles.php");
	require_once("lib/names.php");
	require_once("modules/atitles/atitles_func.php");

	output("`^Rebuilding all titles.`0`n`n");
	$sql = "SELECT name,title,dragonkills,acctid,sex,ctitle,race FROM " . db_prefix("accounts");
	$result = db_query($sql);
	for ($i=0;$i<db_num_rows($result);$i++){
		$row = db_fetch_assoc($result);
		$oname = $row['name'];
		$dk = $row['dragonkills'];
		$otitle = $row['title'];
		$dk = (int)($row['dragonkills']);
		$race = $row['race'];
		$align = get_module_pref("alignment","alignment",$row['acctid']);
// output_notl("checking name %s title %s dk %s sex %s align %s race %s`n", $row['name'], $otitle, $dk, $row['sex'], $align, $race);
		if (!valid_dk_atitle($otitle, $dk, $row['sex'], $align, $race)) {
			$sex = translate_inline($row['sex']?"female":"male");
			$newtitle = get_dk_atitle($dk, (int)$row['sex'], $align, $race);
			$newname = change_player_title($newtitle, $row);
			$id = $row['acctid'];
			if ($oname != $newname) {
				output("`@Changing `^%s`@ to `^%s `@(%s`@ [%s,%s,%s,%s])`n",
						$oname,$newname,$newtitle,$dk,$sex,$align,$race);
				if ($session['user']['acctid']==$row['acctid']){
					$session['user']['title']=$newtitle;
					$session['user']['name']=$newname;
				}else{
					$sql = "UPDATE " . db_prefix("accounts") . " SET name='" .
						addslashes($newname)."', title='".
						addslashes($newtitle)."' WHERE acctid='$id'";
					db_query($sql);
				}
			}elseif ($otitle != $newtitle){
				output("`@Changing only the title (not the name) of `^%s`@ `@(%s`@ [%s,%s,%s,%s])`n",
						$oname,$newtitle,$dk,$sex,$align,$race);
				if ($session['user']['acctid']==$row['acctid']){
					$session['user']['title']=$newtitle;
				}else{
					$sql = "UPDATE " . db_prefix("accounts") .
						" SET title='".addslashes($newtitle) .
						"' WHERE acctid='$id'";
					db_query($sql);
				}
			}
		}
	}
	output("`n`n`^Done.`0");
	addnav("Main Alternate Title Editor", "runmodule.php?module=atitles&mode=titleeditor");
}

function title_help()
{
	output("`#You can have multiple titles for a given dragon kill rank.");
	output("If you do, one of those titles will be chosen at random to give to the player when a title is assigned.`n`n");
	output("You can have gaps in the title order.");
	output("If you have a gap, the title given will be for the DK rank less than or equal to the players current number of DKs.`n");
}

page_footer();
?>
