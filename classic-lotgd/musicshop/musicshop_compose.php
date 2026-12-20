<?php
function musicshop_compose(){
	musicshop_musicheader ();
	$allprefs=unserialize(get_module_pref('allprefs'));
	output("`%'The following music Styles are available for you to learn how to compose:'`n`n");
	addnav("Review Rules","runmodule.php?module=musicshop&op=rules");
	if ($allprefs['nummastered']>0) addnav("Review Completed Studies","runmodule.php?module=musicshop&op=completed");
	addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
	addnav("Choose Music Style");
	if ($allprefs['festival']==0){
		output("`@F`2estival `^M`6usic`n`n");
		addnav("Festival Music","runmodule.php?module=musicshop&op=writefestival");
	}	
	if ($allprefs['madrigal']==0){
		output("`%M`5adrigal `%M`5usic`n`n");
		addnav("Madrigal Music","runmodule.php?module=musicshop&op=writemadrigal");
	}
	if ($allprefs['dirges']==0){
		output("`)Dirges`n`n");
		addnav("Dirges","runmodule.php?module=musicshop&op=writedirges");
	}
	if ($allprefs['symphonies']==0){
		output("`3Symphonies`n`n");
		addnav("Symphonies","runmodule.php?module=musicshop&op=writesymphonies");
	}
	if ($allprefs['sonatas']==0){
		output("`\$S`4onatas`n`n");
		addnav("Sonatas","runmodule.php?module=musicshop&op=writesonatas");
	}
	if ($allprefs['festival']==1 && $allprefs['madrigal']==1 && $allprefs['dirges']==1 && $allprefs['symphonies']==1 && $allprefs['sonatas']==1){
		output("`%'Oh, I see you've mastered all the composition styles in the `%M`4usic `%S`4hop`%.");
		output("Would you like to try one of our other studies?'");
	}
	addnav("Choose Another Area of Study");
	addnav("Learn Performance","runmodule.php?module=musicshop&op=practice");
	addnav("Learn Instrument Making","runmodule.php?module=musicshop&op=build");
}
?>