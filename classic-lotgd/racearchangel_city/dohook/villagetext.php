<?php
require_once("modules/racearchangel_city/func/checkcity.php");
//racearchangel_city_checkcity();
if ($session['user']['location'] == $city)
{
	$args['text'] 	= "`\$`c`@$city, the holy village is a spectacle to behold. It's the home of the Angels and is teeming with
	 goodness. Everything is a splendid mix of marble white, silver and gold. An occasional gust of wind blows several errant feathers
	 across the road.`0`n";
	$args['clock']	= "`n`2A spectacular clock tower tolls the time of `^%s`2.`c`0`n";
	$args['title']	= "$city";
	$args['sayline']	= "chants";
	$args['talk']		= "`n`^The town inhabitants speak within the square.`0`n";
	$new			= get_module_setting('newest-$city', 'cities');
	if (is_module_active("calendar"))
	{
		$args['calendar']			= "`n`2You hear a small cherub whisper in your ear that it is `&%s`2,
		 `&%s %s %s`2.`n";
		$args['schemas']['calendar']	= "module-racearchangel_city";
	}
	if ($new != 0)
	{
		$sql				= "SELECT name FROM " . db_prefix("accounts") . " WHERE acctid='$new'";
		$result			= db_query_cached($sql, "newest-$city");
		$row				= db_fetch_assoc($result);
		$args['newestplayer']	= $row['name'];
		$args['newestid']		= $new;
	}
	else
	{
		$args['newestplayer'] 	= $new;
		$args['newestid'] 		= "";
	}
	if ($new == $session['user']['acctid']) $args['newest'] = "`n`4This place is glorious in many ways, `@$city";
	else $args['newest']			= " `^%s`2 has ascended to the village.";
	$args['schemas']['newest']		= "module-racearchangel_city";
	$args['section']			= "village-$race";
	$args['gatenav']			= "Village Gates";
	$args['schemas']['gatenav']		= "module-racearchangel_city";
}
?>