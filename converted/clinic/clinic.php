<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

require_once("lib/villagenav.php");
function clinic_getmoduleinfo(){
        $info = array(
                "name"=>"Apothecary/Clinic",
                "version"=>"1.1.0",
                "author"=>"ShadowRaven<br>Converted by Eric Baugh",
                "category"=>"Village",
                "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clinic/clinic.zip",
                "settings"=>array(
                        "Apothecary,title",
                        "clinicname"=>"What is the clinic called?,string,50|Apothecary",
                        "aploc"=>"Where does this appear? (village name),string,25|".getsetting("villagename",LOCATION_FIELDS),
                        "cost"=>"What currency to use,enum,0,Gold,1,Gems,2,Both|0",
                        "If cost is gold or both-set this,note",
                        "gold"=>"How much gold does a visit cost,int|5",
                        "If cost is gems or both-set this,note",
                        "gems"=>"How many gems does a visit cost,int|2",
                        "If below is set to no- users will be healed imediately,note",
                        "cure"=>"Make users find ingredients for cure?,bool|1",
                        "chance"=>"Chance of finding ingredients in the forest,range,0,100,1|12",
                        "random"=>"Chance of user getting poison ivy in forest?,range,0,100,1|5",
                        "days"=>"How many days will poinson ivy last if not cured?,range,0,10,1|5",
                ),
                "prefs"=>array(
                         "Inflictions,title",
                         "sick"=>"Does this user have an infliction?,bool|0",
                         "what"=>"What infliction does this user have?,text|",
                         "Ingredients,title",
                         "user_showpouch"=>"Show pouch in character info?,bool|1",
                        "have"=>"Does this user have any ingredients?,bool|0",
                        "amount1"=>"How many Angelica stems?,int|0",
                        "amount2"=>"How many Arrowleaf clover?,int|0",
                        "amount3"=>"How many Mandrake root?,int|0",
                        "amount4"=>"How many Mugwort?,int|0",
                        "amount5"=>"How many Ragwort?,int|0",
                        "amount6"=>"How many Patchouli?,int|0",
                        "amount7"=>"How many Nux oil?,int|0",
                        "amount8"=>"How many Comfrey root?,int|0",
                        "amount9"=>"How many Castor root?,int|0",
                        "amount10"=>"How many Charcoal?,int|0",
                        "amount11"=>"How many Burdock Root?,int|0",
                        "amount12"=>"How many Blood root?,int|0",
                        "amount13"=>"How many Anise seeds?,int|0",
                        "amount14"=>"How many Balm of Gilead?,int|0",
                        "amount15"=>"How many Lavender?,int|0",
                        "amount16"=>"How many Bat guano?,int|0",
                        "target1"=>"Current ingredient needed,text|",
                        "target2"=>"Current ingredient needed,text|",
                        "target3"=>"Current ingredient needed,text|",
                        "got"=>"How many of needed ingredients have been found?,int|0",
                        "daysleft"=>"Days left till automtically cured,viewonly|",
                        )
        );
        return $info;
}

function clinic_install(){
        module_addhook("changesetting");
        module_addhook("village");
        module_addhook("battle-victory");
        module_addhook("charstats");
        module_addhook("newday");
        module_addhook("dragonkill");
        module_addhook("scene");
return true;
}

function clinic_uninstall(){
return true;
}

/** The sixteen ingredients, by the number of their "amount" preference. */
function clinic_ingredients(): array {
        return array(
                1=>"Angelica stems",
                2=>"Arrowleaf clover",
                3=>"Mandrake root",
                4=>"Mugwort",
                5=>"Ragwort",
                6=>"Patchouli",
                7=>"Nux oil",
                8=>"Comfrey root",
                9=>"Castor root",
                10=>"Charcoal",
                11=>"Burdock Root",
                12=>"Blood root",
                13=>"Anise seeds",
                14=>"Balm of Gilead",
                15=>"Lavender",
                16=>"Bat guano",
        );
}

/** How many of the three ingredients asked for are in the pouch (each counted once, however many are there). */
function clinic_got(): int {
        $list = clinic_ingredients();
        $seen = array();
        $got = 0;
        foreach (array("target1","target2","target3") as $t) {
                $name = trim((string)get_module_pref($t, "clinic"));
                if ($name === "" || isset($seen[$name])) continue;
                $seen[$name] = true;
                $number = array_search($name, $list, true);
                if ($number !== false && (int)get_module_pref("amount".$number, "clinic") > 0) $got++;
        }
        return $got;
}

/** The poison ivy buff. */
function clinic_poisonivy(){
        apply_buff('poisonivy',array(
                "name"=>"`@Poison Ivy",
                "rounds"=>-1,
                "wearoff"=>"The anti-itch cream finally kicks in",
                "atkmod"=>.98,
                "defmod"=>.98,
                "roundmsg"=>"`@You stop to scratch an itch",
                "survivenewday"=>1,
                "newdaymessage"=>"`n`@The poison ivy itch didn't clear up yet.`n",
                "schema"=>"module-clinic",
        ));
}

/** Takes the buff of an infliction off. The new day's cure once looked for "poison oak" whatever the player had. */
function clinic_stripbuff(string $what){
        $buffs = array("Poison Oak"=>"poison oak", "Poison Ivy"=>"poisonivy", "Pnemonia"=>"pnemonia",
                "Food Poisoning"=>"food poisoning", "Dysentary"=>"dysentary", "Small Pox"=>"small pox",
                "Influenza"=>"influenza", "Black Plague"=>"black plague", "Bubonic Plague"=>"bubonic plague");
        if (isset($buffs[$what])) strip_buff($buffs[$what]);
}

