<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	Modified by MarcTheSlayer.
	== 30/08/2008 - v1.2a ==
	Fixed some setting values that were missing and modified the code.
	If you have the Flu and come across this event, there's now a chance
	you'll be cured or you'll just get slightly better.

	== 17/09/2008 - v1.2b ==
	Added 'dayssafe' - Once cured you're safe from getting the flu again	for this amount of days.

	== 13/10/08 - v1.2c ==
	Fixed safedays bug where pref 'dayssafe' was being set by pref 'dayssafe' and not setting's 'dayssafe'.

	== 25/08/10 - v1.2d
	Added pvp win/loss hooks to spread the flu further plus HOF to show who in the Realm has the flu. :)
*/
function getflu_getmoduleinfo()
{
	$info = array(
		"name"=>"Get Flu",
		"description"=>"Catch the flu in the forest which then can get passed on to clan members. Negative buff that lasts several newdays.",
		"version"=>"2.1.0",
		"author"=>"MR Zone, modified by MarcTheSlayer.<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/getflu/getflu.zip",
		"settings"=>array(
			"Get Flu Event Settings,title",
				"fluchance"=>"Chance to get the Flu,range,20,100,5|20",
				"fluclanchance"=>"Chance to get the Flu from another clansmen,range,0,100,10|20",
				"dayssafe"=>"Safe from catching Flu again for this many newdays,int|5",
				"buffname"=>"Name of Flu Buff,text|`@Flu Sickness",
				"elast"=>"Number of Days Flu lasts,range,1,6,1|3",
				"defeffect"=>"Amount of Defence Flu will deduct,floatrange,0.8,0.99,0.01|0.95",
				"atkeffect"=>"Amount of Attack Flu will deduct,floatrange,0.8,0.99,0.01|0.98",
				"trainapply"=>"Does Flu affect users when fighting Masters?,bool|1",
				"pvpapply"=>"Does Flu affect users when fighting PVP?,bool|1"
		),
		"prefs"=>array(
			"Flu preferences,title",
				"hasflu"=>"Does this user have the Flu?,bool|0",
				"fludays"=>"Days the Flu has left to go.,int|0",
				"dayssafe"=>"Days left this player is immune.,int|0"
		)
		// No "requires" entry: it hooks footer-hof, a footer-* hook (see README).
	);
	return $info;
}

function getflu_install()
{
	output("`c`b`Q%s 'getflu' Module.`b`n`c", translate_inline(is_module_active('getflu')?'Updating':'Installing'));
	module_addeventhook('forest', 'return 80;');
	// Kept, but never fires: travel events belong to the Cities module, which Resurrection does not have.
	module_addeventhook('travel', 'return 25;');
	module_addhook('newday');
	module_addhook('pvpwin');
	module_addhook('pvploss');
	module_addhook('footer-hof');
	module_addhook("scene");
	return TRUE;
}

function getflu_uninstall()
{
	output("`n`c`b`Q'getflu' Module Uninstalled`0`b`c");
	return TRUE;
}

/** The flu buff, built from the settings as the original built it at every place it applied it. */
function getflu_buff()
{
	return array(
		"name"=>(string)get_module_setting('buffname','getflu'),
		"rounds"=>-1,
		"defmod"=>(float)get_module_setting('defeffect','getflu'),
		"atkmod"=>(float)get_module_setting('atkeffect','getflu'),
		"allowinpvp"=>(int)get_module_setting('pvpapply','getflu') ? 1 : 0,
		"allowintrain"=>(int)get_module_setting('trainapply','getflu') ? 1 : 0,
		"schema"=>"module-getflu"
	);
}

