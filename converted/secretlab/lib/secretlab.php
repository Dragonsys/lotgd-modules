<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
global $session;
require_once("lib/content_editor.php");
$op = (string)httpget('op');
$jars = array("jar1","jar2","jar3","jar4","jar5","jar6");
$ispost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$labpage = "runmodule.php?module=secretlab";

// 1.1.2 sent any other op (only reachable by a forged or stale link) to the fatal explosion; here it is refused and
// nothing changes. The explosions themselves are shown by the bottle that causes them (they were redirects).
if (($op != "" && !in_array($op, $jars, true)) || ($op == "" && $ispost)) {
	resurrection_refuse_page(400, 'That is not something you can do in the laboratory. Nothing was changed.', 'Secret Laboratory',
		'That is not something you can do in the laboratory. Nothing was changed.');
}
if ($op != "" && !$ispost) {
	// A bottle is added only by its form; the lab's own page only shows it.
	resurrection_refuse_page(405, 'No chemical was added. Nothing was changed.', 'Secret Laboratory',
		'No chemical was added. Nothing was changed.', array('Return to the laboratory', $labpage));
}
if ($ispost) {
	resurrection_consume_action('secretlab', (string)$session['user']['acctid'].":".(int)get_module_pref('mix', 'secretlab'));
}

