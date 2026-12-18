<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function esc_getmoduleinfo(){
	$info = array(
		"name"=>"Email String Creator",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/esc/esc.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"Allows Megausers to create a string of Emails from everyone on the site, seperated by Commas, so that an Email Provider would allow for a Mass Messaging.",
		);
	return $info;
}
function esc_install(){
	module_addhook("superuser");
	return true;
}
function esc_uninstall(){
	return true;
}
function esc_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "superuser":
			if ((int)($session['user']['superuser'] ?? 0) & SU_MEGAUSER){
				addnav("Actions");
				addnav("Email String Creator","runmodule.php?module=esc&op=enter&admin=true");
			}
			break;
		}
	return $args;
}
function esc_run(){
	global $session;
	// Every player's e-mail address is private: only a megauser opens either page, the list is made by a form
	// (POST with a token) and never by a link, and it is shown once, never kept in the saved copy of the page.
	check_su_access(SU_MEGAUSER);
	require_once("lib/content_editor.php");
	require_once("lib/superusernav.php");
	$op = (string)httpget('op');
	$me = (int)$session['user']['acctid'];
	$enter = "runmodule.php?module=esc&op=enter&admin=true";
	$gen = "runmodule.php?module=esc&op=gen&admin=true";
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if ($op === "gen" && !$posted) $op = "enter";
	if ($op === "gen"){
		$change = $_POST['change'] ?? '';
		$limit = $_POST['limit'] ?? '';
		if (!in_array($change, array('0', '1'), true) || !is_string($limit) || !preg_match('/\A[0-9]{0,6}\z/', $limit)){
			resurrection_consume_action("esc", $me.":gen");
			resurrection_refuse_page(400, "Invalid request.", "Email String Creator",
				"The order must be one of the two offered and the limit a whole number up to 999999. Nothing was changed.", array("Return to the Email String Creator", $enter));
		}
		resurrection_consume_action("esc", $me.":gen");
	}
	page_header("Email String Creator");
	superusernav();
	switch ($op){
		default:
		case "enter":
			output("`#This will allow you to generate a string of emails, seperated by commas.");
			output("In doing this, you will be able to send a mass email, as most Email providers accept multiple emails, that are in this type of format.`n");
			output("`\$These are your players' private addresses: the list is shown once, is not kept, and the game log records that you made it.`n");
			rawoutput(resurrection_content_form($gen, "esc", $me.":gen"));
			output("`n`@How do you want this listed:`n");
			rawoutput("<input type='radio' id='esc-order' name='change' value='1' checked> <label for='esc-order'>".htmlspecialchars(translate_inline("Order of Acctid"), ENT_QUOTES, 'UTF-8')."</label><br>"
				."<input type='radio' id='esc-random' name='change' value='0'> <label for='esc-random'>".htmlspecialchars(translate_inline("Random"), ENT_QUOTES, 'UTF-8')."</label>");
			output("`n`n`@To prevent too much spamminess, please insert a limit.");
			rawoutput("<br><label for='esc-limit'>".htmlspecialchars(translate_inline("Limit"), ENT_QUOTES, 'UTF-8').":</label> <input id='esc-limit' value='200' name='limit' size='7' maxlength='6'>");
			output("`n`i`^Place no value or 0 to generate all.`i`n`n");
			rawoutput("<button type='submit' class='button'>".htmlspecialchars(translate_inline("Generate"), ENT_QUOTES, 'UTF-8')."</button></form>");
			break;
		case "gen":
			$max = (int)$limit;
			// A name for the order is chosen from two fixed ones; the limit and the random seed are bound values.
			$order = ((string)$change === '1') ? "ORDER BY firstid ASC" : "ORDER BY RAND(?)";
			$parameters = ((string)$change === '1') ? array() : array(e_rand());
			$sql = "SELECT emailaddress, MIN(acctid) AS firstid FROM ".db_prefix("accounts")." WHERE emailaddress!='' GROUP BY emailaddress ".$order;
			if ($max > 0){
				$sql .= " LIMIT ?";
				$parameters[] = $max;
			}
			$rows = db_query($sql, true, $parameters);
			$addresses = array();
			foreach ($rows as $row) $addresses[] = (string)$row['emailaddress'];
			require_once("lib/gamelog.php");
			gamelog("Email String Creator: ".(string)$session['user']['login']." made a list of ".count($addresses)." e-mail addresses.", "email string");
			output("`^%s Emails have been retrieved.`0`n`n", count($addresses));
			$string = implode(", ", $addresses);
			resurrection_secret_output("<p".resurrection_presentation('typed').">".htmlspecialchars($string, ENT_QUOTES, 'UTF-8')."</p>", $string, ...$addresses);
			break;
		}
	addnav("Generate another list", $enter);
	page_footer();
}
