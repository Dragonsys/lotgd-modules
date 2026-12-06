<?php
function tatdk_getmoduleinfo() {
	$info = array(
		"name"=>"Tattoo DK Rewards",
		"version"=>"1.1",
		"author"=>"Iori, with improvement help from kickme",
		"category"=>"Village",
		"download"=>"www.dragonprime.net",
		"requires"=>array(
			"petra"=>"1.3|by Shannon Brown and dying",
		),
		"settings"=>array(
			"Tattoo DK Rewards - Misc Settings,title",
			"reqtatnumber"=>"Required number of tattoos before rewards can be given,int|1",
			"boolreqtattoo"=>"Does rewards trigger only when player has a certain tattoo?,bool|0",
			"reqtattoo"=>"If a tattoo is required for rewards, what is its non-coloured name?,text|dragon",
			"Tattoo DK Rewards - Charm Settings,title",
			"givecharm"=>"Does tattoos give extra charm upon DK?,bool|1",
			"maxcharm"=>"Maximum extra charm that can be rewarded at one time,int|15",
			"reqdkcharm"=>"Required DK before charm rewards are given,int|0",
			"charmmult"=>"Multiplier for charm reward,floatrange,0.25,3,0.25|1",
			"ceil(e_rand(0 to number of tattoos)*charm multiplier),note",
			"Tattoo DK Rewards - Gem Settings,title",
			"givegem"=>"Does tattoos give extra gems upon DK?,bool|0",
			"maxgem"=>"Maximum extra gems that can be rewarded at one time,int|15",
			"reqdkgem"=>"Required DK before gem rewards are given,int|0",
			"gemmult"=>"Multiplier for gem reward,floatrange,0.25,3,0.25|1",
			"ceil(e_rand(0 to number of tattoos)*gem multiplier),note",
			"Tattoo DK Rewards - Gold Settings,title",
			"givegold"=>"Does tattoos give extra gold upon DK?,bool|0",
			"maxgold"=>"Maxumum extra gold that can be rewarded at one time,int|1500",
			"reqdkgold"=>"Required DK before gold rewards are given,int|0",
			"goldmult"=>"Multiplier for gold reward,floatrange,0.25,3,0.25|1",
			"ceil(e_rand(0 to number of tattoos)*gold multiplier),note",
			"goldmult2"=>"further multiplier for gold reward,int|100",
		),
		"prefs"=>array(
			"Tattoo DK Rewards User Preferences,title",
			"charmgiven"=>"Total number of charm received from DK charm rewards,int|0",
			"gemsgiven"=>"Total number of gems received from DK gem rewards,int|0",
			"goldgiven"=>"Total amount of gold received from DK gold rewards,int|0",
		)
	);
	return $info;
}

function tatdk_install(){
	module_addhook("newday");
	module_addhook("dragonkill");

	return true;
}

function tatdk_uninstall(){
	return true;
}

function tatdk_dohook($hookname,$args){
	global $session;

	switch($hookname){
	case "dragonkill":
		$dk = $session['user']['dragonkills'];
		$tatnumber = get_module_pref('tatnumber','petra');
		$reqtatnumber = get_module_setting('reqtatnumber');
		$tats = unserialize(get_module_pref('tatname','petra'));
		debug($tats);
		$reqtattoo = get_module_setting('reqtattoo');
		if ((get_module_setting('boolreqtattoo') == 1 && isset($tats[$reqtattoo])) || (get_module_setting('boolreqtattoo') == 0)) {
			if ($dk >= get_module_setting('reqdkcharm') && $tatnumber >= $reqtatnumber && get_module_setting('givecharm') == 1) {
				$maxcharm = get_module_setting('maxcharm');
				$charm = ceil(e_rand(0,$tatnumber) * get_module_setting('charmmult'));
				$charmgiven = get_module_pref('charmgiven');
				if ($charm <= $maxcharm && $charm != 0) {
					$session['user']['charm'] += $charm;
					set_module_pref('charmgiven',$charmgiven+$charm);
					output("`n`#Due to your tattoos, you gain an additional `%$charm`& charm`#!`0`n");
					debuglog("Gained $charm extra charm due to tattoos upon DK.");
				}elseif ($charm > $maxcharm && $maxcharm != 0) {
					$session['user']['charm'] += $maxcharm;
					set_module_pref('charmgiven',$charmgiven+$maxcharm);
					output("`n`#Due to your tattoos, you gain an additional `%$maxcharm `&charm`#!`0`n");
					debuglog("Gained $maxcharm extra charm due to tattoos upon DK.");
				}
			}
			if ($dk >= get_module_setting('reqdkgem') && $tatnumber >= $reqtatnumber && get_module_setting('givegem') == 1) {
				$maxgem = get_module_setting('maxgem');
				$gem = ceil(e_rand(0,$tatnumber) * get_module_setting('gemmult'));
				$gemsgiven = get_module_pref('gemsgiven');
				if ($gem <= $maxgem && $gem != 0) {
					$session['user']['gems'] += $gem;
					set_module_pref('gemsgiven',$gemsgiven+$gem);
					output("`n`^Due to your tattoos, you gain an additional `%$gem `5gems`^!`0`n");
					debuglog("Gained $gem extra gems due to tattoos upon DK.");
				}elseif ($gem > $maxgem && $maxgem != 0) {
					$session['user']['gem'] += $maxgem;
					set_module_pref('gemsgiven',$gemsgiven+$maxgem);
					output("`n`^Due to your tattoos, you gain an additional `%$maxgem `5gems`^!`0`n");
					debuglog("Gained $maxgem extra gems due to tattoos upon DK.");
				}
			}
		}		
		break;

	case "newday":
		$dk = $session['user']['dragonkills'];
		$tatnumber = get_module_pref('tatnumber','petra');
		$tats = unserialize(get_module_pref('tatname','petra'));
		$reqtatnumber = get_module_setting('reqtatnumber');
		$reqtattoo = get_module_setting('reqtattoo');
		if ((get_module_setting('boolreqtattoo') == 1 && isset($tats[$reqtattoo])) || (get_module_setting('boolreqtattoo') == 0)) {
			if ($dk >= get_module_setting('reqdkgold') && $tatnumber >= $reqtatnumber && get_module_setting('givegold') == 1 && $session['user']['age'] == 1) {
				$maxgold = get_module_setting('maxgold');
				$goldmult = get_module_setting('goldmult');
				$goldmult2 = get_module_setting('goldmult2');
				$gold = ceil(e_rand(0,$tatnumber) * $goldmult * $goldmult2);
				$goldgiven = get_module_pref('goldgiven');
				if ($gold <= $maxgold && $gold != 0) {
					$session['user']['gold'] += $gold;
					set_module_pref('goldgiven',$goldgiven+$gold);
					output("`n`@Due to your tattoos, you gain an additional `%$gold `^gold`@!`0`n");
					debuglog("Gained $gold extra gold due to tattoos upon DK.");
				}elseif ($gold > $maxgold && $maxgold != 0) {
					$session['user']['gold'] += $maxgold;
					set_module_pref('goldgiven',$goldgiven+$maxgold);
					output("`n`@Due to your tattoos, you gain an additional `%$maxgold `^gold`@!`0`n");
					debuglog("Gained $maxgold extra gold due to tattoos upon DK.");
				}
			}		
		}
		break;
	}	
	return $args;
}

function tatdk_run() {
	}
?>