function getflu_dohook($hookname,$args)
{
	global $session;

	switch($hookname)
	{
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'getflu') {
				$args['file'] = 'assets/getflu/scene.webp';
				$args['alt'] = translate_inline("Hall of Fame: Get Flu");
			}
			break;
		case 'newday':
			$hasflu = (int)get_module_pref('hasflu','getflu');
			$fludays = (int)get_module_pref('fludays','getflu');
			$dayssafe = (int)get_module_pref('dayssafe','getflu');
			$clanid = (int)$session['user']['clanid'];

			if( $hasflu && $fludays > 0 )
			{
				set_module_pref('fludays',$fludays-1,'getflu');
				apply_buff('flu',getflu_buff());
				output("`n`n`^Cough... cough... (you still have the `\$FLU`^.)`0`n");
			}
			elseif( $hasflu && $fludays == 0 )
			{
				clear_module_pref('hasflu','getflu');
				clear_module_pref('fludays','getflu');
				set_module_pref('dayssafe',(int)get_module_setting('dayssafe','getflu'),'getflu');
				output("`n`n`^Today, You feel much better. You have beaten the `\$Flu `^and are 100% again.`0`n");
			}
			elseif( !$hasflu && $clanid > 0 && !$dayssafe )
			{
				$getflu = e_rand(0,100);
				if( $getflu <= (int)get_module_setting('fluclanchance','getflu') )
				{
					// 1.1.2 wrote "acctid <> $clanid" (an account id against the clan id); it meant the player.
					$sql = "SELECT name
						FROM " . db_prefix('accounts') . "
						INNER JOIN " . db_prefix('module_userprefs') . "
						ON acctid = userid
						WHERE modulename = ?
						AND setting = ?
						AND value = ?
						AND clanid = ?
						AND acctid <> ?
						LIMIT 1";
					$result = db_query($sql, true, array('getflu', 'hasflu', '1', $clanid, (int)$session['user']['acctid']));

					if( $row = db_fetch_assoc($result) )
					{
						set_module_pref('hasflu',1,'getflu');
						set_module_pref('fludays',(int)get_module_setting('elast','getflu'),'getflu');
						apply_buff('flu',getflu_buff());
						output("`n`n`^You feel sick, you have caught the `\$FLU `^from your Clanmember %s`^.`0`n", $row['name']);
					}
				}
			}
			if( $dayssafe > 0 )
			{
				increment_module_pref('dayssafe',-1,'getflu');
			}
		break;

		case 'pvpwin':
		case 'pvploss':
			$victim = (int)($args['badguy']['acctid'] ?? 0);
			$victimname = (string)($args['badguy']['creaturename'] ?? '');
			if ($victim <= 0) break;
			if( (int)get_module_pref('hasflu','getflu') == 1 && (int)get_module_pref('hasflu','getflu',$victim) == 0 )
			{
				set_module_pref('hasflu',1,'getflu',$victim);
				set_module_pref('fludays',(int)get_module_setting('elast','getflu'),'getflu',$victim);
				require_once('lib/systemmail.php');
				$subject = translate_mail("`qThe `\$Flu`0");
				$message = translate_mail(array("`qYou have caught the `\$Flu from `Q%s!`0", $session['user']['name']));
				systemmail($victim,$subject,$message);
				output('`n`qYou\'ve successfully attacked `Q%s `qwith the `$Flu`q!`0`n', $victimname);
				debuglog("caught the flu from {$session['user']['name']}`0.", $victim);
			}
			elseif( (int)get_module_pref('hasflu','getflu',$victim) == 1 && (int)get_module_pref('hasflu','getflu') == 0 )
			{
				set_module_pref('hasflu',1,'getflu');
				set_module_pref('fludays',(int)get_module_setting('elast','getflu'),'getflu');
				require_once('lib/systemmail.php');
				$subject = translate_mail("`qThe `\$Flu`0");
				$message = translate_mail(array("`qYou gave `Q%s `qthe `\$Flu`Q!`0", $victimname));
				systemmail($victim,$subject,$message);
				output('`n`Q%s `qhas also attacked you with the `$Flu`q!`0`n', $victimname);
				debuglog("caught the flu from {$victimname}`0.");
			}
		break;

		case 'footer-hof':
			addnav('Illnesses');
			addnav('The `$Flu`0','runmodule.php?module=getflu&op=hof');
		break;
	}

	return $args;
}

