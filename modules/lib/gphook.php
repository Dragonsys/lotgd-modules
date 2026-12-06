<?

  global $session,$mostrecentmodule;
  require_once("modules/lib/gpfunc.php");
  $skillname = get_module_setting("skillname");
  $minename = get_module_setting("minename");
  switch($hookname){

    case "dragonkill":
      if (get_module_setting("dklevel") == 1) {
         set_module_pref("miningexp",1);
      }
    break;
  
    case "footer-hof":
			addnav("Warrior Rankings");
			addnav(get_module_setting("skillname"), "runmodule.php?module=".$mostrecentmodule."&op=hof");
		break;

    case "forest":
      if (get_module_setting("queryinvillage") == 0) {
        addnav("Walk To");
        addnav(get_module_setting("gathername"),"runmodule.php?module=".$mostrecentmodule."&op=query");
      }
    break;

    case "newday":
      set_module_pref("metalmined",0);
    break;

    case "village":
      if (get_module_setting("queryinvillage") == 1) {
        if ($session['user']['location'] == get_module_setting("queryloc") || get_module_setting("queryallvillage") == 1) {
          addnav($args["gatenav"]);
          addnav(get_module_setting("gathername"),"runmodule.php?module=".$mostrecentmodule."&op=query");
        }
      }

      if ($session['user']['location'] == get_module_setting("guildloc") || get_module_setting("guildallvillage") == 1) {
        addnav($args["tavernnav"]);
        addnav(get_module_setting("guildname"),"runmodule.php?module=".$mostrecentmodule."&op=smith");
      }
    break;

    case "charstats":
		addcharstat($skillname." Stats");
        if (get_module_pref("user_stats") == 1) {
		  addcharstat($skillname." Level", gpfunc_getLevel(get_module_pref("miningexp")));
          addcharstat($skillname." Exp", gpfunc_getExp(get_module_pref("miningexp"),gpfunc_getLevel(get_module_pref("miningexp"))));
          if (get_module_setting("useturns") == 1) {
            addcharstat($minename." Turns", (get_module_setting("numberdaily")-get_module_pref("metalmined")));
          }
        }

        if (get_module_pref("user_metals") == 1) {
          for($i = 1;$i <= 10;$i++) {
       	    if (get_module_pref("metal".$i."number")>0) {
              if (get_module_pref("user_stats") == 1) { addcharstat("=====","====="); }
    		  addcharstat(get_module_setting("metal".$i), get_module_pref("metal".$i."number"));
  			}
          }
        }

        if (get_module_pref("user_bars") == 1) {
          for($i = 1;$i <= 10;$i++) {
            if (get_module_pref("bar".$i."number")>0) {
              if (get_module_pref("user_stats") == 1) { addcharstat("=====","====="); }
    		  addcharstat(get_module_setting("bar".$i), get_module_pref("bar".$i."number"));
            }
          }
        }
   	break;

  }

?>