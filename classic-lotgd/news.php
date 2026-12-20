<?php
function News_getmoduleinfo(){
	$info = array(
		"name"=>"news",
		"version"=>"1.0",
		"author"=>"Simon A. Scherr",
		"category"=>"Der kleine Angler",
		"vertxtloc"=>"http://dragonprime.net/users/vokainer",
		"download"=>"http://dragonprime.net/users/vokainer",
		"settings"=>array(
			"News,title",
			"howmuch"=>"How much does Der kleine Angler say?,enum,1500,A Lot,2000,Quite a Bit,2500,Less,3000,Seldom",
			"name"=>"Name,text|`@Der kleine `@Angler",
			),
	);
		return $info;
}                      
                     

function News_install(){
	if (!is_module_active('news')){	
		output("`4Installing Der kleine Angler News.`n");
	}
	module_addhook("village");
	return true;
}

function News_uninstall(){
	output("`4Un-Installing Der kleine Angler News.`n");
	output("Der kleine Angler News deleted.`n");
	return true;
}

function News_dohook($hookname,$args){
	global $session;
	if (get_module_setting('lastupdate') < date("Y-m-d H:i:s")){
		require_once("modules/Angler/newslib.php");
		News_update();
	}
	if (e_rand(1,get_module_setting('howmuch')) < 21){
		require_once("modules/Angler/newslib.php");
		News_News();
	}
	return $args;
}

?>