<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
1.0:
All the main functions of this module are taken from Alternative Resurrection written by Maeher.
I have modified following functions:
Made the block function for "normal" resurrections settable.
The Player can now choose a "Other Way Resurrection".
When get ressurected, added a forest and a pvp block at the village nav, settable at the grotto.
Turns will be 0 if setted and the player can't get some anymore.
All additional turns from any special will be resetted to 0 if player went into a city.
Thanks to Maeher for his great work and the support.
*/
require_once("lib/http.php");
require_once("lib/villagenav.php");

function otherwayresurrect_getmoduleinfo(){
	$info = array(
	"name"=>"Other Way Resurrection",
	"version"=>"2.1.0",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/otherwayresurrect/otherwayresurrect.zip",
	"author"=>"Seekey - based on Alternative Resurrection by Maeher<br>Converted by Eric Baugh",
	"category"=>"Shades",
	"description"=>"Other Way Resurrection includes some Settings. Admin can choose to block normal Resurrection, block the forest an pvp nav and players loose all turns.",
	"settings"=>array(
		"Other Way Resurrection - Settings,title",
		"hppercentage"=>"Percentage of hitpoints restored upon resurrection,range,1,100,1|1",
		"turnsblock"=>"Should the ressurected player loose all turns?,bool|1",
		"turnsremaining"=>"How much turns should a player have if setting above says no?,int|5",
		"charmlost"=>"Charm lost upon resurrection (A half rotten body smells bad and is not very attractive),int|3",
		"favorcost"=>"How much favors cost the Alternative Ressurection?,int|10",
		"blockfor"=>"Should Forest blocked when User is ressurected?,bool|1",
		"blockpvp"=>"Should pvp be blocked when User is ressurected?,bool|1",
		"blockressurect"=>"Should the normal Ressurection be blocked?,bool|0",
	  ),
        "prefs"=>array(
            "Alternative Ressurection - User Preferences,title",
			"altressurected"=>"Get the user a alternative Ressurection today?,bool|0",
        )
    );
    return $info;
}

function otherwayresurrect_install(){
	// 1.1.2 put the offer (and the block of the normal resurrection) on the "ramiusfavors" hook. Resurrection never fires
	// it: the offer is on the Mausoleum page ("mausoleum"), and the block is made while the question page is built
	// ("everyheader-loggedin").
	module_addhook("mausoleum");
	module_addhook("everyheader-loggedin");
	module_addhook("village");
	module_addhook ("newday");

	module_addhook("scene");
	return true;
}

function otherwayresurrect_uninstall() {
	return true;
}

/** The favor the other way costs (never below 0). */
function otherwayresurrect_cost(){
	return max(0,(int)get_module_setting("favorcost","otherwayresurrect"));
}

function otherwayresurrect_dohook($hookname,$args) {
	global $session;

	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'otherwayresurrect') {
				$args['file'] = 'assets/otherwayresurrect/scene.webp';
				$args['alt'] = translate_inline("Graveyard: Other Way Resurrection");
			}
			break;
		case "mausoleum":
			if(empty($session['user']['alive']) && (int)$session['user']['deathpower']>=otherwayresurrect_cost()){
				addnav("Ramius Favors");
				addnav(array("O?Other Way (%s favor)", otherwayresurrect_cost()),"runmodule.php?module=otherwayresurrect&op=resurrect");
			}
			break;
		case "everyheader-loggedin":
			// The normal resurrection's link is made on the question page; blocking it before then keeps it from being offered.
			if ((int)get_module_setting("blockressurect","otherwayresurrect")==1 && ($args['script'] ?? '')=="graveyard" && httpget('op')=="question"){
				blocknav("graveyard.php?op=resurrection");
			}
			break;
		case "newday":
			set_module_pref("altressurected",0,"otherwayresurrect");
			break;
		case "village":
			$altressurected = (int)get_module_pref("altressurected","otherwayresurrect");
			if (($altressurected==1)&&((int)get_module_setting("turnsblock","otherwayresurrect")==1)){
				$session['user']['turns']=0;
			}
			if (((int)get_module_setting("blockpvp","otherwayresurrect")==1)&&($altressurected==1)){
				blocknav("pvp.php", true);
			}
			if (((int)get_module_setting("blockfor","otherwayresurrect")==1)&&($altressurected==1)){
				blocknav("forest.php", true);
			}
			break;
			}

return $args;
}

/** The state the form is bound to: the player, the favor, the cost and the day's resurrection. */
function otherwayresurrect_context(){
	global $session;
	return (int)$session['user']['acctid'].":resurrect:".(int)$session['user']['deathpower'].":".otherwayresurrect_cost().":".(int)get_module_pref("altressurected","otherwayresurrect").":".(int)$session['user']['resurrections'];
}

