<?php
function refreshsoul_getmoduleinfo(){
    $info = array(
        "name"=>"Restore Soul from Ancient Halls",
        "version"=>"1.0",
        "author"=>"SexyCook (Restore Soul From Graveyard), Valhalla Modifications by `%K`1alisiin",
        "category"=>"Valhalla Specials",
        "download"=>"Contact Admin For Release",
        );
    return $info;

}
    
function refreshsoul_install(){
  	module_addhook("ancienthall");
    return true;
    }
    
function refreshsoul_uninstall(){
	return true;
    }

function refreshsoul_dohook($hookname,$args){
	global $session;
	$max = $session['user']['level'] * 5 + 50;
	$favortoheal = round(10 * ($max-$session['user']['soulpoints'])/$max);
	$op = httpget("op");
	$act = httpget("act");
	if($op == "" && $act != "attack" && $favortoheal>0){
		switch($hookname){
			case "ancienthall":
				addnav(array("Restore Your Soul (%s favor)", $favortoheal),"runmodule.php?module=refreshsoul&op=refresh");
  		    break;
  	   }
	}
	return $args;
} 	
function refreshsoul_run(){
	global $session;
	$max = $session['user']['level'] * 5 + 50;
	$favortoheal = round(10 * ($max-$session['user']['soulpoints'])/$max);
	page_header("The Ancient Halls");
	switch (httpget("op")) {
		case "refresh":
			output("`)`b`cThe Ancient Halls`c`b");
			if ($session['user']['soulpoints']<$max){
				if ($session['user']['deathpower']>=$favortoheal){
					output("`#Odin`) wonders why you are calling on him for a breather, but as you have enough favor with him, he grants your request at the cost of `4%s`) favor.", $favortoheal);
					$session['user']['deathpower']-=$favortoheal;
					$session['user']['soulpoints']=$max;
            	}else{
					output("`#Odin`) curses you and throws you from the Ancient Hall, you must gain more favor with him before he will grant restoration.");
				}
			}else{
				output("`#Odin`) sighs and mumbles something about, \"`7just 'cause they're dead, does that mean they don't have to think?`)\"`n`n");
				output("Perhaps you'd like to actually `ineed`i restoration before you ask for it.");
			}
			if ($session['user']['gravefights']) {
				addnav("Look for someone to exchange stories with","runmodule.php?module=valhalla&location=ancienthall&op=search");
			}
			addnav("Places");
			addnav("W?List Warriors","list.php");
			addnav("V?Return to Valhalla","runmodule.php?module=valhalla&location=valhalla");
			addnav("A?Enter the Ancient Hall","runmodule.php?module=valhalla&location=ancienthall&op=enter");
		break;
	}
page_footer();
}
?>