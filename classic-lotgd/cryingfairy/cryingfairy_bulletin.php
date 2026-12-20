<?php
	output("`n`c`b`%Lexa's Machine`c`b`n`%");
	$incomplete="Incomplete";
	$finished="`bFinished!`b";
	if (get_module_pref("squares")<get_module_setting("squares")) $wood=$incomplete;
	else $wood=$finished;
	if (get_module_pref("blocks")<get_module_setting("blocks")) $stone=$incomplete;
	else $stone=$finished;
	if (get_module_pref("metal3")<get_module_setting("metal3")) $metal3=$incomplete;
	else $metal3=$finished;
	if (get_module_pref("metal2")<get_module_setting("metal2")) $metal2=$incomplete;
	else $metal2=$finished;
	if (get_module_pref("metal1")<get_module_setting("metal1")) $metal1=$incomplete;
	else $metal1=$finished;
	if (get_module_pref("salve")==6){
		$salven="None";
		$salver="One Jar";
		$salve=$finished;
	}else{
		$salven="One Jar";
		$salver="None";
		$salve=$incomplete;
	}
	if (get_module_pref("jewel")==2){
		$jeweln="None";
		$jewelr="One Jewel";
		$jewel=$finished;
	}else{
		$jeweln="One Jewel";
		$jewelr="None";
		$jewel=$incomplete;
	}
	if (get_module_pref("sand")==10){
		$sandn="None";
		$sandr="One Bucket";
		$sand=$finished;
	}else{
		$sandn="One Bucket";
		if (get_module_pref("sand")>=2) $sandr="Partially Full Bucket";
		else $sandr="None";
		$sand=$incomplete;
	}
	if (get_module_pref("unicorn")==5){
		$unicornn="None";
		$unicornr="One Horn";
		$unicorn=$finished;
	}else{
		$unicornn="One Horn";
		$unicornr="None";
		$unicorn=$incomplete;
	}
	output("`c`b`%Materials Needed to Complete the Machine`b");
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	rawoutput("<tr class='trhead'><td><center>");
	output("Material");
	rawoutput("</center></td><td class='trhead'><center>");
	output("Quantity Needed");
	rawoutput("</center></td><td class='trhead'><center>");
	output("Quantity Received");
	rawoutput("</center></td><td class='trhead'><center>");
	output("Status");
	rawoutput("<center/></td></tr>");
	if (get_module_setting("squares")>0){
		rawoutput("<tr class='trlight'><td><center>");
		output("`qSquares of Wood");
		rawoutput("</center></td><td><center>");
		output("`q%s",get_module_setting("squares")-get_module_pref("squares"));
		rawoutput("</center></td><td><center>");
		output("`q%s",get_module_pref("squares"));
		rawoutput("</center></td><td><center>");
		output_notl("`q%s",$wood);
		rawoutput("<center/></td></tr>");
	}
	if (get_module_setting("blocks")>0){
		rawoutput("<tr class='trdark'><td><center>");
		output("`5Blocks of Stone");
		rawoutput("</center></td><td><center>");
		output("`5%s",get_module_setting("blocks")-get_module_pref("blocks"));
		rawoutput("</center></td><td><center>");
		output("`5%s",get_module_pref("blocks"));
		rawoutput("</center></td><td><center>");
		output_notl("`5%s",$stone);
		rawoutput("<center/></td></tr>");
	}
	if (get_module_setting("metal3")>0){
		rawoutput("<tr class='trlight'><td><center>");
		output("`&Grams of Mithril");
		rawoutput("</center></td><td><center>");
		output("`&%s",get_module_setting("metal3")-get_module_pref("metal3"));
		rawoutput("</center></td><td><center>");
		output("`&%s",get_module_pref("metal3"));
		rawoutput("</center></td><td><center>");
		output_notl("`&%s",$metal3);
		rawoutput("<center/></td></tr>");
	}
	if (get_module_setting("metal2")>0){
		rawoutput("<tr class='trdark'><td><center>");
		output("`QGrams of Copper");
		rawoutput("</center></td><td><center>");
		output("`Q%s",get_module_setting("metal2")-get_module_pref("metal2"));
		rawoutput("</center></td><td><center>");
		output("`Q%s",get_module_pref("metal2"));
		rawoutput("</center></td><td><center>");
		output_notl("`Q%s",$metal2);
		rawoutput("<center/></td></tr>");
	}
	if (get_module_setting("metal1")>0){
		rawoutput("<tr class='trlight'><td><center>");
		output("`)Grams of Iron Ore");
		rawoutput("</center></td><td><center>");
		output("%s",get_module_setting("metal1")-get_module_pref("metal1"));
		rawoutput("</center></td><td><center>");
		output("%s",get_module_pref("metal1"));
		rawoutput("</center></td><td><center>");
		output_notl($metal1);
		rawoutput("<center/></td></tr>");
	}
	rawoutput("<tr class='trdark'><td><center>");
	output("`\$Anesthetic Salve");
	rawoutput("</center></td><td><center>");
	output("`\$%s",$salven);
	rawoutput("</center></td><td><center>");
	output("`\$%s",$salver);
	rawoutput("</center></td><td><center>");
	output_notl("`\$%s",$salve);
	rawoutput("<center/></td></tr>");
	
	rawoutput("<tr class='trlight'><td><center>");
	output("`!Magic Jewel");
	rawoutput("</center></td><td><center>");
	output("`!%s",$jeweln);
	rawoutput("</center></td><td><center>");
	output("`!%s",$jewelr);
	rawoutput("</center></td><td><center>");
	output_notl("`!%s",$jewel);
	rawoutput("<center/></td></tr>");

	rawoutput("<tr class='trdark'><td><center>");
	output("`^Bucket of Sand");
	rawoutput("</center></td><td><center>");
	output("`^%s",$sandn);
	rawoutput("</center></td><td><center>");
	output("`^%s",$sandr);
	rawoutput("</center></td><td><center>");
	output_notl("`^%s",$sand);
	rawoutput("<center/></td></tr>");

	rawoutput("<tr class='trlight'><td><center>");
	output("`#Unicorn Horn");
	rawoutput("</center></td><td><center>");
	output("`#%s",$unicornn);
	rawoutput("</center></td><td><center>");
	output("`#%s",$unicornr);
	rawoutput("</center></td><td><center>");
	output_notl("`#%s",$unicorn);
	rawoutput("<center/></td></tr>");

	rawoutput("</table>");
	output("`n`n`&You now have %s of 150 Possible Points`c",get_module_pref("points"));
	addnav("Back to the Machine","runmodule.php?module=cryingfairy&op=enter");
?>