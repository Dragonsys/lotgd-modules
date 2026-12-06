<?php
//This zoo is written to be either a random event in the village 
//or a store specific to one town that will be there permanently 

/*
Version History
1.0 - First public release
1.1 - Add infinite visits feature, fixed a few minor errors (and one major one) on my part
*/
require_once("lib/http.php");
require_once("lib/villagenav.php");

function zoo_getmoduleinfo(){
	$info = array(
		"name"=>"Noswal's Zoo",
		"author"=>"Zach Lawson",
		"version"=>"1.1",
		"category"=>"Village",
		"download"=>"",
		"settings"=>array(
			"Noswal's Zoo Settings, title",
			"The sum of the success and failure rates for any specific effect should not exceed 100%,note",
			"zooloc"=>"Where does the zoo appear? (Ignore if the zoo is random.),location|".getsetting("villagename", LOCATION_FIELDS),
			"random"=>"Is the zoo a random event?,bool|0",
			"zoochance"=>"Percent chance the zoo will appear if a random event (0 turns the zoo off if it is set as a random event),range,0,100,5|25",
			"strength"=>"Percent chance user will get a strength buff from the gorillas,range,0,100,5|75",
			"sfail"=>"Percent chance user will receive a negative buff from the gorillas,range,0,100,5|10",
			"sbuffamt"=>"Percent of user's strength that is added by buff,range,1,100,1|10",
			"defense"=>"Percent chance user will get a defense buff from the elephants,range,0,100,5|75",
			"dfail"=>"Percent chance user will receive a negative buff from the elephants,range,0,100,5|10",
			"dbuffamt"=>"Percent of user's defense that is added by buff,range,1,100,1|10",
			"buffturns"=>"How many rounds will the buffs last?,int|10",
			"charm"=>"Percent chance user will gain charm from the peacocks,range,0,100,5|75",
			"cfail"=>"Percent chance user will loose charm from the peacocks,range,0,100,5|10",
			"charmamt"=>"Amount of charm added,int|1",
			"turn"=>"Percent chance the user will gain a turn (or turns) from the reptile house,range,5,100,5|50",
			"tfail"=>"Percent chance user will loose a turn (or turns) from the reptile house,range,5,100,5|10",
			"turnamt"=>"Number of turns added by the reptile house,int|1",
			"visits"=>"How many times can the user go to the zoo per day (0 for infinite),int|1",
			),
		"prefs"=>array(
			"Noswal's Zoo Preferences,title",
			"been"=>"How many times has the user been to the zoo today,int|0"
			),
		);
	return $info;
}

function zoo_install(){
	module_addeventhook("village", "return 100;");
	module_addhook("village");
	module_addhook("newday");
	module_addhook("changesetting");
	return true;
}

function zoo_uninstall(){
	return true;
}

function zoo_dohook($hookname, $args){
	global $session;
	$cost = ($session['user']['level']*10);
	switch($hookname){
	case "newday":
		set_module_pref("been",0);
		break;
	case "village":
		if($session['user']['location'] == get_module_setting("zooloc")){
			tlschema($args['schemas']['marketnav']);
			addnav($args["marketnav"]);
			tlschema();
			addnav(array("Noswal's Zoo (%s gold)",$cost),"runmodule.php?module=zoo&op=enter");
		}
		break;
	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == get_module_setting("zooloc")) {
				set_module_setting("zooloc", $args['new']);
			}
		}
		break;
	}
	return $args;
}


function zoo_runevent(){
	$cost=($session['user']['level']*10);
	if (get_module_setting("random")&&(e_rand(1,100)<=get_module_setting("zoochance"))){
		output("`n`&");
		output("As you enter the village you notice an odd looking man with a blue top hat and a rather garishly colored outfit.");
		output("Why it's Noswal with his traveling zoo!");
		output("\"`1Come on in,`&\" he says, gesturing at you,\"`1for you the cost is only `^%s gold`&.\"",$cost);
		output("While you would love to go see the animals, you've heard some terrible things about this zoo.");
		addnav("E?Enter the zoo","runmodule.php?module=zoo&op=enter");
		addnav("D?Don't enter","runmodule.php?module=zoo&op=dont");
	}
}

