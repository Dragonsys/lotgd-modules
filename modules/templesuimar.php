<?php


/* Temple of suimar */
/* based on Goblin Hotel ver 1.0 by Shannon Brown => SaucyWench -at- gmail -dot- com */
/*Alterations by John McNally*/


require_once("lib/villagenav.php");
require_once("lib/http.php");
require_once("lib/titles.php");
require_once("lib/names.php");

function templesuimar_getmoduleinfo(){
    $info = array(
        "name"=>"Temple of Suimar",
        "version"=>"1.0",
        "author"=>"John M based on Goblin Hotel by Shannon Brown",
        "category"=>"Village",

		"requires"=>array(
			"drinks"=>"1.1|By John J. Collins, from the core download",
		),
        "settings"=>array(
            "Temple of Suimar - Settings,title",
			"price"=>"Cost for blessing,int|100",
			"cprice"=>"Cost for curse removal,int|2000",

			"curse1"=>"Name of the first buff that can be removed|dwcurse",
			"curse2"=>"Name of the first buff that can be removed|wraithcurse",
			"curse3"=>"Name of the first buff that can be removed|kiss",
			"curse4"=>"Name of the first buff that can be removed|mistcurse",
			"curse5"=>"Name of the first buff that can be removed|cursednec",
			"templesuimarloc"=>"Where does the Temple appear,location|".getsetting("villagename", LOCATION_FIELDS)),


    );
    return $info;
}

function templesuimar_install(){
	module_addhook("changesetting");
	module_addhook("village");
    return true;
}

function templesuimar_uninstall(){
    return true;
}

function templesuimar_dohook($hookname,$args){
    global $session;
    switch($hookname){
   	case "changesetting":
		if ($args['setting'] == "villagename") {
			if ($args['old'] == get_module_setting("templesuimarloc")) {
				set_module_setting("templesuimarloc", $args['new']);
			}
		}
	break;
	case "village":
		if ($session['user']['location'] == get_module_setting("templesuimarloc")) {
            tlschema($args['schemas']['tavernnav']);
			addnav($args['tavernnav']);
            tlschema();
			addnav("S?Temple of Suimar","runmodule.php?module=templesuimar");
		}
		break;
	}
    return $args;
}

