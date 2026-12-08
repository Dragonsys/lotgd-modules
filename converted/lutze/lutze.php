<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/* module to take EP and Forrest-Fights from some players and give it to others.
Inspired by Lu-Tze, the history monk in Terry Prattchet's Discworld novels 
*/
function LuTze_getmoduleinfo(){
  $info = array(
		"name"=>"Lu-Tze, History Monk",
		"version"=>"2.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lutze/lutze.zip",
		"author"=>"`@Kai Borschinsky`0<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"settings"=>array(
      "LuTze settings, title",
      "XPFonds"=>"Number of EPs stored in the procrastinator,int|0",
      "FFFonds"=>"Number of FFs stored in the procrastinator,int|0"
    )
	);
	return $info;
}

function LuTze_install(){
	module_addeventhook("forest", "return 100;");
	module_addeventhook("travel", "return 20;");
	return true;
  }

function LuTze_uninstall(){
	return true;
}

function LuTze_dohook($hookname,$args){
	return $args;
}

function LuTze_runevent($type){
  global $session;
  $XPFonds = (int)get_module_setting("XPFonds");
  $FFFonds = (int)get_module_setting("FFFonds");
  page_header("Lu-Tze"); 
  output("`^On your seek for new adventures you're stalking through the forest.`n
    Eventually you meet a little bald wrinkled man in a yellow robe. 
    He's obviously busy sweeping the dust from tree to tree and back again.`n
    When he finally spots you, he smiles friendly at you.`n");
  
  switch (e_rand(0,4)){
  case 0: //turns
  case 1:
    if($session['user']['turns']>10 && e_rand(0,max($session['user']['dragonkills'],50 )) > 25){
      $ffloss = (int)e_rand(1,round(max($session['user']['turns']/10,2)));
      $session['user']['turns'] -= $ffloss;
      set_module_setting("FFFonds",$FFFonds+$ffloss);
      output("Surprisedly, before you even can move, he fetches a strange cylindrical something like a prayer wheel 
        and starts to spin this, and also himself around you.`n
        All this spinning makes you feel queasy, and you have the dim feeling, that everything around you is warping.
        Well, even in yourself. And you want to air your belly.
        Fortunately, before that happens, the spinning stops and the little man vanished sweeping into the forest.`n`n
        `2The History Monk has taken %s of your turns!", $ffloss);
        addnews("`4%s `^was victim of an urgent time adjustment!", translate_inline($session['user']['name']));
      } else if ($FFFonds >0){
        $ffwin =(int)e_rand(1,min($FFFonds,5));
        $session['user']['turns'] += $ffwin;
        set_module_setting("FFFonds",$FFFonds-$ffwin);
        output("Surprisedly, before you even can move, he fetches a strange cylindrical something like a prayer wheel 
          and starts to spin this, and also himself around you.`n
          All this spinning makes you feel queasy, and you have the dim feeling, that everything around you is warping.
          Well, even in yourself. And you want to air your belly.
          Fortunately, before that happens, the spinning stops and the little man vanished sweeping into the forest.`n`n
          `2The History Monk has given you %s turns!`n`0", $ffwin);
        addnews("`4%s `^was victim of an urgent time adjustment!", translate_inline($session['user']['name']));
        } else {
          output("The sweeper turns to you and says: `n`n
            \"`VRule 2: Never refuse a weapon!\"`n`n
            `^Afterwards he immerses himself in his sweeping. He seems to have forgotten you completely.`n
            You silencly withdraw from this strange figure, not disturbing him in his work. 
            You resolve to observe `Vrule 2`^ by heart.`n`0");}
    break;
    case 2: //Erfahrung
    case 3:
      if($session['user']['experience']>1000 && e_rand(0,50 ) > 20){
      $xploss = (int)e_rand(100,round(max($session['user']['experience']/10,200)));
      $session['user']['experience'] -= $xploss;
      set_module_setting("XPFonds",$XPFonds+$xploss);
      output("Surprisedly, before you even can move, he fetches a strange cylindrical something like a prayer wheel 
        and starts to spin this, and also himself around you.`n
        All this spinning makes you feel queasy, and you have the dim feeling, that everything around you is warping.
        Well, even in yourself. And you want to air your belly.
        Fortunately, before that happens, the spinning stops and the little man vanished sweeping into the forest.`n`n
        
        `2The History Monk has taken %s of your experience!", $xploss);
        addnews("`4%s `^was victim of an urgent time adjustment!", translate_inline($session['user']['name']));
      } else if ($XPFonds >100){
        $xpwin =(int)e_rand(100,min($XPFonds,max(round($session['user']['experience']/10),200)));
        $session['user']['experience'] += $xpwin;
        set_module_setting("XPFonds",$XPFonds-$xpwin);
        output("Surprisedly, before you even can move, he fetches a strange cylindrical something like a prayer wheel 
          and starts to spin this, and also himself around you.`n
          All this spinning makes you feel queasy, and you have the dim feeling, that everything around you is warping.
          Well, even in yourself. And you want to air your belly.
          Fortunately, before that happens, the spinning stops and the little man vanished sweeping into the forest.`n`n
        
          `2The History Monk has given you %s experience!", $xpwin);
        addnews("`4%s `^was victim of an urgent time adjustment!", translate_inline($session['user']['name']));
        } else {
          output("The sweeper turns to you and says: `n`n
            \"`VRule 3:
            Be frightened when holding a deadly weapon and facing an unarmed man in a pose of submission.\"`n`n
            `^Afterwards he immerses himself in his sweeping. He seems to have forgotten you completely.`n
            You silencly withdraw from this strange figure, not disturbing him in his work. 
            You resolve to observe `Vrule 3`^ by heart.`n`0");}
    break;
    case 4: //nichts passiert
      output("The sweeper turns to you and says: `n`n
            \"`VRule 1: Do not act incautiously when confronting little bald wrinkly smiling men.\"`n`n
            `^Afterwards he immerses himself in his sweeping. He seems to have forgotten you completely.`n
            You silencly withdraw from this strange figure, not disturbing him in his work. 
            You resolve to observe `Vrule 1`^ by heart.`n`0");
    break;   
  }
}

function LuTze_run(){
}
