<?php
function commdisable_getmoduleinfo(){
        $info = array(
                "name"=>"Disable Commentary",
                "version"=>"1.0",
                "author"=>"<a href='http://www.shadowlegacy.com' target=_new>M. Sturman-ShadowLegacy.com</a>, based on Mutemod by Sneakabout",
                "category"=>"Administrative",
                "download"=>"http://www.altereduniverse.net/index.php?action=tpmod;dl=item26",
                "settings"=>array(
                        "Disable Commentary Settings,title",
                        "msg"=>"Message that shows to users when commentary is disabled,varchar|Commentary has been temperarily disabled",
                        "Coding purpose only,title",
                        "comm"=>"Is commentary disabled?,bool|0",
            )
        );
        return $info;
}
function commdisable_install(){
        module_addhook("insertcomment");
        module_addhook("village");
        return true;
}
function commdisable_uninstall(){
        return true;
}
function commdisable_dohook($hookname,$args){
        global $session;
        switch ($hookname){
        case "insertcomment":
                if (get_module_setting("comm")){
                        if (!$session['user']['superuser']){
                        $args['mute']=1;
                        $msg= get_module_setting("msg");
                        $msg ="`n`#$msg `n`n";
                        $args['mutemsg']=$msg;
                        }
                }
break;
        case "village":
                if ($session['user']['superuser']& SU_EDIT_COMMENTS){
                $comm = get_module_setting("comm");
                        addnav("Superuser");
                        if ($comm==0){
                        addnav("`\$Disable Commentary","runmodule.php?module=commdisable&op=disable");
                        }elseif ($comm==1){
                        addnav("`\$Enable Commentary","runmodule.php?module=commdisable&op=enable");
                        }
                }
break;
}
return $args;
}
function commdisable_run(){
        global $session;
         $op = httpget('op');
         page_header("Disable/Enable Commentary");
         switch ($op){
                case "disable":
                      set_module_setting("comm",1);
                      output("Commentary has been disabled. Users now cannot speak in commentary sections.");
                addnav("Back","village.php");
break;
                case "enable":
                      set_module_setting("comm",0);
                      output("Commentary has been enabled. Users may now speak again.");
                addnav("Back","village.php");
break;
         }
page_footer();
}
?>
