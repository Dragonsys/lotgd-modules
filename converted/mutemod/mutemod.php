<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

// Version 1.1 - no longer lifts tempmutes when player resurrects
//             - made it possible to extend temp bans
//             - removed the extra page and added support for returning to whence you came from

function mutemod_getmoduleinfo(){
	$info = array(
		"name"=>"Mute Moderation",
		"version"=>"2.0.1",
		"author"=>"Sneakabout<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mutemod/mutemod.zip",
		"prefs"=>array(
			"Mute Moderation User Preferences,title",
            "muted"=>"Is this person muted?,bool|0",
            "tempmute"=>"For how many days is the player muted for?,int|0",
        )
	);
	return $info;
}

function mutemod_install(){
	module_addhook("insertcomment");
	module_addhook("bioinfo");
	module_addhook("newday");
	return true;
}

function mutemod_uninstall(){
	return true;
}

// The mute actions, each a POST to this module's page (Resurrection: a change is never made by a GET link).
function mutemod_button($op, $label, $id, $ret){
	global $session;
	$url = "runmodule.php?module=mutemod&op=".$op."&id=".(int)$id."&ret=".rawurlencode($ret);
	$context = (string)$session['user']['acctid'].":".(int)$id.":".$op;
	rawoutput(resurrection_content_form($url, "mutemod-".$op, $context, resurrection_presentation('inline-form'))
		."<button class='button'>".htmlspecialchars(translate_inline($label), ENT_QUOTES, 'UTF-8')."</button></form> ");
}

function mutemod_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "insertcomment":
		if (get_module_pref("muted")) {
			$args['mute']=1;
			$mutemsg="`n`\$You have been muted by the staff for abusing the commentary function. You may not speak until this mute is lifted.`0`n`n";
			$mutemsg=translate_inline($mutemsg);
			$args['mutemsg']=$mutemsg;
		} elseif ((int)get_module_pref("tempmute")) {
			$args['mute']=1;
			$mutemsg="`n`\$You have been temporarily muted by the staff for abusing the commentary function.";
			if ((int)get_module_pref("tempmute") == 1){
				$mutemsg.=" You may speak again after %s day.`0`n`n";
			} else {
				$mutemsg.=" You may speak again after %s days.`0`n`n";
			}
			$mutemsg=sprintf(translate_inline($mutemsg), (int)get_module_pref("tempmute"));
			$args['mutemsg']=$mutemsg;
		}
		break;
	case "bioinfo":
		$id = (int)($args['acctid'] ?? 0);
		// Handle the ability for super users to mute/unmute the player.
		if (((int)($session['user']['superuser'] ?? 0)) & SU_EDIT_COMMENTS) {
			require_once("lib/content_editor.php");
			$ret = httpget("ret");
			if (!is_string($ret)) $ret = "";
			$muted = get_module_pref("muted", false, $id);
			$tmuted = (int)get_module_pref("tempmute", false, $id);
			if ($muted) {
				output("`n`\$This player has been permanently muted!`0`n");
			}
			if ($tmuted) {
				if ($tmuted == 1){
					output("`n`\$This player has been muted for %s day!`0`n", $tmuted);
				} else {
					output("`n`\$This player has been muted for %s days!`0`n", $tmuted);
				}
			}
			output("`n`^Mute Player Options:`0`n");
			if ($muted) {
				mutemod_button("unmute", "Un-mute player", $id, $ret);
			} else {
				mutemod_button("mute", "Mute player", $id, $ret);
			}
			if ($tmuted) {
				mutemod_button("exttempmute", "Extend tempmute", $id, $ret);
				mutemod_button("untempmute", "Un-tempmute player", $id, $ret);
			} else {
				mutemod_button("tempmute", "Tempmute player", $id, $ret);
			}
			output_notl("`n");
		}
		break;
	case "newday":
		$tmuted = (int)get_module_pref("tempmute");
		if ($tmuted && ($args['resurrection'] ?? '') != 'true') set_module_pref("tempmute",$tmuted-1);
		break;
	}
	return $args;
}

function mutemod_domute($id, $op){
	global $session;
	if ($op=="mute") {
		set_module_pref("muted",1,"mutemod",$id);
		modulehook("mute",array("userid"=>$id, "staffid"=>$session['user']['acctid'], "when"=>date("Y-m-d H:i:s")));
		output("`n`\$This player has now been muted!");
		output("`nThis will last until it is lifted, by you or another member of staff!`0`n");
	} elseif ($op=="unmute") {
		set_module_pref("muted",0,"mutemod",$id);
		output("`n`\$This player has now been unmuted!");
		output("`nThey can talk again!`0`n");
	} elseif ($op=="tempmute") {
		set_module_pref("tempmute",1,"mutemod",$id);
		modulehook("tempmute",array("userid"=>$id, "staffid"=>$session['user']['acctid'], "length"=>1,"when"=>date("Y-m-d H:i:s")));
		output("`n`\$This player has now been muted temporarily!");
		output("`nThey cannot talk until the next new day!`0`n");
	} elseif ($op=="untempmute") {
		set_module_pref("tempmute",0,"mutemod",$id);
		output("`n`\$This player has now been unmuted (from a temporary mute)!");
		output("`nThey can talk again!`0`n");
	} elseif ($op=="exttempmute") {
		$tmuted = (int)get_module_pref("tempmute","mutemod",$id)+1;
		set_module_pref("tempmute",$tmuted,"mutemod",$id);
		modulehook("tempmute",array("userid"=>$id, "staffid"=>$session['user']['acctid'], "length"=>$tmuted,"when"=>date("Y-m-d H:i:s")));
		output("`n`\$This player's tempory mute has been extended!");
		output("`nThey cannot talk until %s days have passed!`0`n", $tmuted);
	}
}

function mutemod_run(){
	global $session;
	require_once("lib/content_editor.php");
	check_su_access(SU_EDIT_COMMENTS);
	$op = httpget('op');
	$id = (int)httpget('id');
	$ret = httpget('ret');
	if (!is_string($ret)) $ret = "";
	$bio = "bio.php?char=".$id."&ret=".rawurlencode($ret);
	if (!is_string($op) || !in_array($op, ["mute","unmute","tempmute","untempmute","exttempmute"], true) || $id < 1) {
		resurrection_refuse_page(400, "Unknown mute action. Nothing was changed.", "Mute Moderation",
			"Unknown mute action. Nothing was changed.", null);
	}
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		resurrection_refuse_page(405, "Use the buttons in the player's bio. Nothing was changed.", "Mute Moderation",
			"Use the buttons in the player's bio. Nothing was changed.", ["Return to the bio", $bio]);
	}
	resurrection_consume_action("mutemod-".$op, (string)$session['user']['acctid'].":".$id.":".$op);
	page_header("Mute Moderation");
	mutemod_domute($id, $op);
	addnav("Return");
	addnav("Return to the bio", $bio);
	page_footer();
}