/** Wipes the infliction and what was asked for to cure it. */
function clinic_curedone(){
        set_module_pref("sick",0,"clinic");
        clear_module_pref("what","clinic");
        clear_module_pref("target1","clinic");
        clear_module_pref("target2","clinic");
        clear_module_pref("target3","clinic");
        clear_module_pref("got","clinic");
        clear_module_pref("daysleft","clinic");
}

function clinic_dohook($hookname,$args){
        global $session;
        switch($hookname){
                case "scene":
                	if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'clinic') {
                		$args['file'] = 'assets/clinic/scene.webp';
                		$args['alt'] = translate_inline("Village: Apothecary/Clinic");
                	}
                	break;
                case "battle-victory":
                $cure = (int)get_module_setting("cure", "clinic");
                $sick = (int)get_module_pref("sick", "clinic");
                if ($sick == 0){
                        $random = e_rand(1,100);
                        if ($random <= (int)get_module_setting("random", "clinic")) {
                                output("`n`n`^`bOh no! You must have brushed up against something during the fight! You start to itch.....alot.`n You had better go get that checked out. eww.`b`n`n");
                                //thanks DaveS for this :)
                                clinic_poisonivy();
                                set_module_pref("sick",1,"clinic");
                                set_module_pref("what","Poison Ivy","clinic");
                                set_module_pref("daysleft",(int)get_module_setting("days", "clinic"),"clinic");
                        }
                }
                if ($cure == 1){
                        $chance = e_rand(1,100);
                        if ($chance <= (int)get_module_setting("chance", "clinic")) {
                                $ingredients = clinic_ingredients();
                                // One find in ten is lavender, one in ten bat guano, the rest any of the first fourteen.
                                $n = e_rand(1,14);
                                $k = e_rand(1,10);
                                if ($k == 1) {
                                        $found = 15;
                                        $text = "As you start to continue you notice some pretty flowers growing along side of the path. you stop to pick some.`^You found `5Lavender`^! ";
                                } elseif ($k == 2) {
                                        $found = 16;
                                        $text = "You see a cave to the right and look inside. There are bats everywhere! `^You found bat guano!";
                                } else {
                                        $found = $n;
                                        $text = "You happen to look down and see something. `^You found ".$ingredients[$n]." !";
                                }
                                set_module_pref("have",1,"clinic");
                                output("`n`n`# %s`n`n",$text);
                                set_module_pref("amount".$found,(int)get_module_pref("amount".$found, "clinic")+1,"clinic");
                                // What is needed is counted from the pouch (1.1.2 added one for every find of a needed
                                // ingredient, so a second Mugwort could stand in for the Ragwort still missing).
                                set_module_pref("got",clinic_got(),"clinic");
                        }
                }
                break;
                 case "charstats":
                 $have = (int)get_module_pref("have", "clinic");
                        if ((int)get_module_pref("user_showpouch", "clinic") == 1 && $have>0){
                        $vc=translate_inline("View Contents");
                        //modified slightly from backpack module by Webpixie
                        $pouch="<a href='runmodule.php?module=clinic&op=pouch'".resurrection_popup_attributes()." target='_blank' rel='noopener' class='charinfo'>".$vc."</a>";
                addcharstat("Pouch");
                addcharstat("Pouch", $pouch);
                addnav("","runmodule.php?module=clinic&op=pouch");
                }
                break;
                case "village":
                $clinicname = get_module_setting("clinicname", "clinic");
                if(($session['user']['location'] == get_module_setting("aploc", "clinic"))){
                        tlschema($args['schemas']['gatenav'] ?? 'village');
                        addnav($args['gatenav'] ?? 'City Gates');
                        tlschema();
                        addnav((string)$clinicname,"runmodule.php?module=clinic");
                }
                break;
                case "newday":
                        $sick = (int)get_module_pref("sick", "clinic");
                        $days = (int)get_module_setting("days", "clinic");
                        $daysleft = (int)get_module_pref("daysleft", "clinic");
                        $daysleft1 = $daysleft-1;
                        if ($days>0 && $sick == 1){
                        set_module_pref("daysleft",$daysleft1,"clinic");
                        }
                        if ($daysleft == 0 && $sick == 1){
                       // 1.1.2 took off a buff called "poison oak": the itch's penalty stayed after the cure.
                       clinic_stripbuff((string)get_module_pref("what", "clinic"));
                       output("Your itch is gone!");
                       clinic_curedone();
                       }
                break;
                case "dragonkill":
                $what = (string)get_module_pref("what", "clinic");
                 $sick = (int)get_module_pref("sick", "clinic");
                       if ($what == "Poison Ivy" && $sick == 1){
                        clinic_poisonivy();
                }
                break;
                case "changesetting":
                        if (($args['setting'] ?? '') == "villagename") {
                                if (($args['old'] ?? '') == get_module_setting("aploc", "clinic")) {
                                // 1.1.2 stored the new name in a setting called "hutloc", so a renamed village lost the clinic.
                                set_module_setting("aploc", $args['new'] ?? '', "clinic");
                        }
                }
                break;
        }
        return $args;
}

function clinic_run(){
        require_once __DIR__ . "/clinic/clinic.php";
        clinic_main();
}
