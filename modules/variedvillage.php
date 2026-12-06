<?php
function variedvillage_getmoduleinfo(){
	$info=array(
	"name"=>"Varied Villages",
		"author" => "`4Kara Abbott, modified code from holiday_xmas by Eric Stevens",
		"version"=>"1.0",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=639",
		"category"=>"Administrative",
		"description"=>"Change Village properties depending upon dk",
		"settings"=>array(
		"Varied Village Settings,title",
		"dk"=>"First dk level?,int|",
		"dk2"=>"Second dk level?,int|",
		"city1"=>"First City Name?,text|",
		"city2"=>"Second City Name?,text|",
		"c1desc"=>"Enter Forested areas base search,text|You head into the newest area looking for something to satisfy your bloodlust",
		"fordesc1"=>"Forest 1 description,text|",
		"fordesc2"=>"Forest 2 description,text|",
		"forest1"=>"First Forest Area?,text|",
		"forest2"=>"Second Forest Area?,text|",
		"dragon1"=>"First Dragon Name?,text|",
		"dragon2"=>"Second Dragon Name?,text|",
		"bank1"=>"First Bank Name?,text|",
		"bank2"=>"Second Bank Name?,text|",
		"inncover"=>"First Inn covered with?,text|",
		"inncover2"=>"Second Inn covered with?,text|",
		"inn1"=>"First Inn Name?,text|",
		"inn2"=>"Second Inn name?text|",
		"garden1"=>"First Gardens Name?,text|",
		"garden2"=>"Second Gardens Name?,text|",
		),
		"prefs-creatures"=>array(
			"Varied Villages - Creature Settings,title",
			"city1creature"=>"This monster may appear in the First Village?,bool|0",
			"city2creature"=>"This monster may appear in the Second Village?,bool|0"
			),
		);
		return $info;
	}
