<?php
	$hoflimit = get_module_setting("hoflimit");
	$rank = 1;
	page_header("Alternate Currencies - ".$op);
	rawoutput("<center><b>Alternate Currencies - ".$op."</b></center><br>");
	rawoutput("<center><table width='90%' border='0' cellpadding='3' cellspacing='0'>");
	rawoutput("<tr class='trhead'><td><b>Rank</b></td><td><b>Name</b></td><td align='right'><b>".$op."</b></td></tr>");

	$sql = "SELECT module_userprefs.value AS value, 
	accounts.name AS name 
	FROM module_userprefs 
	LEFT JOIN accounts 
	ON module_userprefs.userid = accounts.acctid 
	WHERE module_userprefs.modulename='altcurrency' AND 
	module_userprefs.setting='".$op."' AND 
	module_userprefs.value > 0 ORDER BY (module_userprefs.value+0) DESC LIMIT ".$hoflimit;
	$res = db_query($sql);

	while($row = db_fetch_assoc($res)) {
		rawoutput("<tr class='".($rank%2?"trlight":"trdark")."'><td>".$rank."</td><td>".appoencode($row['name'])."</td><td align='right'>".$row['value']."</td></tr>");
		$rank++;
	}
	rawoutput("</table></center>");
	addnav("Hall of Fame","hof.php");
?>