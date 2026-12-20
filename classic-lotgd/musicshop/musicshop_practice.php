<?php
function musicshop_practice(){
	musicshop_musicheader ();
	$allprefs=unserialize(get_module_pref('allprefs'));
	output("`%'The following instruments are available for you to study:'`n`n");
	addnav("Review Rules","runmodule.php?module=musicshop&op=rules");
	if ($allprefs['nummastered']>0) addnav("Review Completed Studies","runmodule.php?module=musicshop&op=completed");
	addnav("Back to the Storefront","runmodule.php?module=musicshop&op=music");
	addnav("Choose an Instrument");
	if ($allprefs['plute']==0){
		output("`^Lute`n`n");
		addnav("Play the Lute","runmodule.php?module=musicshop&op=learnlute");
	}	
	if ($allprefs['pfiddle']==0){
		output("`!Fiddle`n`n");
		addnav("Play the Fiddle","runmodule.php?module=musicshop&op=learnfiddle");
	}
	if ($allprefs['pbagpipes']==0){
		output("`\$B`@a`\$g`@p`\$i`@p`\$e`@s`n`n");
		addnav("Play Bagpipes","runmodule.php?module=musicshop&op=learnbagpipes");
	}
	if ($allprefs['pflute']==0){
		output("`#Flute`n`n");
		addnav("Play the Flute","runmodule.php?module=musicshop&op=learnflute");
	}
	if ($allprefs['pkettledrums']==0){
		output("`%Kettledrums`n`n");
		addnav("Play Kettledrums","runmodule.php?module=musicshop&op=learnkettledrums");
	}
	if ($allprefs['plute']==2 && $allprefs['pfiddle']==2 && $allprefs['pbagpipes']==2 && $allprefs['pflute']==2 && $allprefs['pkettledrums']==2){
		output("`%'Oh, I see you've mastered playing all our instruments in the `%M`4usic `%S`4hop`%.");
		output("Perhaps you'd like to try one of our other studies.'");
	}
	addnav("Choose Another Area of Study");
	addnav("Learn Instrument Making","runmodule.php?module=musicshop&op=build");
	addnav("Learn Composition","runmodule.php?module=musicshop&op=compose");	
}
?>