<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
Module Name:  Zork
Category:  Forest Specials
Worktitle:  zork
Author:  Deadmouse with help from DaveS

Description:
This mod is a forest special with several options.

A random event pulls the player into a dangerous situation that only quick thinking will get them out of alive.

Here are the four rewards for finishing the event:
1.  Gain 500 gold + news
2.  Gain 100 favor with Ramius + news
3.  Gain 25-50/level + 10/DK EXP + news
4.  Gain 5 Forest Fights + news

The user also may have to fight A Grue, depending on choices made durring the event.  Killing it results in 1 gold, and  exp + news, dying results in Lose 10% exp, and lose all gold.  + news
*/

function zork_getmoduleinfo(){
    $info = array(
        "name"=>"Zork",
        "version"=>"2.0.2",
        "author"=>"Deadmouse with help from DaveS<br>Converted by Eric Baugh",
        "description"=>"Get out alive!",
        "category"=>"Forest Specials",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/zork/zork.zip",
        "settings"=>array(
            "Zork - Settings,title",
            "The reward is one of the 4 following results,note",
            "mingold"=>"1 Min gold received for rescue:,int|25",
            "maxgold"=>"1 Max gold a received for rescue:,int|1000",
            "ffgain"=>"2 Number of forest fights received for rescue:,int|4",
            "dmexp"=>"3 XP gained per level for rescue:,int|50",
            "dmdkbonus"=>"3 XP bonus for each dragonkill for rescue:,int|4",
            "dmdeath"=>"4 Favor received for rescue:,int|100",
            "Creature settings,title",
            "creaturelevel"=>"User level plus this number for creature level,int|1",
            // Declared int in 1.1.2, which cannot hold the 1.4 and 0.9 defaults.
            "creatureattack"=>"Multiplier of player's attack for Grue Attack,floatrange,0,10,0.1|1.4",
            "creaturedefense"=>"Multiplier of player's defense for Grue Defense,floatrange,0,10,0.1|0.9",
            "creaturehealth"=>"Multiplier of player's maxHP for Grue HP,floatrange,0,10,0.1|1",
            // Unused on Resurrection: a death in the Grue fight takes the forest's forestexploss percent (see README).
            "exploss"=>"XP loss per level on defeat (unused: the forest's own loss applies),int|100",
            "expgain"=>"XP gained per level for killing Grue,int|50",
            "expbonus"=>"XP bonus for each dragonkill for killing Grue,int|4",
            ),
        "prefs"=>array(
            "Zork - Preferences,title",
            "zorkperf"=>"Participated in Zork this newday?,bool|0",
            "searchtimes"=>"How many times have they searched?,int|0",
            "wrong1"=>"Did they pick the first wrong place?,bool|0",
            "wrong2"=>"Did they pick the second wrong place ?,bool|0",
            "wrong3"=>"Did they pick the third wrong place?,bool|0",
            // The forest encounter id of the Grue fight this player was handed (empty when none).
            "encounter"=>"Grue fight in progress (forest encounter id),viewonly",
            ),
    );
    return $info;
}

function zork_chance() {
    if ((int)get_module_pref('zorkperf','zork')==1) return 0;
    return 100;
}

function zork_install(){
    // Resurrection accepts only a plain event chance. 1.1.2 called zork_chance(); the collect-events hook below now
    // gives the event that same chance (0 or 100) on every draw.
    module_addeventhook("forest","return 100;");
    module_addhook("collect-events");
    module_addhook("newday");
    // The Grue fight runs on the forest's own combat route; these hooks add the Grue's own outcome.
    module_addhook("battle-victory");
    module_addhook("battle-defeat");
    module_addhook("alter-gemchance");
    module_addhook("creatureportrait");
    return true;
}

function zork_uninstall(){
    return true;
}

/**
 * Hands the Grue to the forest as an ordinary stored forest fight (see README, "Changes").
 * Returns false, storing nothing, when the forest would not accept a new fight for this player.
 */
