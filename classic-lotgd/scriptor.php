<?
/* Comments and version:
 * 1.1 -fixed divison by 0 error with little number of players/genders (warchild)
 *	 -Rassenübersicht hinzugefügt (warchild)
 *
 */

function scriptor_getmoduleinfo(){
	$info = array(
		"name"=>"The Scriptor",
		"author"=>"Christian Rutsch",
		"version"=>"1.1",
		"category"=>"Administrative",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1296",
	);
	return $info;
}

function scriptor_install(){
	module_addhook("superuser");
	return true;
}

function scriptor_uninstall(){
	return true;
}


function scriptor_dohook($hookname, $args){
	global $session;

	switch ($hookname) {
		case "superuser":
			if ($session['user']['superuser'] & SU_EDIT_USERS) {
				addnav("The Scriptor");
				addnav("The Scriptor", "runmodule.php?module=scriptor");
			}
			break;
	} // end switch $hookname
	return $args;
}

function scriptor_run(){
	global $session;
	
	$accounts = db_prefix("accounts");
	$mounts = db_prefix("mounts");
	
	
	page_header("Der Dorfschreiber");
	require_once("lib/superusernav.php");

	superusernav();
	addnav("R?Refresh","runmodule.php?module=scriptor");

	output("`b`%In the shades of a large tree a grey-bearded man is sitting, holding a huge book.");
	output("Besides him an ink-well is standing and he is slowly writing down things with a large albatros feather.");
	output("You look over his shoulder and see:`b`n`n");

	output("`^`bMounts`b`n");
	$sql = "SELECT hashorse, COUNT(acctid) AS count, mountname FROM $accounts INNER JOIN $mounts ON hashorse = mountid GROUP BY hashorse ORDER BY hashorse ASC";
	$result = db_query($sql);
	while ($row = db_fetch_assoc($result)) {
		if ($row['hashorse'] == 0) {
			output("`^Solitarians: `@%s`n", number_format($row['count']));
		} else {
			output("`^Owners of a `&%s`^: `@%s`n",$row['mountname'], number_format($row['count']));
		}
	}
	output_notl("`n");

	output("`^`bSex`b`n");
	$result = db_query("SELECT sex, COUNT(sex) AS count FROM $accounts GROUP BY sex");
	while ($row = db_fetch_assoc($result)) {
		if ($row['sex'] == SEX_MALE) {
			$men = $row['count'];
		} else {
			$women = $row['count'];
		}
	}
	output("`^Men in this realm: `@%s`^.`n",number_format($men));
	output("`^Women in this realm: `@%s`^.`n",number_format($women));
	output_notl("`n");

	
	$result = db_query("SELECT COUNT(acctid) AS count FROM $accounts WHERE marriedto <> 0 AND sex = 0");
	$row = db_fetch_assoc($result);
	$marriedmen = $row['count'];
 	if ($men > 0)
		output("`^Married men: `@%s`^ (d.h.`% %s %%`^).`n", number_format($row['count']), round($row['count']/$men*100, 2));
	$result = db_query("SELECT COUNT(acctid) AS count FROM $accounts WHERE marriedto = 4294967295 AND sex = 0");
	$row = db_fetch_assoc($result);
	rawoutput("&nbsp;");
	if ($marriedmen > 0)
		output("`^How many are married to %s`^: `@%s`^ (that is`% %s %%`^).`n", getsetting("barmaid", "`%Violet"),number_format($row['count']), round($row['count']/$marriedmen*100, 2));
	$result = db_query("SELECT COUNT(acctid) AS count FROM $accounts WHERE marriedto <> 0 AND sex = 1");
	$row = db_fetch_assoc($result);
	$marriedwomen = $row['count'];
 	if ($women > 0)
		output("`^Married women: `@%s`^ (that is`% %s %%`^).`n", number_format($row['count']), round($row['count']/$women*100, 2));
	$result = db_query("SELECT COUNT(acctid) AS count FROM $accounts WHERE marriedto = 4294967295 AND sex = 1");
	$row = db_fetch_assoc($result);
	rawoutput("&nbsp;");
 	if ($marriedwomen > 0)
		output("`^How many are married to %s`^: `@%s`^ (d.h.`% %s %%`^).`n", getsetting("bard", "`^Seth"), number_format($row['count']), round($row['count']/$marriedwomen*100, 2));

	output_notl("`n");

	output("`^`bSpecialties:`b`n");
	$specialties = modulehook("specialtynames",	array(""=>translate_inline("Unspecified")));
	$result = db_query("SELECT specialty, COUNT(acctid) AS count FROM $accounts GROUP BY specialty");
	while ($row = db_fetch_assoc($result)) {
		output("`^Follower of the `&%s`^: `@%s`^`n",$specialties[$row['specialty']], number_format($row['count']));
	}
	output_notl("`n");

	output("`^`bRaces`b`n");
	$races = modulehook("racenames", array(""=>translate_inline("Unspecified")));
	$result = db_query("SELECT race, COUNT(acctid) AS count FROM $accounts GROUP BY race");
	while ($row = db_fetch_assoc($result)) {
		output("`&%s`^: `@%s`^`n",$row['race'], number_format($row['count']));
	}


	output_notl("`n");

	output("`^`bWhere do they stay?`b`n");
	$result = db_query("SELECT location, COUNT(acctid) AS count FROM $accounts GROUP BY location");
	while ($row = db_fetch_assoc($result)) {
		if ($row['location'] == "") {
			output("`^Lost in space and time: `@%s`n", $row['count']);
		} else {
			output("`^In `&%s`^: `@%s`n",$row['location'], $row['count']);
		}
	}

	output_notl("`n");

	$result = db_query("SELECT alive, COUNT(acctid) AS count FROM $accounts GROUP BY alive");
	while ($row = db_fetch_assoc($result)) {
		if ($row['alive'] == 1) {
			output("`^Living Players: `@%s`^.`n", $row['count']);
		}else{
			output("`^Haunting the realm of %s`^: `@%s`^.`n", getsetting("deathoverlord", '`$Ramius'),$row['count']);
		}
	}
	output_notl("`n");

	$result = db_query("SELECT SUM(gold) AS gold, SUM(goldinbank) AS goldinbank, SUM(gems) AS gems, COUNT(acctid) AS count FROM $accounts");
	$row = db_fetch_assoc($result);
	output("`^`bFinances`b`n");
	if ($row['count'] > 0) {
		output("`^Gold in hands: `@%s `^that's an average of `@%s `^per player!`n", number_format($row['gold']), number_format($row['gold']/$row['count']));
		output("`^Gold in bank: `@%s `^that's an average of `@%s `^per player!`n", number_format($row['goldinbank']), number_format($row['goldinbank']/$row['count']));
		output("`^Gems: `@%s `^that's an average of `@%s `^per player!`n`n", number_format($row['gems']), number_format($row['gems']/$row['count']));
	} else {
		output("- No one yet plays this game. How are you able to view this page? -");
	}

	output("`^`bLevels`b`n");
	$result = db_query("SELECT level, COUNT(acctid) AS count FROM $accounts GROUP BY level ORDER BY level DESC");
	while ($row = db_fetch_assoc($result)) {
		output("`^Level `&%s`^: `@%s`n",$row['level'], $row['count']);
	}

	page_footer();
}
?>