<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function inclandesc_getmoduleinfo(){
	$info = array(
		"name"=>"Internal Clan Description",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"category"=>"Clan",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/inclandesc/inclandesc.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Allows a clan to set an internal description for their clan, only viewable by their clan.",
		"prefs-clans"=>array(
			"Internal Clan Description,title",
				"offset"=>"Can officers alter/set the Internal Clan Description?,bool|0",
				"intclandesc"=>"Internal clan description,textarea|",
				"id"=>"Acctid of Setter,int|0",
			),
		);
	return $info;
}
function inclandesc_install(){
	module_addhook("clanhall");
	module_addhook("scene");
	return true;
}
function inclandesc_uninstall(){
	return true;
}

/** The longest description the page accepts. */
function inclandesc_limit(){
	return 2000;
}

/** May the signed-in player set the description of their clan? (Leaders and founders; officers when the clan allows it.) */
function inclandesc_canedit(){
	global $session;
	$clanid = (int)($session['user']['clanid'] ?? 0);
	$rank = (int)($session['user']['clanrank'] ?? 0);
	if ($clanid < 1 || $rank <= CLAN_APPLICANT) return false;
	if ($rank >= CLAN_LEADER) return true;
	return $rank == CLAN_OFFICER && (int)get_module_objpref("clans", $clanid, "offset", "inclandesc") === 1;
}

/** A stored description as the game prints it: a trailing lone grave accent is dropped, line breaks become codes. */
function inclandesc_text($text){
	$text = (string)$text;
	if (preg_match('/(`+)\z/', $text, $m) && strlen($m[1]) % 2 === 1) $text = substr($text, 0, -1);
	require_once("lib/nltoappon.php");
	return nltoappon($text);
}

/** Prints the description of the signed-in player's clan, with the name of whoever set it. */
function inclandesc_show($clanid){
	$clandesc = (string)get_module_objpref("clans", $clanid, "intclandesc", "inclandesc");
	if ($clandesc == "") return false;
	$id = (int)get_module_objpref("clans", $clanid, "id", "inclandesc");
	$rows = db_query("SELECT name FROM ".db_prefix("accounts")." WHERE acctid=?", true, array($id));
	$name = count($rows) === 1 ? (string)$rows[0]['name'] : translate_inline("`iunknown`i");
	output("`b`&Internal Clan Description`b: `#by %s`0`n", $name);
	output_notl("%s`n", inclandesc_text($clandesc));
	return true;
}

function inclandesc_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "scene":
			// The editor page has a banner of its own; no other page does.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'inclandesc') {
				$args['file'] = 'assets/inclandesc/scene.webp';
				$args['alt'] = translate_inline('The clan hall');
			}
			break;
		case "clanhall":
			// Fires only on the clan hall page, which only the clan's own members get (applicants never do).
			$clanid = (int)$session['user']['clanid'];
			if ($clanid < 1 || (int)$session['user']['clanrank'] < CLAN_MEMBER) break;
			if (inclandesc_canedit()){
				addnav("Clan Options");
				addnav("Change Internal Description","runmodule.php?module=inclandesc&op=enter");
			}
			output_notl("`n");
			inclandesc_show($clanid);
			break;
		}
	return $args;
}

