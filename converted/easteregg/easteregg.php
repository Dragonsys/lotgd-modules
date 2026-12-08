<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Easter Egg
// Robert of maddrio.com
// 16April2006

function easteregg_getmoduleinfo(){
	$info = array(
		"name"=>"Easter Egg",
		"version"=>"2.0.1",
		"author"=>"`2Robert`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials - Holiday",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/easteregg/easteregg.zip",
		"description"=>"Designed to be active on Easter Sunday",
		"settings"=>array(
			"Easter Egg - Settings,title",
			"daystart"=>"What day is Easter this year - event is active? (date and time such as 2006-04-16 00:00:00),string|2006-04-16 00:00:00",
			"daylasts"=>"How long does this event last (such as 24 hours or 2 days),string|24 hours",
			"mingold"=>"Min gold easter bunny pays,range,5,100,5|25",
			"maxgold"=>"Max gold easter bunny pays ,range,25,500,25|100",
			"findgem"=>"Rare chance - they find how many gems instead,range,1,100,1|1",
		),
	);
	return $info;
}

function easteregg_install(){
	module_addeventhook("forest","return 100;");
	return true;
}

function easteregg_uninstall(){
	return true;
}

function easteregg_dohook($hookname,$args){
	return $args;
}

function easteregg_runevent($type){
	global $session;
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:easteregg";
	$op = httpget('op');
	$mingold=(int)get_module_setting("mingold");
	$maxgold=(int)get_module_setting("maxgold");
	$findgem=(int)get_module_setting("findgem");
	$rand=(int)e_rand($mingold,$maxgold);

	if ($op=="" || $op=="search"){
	output("`n`n`2 What the heck!? ");
	output("`n`n You come upon a very brightly colored egg lying upon the ground. ");
	output("`n`n`7 mmmmmm ...what riches if any are in this egg? You think to yourself. ");
	output("`n`n`& What will you do?"); 
	addnav("the Easter Egg"); 
	addnav("(P) Pick it up", $from."op=pick"); 
	addnav("(L) Leave it there", $from."op=dont");
}elseif ($op=="pick"){
	$start = strtotime((string)get_module_setting("daystart"));
	$end = $start === false ? false : strtotime((string)get_module_setting("daylasts"), $start);
	$now = time();

	if ($start !== false && $end !== false && $start <= $now && $end >= $now) {
	$session['user']['specialinc'] = "";
	output("`n`n`2 Curiosity has the best of you. You pick up the brightly colored egg "); 

	switch(e_rand(1,10)){ 
		case 1: 
		output("`n`n which suddenly breaks and inside you find `%%s gem`2! ",$findgem); 
		$session['user']['gems']+=$findgem; 
		debuglog(" got `^$findgem gem `0from the easter egg");
		break;
		case 2: case 3: case 4: case 5: case 6: case 7: case 8: case 9: case 10:
		output("`n`n and are surprised by a rather large bunny rabbit! ");
		output("`n`n`6  Thank you for finding the egg I have dropped. "); 
		output("`n`n Children everywhere will be disappointed if I had lost one.`2 It says. "); 
		output("`n`n`6 Please accept these %s coins as my thank you`2. ",$rand); 
		output("`n`n`2 You still are speechless as the bunny takes the egg from your hand "); 
		output("`n`n places a few coins in it and walks back into the forest."); 
		output("`n`n`7 You are so astounded by this event, you cant believe what has just happened.");
		$session['user']['gold']+=$rand;
		debuglog(" got $rand gold from the easter bunny in forest `0");
		break; 
		} 
	}else{ 
	output("`n`n`2 You pick up the brightly colored egg and look at it."); 
	output("`n`n There appears to be nothing special about it, just a painted egg!"); 
	output("`n`n Sure does look nice ..you think to yourself. ");
	output("`n`n Having no use for a colored egg, you place it back on the ground, "); 
	output("`n`n hoping whoever lost it will return to retrieve it. ");  
	} 
}else{ 
	output("`n`n`2 Not wanting to bother with silly brightly colored eggs that `n`n appear out of nowhere and have nothing to do with dragon slaying, ");
	output("`n`n you walk away ...never to know what you just missed! ");
}
}

function easteregg_run(){
}
