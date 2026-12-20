<?php
function gemsdemon_getmoduleinfo(){
	$info = array(
	"name"=>"Gems Demon",
	"version"=>"1.0",
	"author"=>"Pulni4kiya",
	"category"=>"Graveyard",
	"description"=>"Allows dead players to exchange gems for favor.",
	"settings"=> array(
		"The Gems Demon,title",
		"favor"=>"How much favor does a user recieve per gem?,int|15",
		),
	);
	return $info;
}

function gemsdemon_install(){
	module_addhook("shades");
	return true;
}
function gemsdemon_uninstall(){
	return true;
}

function gemsdemon_dohook($hookname,$args){
	switch($hookname){
    case "shades":
    	addnav("Places");
      addnav("The Gems Demon","runmodule.php?module=gemsdemon");
      break;  
	}
	return $args;
}

function gemsdemon_run(){
	global $session;
	$favor = get_module_setting("favor");
	$op = httpget('op');
	page_header("The Gems Demon");
	output("`c<font size='+1'>`3Exchange gems for favor</font>`c`n",true);
	addnav("","runmodule.php?module=gemsdemon&op=sell");
	addnav("Return to the Shades","shades.php");
	if ($op=="sell") {
		$gems = abs((int)httppost('gems'));
		if ($gems >= 1)	{
			if ($session['user']['gems'] >= $gems) {
				$session['user']['gems'] -= $gems;
				$session['user']['deathpower'] += $favor*$gems;
				output("The demon calls Ramius and tells him that you're quite a favourable guy. (or sth. like that)`n");
			}
			else output("You can't exchange more gems than you have.`n");
		}
		else output("You must enter a positive number in the box below.`n");
	}
	if ($op=="") output("The demon is exchanging gems for favor.`n");
	output("How many gems would you like to give to the demon?`n");
	rawoutput("<form action='runmodule.php?module=gemsdemon&op=sell' method='POST'>");
	rawoutput("<input name='gems'>");
	$sell = translate_inline("Sell");
	rawoutput("<input type='submit' class='button' value='$sell'>");
	rawoutput("</form>");
	page_footer();
}
?>