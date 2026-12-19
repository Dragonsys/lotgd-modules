<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function guido_getmoduleinfo(){
	$info = array(
		"name"=>"Guido the Goblin",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"General",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/guido/guido.zip",
	);
	return $info;
}

function guido_install(){
	module_addhook("header-dragon");
	module_addhook("scene");
	return true;
}

function guido_uninstall(){
	return true;
}

/** How much the signed-in player owes the bank (0 when the balance is not negative). */
function guido_debt(){
	global $session;
	return max(0, -(int)($session['user']['goldinbank'] ?? 0));
}

function guido_dohook($hookname,$args){
	global $session;

	switch ($hookname){
		case "scene":
			// Guido's page has a banner of its own; no other page does.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'guido') {
				$args['file'] = 'assets/guido/scene.webp';
				$args['alt'] = translate_inline("Guido the Goblin");
			}
			break;
		case "header-dragon":
			if (empty($session['loggedin'])) break;
			// The way into the lair: the page that offers the fight and the form that starts it. A fight that is already
			// going is left alone.
			$op = (string)httpget('op');
			if ($op !== "" && $op !== "begin") break;
			$hook = modulehook("guido_block",array('break'=>0));
			if (!empty($hook['break'])) break;
			if (guido_debt() > 0){
				redirect("runmodule.php?module=guido&op=payup", "Guido bars the dragon's lair");
			}
			break;
		}
	return $args;
}

function guido_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/service_authority.php");
	$op = (string)httpget('op');
	$title = "Guido the Goblin";
	if (empty($session['loggedin']) || empty($session['user']['alive'])) {
		resurrection_refuse_page(403, "Guido has no business with you.", $title, "Guido has no business with you. Nothing was changed.");
	}
	if ($op === "wereoff") {
		if (!resurrection_service_posted()) {
			resurrection_refuse_page(400, "Use the button on Guido's page.", $title, "Use the button on Guido's page. Nothing was changed.", array("Return to Guido", "runmodule.php?module=guido&op=payup"));
		}
		try {
			resurrection_service_fields();
			resurrection_consume_action("guido-payoff", guido_context());
			$paid = resurrection_player_mutation(function () {
				global $session;
				$debt = guido_debt();
				if ($debt <= 0 || (int)$session['user']['gold'] < $debt) throw new DomainException("Nothing to pay.");
				$session['user']['gold'] = (int)$session['user']['gold'] - $debt;
				$session['user']['goldinbank'] = 0;
				debuglog("paid a bank debt of $debt gold to Guido the goblin", false, false, "guido", $debt);
				return $debt;
			});
		} catch (InvalidArgumentException $error) {
			resurrection_refuse_page(400, "Invalid request.", $title, "That did not work. Nothing was changed.", array("Return to Guido", "runmodule.php?module=guido&op=payup"));
		} catch (DomainException $error) {
			resurrection_refuse_page(409, "Your debt or your gold changed.", $title, "Your debt or your gold changed. Nothing was changed.", array("Return to Guido", "runmodule.php?module=guido&op=payup"));
		} catch (Throwable $error) {
			\Resurrection\Http\FailureLog::record($error);
			resurrection_refuse_page(500, "Nothing was changed.", $title, "That did not work. Nothing was changed.", array("Return to Guido", "runmodule.php?module=guido&op=payup"));
		}
		page_header($title);
		output("`3Guido smiles a wicked smile and takes the money from your hand, then makes a quick note in a ledger.");
		output("\"`6Well, now that that is all settled, I have more debts to be collectin' from many others \"mighty\" warriors.");
		output("May our paths never cross again.`3\"`n`n");
		output("Guido disappears in a puff of smoke and once it has cleared, you see yourself outside of the `@Green Dragon`3's lair.");
		addnav("Fight the Dragon!","dragon.php");
		page_footer();
	}
	page_header($title);
	$debt = guido_debt();
	if ($debt <= 0) {
		output("`3The lair of the `@Green Dragon`3 lies ahead, and no collector bars the way. Guido has no claim on you.`n");
		addnav("Fight the Dragon!","dragon.php");
		villagenav();
		page_footer();
	}
	output("`3Ye find yourself inside a dark room, with a single light softly strobing overhead.");
	output("From the shadows, a stout goblin strides, wearing a dragon scale jacket with an emblem upon the sleeve.");
	output("Upon further inspection, you see it reads, \"`^DoF Collections Agency.`3\"`n`n");
	output("\"`6So, it would appear that yeh have some sort of debt that needs collectin'.");
	output("The banker over at them thar financial institution sent me over to collect the debt of `^%s gold`6 before you head off to meet yon merry doom.`3\"",$debt);
	output("The goblin pulls out a small billy club, \"`6Meh name is Guido, and I can be one 'ell of a nuisance to ye're kneecaps.`3\"`n`n");
	if ((int)$session['user']['gold'] >= $debt){
		output("`3Guido notices a small coin purse at your hip.");
		output("Having the inate ability to smell gold, he can tell you have enough to pay the bank back.");
		output("\"`6I tell yeh wot, you 'and over that gold and I let you off.`3\"`n`n");
		resurrection_service_form("runmodule.php?module=guido&op=wereoff", "guido-payoff", guido_context(), "Pay off Debts");
	}else{
		output("`3Seeing as how you have no gold on you, you try hard to explain your situation to Guido.");
		output("\"`6I don't care 'ow many kids you got, I need that money.");
		output("I will bar you from fighting the `@Dragon `6until I get me money.`3\"");
	}
	villagenav();
	page_footer();
}

/** The pay-off form is bound to the player, the debt and the gold it showed. */
function guido_context(){
	global $session;
	return resurrection_service_context("guido-payoff", "debt", array(guido_debt()));
}