function otherwayresurrect_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("lib/buffs.php");
	$op = httpget('op');
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$deathoverlord = getsetting('deathoverlord','`$Ramius');
	$url = "runmodule.php?module=otherwayresurrect&op=resurrect";
	$way = array("Return to the Mausoleum","graveyard.php?op=enter");

	if (!empty($session['user']['alive'])){
		page_header("The Graveyard");
		output("The living have no need of a resurrection.");
		villagenav();
		page_footer();
	}
	if ($op != "resurrect"){
		page_header("The Graveyard");
		output("`\$%s`0 looks at you and says nothing.", $deathoverlord);
		addnav("Return to the Shades","shades.php");
		page_footer();
	}

	$done = null;
	if ($post){
		$refusal = "You were not resurrected. Nothing was changed.";
		// A new day gives the dead their normal resurrection, so a form from before the rollover is not honoured after it.
		if (resurrection_day_rolled_over()){
			resurrection_require_post();
			resurrection_refuse_page(409, $refusal, "The Graveyard", $refusal, $way);
		}
		resurrection_consume_action("otherwayresurrect-resurrect", otherwayresurrect_context());
		try {
			$done = resurrection_player_mutation(function () {
				global $session;
				$hppercentage = max(1,min(100,(int)get_module_setting("hppercentage","otherwayresurrect")));
				$turnsblock = (int)get_module_setting("turnsblock","otherwayresurrect");
				$turnsremaining = max(0,(int)get_module_setting("turnsremaining","otherwayresurrect"));
				$charmlost = max(0,(int)get_module_setting("charmlost","otherwayresurrect"));
				$favorcost = otherwayresurrect_cost();
				// The conditions the offer was made on, checked again.
				if (!empty($session['user']['alive'])) throw new DomainException('Not dead.');
				if ((int)$session['user']['deathpower'] < $favorcost) throw new DomainException('Not enough favor.');
				$out = array("hp"=>false,"turns"=>"","charm"=>"");
				$session['user']['deathpower'] = (int)$session['user']['deathpower'] - $favorcost;
				$session['user']['resurrections'] = (int)$session['user']['resurrections'] + 1;
				// 1.1.2 never set the player alive again, so the Shades sent them nowhere.
				$session['user']['alive'] = true;
				$session['user']['restorepage'] = "village.php";
				$session['user']['hitpoints'] = max(1,min((int)$session['user']['maxhitpoints'],(int)round((int)$session['user']['maxhitpoints']/100*$hppercentage)));
				$out['hp'] = ($hppercentage<100);
				if($turnsblock){
					$session['user']['turns']=0;
				}elseif($turnsremaining==1){
					$session['user']['turns']=1;
					$out['turns']="one";
				}else{
					$session['user']['turns']=$turnsremaining;
					$out['turns']=$turnsremaining;
				}
				if($charmlost>0){
					if((int)$session['user']['charm']>0){
						$charmbefore = (int)$session['user']['charm'];
						$session['user']['charm'] = max(0,$charmbefore-$charmlost);
						$charmlost = $charmbefore - (int)$session['user']['charm'];
						$out['charm']="lost";
					}else{
						$out['charm']="none";
					}
				}
				// 1.1.2's brace error put the buff, the news and the day's mark inside the charm check, so a cost-free body
				// (charmlost 0) never got them.
				apply_buff('resurrect', array(
					"name"=>"`\$R`4esurrection `\$S`4ide `\$E`4ffects",
					"rounds"=>15,
					"defmod"=>0.6,
					"atkmod"=>0.6,
					"startmsg"=>"`4Your resurrected body hurts, the beginning decay of your flesh hinders your attack. But the smell keeps the beasts away.",
					"schema"=>"module-otherwayresurrect",
					)
				);
				addnews("`&%s`& has been resurrected by %s`&, but is surrounded by a strange aura.",$session['user']['name'],getsetting('deathoverlord','`$Ramius'));
				set_module_pref("altressurected",1,"otherwayresurrect");
				$out['charmlost'] = $charmlost;
				return $out;
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "The Graveyard", $refusal, $way);
		}
	}

	page_header("The Graveyard");
	if ($done !== null){
		output("`\$%s`0 waves his skeletal arms as he begins to command the very fabric of life.`n`n",$deathoverlord);
		output("\"`)Noitcerruser evah llahs ut...`\$\"  The air begins to crackle around you.`n`n");
		output("\"`)Tnavres o htaed eht morf esir.`\$\" Your soul begins to burn with the pain of a thousand frosty fires.`n`n");
		output("\"`)Enim si htaed revo rewop.`\$\" Gradually you begin to become aware that the fires are dimming and are replaced by the blinding pain last known by your body before it fell.`n`n");
		output("\"`)Niaga ut tnarg oge efil ruoy.`\$\" You begin to look around you, and you watch as your muscles knit themselves back together.`n`n");
		output("\"`)Niaga em ot nruter llahs ut wonk oge rof.`\$\" With a gasp, you laboriously again draw your first breath.`n`n`n");
		if($done['hp']){
			output("`QYou are alive again, but you seem to be far from healthy. You should really see a doctor.`n");
		}
		if($done['turns']==="one"){
			output("`QYou realize that you have only `\$one`Q turn left after wandering among the dead.`n");
		}elseif($done['turns']!==""){
			output("`QYou realize that you have `\$%s`Q turns left after wandering among the dead.`n",$done['turns']);
		}
		if($done['charm']!==""){
			output("`QYou can feel the beginning decay of your own flesh. The breath-taking smell makes you choke ");
			if($done['charm']=="lost"){
				output(". You loose`\$ %s `Qcharm.`n",$done['charmlost']);
			}else{
				output(" but even the stinking flesh can't make you less attractive, than you already are.`n");
			}
		}
		addnav("Return to the living","village.php");
	}elseif((int)$session['user']['deathpower']>=otherwayresurrect_cost()){
		resurrection_checkday_on_rollover();
		output("`\$%s`0 looks you over. \"`7There is another way back to the living, and it is cheaper than mine. It costs `^%s favor`7, and your body will not be what it was.`0\"`n`n", $deathoverlord, otherwayresurrect_cost());
		rawoutput(resurrection_content_form($url, "otherwayresurrect-resurrect", otherwayresurrect_context())
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Be resurrected"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		addnav("Return to the Mausoleum","graveyard.php?op=enter");
		addnav("Return to the Shades","shades.php");
	}else{
		output("You do not have enough favor to resurrect.");
		addnav("Return to the shades","shades.php");
	}
	page_footer();
}
