<?php
function toadtemple_getmoduleinfo(){
	$info = array(
		"name" =>"Toad Temple",
		"version" =>"1.0",
		"author" =>"`@`bMinato`b`0",
		"category" =>"Village",
		"settings" =>array(
			"Toad Temple Settings,title",
			"toadtemplelocation"=>"Where does the Toad Temple appear,location|".getsetting("villagename", LOCATION_FIELDS),
			"gemoffering"=>"Price to give Gem offering:,int|50",
			"goldoffering"=>"Price to give Gold offering:,int|50000",
			"meditationturns"=>"Number of Turns it costs to Meditate:,int|10",
		),
	);
	return $info;
}

function toadtemple_install(){
	module_addhook("village");
	return true;
}

function toadtemple_uninstall(){
	return true;
}

function toadtemple_dohook($hook,$args){
	global $session;
	switch($hook){
		case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == get_module_setting("toadtemplelocation")) {
				set_module_setting("toadtemplelocation", $args['new']);
			}
		}
		break;
	case "village":
			if ($session['user']['location'] == get_module_setting("toadtemplelocation")) {
			tlschema ($args['schemas']['othernav']);
			addnav("Village Gates");
			tlschema();
			addnav("`@The Temple of `qT`Qo`qa`Qd`qs","runmodule.php?module=toadtemple&op=templeentrance");
			output("`@`nYou have discovered the entrance of a Great Temple with a massive `7stone `qtoad`@ on top of it! This must be the fabled Temple of the Toads!");
		break;
	}
}
	return $args;
}

