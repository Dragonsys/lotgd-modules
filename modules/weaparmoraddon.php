<?php

function weaparmoraddon_getmoduleinfo(){
	$info = array(
		"name"=>"Weapon and Armor Editor addon",
		"version"=>".9",
		"author"=>"`!Q`)wyxzl",
		"category"=>"Administrative",
		"download"=>"http://dragonprime.net/index.php?topic=8789.0"
	);
	return $info;
}

function weaparmoraddon_install(){
	module_addhook("footer-armoreditor");
	module_addhook("footer-weaponeditor");
	return true;
}

function weaparmoraddon_uninstall(){
	return true;
}

function weaparmoraddon_dohook($hookname,$args){
	
	switch($hookname){
		case "footer-armoreditor":
			addnav("Range Editing");
			addnav("Add a Range","runmodule.php?module=weaparmoraddon&type=armor&op=add");
			addnav("Edit a Range","runmodule.php?module=weaparmoraddon&type=armor&op=edit");
		break;
		case "footer-weaponeditor":
			addnav("Range Editing");
			addnav("Add a Range","runmodule.php?module=weaparmoraddon&type=weapon&op=add");
			addnav("Edit a Range","runmodule.php?module=weaparmoraddon&type=weapon&op=edit");
		bereak;
	}


	return $args;
}

function weaparmoraddon_run(){
	$type = httpget('type');
	$op = httpget('op');
	$subop = httpget('subop');

	switch($type){
		case "armor":
			$formtype = translate_inline("Armor");
			$query = Array(db_prefix("armor"), "armorname", "value", "defense", "level");
		break;
		case "weapon":
			$formtype = translate_inline("Weapon");
			$query = Array(db_prefix("weapons"), "weaponname", "value", "damage", "level");
		break;
	}
	$sql = "SELECT MAX(level) AS max FROM $query[0]";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$limit = $row['max'];
	
	page_header("Range Editor");
	if($type == "armor"){
		addnav("Return","armoreditor.php?");
	}else{
		addnav("Return","weaponeditor.php?");
	}
	
	if($subop == "go"){
		$names = Array(httppost("l1"),httppost("l2"),httppost("l3"),httppost("l4"),httppost("l5"),
		               httppost("l6"),httppost("l7"),httppost("l8"),httppost("l9"),httppost("l10"),
		               httppost("l11"),httppost("l12"),httppost("l13"),httppost("l14"),httppost("l15"));
		$values = Array(48, 225, 585, 990, 1575, 2250, 2790, 3420, 4230, 5040, 5850, 6840, 8010, 9000, 10350);
		$end = intval(httppost("end"));
		$limit = intval($limit);
		if($op == "add"){
			$begin = intval(httpget('begin'));
			if($begin > $end){
				$end = $begin;
			}
			for($level = $begin; $level <= $end; $level++){
				for($i = 0; $i < 15; $i++){
					if($names[$i] != ""){
						$attdef = $i + 1;
						$sql = "INSERT INTO $query[0] ($query[1], $query[2], $query[3], $query[4]) VALUES
								('$names[$i]', $values[$i], $attdef, $level)";
						output($sql . "`n");
						db_query($sql);
					}
				}	
			}
		}else{
			$begin = intval(httppost("begin"));
			$begin = max(0, $begin);
			if($begin > $limit){
				$begin = $limit;
			}
			if($begin > $end){
				$end = $begin;
			}
			$edit = min($limit, $end);
			for($i = 0; $i < 15; $i++){
				if($names[$i] != ""){
					$attdef = $i + 1;
					$sql = "UPDATE $query[0] SET $query[1] = '$names[$i]' WHERE $query[3] = $attdef AND $query[4] >= $begin AND $query[4] <= $edit";
					output($sql . "`n");
					db_query($sql);
				}
			}				
			for($level = $limit + 1; $level <= $end; $level++){
				for($i = 0; $i < 15; $i++){
					if($names[$i] != ""){
						$attdef = $i + 1;
						$sql = "INSERT INTO $query[0] ($query[1], $query[2], $query[3], $query[4]) VALUES
								('$names[$i]', $values[$i], $attdef, $level)";
						output($sql . "`n");
						db_query($sql);
					}
				}	
			}
		}
	}else{
		if($op == "add"){
			output("`!Please note that if you leave one of the fields empty that you will have to use either the normal method");
			output("`n or the edit range feature to add them in as this alsway begins with the first Dragon kill that is empty");
			output("`nAlso if you choose an end that is less than the beginning then only that Dragon kill will be added.`n`n");
			$limit++;
			rawoutput("<form action='runmodule.php?module=weaparmoraddon&type=$type&op=$op&subop=go&begin=$limit' method='POST'>");
			addnav("","runmodule.php?module=weaparmoraddon&type=$type&op=$op&subop=go&begin=$limit");
			output("Beginning at Dragon kill. %s`n", $limit);
		}else if($op = "edit"){
			output("`!Please note that if you choose an ending Dragonkill that goes beyond the current range that is being used");
			output("the blank ones will be filled in. Also if you choose an end that is less than your choosen begining then");
			output("only the begining Dragon kill will be edited. Also if you choose a beginning Dragon kill beyond the current");
			output("range then the beginning will automatically be set to the first empty set.`n`n");
			rawoutput("<form action='runmodule.php?module=weaparmoraddon&type=$type&op=$op&subop=go' method='POST'>");
			addnav("","runmodule.php?module=weaparmoraddon&type=$type&op=$op&subop=go");
			output("Beginning at Dragon kill.");
			rawoutput("<input name='begin' value=''><br>");	
		}
		output("Ending at Dragon kill.....");
		rawoutput("<input name='end' value=''>");
		for($i = 1; $i < 16; $i++){
			$num = $i;
			if($num < 10){
				$num = "0" . $num;
			}
			$name = "l" . $i;
			output("`n`!%s %s name", $formtype, $num);
			rawoutput("<input name=$name  value=''><br>");
		}
		$submit = translate_inline("submit");
		rawoutput("<input type='submit' value='$submit' class='button'>");
		rawoutput("</form>");
	}
	page_footer();

	
}

?>