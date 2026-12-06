<?php
function commentdelete_getmoduleinfo ()
{
	$info = array (
		"name"=>"Delete Commentary",
		"author"=>"Seekey based on an idea by Feyaria",
		"download"=>"",
		"version"=>"1.2",
		"category"=>"Lodge",
		"settings"=>array (
			"Buy commentary delete settings,title",
			"cost"=>"How much points does each purchase cost?,int|5",
		),
	);
	return $info;
}
function commentdelete_install ()
{
	debug("Installing module.");
	module_addhook("lodge");
	module_addhook("pointsdesc");
	return true;
}
function commentdelete_uninstall ()
{
	debug("Uninstalling module.");
	return true;
}
function commentdelete_dohook ($hookname, $args)
{
	$cost = get_module_setting("cost");
	switch ($hookname)
	{
		case "pointsdesc":
			$args['count'] ++;
			$format = $args['format'];
			$str = translate("Delete your last comment with a magic ink for %d points");
			$str = sprintf($str, $cost);
			output($format, $str, true);
			break;
		case "lodge":
			addnav(array ("Magic Ink (%d points)", $cost), "runmodule.php?module=commentdelete&op=buy");
			break;
	}
	return $args;
}
function commentdelete_run (){
	$op = httpget("op");
	$cost = get_module_setting("cost");
	page_header("Hunter's Lodge");
	if ($op == "buy"){
		output("`7J. C. Petersen turns to you and takes a strange looking bottle of magic ink out. \"`&Well, look at this. It is a little potion of magical ink and can made undone your mistakes on the places. For you, it only costs %s points,`7\" he says.  \"`&Do you want to purchase?`7\"`n`n", $cost);
		addnav("Commentary Choices");
		addnav("Yes", "runmodule.php?module=commentdelete&op=confirm");
		addnav("No", "lodge.php");
	}elseif ($op == "confirm"){
		global $session;
		addnav("L?Return to the Lodge", "lodge.php");
		$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
		if ($pointsavailable >= $cost){
			$acctid=$session['user']['acctid'];
			$sql = "SELECT commentid,comment,author,section FROM " . db_prefix("commentary") . " WHERE author='$acctid' ORDER BY postdate DESC LIMIT 1";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			db_free_result($result);
			$commentid=$row['commentid'];
			$author=$row['author'];
			$comment=$row['comment'];
			$section=$row['section'];
		if ($row['commentid']>0) {
			output("`7J. C. Petersen open the bottle and drip ot some of the luiquid. Then he smiles and says. \"`&Now your last mistake is done. Go and take a look. come to me again, if you want more of it.`7\"");
			//insert lines taken from commentary.php thanks to nightborn for the idea to insert player deleted comments into the moderated area
			$sql = "INSERT LOW_PRIORITY INTO ".db_prefix("moderatedcomments")." (moderator,moddate,comment) VALUES ('$author','".date("Y-m-d H:i:s")."','".addslashes(serialize($row))."')";
			db_query($sql);			
			$sql = "DELETE FROM ".db_prefix("commentary")." WHERE author='$acctid' ORDER BY postdate DESC LIMIT 1";
			$result = db_query($sql);
			invalidatedatacache("comments-$section");
			invalidatedatacache("comments-or11");
			$session['user']['donationspent'] += $cost;
		}else{
			output("`2There is nothing for which you can use the magic ink, sorry...`n`n");
		}
		}elseif ($pointsavailable <= $cost){
			output("`7J. C. Petersen looks down his nose at you. \"`&I'm sorry, but you do not have the %s points required.  Please return when you do and I'll be happy to do business with you.`7\"", $cost);
	
		}
	}
	page_footer();
}
?>