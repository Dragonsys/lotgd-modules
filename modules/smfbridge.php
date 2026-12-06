<?php
function smfbridge_getmoduleinfo(){
        $info = array(
                "name"=>"SMF Integration",
                "author"=>"`%Simon Welsh(smf code from phpbb.php), <a href='http://www.shadowlegacy.com' target=_new>ShadowRaven</a>(Melissa Sturman) SMF bridge",
                "version"=>"1.0",
                "category"=>"Forums",
                "download"=>"http://www.dragonprime.net",
                "description"=>"Automatically creates forum account for new users for SMF forum",
                "settings"=>array(
                        "SMF Integration Settings,title",
                        "server"=>"Name of the server that the database is on,text|localhost",
                        "user"=>"Name of the user used to connect to the server,text|",
                        "password"=>"Password of the above user,text|",
                        "database"=>"Name of the database,text|",
                        "prefix"=>"Table prefix,text|smf_",
                        "forum"=>"Forum URL,text|http://",
                        "from"=>"Account ID of who the mail should be from -use 0 for a system message,int|0",
                ),
                "prefs"=>array(
                        "SMF Integration Prefs,title",
                        "id"=>"id of the corresponding user,int",
                        "Forum password(coding purpose only),title",
                        "pass"=>"Forum password,text|",
                        "NOTICE: The Password will become invalid when user changes their password on the forum!!,note",
                        "sent"=>"Been sent their password?,bool|0",
                ),
        );
        return $info;
}
function smfbridge_install(){
        module_addhook("process-create");
        module_addhook("newday");
        return true;
}
function smfbridge_uninstall(){
        return true;
}
function smfbridge_dohook($hookname, $args){
        global $session;
            switch ($hookname){
                case "process-create":
                        $id = $args['acctid'];
                        $login = $args['name'];
                        $string = 'ABCDEFGHIJKLMNPQRSTUVWXYZ123456789';
                        $pass = "";
                        for ($i=0; $i<6; $i++) $pass .= $string{mt_rand(0, strlen($string)-1)};
                        set_module_pref('pass',$pass,'smfbridge',$id);
                        if(isset($args['email'])) $email = $args['email'];
                        else $email = "";
                        $link = mysql_connect(get_module_setting("server"),get_module_setting("user"),get_module_setting("password"),true);
                        if(!$link) die(mysql_error());
                        if(!mysql_select_db(get_module_setting("database"),$link)) die(mysql_error());
                                        $regOptions['register_vars'] = array(
                                                'memberName' => "'$login'",
                                                'emailAddress' => "'$email'",
                                                'passwd' => '\'' . sha1(strtolower($login) . $pass) . '\'',
                                                'passwordSalt' => '\'' . substr(md5(rand()), 0, 4) . '\'',
                                                'posts' => 0,
                                                'dateRegistered' => time(),
                                                'memberIP' => "'{$_SERVER['REMOTE_ADDR']}'",
                                                'memberIP2' => "'{$_SERVER['REMOTE_ADDR']}'",
                                                'validation_code' => "''",
                                                'realName' => "'$login'",
                                                'personalText' => '\'\'',
                                                'pm_email_notify' => 1,
                                                'ID_THEME' => 0,
                                                'ID_POST_GROUP' => 4,
                                                'lngfile' => "''",
                                                'buddy_list' => "''",
                                                'pm_ignore_list' => "''",
                                                'messageLabels' => "''",
                                                'personalText' => "''",
                                                'websiteTitle' => "''",
                                                'websiteUrl' => "''",
                                                'location' => "''",
                                                'ICQ' => "''",
                                                'AIM' => "''",
                                                'YIM' => "''",
                                                'MSN' => "''",
                                                'timeFormat' => "''",
                                                'signature' => "''",
                                                'avatar' => "''",
                                                'usertitle' => "''",
                                                'secretQuestion' => "''",
                                                'secretAnswer' => "''",
                                                'additionalGroups' => "''",
                                                'smileySet' => "''",
                                                'is_activated'=>1,
                                                );
                                        $sql = "INSERT INTO ".get_module_setting("prefix")."members
                        (" . implode(', ', array_keys($regOptions['register_vars'])) . ")
                VALUES (" . implode(', ', $regOptions['register_vars']) . ')';

                        if(!mysql_query($sql,$link)) die(mysql_error());
                        $newid = mysql_insert_id($link);
                        set_module_pref("id",$newid,false,$id);
                        mysql_close($link);
                        unset($link);

                      break;
            case "newday":
                if(get_module_pref("sent") == 0 && get_module_pref("pass") != ''){
                        $forumurl = get_module_setting("forum");
                        if ($forumurl == ''){
                            $forumurl = "Error: please contact admin to set the forum address.";
                        }else{
                              $forumurl = $forumurl;
                        }
                        $pwd = get_module_pref("pass");
                        $name = $session['user']['login'];
                        $id = $session['user']['acctid'];
                        $subj = sprintf("Forum Login Info");
                        $msg = sprintf("Welcome! A forum account has been automatically created for you.`n Your login details with your TEMP password are:`n`n Forum URL: %s `nUsername: %s `nTemp Password: %s `n`n Please change your password once you log in to the forum, thanks.`n`n Have fun!",$forumurl,$name,$pwd);
                        require_once("lib/systemmail.php");
                        systemmail($id,$subj,$msg,get_module_setting("from"));
                        set_module_pref("sent",1);
                }
            break;
            }
        return $args;
}
?>
