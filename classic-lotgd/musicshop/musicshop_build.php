<?php
function musicshop_build(){
	musicshop_musicheader ();
	$allprefs=unserialize(get_module_pref('allprefs'));
	output("`%'The following instruments are available for you to learn how to make:'`n`n");
	addnav("Review Rules","runmodule.php?module=musicshop&op=rules");
	if ($allprefs['nummastered']>0) addnav("Review Completed Studies","runmodule.php?module=musicshop&op=completed");
	addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
	addnav("Choose an Instrument");
	if ($allprefs['mlute']==0){
		output("`^Lute`n`n");
		addnav("Make a Lute","runmodule.php?module=musicshop&op=makelute");
	}	
	if ($allprefs['mfiddle']==0){
		output("`!Fiddle`n`n");
		addnav("Make a Fiddle","runmodule.php?module=musicshop&op=makefiddle");
	}
	if ($allprefs['mbagpipes']==0){
		output("`\$B`@a`\$g`@p`\$i`@p`\$e`@s`n`n");
		addnav("Make Bagpipes","runmodule.php?module=musicshop&op=makebagpipes");
	}
	if ($allprefs['mflute']==0){
		output("`#Flute`n`n");
		addnav("Make a Flute","runmodule.php?module=musicshop&op=makeflute");
	}
	if ($allprefs['mkettledrums']==0){
		output("`%Kettledrums`n`n");
		addnav("Make Kettledrums","runmodule.php?module=musicshop&op=makekettledrums");
	}
	if ($allprefs['mlute']==2 && $allprefs['mfiddle']==2 && $allprefs['mbagpipes']==2 && $allprefs['mflute']==2 && $allprefs['mkettledrums']==2){
		output("`%'Oh, I see you've mastered creating all our instruments in the `%M`4usic `%S`4hop`%.");
		output("Perhaps you'd like to try one of our other studies.'");
	}
	addnav("Choose Another Area of Study");
	addnav("Learn Performance","runmodule.php?module=musicshop&op=practice");
	addnav("Learn Composition","runmodule.php?module=musicshop&op=compose");	
}
?>