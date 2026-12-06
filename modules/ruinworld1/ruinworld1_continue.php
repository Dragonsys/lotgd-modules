<?php
function ruinworld1_continue(){
	global $session;
	$dks=$session['user']['dragonkills'];
	$level=$session['user']['level'];
	$weapon1=get_module_setting("weapon1");
	$shopname=get_module_setting("shopname");
	$allprefs=unserialize(get_module_pref('allprefs'));
	output("`b`c`&%s`b`c`n",$shopname);
	output("`@You wander over to the counter and stare blankly at the store clerk. He looks like a rough and tumble type of guy.  I don't think you should mess with him.");
	output("`n`nHe looks you over but surprisingly doesn't seem very concerned about your appearance.");
	output("`n`n`#'You must be one of those `iRennaisance Festival`i types. Whatever floats your boat.  What can I do for you?'`n`n");
	addnav("Examine");
	addnav(array("%s",$weapon1),"runmodule.php?module=ruinworld1&op=buy&id=1");
	for ($i = 2; $i < 7; $i++){
		if (get_module_setting("goldw".$i)>0 && $level>=get_module_setting("levelw".$i) && $dks>=get_module_setting("dkw".$i)) addnav(array("%s",get_module_setting("weapon".$i)),"runmodule.php?module=ruinworld1&op=buy&id=$i");
	}
	$wname=translate_inline("`bName`b~~~~~~~~~~~~~~~~~~~~~");
	$wcost=translate_inline("`bPrice`b");
	//table heading
	rawoutput("<table border='0' cellpadding='0' align='center'>");
	rawoutput("<tr class='trhead'><td>");
	output_notl($wname);
	rawoutput("</td><td><center>");
	output_notl($wcost);
	rawoutput("</center></td></tr>");
	//Weapon 1
	rawoutput("<tr class='trlight'><td>");
	rawoutput("<a href='runmodule.php?module=ruinworld1&op=buy&id=1'>");
	addnav("","runmodule.php?module=ruinworld1&op=buy&id=1");
	output_notl("%s",$weapon1);
	rawoutput("</a>");
	rawoutput("</td><td align='right'>");
	output_notl("`@100 Dollars");
	rawoutput("</td></tr>");
	for ($i = 2; $i < 7; $i++){
		if (get_module_setting("goldw".$i)>0 && $level>=get_module_setting("levelw".$i) && $dks>=get_module_setting("dkw".$i)){
			rawoutput("<tr class='trlight'><td>");
			rawoutput("<a href='runmodule.php?module=ruinworld1&op=buy&id=$i'>");
			addnav("","runmodule.php?module=ruinworld1&op=buy&id=$i");
			output_notl("%s",get_module_setting("weapon".$i));
			rawoutput("</a>");
			rawoutput("</td><td align='right'>");
			$dollar=$i*100+100;
			output("`@%s Dollars",$dollar);
			rawoutput("</td></tr>");
		}
	}
	rawoutput("</table>");
	addnav("Other");
	if ($allprefs['purchased']==1) addnav(array("`0More %s`0 Practice",$session['user']['weapon']),"runmodule.php?module=ruinworld1&op=practice");
}
?>