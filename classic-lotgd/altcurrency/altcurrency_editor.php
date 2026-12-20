<?php
	page_header("Currency Editor");
	$from = "runmodule.php?module=altcurrency&mode=editor&";
	$id = httpget('id');
	
	$editarray = array(
		"Currency Stats and Costs,title",
		"id"=>"Currency ID,hidden",
		"name"=>"Currency Name,Name|Pip",		
		"goldval"=>"Gold Value,int|0",
		"gemval"=>"Gem Value,int|0",
		"battle"=>"Can be found in battle,enum,0,No,1,Yes",
		"battlepercent"=>"Percentage of How often found in battle,int|0",
		"findmax"=>"Max Quantity found in forest,int|0",
		"exchange"=>"Allow Exchange,enum,0,No,1,Yes",
		"allowbuy"=>"Allow Purchase,enum,0,No,1,Yes",
	);
	if ($op=="view") {
		$edit = translate_inline("Edit");
		$del = translate_inline("Delete");
		$delconfirm = translate_inline("Are you sure you wish to delete this currency?");	
		$sql = "SELECT * FROM ".db_prefix("altcurrency")." WHERE id>=0 ORDER BY id";
		$result = db_query($sql);	
		if (db_num_rows($result) < 1) {
			output("");
		}else{
			$row = db_fetch_assoc($result);
		}
		output("`@`c`b-=Currency Editor=-`b`c");
		output("<table border=1 cellspacing=0 cellpadding=2 width='100%' align='center'><tr><td>`7`bEdit`b</td><td>`&`bID`b</td><td>`2`bCurrency Name`b</td><td>`6`bGold Value`b</td><td>`5`bGem Value`b</td><td>`@`bAllow in Battle`b</td><td>`@`bHow often found(%)`b</td><td>`@`bMax amount found`b`0</td><td>`4`bAllow Exchange`b`0</td><td>`4`bAllow Purchase`b`0</td></tr>",true);    
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++) {
			$row = db_fetch_assoc($result);
			output("<tr class='".($i%2?"trlight":"trdark")."'>",true);
			rawoutput("<td>[<a href='".$from."op=edit&id=".$row['id']."'>".$edit."</a>|<a href='".$from."op=delete&id=".$row['id']."' onClick='return confirm(\"$delconfirm\");'>".$del."</a>]</td>");
			addnav("", $from."op=edit&id=".$row['id']);
			addnav("", $from."op=delete&id=".$row['id']);    
			output("<td>`&%s</td>",$row['id'],true);
			output("<td>`2%s</td>",$row['name'],true);
			output("<td>`6%s</td>",$row['goldval'],true);    	
			output("<td>`5%s</td>",$row['gemval'],true);
			output("<td>`@%s</td>",($row['battle']?"`2yes":"`4no"),true); 
			output("<td>`@%s</td>",$row['battlepercent'],true);  
			output("<td>`@%s</td>",$row['findmax'],true); 
			output("<td>%s</td>",($row['exchange']?"`2yes":"`4no"),true);
			output("<td>%s</td>",($row['allowbuy']?"`2yes":"`4no"),true);   
			rawoutput("</tr>");
		}    	
		rawoutput("</table>");
		modulehook("altcurrency", array());      
		addnav("Functions");
		addnav("Add a Currency", $from."op=add"); 
		addnav("Refresh List", $from."op=view");
		addnav("Other");	
		addnav("Return to the Grotto", "superuser.php");
		villagenav();
	} elseif ($op=="edit" || $op=="add"){
		require_once("lib/showform.php");
		if ($op=="edit"){
			$sql = "SELECT * FROM ".db_prefix("altcurrency")." WHERE id='$id'";
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
		}else{
			$row = array("id"=>"","name"=>"","goldval"=>"","gemval"=>"","battle"=>"","battlepercent"=>"","findmax"=>"","exchange"=>"","allowbuy"=>"");
		}
		rawoutput("<form action='".$from."op=save' method='POST'>");
		addnav("", $from."op=save");
		showform($editarray,$row);
		rawoutput("</form>");
		addnav("Go Back", $from."op=view");
	} elseif ($op=="save"){
		$id = httppost('id');
		$name = httppost('name');
		$goldval = httppost('goldval');
		$gemval = httppost('gemval');
		$battle = httppost('battle');
		$battlepercent = httppost('battlepercent');
		$findmax = httppost('findmax');
		$exchange = httppost('exchange');
		$allowbuy = httppost('allowbuy');
		if ($id > 0){
			$sql = "UPDATE ".db_prefix("altcurrency")." SET name='$name',goldval='$goldval', gemval='$gemval', battle='$battle', battlepercent='$battlepercent', findmax='$findmax', exchange='$exchange', allowbuy='$allowbuy' WHERE id='$id'";
			output("`6%s `6has been successfully edited.`n`n",$name);		
		} else {
			$sql = "INSERT INTO ".db_prefix("altcurrency")." (name,goldval,gemval,battle,battlepercent,findmax,exchange,allowbuy) VALUES ('$name','$goldval','$gemval','$battle','$battlepercent','$findmax','$exchange','$allowbuy')";
			output("`6The currency `&%s `6has been saved to the database.`n`n",$name);
		}
		db_query($sql);
		
		$currencylist = "";
		$sql = "SELECT name FROM ".db_prefix("altcurrency");
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			$currencylist .= ",".$row['name'].",".$row['name'];
		}
		set_module_setting("currencylist",$currencylist);
		httpset("op", "");	
		addnav("Go Back", $from."op=view");
	} elseif ($op == "delete"){
		$sql = "DELETE FROM ".db_prefix("altcurrency")." WHERE id='$id'";
		db_query($sql);
		output("Currency deleted!`n`n");
		redirect($from."op=view");
		addnav("Go Back", $from."op=view");
		httpset("op", "");
		$currencylist = "";
		$sql = "SELECT name FROM ".db_prefix("altcurrency");
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			$currencylist .= ",".$row['name'].",".$row['name'];
		}
		set_module_setting("currencylist",$currencylist);
	}
?>