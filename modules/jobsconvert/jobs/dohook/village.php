<?php
	if ($session['user']['dragonkills']>=get_module_setting("dkmin")){
		if (get_module_setting("industrialpark")==1 && $session['user']['location'] == get_module_setting("indusloc")){
			tlschema($args['schemas']['marketnav']);
			addnav($args['marketnav']);
			tlschema();
			addnav("Industrial Park","runmodule.php?module=jobs&place=industrialpark");	
		}elseif (get_module_setting("industrialpark")==0){
			if ($session['user']['location'] == get_module_setting("farmloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Farm","runmodule.php?module=jobs&place=farm");
			}
			if ($session['user']['location'] == get_module_setting("millloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Mill","runmodule.php?module=jobs&place=mill");
			}
			if ($session['user']['location'] == get_module_setting("textileloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Textile Mill","runmodule.php?module=jobs&place=textile");
			}
			if ($session['user']['location'] == get_module_setting("breweryloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Brewery","runmodule.php?module=jobs&place=brewery");
			}
			if ($session['user']['location'] == get_module_setting("foundryloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Foundry","runmodule.php?module=jobs&place=foundry");
			}
			if ($session['user']['location'] == get_module_setting("woodloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Wood Shop","runmodule.php?module=jobs&place=wood");
			}
			if ($session['user']['location'] == get_module_setting("jobserviceloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Job Services","runmodule.php?module=jobs&place=jobservice");
			}
			if ($session['user']['location'] == get_module_setting("marketloc")){
				tlschema($args['schemas']['marketnav']);
				addnav($args['marketnav']);
				tlschema();
				addnav("Industrial Market","runmodule.php?module=jobs&place=market");
			}
		}
	}
?>