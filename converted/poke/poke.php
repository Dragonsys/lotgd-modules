<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	Bug fixed by MarcTheSlayer

	01/07/09 - v0.10
	+ Fixed a couple of bugs made slight changes to the code.
*/
function poke_getmoduleinfo()
{
	$info = array(
		"name" => "Poke",
		"author" => "`QJosh Elwell`0 - `i`&S`7anctum`i `@from an idea by `#Eragonlive.com`0<br>Converted by Eric Baugh",
		"version" => "1.0.1",
		"category" => "General",
		"description" => "Poke Players, will send mail saying You've Been Poked",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/poke/poke.zip",
		"settings"=>array(
			"Poking Settings,title",
				"maxpokes"=>"Max Pokes a Day,int,0,50|5",
				"timespoked"=>"Show how many times user has been poked in bio?,bool|1"
		),
		"prefs" => array(
			"poked"=>"Times Player has Poked others today.,int|0",
			"pokinghistory"=>"Last Players Poked,viewonly",
			"beenpoked"=>"Times player has been poked,int|0",
		),
	);
	return $info;
}
function poke_install()
{
	module_addhook("bioinfo");
	module_addhook("newday");
	module_addhook("biostat");
	module_addhook("scene");
	return true;
}
function poke_uninstall()
{
	return true;
}
function poke_dohook($hookname,$args)
{
	global $session;
	switch ($hookname)
	{
		case "scene":
			// The poke page has a banner of its own; no other page does.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'poke')
			{
				$args['file'] = 'assets/poke/scene.webp';
				$args['alt'] = translate_inline('Poke!');
			}
		break;
		case "bioinfo":
			$id = (int)($args['acctid'] ?? 0);
			// A player does not get the link on their own bio, nor when poking is switched off.
			if( !empty($session['loggedin']) && $id > 0 && $id !== (int)$session['user']['acctid'] && (int)get_module_setting("maxpokes", "poke") > 0 )
			{
				$ret = urlencode((string)($args['return_link'] ?? 'list.php'));
				addnav("Actions");
				addnav("Poke User", "runmodule.php?module=poke&id=$id&ret=$ret");
			}
		break;
		case "newday":
			clear_module_pref("poked", "poke");
		break;
		case "biostat":
			if( get_module_setting("timespoked", "poke") )
			{
				$beenpoked = (int)get_module_pref('beenpoked','poke',(int)($args['acctid'] ?? 0));
				output("`^Times Been Poked: `@%s`0`n", $beenpoked);
			}
		break;
	}
	return $args;
}

/** The ids of the players the signed-in player poked last (as stored, an array of whole numbers). */
function poke_history()
{
	$stored = (string)get_module_pref("pokinghistory", "poke");
	// Anything that is not a stored array counts as an empty history; a damaged value must not stop the page.
	if( preg_match('/\Aa:[0-9]+:\{/', $stored) !== 1 ) return array();
	try
	{
		$history = unserialize($stored, array('allowed_classes'=>false));
	}
	catch( \Throwable $error )
	{
		return array();
	}
	if( !is_array($history) ) return array();
	return array_values(array_map('intval', array_filter($history, 'is_scalar')));
}

/** Why the signed-in player may not poke $id now: '' when they may, else a short key. */
function poke_denied($id)
{
	global $session;
	$max = (int)get_module_setting("maxpokes", "poke");
	if( $id === (int)$session['user']['acctid'] ) return 'self';
	if( $max <= 0 || (int)get_module_pref("poked", "poke") >= $max ) return 'max';
	if( in_array($id, poke_history(), true) ) return 'again';
	// A poke is a mail from the player, so it counts against the game's own mail limit, and a full mailbox takes no more.
	if( function_exists('resurrection_mail_send_wait') && resurrection_mail_send_wait((int)$session['user']['acctid']) > 0 ) return 'mail';
	if( function_exists('resurrection_mail_settings') )
	{
		$settings = resurrection_mail_settings();
		$rows = db_query("SELECT COUNT(*) AS n FROM ".db_prefix("mail")." WHERE msgto=?".($settings['onlyunreadmails'] ? " AND seen=0" : ""), true, array($id));
		if( (int)($rows[0]['n'] ?? 0) >= (int)$settings['inboxlimit'] ) return 'full';
	}
	return '';
}

function poke_text($key)
{
	switch( $key )
	{
		case 'self': return "You cannot poke yourself!";
		case 'max': return "Sorry you have poked the max amount of times today!!";
		case 'again': return "You already poked this person!";
		case 'mail': return "You are sending mail too fast just now, so this poke was not sent.";
		case 'full': return "That player's mailbox is full, so this poke was not sent.";
		case 'gone': return "That player does not exist.";
		case 'locked': return "That player cannot be poked.";
	}
	return "The poke was not sent.";
}