function zork_startfight(): bool {
    global $session;
    require_once("lib/forest_combat.php");
    // The event ends here: the forest's combat route refuses to run while an event is pending.
    $session['user']['specialinc'] = "";
    try {
        // The forest's own entry check: signed in, alive, hitpoints above 0, no event, no stored fight.
        resurrection_forest_state(true);
    } catch (DomainException $e) {
        return false;
    }
    $creaturelevel = (int)$session['user']['level']+(int)get_module_setting("creaturelevel","zork");
    $creatureattack = (int)round((int)$session['user']['attack']*(float)get_module_setting("creatureattack","zork"));
    $creaturedefense = (int)round((int)$session['user']['defense']*(float)get_module_setting("creaturedefense","zork"));
    $creaturehealth = max(1, (int)round((int)$session['user']['maxhitpoints']*(float)get_module_setting("creaturehealth","zork")));
    if ($creaturelevel<=0) $creaturelevel=1;
    $encounter = bin2hex(random_bytes(16));
    $badguy = array(
        // No row in the creatures table: the highest id the forest accepts, which no real creature will have.
        "creatureid"=>2147483647,
        "creaturename"=>translate_inline("`\$The Grue`0"),
        "creatureweapon"=>translate_inline("`@its `%Slavering Maw of DOOM`0"),
        "creaturelevel"=>$creaturelevel,
        "creatureattack"=>$creatureattack,
        "creaturedefense"=>$creaturedefense,
        "creaturehealth"=>$creaturehealth,
        "creaturemaxhealth"=>$creaturehealth,
        // The win pays a fixed reward (1 gold and the expgain/expbonus experience) from the battle-victory hook.
        "creaturegold"=>0,
        "creatureexp"=>0,
        "creaturewin"=>translate_inline("`6The `\$Grue `6took advantage of `)the darkness `6and bit your face off!`0"),
        "playerstarthp"=>(int)$session['user']['hitpoints'],
        "diddamage"=>0,
    );
    $session['user']['badguy'] = createstring(array(
        "enemies"=>array($badguy),
        "options"=>array(
            "type"=>"forest",
            "encounter"=>$encounter,
            // The original gave no extra turn for a flawless win.
            "denyflawless"=>translate_inline("Killing the Grue earns you no extra turn."),
        ),
    ));
    try {
        // The same check the forest's fight page applies to the stored fight.
        resurrection_forest_state();
    } catch (DomainException $e) {
        $session['user']['badguy'] = "";
        return false;
    }
    set_module_pref("encounter", $encounter, "zork");
    return true;
}

/** Whether the battle that just ended is the Grue fight this module handed to the forest. */
function zork_isours(array $args): bool {
    global $options;
    $encounter = (string)get_module_pref("encounter", "zork");
    return ($args['type'] ?? '') === 'forest' && $encounter !== '' &&
        is_array($options) && ($options['encounter'] ?? '') === $encounter;
}

/** Remembers, for this request only, that the Grue was beaten (the gem roll follows the victory hook). */
function zork_won(?bool $set = null): bool {
    static $won = false;
    if ($set !== null) $won = $set;
    return $won;
}

