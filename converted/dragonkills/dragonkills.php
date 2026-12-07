<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//Based on goldinbank script by Mike Counts (almost exact =P)
function dragonkills_getmoduleinfo()
{
	$info = array(
		"name"=>"DragonKill Display",
		"version"=>"0.3",
		"author"=>"Michael Tartre`2, modified by `@MarcTheSlayer",
		"category"=>"Stat Display",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;catd=19",
		"prefs"=>array(
			"Show DragonKills,title",
			"user_showdks"=>"Do you wish for DKs to be shown,bool|0",
		),
	);
	return $info;
}

function dragonkills_install()
{
	module_addhook('charstats');
    return TRUE;
}

function dragonkills_uninstall()
{
	return TRUE;
}

function dragonkills_dohook($hookname,$args)
{
	if( get_module_pref('user_showdks') == 1 )
	{
 		global $session;

	    $dkills = translate_inline('DragonKills');
		setcharstat('Personal Info', $dkills, $session['user']['dragonkills']);
	}

	return $args;
}

function dragonkills_run()
{
}
