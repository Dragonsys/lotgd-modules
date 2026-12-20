<?php
function phpbb_getmoduleinfo(){
	$info = array(
		"name"=>"phpbb Integration",
		"author"=>"`%Simon Welsh",
		"vertxtloc"=>"http://simon.geek.nz/",
		"version"=>"1.1.0",
		"category"=>"Forums",
		"settings"=>array(
			"phpbb Integration Settings,title",
//			"type"=>"Type of forum to intergrate with,enum,1,SMF,0,phpBB|0",
			"server"=>"Name of the server that the database is on,text|localhost",
			"user"=>"Name of the user used to connect to the server,text|",
			"password"=>"Password of the above user,text|",
			"database"=>"Name of the database,text|",
			"prefix"=>"Table prefix,text|phpbb_",
		),
		"prefs"=>array(
			"phpbb Integration Prefs,title",
			"id"=>"id of the corresponding user,int",
		),
	);
	return $info;
}
function phpbb_install(){
	debug("Installing module.");
	module_addhook("process-create");
	return true;
}
function phpbb_uninstall(){
	debug("Uninstalling module.");
	return true;
}
function phpbb_dohook($hookname, $args){
	switch($hookname){
		case "process-create":
			$id = $args['acctid'];
			$login = $args['name'];
			if(isset($args['email'])) $email = $args['email'];
			else $email = "";
			$password = $args['pass1'];
			if(substr($password,0,5) == "!md5!") $password = substr($password,5);
			else $password = md5($password);
			$link = mysql_connect(get_module_setting("server"),get_module_setting("user"),get_module_setting("password"),true);
			if(!$link) die(mysql_error());
			if(!mysql_select_db(get_module_setting("database"),$link)) die(mysql_error());
			switch (0) {
				case 0: // phpBB
					$sql = "INSERT INTO `".get_module_setting("prefix")."users` (`username`,`user_password`,`user_regdate`,`user_email`)
					VALUES
					('".$login."', '".$password."', ".strtotime("now").", '".$email."')";
				break;
				case 1: // SMF
					$regOptions['register_vars'] = array(
						'memberName' => "'$login'",
						'emailAddress' => "'$email'",
						'passwd' => '\'' . sha1(strtolower($login) . $password) . '\'',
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
				break;
			}
			if(!mysql_query($sql,$link)) die(mysql_error());
			$newid = mysql_insert_id($link);
			set_module_pref("id",$newid,false,$id);
			mysql_close($link);
			unset($link);
		break;
	}
	return $args;
}
?>