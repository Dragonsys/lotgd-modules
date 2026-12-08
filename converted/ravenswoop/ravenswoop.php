<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
* Date:         April 17, 2005
* Author:       Robert of MaddRio dot com
* LOGD VER:     Module for v1.0.2
*/
function ravenswoop_getmoduleinfo(){
     $info = array(
          "name"=>"Raven Swoop",
          "version"=>"2.0.1",
          "author"=>"`2Robert`0<br>Converted by Eric Baugh",
          "category"=>"Forest Specials",
          "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ravenswoop/ravenswoop.zip",
          );
     return $info;
}

function ravenswoop_install(){
        module_addeventhook("forest", "return 100;");
        return true;
}

function ravenswoop_uninstall(){
        return true;
}

function ravenswoop_dohook($hookname,$args){
        return $args;
}
function ravenswoop_runevent($type){
global $session;
output("`n`n`2A large Raven swoops down upon you.  `n`n ");
      switch (e_rand(1,8)){
      case 1: case 5: output("The bird poo's on your armour, you lost a charm point!");
       if ($session['user']['charm'] > 0) $session['user']['charm']--;
       break;
      case 2: case 6: output("The Raven strikes your arm, you are slightly injured!");
       $session['user']['hitpoints']=(int)round($session['user']['hitpoints']*.95);
       break;
      case 3: case 7: output("The Raven strikes your armour, you fall to the ground and lose a turn!");
       if ($session['user']['turns'] > 0) $session['user']['turns']--;
       break;
      case 4: case 8: output("The Raven strikes your head, you are injured quite a bit!");
       $session['user']['hitpoints']=(int)round($session['user']['hitpoints']*.75);
       break;
      }
}
function ravenswoop_run(){
}
