<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	Modified by MarcTheSlayer

	19/05/09 - v0.0.1
	+ You now take not only the weapon name, but also the value and damage.
	+ Taken from person sleeping in the fields who then get left your weapon.
	+ YoM gets sent to offline person informing them what happened.
	+ Changed name from "Random Doppleganger" (randop.php).
*/
function randomencounter_getmoduleinfo()
{
	$info = array(
		"name"=>"Random Encounter",
		"description"=>"Random encounter with somebody sleeping in the fields. You swap weapons in a scuffle.",
		"version"=>"1.0.1",
		"author"=>"Chris Vorndran`2, modified by `@MarcTheSlayer`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/randomencounter/randomencounter.zip",
		// Added in the conversion; the default (0) keeps the original's behaviour: any sleeping player.
		"settings"=>array(
			"Random Encounter Settings,title",
			"levelrange"=>"Only swap with sleeping players within this many levels of the player (0 for any level),int|0",
		),
	);

	return $info;
}

function randomencounter_install()
{
	output("`c`b`Q%s 'randomencounter' Module.`0`b`c`n", translate_inline(is_module_active('randomencounter')?'Updating':'Installing'));
	module_addeventhook('forest','return 100;');
	return TRUE;
}

function randomencounter_uninstall()
{
	output("`c`b`QUn-Installing 'randomencounter' Module.`0`b`c`n");
	return TRUE;
}

function randomencounter_runevent($type)
{
	global $session;

	$op = httpget('op');
	$from = 'forest.php';

	if( $op == '' || $op == 'search' )
	{
		$session['user']['specialinc'] = 'module:randomencounter';

		output("`@Walking down a narrow path of the forest, you notice a rustling noise in the bushes. ");
		output("You have heard tales of a Demon that has bene haunting the woods lately. ");
		output("It has also been sucking out the souls of those that are evil.`n`n");
		output("Will you be the Hero?");

		addnav('Be a Hero', $from.'?op=hero');
		addnav('Wuss Out', $from.'?op=leave');
	}
	elseif( $op == 'hero' )
	{
		$sql = "SELECT acctid, name, sex, attack, weapon, weaponvalue, weapondmg
				FROM " . db_prefix('accounts') . "
				WHERE loggedin = 0
					AND acctid <> ?
					AND location = ?";
		$params = array((int)$session['user']['acctid'], (string)$session['user']['location']);
		$levelrange = (int)get_module_setting('levelrange','randomencounter');
		if( $levelrange > 0 )
		{
			$sql .= " AND level BETWEEN ? AND ?";
			$params[] = (int)$session['user']['level'] - $levelrange;
			$params[] = (int)$session['user']['level'] + $levelrange;
		}
		$sql .= " ORDER BY RAND() LIMIT 1";
		$result = db_query($sql, true, $params);
		$row = db_fetch_assoc($result);
		$swapped = false;
		if( is_array($row) && (string)$row['weapon'] === (string)$session['user']['weapon']
			&& (int)$row['weapondmg'] === (int)$session['user']['weapondmg'] && (int)$row['weaponvalue'] === (int)$session['user']['weaponvalue'] )
		{
			// Both hold the same weapon (common: shop weapons, Fists): the swap changes nothing, and the update below
			// would change no row and so read as a stale row. The sleeper is still the one met, as in the original.
			$swapped = true;
		}
		elseif( is_array($row) )
		{
			// The sleeper gets the player's weapon. Their attack loses their weapon's damage and gains the player's
			// (attack is unsigned: never below 0). The row must still hold the weapon just read, so a sleeper who
			// woke up and changed weapons in the meantime is left alone.
			db_query("UPDATE " . db_prefix('accounts') . "
					SET attack = GREATEST(0, CAST(attack AS SIGNED) - CAST(weapondmg AS SIGNED) + ?),
						weapon = ?, weaponvalue = ?, weapondmg = ?
					WHERE acctid = ? AND loggedin = 0 AND weapon = ? AND weapondmg = ? AND weaponvalue = ?", true,
				array((int)$session['user']['weapondmg'], (string)$session['user']['weapon'], (int)$session['user']['weaponvalue'],
					(int)$session['user']['weapondmg'], (int)$row['acctid'], (string)$row['weapon'], (int)$row['weapondmg'],
					(int)$row['weaponvalue']));
			$swapped = db_affected_rows() > 0;
		}
		if( $swapped )
		{
			$name = (string)$row['name'];
			$sex = (int)$row['sex'];
			$weapon = (string)$row['weapon'];
			$weapondmg = (int)$row['weapondmg'];
			$weaponvalue = (int)$row['weaponvalue'];

			require_once('lib/systemmail.php');
			$subject = translate_mail("`&Witness Report!`0");
			$message = translate_mail(array('`&You were disturbed by %s `&while you were trying to sleep in the fields outside %s.`n`nIn the scuffle you dropped your %s `&and %s `&made off with it cackling madly.`n`n', $session['user']['name'], $session['user']['location'], $weapon, $session['user']['name']));
			systemmail((int)$row['acctid'], $subject, $message);
		}
		else
		{
			$name = '`&S`7imple `&S`7imon`0';
			$sex = 0;
			$weapon = '`QR`qusty `QW`qood-`QC`qhopping `QA`qxe`0';
			$weapondmg = 12;
			$weaponvalue = 6840;
		}

		$male = translate_inline(array('He','his'));
		$female = translate_inline(array('She','her'));

		output("`@You puff out your chest and hustle over to the bush. ");
		output("You poke your `2%s`@ in there, and then hear a loud yelp. ", $session['user']['weapon']);
		output("Out from the bushes, springs `3%s`@.`n`n", $name);
		output("%s rubs %s sore bottom and then charges at you. ", ($sex==1?$female[0]:$male[0]), ($sex==1?$female[1]:$male[1]));
		output("`3%s `@hits you head on and drops %s `2%s`@.`n`n", $name, ($sex==1?$female[1]:$male[1]), $weapon);
		output("It looks a better weapon, but you're not sure, you quickly pick the `2%s `@up and run off into the woods, cackling madly.", $weapon);

		$session['user']['weapon'] = $weapon;
		// attack is unsigned: take the old weapon's damage off and add the new one's, never below 0.
		$session['user']['attack'] = max(0, (int)$session['user']['attack'] - (int)$session['user']['weapondmg'] + $weapondmg);
		$session['user']['weapondmg'] = $weapondmg;
		$session['user']['weaponvalue'] = $weaponvalue;

		addnews("%s `3encountered %s `3in the forest and made off with %s `#%s`3.",$session['user']['name'], $name, ($sex==1?$female[1]:$male[1]), $weapon);
		$session['user']['specialinc'] = '';
	}
	elseif( $op == 'leave' )
	{
		output("`@You wander away, thinking better than to mess with the Demon of the Woods.`n`n");
		output("Strangely, you feel wiser.`n");
		output("You gain One Experience Point!");

		$session['user']['experience']++;
		$session['user']['specialinc'] = '';
	}
}