function poke_run()
{
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/return_links.php");
	if( is_file("lib/abuse_limits.php") ) require_once("lib/abuse_limits.php");
	if( is_file("lib/player_mail.php") ) require_once("lib/player_mail.php");

	$title = "Poke!";
	if( empty($session['loggedin']) )
	{
		resurrection_refuse_page(403, "Sign in to poke a player.", $title, "Sign in to poke a player. Nothing was changed.");
	}
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$raw = $_GET['id'] ?? '';
	$ret = resurrection_bio_return(httpget('ret'));
	$me = (int)$session['user']['acctid'];
	// The player must be a whole number that names a player of the game; nothing else is accepted.
	if( !is_string($raw) || !preg_match('/\A[1-9][0-9]{0,9}\z/', $raw) )
	{
		resurrection_refuse_page(400, "Invalid request.", $title, "That is not a player. Nothing was changed.", array("Return", $ret));
	}
	$id = (int)$raw;
	$rows = db_query("SELECT acctid,name,locked FROM ".db_prefix("accounts")." WHERE acctid=?", true, array($id));
	if( count($rows) !== 1 )
	{
		resurrection_refuse_page(404, "Player not found.", $title, poke_text('gone')." Nothing was changed.", array("Return", $ret));
	}
	$name = (string)$rows[0]['name'];
	$bio = "bio.php?char=$id&ret=".urlencode($ret);
	$url = "runmodule.php?module=poke&op=poke&id=$id&ret=".urlencode($ret);
	$way = array("Return to the biography", $bio);
	if( (int)$rows[0]['locked'] !== 0 )
	{
		resurrection_refuse_page(403, "That player cannot be poked.", $title, poke_text('locked')." Nothing was changed.", $way);
	}
	$context = $me.":".$id;

	if( $posted )
	{
		if( (string)httpget('op') !== 'poke' )
		{
			resurrection_refuse_page(400, "Invalid request.", $title, "That is not a poke. Nothing was changed.", $way);
		}
		resurrection_consume_action("poke", $context);
		$GLOBALS['mail_notifications'] = array();
		try
		{
			$result = resurrection_player_mutation(function() use ($id, $me)
			{
				global $session;
				$why = poke_denied($id);
				if( $why !== '' ) throw new DomainException($why);
				$history = poke_history();
				$poked = (int)get_module_pref("poked", "poke") + 1;
				$beenpoked = (int)get_module_pref("beenpoked", "poke", $id) + 1;
				if( count($history) >= (int)get_module_setting("maxpokes", "poke") ) array_shift($history);
				$history[] = $id;
				require_once("lib/systemmail.php");
				$subject = sprintf_translate("`^Poke!`0");
				$body = sprintf_translate("`^You have been poked by %s`^!!!.", $session['user']['name']);
				if( !systemmail($id, $subject, $body, $me) ) throw new DomainException('gone');
				set_module_pref("poked", $poked, "poke");
				set_module_pref("pokinghistory", serialize($history), "poke");
				set_module_pref("beenpoked", $beenpoked, "poke", $id);
				return true;
			});
			$notifications = $GLOBALS['mail_notifications'];
		}
		catch( DomainException $error )
		{
			unset($GLOBALS['mail_notifications']);
			resurrection_refuse_page(409, "The poke was not sent.", $title, poke_text($error->getMessage())." Nothing was changed.", array("Return to the biography", $bio));
		}
		unset($GLOBALS['mail_notifications']);
		foreach( $notifications as $notification ) resurrection_systemmail_notification(...$notification);

		page_header($title);
		output('`n`#You give them a right good poke!`0`n');
		addnav("Return");
		addnav("Return to the biography", $bio);
		page_footer();
	}

	page_header($title);
	addnav("Return");
	addnav("Return to the biography", $bio);
	$why = poke_denied($id);
	if( $why !== '' )
	{
		output_notl("`^%s`0`n", translate_inline(poke_text($why)));
	}
	else
	{
		$left = (int)get_module_setting("maxpokes", "poke") - (int)get_module_pref("poked", "poke");
		output("`n`#Do you want to poke %s`#?`0`n`n", $name);
		output("`^You may poke %s more players today.`0`n`n", $left);
		rawoutput(resurrection_content_form($url, "poke", $context)
			."<button type='submit' class='button'>".htmlspecialchars(translate_inline("Poke"), ENT_QUOTES, 'UTF-8')."</button></form>");
	}
	page_footer();
}
