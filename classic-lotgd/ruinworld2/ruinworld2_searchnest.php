<?php
function ruinworld2_searchnest(){
	global $session;
	output("`#`c`bPterodactyl Nest`c`b`n`3");
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['pteronest']==0){
		if ($allprefs['pterofight']==1){
			output("Knowing that the pterodactyl has been defeated gives you a chance to look through the nest pretty thoroughly.");
			output("However, as soon as you're starting to feel comfortable, you hear another pterodactyl squawking! Oh no! It must be the mate!");
		}else output("You realize that there's not much time... That pterodactyl could be back any minute!  After a quick search you find several things you could take.");
		output("You'll only have a chance to pick one.");
		output("`n`nWhat will you take?");
		if (get_module_setting("pterogold")>0){
			output("`n`n`c`^Pouch of Gold`c");
			addnav("Pouch of Gold","runmodule.php?module=ruinworld2&op=pouchgold");		
		}
		if (get_module_setting("pterogem")>0){
			output("`c`%Pouch of Gems`c");
			addnav("Pouch of Gems","runmodule.php?module=ruinworld2&op=pouchgems");
		}
		output("`c`QPterodactyl Egg`c");
		addnav("Pterodactyl Egg","runmodule.php?module=ruinworld2&op=pterodactylegg");
		addnav("Leave the Nest","runmodule.php?module=ruinworld2&op=exit");	
	}else{
		output("You try to search through the nest for anything of value.  However, this nest has been picked clean.");
		$chance=e_rand(1,4);
		if (get_module_pref("pterofight")==0 && $chance==4){
			require_once("modules/ruinworld2/ruinworld2_func.php");
			ruinworld2_ptero();
			blocknav("runmodule.php?module=ruinworld2&op=exit");
		}
		addnav("Leave the Nest","runmodule.php?module=ruinworld2&op=exit");
	}
}
?>