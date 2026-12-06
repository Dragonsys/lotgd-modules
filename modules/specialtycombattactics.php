<?php

// Begin Combat Arts Specialty

  function specialtycombattactics_getmoduleinfo() {
    $info = array(
      "name" => "Specialty - Combat Tactics",
      "author" => "CJ Vaughn based on Dark Arts specialty by Eric Stevens",
      "version" => "0.2a",
      "download" => "http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1129",
      "category" => "Specialties",
      "prefs" => array(
        "Specialty - Combat Tactics User Prefs,title",
        "skill" => "Skill points in Combat Arts,int|0",
        "uses" => "Uses of Combat Arts allowed,int|0",
      ),
    );

    return $info;

  }



  function specialtycombattactics_install() {
    module_addhook("choose-specialty");
    module_addhook("set-specialty");
    module_addhook("fightnav-specialties");
    module_addhook("apply-specialties");
    module_addhook("newday");
    module_addhook("incrementspecialty");
    module_addhook("specialtynames");
    module_addhook("specialtymodules");
    module_addhook("specialtycolor");
    module_addhook("dragonkill");

    return true;

  }



  function specialtycombattactics_uninstall() {
    $sql = "UPDATE ". db_prefix("accounts") ." SET
      specialty='' WHERE specialty='CT'";
    db_query($sql);

    return true;

  }



  function specialtycombattactics_dohook($hookname,$args) {
    global $session,$resline;
    $spec = "CT";
    $name = "Combat Tactics";
    $ccode = "`$";

    switch ($hookname) {
      case "dragonkill":
        set_module_pref("uses", 0);
        set_module_pref("skill", 0);
      break;

      case "choose-specialty":
        if ($session['user']['specialty'] == "" || $session['user']['specialty'] == '0') {
          addnav("$ccode$name`0","newday.php?setspecialty=". $spec ."$resline");
          $t1 = translate_inline("Playing war with BB guns");
          $t2 = appoencode(translate_inline("$ccode$name`0"));
          rawoutput("<a class='link' href='newday.php?setspecialty=$spec$resline'>$t1 ($t2)</a><br />");
          addnav("","newday.php?setspecialty=$spec$resline");
        }
      break;

      case "set-specialty":
        if($session['user']['specialty'] == $spec) {
          page_header($name);
          output("`5Growing up, you recall playing all sorts of wargames; on your own, battling imaginary foes, or with friends dominating them with your superior skills.");
          output("From an early age, you began to grasp concepts of tactic and maneuvers in combat.");
          output("On into your teen years, you became a tactical genius, and soon became a prime candidate for the West Canada Confederacy's Ranger University.");
         }
      break;

      case "specialtycolor":
        $args[$spec] = $ccode;
      break;

      case "specialtynames":
        $args[$spec] = translate_inline($name);
      break;

      case "specialtymodules":
        $args[$spec] = "specialtycombattactics";
      break;

      case "incrementspecialty":
        if($session['user']['specialty'] == $spec) {
          $new = get_module_pref("skill") + 1;
          set_module_pref("skill", $new);
          $name = translate_inline($name);
          $c = $args['color'];
          output("`n%sYou gain a level in `&%s%s to `#%s%s!",$c, $name, $c, $new, $c);
          $x = $new % 3;

          if ($x == 0) {
            output("`n`^You gain an extra use point!`n");
            set_module_pref("uses", get_module_pref("uses") + 1);
          }
          else {
            if (3-$x == 1) {
              output("`n`^Only 1 more skill level until you gain an extra use point!`n");
            }
            else {
              output("`n`^Only %s more skill levels until you gain an extra use point!`n", (3-$x));
            }
          }

          output_notl("`0");

        }
      break;

      case "newday":
        $bonus = getsetting("specialtybonus", 1);
        if ($session['user']['specialty'] == $spec) {
          $name = translate_inline($name);
          if ($bonus == 1) {
            output("`n`7For being interested in %s%s`7, you recieve `^`7 extra `&%s%s`7 use for today.`n", $ccode, $name, $bonus, $ccode, $name);
          }
          else {
            output("`n`7For being interested in %s%s`7, you recieve `^%s`7 extra `&%s%s`7 uses for today.`n", $ccode, $name, $bonus, $ccode, $name);
          }
        }

        $amt = (int)(get_module_pref("skill") / 3);
        if ($session['user']['specialty'] == $spec) $amt = $amt + $bonus;
        set_module_pref("uses", $amt);
      break;

      case "fightnav-specialties":
        $uses = get_module_pref("uses");
        $script = $args['script'];
        if ($uses > 0) {
          addnav(array("$ccode$name (%s points)`0", $uses), "");
          addnav(array("$ccode &#149; Call For Backup`7 (%s)`0", 1), $script ."op=fight&skill=$spec&l=1", true);
        }
        if ($uses > 1) {
          addnav(array("$ccode &#149; Ambush`7 (%s)`0", 2), $script ."op=fight&skill=$spec&l=2", true);
        }
        if ($uses > 2) {
          addnav(array("$ccode &#149; Disarm`7 (%s)`0", 3), $script ."op=fight&skill=$spec&l=3", true);
        }
        if ($uses > 4) {
          addnav(array("$ccode &#149; Flashbang Grenade`7 (%s)`0", 1), $script ."op=fight&skill=$spec&l=5", true);
        }
      break;

      case "apply-specialties":
        $skill = httpget('skill');
        $l = httpget('l');
        if ($skill==$spec) {
          if (get_module_pref("uses") >= $l) {
            switch($l) {
              case 1:
                apply_buff('ct1', array(
                  "startmsg" => "`\$You radio in for backup troops.",
                  "name" => "`\$Reinforcements",
                  "rounds" => 5,
                  "wearoff" => "Your support personel fall back.",
                  "minioncount" => round($session['user']['level'] / 3) + 1,
                  "maxbadguydamage" => round($session['user']['level'] / 2, 0) + 1,
                  "effectmsg" => "`)A support troop hits {badguy}`) for `^{damage}`) damage.",
                  "effectnodmgmsg" => "`)A support troop tries to hit {badguy}`) but `\$MISSES`)!",
                  "schema" => "module-specialtycombattactics"
                ));
              break;

              case 2:
                apply_buff('ct2', array(
                  "startmsg" => "`\$You pull out an extra Combat Knife while {badguy} isn't looking.",
                  "effectmsg" => "You surprise {badguy} with a surprise attack, hurting it for `^{damage}`) points!",
                  "rounds" => 1,
                  "minioncount" => 1,
                  "maxbadguydamage" => round($session['user']['attack'] * 3, 0),
                  "minbadguydamage" => round($session['user']['attack'] * 1.5, 0),
                  "schema" => "module-specialtycombattactics"
                ));
              break;

              case 3:
                apply_buff('ct3', array(
                  "startmsg" => "`\$You disarm {badguy}'s weapon!.",
                  "name" => "`\$Disarm",
                  "rounds" => 5,
                  "wearoff" => "{badguy} finds its weapon again.",
                  "badguydmgmod" => 0.5,
                  "roundmsg" => "{badguy} has no weapon, and deals only half damage!",
                  "schema" => "module-specialtycombattactics"
                ));
              break;

              case 5:
                apply_buff('ct5', array(
                  "startmsg" => "`\$You toss a flashbang grenade and {badguy}'s vision and hearing is greatly impaired.",
                  "name" => "`\$Flashbang Grenade",
                  "rounds" => 5,
                  "wearoff" => "The damaging effects from the flash grenade fade from your victim.",
                  "badguyatkmod" => 0,
                  "badguydefmod" => 0,
                  "roundmsg" => "{badguy} is blinded and deaf, and cannot attack or defend.",
                  "schema" => "module-specialtycombattactics"
                ));
              break;

            }

              set_module_pref("uses", get_module_pref("uses") - $l);

          }
          else {
            apply_buff('ct0', array(
              "startmsg" => "Exhausted, you try your best tactics, and fail.  {badguy} does not relent, and continues attacking.",
              "rounds" => 1,
              "schema" => "module-specialtycombattactics"
            ));
          }
        }               

    }

    return $args;

  }



  function specialtycombattactics_run() {
  }

// End "Scorched Arcadia" Combat Tactics Specialty

?>