function zoo_run(){
	global $session;
	page_header("Noswal's Zoo");
	$visits=get_module_setting("visits");
	$gold=$session['user']['gold'];
	$op=httpget('op');
	$awake=0;
	$chance=e_rand(1,100);
	$cost=($session['user']['level']*10);
	$been=get_module_pref("been");
	if ($op=="dont"){
		output("`&");
		output("Knowing what kind of shady place Noswal runs you shy away from the line of warriors going into the zoo.");
		output("As you walk away you feel Noswal's eyes glaring at your back.");
		output("Fearing for your safety you run like the chicken you are.");
		output("After all, everyone knows how vicious zookeepers can be.");
		villagenav();
	}elseif ($op=="enter"){
		output("`c`b`&Noswal's Zoo`b`c`n");
		if($been>=$visits && $visits != 0){
			output("Noswal eyes you up and down and says,\"`1Don't you think you've been here enough?`&\"");
			output("It looks like you'll need to come back tomorrow.");
			villagenav();
		}elseif ($session['user']['gold']<$cost){
			output("You try to enter the zoo, but Noswal realizes you have less than the entry fee.");
			output("In a fit of rage Noswal throws you from his zoo back to the streets.");
			output("When you land you scrape both of your knees, and put a hole in your %s!",$session['user']['armor']);
			$session['user']['hitpoints']=$session['user']['hitpoints']*=.9;
			villagenav();
		}else{
			$session['user']['gold']=$gold-$cost;
			if (get_module_setting("visits")!=0){
				$been++;
				set_module_pref("been",$been);
			}
			if (get_module_setting("random")){
				output("Deciding to brave the zoo you stroll up to Noswal and hand him the entry fee.");
			}else{
				output("After standing in line for hours you finally make it to the gates of the zoo and hand Noswal the entry fee.");
			}
			output("Once inside you marvel at all of the exotic animals Noswal has collected from around the world.");
			output("\"`1I must warn you,`&\", Noswal says, \"`1not all of my animals are completely tame.`&\"");
			output("He continues,\"`1The gorillas are that way, the elephants are that way, the peacocks are that way, and the reptile house is through that door.`&\"");
			output("Given so many choices it takes you a while to decide where you should go.");
			addnav("G?Gorillas","runmodule.php?module=zoo&op=gorilla");
			addnav("E?Elephants","runmodule.php?module=zoo&op=elephant");
			addnav("P?Peacocks","runmodule.php?module=zoo&op=peacock");
			addnav("R?Reptile House","runmodule.php?module=zoo&op=snake");
		}
	}elseif($op=="gorilla"){
		output("`c`bThe Gorilla's Cage`b`c`n`n");
		output("You decide to go look at the gorillas.");
		if($chance<=get_module_setting("strength")){
			output("Strolling up to the cage, you can see the male gorillas wrestling in a display of brute strength.");
			output("After watching them fight for a little while you feel like you learned much from these large apes.");
			output("`nYou feel stronger!");
			apply_buff('zoo',
			array(
				"name"=>"Gorilla Strength",
				"rounds"=>get_module_setting("buffturns"),
				"activate"=>"strength",
				"atkmod"=>(get_module_setting("sbuffamt")/100)+1, 
				"schema"=>"module-zoo",
				)
			);
			$awake=1;
		}elseif($chance>=100-get_module_setting("sfail")){
			output("Strolling up to the cage, you can see the male gorillas wrestling in a display of brute strength.");
			output("After watching for quite a while one of the gorillas realizes you had been watching.");
			output("He apparently doesn't like you watching, as he hurls a large rock straight at you!");
			output("`nThe blow leaves you feeling slightly weaker than usual.");
			apply_buff('zoo',
			array(
				"name"=>"Gorilla Weakness",
				"rounds"=>get_module_setting("buffturns"),
				"activate"=>"strength",
				"atkmod"=>(1-(get_module_setting("sbuffamt")/100)), 
				"schema"=>"module-zoo",
				)
			);
			$awake=1;
		}
		if(!$awake){
			output("Unfortunantly they are all asleep.");
			output("You'll have to try back later.");
		}
		villagenav();
	}elseif($op=="elephant"){
		output("`c`bThe Elephant's Pen`b`c`n");
		output("You decide to go look at the elephants.");
		if($chance<=get_module_setting("defense")){
			output("As you amble up to the elephant pen you can see two elephants vying for position with their tusks.");
			output("You watch the struggle for a little while and notice that neither elephant can land a blow on the other.");
			output("After watching this display you feel like you've learned a few things about fending off attackers.");
			apply_buff('zoo',
			array(
				"name"=>"Thick Skin",
				"rounds"=>get_module_setting("buffturns"),
				"activate"=>"defense",
				"defmod"=>(get_module_setting("dbuffamt")/100)+1, 
				"schema"=>"module-zoo",
				)
			);
			$awake=1;
		}elseif($chance>=100-get_module_setting("dfail")){
			output("As you amble up to the elephant pen you can see two elephants vying for position with their tusks.");
			output("Thinking you should do Noswal a favor and keep his elephants from hurting each other, you leap down into the pen.");
			output("As you run over to stop the fight the elephants stop and turn to face you.");
			output("One of the elephants grabs you with his trunk and hurls you from the pen.");
			output("`nThe impact with the ground leaves you feeling dizzy, impairing your ability to defend yourself.");
			apply_buff('zoo',
			array(
				"name"=>"Dizziness",
				"rounds"=>get_module_setting("buffturns"),
				"activate"=>"defense",
				"defmod"=>(1-(get_module_setting("dbuffamt")/100)), 
				"schema"=>"module-zoo",
				)
			);
			$awake=1;
		}
		if(!$awake){
			output("Unfortunantly they are all asleep.");
			output("You'll have to try back later.");
		}
		villagenav();
	}elseif($op=="peacock"){
		output("`c`bThe Peacock's Enclosure`b`c`n");
		output("You decide to go look at the peacocks.");
		output("You can see the flash of a male peacock's feathers even before you reach the huge enclosure Noswal keeps them in.`n");
		output("The male peacock struts around the cage in a rather successful attempt to impress his mate.");
		if($chance<=get_module_setting("charm")){
			output("After watching his display you decide to go strut your stuff for %s`&.",$session['user']['sex']?"`^Seth":"`%Violet");
			output("After all, if a bird can pull it off, someone of your astounding aesthetics should be able too.");
			$session['user']['charm']+=get_module_setting("charmamt");
			$awake=1;
		}elseif($chance>=100-get_module_setting("cfail")){
			output("After watching his display you feel quite depressed about how you look.");
			output("You'll never be able to impress %s `&looking the way you do.",$session['user']['sex']?"`^Seth":"`%Violet");
			$session['user']['charm']-=get_module_setting("charmamt");
			$awake=1;
		}
		if(!$awake){
			output("Unfortunantly they are all asleep.");
			output("You'll have to try back later.");
		}
		villagenav();
	}elseif($op=="snake"){
		$visits--;
		output("`c`b Reptile House `b`c`n");
		output("Being a lover of slimy things, you decide to go look through the Reptile House.");
		if(get_module_setting("turn")<=$chance){
			output("Today must be your lucky day!");
			output("You enter the reptile house just as Noswal finishes feeding the last of the reptiles.");
			output("Eagerly, you rush to the nearest tank and watch as the snake inside quickly close the gap between it and it's prey.");
			output("The snake lunges at the mouse and swallows it in one gulp."); 
			output("After watching the snake's display of speed, you realize you can fit more fights into your day if you move quicker.`n`n");
			output("You gain a forest fight!");
			$session['user']['turns']++;
			$awake=1;
		}elseif($chance>=100-get_module_setting("tfail")){
			output("You enter the reptile house just as Noswal finishes feeding the last of the reptiles.");
			output("You walk over to the nearest tank and are horrified by the barbaric manner in which the snakes are fed, namely, using live rodents.");
			output("Deciding to put an end to such horrible torture, you decide to save the poor mouse from it's untimely demise.");
			output("When you are sure no one is looking you reach into the tank.");
			output("Too bad for you the snake doesn't like having it's meal interrupted.");
			output("The snake sinks it's fangs deep into your hand!");
			output("You feel rather woozy from the venom.");
			output("You lose a forest fight while you wait for the venom to run it's course.");
			$session['user']['turns']--;
			$awake=1;
		}
		if(!$awake){
			output("Unfortunately they are all asleep.");
			output("You'll have to try back later.");
		}
		villagenav();
	}	
	page_footer();
}
?>