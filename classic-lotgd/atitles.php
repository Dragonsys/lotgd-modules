<?

// Alternate Titles
// Alignment and race based titles, weapons and armor

function atitles_getmoduleinfo(){
	$info = array(
		"name"=>"Alternate Titles",
		"version"=>"0.3",
		"author"=>"Daniel Kalchev",
		"category"=>"General",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1229",
	);
        return $info;
}

function atitles_install(){
	require_once("lib/tabledescriptor.php");
        if (!is_module_active('atitles')){
                output_notl("`n`c`b`QAlternate titles Module - Installed`0`b`c");
        }else{
                output_notl("`n`c`b`QAlternate titles Module - Updated`0`b`c");
        }
        $atitlesdesc = array(
                'titleid'=>array(
                        'name'=>'titleid', 'type'=>'int(11) unsigned',
                        'extra'=>'auto_increment'
                        ),
                'dk'=>array(
                        'name'=>'dk', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'align'=>array(
                        'name'=>'align', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'race'=>array(
                        'name'=>'race', 'type'=>'varchar(100)', 'null'=>'0', 'default'=>""
                        ),
                'male'=>array(
                        'name'=>'male', 'type'=>'varchar(25)', 'null'=>'0', 'default'=>""
                        ),
                'female'=>array(
                        'name'=>'female', 'type'=>'varchar(25)', 'null'=>'0', 'default'=>""
                        ),
                'key-PRIMARY' => array(
                        'name' => 'PRIMARY',
                        'type' => 'primary key',
                        'unique' => '1',
                        'columns' => 'titleid',
                        ),
                'key-dk' => array(
                        'name' => 'dk',
                        'type' => 'key',
                        'columns' => 'dk',
                        ),
                );

        $aweaponsdesc = array(
                'weaponid'=>array(
                        'name'=>'weaponid',
                        'type'=>'int(11) unsigned',
                        'extra'=>'auto_increment'
                        ),
                'weaponname'=>array(
                        'name'=>'weaponname', 'type'=>'varchar(128)', 'null'=>'1'
                        ),
                'value'=>array(
                        'name'=>'value', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'damage'=>array(
                        'name'=>'damage', 'type'=>'int(11)', 'default'=>'1'
                        ),
                'level'=>array(
                        'name'=>'level', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'align'=>array(
                        'name'=>'align', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'race'=>array(
                        'name'=>'race', 'type'=>'varchar(100)', 'null'=>'0', 'default'=>""
                        ),
                'key-PRIMARY'=>array(
                        'name'=>'PRIMARY',
                        'type'=>'primary key',
                        'unique'=>'1',
                        'columns'=>'weaponid'
                        )
                );

        $aarmordesc = array(
                'armorid'=>array(
                        'name'=>'armorid',
                        'type'=>'int(11) unsigned',
                        'extra'=>'auto_increment'
                        ),
                'armorname'=>array(
                        'name'=>'armorname', 'type'=>'varchar(128)', 'null'=>'1'
                        ),
                'value'=>array(
                        'name'=>'value', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'defense'=>array(
                        'name'=>'defense', 'type'=>'int(11)', 'default'=>'1'
                        ),
                'level'=>array(
                        'name'=>'level', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'align'=>array(
                        'name'=>'align', 'type'=>'int(11)', 'default'=>'0'
                        ),
                'race'=>array(
                        'name'=>'race', 'type'=>'varchar(100)', 'null'=>'0', 'default'=>""
                        ),
                'key-PRIMARY'=>array(
                        'name'=>'PRIMARY',
                        'type'=>'primary key',
                        'unique'=>'1',
                        'columns'=>'armorid'
                        ),
                );



	synctable(db_prefix("atitles"), $atitlesdesc, true);
	synctable(db_prefix("aweapons"), $aweaponsdesc, true);
	synctable(db_prefix("aarmor"), $aarmordesc, true);

	module_addhook("superuser");
	module_addhook("dragonkilltext");
	module_addhook("modify-armor");
	module_addhook("change-dk-title");
}

function atitles_uninstall(){
        debug("Dropping atitles table");
        $sql = "DROP TABLE IF EXISTS " . db_prefix("atitles");
        db_query($sql);
        debug("Dropping aweapons table");
        $sql = "DROP TABLE IF EXISTS " . db_prefix("aweapons");
        db_query($sql);
        debug("Dropping aarmor table");
        $sql = "DROP TABLE IF EXISTS " . db_prefix("aarmor");
        db_query($sql);

        output_notl("`n`c`b`QAlternate Titles Module - Uninstalled`0`b`c");
        return true;
}

function atitles_dohook($hookname, $args){
        global $session;

	require_once("modules/atitles/atitles_func.php");
	$alignment=get_module_pref("alignment","alignment");
	$race=$session['user']['race'];
	$al=intalign($alignment);
        switch ($hookname){
                case "superuser":
                        if ($session['user']['superuser'] & SU_EDIT_USERS){
                                addnav("Editors");
                                addnav("Alternate Titles Editor","runmodule.php?module=atitles&mode=titleeditor");
                                addnav("Alternate Weapon Editor","runmodule.php?module=atitles&mode=weaponeditor");
                                addnav("Alternate Armor Editor","runmodule.php?module=atitles&mode=armoreditor");
                        }
                        break;
		case "dragonkilltext":
			$newtitle = get_dk_atitle($session['user']['dragonkills'], $session['user']['sex'], $alignment, $race);
			// Set the new title.
			$newname = change_player_title($newtitle);
			$session['user']['title'] = $newtitle;
			$session['user']['name'] = $newname;
			break;
		case "change-dk-title":
			// Needs to check if there are atitles at all!
			// Hack? create.php uses (0,$sex) so we assume that if first arg is 0 the next is $sex, and not alignment or race specific
			$args['title'] = get_dk_atitle($args['dragonkills'], $args['sex']);
			break;
		case "modify-armor":
			$sql = "SELECT * FROM " . db_prefix("aarmor") . " WHERE level=(select max(level) from " . db_prefix("aarmor") . " WHERE level<={$session['user']['dragonkills']}) AND defense={$args['defense']} ORDER BY value";
			$result = db_query($sql);
			if (db_num_rows($result) > 0)
				$args = db_fetch_assoc($result);
			break;
		case "modify-weapon":
			$sql = "SELECT * FROM " . db_prefix("aweapons") . " WHERE level=(select max(level) from " . db_prefix("aweapons") . " WHERE level<={$session['user']['dragonkills']}) AND defense={$args['defense']} ORDER BY value";
			$result = db_query($sql);
			if (db_num_rows($result) > 0)
				$args =  db_fetch_assoc($result);
			break;
                }

        return $args;
}

function atitles_run(){
        global $session;
        $mode = httpget('mode');
	switch ($mode) {
		case "titleeditor":
		        require_once("modules/atitles/titleedit.php");
			break;
		case "weaponeditor":
		        require_once("modules/atitles/weaponeditor.php");
			break;
		case "armoreditor":
		        require_once("modules/atitles/armoreditor.php");
			break;
	}
	require_once("lib/superusernav.php");
        superusernav();
        page_footer();
}
?>