function zork_dohook($hookname,$args){
    global $session;
    switch ($hookname) {
        case "newday":
            set_module_pref("zorkperf",0,"zork");
            set_module_pref("searchtimes",0,"zork");
            set_module_pref("wrong1",0,"zork");
            set_module_pref("wrong2",0,"zork");
            set_module_pref("wrong3",0,"zork");
            // Drop a mark left by a fight that ended another way (fled), unless that fight is still stored.
            $encounter = (string)get_module_pref("encounter", "zork");
            if ($encounter !== '' && !str_contains((string)$session['user']['badguy'], $encounter)) {
                clear_module_pref("encounter", "zork");
            }
        break;
        case "collect-events":
            // Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
            // module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
            $changed = false;
            foreach ($args as $index=>$event) {
                if (is_array($event) && ($event['modulename'] ?? '') === 'zork' && ($event['rawchance'] ?? 0) > 0) {
                    $args[$index]['rawchance'] = max(0, min(100, zork_chance()));
                    $changed = true;
                }
            }
            if ($changed) {
                $sum = 0;
                foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
                foreach ($args as $index=>$event) {
                    if (!is_array($event)) continue;
                    $raw = $event['rawchance'] ?? 0;
                    if ($sum == 0) {
                        $args[$index]['normchance'] = 0;
                    } else {
                        $args[$index]['normchance'] = round($raw/$sum*100,3);
                        if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
                    }
                }
            }
        break;
        case "battle-victory":
            if (!zork_isours($args)) break;
            clear_module_pref("encounter", "zork");
            zork_won(true);
            output("`n`6You killed the vile `\$Grue`6!  Now if only you had more time to explore this area... Mayhap next time.`n`n");
            $goldgain = 1;
            $session['user']['gold']+=$goldgain;
            output("`@You gained `^1 `@gold.  `\$Grues `@dont have much money!`n`n");
            $expbonus=(int)$session['user']['dragonkills']*(int)get_module_setting("expbonus","zork");
            $expgain =((int)$session['user']['level']*(int)get_module_setting("expgain","zork")+$expbonus);
            $session['user']['experience'] = max(0, (int)$session['user']['experience'] + $expgain);
            output("`@You gained `#%s `@experience.`n",$expgain);
            addnews("%s`@ has slain the vile `\$Grue `@!",$session['user']['name']);
        break;
        case "battle-defeat":
            // The forest's defeat kills the player: all gold and its forestexploss percent of experience, news.
            if (!zork_isours($args)) break;
            clear_module_pref("encounter", "zork");
        break;
        case "alter-gemchance":
            // The original's win paid no forest gem; 1 in 2147483647 is the nearest the forest's roll allows.
            if (zork_won()) {
                zork_won(false);
                $args['chance'] = 2147483647;
            }
        break;
        case "creatureportrait":
            // The battle screen's card: the Grue has no portrait of its own; show the monster fallback while its fight
            // is this player's (cosmetic only). The fight page's GET has no battle options, so its type is '' there.
            $creature = $args['creature'] ?? array();
            // The mark alone outlives a fight that ended another way (a successful Run): the stored fight must
            // carry this module's encounter id too, as the newday hook checks.
            $encounter = (string)get_module_pref("encounter", "zork");
            if (in_array($args['fight'] ?? '', array('forest', ''), true) && is_array($creature) &&
                (string)($creature['creatureid'] ?? '') === '2147483647' &&
                $encounter !== '' && str_contains((string)$session['user']['badguy'], $encounter)) {
                $args['type'] = 'monster';
            }
        break;
    }
    return $args;
}

