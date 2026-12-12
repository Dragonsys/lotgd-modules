<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**
	17/05/2013 - v1.0.0
	+ Based on the 'itemdrop' module by Turock.
*/
function creature_weapondrop_getmoduleinfo()
{
	$info = array(
		"name"=>"Creature Weapon and Armour Drop",
		"description"=>"Give each creature armour and a weapon which they can drop if you defeat them.",
		"version"=>"2.0.1",
		"author"=>"`@MarcTheSlayer`0<br>Converted by Eric Baugh",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creature_weapondrop/creature_weapondrop.zip",
		"settings"=>array(
			"Weapon/Armour Drop,title",
				"mindks"=>"Minimum DK's before weapon/armour drops:,int|10",
				"onlyonce"=>"Allow weapon/armour drop once per battle?,bool",
		),
		"prefs-creatures"=>array(
			"Weapon/Armour Drop,title",
				"weaponname"=>"Weapon Name:,string,40",
				"weaponatk"=>"Weapon Attack (taken only if higher than the player's):,range,0,30,1",
				"weaponvalue"=>"Weapon Value (0 keeps the player's):,int",
				"armourname"=>"Armour Name:,string,40",
				"armourdef"=>"Armour Defence (taken only if higher than the player's):,range,0,30,1",
				"armourvalue"=>"Armour Value (0 keeps the player's):,int",
				"Note: the player only takes a dropped item that is better than their own (a higher attack or defence). A value of 0 keeps the player's current value.,note",
				"chance"=>"Chance for this drop? (%),range,1,100,1|5",
				"Note: Will be done twice&#44; once for the weapon and again for the armour. Try not to make this too high otherwise the player will be getting new gear too often.,note",
		)
	);
	return $info;
}

function creature_weapondrop_install()
{
	module_addhook('battle-victory');
	return TRUE;
}

function creature_weapondrop_uninstall()
{
	return TRUE;
}

function creature_weapondrop_dohook($hookname,$args)
{
	global $session;

	if( (int)$session['user']['dragonkills'] < (int)get_module_setting('mindks','creature_weapondrop') ) return $args;

	// Only creatures from the creatures table carry these preferences: forest and graveyard foes, not masters, PvP
	// victims, the dragon or a module's own foe (2147483647).
	$creatureid = (int)($args['creatureid'] ?? 0);
	if( !in_array($args['type'] ?? '', array('forest','graveyard'), TRUE) || $creatureid < 1 || $creatureid >= 2147483647 ) return $args;

	// Once per battle: one weapon and one armour drop for the whole request, whatever the number of foes.
	static $runonce = array('weapon'=>FALSE, 'armour'=>FALSE);
	$onlyonce = (int)get_module_setting('onlyonce','creature_weapondrop') == 1;
	$weapon_runonce = $onlyonce && $runonce['weapon'];
	$armour_runonce = $onlyonce && $runonce['armour'];

	if( $weapon_runonce == TRUE && $armour_runonce == TRUE ) return $args;

	$sql = "SELECT setting, value
			FROM " . db_prefix('module_objprefs') . "
			WHERE modulename = ?
				AND objtype = ?
				AND objid = ?";
	$result = db_query($sql, true, array('creature_weapondrop', 'creatures', $creatureid));
	$prefs = array('chance'=>5,'weaponname'=>'','weaponatk'=>0,'weaponvalue'=>0,'armourname'=>'','armourdef'=>0,'armourvalue'=>0);
	while( $row = db_fetch_assoc($result) ) $prefs[$row['setting']] = $row['value'];
	$name = $args['creaturename'] ?? '';

	if( (string)$prefs['weaponname'] != '' && $weapon_runonce == FALSE )
	{
		if( e_rand(1,100) <= (int)$prefs['chance'] )
		{
			// Only a better weapon is taken (1.1.2 replaced the name and value even with a worse one).
			if( (int)$prefs['weaponatk'] > (int)$session['user']['weapondmg'] )
			{
				$session['user']['attack'] = max(0, (int)$session['user']['attack'] - (int)$session['user']['weapondmg']);
				$session['user']['weapondmg'] = (int)$prefs['weaponatk'];
				$session['user']['attack'] = (int)$session['user']['attack'] + (int)$session['user']['weapondmg'];
				output("`n`3As the `#%s `3falls down dead, you're able to pick up their weapon, `#%s`3, which is better than your `#%s`3!`0`n`n", $name, $prefs['weaponname'], $session['user']['weapon']);
				if( (int)$prefs['weaponvalue'] > 0 ) $session['user']['weaponvalue'] = (int)$prefs['weaponvalue'];
				$session['user']['weapon'] = mb_substr((string)$prefs['weaponname'], 0, 50);
			}
			else output("`n`3As the `#%s `3falls down dead, it drops its weapon, `#%s`3, but it is no better than your `#%s`3, so you leave it.`0`n`n", $name, $prefs['weaponname'], $session['user']['weapon']);
			$runonce['weapon'] = TRUE;
		}
	}
	if( (string)$prefs['armourname'] != '' && $armour_runonce == FALSE )
	{
		if( e_rand(1,100) <= (int)$prefs['chance'] )
		{
			// The pref is "armourdef" (1.1.2 read "armordef", always 0, so armour never improved defence).
			if( (int)$prefs['armourdef'] > (int)$session['user']['armordef'] )
			{
				$session['user']['defense'] = max(0, (int)$session['user']['defense'] - (int)$session['user']['armordef']);
				$session['user']['armordef'] = (int)$prefs['armourdef'];
				$session['user']['defense'] = (int)$session['user']['defense'] + (int)$session['user']['armordef'];
				output("`n`3As the `#%s `3falls down dead, you're able to pick up their armour, `#%s`3, which is better than your `#%s`3!`0`n`n", $name, $prefs['armourname'], $session['user']['armor']);
				if( (int)$prefs['armourvalue'] > 0 ) $session['user']['armorvalue'] = (int)$prefs['armourvalue'];
				$session['user']['armor'] = mb_substr((string)$prefs['armourname'], 0, 50);
			}
			else output("`n`3As the `#%s `3falls down dead, it drops its armour, `#%s`3, but it is no better than your `#%s`3, so you leave it.`0`n`n", $name, $prefs['armourname'], $session['user']['armor']);
			$runonce['armour'] = TRUE;
		}
	}

	return $args;
}

function creature_weapondrop_run()
{
}
