<?php
function souldoodad_getmoduleinfo(){
	$info = array(
		"name"=>"Soul Doodads",
		"author"=>"`%Simon Welsh`&, Idea by `@Elessa",
		"version"=>"1.0.0",
		"category"=>"Graveyard",
		'settings'=>array(
			'Soul Doodads Settings,title',
			'extrafightcost'=>'Cost of an extra torment,int|5',
			'hof'=>'Display a HoF?,bool|1'
		),
		"prefs"=>array(
			'doodads'=>'Amount of doodads on hand,int|0',
		),
	);
	return $info;
}
function souldoodad_install(){
	debug("Installing module souldoodad.");
	module_addhook("battle-victory");
	module_addhook('ramiusfavors');
	module_addhook("charstats");
	module_addhook('footer-hof');
	return true;
}
function souldoodad_uninstall(){
	debug("Uninstalling module.");
	return true;
}
function souldoodad_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "battle-victory":
			static $run_once = false;
			if($run_once) break;
			global $options;
			if($options['type'] != 'graveyard') break;
			// C+P from lib/forestoutcomes.php
			// No gem hunters allowed!
			$args = modulehook("alter-gemchance", array("chance"=>getsetting("forestgemchance", 25)));
			$gemchances = $args['chance'];
			if ($session['user']['level'] < 15 && e_rand(1,$gemchances) == 1) {
				output("`&You find A DOODAD!`n`#");
				increment_module_pref('doodads');
				debuglog("found doodad when tormented a monster.",false,false,"soulwingem",1);
			}
			$run_once = true;
			break;
		case 'ramiusfavors':
			if (get_module_pref('doodads') >= get_module_setting('extrafightcost')) {
				addnav(array("%s Favors",sanitize(getsetting('deathoverlord','`$Ramius'))));
				addnav(array('Extra torment (%d doodads)', get_module_setting('extrafightcost')), 'runmodule.php?module=souldoodad&op=buy');
			}
			break;
		case 'charstats':
			if(!$session['user']['alive']) setcharstat('Personal Info', 'Doodads', get_module_pref('doodads'));
			break;
		case "footer-hof":
			if(!get_module_setting('hof')) break;
			addnav("Warrior Rankings");
			addnav("Doodads", "runmodule.php?module=souldoodad&op=hof");
			break;
	}
	return $args;
}

function souldoodad_run() {
	if(httpget('op') == 'buy') {
		page_header("The Graveyard");
		output("`)`b`cThe Mausoleum`c`b");
		$deathoverlord = getsetting('deathoverlord','`$Ramius');
		$favortoheal = get_module_setting('extrafightcost');
		if (get_module_pref('doodads') >= $favortoheal){
			global $session;
			if($favortoheal != 1) output("`\$%s`) takes %s doodads off you.", $deathoverlord, $favortoheal);
			else output("`\$%s`) takes a doodad off you.", $deathoverlord);
			output("`\$%s`) grants you an extra torment for increasing his doodad stockpile.", $deathoverlord);
			increment_module_pref('doodads', 0-$favortoheal);
			$session['user']['gravefights']++;
		}else{
			output("`\$%s`) curses you and throws you from the Mausoleum, you must gain more favor with him before he will grant restoration.",$deathoverlord);
		}
		addnav(array("Question `\$%s`0 about the worth of your soul",$deathoverlord),"graveyard.php?op=question");
		addnav("Places");
		addnav("S?Land of the Shades","shades.php");
		addnav("G?Return to the Graveyard","graveyard.php");
		page_footer();
	} else {
		require_once 'modules/souldoodad/run_hof.php';
		souldoodad_run_hof();
	}
}
