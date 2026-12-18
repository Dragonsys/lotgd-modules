<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function forestprefs_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Preferences",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestprefs/forestprefs.zip",
		"author"=>"Thanatos<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"settings"=>array(
			"Forest Settings,title",
			"expmult" =>"Multiply Experience by?,floatrange,0,100,0.01|1",
			"goldmult"=>"Multiply Gold by?,floatrange,0,100,0.01|1",
			"creaturehp"=>"Creature Hitpoints (mult):,floatrange,0,100,0.01|1",
			"creatureatk"=>"Creature Attack (mult):,floatrange,0,100,0.01|1",
			"creaturedef"=>"Creature Defense (mult):,floatrange,0,100,0.01|1",
			"hpmod" =>"Hp Bonus? (Hp Bonus x playermaxhp),floatrange,-100,100,0.01|0",
			"atkmod"=>"Atk Bonus? (Atk Bonus x playeratk),floatrange,-100,100,0.01|0",
			"defmod"=>"Def Bonus? (Def Bonus x playerdef),floatrange,-100,100,0.01|0",
			"addturns"=>"additional Turns?,int,0,1000|0",
			"prot"=>"Farmy Protection enabled?,bool|1",
			"autotrain"=>"AutoTrain enabled?,bool|0",
			"levellimit"=>"Maximum level that can be gained (this is just for those that have modified their game to have more levels otherwise leave it at its default),int,1,100|15"
			),
	);
	return $info;
}
function forestprefs_install(){
    module_addhook("newday");
    module_addhook("creatureencounter");
    module_addhook("village");
    module_addhook("battle-victory");
    return true;
}
function forestprefs_uninstall(){
	return true;
}
function forestprefs_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "village":
	  if((int)get_module_setting("autotrain")){blocknav("train.php");}
	break;
	case "newday":
	  $session['user']['turns']+=(int)get_module_setting("addturns");
	break;
  case "creatureencounter":
      $prot=(int)get_module_setting("prot");
      if((int)$session['user']['dragonkills']>0){$prot=0;}
      if(!$prot){
      $args['creaturegold']   =(int)round((float)($args['creaturegold'] ?? 0)*(float)get_module_setting("goldmult"));
			$args['creatureexp']    =(int)round((float)($args['creatureexp'] ?? 0)*(float)get_module_setting("expmult"));
      $args['creaturehealth'] =(int)round((float)($args['creaturehealth'] ?? 0)*(float)get_module_setting("creaturehp"));
			$args['creatureattack'] =(int)round((float)($args['creatureattack'] ?? 0)*(float)get_module_setting("creatureatk"));
			$args['creaturedefense']=(int)round((float)($args['creaturedefense'] ?? 0)*(float)get_module_setting("creaturedef"));
			$args['creaturehealth'] +=(int)round((float)get_module_setting("hpmod") *(int)$session['user']['maxhitpoints']);
      $args['creatureattack'] +=(int)round((float)get_module_setting("atkmod")*(int)$session['user']['attack']);
      $args['creaturedefense']+=(int)round((float)get_module_setting("defmod")*(int)$session['user']['defense']);
      }else{
      $args['creaturehealth'] =(int)round((float)($args['creaturehealth'] ?? 0)*.5);
			$args['creatureattack'] =(int)round((float)($args['creatureattack'] ?? 0)*.7);
			$args['creaturedefense']=(int)round((float)($args['creaturedefense'] ?? 0)*.7);
      }
      // A foe keeps at least one hitpoint and never a negative attack or defense (the fight refuses such a foe).
      $args['creaturehealth'] =max(1,(int)$args['creaturehealth']);
      $args['creatureattack'] =max(0,(int)$args['creatureattack']);
      $args['creaturedefense']=max(0,(int)$args['creaturedefense']);
      $args['creaturegold']   =max(0,(int)($args['creaturegold'] ?? 0));
      $args['creatureexp']    =max(0,(int)($args['creatureexp'] ?? 0));
  break;
  case "battle-victory":
    // Only a forest fight counts: a graveyard fight or any other won battle gives no level.
    if (($args['type'] ?? '') !== 'forest') break;
    $level = (int)$session['user']['level'];
    if((int)get_module_setting("autotrain")&&(int)get_module_setting("levellimit")>$level){
    require_once("lib/increment_specialty.php");
    require_once("lib/experience.php");
	  $dks = (int)$session['user']['dragonkills'];
    $reqexp=exp_for_next_level($level,$dks);
    if((int)$session['user']['experience']+(int)($args['creatureexp'] ?? 0)>=$reqexp){
      $session['user']['level']++;
      $session['user']['maxhitpoints']+=10;
			$session['user']['soulpoints']+=5;
			$session['user']['attack']++;
			$session['user']['defense']++;
			output("`#You advance to level `^%s`#!`n",$session['user']['level']);
			output("Your maximum hitpoints are now `^%s`#!`n",$session['user']['maxhitpoints']);
			output("You gain an attack point!`n");
			output("You gain a defense point!`n");
			modulehook("training-victory");
			increment_specialty("`^");
    }
    }
  break;
  }
  return $args;
}
