<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("lib/http.php");
require_once("lib/villagenav.php");

function restoresoul_getmoduleinfo(){
    $info = array(
        "name"=>"Restore Soul from Graveyard",
        "version"=>"2.1.0",
        "author"=>"SexyCook<br>Converted by Eric Baugh",
        "category"=>"Shades",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/restoresoul/restoresoul.zip",
        );
    return $info;

}

function restoresoul_install(){
  	module_addhook("footer-graveyard");
  	module_addhook("scene");
    return true;
    }

function restoresoul_uninstall(){
    return true;
    }

/** The most soul points the player can hold, and what restoring them costs in favor. */
function restoresoul_price(){
	global $session;
	$max = (int)$session['user']['level'] * 5 + 50;
	$favortoheal = (int)round(10 * ($max-(int)$session['user']['soulpoints'])/$max);
	return array($max, $favortoheal);
}

function restoresoul_dohook($hookname,$args){
	if ($hookname === "scene") {
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'restoresoul') {
			$args['file'] = 'assets/restoresoul/scene.webp';
			$args['alt'] = translate_inline("Graveyard: Restore Soul from Graveyard");
		}
		return $args;
	}
		global $session;
		list($max, $favortoheal) = restoresoul_price();

		// The link is on the graveyard's own page: not in the middle of a torment or an event, and not on the Mausoleum's pages.
		$op = (string)httpget("op");

  	if($op == "" && empty($session['user']['alive']) && $session['user']['badguy'] === "" && $session['user']['specialinc'] === "" && $favortoheal>0){
	     switch($hookname){
		      case "footer-graveyard":
			       addnav("Ramius");
        		 addnav(array("Restore Your Soul (%s favor)", $favortoheal),"runmodule.php?module=restoresoul&op=restore");
  		    break;
  	   }
  	}
	return $args;
}

/** The state the restore form is bound to: the player, the favor, the soul points and the level. */
function restoresoul_context(){
	global $session;
	return (int)$session['user']['acctid'].":restore:".(int)$session['user']['deathpower'].":".(int)$session['user']['soulpoints'].":".(int)$session['user']['level'];
}

function restoresoul_run(){
    global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	list($max, $favortoheal) = restoresoul_price();
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$url = "runmodule.php?module=restoresoul&op=restore";
	$way = array("Return to the Graveyard","graveyard.php");

	// Only the dead restore their souls.
	if (!empty($session['user']['alive'])){
		page_header("The Graveyard");
		output("`\$Ramius`) pays no attention to the living.");
		villagenav();
		page_footer();
	}

    switch (httpget("op")) {
        case "restore":
			$outcome = "";
			if ($post){
				$refusal = "Your soul was not restored. Nothing was changed.";
				// The soul points come back at the new day, so a form from before the rollover is not honoured after it.
				if (resurrection_day_rolled_over()){
					resurrection_require_post();
					resurrection_refuse_page(409, $refusal, "The Graveyard", $refusal, $way);
				}
				resurrection_consume_action("restoresoul-restore", restoresoul_context());
				try {
					$outcome = resurrection_player_mutation(function () {
						global $session;
						// The checks the page made, made again now.
						if (!empty($session['user']['alive'])) throw new DomainException('Not dead.');
						list($max, $favortoheal) = restoresoul_price();
						if ((int)$session['user']['soulpoints'] >= $max) return "full";
						if ((int)$session['user']['deathpower'] < $favortoheal) return "cursed";
						$session['user']['deathpower'] = (int)$session['user']['deathpower'] - $favortoheal;
						$session['user']['soulpoints'] = $max;
						return "granted";
					});
				} catch (DomainException $error) {
					resurrection_refuse_page(409, $refusal, "The Graveyard", $refusal, $way);
				}
			}elseif ((int)$session['user']['soulpoints'] >= $max){
				$outcome = "full";
			}elseif ((int)$session['user']['deathpower'] < $favortoheal){
				$outcome = "cursed";
			}else{
				$outcome = "ask";
			}
			page_header("The Graveyard");

        	output("`)`b`cThe Graveyard`c`b");
			if ($outcome == "granted"){
        	   output("`\$Ramius`) calls you weak for needing restoration, but as you have enough favor with him, he grants your request at the cost of `4%s`) favor.", $favortoheal);
			}elseif ($outcome == "ask"){
				resurrection_checkday_on_rollover();
				output("`\$Ramius`) looks you over and names the price of your soul: `4%s`) favor.`n`n", $favortoheal);
				rawoutput(resurrection_content_form($url, "restoresoul-restore", restoresoul_context())
					. "<button class='" . resurrection_button_class(true) . "'>"
					. htmlspecialchars(sprintf(translate_inline("Restore Your Soul (%s favor)"), $favortoheal), ENT_QUOTES, 'UTF-8') . "</button></form>");
			}elseif ($outcome == "cursed"){
        	      output("`\$Ramius`) curses you and throws you from the Mausoleum, you must gain more favor with him before he will grant restoration.");
        	}else{
        	   output("`\$Ramius`) sighs and mumbles something about, \"`7just 'cause they're dead, does that mean they don't have to think?`)\"`n`n");
        	   output("Perhaps you'd like to actually `ineed`i restoration before you ask for it.");
        	}

          addnav("Places");
          addnav("G?Return to the Graveyard","graveyard.php");
          addnav("W?List Warriors","list.php");
          addnav("S?Return to the Shades","shades.php");
          addnav("M?Enter the Mausoleum","graveyard.php?op=enter");

		      page_footer();
		break;
		default:
			page_header("The Graveyard");
			output("`\$Ramius`) looks at you and says nothing.");
			addnav("G?Return to the Graveyard","graveyard.php");
			addnav("S?Return to the Shades","shades.php");
			page_footer();
    }
}