function templesuimar_run() {
    global $session;
	
	page_header("Temple of Suimar");
	$city = get_module_setting("villagename","ghosttown");
	$op=httpget("op");
	$price=get_module_setting("price");
	$cprice=get_module_setting("cprice");
	$drunkeness=0;
	$maxdrunk=0;
	$drunkeness=get_module_pref("drunkeness","drinks");
	$maxdrunk=get_module_setting("maxdrunk","drinks");
	$gold=$session['user']['gold'];

	$suits = translate_inline($suits);
	$suit = $suits[e_rand(0, count($suits)-1)];
	$price=$session['user']['level']*$price;
        $cprice=$session['user']['level']*$cprice;
	if($op==""){
		output("`&`c`bTemple of Suimar`b`c");
		output("`7 A modest stone building surrounded by beautiful flower gardens stands before you.");
                output("`7 As you watch hummingbirds and insects flit among the flowers, you are embraced by the sense of serenity that surrounds this place.");
                output("You step inside, out of the hot sun and into the cool stone structure.");
                output("You have to blink several times as your eyes take a moment to adjust to the lower light.");
		output("`n`n`7Inside the temple, you see a circular pool of water, surrounded by stones carved with a variety of magic runes.");
                output("Beyond the pool are four stone walls, each about four feet in height.");
                output("Upon them are rows of vases, full of freshly cut flowers.");
		output("`n`n`7A tall woman with long, dark hair and a flowing white robe approaches you.");
                output("At first glance, you guess her age at about thirty, but when you look into her gray eyes you can feel the wisdom of the ages.");
		output("`n`n`&\"Hello`^ %s, `&I am Mithea, Priestess of Suimar, have you come to seek a blessing from `!Suimar, the Goddess of Life`& or have you been afflicted by `4dark magic`&, and need a curse lifted?\"",$session ['user']['name']);
		output("`n`n`&\"Before we begin, you should know that the process of removing a curse is draining, and you will not have as much time for fighting today. \"");
		if($drunkeness>$maxdrunk){
			output("Looking you up and down carefully Mithea states `&\"I see that you are in need of guidance, however such guidance is not mine to give .`n`n");
			output("She smiles and guides you back out the door.");
			output("`n`n\"`&Perhaps you should come back tomorrow? \"");
		}else{

			addnav(array("B?Blessing (%s gold`0)",$price),"runmodule.php?module=templesuimar&op=bless");
			addnav(array("R?Curse Removal (%s gold`0)",$cprice),"runmodule.php?module=templesuimar&op=remove");
		}
	}elseif($op=="bless" && $gold>=$price){
		output("Mithea picks a flower from one of the vases, and pins it to your cloak.");
                output("`n`n`&\"Here you are my child, accept this gift with the blessing of `!Suimar, the Goddess of Life`&.\"");
		output("You feel a little silly at first, wondering if it will tarnish your reputation as a warrior, but you don't wish to be rude and thank Mithea for the flower.");
		output("`n`nAs you step outside you feel a little happier, somehow the whole world seems a little brighter now.");



		$session['user']['gold']-=$price;
		apply_buff('buzz',array("name"=>"Suimar's Blessing","rounds"=>10,"defmod"=>1.02, "schema"=>"module-templesuimar"));
		set_module_pref("drunkeness",$drunkeness,"drinks");

	}elseif($op=="remove"&& $gold>=$cprice){

		output("`7Mithea guides you to the other side of the pool.");
                output("She takes your armor, weapons and equipment and tucks them into a  stone safe behind one of the walls.");
                output("`n`n`&\"It's for safe keeping,\"`7Mithea explains.");
		output("`n`nShe leads you around to a small set of stairs leading down into the water.");
                output("`n`n`&\"You'll have to be completely submerged for a few seconds.\"");
		output("`7`n`nYou step all the way into the pool, which is up to your chest.");
                output("You allow Mithea to gently push your head under the water, trusting that she will relieve you of the terrible burden that you carry.");
                output("You can hear her voice chanting as she holds you under, and a strange glowing is visible from above the water.");
		output("`n`nYou're curious about the glow above you, but Mithea's hand holds you fast.");
                output("Finally, the pressure eases and your head breaks the surface.");
		output("`n`nYou are shocked to see that all the flowers in the temple have blackened and died, and Marianna looks like a hundred year old crone!");
		output("`7Seeing the shocked look on your face, Mithea says:");
                output("`&\"Don't worry about me dear, I'll be fine in a few hours.\"");
		output("`n`n`7You help her out of the pool, and she retrieves your armor and weapon.");
                output("`n`n`7As you step out of the temple into the fresh air, you realize you feel like your old self again.");
                 $session['user']['gold']-=$cprice;
                 $session['user']['turns']-=3;

               $curse1=(get_module_setting("curse1"));
               $curse2=(get_module_setting("curse2"));
               $curse3=(get_module_setting("curse3"));
               $curse4=(get_module_setting("curse4"));
               $curse5=(get_module_setting("curse5"));
               strip_buff((get_module_setting("curse1")));
		strip_buff((get_module_setting("curse2")));
		strip_buff((get_module_setting("curse3")));
		strip_buff((get_module_setting("curse4")));
		strip_buff((get_module_setting("curse5")));
		;


                $session['user']['hitpoints']=$session['user']['maxhitpoints'];
                $newtitle = get_dk_title($session['user']['dragonkills'], $session['user']['sex']);
                $newname = change_player_title($newtitle);
	        $session['user']['title'] = $newtitle;
	        $session['user']['name'] = $newname;



                



	}else{
		output("Mithea frowns,");
		output("`&\"I am sorry my child, but compensation is needed for my services.\"`0");
	}
	villagenav();
	page_footer();
}
?>
