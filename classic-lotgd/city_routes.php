<?php
/**
	07/04/2013 - v1.0.0
	I had this in the 'city_creator' module, but thought it best to have it separate.
	This allows other modules to block/create access to cities easily.
*/
function city_routes_getmoduleinfo()
{
	$op = httpget('op');
	if( $op == 'edit' || $op == 'editmodule' )
	{	// Don't want this to run during installs or updates etc.
		// It just creates a list of active and inactive city names.
		$village = getsetting('villagename', LOCATION_FIELDS);
		$active = $village .'`n';
		$inactive = '';
		$sql = "SELECT cityname, cityactive
				FROM " . db_prefix('cities');
		$result = db_query($sql);
		while( $row = db_fetch_assoc($result) )
		{
			if( $row['cityactive'] == 1 )
			{
				if( $village != $row['cityname'] ) $active .= $row['cityname'] .'`n';
			}
			else $inactive .= $row['cityname'] .'`n';
		}
	}

	$info = array(
		"name"=>"City Routes",
		"description"=>"Allow access to cities through certain routes.",
		"version"=>"1.0.0",
		"author"=>"`@MarcTheSlayer",
		"category"=>"Cities",
		"download"=>"",
		"requires"=>array(
			"city_creator"=>"1.0.1|`@MarcTheSlayer`2, available on Dragonprime.net"
		),
		"settings"=>array(
			"Route Settings,title",
				"blocknav"=>"Also block the nav link when a city is blocked?,bool",
				"`^Note: You may wish to do this if you also have other city modules installed like 'citygeneric1'&#44; or 'icetown'&#44; or 'ghosttown' as these output their own travel nav links.,note",
		),
		"prefs-city"=>array(
			"City Routes,title",
				'routes'=>'Routes:,citytextarea,30',
				'`^Leave empty to travel from this city to anywhere&#44; or enter city names to restrict routes. CaSe SeNsItIvE.`n
				To stop all travel you can either block the travel link&#44; block the \'cities\' module or simply turn travel to Off on the first tab.`n
				`#Separate each city name with a comma!,note',
				'`^Active cities are:`n`Q`i'.$active.'`i`^Inactive cities are:`n`Q`i'.$inactive.'`i,note',
		),
	);
	return $info;
}

function city_routes_install()
{
	output("`c`b`Q%s 'city_routes' Module.`b`n`c", translate_inline(is_module_active('city_routes')?'Updating':'Installing'));
	module_addhook('cityinvalidatecache');
	module_addhook('cityprerequisite');
	return TRUE;
}

function city_routes_uninstall()
{
	output("`n`c`b`Q'city_routes' Module Uninstalled`0`b`c");
	return TRUE;
}

function city_routes_dohook($hookname, $args)
{
	global $session;

	switch($hookname)
	{
		case 'cityinvalidatecache':
			invalidatedatacache('city_routes-'.$args['cityid']);
		break;

		case 'cityprerequisite':
			if( $args['blocked'] == 1 ) break; // If another module has already blocked it.
			$sql = "SELECT value
					FROM " . db_prefix('module_objprefs') . "
					WHERE modulename = 'city_routes'
						AND objtype = 'city'
						AND setting = 'routes'
						AND objid = '{$args['currentcityid']}'";
			$result = db_query_cached($sql,'city_routes-'.$args['currentcityid'],86400);
			$row = db_fetch_assoc($result);

			// If empty then there's nothing to block.
			if( $row['value'] == '' ) break;

			$routes = explode(',', $row['value']);

			// Is the city you can go to one of the routes available? If not then block it.
			if( !in_array($args['cityname'], $routes) )
			{
				$args['blocked'] = 1;
				debug("Blocked {$args['cityname']} - Route not allowed.");
				if( get_module_setting('blocknav') == 1 )
				{
					blocknav("runmodule.php?module=cities&op=travel&city=".urlencode($args['cityname']));
					blocknav("runmodule.php?module=cities&op=travel&city=".urlencode($args['cityname'])."&d=1");
				}
			}
		break;
	}

	return $args;
}

function city_routes_run()
{
}
?>