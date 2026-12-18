<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function backdoor_getmoduleinfo(){
	$info = array(
	"name"=>"Inn Backdoor",
	"author"=>"`2Robert`0<br>Converted by Eric Baugh",
	"version"=>"2.1.0",
	"category"=>"Inn",
	"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/backdoor/backdoor.zip",
	"settings"=>array(
		"the Inn Backdoor Settings,title",
		"male"=>"Name of male seen kissing?,string,50|Seth",
		"female"=>"Name of female seen kissing?,string,50|Violet",
		"barkeep"=>"Name of the Bartender in Inn?,string,50|Cedrik"
		)
	);
	return $info;
}

function backdoor_install(){
	module_addhook("inn");
	module_addhook("scene");
	return true;
}

function backdoor_uninstall(){
	return true;
}

function backdoor_dohook($hookname, $args){
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'backdoor') {
			$args['file'] = 'assets/backdoor/scene.webp';
			$args['alt'] = translate_inline("Inn: Inn Backdoor");
		}
		break;
	case "inn":
	addnav("Things to do");
	addnav("O? Open the Backdoor","runmodule.php?module=backdoor");
	break;
	}
	return $args;
}

function backdoor_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$iname = getsetting("innname", LOCATION_INN);
	$male = get_module_setting("male", "backdoor");
	$female = get_module_setting("female", "backdoor");
	$barkeep = get_module_setting("barkeep", "backdoor");
	$url = "runmodule.php?module=backdoor&op=open";
	$context = (string)$session['user']['acctid'] . ":backdoor";
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	// 1.1.2 rolled the scene on the GET of the link, and gold, charm and a forest fight changed with it. The link now
	// opens the door's page; the roll is a POST with a one-use token.
	$roll = 0; $bitten = false;
	if ($op == "open" && $post) {
		resurrection_consume_action("backdoor", $context);
		try {
			list($roll, $bitten) = resurrection_player_mutation(function () {
				global $session;
				$roll = e_rand(1,15);
				$bitten = false;
				switch($roll){
				case 7: case 8:
					$session['user']['charm'] = max(0, (int)$session['user']['charm'] - 1);
					break;
				case 10:
					$session['user']['gold'] = (int)$session['user']['gold'] + 1;
					debuglog(" found 1 gold coin opening the Inn backdoor ");
					break;
				case 15:
					if ((int)$session['user']['turns'] >= 1) {
						$session['user']['turns'] = (int)$session['user']['turns'] - 1;
						$bitten = true;
					}
					break;
				}
				return array($roll, $bitten);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, "You did not open the back door. Nothing was changed.", $iname, "You did not open the back door. Nothing was changed.", array("Return to the Inn", "inn.php"));
		}
	}
	page_header($iname);
	addnav("I?Return to the Inn","inn.php");
	if ($roll == 0) {
		output("`n`n`&You stand in front of the inn's back door.`n`n");
		rawoutput(resurrection_content_form($url, "backdoor", $context)
			. "<button class='" . resurrection_button_class(true) . "'>"
			. htmlspecialchars(translate_inline("Open the back door"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		page_footer();
	}

	output("`n`n`& You open the back door, `n`n step outside and discover ");
	switch($roll){
		case 1: output(" a cat being chased by a dog."); break;
		case 2: output(" that the back alley smells funny."); break;
		case 3: output(" the weather may change soon."); break;
		case 4: output(" some empty Ale kegs."); break;
		case 5: output(" it was warmer inside than it is outside."); break;
		case 6: output(" %s and %s kissing.",$female,$male); break;
		case 7: output(" you just stepped in poo. You feel less charming."); break;
		case 8: output(" a bird has just poo'd on you. You feel less charming."); break;
		case 9: output(" nothing here but garbage cans."); break;
		case 10:
		output(" a gold coin on the ground, Lucky You!");
		break;
		case 11: output(" %s is yelling for you to close the bloody door! ",$barkeep); break;
		case 12: output(" %s is sitting on a Keg and drinking an ale. ",$male); break;
		case 13: output(" %s is sitting on a Keg and waves hello to you. ",$female); break;
		case 14: output(" a mouse running away. "); break;
		case 15: output(" you startled a fat rat who bites your ankle. ");
		if ($bitten) {
			output("`n You lose time for 1 forest fight while you recover. ");
		}else{
			output("`n Ouch, that must have hurt! ");
		}
		break;
	}
	page_footer();
}

