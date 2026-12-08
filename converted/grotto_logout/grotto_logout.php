<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	07/06/09 - v0.0.2
	+ Fixed log out problem that was caused by logging out from the Grotto more
	  than once and never haven gone to mundane in between.

	26/06/09 - v0.0.3
	+ Rewrote the code. Now hooks into login and logout.

	23/03/10 - v0.0.4
	+ Added extra IF check to logout hook as logging in always put me in the grotto
	  even when logging out to the fields.

	20/06/2013 - v0.0.5
	+ Added else check to stop demoted players getting the 'hacked' page if their session restore page is superuser.php. Thanks 'The Doctor'. :)

	Resurrection: logging out is a POST from a form (login.php?op=logout), and the logout does not save the
	character, so the Log Out link opens this module's page with that form, and the logout hook writes the
	location and return page itself.
*/
function grotto_logout_getmoduleinfo()
{
	$info = array(
		"name"=>"Grotto Logout",
		"description"=>"A logout link in the grotto.",
		"version"=>"1.0.1",
		"author"=>"`@MarcTheSlayer`0<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/grotto_logout/grotto_logout.zip",
		"settings"=>array(
			"Settings,title",
			"logoutloc"=>"Location players log out to:,string,25|The Grotto",
			"`^Each player must be granted access to this logout option to have it available to them. Except Megausers.,note",
		),
		"prefs"=>array(
			"allow"=>"Is player allowed to log out from the Grotto?,bool|0",
			"lastloc"=>"Last location of player before logging out:,text",
		)
	);
	return $info;
}

function grotto_logout_install()
{
	output("`c`b`Q%s 'grotto_logout' Module.`b`n`c", translate_inline(is_module_active('grotto_logout')?'Updating':'Installing'));
	module_addhook('superuser');
	module_addhook('player-login');
	module_addhook('player-logout');
	return TRUE;
}

function grotto_logout_uninstall()
{
	output("`n`c`b`Q'grotto_logout' Module Uninstalled`0`b`c");
	return TRUE;
}

function grotto_logout_allowed()
{
	global $session;
	return get_module_pref('allow','grotto_logout',$session['user']['acctid']) == 1 || ((int)($session['user']['superuser'] ?? 0) & SU_MEGAUSER);
}

function grotto_logout_dohook($hookname,$args)
{
	global $session;

	if( grotto_logout_allowed() )
	{
		switch( $hookname )
		{
			case 'superuser':
				addnav('Navigation');
				addnav('Log Out','runmodule.php?module=grotto_logout&op=logout&admin=true');
			break;

			case 'player-login':
				// Had to include module name and userid because without them it wasn't working. :(
				$lastloc = get_module_pref('lastloc','grotto_logout',$session['user']['acctid']);
				if( !empty($lastloc) )
				{
					$session['user']['location'] = $lastloc;
					clear_module_pref('lastloc','grotto_logout',$session['user']['acctid']);
				}
			break;

			case 'player-logout':
				if( httpget('grotto') == 1 )
				{
					set_module_pref('lastloc',$session['user']['location']);
					$session['user']['location'] = substr((string)get_module_setting('logoutloc'), 0, 25);
					$session['user']['restorepage'] = 'superuser.php';
					// Resurrection's logout does not save the character: write both here.
					db_query('UPDATE ' . db_prefix('accounts') . ' SET location=?, restorepage=? WHERE acctid=?', true,
						[$session['user']['location'], 'superuser.php', (int)$session['user']['acctid']]);
				}
			break;
		}
	}
	elseif( ($session['user']['restorepage'] ?? '') == 'superuser.php' ) $session['user']['restorepage'] = 'village.php';

	return $args;
}

// The Log Out link's page: it only shows the game's own logout form, which posts to login.php with grotto=1.
function grotto_logout_run()
{
	global $session;
	if (!grotto_logout_allowed()) {
		resurrection_refuse_page(403, 'You may not log out from the Grotto.', 'Log out',
			'You may not log out from the Grotto. Nothing was changed.', null);
	}
	// Not kept, as login.php's own logout page is not: after signing in again the player sees the page they left.
	if (!defined('RESURRECTION_NO_KEPT_PAGE')) define('RESURRECTION_NO_KEPT_PAGE', true);
	page_header('Log out');
	require_once("lib/superusernav.php");
	superusernav();
	output("`nLog out now? You will come back here at your next login.`n`n");
	rawoutput('<form action="login.php?op=logout&amp;grotto=1" method="POST">' . resurrection_csrf_field('sign-out')
		. '<input class="' . resurrection_button_class(true) . '" type="submit" value="'
		. htmlspecialchars(translate_inline('Log out'), ENT_QUOTES, 'UTF-8') . '"></form>');
	page_footer();
}