function toadtemple_run(){
	global $session;
	page_header("The Temple of Toads");
	$op = httpget('op');
	$turnmeditationcost=get_module_setting("meditationturns");
	$gemofferingtotal=get_module_setting("gemoffering");
	$goldofferingtotal=get_module_setting("goldoffering");
if ($op == "templeentrance"){
		output("`@You climb the stone stairs, working your way up to the top of the mountain, to finally arrive at the Temple of the Toads. Inside is a grand hall with many columns and a large statue of a toad at the very back. In front of it are two golden offering plates.");
		output("`@`n`nMany toads of various sizes and colors hop around warbling words at each other... Yes.. You did just hear them talking. These toads are highly intellegent!");
		addnav("Options");
		addnav("Explore the Toad Temple","runmodule.php?module=toadtemple&op=worship");
		addnav("Desecrate the Toad Temple","runmodule.php?module=toadtemple&op=desecrate");
		addnav("Leave the Temple");
		villagenav();
	}
if ($op == "worship"){
		output("`@After walking around a bit, you respectfully approach the large statue of the toad and reverently drop to your knees alongside many toads to pay homage to it. After granting the toad statue its due honor, you get back up off of your knees and take a closer look at the two golden offering plates.`n`n");
		output("`@There is a sign nearby with painted calligraphy characters: `6Gold `@Donation - `^%s`@, `5Gems `@Donation - `^%s`@.`n`n", $goldofferingtotal, $gemofferingtotal);
		output("`@`nThere is a large thrown to the right of the toad statue, a massive and very old toad sits upon it.`n`n");
		require_once("lib/commentary.php");
			addcommentary();
			viewcommentary("Temple of Toads", "Many people worship nearby,", 25, "worships");
		addnav("Approach the Throne");
		addnav("Speak to the Old Toad","runmodule.php?module=toadtemple&op=oldtoad");
		addnav("Offerings");
		addnav("Give an offering of `^Gold","runmodule.php?module=toadtemple&op=templegivegold");
		addnav("Give an offering of `5Gems","runmodule.php?module=toadtemple&op=templegivegem");
		addnav("Meditate");
		addnav("Meditate Under the Statue","runmodule.php?module=toadtemple&op=meditate");
		addnav("Leave the Temple");
		villagenav();
	}
if ($op == "desecrate"){
		page_header("You fool!");
		output("`$ As soon as you attempt to desecrate this holy place a screaming horde of toads hop out of the shadows with large white knives and pile you under, stabbing you hundreds of times, your blood running all over the altar. `n");
		addnews("%s `$ was stabbed nearly to death for commiting a crime of violence against the `QToad Statue`$ in the `@Temple of the `qT`Qo`qa`Qd`qs`$ !`0",$session['user']['name']);
		$session ['user'] ['hitpoints'] *= .1;
		addnav("Try to Escape!");
		//villagenav(); will work here as well, choose one or the other
		villagenav();
	}

	//offerings
	
if ($op == "templegivegold"){
		if ($session['user']['gold']<$goldofferingtotal){
			output("`@You do not have enough `6gold`@ to provide a decent offering.");
		}
		if ($session ['user'] ['gold']>$goldofferingtotal){
		output("`@You give `^%s `6gold`@ as an offering to the Toad Temple.`n`n",$goldofferingtotal);
		addnews("%s `@was blessed by the `qT`Qo`qa`Qd`qs `@of the `QToad `qTemple`@ for thier donations.",$session ['user']['name']);
		$session ['user'] ['gold'] -=$goldofferingtotal;
		apply_buff('toad',array(
	"name"=>"`qToad Blessing",
	"rounds"=>25,
	"wearoff"=>"`@Your `qToad Blessing`@ fades...",
	"atkmod"=>1.5,
	"defmod"=>1.5,
	"regen"=>5,
	"schema"=>"module-toadtemple",
));
	output("`@You have been given the blessing of the toads, you feel like you have been injected with energy!");
		}
		addnav("Return");
		addnav("Back to the Statue","runmodule.php?module=toadtemple&op=worship");
	}	

if ($op == "templegivegem"){
		if ($session['user']['gems']<$gemofferingtotal){
			output("`@You do not have enough `5gems`@ to provide a decent offering.");
		}
		if ($session ['user'] ['gems']>$gemofferingtotal){
			output("`@You give `^%s `5gems`@ as an offering to the Toad Temple.`n`n",$gemofferingtotal);
			$session ['user'] ['gems'] -=$gemofferingtotal;
			apply_buff('toad',array(
				"name"=>"`qToad Blessing",
				"rounds"=>25,
				"wearoff"=>"`@Your `qToad Blessing `@energy fades...",
				"atkmod"=>1.5,
				"defmod"=>1.5,
				"regen"=>5,
				"schema"=>"module-toadtemple",
			));
		output("`@You have been given the blessing of the toads, you feel like you have been injected with energy!");
		addnews("%s `@was blessed by the `qT`Qo`qa`Qd`qs `@of the `QToad `qTemple`@ for thier donations.",$session ['user']['name']);
	}
	addnav("Return");
	addnav("Back to the Statue","runmodule.php?module=toadtemple&op=worship");
}

//the old toad fortune teller

if ($op == "oldtoad"){
		page_header("The Old Toad");
		output("`@You approach the gigantic old toad, sitting on his thrown and bow respecfully, awaiting a response. `n`n");
		output("`@The large old toad leans forward slightly before finally croaking, `q\"Would you have your future told, child?\"");
		addnav("Answer");
		addnav("Yes","runmodule.php?module=toadtemple&op=toadfortune");
		addnav("No","runmodule.php?module=toadtemple&op=worship");
	}

if ($op=="toadfortune"){
        page_header("Your Future!");
        output("`n`QThe massive old toad leans forward, thinking hard as he smokes his pipe before finally croaking,`n`n`n ");
   switch(e_rand(1,16)){
        case 1: output("`c`q\"Your current goal... It is not unachievable, keep working towards it child! You will make it!\"`c`n`n"); break;
        case 2: output("`c`q\"Your future is very hazy... You will battle a boy with power in his eyes!\"`c`n`n"); break;
        case 3: output("`c`q\"You will come into a great store of worldly possessions. Do not spend it all in one place child!\"`c`n`n"); break;
        case 4: output("`c`q\"I see... A great victory, marred by great sadness...\"`c`n`n"); break;
        case 5: output("`c`q\"I see... A `@Green Dragon`q in your future child!\"`c`n`n"); break;
		case 6: output("`c`q\"You will meet a perverted man in the forest. How will you deal with him I wonder? The outcome of your future depends on your choices.\"`c`n`n"); break;
	    case 7: output("`c`q\"I believe you are the destined child who will one day defeat the `@Green Dragon`q!\"`c`n`n"); break;
		case 8: output("`c`q\"In your travels I see a Penguin Village, with many inhabitants beleagured by a large Penguin Lord!\"`c`n`n"); break;
		case 9: output("`c`q\"You will meet an Octopus man in your travels... Who will teach you many lessons about fighting!\"`c`n`n"); break;
		case 10: output("`c`q\"There is a golden goddess who takes the form of a maiden, it would do you well to treat her right.\"`c`n`n"); break;
		case 11: output("`c`q\"One day you will meet the master of this temple, the Toad Sage!\"`c`n`n"); break;
		case 12: output("`c`q\"You will one day come across a bathing maiden in the forest. Be careful how you deal with her.\"`c`n`n"); break;
		case 13: output("`c`q\"There is a literature store in the capital city, it would do you well to read up on the scrolls contained therien sometime.\"`c`n`n"); break;
		case 14: output("`c`q\"After fighting the massive `@Green Beast `qyou will lose all of your worldy possessions. It is wise to store them in a dwelling.\"`c`n`n"); break;
		case 15: output("`c`q\"You will one day end up in a land called 'shades'. It is wise to stock up on favor with your death god.\"`c`n`n"); break;
		case 16: output("`c`q\"I see a defeat at the hands of an enemy of the same origin as you. I think it would be best if you slept in a dwelling of some sort from now on, child.\"`c`n`n"); break;
	}
	addnews("%s `@had their future fortold by the honourable giant Toad of the `qT`Qo`qa`Qd`2 Temple`@.",$session['user']['name']);
	output("`@The old toad leans back on his thrown and falls silent.");
	addnav("Return");
	addnav("Back to the Statue","runmodule.php?module=toadtemple&op=templeentrance");
}		

//meditation

if ($op == "meditate"){
		page_header("Toad Meditation");
		if ($session['user']['turns'] >=$turnmeditationcost){
		$session['user']['turns'] -=$turnmeditationcost;
		output("`QYou sit down crosslegged, standing very still as you begin to meditate. Images of toads, flies, and warts hop around in your mind before you finally settle down to reach inner peace. `n`n");
		output("`2While meditating you lose `^%s `@turns`2.`n`n", $turnmeditationcost);
		apply_buff('toadmode',array(
	"name"=>"`QSage Mode",
	"rounds"=>50,
	"wearoff"=>"`@Your `QSage Mode `@energy fades...",
	"atkmod"=>2.0,
	"defmod"=>2.0,
	"regen"=>10,
	"schema"=>"module-toadtemple",
));
		output("`@You have been given the power of the toads, your eyes feel like they have been stretched... And you feel very... Toadish. You are in `QSage Mode`@!");
		addnews("%s `@finished the `QSage Training`@ in the `qT`Qo`qa`Qd `2Temple`@!",$session['user']['name']);
		addnews("%s `@has become a `qT`Qo`qa`Qd `qS`Qa`qg`Qe!",$session['user']['name']);
		addnav("Finish Meditating");
		addnav("Continue Exploring","runmodule.php?module=toadtemple&op=worship");
	}
	if ($session['user']['turns']<$turnmeditationcost){
	output("`@`n`nYou no longer have enough energy left to meditate today. Try coming back tomorrow.");
	addnav("Return");
	villagenav();
	}
}
page_footer();
}
?>