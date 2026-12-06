<?php

$op = httpget('op');
$mode = httpget('mode');

if($mode == "hof") {
	require "modules/altcurrency/altcurrency_hof.php";
} elseif ($mode == 'editor') {
	require "modules/altcurrency/altcurrency_editor.php";
} elseif ($mode == "exchange") {
	require "modules/altcurrency/altcurrency_exchange.php";
} else {
	//should not be here redirect to village
	redirect("village.php");
}
page_footer();

function altcurrency_buildlist() {
	$currencylist = get_module_setting("currencylist",'altcurrency');
	if (!$currencylist){
		$currencylist = "";
		$sql = "SELECT name FROM ".db_prefix("altcurrency");
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			$currencylist .= ",".$row['name'].",".$row['name'];
		}
		set_module_setting("currencylist",$currencylist,'altcurrency');
	}
	return $currencylist;
}
//these functions will evolve to include userid.....
function altcurrency_adjustup($currency,$amt){
	set_module_pref($currency,get_module_pref($currency,'altcurrency') + $amt,'altcurrency');
}

function altcurrency_adjustdown($currency,$amt){
	set_module_pref($currency,get_module_pref($currency,'altcurrency') - $amt,'altcurrency');
}

function altcurrency_checkamt($currency){
	$amt = get_module_pref($currency,'altcurrency');
	return $amt;
}
?>