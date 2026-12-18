<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

require_once("lib/commentary.php");
require_once("lib/http.php");
require_once("lib/villagenav.php");

function arcadia_getmoduleinfo(){
        $info = array(
                "name"=>"Arcadia Village",
                "version"=>"3.1.0",
                "author"=>"`4D`)hampir `4K`)ampf`0<br>Converted by Eric Baugh",
                "category"=>"Village",
                "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/arcadia/arcadia.zip",
                "vertxtloc"=>"http://dragonprime.net/users/Dhampir/",
                "settings"=>array(
                        "Aracadia Settings,title",

                        "adks"=>"How many DKs is required to visit Arcadia?,int|31",
                        "nav1"=>"What is the title of Nav1?|MightyE's Weaponry",
                        "nav1url"=>"What is the url of Nav1?|weapons.php",
                        "nav2"=>"What is the title of Nav2?|Pegasus Armor",
                        "nav2url"=>"What is the url of Nav2 ?|armor.php",
                        "nav3"=>"What is the title of Nav3?|Ye Olde Bank",
                        "nav3url"=>"What is the url of Nav3?|bank.php",
                        "nav4"=>"What is the title of Nav4?|Merick's Stables",
                        "nav4url"=>"What is the url of Nav4?|stables.php",
                        "nav5"=>"What is the title of Nav5?|The Inn",
                        "nav5url"=>"What is the url of Nav5?|inn.php",
                        "nav6"=>"What is the title of Nav6?",
                        "nav6url"=>"What is the url of Nav6?",
                        "nav7"=>"What is the title of Nav7?",
                        "nav7url"=>"What is the url of Nav7?",
                        "nav8"=>"What is the title of Nav8?",
                        "nav8url"=>"What is the url of Nav8?",
                        "nav9"=>"What is the title of Nav9?",
                        "nav9url"=>"What is the url of Nav9?",
                        "nav10"=>"What is the title of Nav10?",
                        "nav10url"=>"What is the url of Nav10?",
                        ),
                "prefs"=>array(
                        "Arcadia Prefs,title",

						"banned"=>"Is user banned from Arcadia?,bool|0",
                        "allowed"=>"Is user allowed to visit Arcadia?,bool|0",
                        ),
                );

        return $info;
}

function arcadia_install(){
        module_addhook("village");
        module_addhook("moderate");
        module_addhook("scene");
        return true;
}

function arcadia_uninstall(){
        return true;
}

function arcadia_dohook($hookname,$args){
        global $session;
        switch($hookname){
        case "scene":
        	if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'arcadia') {
        		$args['file'] = 'assets/arcadia/scene.webp';
        		$args['alt'] = translate_inline("Otherworld: Arcadia Village");
        	}
        	break;
        case "village":
                // A player who is not banned and has enough dragon kills, or a player who is allowed (a banned
                // player who is allowed still gets in, as in the original), gets the nav once.
                $notbanned = ((int)get_module_pref("banned","arcadia") != 1);
                $enough = ((int)$session['user']['dragonkills'] >= (int)get_module_setting("adks","arcadia"));
                $allowed = ((int)get_module_pref("allowed","arcadia") == 1);
                if (($notbanned && $enough) || $allowed) {
                        tlschema($args['schemas']['gatenav'] ?? 'village');
                        addnav($args["gatenav"] ?? 'City Gates');
                        tlschema();
                        addnav("`@`iArcadia`i `#- `^City of Gods","runmodule.php?module=arcadia");
                }
                break;
        case "moderate":
                $args['arcadia'] = "Arcadia";
                break;
                }

        return $args;
}

function arcadia_run(){
        global $session;

        page_header("Arcadia - City of Gods");

        rawoutput(resurrection_presentation('larger'));
        output("`n`c`b`i`@Arcadia`i `7- `^City of Gods`c`b`n`n");
        rawoutput(resurrection_presentation('larger-end'));

        output("`7Seeing how you are currently in `@`iArcadia`i`7, you should give yourself a pat on the back! Why?
        because you're a god/goddess! This area is just an area for god/goddess to have a place to come to get away from
        the hectic newbs, and have a place to chat amongst the other gods/goddesses. So have fun!`n`n`n");

        addcommentary();
        viewcommentary ("arcadia","Speak", 25, "says");

        addnav("Travel");
        addnav("Forest","forest.php");
        villagenav();

        addnav("Other");
        for ($i = 1; $i <= 10; $i++) {
                $title = (string)get_module_setting("nav".$i,"arcadia");
                $url = (string)get_module_setting("nav".$i."url","arcadia");
                // An empty slot adds nothing (1.1.2 added a blank nav for each).
                if ($title === "" && $url === "") continue;
                addnav($title === "" ? "" : translate_inline($title), $url);
        }
        page_footer();
}
