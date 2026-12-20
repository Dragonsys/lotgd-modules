<?php
	page_header("Beach Resort");
	output("`n`c`b`^The Beach`b`c`^`n");
	if (get_module_pref("sand")==0){
		output("You find a nice place on the beach and grab a bucket.  Soon enough, you're bucket's overfilling with sand.  `%Lexa`^ will be very pleased when you return with this task completed so easily!");
		increment_Module_pref("sand",1);
	}elseif (get_module_pref("sand")%2==1){
		output("You're too sick of sand to gather anymore today.  Come back tomorrow.");
	}else{
		output("You decide that you actually need the best quality sand to please `%Lexa`^ so you carefully sort through the sand.`n`n");
		increment_module_pref("sand",1);
		if (get_module_pref("sand")==9){
			output("You finally gather enough to fill your bucket.  Excellent job! Now back to `%Lexa`^ to show her what you've accomplished.");
		}else{
			output("You gather a nice pile and put it in your bucket.  It's filling up nicely; but it's not full yet.  You'll have to do some more gathering tomorrow.");
		}
		increment_module_pref("points",1);
		output("`n`n`n`c`&You gain 1 quest point!`n");
		output("You now have %s of 150 Possible Points`c",get_module_pref("points"));
	}
	addnav("Return to the Beach Resort","runmodule.php?module=beach");
?>