page_header("Secret Laboratory");
$newjar = e_rand(1,7);
if ($newjar == get_module_pref('oldjar')) $newjar = $newjar + 1;
if ($newjar == 8) $newjar = 1;
	if ($op == ""){
		// The lab's page only shows it: the jars are stirred and the mix emptied by the first bottle's form.
		secretlab_dodisplay("sl_main".$newjar.".gif", true);
		addnav("Forget it!","forest.php");
		output("`c`n`#You get to mix 3 chemicals into the base chemical to make a potion!`n");
		output("`#Be careful not to make it too strong!  You might not like the`n");
		output("`#results!  Make a good potion and drinking it will make you much`n");
		output("`#stronger!  Make a bad potion and you may just blow yourself up!`n`c");
	}else{
		try {
			resurrection_player_mutation(function () use ($op, $newjar) {
				global $session;
				set_module_pref('oldjar',$newjar);
				if (httpget('start')) {
					//yes this may change as other players enter while someone else is playing
					//that is inconsequetial and actually works to our advantage as potions
					//shoud be very unpredictable.
					$low = e_rand(1,10);
					set_module_setting('jar1',e_rand($low,25));
					$low = e_rand(1,10);
					set_module_setting('jar2',e_rand($low,25));
					$low = e_rand(1,10);
					set_module_setting('jar3',e_rand($low,25));
					$low = e_rand(1,10);
					set_module_setting('jar4',e_rand($low,25));
					$low = e_rand(1,10);
					set_module_setting('jar5',e_rand($low,25));
					$low = e_rand(1,10);
					set_module_setting('jar6',e_rand($low,25));
					//pushing potions up - 1 all the time 2 others once in a while
					$onehigh = e_rand(1,6);
					$onehigh = "jar".$onehigh;
					set_module_setting($onehigh,25);
					if (e_rand(1,10) == 6){
						$twohigh = e_rand(1,6);
						$twohigh = "jar".$twohigh;
						set_module_setting($twohigh,25);
					}
					if (e_rand(1,10) == 6){
						$threehigh = e_rand(1,6);
						$threehigh = "jar".$threehigh;
						set_module_setting($threehigh,25);
					}
					set_module_pref('mix',0);
				}
				$mix = (int)get_module_pref('mix');
				$potionstrength = (int)get_module_setting($op);
				switch (e_rand(1,5)){
					case 1:
						$potionstrength = $potionstrength - 2;
					break;
					case 2:
						$potionstrength = $potionstrength - 1;
					break;
					case 3:
						//no change - fluxing potions a bit here...
					break;
					case 4:
						$potionstrength = $potionstrength + 1;
					break;
					case 5:
						$potionstrength = $potionstrength + 2;
					break;
				}
				set_module_pref('strength',(int)get_module_pref('strength') + $potionstrength);
				if ($mix == 2){
					$strength = (int)get_module_pref('strength');
					set_module_pref('strength',0);
					if ($strength >= 65){
						// 1.1.2 redirected to op=smallexplode or op=explode; that page is shown here.
						secretlab_explode($strength < 70);
					}else{
					secretlab_nonavdisplay("secret_lab_main".$newjar.".gif");
					secretlab_bigtext("`n`b`c`^You swallow the contents of the bottle!`c`b");
					if ($strength < 10){
						if (e_rand(1,2) == 1){
							secretlab_bigtext("`b`c`!Not much happens, you feel a bit sick.`c`b");
						}else{
							secretlab_bigtext("`b`c`!Not much happens, you don't feel well.`c`b");
						}
						addnav("Continue","forest.php");
					}elseif ($strength < 15){
						if (e_rand(1,2) == 1){
							secretlab_bigtext("`n`b`c`!You feel drained.`c`b");
							if ($session['user']['turns'] > 0) $session['user']['turns'] -= 1;
						}else{
							secretlab_bigtext("`n`b`c`!You feel Very Low.`c`b");
							$session['user']['spirits'] = -2;
						}
						addnav("Continue","forest.php");
					}elseif ($strength < 20){
						$remcharm = e_rand(3,6);
						secretlab_bigtext("`n`b`c`!You've been disfigured!`c`b");
						$session['user']['charm'] = max(0, (int)$session['user']['charm'] - $remcharm);
						addnav("Continue","forest.php");
					}elseif ($strength < 25){
						secretlab_bigtext("`n`b`c`!You feel exhausted.`c`b");
						if ($session['user']['turns'] > 2){
							$session['user']['turns'] -= 3;
						}elseif ($session['user']['turns'] > 1){
							$session['user']['turns'] -= 2;
						}elseif ($session['user']['turns'] > 0){
							$session['user']['turns'] -= 1;
						}
						addnav("Continue","forest.php");
					}elseif ($strength < 30){
						$addcharm = e_rand(4,9);
						secretlab_bigtext("`n`b`c`!You feel a bit better looking.`c`b");
						$session['user']['charm'] += $addcharm;
						addnav("Continue","forest.php");
					}elseif ($strength < 35){
						$addturn = e_rand(1,2);
						secretlab_bigtext("`n`b`c`!You feel energized`c`b");
						$session['user']['turns'] += $addturn;
						addnav("Continue","forest.php");
					}elseif ($strength < 40){
						if (e_rand(1,2) == 1){
							secretlab_bigtext("`n`b`c`!You feel a bit stronger.`c`b");
							apply_buff('secretlabstrong1',array("name"=>"`4Chemical Stregth","rounds"=>100,"wearoff"=>"`4Your chemical strength fades.","atkmod"=>1.25,"activate"=>"offense"));
						}else{
							secretlab_bigtext("`n`b`c`!You feel a bit quicker.`c`b");
							apply_buff('secretlabquick1',array("name"=>"`4Chemical Defence","rounds"=>100,"wearoff"=>"`4Your chemical defence fades.","defmod"=>1.25,"activate"=>"defense"));
						}
						addnav("Continue","forest.php");
					}elseif ($strength < 45){
						$addturn = e_rand(2,4);
						secretlab_bigtext("`n`b`c`!You feel invigorated.`c`b");
						$session['user']['turns'] += $addturn;
						addnav("Continue","forest.php");
					}elseif ($strength < 50){
						if (e_rand(1,2) == 1){
							secretlab_bigtext("`n`b`c`!You feel alot stronger!`c`b");
							apply_buff('secretlabstrong2',array("name"=>"`4Chemical Stregth","rounds"=>150,"wearoff"=>"`4Your chemical strength fades.","atkmod"=>1.33,"activate"=>"offense"));
						}else{
							secretlab_bigtext("`n`b`c`!You feel alot quicker!`c`b");
							apply_buff('secretlabquick2',array("name"=>"`4Chemical Defence","rounds"=>150,"wearoff"=>"`4Your chemical defence fades.","defmod"=>1.33,"activate"=>"defense"));
						}
						addnav("Continue","forest.php");
					}elseif ($strength < 55){
						if (e_rand(1,2) == 1){
							secretlab_bigtext("`n`b`c`!You gain a Maxhitpoint!`c`b");
							$session['user']['maxhitpoints'] += 1;
						}else{
							secretlab_bigtext("`n`b`c`!You gain 50 hitpoints!`c`b");
							$session['user']['hitpoints'] += 50;
						}
						addnav("Continue","forest.php");
					}elseif ($strength < 60){
						if (e_rand(1,2) == 1){
							secretlab_bigtext("`n`b`c`!You feel invincible!`c`b");
							apply_buff('secretlabstrong3',array("name"=>"`4Chemical Stregth","rounds"=>200,"wearoff"=>"`4Your chemical strength fades.","atkmod"=>1.5,"activate"=>"offense"));
						}else{
							secretlab_bigtext("`n`b`c`!You feel invincible!`c`b");
							apply_buff('secretlabquick3',array("name"=>"`4Chemical Defence","rounds"=>200,"wearoff"=>"`4Your chemical defence fades.","defmod"=>1.5,"activate"=>"defense"));
						}
						addnav("Continue","forest.php");
					}else{
						secretlab_bigtext("`n`b`c`!You don't feel so good!`c`b");
						$session['user']['hitpoints'] = (int)round($session['user']['hitpoints'] * 0.75);
						addnav("Continue","forest.php");
					}
					}
				}else{
					set_module_setting($op,e_rand(1,5));
					set_module_pref('mix',$mix + 1);
					secretlab_dodisplay("secret_lab_main".$newjar.".gif");
					if ($potionstrength < 5){
						secretlab_bigtext("`c`!Not much of a reaction.`c");
					}elseif ($potionstrength < 8){
						secretlab_bigtext("`c`@Hmmm... a little something happened.`c");
					}elseif ($potionstrength < 10){
						secretlab_bigtext("`c`@Hmmm... that's interesting.`c");
					}elseif ($potionstrength < 13){
						secretlab_bigtext("`c`@Interesting, very interesting.`c");
					}elseif ($potionstrength < 15){
						secretlab_bigtext("`c`#Oh... that was Cool.`c");
					}elseif ($potionstrength < 18){
						secretlab_bigtext("`c`@Nice!`c");
					}elseif ($potionstrength < 20){
						secretlab_bigtext("`c`4Major reaction.`c");
					}else{
						secretlab_bigtext("`c`%Now that was scary, better be careful!`c");
					}
					return;
				}
				set_module_pref('mix',$mix + 1);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, 'No chemical was added. Nothing was changed.', 'Secret Laboratory',
				'No chemical was added. Nothing was changed.', array('Return to the laboratory', $labpage));
		}
	}
page_footer();

