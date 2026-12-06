<?php
function ramiusnpc_update(){
	set_module_setting('lastupdate',date("Y-m-d H:i:s",strtotime("+ 300 seconds")));
	$sqlz2="UPDATE ".db_prefix("accounts")." SET laston = '".date("Y-m-d H:i:s",strtotime("+ 300 seconds"))."', alive = '0', loggedin = '1', lasthit = '".date("Y-m-d H:i:s",strtotime("+ 300 seconds"))."', location = 'The Shades', hitpoints = '1000' WHERE acctid = '".get_module_setting('npcid')."'";
	mysql_query($sqlz2) or die(db_error(LINK));
	$sqlz2 = "DELETE FROM ".db_prefix("mail")." WHERE msgto='".get_module_setting('npcid')."'";
	mysql_query($sqlz2) or die(db_error(LINK));
}

function ramiusnpc_comment(){
	global $session,$texts;
	//now lets say something
	$howmuch = e_rand(1,get_module_setting('howmuch'));
	//setup commentary array
	$k = e_rand(1,42);
	$sayit = array(
				1=>get_module_setting('comment1'),
				2=>get_module_setting('comment2'),
				3=>get_module_setting('comment3'),
				4=>"You again?",
				5=>"Just because it's ".get_module_setting('weather','weather')." up there, doesn't mean it's not hot as heck down here.",
				6=>"I need a vacation.",
				7=>"Curses!",
				8=>"I told you not to wiz on the electric fence.",
				9=>":: makes flames jump back and forth between his palms.",
				10=>":: Laughs at your mortal soul.",
				11=>":: trips an imp that tried to scuttle past him.",
				12=>"Get a life!  Literally!",
				13=>"Ok, who wants to go back to the living world?",
				14=>"Too much talking in here and not enough screaming in agony.",
				15=>"I think red is my favorite color, right after black.",
				16=>":: laughs and points at ".$session['user']['name'].".",
				17=>":: wishes he didn't get Valhalla's left overs.",
				18=>"I have this great recipe for grilled farmboy.",
				19=>"I need to get out of this place.",
				20=>"Alright, who left the door to the above open?  you're going to let the cold air in.",
				21=>"Someone go feed Cerberus.",
				22=>":: Throws Cerberus a farmboy bone.",
				23=>"Why does Valhalla get all the smart ones?",
				24=>"Quit standing around and go torment something.",
				25=>"Is it that hard to stay alive?",
				26=>":: admires his collection of souls.",
				27=>":: glances at ".$session['user']['name'].".",
				28=>":: goes swimming in lava.",
				29=>":: puts a kick-me sign on ".$session['user']['name']."'s `&back.",
				30=>":: looks at ".$session['user']['name']."'s ".$session['user']['weapon']." and shakes his head.",
				31=>"You want to see me blow smoke out of my ears ".$session['user']['name']."?",
				32=>"I love the smell of burned farmboy in the morning.",
				33=>"Someone get ".$session['user']['name']."  ".($session[user][sex]?"her":"his")." usual bath of fire ready.",
				34=>"if I had a quarter for every time ".$session['user']['name']." tripped and died in the forest...",
				35=>"I made a suit of flames just for you, ".$session['user']['name'].".",
				36=>"::pokes ".$session['user']['name'],
				37=>"".$session['user']['name']."  doesn't know how to do good deeds - but then again ".($session[user][sex]?"she":"he")." doesn't know how to ties ".($session[user][sex]?"her":"his")." own shoes.",
				38=>"".$session['user']['name'].", what is it with you and dying?",
				39=>"Ah ".$session['user']['name'].", I hope your ride wasn't pleasant.",
				40=>"Atleast ".$session['user']['name']." isn't here.  Nevermind.",
				41=>"".$session['user']['name'].", go haunt something.",
				42=>"Hey ".$session['user']['name'].", do you like it down here or something?",
				);
	//end setup commentary array
		mysql_query("INSERT INTO ".db_prefix("commentary")." (postdate,section,author,comment) VALUES (now(),'shade','".get_module_setting('npcid')."',\"".$sayit[$k]."\")");
}
?>