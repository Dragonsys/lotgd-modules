<?php
function ruinworld2_shamannavs (){
	$allprefs=unserialize(get_module_pref('allprefs'));
	addnav("Questions");
	if ($allprefs['cavevisit']==1 && $allprefs['haslight']==0) addnav("A Light Source","runmodule.php?module=ruinworld2&op=c&op2=shamlight");
	addnav("Dinosaurs","runmodule.php?module=ruinworld2&op=c&op2=shamdino");
	addnav("How to Leave","runmodule.php?module=ruinworld2&op=c&op2=shamleave");
	addnav("People of the Land","runmodule.php?module=ruinworld2&op=c&op2=shampeople");
	addnav("The Flowers in the Plains","runmodule.php?module=ruinworld2&op=c&op2=shamflowers");
	addnav("Other");
	addnav("Attack the Old Shaman","runmodule.php?module=ruinworld2&op=c&op2=attsham");
	addnav("Pick Flowers","runmodule.php?module=ruinworld2&op=c&op2=pickfl");
	addnav("Leave the Plain","runmodule.php?module=ruinworld2&op=c&op2=continue");
}
function ruinworld2_gemtrade(){
	global $session;
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['gemtrade']==0){
		if ($session['user']['gold']>0) output("`3You pull out some `^gold`3 and show it. It's clear that your `^gold`3 is not useful currency here.`n`n");
		if ($session['user']['gems']>0) output("`3You show some of your `%gems`3. It seems like that is a currency that would be useful here.`n`n");
		$allprefs['gemtrade']=1;
		set_module_pref('allprefs',serialize($allprefs));
	}
}
function ruinworld2_ptero(){
	output("As you search, you're attack by the Pterodactyl!!");
	$allprefs=unserialize(get_module_pref('allprefs'));
	$allprefs['pterofight']=2;
	set_module_pref('allprefs',serialize($allprefs));
	addnav("Fight the Pterodactyl","runmodule.php?module=ruinworld2&op=attack");
}
?>