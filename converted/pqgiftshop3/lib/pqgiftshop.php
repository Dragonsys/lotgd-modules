<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
global $session;
require_once("lib/player_mutation.php");
require_once("lib/content_editor.php");
require_once("lib/systemmail.php");
$shopurl = "runmodule.php?module=".$shope;
$op = (string)httpget('op');
$ispost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
// 1.1.2 carried the gift's name and price in the address (op2=<name>&price=<price>); the address now carries only the
// gift's number, and the name and price are read from the shop's settings. The shop has four shelves of twelve gifts
// (gift 1-12 on shelf 1, 13-24 on shelf 2 and so on); a gift is sold only while its shelf is shown and it has a name.
$shelves = 4;
$pershelf = 12;
$giftno = (int)httpget('gift');
$gift = "";
$price = 0;
if ($giftno >= 1 && $giftno <= $shelves * $pershelf && get_module_setting("shelf".(intdiv($giftno - 1, $pershelf) + 1))) {
	$gift = trim((string)get_module_setting("gift".$giftno));
	$price = (int)get_module_setting("gift".$giftno."price");
}
$name = (int)httpget('name');
$title = get_module_setting('gsowner')."'s Ol' Gifte Shoppe";
// Every refusal goes back to the shop's front page, whose GET only shows the gifts.
$refuse = function (int $status, string $message) use ($title, $shopurl) {
	resurrection_refuse_page($status, $message, $title, $message, array('Return to the Gift Shop', $shopurl));
};
if (!in_array($op, array("", "send", "send2", "send3", "send4"), true)) {
	$refuse(400, 'Nothing was changed.');
}
if ($op != "" && $gift === "") {
	$refuse(400, 'That gift is not sold here. Nothing was changed.');
}
// The search form posts to send2; a GET of it (a restored page) shows the form again.
if ($op == "send2" && !$ispost) $op = "send";
if ($op == "send4" && !$ispost) {
	$refuse(405, 'Your gift was not sent. Nothing was changed.');
}
$recipient = null;
if ($op == "send3" || $op == "send4") {
	$rows = db_query("SELECT acctid,name FROM ".db_prefix("accounts")." WHERE acctid=? AND acctid<>?", true,
		array($name, (int)$session['user']['acctid']));
	if (count($rows) !== 1) {
		$refuse(404, 'That player no longer exists. Your gift was not sent. Nothing was changed.');
	}
	$recipient = $rows[0];
}
$giftform = $shope."-gift";
$giftcontext = (string)$session['user']['acctid'].":".$giftno.":".$name;

page_header($title);
output("`c`b`&Ye Ol' Gifte Shoppe`0`b`c`n`n");
if ($op==""){
output("You walk into the gift shop and see many unique items for sale.`n");
output("%s is behind the counter, %s smiles politely at you.`n",get_module_setting('gsowner'),get_module_setting('gsheshe'));
output("You see a sign on the wall that says \"Free Delivery and gift wrapping.\"`n");
output("This shop specializes in gifts for your %s, things you can afford...`n`n",get_module_setting('special'));
for ($s=1;$s<=$shelves;$s+=1){
	if (!get_module_setting("shelf".$s)) continue;
	$shown = 0;
	for ($i=($s-1)*$pershelf+1;$i<=$s*$pershelf;$i+=1){
		$currentgift = trim((string)get_module_setting("gift".$i));
		$currentprice = (int)get_module_setting("gift".$i."price");
		if ($currentgift === "" || $session['user']['gold'] < $currentprice) continue;
		if ($shown == 0) output("`n`b`&%s`0`b`n", get_module_setting("shelf".$s."name"));
		$shown++;
		$link = $shopurl."&op=send&gift=".$i;
		rawoutput("<a href=\"".htmlspecialchars($link, ENT_QUOTES, 'UTF-8')."\">");
		output("`3%s - %s gold`0", $currentgift, $currentprice);
		rawoutput("</a><br>");
		addnav("",$link);
	}
}
addnav("Back to Village","village.php");
}
if ($op == "send"){
	output("To whom would you like to send your gift to?`n");
	$link = $shopurl."&op=send2&gift=".$giftno;
	addnav("",$link);
	rawoutput("<form action=\"".htmlspecialchars($link, ENT_QUOTES, 'UTF-8')."\" method=\"POST\">".resurrection_csrf_field());
	rawoutput("<p>");
	resurrection_label_open($shope."-whom");
	output("Name");
	resurrection_label_close();
	rawoutput(" <input type=\"text\" name=\"whom\"".resurrection_control_id($shope."-whom")." size=\"37\"></p>");
	rawoutput("<p><input type=\"submit\" class=\"button\" value=\"".htmlspecialchars(translate_inline("Submit"), ENT_QUOTES, 'UTF-8')."\" name=\"B1\"><input type=\"reset\" class=\"button\" value=\"".htmlspecialchars(translate_inline("Reset"), ENT_QUOTES, 'UTF-8')."\" name=\"B2\"></p>");
	rawoutput("</form>");
	addnav("Go Back",$shopurl);
}
if ($op=="send2"){
	// The search changes nothing, but it is a POST: it carries the form token.
	resurrection_require_post();
	$whom = stripslashes(rawurldecode((string)($_POST['whom'] ?? '')));
	$newname="%";
	for ($x=0;$x<strlen($whom);$x++){
		$newname.=substr($whom,$x,1)."%";
	}
	$result = db_query("SELECT login,name,level,acctid FROM ".db_prefix("accounts")." WHERE name LIKE ? AND acctid<>? ORDER BY level,login LIMIT 100",
		true, array($newname, (int)$session['user']['acctid']));
	if (count($result) < 1) output("No on matching that name found.");
	output("Choose who to send your gift to:`n");
	rawoutput("<table>");
	rawoutput("<tr class='trhead'><td>".htmlspecialchars(translate_inline("Name"), ENT_QUOTES, 'UTF-8')."</td><td>".htmlspecialchars(translate_inline("Level"), ENT_QUOTES, 'UTF-8')."</td></tr>");
	$i = 0;
	foreach ($result as $row){
		$link = $shopurl."&op=send3&gift=".$giftno."&name=".(int)$row['acctid'];
		rawoutput("<tr class='".($i%2?"trlight":"trdark")."'><td><a href=\"".htmlspecialchars($link, ENT_QUOTES, 'UTF-8')."\">");
		output_notl("%s",$row['name']);
		rawoutput("</a></td><td>");
		output_notl("%s",$row['level']);
		rawoutput("</td></tr>");
		addnav("",$link);
		$i++;
	}
	rawoutput("</table>");
	output("`n");
	addnav("Go Back",$shopurl);
}

