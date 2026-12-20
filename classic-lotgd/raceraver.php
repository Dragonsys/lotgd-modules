<?php

function raceraver_getmoduleinfo(
	)
{
	$info = array(
		"name"=>"Race - Raver",
		"author"=>"Justin (Diego) Holland based on Lycan by Lord Zeus & Twisted & Perelda.",
		"version"=>"1.0",
		"category"=>"Races",
		"requires"=>array(
			"racegoth"=>"1.0|by Justin (Diego) Holland and Alignment Core Module by Sichae which both can be found on dragonprime.",
		),
		"settings"=>array(
			"Race Raver - General Configuration,title",
				"minedeathchance"=>"Chance for race raver to die in the mines:,range,0,100,1|25",
				"mindk"=>"Required dragon kills before player may obtain race raver:,int|50",
				"atk-divider"		=>"Attack is divided by this value to give buff?,int|4",
			"Race Raver - Alignment Configuration,title",
				"alignment-loss"=>"Alignment player will lose on new day:,int|1",
				"Alignment module must be installed and active before players alignment will be effected.,note",
		)
	);
	return $info;
}

function raceraver_install(
	)
{
	if (!is_module_installed('racegoth') && !is_module_active('racegoth')) {
		output('`$`bWarning`b`0`n');
		output('`$You must install Race - Goth module before you may use the Race - Raver module.`0');
		return false;
	} else {
		module_addhook(
			'chooserace');
        module_addhook(
			'setrace');
        module_addhook(
			'charstats');
		module_addhook(
			'newday');
        module_addhook(
			'raceminedeath');
		 return true;
	}
}

function raceraver_uninstall(
	)
{
	global $session;
	$vname = getsetting('villagename',
		LOCATION_FIELDS);
	$gname = get_module_setting(
		'villagename');
	db_query('UPDATE ' .
		db_prefix('accounts') . ' ' .
	'SET location=\'' .
		$vname. '\' ' .
	'WHERE location=\'' .
		$gname. '\''
	);
	if ($session['user']['location'] == $gname) {
		$session['user']['location'] = $vname;
	}
	db_query('UPDATE  ' .
		db_prefix('accounts') . ' ' .
	'SET race=\'' .
		RACE_UNKNOWN. '\' ' .
	'WHERE race=\'Raver\''
	);
	if ($session['user']['race'] == 'Raver')  {
		$session['user']['race'] = RACE_UNKNOWN;
	}
	return true;
}

function raceraver_dohook(
	$hookname,
	$args
	)
{
	global $session;
	global $resline;
	$race = 'raver';
	if (is_module_active('racegoth')) {
		$city = get_module_setting('villagename',
			'racegoth');
	} else {
		$city = getsetting('villagename',
			LOCATION_FIELDS); 
	}
	switch ($hookname)
	{
		case 'chooserace':
			if ($session['user']['dragonkills'] < get_module_setting('mindk'))
			break;
				output('<a href="newday.php?setrace=' .$race.$resline. '">' .
				"The outcast of Ravers</a>Darkness, `5Watching the goths from the Darkness. `^Ravers`0 `5Hiding in the Darkness parting all night. Being a raver you party more than everybody.`n`n",true);
				addnav('Raver`0',
					'newday.php?setrace=' .$race.$resline);
				addnav('',
					'newday.php?setrace=' .$race.$resline);
			break;
		case 'setrace':
			if ($session['user']['race'] == $race) {
				output("`#Growing up you remember only being a Goth. One night, while you were out, you came upon a huge party with loud music and bright strope lights. Time went by, and much to your horror, you found yourself going back to the parties night after night, you turned into a raver. You gain extra attack. Your alignment reduces!");
				if (is_module_active('cities')) { 
					if ($session['user']['dragonkills']==0 && $session['user']['age']==0) {
						set_module_setting('newest-' .$city,
							$session['user']['acctid'],
								'cities');
					}
					set_module_pref('homecity',
					$city,
						'cities');
						
					$session['user']['location'] = $city;
				}
			}
			break;
		case 'charstats':
			if ($session['user']['race'] == $race) {
				addcharstat('Vital Info');
				addcharstat('Race','Raver');
			}
			break;
		case 'newday':
			if (is_module_active("alignment")) {
				$alignment = get_module_pref("alignment","alignment");
				$loss = get_module_setting("alignment-loss");
				set_module_pref("alignment",
					$alignment - $loss,
						"alignment");
			}							
			if ($session['user']['race'] == $race) { 
				raceLycan_checkcity();
				$attack = $session['user']['attack'];
				$atk_divider = get_module_setting(
					'atk-divider');
				if ($attack > $atk_divider) {
					$divided = $attack/$atk_divider;
				} else {
					$attack = $atk_divider+4;
					$divided = $attack/$atk_divider;
				}
				apply_buff('racialbenefit',
					array(
						"name"=>"`@Glow Sticks`0",
						"atkmod"=>"(<attack>?(4+((4+floor($divided))/<attack>)):0)",
						"allowintrain"=>4,
						"allowinpvp"=>4,
						"rounds"=>-4,
					)
				);
			}
			break;
		case 'raceminedeath':
			if ($session['user']['race'] == $race) {
				$args['chance'] = get_module_setting(
					'minedeathchance');
				$args['racesave'] = 'your strength helps you escape unhurt.`n';
			}
			break;
		default :
	}
	return $args;
}

function Raceraver_checkcity(
	)
{
	global $session;
	$race = 'raver';
	if (is_module_active('racegoth')) {
		$city = get_module_setting('villagename',
			'racegoth');
	} else {
		$city = getsetting('villagename',
			LOCATION_FIELDS);
	}
	if ($session['user']['race'] == $race && is_module_active('cities')) {
		if (get_module_pref('homecity','cities') != $city) {
			set_module_pref('homecity',
				$city,
					'cities');
		}
	}
	return true;
}

function raceraver_run(
	)
{

}

?>
