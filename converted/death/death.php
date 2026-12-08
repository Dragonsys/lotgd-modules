<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function death_getmoduleinfo(){
	$info = array(
		"name"=>"Death",
		"version"=>"2.0.1",
		"author"=>"Night<br>Converted by Eric Baugh",
		"category"=>"Event",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/death/death.zip",
	);
	return $info;
}

function death_install(){
	module_addeventhook("forest", "return 50;");
	module_addeventhook("village", "return 50;");
	module_addeventhook("gardens", "return 50;");
	module_addeventhook("travel", "return 50;");
	return true;
}

function death_uninstall(){
	return true;
}

function death_dohook($hookname,$args){
	return $args;
}

function death_runevent($type){
	global $session;
	$op = httpget('op');
	if ($op==""){
		switch(e_rand(1,2)){
			case 1:
				output("`4As you are exploring the area you find a small vial.  ");
				output("`4It is such a pretty color of red.`n You take out the cork and throw it to the ground.");
				output(" Then you put the vial up to your mounth and drink it down.`n`n");
				output("`\$You feel your blood transforming into magma as acidic juices spew out of your eye balls. ");
				output("You also experience the pain of a thousand flames licking your body.");
				output("`nBefore you know it, you are dead and you loose 15% of your experience!");
				$session['user']['hitpoints']=0;
				$session['user']['experience']=(int)round((int)$session['user']['experience']*0.85);
				addnews("`^%s`6 has been found dead; their blood transformed in to magma and acidic juices flowed freely from their eyes, all during which they were gettting burnt by a thousand flames. ",$session['user']['name']);
				addnav("The Graveyard","graveyard.php");
			break;
			case 2:
				output("`4Whilst you are exploring, you look down and see a small pained message.");
				output("The message says `&'`@Look Up`&'`4.`n So you look up and you scream! A bucket of green adic is falling!");
				output("`nBefore you can run away the bucket of green adic lands on you!`n`n`\$You feel the acid burning away at your flesh, leaving nothing but your skull.");
				output("Your face, your hair everything, is not there anymore!");
				output("`nYou loose 15% of your experience! Next time dont listen to other peoples directions!`n(Did we mention you are dead?)");
				$session['user']['hitpoints']=0;
				$session['user']['experience']=(int)round((int)$session['user']['experience']*0.85);
				addnews("`^%s`6 has been found dead. Their face was not intact, and, close to the body: a bucket was found! It has some remaing acid in it. ",$session['user']['name']);
				addnav("The Graveyard","graveyard.php");
			break;
			}
		}
	}
	function death_run(){
}
