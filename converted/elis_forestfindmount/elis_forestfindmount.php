<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**********************************
  2005 by Basilius/Eliwood
**********************************/
require_once "lib/e_rand.php";
require_once "lib/buffs.php";


function elis_forestfindmount_getmoduleinfo()
{
  $info = array(
    "name"=>"Forestfindmount",
    "category"=>"Eliwoods Module",
    "author"=>"`QEliwood`0<br>Converted by Eric Baugh",
    "version"=>"2.0.1",
    "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/elis_forestfindmount/elis_forestfindmount.zip",
    "settings"=>array(
      "Forestfindmount,title",
      "catchchance"=>"Chance to catch the mount (Second argument in function e_rand),range,10,100,1|25",
    )
  );
  return $info;
}

function elis_forestfindmount_install()
{
  module_addeventhook("forest", "return 75;");
  return true;
}

function elis_forestfindmount_uninstall()
{
  return true;
}

function elis_forestfindmount_dohook($hookname,$args){
	return $args;
}

function elis_forestfindmount_runevent($type,$link)
{
	global $session;
  /* Define specialinc */
  $session['user']['specialinc'] = "module:elis_forestfindmount";
  /* Select all cols from table mounts, additional count of all mounts, smallest of mountid, highest of mountid */
  $mountresult = db_query("SELECT count(mountid) AS count, min(mountid) AS minmounts, max(mountid) AS maxmounts FROM ".db_prefix("mounts"), true);
  $mount = db_fetch_assoc($mountresult);
  if (!is_array($mount)) $mount = array();
  /* define values (local values: constants could be defined only once per request) */
  $minmounts = (int)($mount['minmounts'] ?? 0);
  $maxmounts = (int)($mount['maxmounts'] ?? 0);
  $mountcount = (int)($mount['count'] ?? 0);
  $mountidarg = httpget('mountid');
  if($mountidarg === false || $mountidarg === '') $findmountid = (int)e_rand($minmounts,$maxmounts);
  else $findmountid = (int)$mountidarg;
  /* Get mount per id */
  $special_mount_result = db_query("SELECT * FROM ".db_prefix("mounts")." WHERE mountid=?", true, array($findmountid));
  $special_mount = db_fetch_assoc($special_mount_result);
  if (!is_array($special_mount)) $special_mount = array();
  debug("Num of Rows: ".db_num_rows($special_mount_result)."`n ID: ".$findmountid."`n smalles ID: ".$minmounts."`n highest ID: ".$maxmounts."`n Totely mounts: ".$mountcount);
  $catchchance = (int)get_module_setting("catchchance");
  switch (httpget('op')):
    case "":
    case "search":
        if((int)$session['user']['hashorse'] == 0 && db_num_rows($special_mount_result)>0 && $findmountid!=0)
        {
          output("`3While you travel through the forest, you see a shade in some distance.`n");
          output("As you approach the shade, you can see that it is a young `^%s`3.`n",$special_mount['mountname']);
          output("You are confident that you can catch it.");
          addnav("Catch it","forest.php?op=catch&mountid=".(int)$special_mount['mountid']);
          addnav("Forget it","forest.php?mountid=0");
        }
        else
        {
          if($findmountid>0)
            output("`3While you travel through the forest, you see a shade in some distance.`n");
          output("`3But you think that you must defeat any creatures, and so you go back into the forest.`n`n");
          if($session['user']['turns']>0)
          {
            output("`#But you lose one forestfight!");
            $session['user']['turns'] -= 1;
          }
          $session['user']['specialinc'] = "";
        }
      break;
    case "catch":
      $session['user']['specialinc'] = "";
      if (!isset($special_mount['mountid']))
      {
        // The mount was removed since the offer: nothing to catch, nothing changes.
        output("`3When you look again, the shade has gone.");
        break;
      }
        output("`3You take a Rope and you try to catch `^%s`3.`n",$special_mount['mountname']);
        $rand = (int)e_rand(0,$catchchance);
        debug("Rand: $rand");
        if($rand > $catchchance-2)
        {
          output("`3And the luck is with you, the rope has catchet it. You have a new mount, congratulations!");
          $session['user']['hashorse'] = (int)$special_mount['mountid'];
          // The page's stat bar reads the mount loaded at the start of the request; load the new one, as the stables do.
          global $playermount;
          require_once("lib/mounts.php");
          $playermount = getmount($session['user']['hashorse']);
          // The mount's stored buff, read and checked as the stables read it; a malformed one is not applied
          // (the new day applies the mount's buff as usual).
          try {
            $buff = \Resurrection\Game\BuffState::mount(\Resurrection\Security\ScalarState::read($special_mount['mountbuff'] ?? ''), $session['user']);
            apply_buff("mount",$buff);
          } catch (DomainException|UnexpectedValueException $e) {
          }
        }
        else
        {
          output("`3But its not your day now. `^%s`3 has been flee, and you lose a forest fight.",$special_mount['mountname']);
          if($session['user']['turns']>0) $session['user']['turns']--;
        }
      break;
    endswitch;
}

function elis_forestfindmount_run()
{

}
