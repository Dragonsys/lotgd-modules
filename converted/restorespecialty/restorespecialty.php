<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function restorespecialty_getmoduleinfo(){
   $info = array(
      "name"=>"Restore Specialty",
      "author"=>"Chris Vorndran<br>Converted by Eric Baugh",
      "category"=>"General",
      "version"=>"2.0.1",
	  "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/restorespecialty/restorespecialty.zip",
	  "vertxtloc"=>"http://dragonprime.net/users/Sichae/",
	  "description"=>"In case a database gets corrupted, this module will reset specialty points for a user, based on their level.",
      "prefs"=>array(
         "hasuser"=>"Has this user's specialty been fixed up?,bool|0",
      ),
   );
   return $info;
}
function restorespecialty_install(){
   module_addhook("newday");
   return true;
}
function restorespecialty_uninstall(){
   return true;
}
function restorespecialty_dohook($hookname,$args){
   global $session;
   switch ($hookname){
      case "newday":
         if (!get_module_pref("hasuser")){
            $specialties = modulehook("specialtymodules");
            $spec = (string)($specialties[$session['user']['specialty']] ?? '');
            $a = (int)$session['user']['level'];
            // A player with no known specialty has no specialty module to fix.
            if ($spec !== '') {
               set_module_pref("uses",(int)ceil($a/3),$spec);
               set_module_pref("skill",$a,$spec);
            }
            set_module_pref("hasuser",1);
         }
         break;
      }
   return $args;
}
