<?php
function uno_getmoduleinfo(){
	$info=array(
		"name"=>"UNO",
		"version"=>"1.4.4",
		"author"=>"`%Simon Welsh`0`nLoosely based on the unobot in #uno and wordpython by `2Oliver Brendel",
		"category"=>"Games",
		"vertxtloc"=>"http://simon.geek.nz/",
		"override_forced_nav"=>true,
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=975",
		"settings"=>array(
			"Uno - Settings,title",
			"fee"=>"Fee for this game?,int|50",
			"maxplayers"=>"How many players are allowed for this game? (Server performance),range,2,10,1|10",
			"minplayers"=>"How many players are necessary for this game?,range,2,10,1|3",
			"gamename"=>"How is this game called in the parlor?,text|UNO",
			"allowbuild"=>"Allow draw twos/fours to build up?,bool|1",
			"i.e. player A plays a D2. If set to yes player B can play another D2 on top making player C draw 4 unless player C can play a D2 on top.,note",
		),
		"requires"=>array(
			"playergames"=>"1.0|`2Oliver Brendel, http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=119",
		), 
	);
	return $info;
}
function uno_install(){
	module_addhook("parlorgames");
	return true;
}
function uno_uninstall(){
	return true;
}
function uno_dohook($hookname,$args){
	switch ($hookname) {
		case "parlorgames":
			$merge=array("fee"=>get_module_setting("fee"),"module"=>"uno","name"=>translate_inline("UNO - The fun card game"));
			array_push($args,$merge);
			addnav(array("How to play %s",get_module_setting("gamename")),"runmodule.php?module=uno&op=faq",false,true);
			break;
	}
	return $args;
}
function uno_run(){
	$op = httpget("op");
	if($op != "faq"){
		require_once "lib/forcednavigation.php";
		do_forced_nav(false, false);
		addnav("Help");
		addnav("How to play","runmodule.php?module=uno&op=faq",false,true);
		require_once "modules/playergames/func.php";
		require_once "modules/uno/func.php";
		require_once "modules/uno/run.php";
		uno_run_private();
	}else{
		require_once "modules/uno/faq.php";
		uno_faq_private();
	}
}
?>
