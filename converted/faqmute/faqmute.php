<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

function faqmute_getmoduleinfo(){
	$info = array(
		"name"=>"Newbie Mute",
		"version"=>"2.0.1",
		"author"=>"Booger<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/faqmute/faqmute.zip",
		"prefs"=>array(
			"Newbie Mute User Prefs, title",
			"seenfaq"=>"Has the player seen the FAQ,bool|0",
		)
	);
	return $info;
}

function faqmute_install(){
	module_addhook("insertcomment");
	module_addhook("faq-posttoc");
	module_addhook("bioinfo");
	return true;
}

function faqmute_uninstall(){
	return true;
}

function faqmute_dohook($hookname,$args){
	global $session;
	$seen=get_module_pref("seenfaq");
	switch ($hookname) {
	case "insertcomment":
		if (!$seen && !$session['user']['dragonkills']) {
			$args['mute']=1;
			$mutemsg="`n`\$You have to read the FAQ before you can post comments. You can find it in any town.`0`n`n";
			$mutemsg=translate_inline($mutemsg);
			$args['mutemsg']=$mutemsg;
		}
		break;
	case "faq-posttoc":
		// The FAQ also opens for visitors who are not signed in: there is no player to mark then.
		if (!$seen && !empty($session['user']['loggedin'])) set_module_pref("seenfaq",true);
		break;
	case "bioinfo":
		$id = (int)($args['acctid'] ?? 0);
		$seen=get_module_pref("seenfaq",false,$id);
		if ((((int)($session['user']['superuser'] ?? 0)) & SU_EDIT_COMMENTS) &&
				$seen && !($args['dragonkills'] ?? 0)) {
			$ret = $_GET['ret'] ?? '';
			if (!is_string($ret)) $ret = '';
			addnav("Mute Player Options");
			addnav("FAQmute player","runmodule.php?module=faqmute&op=faqmute&char=".$id."&ret=".rawurlencode($ret));
		}
		break;
	}
	return $args;
}

// The reset was a GET of bio.php?op=faqmute with no permission check. It is now this page: staff with
// SU_EDIT_COMMENTS only, a GET that shows a button, and a POST that resets the flag.
function faqmute_run(){
	global $session;
	require_once("lib/content_editor.php");
	check_su_access(SU_EDIT_COMMENTS);
	$char = $_GET['char'] ?? '';
	$id = (is_string($char) && ctype_digit($char)) ? (int)$char : 0;
	$ret = $_GET['ret'] ?? '';
	if (!is_string($ret)) $ret = '';
	$bio = "bio.php?char=".$id."&ret=".rawurlencode($ret);
	$url = "runmodule.php?module=faqmute&op=faqmute&char=".$id."&ret=".rawurlencode($ret);
	$rows = db_query("SELECT name FROM ".db_prefix("accounts")." WHERE acctid=?", true, array($id));
	page_header("Newbie Mute");
	if ($id <= 0 || count($rows) !== 1) {
		output("`nThere is no such player.`n");
		villagenav();
		page_footer();
	}
	$context = (string)$session['user']['acctid'].':faqmute:'.$id;
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		output("`nReset the FAQ seen status of %s`0? They must read the FAQ again before they can post comments.`n`n", $rows[0]['name']);
		rawoutput(resurrection_content_form($url, 'faqmute', $context)
			. '<button class="' . resurrection_button_class(true) . '">'
			. htmlspecialchars(translate_inline('FAQmute player'), ENT_QUOTES, 'UTF-8') . '</button></form>');
		addnav("Return");
		addnav("Back to the biography", $bio);
		page_footer();
	}
	resurrection_consume_action('faqmute', $context);
	set_module_pref("seenfaq",false,false,$id);
	output("`nPlayer's FAQ seen status reset.`n");
	addnav("Return");
	addnav("Back to the biography", $bio);
	page_footer();
}
