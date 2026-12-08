<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	Modified by MarcTheSlayer
	05/04/2012 - v1.0.0
	+ This is a modified version of the module 'forestprefs' by Thanatos.
	  I've stripped out everything apart from the code to allow auto levelling
	  in the forest when the player has enough experience for the next level.
	+ Changed the file name to suit its function.
	21/04/2012 - v1.0.1
	+ Level bug found and fixed by Aeolus. :)
	16/08/2018 - v1.0.2
	+ Added code for referrals and companions. Thanks Aeolus. :)
*/
function autolevel_getmoduleinfo()
{
	$info = array(
		"name"=>"Auto Level Up",
		"description"=>"Allow players to auto level up in the forest instead of fighting a Master.",
		"version"=>"2.0.1",
		"author"=>"`4Thanatos`2, modified by `@MarcTheSlayer`0<br>Converted by Eric Baugh",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/autolevel/autolevel.zip",
		"category"=>"Forest",
		"settings"=>array(
			"levellimit"=>"Maximum level that can be gained:,int|15",
			"`2If you have modified your game to have more levels than 15 then enter the highest level here else leave it at 15.,note",
		),
		"prefs"=>array(
			"Fight Master Training,title",
				"autotrain"=>"Level up automatically?,bool",
		),
	);
	return $info;
}

function autolevel_install()
{
	module_addhook('village');
	module_addhook('battle-victory');
	module_addhook('footer-prefs');
	autolevel_renameprefs(array('user_autotrain'=>'autotrain'));
	return TRUE;
}

function autolevel_optionfields()
{
	return array(
		'autotrain'=>array('bool', 'Level up automatically?'),
	);
}

function autolevel_uninstall()
{
	return TRUE;
}

function autolevel_dohook($hookname,$args)
{
	if( $hookname == 'footer-prefs' )
	{
		autolevel_optionsnav();
		return $args;
	}
	if( get_module_pref('autotrain') != 1 ) return $args;

	global $session, $companions;

	switch($hookname)
	{
		case 'village':
			blocknav('train.php');
		break;

		case 'battle-victory':
			if( (int)get_module_setting('levellimit') > $session['user']['level'] )
			{
				require_once('lib/experience.php');
				$reqexp = exp_for_next_level($session['user']['level'],$session['user']['dragonkills']);
				if( $session['user']['experience'] + (int)($args['creatureexp'] ?? 0) >= $reqexp )
				{
					require_once('lib/increment_specialty.php');
					$session['user']['level']++;
					$session['user']['maxhitpoints']+=10;
					$session['user']['hitpoints'] = $session['user']['maxhitpoints'];
					$session['user']['soulpoints']+=5;
					$session['user']['attack']++;
					$session['user']['defense']++;
					output('`n`c`b`2-=-`@=-=`2-=- `@You Level Up! `2-=-`@=-=`2-=-`0`b`c`n');
					output("`#You advance to level `^%s`#!`n", $session['user']['level']);
					output("Your maximum hitpoints are now `^%s`#!`n", $session['user']['maxhitpoints']);
					output("You gain an attack point!`n");
					output("You gain a defense point!");
					modulehook('training-victory', $args);

					// Reward referrals
					if( $session['user']['referer'] > 0 && ($session['user']['level'] >= getsetting('referminlevel',4) || $session['user']['dragonkills'] > 0) && $session['user']['refererawarded'] < 1 )
					{
						$sql = "UPDATE " . db_prefix('accounts') . " SET donation = donation+? WHERE acctid = ?";
						db_query($sql, true, [(int)getsetting('refereraward',25), (int)$session['user']['referer']]);
						require_once('lib/systemmail.php');
						$session['user']['refererawarded'] = 1;
						$subj = array("`%One of your referrals advanced!`0");
						$body = array("`&%s`# has advanced to level `^%s`#, and so you have earned `^%s`# points!", $session['user']['name'], $session['user']['level'], getsetting('refereraward', 25));
						systemmail($session['user']['referer'],$subj,$body);
					}

					// Level-Up companions
					if( getsetting("companionslevelup", 1) == true && is_array($companions) )
					{
						$newcompanions = $companions;
						foreach( $companions as $name => $companion )
						{
							$companion['attack'] = $companion['attack'] + ($companion['attackperlevel'] ?? 0);
							$companion['defense'] = $companion['defense'] + ($companion['defenseperlevel'] ?? 0);
							$companion['maxhitpoints'] = $companion['maxhitpoints'] + ($companion['maxhitpointsperlevel'] ?? 0);
							$companion['hitpoints'] = $companion['maxhitpoints'];
							$newcompanions[$name] = $companion;
						}
						$companions = $newcompanions;
					}

					increment_specialty("`^");
					output_notl("`n`c`b`2-=-`@=-=`2-=-`@=-=`2-=-`@=-=`2-=-`@=-=`2-=-`@=-=`2-=-`0`b`c`n");
				}
			}
		break;
	}
	return $args;
}