function zork_runevent($type) {
    global $session;
    $session['user']['specialinc']="module:zork";
    $op = (string)httpget('op');

if ($op==""){
   set_module_pref("zorkperf",1,"zork");
   output("`2`n`nAs you are making your way through the forest, daydreaming about slaying the `b`@Green Dragon`2`b, you suddenly realize you've wandered wayyyy off the trail... `n`nYou notice it is getting `)dark `2and `)cloudy `2very rapidly. Glancing around in a panic, you begin to look for anything that might provide you with a wee bit o' `^light`2.`n`n  If you stay in the dark too long, you are likely to be eaten by a `\$`bGrue`b`2. `n`n");
   output("`7You are in an open field west of a big white house with a boarded front door.`n`n");
   output("`7There is a small mailbox here. `n`n");
   output(">_");
   addnav("What would you like to do?");
   addnav("Search");
   addnav("The Bushes","forest.php?op=bushes");
   addnav("The Trees","forest.php?op=trees");
   addnav("The House","forest.php?op=house");
   addnav("The Mailbox","forest.php?op=mailbox");
}

if($op=="bushes"){
    set_module_pref("wrong1",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
       addnav("Grue Attack","forest.php?op=attack");
       output("`n`2As you franticly search the `&bushes`2, you realize that you've taken too long!  The `\$Grue`2 found you! It's a fight to the death!`n`n");
    }else{
       output("`n`2You decide to search the bushes, hoping to find a discarded `^lantern `2or mayhap a `^torch`2. `n`n");
       output("`2Alas, you are not able to find anything suitable to set on `\$f`4ire`2.`n`n");
       output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
       if ((int)get_module_pref("wrong2","zork")==0) addnav("Search the House","forest.php?op=house");
       addnav("Search the Trees","forest.php?op=trees");
       if ((int)get_module_pref("wrong3","zork")==0) addnav("Search the Mailbox","forest.php?op=mailbox");
    }
}

if($op=="trees"){
    output("`n`2You decide to search the trees, hoping to find a branch to `\$burn`2. `n`n");
    output("`2You find a `\$J`@e`#w`\$e`%l `^E`&n`Qc`!r`@u`#s`\$t`%e`^d `&E`Qg`\$g`2!`n`n");
    output("`2You notice a slight rattle from within the `&E`Qg`\$g`2!`n`n");
    //Now we reset all the wrong answers since we got past that phase so we can use them again for the next phase
    set_module_pref("wrong1",0,"zork");
    set_module_pref("wrong2",0,"zork");
    set_module_pref("wrong3",0,"zork");
    set_module_pref("searchtimes",0,"zork");
    addnav("Continue On","forest.php?op=continue1");
}

if($op=="house"){
    set_module_pref("wrong2",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
       addnav("Grue Attack","forest.php?op=attack");
       output("`n`2As you franticly search around the `&house`2, you realize that you've taken too long!  The `\$Grue`2 found you! It's a fight to the death!`n`n");
    }else{
       output("`n`2You decide to search the house, hoping to find a `bold chair or table leg`b to `\$b`4urn`2. `n`n");
       output("`2Alas, you are not able to find anything suitable to set on `\$f`4ire`2.`n`n");
       output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
       if ((int)get_module_pref("wrong1","zork")==0) addnav("Search Bushes","forest.php?op=bushes");
       addnav("Search Tree","forest.php?op=trees");
       if ((int)get_module_pref("wrong3","zork")==0) addnav("Search Mailbox","forest.php?op=mailbox");
    }
}

if($op=="mailbox"){
    set_module_pref("wrong3",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
       addnav("Grue Attack","forest.php?op=attack");
       output("`n`2As you frantically search the `&mailbox`2, you realize that you've taken too long!  The `\$Grue`2 found you! It's a fight to the death!`n`n");
    }else{
       output("`n`2You decide to search the mailbox, hoping to find a letter or one of those annoying `bye olde credit card`b applications to burn. `n`n");
       output("`2You find a very small leaflet inside.  It says `6'Welcome to `@Legend of the Green Dragon`6!  `@LoGD`6 is a game of adventure, danger, and low cunning. In it you will explore some of the most amazing territory ever seen by mortals. No computer should be without one!'`n`n  `7\"What in the name of `QSix `7is a computer? `&you think to yourself.`7\"`n`n");
       output("`2Alas, you are not able to find anything suitable to set on `\$f`4ire`2.`n`n");
       output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
       if ((int)get_module_pref("wrong2","zork")==0) addnav("Search House","forest.php?op=house");
       if ((int)get_module_pref("wrong1","zork")==0) addnav("Search Bushes","forest.php?op=bushes");
       addnav("Search Tree","forest.php?op=trees");
    }
}

if ($op=="continue1"){
   output("`2`n`nYou are about ten feet above the ground nestled among some large branches.  The nearest branch above you is beyond your reach.`n`n");
   output("`2Beside you on the branch is a small `Qb`qird's `Qn`qest`2.  In the `Qn`qest`2 is a large `\$J`@e`#w`\$e`%l `^E`&n`Qc`!r`@u`#s`\$t`%e`^d `&E`Qg`\$g`2, `2apparently scavenged by a childless songbird.  Unlike most eggs, this one is hinged and closed with a delicate looking clasp.  The egg appears extremely fragile `7[it must be `2it`&al`\$ian`2!`7] `n`n");
   output("`2It's getting `)darker `2and `)darker `2by the second.  If only you had a wee bit o' `^light`2.`n`n  If you stay in the dark too long, you are likely to be eaten by a `\$`bGrue`b`2. `n`n");
   output("`7You are in an open field west of a big white house with a boarded front door.`n`n");
   output("`7There is a small mailbox here. `n`n");
   output(">_");
   addnav("Take Action!");
   addnav("Smash the Egg","forest.php?op=smash");
   addnav("Throw the Egg","forest.php?op=throw");
   addnav("Eat the Egg","forest.php?op=eat");
   addnav("Open the Egg","forest.php?op=open");
}

if($op=="smash"){
    output("`n`2Success!  You find a `^Golden Key `2inside! `n`n");
    output("`2Now, what to do with this key?`n`n");
    //Reset all the wrong answers since we got past that phase so we can use them again for the next phase
    set_module_pref("wrong1",0,"zork");
    set_module_pref("wrong2",0,"zork");
    set_module_pref("wrong3",0,"zork");
    set_module_pref("searchtimes",0,"zork");
    addnav("Continue On","forest.php?op=continue2");
}

if($op=="throw"){
    set_module_pref("wrong1",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
      addnav("Grue Attack","forest.php?op=attack");
       output("`n`2You hit the `\$Grue`2 with the egg!  Oh No! It's a fight to the death!`n`n");
    }else{
      output("`n`2If you throw it, how will you find it in the `)dark`2? `n`n");
      output("`2D'oh!`n`n");
      output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
      addnav("Smash the Egg","forest.php?op=smash");
      if ((int)get_module_pref("wrong2","zork")==0) addnav("Eat the Egg","forest.php?op=eat");
      if ((int)get_module_pref("wrong3","zork")==0) addnav("Open the Egg","forest.php?op=open");
  }
}

if($op=="eat"){
    set_module_pref("wrong2",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
       addnav("Grue Attack","forest.php?op=attack");
       output("`n`2You sit down to enjoy the egg!  You hear creeping behind you!  The `\$Grue`2 found you! It's a fight to the death!`n`n");
    }else{
       output("`n`2Opening your drooling maw, you prepare to take a bite out of this not-so-tasty looking `&E`Qg`\$g`2... `n`n");
      output("`2Now thats just silly, you cant eat a `\$J`@e`#w`\$e`%l `^E`&n`Qc`!r`@u`#s`\$t`%e`^d `&E`Qg`\$g`2! `n`n");
      output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
      if ((int)get_module_pref("wrong1","zork")==0) addnav("Throw the Egg","forest.php?op=throw");
      addnav("Smash the Egg","forest.php?op=smash");
      if ((int)get_module_pref("wrong3","zork")==0) addnav("Open the Egg","forest.php?op=open");
  }
}

if($op=="open"){
    set_module_pref("wrong3",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
       addnav("Grue Attack","forest.php?op=attack");
       output("`n`2You use your head to try to open the egg.  The `\$Grue `2hears the loud hollow coconut sound of your head!  It's a fight to the death!`n`n");
    }else{
       output("`n`2You have neither the tools nor the expertise. `n`n");
       output("`2Alas, the `&E`Qg`\$g `2proves to be one tough nut to crack... errr, `&E`Qg`\$g`2, to crack, that is.`n`n");
       output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
       if ((int)get_module_pref("wrong1","zork")==0) addnav("Throw The Egg","forest.php?op=throw");
       if ((int)get_module_pref("wrong2","zork")==0) addnav("Eat the Egg","forest.php?op=eat");
       addnav("Smash the Egg","forest.php?op=smash");
    }
}

if ($op=="continue2"){
   output("`2`n`nFlippin' Sweet!  After you bust open the `\$J`@e`#w`\$e`%l `^E`&n`Qc`!r`@u`#s`\$t`%e`^d `&E`Qg`\$g `2and get the `^Golden Key `2 out, you put two and two together, and figure this key must go somewhere, right?  Besides, it's getting `)darker `2and `)darker `2by the second.`n  If only you had a wee bit o' `^light`2.`n`n  If you stay in the dark too long, you are likely to be eaten by a `\$`bGrue`b`2. `n`n");
   output("`7You are in an open field west of a big white house with a boarded front door.`n`n");
   output("`7There is a small mailbox here. `n`n");
   output(">_");
   addnav("Hurry Up And...");
   addnav("Search the House","forest.php?op=house1");
   addnav("Search the Rocks","forest.php?op=rocks");
   addnav("Search the Bushes","forest.php?op=bush");
   addnav("Search the Leaves","forest.php?op=leaves");
}

if($op=="house1"){
    set_module_pref("wrong1",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
       addnav("Grue Attack","forest.php?op=attack");
       output("`n`2You took too long searching the `&house`2!  The `\$Grue`2 found you! It's a fight to the death!`n`n");
    }else{
       output("`n`2You begin to stumble in the `6fading daylight `2towards the house when you realize... `n`n");
       output("`n`2It is far to `)dark `2to do this safely... `n`n");
       output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
       if ((int)get_module_pref("wrong3","zork")==0) addnav("Search the Bush","forest.php?op=bush");
       addnav("Search the Leaves","forest.php?op=leaves");
       if ((int)get_module_pref("wrong2","zork")==0) addnav("Search the Rocks","forest.php?op=rocks");
    }
}

if($op=="rocks"){
    set_module_pref("wrong2",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
    addnav("Grue Attack","forest.php?op=attack");
    output("`n`2You took too long searching the `7rocks`2!  The `\$Grue`2 found you! It's a fight to the death!`n`n");
    }else{
    output("`2You get down on your hands and knees and begin to push `7rocks `2and `7stones`2 around, only to realize... `n`n");
    output("`2It is far to `)dark`2 to do this safely...`n`n");
    output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
    if ((int)get_module_pref("wrong1","zork")==0) addnav("Search the House","forest.php?op=house1");
    if ((int)get_module_pref("wrong3","zork")==0) addnav("Search the Bush","forest.php?op=bush");
    addnav("Search the Leaves","forest.php?op=leaves");
  }
}

if($op=="bush"){
    set_module_pref("wrong3",1,"zork");
	increment_module_pref("searchtimes",1,"zork");
    if ((int)get_module_pref("searchtimes","zork")>=3) {
       addnav("Grue Attack","forest.php?op=attack");
       output("`n`2You took too long searching the `@bushes`2!  The `\$Grue`2 found you! It's a fight to the death!`n`n");
    }else{
       output("`n`2Thinking that perhaps something might be hidden in the `@bushes`2, you frantically search them, only to realize... `n`n");
       output("`2It is far to `)dark`2 to do this safely...`n`n");
       output("`2You hear a `b`\$Grue`2`b nearby... better hurry!`n`n");
       addnav("Search the Leaves","forest.php?op=leaves");
       if ((int)get_module_pref("wrong1","zork")==0) addnav("Search the House","forest.php?op=house1");
       if ((int)get_module_pref("wrong2","zork")==0) addnav("Search the Rocks","forest.php?op=rocks");
    }
}

if($op=="leaves"){
    output("`n`2As you crawl towards a huge `qPile of Leaves`2, you discover a grating built right into the dirt! `n`n");
    output("`2Quickly, you slip the `^Golden Key`2 into the `QR`qu`Qs`qt`Qy `QP`qa`Qd`ql`Qo`qc`Qk`2, thus opening it and the grate! You see a metal ladder embedded into the wall of the hole.`n`n");
    //Reset all the wrong answers since we got past that phase so we can use them again for the next phase
    set_module_pref("wrong1",0,"zork");
    set_module_pref("wrong2",0,"zork");
    set_module_pref("wrong3",0,"zork");
    set_module_pref("searchtimes",0,"zork");
    addnav("Continue On","forest.php?op=continue3");
}

if ($op=="continue3"){
   output("`2`n`nStanding in front of this mysterious looking hole in the ground, you think to yourself `&'Well, there are really only two choices now:  Stay here and be a wuss, or take the ladder down into that hole!'  `2Besides, it's almost `)pitch black `2by now.  If only you had a wee bit o' `^light`2.`n`n  If you stay in the dark too long, you are likely to be eaten by a `\$`bGrue`b`2. `n`n");
   output("`7You are in an open field west of a big white house with a boarded front door.`n`n");
   output("`7There is a small mailbox here. `n`n");
   output(">_");
   addnav("What Will You Do?");
   addnav("No way, i am not going down there!","forest.php?op=noway");
   addnav("What the hell, down the hatch!","forest.php?op=hatch");
   }

if($op=="hatch"){
    // Someone else alive to blame for locking Deadmouse in (1.1.2's query used an undefined $id).
    $sql = "SELECT acctid,name FROM ".db_prefix("accounts")." WHERE alive=1 AND acctid<>? ORDER BY RAND() LIMIT 1";
    $res = db_query($sql, true, array((int)$session['user']['acctid']));
    $row = db_fetch_assoc($res);
    // No other living player: the original's stand-in name.
    $name = is_array($row) ? (string)$row['name'] : "`&P`)hair";
    output("`n`n `2Finally!  You made it! You go down the ladder into the hole.  You are standing in a small room, about 10 feet by 10 feet.  As the last of the daylight slips away, you have just enough time to see a table by the north wall with a `^Lantern `2resting upon it (which you immediately light!) `n`n");
    output("`2After turning on the `^Lantern`2, you see `\$Dead`7mouse `2 sitting there on a chair, giving you quite the scare!`n`n`Q\"Thanks for finally getting that stupid grate open!  `&%s `Qlocked me in here, and then hid the `^Golden Key `Qin that `\$J`@e`#w`\$e`%l `^E`&n`Qc`!r`@u`#s`\$t`%e`^d `&E`Qg`\$g `Qup in the tree.  That scoundrel is in for a thrashing when I get out of here!  Here, you can have this as a reward for busting me out of here.\" `n`n",$name);
       switch((int)e_rand(1,4)){
        case 1:
            $mingold=(int)get_module_setting("mingold","zork");
            $maxgold=(int)get_module_setting("maxgold","zork");
            $goldgain =max(0, (int)e_rand($mingold,$maxgold));
            $session['user']['gold']+=$goldgain;
            output("`\$Dead`7mouse `6gives you  a small leather pouch, filled with `^GOLD`6!  SCORE!`n");
            output("`@You've gained `^%s gold.",$goldgain);
            $session['user']['specialinc']="";
            addnews("%s`@ has escaped the `\$Grue `@ and made out like a bandit!",$session['user']['name']);
            addnav("To the forest","forest.php");
            output("`n`n`2You take your loot, stash it away safely, and climb up the ladder and head back to the forest.  The `^Lantern `2starts to flicker wildly, so you make haste for the Village...`n`n");
        break;
        case 2:
            $expgain =(((int)$session['user']['level']*(int)get_module_setting("dmexp","zork"))+((int)$session['user']['dragonkills']*(int)get_module_setting("dmdkbonus","zork")));
            output("`\$Dead`7mouse `6hurls sparkling dust into your face!  You feel strange, but more experienced.`n");
            output("`@You've gained `#%s `@experience.`n",$expgain);
            $session['user']['experience'] = max(0, (int)$session['user']['experience'] + $expgain);
            $session['user']['specialinc']="";
            addnews("%s`@ has escaped the `\$Grue `@ and made out like a bandit!",$session['user']['name']);
            addnav("To the forest","forest.php");
            output("`n`n`2Feeling more experienced, you climb up the ladder and head back to the forest.  The `^Lantern `2starts to flicker wildly, so you make haste for the Village...`n`n");
        break;
        case 3:
            $ffgain = (int)get_module_setting("ffgain","zork");
            $session['user']['turns'] = max(0, (int)$session['user']['turns'] + $ffgain);
            output("`\$Dead`7mouse `6shares some of the `\$Red Bull™ `6 he was drinking with you!`n");
            output("`6You've gained `&%s`6 Forest Fights!",$ffgain);
            $session['user']['specialinc']="";
            addnews("%s`@ has escaped the `\$Grue `@ and made out like a bandit!",$session['user']['name']);
            addnav("To the forest","forest.php");
            output("`n`n`2You are giddy like a schoolgirl after the drink! You climb up the ladder and head back to the forest.  The `^Lantern `2starts to flicker wildly, so you make haste for the Village...`n`n");
        break;
        case 4:
            $dmdeath = (int)get_module_setting("dmdeath","zork");
            $session['user']['deathpower'] = max(0, (int)$session['user']['deathpower'] + $dmdeath);
            output("`\$Dead`7mouse `6tells you that you don't look so good.  In fact, you look almost dead!`n");
            output("`6You've gained %s favor with `\$Ramius`6!",$dmdeath);
            $session['user']['specialinc']="";
            addnews("%s`@ has escaped the `\$Grue `@ and made out like a bandit!",$session['user']['name']);
            addnav("To the forest","forest.php");
            output("`n`n`2Feeling a wee bit out of sorts, you climb up the ladder and head back to the forest.  The `^Lantern `2starts to flicker wildly, so you make haste for the Village...`n`n");
        break;
    }
}

if($op=="noway"){
   output("`n`n `2As you are standing there shivering with fear, the `\$Grue `2 finally makes its move! Prepare for battle! `n`n");
   addnav("Grue Attack!","forest.php?op=attack");
    }

if ($op=="attack") {
    // The fight is handed to the forest: this page ends the event and links to the forest's fight page.
    if (!zork_startfight()) {
        // The forest would not take a new fight now (e.g. one is already stored): the event ends without it.
        output("`n`2Just as the `\$Grue `2lunges, a shaft of daylight breaks through the clouds and it slinks off into the shadows.  You hurry back to the forest.`0");
        addnav("Return to the forest","forest.php");
    } else {
        output("`n`2Out of the `)darkness `2comes the `\$Grue`2!  It's a fight to the death!`0");
        addnav("Fight the Grue","forest.php?op=fight");
    }
}
}