function getflu_runevent($type,$link)
{
	global $session;

	if( (int)get_module_pref('hasflu','getflu') )
	{
		//
		// User already has the flu.
		//
		if( e_rand(1,3) == 3 )
		{
			// Heal them completely.
			clear_module_pref('hasflu','getflu');
			clear_module_pref('fludays','getflu');
			set_module_pref('dayssafe',(int)get_module_setting('dayssafe','getflu'),'getflu');
			strip_buff('flu');
			output("`^You're about to sneeze when you come across a box of soft moist tissues. Pulling out a couple, you give your nose a big long blow and almost immediately your `\$FLU `^vanishes.`n`n`#That was some blow!");
		}
		else
		{
			$fludays = (int)get_module_pref('fludays','getflu');

			if( has_buff('flu') )
			{
				// Don't heal them, but make them a little bit better up to a point.
				$better = FALSE;
				if( (float)($session['bufflist']['flu']['atkmod'] ?? 1) < 0.99 )
				{
					$better = TRUE;
					$session['bufflist']['flu']['atkmod'] = (float)$session['bufflist']['flu']['atkmod'] + 0.01;
				}
				if( (float)($session['bufflist']['flu']['defmod'] ?? 1) < 0.99 )
				{
					$better = TRUE;
					$session['bufflist']['flu']['defmod'] = (float)$session['bufflist']['flu']['defmod'] + 0.01;
				}
				if( $better == TRUE )
				{
					output("`^You come across a box of soft moist tissues and they help alleviate your `\$Flu `^a little.");
					// Take away a day.
					if( $fludays > 0 )
					{
						set_module_pref('fludays',$fludays-1,'getflu');
					}
				}
				else
				{
					output("`^You come across a box of soft moist tissues, but they do nothing to alleviate your `\$Flu`^.");
				}

			}
			else
			{
				// If user gets here, but doesn't have the buff, give it back to them. :)
				apply_buff('flu',getflu_buff());
				output("`^You sneeze all of a sudden and wonder if you're starting to get the `\$Flu`^... Yep, you have the `\$Flu `^again.");
				// Punish them by adding one more day.
				increment_module_pref('fludays',1,'getflu');
			}
		}
	}
	else
	{
		//
		// User doesn't have the flu.
		//
		$gflu = e_rand(0,100);
		if( $gflu <= (int)get_module_setting('fluchance','getflu') && !(int)get_module_pref('dayssafe','getflu') )
		{
			// Give it to them.
			set_module_pref('hasflu',1,'getflu');
			set_module_pref('fludays',(int)get_module_setting('elast','getflu'),'getflu');
			apply_buff('flu',getflu_buff());
			output("`^Wandering around, you start sneezing, wheezing, then coughing. Ohh No!!!`nYou've caught the `\$FLU`^.");
		}
		else
		{
			output("`^You start to feel a little ill, but it soon passes. You hope it wasn't `\$Flu `^related.");
		}
	}
}

function getflu_run()
{
	page_header('The Flu');

	$op = httpget('op');
	if( $op == 'hof' )
	{
		$sql = "SELECT a.name
			FROM " . db_prefix('accounts') . " a, " . db_prefix('module_userprefs') . " b
			WHERE b.modulename = ?
				AND b.setting = ?
				AND a.acctid = b.userid
				AND b.value = ?
			ORDER BY a.name";
		$result = db_query($sql, true, array('getflu', 'hasflu', '1'));

		output('`n`7The following people currently have the `$Flu`0.`n`n');

		$carriers = htmlspecialchars(translate_inline('Flu Carriers'), ENT_QUOTES, 'UTF-8');
		rawoutput('<table border="0" cellpadding="2" cellspacing="1" align="center"'.resurrection_presentation('grid-fit').'>');
		rawoutput("<tr class=\"trhead\"><td align=\"center\">$carriers</td></tr>");
		if( db_num_rows($result) > 0 )
		{
			$i = 0;
			while( $row = db_fetch_assoc($result) )
			{
				rawoutput('<tr class="'.($i%2?'trdark':'trlight').'"><td align="center">');
				output_notl('`@%s`0', $row['name']);
				rawoutput('</td></tr>');
				$i++;
			}
		}
		else
		{
			$healthy = htmlspecialchars(translate_inline('Everyone is healthy!'), ENT_QUOTES, 'UTF-8');
			rawoutput('<tr class="trlight"><td align="center">'.$healthy.'</td></tr>');
		}

		rawoutput('</table>');

		addnav('Back');
		addnav('Back to HOF','hof.php');
	}
	else
	{
		addnav('The Forest','forest.php');
	}

	page_footer();
}
