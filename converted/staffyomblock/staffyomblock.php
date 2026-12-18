<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }


function staffyomblock_getmoduleinfo(){
	$info = array(
		"name"=>"Staff YOM Block",
		"version"=>"2.0.1",
		"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
		"category"=>"Mail",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/staffyomblock/staffyomblock.zip",
		"settings"=>array(
			"Staff YOM Block - Settings,title",
			"staff"=>"Staff Acctids of persons who will not get ANY yom from a non-admin user seperated by comma (empty = nobody is protected),text|",		),

	);
	return $info;
}


function staffyomblock_install(){
	// On Resurrection the mail page sends the message before the mailfunctions hook is called, so the send is stopped from
	// everyhit-loggedin, which runs first.
	module_addhook("everyhit-loggedin");
	return true;
}

function staffyomblock_uninstall(){
	return true;
}

// The account ids of the setting: whole numbers separated by commas; anything else is ignored.
function staffyomblock_protected(){
	$ids = array();
	foreach (explode(",", (string)get_module_setting("staff", "staffyomblock")) as $id){
		$id = trim($id);
		if (preg_match('/\A[1-9][0-9]{0,9}\z/', $id)) $ids[] = (int)$id;
	}
	return $ids;
}

function staffyomblock_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "everyhit-loggedin":
			// Only the mail page's send: a POST of mail.php?op=send.
			if (basename((string)($_SERVER['SCRIPT_NAME'] ?? '')) !== 'mail.php') break;
			if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || ($_GET['op'] ?? '') !== 'send') break;
			$protected = staffyomblock_protected();
			if (!$protected) break;
			// Staff themselves may mail anyone.
			if (staffyomblock_test_staff((int)($session['user']['superuser'] ?? 0))) break;
			$login = $_POST['to'] ?? '';
			if (!is_string($login) || $login === '') break;
			$rows = db_query("SELECT acctid, name FROM ".db_prefix('accounts')." WHERE login=?", true, array($login));
			if (count($rows) !== 1) break;
			$target = (int)$rows[0]['acctid'];
			if (!in_array($target, $protected, true)) break;
			require_once("lib/sanitize.php");
			$info = sprintf(translate_inline("You cannot mail to %s directly, please use the petition if you have a game problem."), full_sanitize((string)$rows[0]['name']));
			$subject = $_POST['subject'] ?? '';
			$body = $_POST['body'] ?? '';
			resurrection_refuse_inline(403, "This message cannot be sent.", "Ye Olde Poste Office", $info, array(translate_inline("Back to your Mail"), "mail.php"),
				array(array(translate_inline("Subject, not sent:"), is_string($subject) ? $subject : ''), array(translate_inline("Message, not sent:"), is_string($body) ? $body : '')));
		break;
	}
	return $args;
}

// Whether the account counts as staff: it holds a staff flag. The flags the game leaves out of the Grotto's, and the ones any
// account may set on itself, do not count.
function staffyomblock_test_staff($su) {
	return ($su & ~(SU_DOESNT_GIVE_GROTTO | SU_ANYONE_CAN_SET)) !== 0;
}
