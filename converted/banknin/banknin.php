<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function banknin_getmoduleinfo(){
	$info = array(
			"name"=>"Bank Ninja",
			"version"=>"2.1.0",
			"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
			"category"=>"Forest",
			"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/banknin/banknin.zip",
			"settings"=>array(
				"uses"=>"How often can somebody use this per day?|99",
				"name"=>"Name of the bank courier,|Berta",
				"fee"=>"Fee in percent|5",
			),
			"prefs"=>array(
				"used"=>"How often used today?",
			),
		);
	return $info;
}

function banknin_install(){
	module_addhook("forest");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function banknin_uninstall(){
	return true;
}

/** What a deposit of the gold on hand would bring now: array(deposit, fee, uses left). */
function banknin_terms(){
	global $session;
	$uses = (int)get_module_setting("uses","banknin");
	$used = (int)get_module_pref("used","banknin");
	$fee_percent = (int)get_module_setting("fee","banknin");

	$deposit = max((int)$session['user']['gold'],0);
	$fee = (int)floor($deposit * $fee_percent / 100);

	$deposit-=$fee;
	return array($deposit, $fee, $uses-$used);
}

/** Binds the deposit form to the player and to the amount it showed. */
function banknin_context($deposit, $fee){
	global $session;
	return (string)$session['user']['acctid'] . ':deposit:' . (int)$deposit . ':' . (int)$fee;
}

function banknin_dohook($hookname,$args){
	global $session;
	//if ($session['user']['acctid']!=7) return $args;
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'banknin') {
				$args['file'] = 'assets/banknin/scene.webp';
				$args['alt'] = translate_inline("Forest: Bank Ninja");
			}
			break;
		case "newday":
			set_module_pref("used",0);
		break;
		case "forest":
			list($deposit, $fee, $left) = banknin_terms();
			addnav("Banking");
			if($deposit<=0){
				addnav(array("Deposit %s gold (Not enough money)",$deposit),"");
			} elseif ($left < 1) {
				addnav(array("Deposit %s gold (No service left)",$deposit),"");
			} else {
				// The deposit is a form: 1.1.2's link deposited on a GET of the forest.
				require_once("lib/content_editor.php");
				$label = sprintf_translate("Deposit %s gold (Fee %s gold, %s uses left)",$deposit,$fee,$left);
				rawoutput("<br>" . resurrection_content_form("runmodule.php?module=banknin&op=deposit", "banknin", banknin_context($deposit, $fee))
					. "<button class='" . resurrection_button_class() . "'>"
					. htmlspecialchars(full_sanitize($label), ENT_QUOTES, 'UTF-8') . "</button></form>");
			}
		break;
	}
	return $args;
}

function banknin_run(){
	global $session;
	page_header("The Forest");
	$plain = "You did not deposit any gold. Nothing was changed.";
	$way = $session['user']['alive'] ? array("Back to the Forest","forest.php") : null;
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || httpget("op") !== "deposit") {
		// The deposit is offered as a form in the forest; a GET changes nothing.
		output("`7There is nobody here to take your gold to the bank.");
		addnav("Back to the Forest","forest.php");
		page_footer();
	}
	list($deposit, $fee, $left) = banknin_terms();
	require_once("lib/player_mutation.php");
	resurrection_consume_action("banknin", banknin_context($deposit, $fee));
	try {
		resurrection_player_mutation(function () {
			global $session;
			list($deposit, $fee, $left) = banknin_terms();
			if (!$session['user']['alive'] || $deposit <= 0 || $left < 1) throw new DomainException();
			$name = get_module_setting("name","banknin");
			output("`x%s`\$ takes your %s gold pieces and vanishes to the bank. The fee was %s gold pieces.`n`n",$name,$deposit,$fee);
			$session['user']['goldinbank']+=$deposit;
			$session['user']['gold']=0;
			debuglog(sprintf("Autodeposit of %s gold",$deposit));
			increment_module_pref("used",1,"banknin");
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "The Forest", $plain, $way);
	}
	addnav("Back to the Forest","forest.php");
	page_footer();
}
