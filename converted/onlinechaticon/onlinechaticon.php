<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	16/06/2011 - v0.0.2
	+ Added module name and player's acctid to get/set function calls.
	16/06/2011 - v0.0.3
	+ Fixed the problem for earlier versions. Added support for 'login' in the bio url link.
*/
function onlinechaticon_getmoduleinfo()
{
	$info = array(
		"name"=>"Online Chat Icon",
		"description"=>"Display online/offline icons for commentary posters.",
		"version"=>"1.0.1",
		"author"=>"`@MarcTheSlayer`2, idea (and images) from CavemanJoe`0<br>Converted by Eric Baugh",
		"category"=>"Commentary",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/onlinechaticon/onlinechaticon.zip",
		"settings"=>array(
			"README,title",
			"The 4 status icons must be in the game's images/icons/onlinestatus/ folder (see the module's README).,note",
		),
		"prefs"=>array(
			"Preferences,title",
				"section"=>"Commentary section last in:,viewonly",
		)
	);
	return $info;
}

function onlinechaticon_install()
{
	output("`c`b`Q%s 'onlinechaticon' Module.`b`n`c", translate_inline(is_module_active('onlinechaticon')?'Updating':'Installing'));
	module_addhook('blockcommentarea');
	module_addhook_priority('viewcommentary', 90);
	return TRUE;
}

function onlinechaticon_uninstall()
{
	output("`n`c`b`Q'onlinechaticon' Module Uninstalled`0`b`c");
	return TRUE;
}

/** One status icon, as markup for a commentary line (the title and the alt text are escaped). */
function onlinechaticon_icon($file, $text = '')
{
	$title = '';
	if ($text !== '')
	{
		$text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
		$title = " title='".$text."' alt='".$text."'";
	}
	else
	{
		$title = " alt=''";
	}
	return "<img src='images/icons/onlinestatus/".$file.".png' width='3' height='16'".$title." align='top'>&nbsp;";
}

/** What the lookup knows of one account: whether it is online (as the game's own pages count it) and its last section. */
function onlinechaticon_player($acctid)
{
	static $known = array();
	if( !isset($known[$acctid]) )
	{
		$accounts = db_prefix('accounts');
		$moduleprefs = db_prefix('module_userprefs');
		// The preference is joined on, so a player who has no section yet still shows (as online elsewhere or offline).
		$rows = db_query("SELECT a.acctid, a.loggedin, a.laston, p.value
				FROM $accounts a
				LEFT JOIN $moduleprefs p
					ON a.acctid = p.userid AND p.modulename = 'onlinechaticon' AND p.setting = 'section'
				WHERE a.acctid = ?", TRUE, array((int)$acctid));
		$online = FALSE;
		$section = '';
		if( count($rows) === 1 )
		{
			$online = ((int)$rows[0]['loggedin'] === 1) && ((time() - (int)strtotime((string)$rows[0]['laston'])) < (int)getsetting('LOGINTIMEOUT', 900));
			$section = (string)($rows[0]['value'] ?? '');
		}
		$known[$acctid] = array('online'=>$online, 'section'=>$section);
	}
	return $known[$acctid];
}

function onlinechaticon_dohook($hookname,$args)
{
	global $session;
	static $chatsection = '';

	switch( $hookname )
	{
		case 'blockcommentarea':
			// This hook might get called twice, so only the first section of a page is kept (no second query).
			// It has the section name which the 'viewcommentary' hook doesn't.
			if( $chatsection === '' && !empty($session['loggedin']) && !empty($session['user']['acctid']) )
			{
				$chatsection = (string)($args['section'] ?? '');
				if( $chatsection !== '' && (string)get_module_pref('section','onlinechaticon',(int)$session['user']['acctid']) !== $chatsection )
				{
					set_module_pref('section',$chatsection,'onlinechaticon',(int)$session['user']['acctid']);
				}
			}
		break;

		case 'viewcommentary':
			if( empty($session['loggedin']) || empty($session['user']['acctid']) ) break;
			$mine = (int)$session['user']['acctid'];
			$section = (string)get_module_pref('section','onlinechaticon',$mine);
			$commentline = (string)($args['commentline'] ?? '');
			// Player's names are linked to their bio, so look for the link the game puts on them. The first one is the
			// poster's: the comment text is escaped, so it cannot hold a link of its own.
			if( preg_match("/<a href='bio\.php\?char=([0-9]+)&ret=/", $commentline, $matches) === 1 )
			{
				$acctid = (int)$matches[1];
				if( $acctid === $mine )
				{
					$args['commentline'] = onlinechaticon_icon('nearby', translate_inline('Nearby')) . $commentline;
				}
				else
				{
					$them = onlinechaticon_player($acctid);
					if( $them['online'] && $them['section'] === $section )
					{
						$args['commentline'] = onlinechaticon_icon('nearby', translate_inline('Nearby')) . $commentline;
					}
					elseif( $them['online'] )
					{
						$args['commentline'] = onlinechaticon_icon('online', translate_inline('Online')) . $commentline;
					}
					else
					{
						$args['commentline'] = onlinechaticon_icon('offline', translate_inline('Offline')) . $commentline;
					}
				}
			}
			else
			{
				// For non player like /game. Keeps things aligned.
				$args['commentline'] = onlinechaticon_icon('nonplayer') . $commentline;
			}
		break;
	}

	return $args;
}

function onlinechaticon_run()
{
}
