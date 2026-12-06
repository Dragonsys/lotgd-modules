<?php
	if ($session['user']['location'] == get_module_setting("cluesloc") && get_module_setting("left")>=0) {
		tlschema($args['schemas']['marketnav']);
		addnav($args['marketnav']);
		tlschema();
		addnav("Hoan's Detective Agency","runmodule.php?module=clues");
	}
	if (get_module_setting("scroll")==1 && get_module_pref("solved")==0 && $session['user']['location'] == get_module_setting("cluesloc")){
		rawoutput("<marquee height=\"15\" width=\"100%\" onMouseover=\"this.stop()\" onMouseout=\"this.start()\" direction=left scrollamount=\"5\" style=\"Filter:Alpha(Opacity=50, FinishOpacity=100, Style=1, StartX=0, StartY=100, FinishX=0, FinishY=0); text-align:center\"><font class=body>");
		output("`n");
		output("`b`@ATTENTION! One of the King's Aides has been assaulted. Report to `^Hoan's Detective Agency`@ to learn how to help solve the mystery!`b");
		rawoutput("</font><br></marquee>");
		output("`n");
	}
?>