function variedvillage_install(){
	module_addhook("village");
	module_addhook("creatureencounter");
	module_addhook("forest-desc");
	$city1=get_module_setting("c1desc");
	//modified code from Christian Rusch's Desert
	if (!is_module_installed('variedvillages')) {
		$sql_statements = array(
			"`\$You head for the section of forest you know to contain foes that you're a bit more comfortable with.`0`n"
			=> "$city1`0`n",
			"`\$You head for the section of forest which contains creatures of your nightmares, hoping to find one of them injured.`0`n"
			=> "$city1`0`n",
			"`\$You head for the section of forest which contains creatures of your nightmares, looking for the biggest and baddest ones there.`0`n"
			=> "$city1`0`n",
		);
		foreach ($sql_statements as $intext => $outtext) {
			$sql = "INSERT INTO ".db_prefix("translations")." (intext, outtext, uri, language) VALUES ('".addslashes($intext)."', '".addslashes($outtext)."', 'module-variedvillages', 'en')";
			db_query($sql);
		}
	}
	return true;
}
function variedvillage_uninstall(){
	return true;
}
function variedvillage_munge($in) {
	global $session;
	$dk=$session['user']['dragonkills'];
	if ($dk>get_module_setting("dk") && $dk<get_module_setting("dk2")){
		$city=get_module_setting("city1");
		$forest=get_module_setting("forest1");
		$dragon=get_module_setting("dragon1");
		$inncover=get_module_setting("inncover1");
		$bank=get_module_setting("bank1");
		$inn=get_module_setting("inn1");
		$garden=get_module_setting("garden1");
	}elseif ($dk>=get_module_setting("dk2")){
		$city=get_module_setting("city2");
		$forest=get_module_setting("forest2");
		$dragon=get_module_setting("dragon2");
		$inncover=get_module_setting("inncover2");
		$bank=get_module_setting("bank2");
		$inn=get_module_setting("inn2");
		$garden=get_module_setting("garden2");
	}
	//copied and modified from holiday_xmas by Eric Stevens
	$out = $in;
	$out = preg_replace("'Forest'i","$forest",$out);
	$out = preg_replace("'Green Dragon'i","$dragon",$out);
	$out = preg_replace("'Dragon'i","$dragon",$out);
	$out = preg_replace("'Bank'i","$bank",$out);
	$out = preg_replace("'([^[:alpha:]])inn([^[:alpha:]])'i","\\1$inn\\2",$out);
	$out = preg_replace("'garden'i","$garden",$out);
	$out = preg_replace("'Village'i","$city",$out);
	$vname = get_setting("villagename","Degolburg");
	$out = preg_replace("'thick mold'i", "$inncover", $out);
	return $out;
}
function variedvillage_dohook($hookname,$args){
	global $session;
	$dk=$session['user']['dragonkills'];
	$dkc=get_module_setting("dk");
	$dkc2=get_module_setting("dk2");
	switch($hookname){
		case "holiday":
		if ($dk>=$dkc){
			$args['text'] = variedvillage_munge($args['text']);
		}
		break;
		case "creatureencounter":
		//using code modified from Christian Rusch's desert.php
		if ($dk>=$dkc && $dk<$dkc2){
			//first city creatures
			$creatures = db_prefix("creatures");
			$module_objprefs = db_prefix("module_objprefs");
			$sql = "SELECT c.creaturename AS creaturename, c.creatureweapon AS creatureweapon
			FROM $creatures AS c
			INNER JOIN $module_objprefs AS mo ON mo.objid = c.creatureid
			WHERE mo.objtype='creatures'
			AND mo.modulename='variedvillage'
			AND mo.setting='city1creature'
			AND mo.value=1
			AND c.creaturelevel = {$args['creaturelevel']}
			ORDER BY rand(".e_rand().")
			LIMIT 1";
			$result = db_query($sql);
			if (db_num_rows($result)) {
				$row = db_fetch_assoc($result);
				$args['creaturename'] = $row['creaturename'];
				$args['creatureweapon'] = $row['creatureweapon'];
				$args['creaturehealth'] = round($args['creaturehealth'] * (0.1 + get_module_setting("expbonus")));
				$args['creatureattack'] = round($args['creatureattack'] * (0.1 + get_module_setting("expbonus")));
				$args['creaturedefense'] = round($args['creaturedefense'] * (0.1 + get_module_setting("expbonus")));
			} else {
				$args['creaturename'] = "`4Avenging Angel";
				$args['creatureweapon'] = "`4Flames of Light";
			}
		}elseif($dk>=$dkc2){
			//second cities creatures
			$creatures = db_prefix("creatures");
			$module_objprefs = db_prefix("module_objprefs");
			$sql = "SELECT c.creaturename AS creaturename, c.creatureweapon AS creatureweapon
			FROM $creatures AS c
			INNER JOIN $module_objprefs AS mo ON mo.objid = c.creatureid
			WHERE mo.objtype='creatures'
			AND mo.modulename='variedvillage'
			AND mo.setting='city2creature'
			AND mo.value=1
			AND c.creaturelevel = {$args['creaturelevel']}
			ORDER BY rand(".e_rand().")
			LIMIT 1";
			$result = db_query($sql);
			if (db_num_rows($result)) {
				$row = db_fetch_assoc($result);
				$args['creaturename'] = $row['creaturename'];
				$args['creatureweapon'] = $row['creatureweapon'];
				$args['creaturehealth'] = round($args['creaturehealth'] * (0.1 + get_module_setting("expbonus")));
				$args['creatureattack'] = round($args['creatureattack'] * (0.1 + get_module_setting("expbonus")));
				$args['creaturedefense'] = round($args['creaturedefense'] * (0.1 + get_module_setting("expbonus")));
			} else {
				$args['creaturename'] = "`4Avenging Angel";
				$args['creatureweapon'] = "`4Flames of Light";
			}
		}
		break;
		case "forest-desc":
			if ($dk>=$dkc && $dk<$dkc2){
				$forest1=get_module_setting("forest1");
				$desc=get_module_setting("fordesc1");
				page_header("$forest1");
				global $block_new_output;
				$block_new_output = false;
				output("`c$desc`c`n`n");
				$block_new_output = true;
			}elseif($dk>=$dkc2){
				$forest2=get_module_setting("forest2");
				$desc=get_module_setting("fordesc2");
				page_header("$forest2");
				global $block_new_output;
				$block_new_output = false;
				output("`c$desc`c`n`n");
				$block_new_output = true;
			}
			break;
	}
	return $args;
}
//end of copied code
?>