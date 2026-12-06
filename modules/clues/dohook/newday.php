<?php
	$victim=array("","Palace Guard","Tax Collector","Archbishop","Regent","Royal Cartographer");
	$who=get_module_setting("who");
	if (get_module_pref("user_newday")==1){
		if (get_module_setting("left")>0){
			if (get_module_pref("start")==0){
				output("`n`n`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c`b`@The King's `%%s`@ has been assaulted. Report to Hoan's Detective Agency in %s to learn how to help solve the mystery!`b`n`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c",$victim[$who],get_module_setting("cluesloc"));
			}elseif (get_module_pref("solved")==0){
				output("`n`n`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c`b`@The King's `%%s`@ has been assaulted. Your help is still needed to solve the mystery.`b`n`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c",$victim[$who]);
			}
		}elseif (get_module_setting("left")==0){
			output("`n`n`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c`b`@The mystery of the assault on the King's `%%s`@ has been solved! Report to Hoan's Detective Agency in %s for more details!`b`n`c`2~`3~`2~`3~`2~`3~`2~`3~`2~`3~`c",$victim[$who],get_module_setting("cluesloc"));
		}
	}
?>