// Player options page. Resurrection's Preferences page refuses every module preference a player posts (prefs.php keeps
// user_ and check_ preferences fail-closed), so this module's player options have no user_ prefix and are set here, on
// the module's own page, reached from a link on Preferences. Each field is a type and a label: bool, int (min, max),
// text (max length), textarea (max length) or enum (value => label).
function autolevel_optionsnav(){
	addnav("Module Options");
	addnav("Automatic level up","runmodule.php?module=autolevel&op=options");
}

function autolevel_optionvalue($field, $posted){
	if ($field[0] == "bool") {
		if ($posted === null) return "0";
		return $posted === "1" ? "1" : null;
	}
	if (!is_string($posted)) return null;
	switch ($field[0]) {
	case "int":
		if (!preg_match('/\A-?[0-9]+\z/', $posted)) return null;
		$value = (int)$posted;
		return ($value < $field[2] || $value > $field[3]) ? null : (string)$value;
	case "text":
	case "textarea":
		$posted = str_replace("\r\n", "\n", $posted);
		return mb_strlen($posted) > $field[2] ? null : $posted;
	case "enum":
		return array_key_exists($posted, $field[2]) ? $posted : null;
	}
	return null;
}

function autolevel_optioncontrol($key, $field, $value){
	$name = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
	$label = htmlspecialchars(full_sanitize(translate_inline($field[1])), ENT_QUOTES, 'UTF-8');
	$value = (string)$value;
	$shown = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
	switch ($field[0]) {
	case "bool":
		return "<p><label><input type='checkbox' name='$name' value='1'".($value ? " checked" : "")."> $label</label></p>";
	case "int":
		return "<p><label>$label <input type='number' name='$name' min='".(int)$field[2]."' max='".(int)$field[3]."' step='1' value='$shown'></label></p>";
	case "text":
		return "<p><label>$label <input type='text' name='$name' maxlength='".(int)$field[2]."' value='$shown'></label></p>";
	case "textarea":
		return "<p><label>$label<br><textarea name='$name' rows='8' cols='60' maxlength='".(int)$field[2]."'>$shown</textarea></label></p>";
	case "enum":
		$out = "<p><label>$label <select name='$name'>";
		foreach ($field[2] as $option => $text) {
			$out .= "<option value='".htmlspecialchars((string)$option, ENT_QUOTES, 'UTF-8')."'".((string)$option === $value ? " selected" : "").">"
				.htmlspecialchars(full_sanitize(translate_inline($text)), ENT_QUOTES, 'UTF-8')."</option>";
		}
		return $out."</select></label></p>";
	}
	return "";
}

function autolevel_run(){
	global $session;
	$back = array('Back to Preferences', 'prefs.php');
	if (httpget('op') !== 'options') {
		resurrection_refuse_page(404, 'There is no such page.', 'Automatic Level Up', 'There is no such page.', $back);
	}
	require_once("lib/content_editor.php");
	$fields = autolevel_optionfields();
	$url = "runmodule.php?module=autolevel&op=options";
	$context = (string)$session['user']['acctid'].":options";
	page_header("Automatic Level Up");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		resurrection_consume_action("autolevel-options", $context);
		$values = array();
		foreach ($fields as $key => $field) {
			$values[$key] = autolevel_optionvalue($field, $_POST[$key] ?? null);
			if ($values[$key] === null) {
				resurrection_refuse_page(400, 'That option value is not allowed. Nothing was changed.', 'Automatic Level Up',
					'That option value is not allowed. Nothing was changed.', array('Back to the options', $url));
			}
		}
		foreach ($values as $key => $value) set_module_pref($key, $value);
		output("`@Your options are saved.`0`n`n");
	}
	if ($fields) {
		rawoutput(resurrection_content_form($url, "autolevel-options", $context));
		foreach ($fields as $key => $field) rawoutput(autolevel_optioncontrol($key, $field, get_module_pref($key)));
		rawoutput("<button class='".resurrection_button_class(true)."'>".htmlspecialchars(translate_inline("Save"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	addnav("Return");
	addnav("Back to Preferences", "prefs.php");
	page_footer();
}

// Moves 1.1.2's user_ and check_ preference names to this module's new ones. A player's old value wins over a row
// already stored under the new name.
function autolevel_renameprefs($names){
	$table = db_prefix("module_userprefs");
	foreach ($names as $old => $new) {
		db_query("DELETE n FROM $table n JOIN $table o ON o.modulename=n.modulename AND o.userid=n.userid WHERE n.modulename=? AND n.setting=? AND o.setting=?", true, ["autolevel", $new, $old]);
		db_query("UPDATE $table SET setting=? WHERE modulename=? AND setting=?", true, [$new, "autolevel", $old]);
	}
}