function inclandesc_run(){
	global $session;
	require_once("lib/content_editor.php");
	$title = "Change Internal Description";
	$clanid = (int)$session['user']['clanid'];
	$rank = (int)$session['user']['clanrank'];
	$back = array("Return to the clan hall", "clan.php");
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$op = (string)httpget('op');
	// The page is for the clan's leaders (and its officers when the leader allows it); the link is only a convenience.
	if (!inclandesc_canedit()){
		resurrection_refuse_page(403, "You may not change the internal clan description.", $title,
			"You may not change the internal description of your clan. Nothing was changed.", $back);
	}
	$url = "runmodule.php?module=inclandesc&op=";
	$context = (int)$session['user']['acctid'].":".$clanid.":".$rank;
	$limit = inclandesc_limit();
	$message = "";

	if ($posted){
		if (!in_array($op, array("enter", "officers"), true)){
			resurrection_refuse_page(400, "Invalid request.", $title, "That is not a change the page offers. Nothing was changed.", array("Return to the editor", $url."enter"));
		}
		resurrection_consume_action("inclandesc-".$op, $context.":".$op);
		try {
			if ($op === "enter"){
				$newdesc = $_POST['newdesc'] ?? '';
				if (!is_string($newdesc)) throw new DomainException("Invalid description.");
				$newdesc = trim(str_replace("\r\n", "\n", $newdesc));
				if (mb_strlen($newdesc, 'UTF-8') > $limit) throw new DomainException("long");
				if (preg_match('//u', $newdesc) !== 1 || str_contains($newdesc, "\0")) throw new DomainException("Invalid description.");
				resurrection_player_mutation(function() use ($clanid, $newdesc){
					global $session;
					if (!inclandesc_canedit()) throw new DomainException("Not allowed.");
					set_module_objpref("clans", $clanid, "intclandesc", $newdesc, "inclandesc");
					set_module_objpref("clans", $clanid, "id", (int)$session['user']['acctid'], "inclandesc");
				});
				$message = $newdesc === "" ? "cleared" : "saved";
			}elseif ($op === "officers"){
				if ($rank < CLAN_LEADER) throw new DomainException("Only a leader may change this.");
				$on = (int)get_module_objpref("clans", $clanid, "offset", "inclandesc") === 1 ? 0 : 1;
				resurrection_player_mutation(function() use ($clanid, $on){
					global $session;
					if ((int)$session['user']['clanrank'] < CLAN_LEADER) throw new DomainException("Not allowed.");
					set_module_objpref("clans", $clanid, "offset", $on, "inclandesc");
				});
				$message = $on ? "officers-on" : "officers-off";
			}else{
				throw new DomainException("Unknown action.");
			}
		} catch (DomainException $error) {
			$why = $error->getMessage() === "long"
				? sprintf(translate_inline("The description is longer than %s characters. Nothing was changed."), $limit)
				: translate_inline("The internal description was not changed. Nothing was changed.");
			resurrection_refuse_page(409, "The internal clan description was not changed.", $title, $why, array("Return to the editor", $url."enter"));
		}
	}

	page_header($title);
	addnav("Leave");
	addnav("Return to the Clan Hall","clan.php");
	$offon = (int)get_module_objpref("clans", $clanid, "offset", "inclandesc") === 1;
	switch ($message){
		case "saved":
			output("`#Here is your new Internal Clan Description:`0`n`n");
			inclandesc_show($clanid);
			output_notl("`n");
			break;
		case "cleared":
			output("`#The Internal Clan Description is cleared.`0`n`n");
			break;
		case "officers-on":
			output("`#Officers may now change the Internal Clan Description.`0`n`n");
			break;
		case "officers-off":
			output("`#Officers may no longer change the Internal Clan Description.`0`n`n");
			break;
	}
	output("`#An internal clan description is like that of a Clan MotD, but it is meant to be more static, such as the Clan Description.");
	output("The different between internal and external, is that the internal shall only be viewed by those in the clan.`n`n");
	$clandesc = (string)get_module_objpref("clans", $clanid, "intclandesc", "inclandesc");
	$change = htmlspecialchars(translate_inline("Change"), ENT_QUOTES, 'UTF-8');
	rawoutput(resurrection_content_form($url."enter", "inclandesc-enter", $context.":enter")
		."<textarea name='newdesc' id='inclandesc-newdesc' rows='10' cols='60' maxlength='".(int)$limit."'>".htmlspecialchars($clandesc, ENT_QUOTES, 'UTF-8')."</textarea><br>"
		."<button type='submit' class='button'>".$change."</button></form>");
	if ($rank >= CLAN_LEADER){
		$label = $offon ? translate_inline("Turn Officer Setting Off") : translate_inline("Turn Officer Setting On");
		output("`n`#Officers may %s change the description.`0`n", translate_inline($offon ? "now" : "not"));
		rawoutput(resurrection_content_form($url."officers", "inclandesc-officers", $context.":officers")
			."<button type='submit' class='button'>".htmlspecialchars($label, ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	page_footer();
}
