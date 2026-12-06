<?php
function circulum_dwcoffer_getmoduleinfo(){
	$info = array(
	    "name"=>"Circulum Vitae - Dwellings Coffer Emptier",
		"description"=>"Empties the coffers of the dwellings a character may have, but leaves the dwelling untouched.",
		"version"=>"1.0",
		"author"=>"`#Roman Koellges (Dilbert166), based on `4Circulum Vitae - Additional Turns`0 by `4Oliver Brendel`0",
		"category"=>"Circulum Vitae",
		"download"=>"",
		"requires"=>array(
			"circulum" => "`4Circulum Vitae, Oliver Brendel",
			)
		);
    return $info;
}



function circulum_dwcoffer_install() {
	module_addhook("circulum-chosen");
	return true;
}

function circulum_dwcoffer_uninstall() {
  return true;
}

function circulum_dwcoffer_dohook($hookname, $args) {
	global $session;
		switch($hookname) {
			case "circulum-chosen":
				$dw=db_prefix("dwellings");
				$sql="update $dw set gold = 0, gems = 0 where ownerid = " .$session['user']['acctid'];
				db_query($sql);
				break;
			}
	return $args;
}
?>