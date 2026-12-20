<?php
	//Removing the trash from petitions	
	$op=httpget('op');
	page_header('Trash Collector');

	if ($op == ""){
		$trashword1=get_module_setting('trashword1','adminutils');
		if ($trashword1) $trashwordcompare=translate_inline("body LIKE '%".get_module_setting('trashword1','adminutils')."%'");
		$trashword2=get_module_setting('trashword2','adminutils');
		if ($trashword2) $trashwordcompare=$trashwordcompare.translate_inline(" OR body LIKE '%".get_module_setting('trashword2','adminutils')."%'");
		$trashword3=get_module_setting('trashword3','adminutils');
		if ($trashword3) $trashwordcompare=$trashwordcompare.translate_inline(" OR body LIKE '%".get_module_setting('trashword3','adminutils')."%'");
		$sql = "SELECT COUNT(*) as count FROM " . db_prefix("petitions") . " WHERE $trashwordcompare OR (status = '8')";
		debug("SQL: ".$sql);
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$trash=$row['count'];
		$alltrash=get_module_setting('trashcount','adminutils')+$trash;
		set_module_setting('trashcount',$alltrash,'adminutils');
		output("`$ Emptying the trash for superusers.  Items Removing: ".$trash." Total items removed to date: ".$alltrash."`n");
		$sql2 = "DELETE FROM " . db_prefix("petitions") . " WHERE $trashwordcompare OR (status = '8')";
		debug("SQL 2: ".$sql2);
		db_query($sql2);
	}
	addnav("Return to Grotto","superuser.php");
	if ($session['user']['alive']) villagenav();
	else ("The Shades","shades.php");
	page_footer();
?>
