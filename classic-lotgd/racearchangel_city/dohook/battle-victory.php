<?php
if ($session['user']['race'] == $race && $args['type'] == "forest")
{
	if ($session['user']['level'] < 15 && e_rand(1,100) <= get_module_setting('gemchance'))
	{
		output(get_module_setting('gemmessage')."`n`0");
		$session['user']['gems'] ++;
		debuglog("found a gem when slaying a monster, for being an Archangel.");
	}
}
?>