if ($op=="send3"){
	if (strchr(strtolower($gift),"card")){
		output("Write a message in the Card.`n");
	}else{
		output("Fill in the Note Card that goes with the gift.`n");
	}
	output("Leave blank for no note.");
	// Sending changes gold and mails the gift: a POST with the game's one-use action token.
	rawoutput(resurrection_content_form($shopurl."&op=send4&gift=".$giftno."&name=".$name, $giftform, $giftcontext));
	rawoutput("<p>");
	resurrection_label_open($shope."-mess");
	output("Note");
	resurrection_label_close();
	rawoutput(" <input type=\"text\" name=\"mess\"".resurrection_control_id($shope."-mess")." size=\"37\"></p>");
	rawoutput("<p><input type=\"submit\" class=\"button\" value=\"".htmlspecialchars(translate_inline("Submit"), ENT_QUOTES, 'UTF-8')."\" name=\"B1\"><input type=\"reset\" class=\"button\" value=\"".htmlspecialchars(translate_inline("Reset"), ENT_QUOTES, 'UTF-8')."\" name=\"B2\"></p>");
	rawoutput("</form>");
	addnav("Go Back",$shopurl);
}

if ($op=="send4"){
	$mess = (string)($_POST['mess'] ?? '');
	$mailmessage=$session['user']['name'];
	$mailmessage.="`7 has sent you a gift.  When you open it you see it is a `6";
	$mailmessage.=$gift;
	$mailmessage.="`7 from ".get_module_setting('gsowner')."'s Ye Old Gifte Shope.`n`n";
	if ($mess <> ""){
		if (strchr(strtolower($gift),"card")){
			$mailmessage.="Inside the card it says \"";
		}else{
			$mailmessage.="The attached note says \"";
		}
	$mailmessage.=$mess;
	$mailmessage.=".\"";
	}
	// The game's mail refuses a body it cannot store; refuse it here, before any gold is taken.
	if (!mb_check_encoding($mailmessage, 'UTF-8') || strlen($mailmessage) > 65535) {
		$refuse(400, 'That note is too long. Your gift was not sent. Nothing was changed.');
	}
	resurrection_consume_action($giftform, $giftcontext);
	$to = (int)$recipient['acctid'];
	// The gold and the gift's mail are one transaction, as the bank's transfer mail is: the mail's notice (an email,
	// if the recipient asked for one) goes out only after it commits.
	$GLOBALS['mail_notifications'] = array();
	$failed = "";
	try {
		resurrection_player_mutation(function () use ($price, $to, $mailmessage) {
			global $session;
			// 1.1.2 took the price without checking the gold (it relied on the shop listing only affordable gifts).
			if ((int)$session['user']['gold'] < $price) throw new DomainException('gift-gold');
			$session['user']['gold'] -= $price;
			if (!systemmail($to,"`2You have recieved a gift!`2",$mailmessage)) throw new DomainException('gift-recipient');
		}, array($to));
		$notifications = $GLOBALS['mail_notifications'];
	} catch (DomainException $error) {
		$failed = $error->getMessage();
	} finally {
		unset($GLOBALS['mail_notifications']);
	}
	if ($failed == 'gift-gold') {
		$refuse(409, 'You cannot afford that gift. Your gift was not sent. Nothing was changed.');
	} elseif ($failed == 'gift-recipient') {
		$refuse(404, 'That player no longer exists. Your gift was not sent. Nothing was changed.');
	} elseif ($failed != "") {
		$refuse(409, 'Your gift was not sent. Nothing was changed.');
	}
	foreach ($notifications as $notification) resurrection_systemmail_notification(...$notification);
	output("You gift of a %s has been sent!",$gift);
	addnav("Continue",$shopurl);
}
page_footer();
