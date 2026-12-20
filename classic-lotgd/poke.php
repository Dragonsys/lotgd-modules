<?php
/**
	Bug fixed by MarcTheSlayer

	01/07/09 - v0.10
	+ Fixed a couple of bugs made slight changes to the code.
*/
function poke_getmoduleinfo()
{
	$info = array(
		"name" => "Poke",
		"author" => "`QJosh Elwell`0 - `i`&S`7anctum`i `@from an idea by `#Eragonlive.com",
		"version" => "0.10",
		"category" => "General",
		"description" => "Poke Players, will send mail saying You've Been Poked",
		"download" => "http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1047",
		"settings"=>array(
			"Poking Settings,title",
				"maxpokes"=>"Max Pokes a Day,int|5",
				"timespoked"=>"Show how many times user has been poked in bio?,bool|1"
		),
		"prefs" => array(
			"poked"=>"Times Player has Poked others today.,int|0",
			"pokinghistory"=>"Last Players Poked,viewonly",
			"beenpoked"=>"Times player has been poked,int|0",
		),
	);
	return $info;
}
function poke_install()
{
	module_addhook("bioinfo");
	module_addhook("newday");
	module_addhook("biostat");
	return true;
}
function poke_uninstall()
{
	return true;
}
function poke_dohook($hookname,$args)
{
	global $session;
	switch ($hookname)
	{
		case "bioinfo":
			$ret = $args['return_link'];
			$char = $args['login'];
			$id = $args['acctid'];
			addnav("Poke User", "runmodule.php?module=poke&id=$id&char=$char&ret=$ret");
		break;
		case "newday":
			clear_module_pref("poked");
		break;
		case "biostat":
			if( get_module_setting("timespoked") )
			{
				$beenpoked = get_module_pref('beenpoked','poke',$args['acctid']);
				output("`^Times Been Poked: `@%s`0`n", $beenpoked);
			}
		break;
	}
	return $args;
}
function poke_run()
{
	global $session;

	page_header("Poke!");

	$history = unserialize(get_module_pref("pokinghistory"));
	if( !is_array($history) )
	{
		$history=array();
	}

	$ret = httpget('ret');
	$char = httpget('char');
	$id = httpget('id');

	$poked = get_module_pref("poked");

	if( $poked >= get_module_setting("maxpokes") )
	{
		output("Sorry you have poked the max amount of times today!!");
	}
	elseif( $id == $session['user']['acctid'] )
	{
		output("`^You cannot poke yourself!");
		addnews("%s `^was seen trying to poke themself!!`0", $session['user']['name']);
	}
	elseif( in_array($id,$history) )
	{
		output("You already poked this person!");
	}
	else
	{
		output('`n`#You give them a right good poke!`0`n');

		$beenpoked = get_module_pref("beenpoked",false,$id);
		$poked++;
		$beenpoked++;

		set_module_pref("poked",$poked);
		if( count($history) >= get_module_setting("maxpokes") )
		{
			array_shift($history); 
		}
		array_push($history,$id);
		set_module_pref("pokinghistory",serialize($history));
		set_module_pref("beenpoked",$beenpoked,false,$id);

		require_once("lib/systemmail.php");
		$subject = sprintf_translate("`^Poke!`0");
		$body = sprintf_translate("`^You have been poked by %s`^!!!.", $session['user']['name']);
		systemmail($id,$subject,$body,$session['user']['acctid']);
	}

	addnav("Return","bio.php?char=$char&ret=$ret");
	page_footer();
}
?>