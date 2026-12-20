<?

  global $session,$mostrecentmodule;
  require_once("modules/lib/gpfunc.php");
  $op = httpget('op');
  $action = httpget('action');
  $item = httpget('item');
  $id = httpget('id');
  $numberdaily = get_module_setting("numberdaily");
  $enterlevel = get_module_setting("enterlevel");
  $maxlevel = get_module_setting("maxlevel");
  $maxmessage = get_module_setting("maxmessage");
  $gathername = get_module_setting("gathername");
  $metalname = get_module_setting("metalname");
  $barname = get_module_setting("barname");
  $guildname = get_module_setting("guildname");
  $raw2bar = get_module_setting("raw2bar");
  $bar2item = get_module_setting("bar2item");
  $minename = get_module_setting("minename");
  $skillname = get_module_setting("skillname");
    if ($op == "query"){
      page_header($gathername);
      if ($session['user']['level']<=$maxlevel) {
        if ($session['user']['level']<$enterlevel) {
          output("You feel you are too inexperienced to enter %s. You should be a higher level.`n`n",$gathername);
          addnav("Back");
          addnav("Back to the forest","forest.php");
        } else {
          if ($action == ""){
            output("You walk down into %s, spotting many %s to %s.",$gathername,$metalname,$minename);
            for($i = 1;$i <= 10;$i++) {
              if (gpfunc_getLevel(get_module_pref("miningexp")) >= get_module_setting("metal".$i."lvl") && get_module_setting("metal".$i) != "") {
                addnav($minename);
                addnav($minename." ".get_module_setting("metal".$i)."","runmodule.php?module=".$mostrecentmodule."&op=query&action=mine&item=".get_module_setting("metal".$i)."&id=".$i);
              }
            }
            addnav("Back");
			      addnav("Back to the forest","forest.php");
          } elseif ($action == "mine"){
            if (get_module_pref("metalmined") >= $numberdaily) {
              output("You approach the %s, but you are too tired. You know you have done alot today, and need to conserve your evengy.`n",$metalname);
              output("`%You need to wait until a new day to continue`0`n");
            } else {
              output("you go and %s some %s.`n",$minename,$item);
              set_module_pref("metal".$id."number",get_module_pref("metal".$id."number")+1);
              set_module_pref("metalmined",get_module_pref("metalmined")+1);
              if (get_module_setting("useturns") == 0) {
			    $session['user']['turns'] -= 1;
			  }
              set_module_pref("miningexp",get_module_pref("miningexp")+gpfunc_getItemExp(get_module_setting("metal".$id."lvl")));
              output("`%You gained 1 %s for a total of %s`0`n",$item,get_module_pref("metal".$id."number"));
            }
            addnav("Back");
            addnav("Back to ".$gathername,"runmodule.php?module=".$mostrecentmodule."&op=query");
          }
        }
      } else {
        page_header("What are you doing here?");
        output("%s",$maxmessage);
        addnav("Back");
        addnav("Back to the forest","forest.php");
      }
    } elseif ($op == "smith") {
      page_header($guildname);
      output("You walk into what looks like a small house. As you look around, you see two passages, one leads into the basement, and the other leads into another room.`n");
      output("As you look closely at the passages, You notice that the one leading into the basement has a sign above it stateing, 'The %ser's Workshop'.",$bar2item);
      output("The other passage has a sign reading, 'The %ser's Market'. `n You figure that the basement is a place to %s your items with the %s you gather in the forest, and the other room is where you can buy and sell them.`n",$bar2item,$bar2item,$metalname);
      addnav("Actions");
      addnav($bar2item." Items","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
      addnav("Buy Items","runmodule.php?module=".$mostrecentmodule."&op=buyitems");
      require_once("lib/villagenav.php");
      villagenav();
    } elseif ($op == "buyitems") {
      page_header("Koga's ".$bar2item." Shop");
      if ($action == "") {
        output("As you walk in to the small room, you notice a strange, muscular man sitting at the table. As you approach, he eyes you with a scary look. You fell like you aren't wanted, but just then the man says, 'Hey, come over here.'`n");
        output("You are scared to walk over, but you don't want to upset the man. 'Umm, hello?' you ask, still fixed updon how scary this man is. However, after you ask, he says in a very nice voice, 'Hey, don't be shy. Come and check out my wares.'`n");
        addnav("Actions");
        addnav("Go closer","runmodule.php?module=".$mostrecentmodule."&op=buyitems&action=closer");
        addnav("Back to the entrence","runmodule.php?module=".$mostrecentmodule."&op=smith");
      } elseif ($action == "closer") {
        output("You walk over to the man, surprised at his kindness. He is sitting behind an old wooden tabel, practically from the 
\stone age. As you get closer, you can see different items hanging on the walls.`n");
        output("'Hello!' The man says happily, 'My name is Koga. I welcome you to my shop. This is a shop that sells all the weapons and armor that players %s, but don't want to use. If you wish to %s item's too, head over to %s in the forest.`n",$bar2item,$bar2item,$gathername);
        output("He points to all of these items hung around the small room. You look around. 'Whenever you want to buy something, just tell me. Or you can leave, I won't mind. If you didn't want anything, then why should there be a problem?' he says.`n");
        //output("You also see another room in the corner, with a sign over the door labeled 'Raw Materials'. Koga notices your curiosity and says 'That's the Raw Materials shop. You can sell your %s and %s there.`n",$metalname,$barname);
        output("'I can also buy your current armor for `^%s`0 or your current wepon for `^%s`0 and sell it to Pegasus Armor or MightyE's Weaponry for you.",round(($session['user']['armorvalue']*.75),0),round(($session['user']['weaponvalue']*.75),0));
        addnav("Actions");
        //addnav("Raw Materials","runmodule.php?module=".$mostrecentmodule."&op=buyitems&action=raw");
        addnav("Back to the entrence","runmodule.php?module=".$mostrecentmodule."&op=smith");
        for($i = 1;$i <= 15;$i++) {
          if(get_module_setting("armor".$i."stock") > 0) {
            addnav("Buy Armor");
            addnav("Buy ".get_module_setting('armor'.$i)." (".$i." def) for ".get_module_setting("armor".$i."price")." gold","runmodule.php?module=".$mostrecentmodule."&op=buyitems&action=buyarmor&id=".$i."&item=".get_module_setting('armor'.$i)."");
          }
        }
        for($i = 1;$i <= 15;$i++) {
          if(get_module_setting("weapon".$i."stock") > 0) {
            addnav("Buy Weapons");
            addnav("Buy ".get_module_setting('weapon'.$i)." (".$i." dmg) for ".get_module_setting("weapon".$i."price")." gold","runmodule.php?module=".$mostrecentmodule."&op=buyitems&action=buyweapon&id=".$i."&item=".get_module_setting('weapon'.$i)."");
          }
        }
      } elseif ($action == "raw") {
        output("You walk into the room labeled 'Raw Materials'. You are in a good mood, as it seems Koga's happy attitude is contagious. As you walk in, you see another muscular figure glaring at you. You guess that it's another scary happy person like Koga, so you decide to look around.`n");
        output("'Hey, kid, if you're gonna buy something, then buy it or get out!'. The voice rattles you. You turn and look, and you start to think that the muscular man isn't so nice. Noticing you're new, the man says 'The name's Kage. I work this shop. Here you can buy or sell Raw Materials. If you're not here to do so, GET OUT!'`n");
        output("Immediately you start looking at the merchandise, and try not to tremble. Kage is scary looking on the outside, but also scary on the inside. You know you don't want to get on the bad side of this guy.`n");
      } elseif ($action == "buyarmor") {
        if ($session['user']['gold'] + $session['user']['armorvalue'] < get_module_setting("armor".$id."price")) {
           output("You reach into your pocket for enough gold to buy the new armor, but you realize you don't have enough! How embarrassing!");
           output("Koga notices you don't have enough gold and says, 'You don't have enough? That's fine, not a problem, go get some and come back, ok?' He smiles, and you wonder why he is always so happy...");
        } else {
          $currentItem = get_module_setting('armor'.$id);
          output("You give Koga `^%s`0 gold and he hands you a brand new `&%s`0 and `^%s`0 gold for your old armor.",get_module_setting("armor".$id."price"),$currentItem,round(($session['user']['armorvalue']*.75),0));
          $session['user']['gold'] += round(($session['user']['armorvalue']*.75),0);
          $session['user']['defense']-=$session['user']['armordef'];
  			  $session['user']['armordef'] = $id;
  			  $session['user']['defense']+=$session['user']['armordef'];
          $session['user']['armor'] = $item;
          $session['user']['armorvalue'] = get_module_setting("armor".$id."price");
          $session['user']['gold'] -= get_module_setting("armor".$id."price");
          set_module_setting("armor".$id."stock",(get_module_setting("armor".$id."stock"))-1);
        }
        addnav("Back");
        addnav("Back to the shop","runmodule.php?module=".$mostrecentmodule."&op=buyitems&action=closer");
      } elseif ($action == "buyweapon") {
        if ($session['user']['gold'] + $session['user']['weaponvalue'] < get_module_setting("armor".$id."price")) {
           output("You reach into your pocket for enough gold to buy the new weapon, but you realize you don't have enough! How embarrassing!");
           output("Koga notices you don't have enough gold and says, 'You don't have enough? That's fine, not a problem, go get some and come back, ok?' He smiles, and you wonder why he is always so happy...");
        } else {
          $currentItem = get_module_setting('weapon'.$id);
          output("You give Koga `^%s`0 gold and he hands you a brand new `&%s`0 and `^%s`0 gold for your old weapon.",get_module_setting("weapon".$id."price"),$currentItem,round(($session['user']['weaponvalue']*.75),0));
          $session['user']['gold'] += round(($session['user']['weaponvalue']*.75),0);
          $session['user']['attack']-=$session['user']['weapondmg'];
  			  $session['user']['weapondmg'] = $id;
  			  $session['user']['attack']+=$session['user']['weapondmg'];
          $session['user']['weapon'] = $item;
          $session['user']['weaponvalue'] = get_module_setting("weapon".$id."price");
          $session['user']['gold'] -= get_module_setting("weapon".$id."price");
          set_module_setting("weapon".$id."stock",(get_module_setting("weapon".$id."stock"))-1);
       }
       addnav("Back");
       addnav("Back to the shop","runmodule.php?module=".$mostrecentmodule."&op=buyitems&action=closer");
      }
	  } elseif ($op == "smithitems") {
      page_header("The ".$bar2item." Basement");
  		if ($action == "") {
  		  output("The basement is dark. Mold seems to spring up everywhere. You look around and see various tools to %s and %s items.",$bar2item,$raw2bar);
  		  addnav("Actions");
  		  addnav($raw2bar." ".$barname,"runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=smelt");
  		  addnav($bar2item." Items","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=smith");
  		  addnav("Back to the entrence","runmodule.php?module=".$mostrecentmodule."&op=smith");
  		} elseif ($action == "smelt") {
  		  if ($id == "") {
  		    output("You get ready to %s your %s.",$raw2bar,$metalname);
          for($i = 1;$i <= 10;$i++) {
    		    if (gpfunc_getLevel(get_module_pref("miningexp")) >= get_module_setting("bar".$i."lvl") && get_module_setting("bar".$i) != "") {
              addnav($raw2bar);
    		      addnav($raw2bar." ".get_module_setting("bar".$i)."","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=smelt&item=".get_module_setting("bar".$i)."&id=".$i);
            }
          }
          addnav("Back");
          addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
  		  } else {
    			if (get_module_pref("metal".get_module_setting("bar".$id."metal1")."number") >= get_module_setting("bar".$id."ammount1") && get_module_pref("metal".get_module_setting("bar".$id."metal2")."number") >= get_module_setting("bar".$id."ammount2") && get_module_pref("metal".get_module_setting("bar".$id."metal3")."number") >= get_module_setting("bar".$id."ammount3")) {
    			  output("You %s your %s and finish a beautiful new %s",$raw2bar,$metalname,$item);
    			  set_module_pref("metal".get_module_setting("bar".$id."metal1")."number",get_module_pref("metal".get_module_setting("bar".$id."metal1")."number") - get_module_setting("bar".$id."ammount1"));
    			  set_module_pref("metal".get_module_setting("bar".$id."metal2")."number",get_module_pref("metal".get_module_setting("bar".$id."metal2")."number") - get_module_setting("bar".$id."ammount2"));
    			  set_module_pref("metal".get_module_setting("bar".$id."metal3")."number",get_module_pref("metal".get_module_setting("bar".$id."metal3")."number") - get_module_setting("bar".$id."ammount3"));
    			  set_module_pref("bar".$id."number",get_module_pref("bar".$id."number")+1);
            set_module_pref("miningexp",get_module_pref("miningexp")+gpfunc_getItemExp(get_module_setting("bar".$id."lvl")));
    			} else {
    			  output("You get all ready to %s your %s, but you seem to not have enough %s! You think how stupid that was as you decide what to do next",$raw2bar,$metalname,$metalname);
                          if (get_module_setting("needed") == 1) {
                            if (get_module_setting("bar".$id."ammount1") > 0 && get_module_setting("bar".$id."ammount2") > 0 && get_module_setting("bar".$id."ammount3") > 0) { 
                              output("`n`n`$ You need %s %s, %s %s, and %s %s to make this item!",get_module_setting("bar".$id."ammount1"),get_module_setting("metal".get_module_setting("bar".$id."metal1")),get_module_setting("bar".$id."ammount2"),get_module_setting("metal".get_module_setting("bar".$id."metal2")),get_module_setting("bar".$id."ammount3"),get_module_setting("metal".get_module_setting("bar".$id."metal3")));  
                            } else if (get_module_setting("bar".$id."ammount1") > 0 && get_module_setting("bar".$id."ammount2") > 0) {
                              output("`n`n`$ You need %s %s and %s %s to make this item!",get_module_setting("bar".$id."ammount1"),get_module_setting("metal".get_module_setting("bar".$id."metal1")),get_module_setting("bar".$id."ammount2"),get_module_setting("metal".get_module_setting("bar".$id."metal2")));
                            } else {
                              output("`n`n`$ You need %s %s to make this item!",get_module_setting("bar".$id."ammount1"),get_module_setting("metal".get_module_setting("bar".$id."metal1")));
                            }
                          }
    			}
    			addnav("Back");
  			  addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=smelt");
  		  }
      } elseif ($action == "smith") {
        output("You get ready to create your own personal item.");
        for ($i = 1; $i <= 15; $i++) {
          if ((gpfunc_getLevel(get_module_pref("miningexp")) >= get_module_setting("armor".$i."lvl")) && (get_module_setting("armor".$i) != "")) {
             addnav($bar2item." Armor");
             addnav($bar2item." ".get_module_setting('armor'.$i)." (".$i." def)","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=smitharmor&item=".get_module_setting('armor'.$i)."&id=".$i);
          }
        }
        for ($i = 1; $i <= 15; $i++) {
          if ((gpfunc_getLevel(get_module_pref("miningexp")) >= get_module_setting("weapon".$i."lvl")) && (get_module_setting("weapon".$i) != "")) {
             addnav($bar2item." Weapons");
             addnav($bar2item." ".get_module_setting('weapon'.$i)." (".$i." dmg)","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=smithweapon&item=".get_module_setting('weapon'.$i)."&id=".$i);
          }
        }
        addnav("Back");
        addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
      } elseif ($action == "smitharmor") {
        if (get_module_pref("bar".get_module_setting("armor".$id."bars")."number") >= get_module_setting("armor".$id."barammount")) {
          output("You start working hard on your new armor. You want this one to be perfect because you made it yourself. You end up with a beautiful new %s",$item);
          set_module_pref("bar".get_module_setting("armor".$id."bars")."number",get_module_pref("bar".get_module_setting("armor".$id."bars")."number") - get_module_setting("armor".$id."barammount"));
          set_module_pref("miningexp",get_module_pref("miningexp")+gpfunc_getItemExp(get_module_setting("armor".$id."lvl")));
          addnav("Actions");
          if (get_module_setting("namelvl") == 0 || get_module_setting("namelvl") > gpfunc_getLevel(get_module_pref("miningexp"))) {
            addnav("Wear it","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=weararmor&item=".$item."&id=".$id."");
          } else {
		    rawoutput(translate_inline("What should the item be named?")."<form action='runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=weararmor&item=".$item."&id=".$id."' method='POST'><input type='text' name='item'><input type='submit' value='Wear It'></form>");
		    addnav("","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=weararmor&item=".$item."&id=".$id."");
		  }
          addnav("Sell it","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=sellarmor&item=".$item."&id=".$id."");
        } else {
          output("You get all ready to %s your new %s, but, you realize you don't have the %s you need!",$bar2item,$item,$barname);
          if (get_module_setting("needed") == 1) {
            output("`n`n`$ You need %s %ss to make this item!",get_module_setting("armor".$id."barammount"),get_module_setting("bar".get_module_setting("armor".$id."bars")));
          }
          addnav("Back");
          addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
        }
      } elseif ($action == "smithweapon") {
        if (get_module_pref("bar".get_module_setting("weapon".$id."bars")."number") >= get_module_setting("weapon".$id."barammount")) {
          output("You start working hard on your new weapon. You want this one to be perfect because you made it yourself. You end up with a beautiful new %s",$item);
          set_module_pref("bar".get_module_setting("weapon".$id."bars")."number",get_module_pref("bar".get_module_setting("weapon".$id."bars")."number") - get_module_setting("weapon".$id."barammount"));
          set_module_pref("miningexp",get_module_pref("miningexp")+gpfunc_getItemExp(get_module_setting("weapon".$id."lvl")));
          addnav("Actions");
          if (get_module_setting("namelvl") == 0 || get_module_setting("namelvl") > gpfunc_getLevel(get_module_pref("miningexp"))) {
		    addnav("Wear it","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=wearweapon&item=".$item."&id=".$id."");
		  } else {
		    addnav("","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=wearweapon&item=".$item."&id=".$id."");
		    rawoutput(translate_inline("What should the item be named?")."<form action='runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=wearweapon&item=".$item."&id=".$id."' method='POST'><input type='text' name='item'><input type='submit' value='Wear It'></form>");
		  }
          addnav("Sell it","runmodule.php?module=".$mostrecentmodule."&op=smithitems&action=sellweapon&item=".$item."&id=".$id."");
        } else {
          output("You get all ready to %s your new %s, but, you realize you don't have the %s you need!",$bar2item,$item,$barname);
          if (get_module_setting("needed") == 1) {
            output("`n`n`$ You need %s %ss to make this item!",get_module_setting("weapon".$id."barammount"),get_module_setting("bar".get_module_setting("weapon".$id."bars")));
          }
          addnav("Back");
          addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
        }
  	    } elseif ($action == "weararmor") {
  	    if (isset($_POST['item'])) { $item = $_POST['item']; }
        output("You are proud to wear your new %s, as you throw your old piece of junk into the scrap pile",$item);
        $session['user']['defense']-=$session['user']['armordef'];
			  $session['user']['armordef'] = $id;
			  $session['user']['defense']+=$session['user']['armordef'];
        $session['user']['armor'] = $item;
        $session['user']['armorvalue'] = get_module_setting("armor".$id."price");
        addnav("Back");
        addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
  		} elseif ($action == "sellarmor") {
        output("You put your armor on the table marked 'Sell items here', and it magically dissapears! You look closer at the table and notice there's %s gold on it!",round((get_module_setting("armor".$id."price")*.75),0));
        set_module_setting("armor".$id."stock",(get_module_setting("armor".$id."stock"))+1);
        $session['user']['gold'] += round((get_module_setting("armor".$id."price")*.75),0);
        addnav("Back");
        addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
  		} elseif ($action == "wearweapon") {
  		if (isset($_POST['item'])) { $item = $_POST['item']; }
        output("You are proud to wear your new %s, as you throw your old piece of junk into the scrap pile",$item);
        $session['user']['attack']-=$session['user']['weapondmg'];
			  $session['user']['weapondmg'] = $id;
			  $session['user']['attack']+=$session['user']['weapondmg'];
        $session['user']['weapon'] = $item;
        $session['user']['weaponvalue'] = get_module_setting("weapon".$id."price");
        addnav("Back");
        addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
  		} elseif ($action == "sellweapon") {
        output("You put your weapon on the table marked 'Sell items here', and it magically dissapears! You look closer at the table and notice there's %s gold on it!",round((get_module_setting("weapon".$id."price")*.75),0));
        set_module_setting("weapon".$id."stock",(get_module_setting("weapon".$id."stock"))+1);
        $session['user']['gold'] += round((get_module_setting("weapon".$id."price")*.75),0);
        addnav("Back");
        addnav("Back","runmodule.php?module=".$mostrecentmodule."&op=smithitems");
  		}
    } elseif ($op == "hof") {
      page_header("Highest ".$skillname." Level");
    	$acc = db_prefix("accounts");
    	$mp = db_prefix("module_userprefs");
    	$sql = "SELECT $acc.name AS name,
    		$acc.acctid AS acctid,
    		$mp.value AS miningexp,
    		$mp.userid FROM $mp INNER JOIN $acc
    		ON $acc.acctid = $mp.userid
    		WHERE $mp.modulename = '".$mostrecentmodule."'
    		AND $mp.setting = 'miningexp'
    		AND $mp.value > 1 ORDER BY ($mp.value+0)
    		DESC limit ".get_module_setting("hoflist")."";
    	$result = db_query($sql);
    	$rank = translate_inline("Level");
    	$name = translate_inline("Name");
    	output("`n`b`c`@Highest`$ Mining `@Level`n`n`c`b");
    	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center'>");
    	rawoutput("<tr class='trhead'><td align=center>$name</td><td align=center>$rank</td></tr>");
    	for ($i=0;$i < db_num_rows($result);$i++){
    		$row = db_fetch_assoc($result);
    		if ($row['name']==$session['user']['name']){
    			rawoutput("<tr class='trhilight'><td>");
    		}else{
    			rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td align=left>");
    		}
    		output_notl("%s",$row['name']);
    		rawoutput("</td><td align=right>");
    		output_notl("%s",gpfunc_getLevelExp($row['miningexp']));
    		rawoutput("</td></tr>");
    	}
    	rawoutput("</table>");
    	addnav("Back to HoF", "hof.php");
    	villagenav();
    } else {
      page_header("Abyss");
      output("You are walking in the abyss. How did you get here? There was no way into this place. Are you a hacker?");
      addnav("Back");
      addnav("Back to the Village","village.php");
    }
  page_footer();
?>