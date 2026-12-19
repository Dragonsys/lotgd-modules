<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function confirmrs_getmoduleinfo()
{
    $info = array
    (
        "name" 			=> "Confirm Race and Specialty",
        "version" 		=> "2.0.1",
        "author"		=> "RPGSL<br>Converted by Eric Baugh",
        "category" 		=> "RPGSL",
        "download" 		=> "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/confirmrs/confirmrs.zip",
        "vertxtloc" 	=> "http://www.rpdragon.com/",
        "description"	=> "Allows characters to change their minds when choosing race and specialty.",
        "settings" 		=> array
        (
            "Confirm Race and Specialty, title",
			"ra" 			=> "Allow characters to take back the race they chose on their first new day?,bool|1",
			"sp" 			=> "Allow characters to take back the specialty they chose on their first new day?,bool|1",
        ),
		"prefs"			=> array
		(
			"Confirm RS User Preferences,title",
			"timesr"			=> "Times they took back their race this DK?,int|0",
			"timess"			=> "Times they took back their specialty this DK?,int|0",
			"pending"			=> "Choice that can still be taken back (race or spec),viewonly",
		),
	);
    return $info;
}

function confirmrs_install()
{
	module_addhook("dragonkill");
	module_addhook("newday");
    return true;
}

function confirmrs_uninstall()
{
	return true;
}

/** The context a take-back form is bound to: the player, which choice, what it chose and how many times it was taken back. */
function confirmrs_context($which)
{
	global $session;
	$value = $which === "race" ? (string)$session['user']['race'] : (string)$session['user']['specialty'];
	$times = (int)get_module_pref($which === "race" ? 'timesr' : 'timess', "confirmrs");
	return (int)$session['user']['acctid'] . ":confirmrs-" . $which . ":" . $value . ":" . $times;
}

/** Print the "I don't want this ..." button (a POST form with the game's tokens). */
function confirmrs_button($which)
{
	global $session;
	require_once("lib/content_editor.php");
	$op = $which === "race" ? "rmis" : "smis";
	$label = $which === "race" ? translate_inline("I don't want this race!") : translate_inline("I don't want this specialty!");
	rawoutput(resurrection_content_form("runmodule.php?module=confirmrs&op=" . $op, "confirmrs-" . $which, confirmrs_context($which))
		. "<button type='submit' class='" . resurrection_button_class() . "'>" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</button></form>");
}

function confirmrs_dohook($hookname, $args)
{
    global $session;
    switch($hookname)
    {
		case "newday":
			// This game tells a race or specialty module only about its own choice, so the take-back buttons are on the page of
			// the first new day of a life (a new character or a character after a dragon kill), where both choices are made.
			set_module_pref('pending', "", "confirmrs");
			if ((int)$session['user']['age'] <= 1 && (string)$session['user']['race'] !== "" && (string)$session['user']['race'] !== RACE_UNKNOWN) {
				$offer = array();
				if (get_module_setting('ra', "confirmrs") && (int)get_module_pref('timesr', "confirmrs") < 1) $offer[] = "race";
				if ((string)$session['user']['specialty'] !== "" && get_module_setting('sp', "confirmrs") && (int)get_module_pref('timess', "confirmrs") < 1) $offer[] = "spec";
				set_module_pref('pending', implode(",", $offer), "confirmrs");
				foreach ($offer as $which) {
					output_notl("`n");
					confirmrs_button($which);
					output_notl("`n");
				}
			}
			break;
		case "dragonkill":
			// The allowances are per dragon kill (the original only lowered each by one).
			set_module_pref('timesr', 0, "confirmrs");
			set_module_pref('timess', 0, "confirmrs");
			set_module_pref('pending', "", "confirmrs");
			break;
    }
	return $args;
}

function confirmrs_run()
{
	global $session;
	require_once("lib/service_authority.php");
	$op = (string)httpget("op");
	$title = "I made a mistake...";
	if (empty($session['loggedin'])) {
		resurrection_refuse_page(403, "Sign in first.", $title, "Sign in first. Nothing was changed.");
	}
	$which = $op === "rmis" ? "race" : ($op === "smis" ? "spec" : "");
	if ($which === "" || !resurrection_service_posted()) {
		// The buttons are on the race and specialty pages; a link cannot change anything.
		resurrection_refuse_page(400, "Use the button on the page where you chose.", $title, "Use the button on the page where you made your choice. Nothing was changed.");
	}
	$context = confirmrs_context($which);
	$gone = null;
	try {
		resurrection_service_fields();
		resurrection_consume_action("confirmrs-" . $which, $context);
		resurrection_player_mutation(function () use ($which, $context) {
			global $session;
			if ($context !== confirmrs_context($which)) throw new DomainException("Choice changed.");
			if (!in_array($which, explode(",", (string)get_module_pref("pending", "confirmrs")), true)) throw new DomainException("Nothing to take back.");
			if (empty($session['user']['alive'])) throw new DomainException("Not alive.");
			if ($which === "race") {
				if (!get_module_setting('ra', "confirmrs") || (int)get_module_pref('timesr', "confirmrs") >= 1) throw new DomainException("Not allowed.");
				if ((string)$session["user"]["race"] === "" || (string)$session["user"]["race"] === RACE_UNKNOWN) throw new DomainException("Too late.");
				if ($session['user']['race'] == "Arachnus") {
					$session['user']['charm'] = (int)$session['user']['charm'] * 2;
				}
				$session['user']['race'] = RACE_UNKNOWN;
				set_module_pref('timesr', (int)get_module_pref('timesr', "confirmrs") + 1, "confirmrs");
			} else {
				if (!get_module_setting('sp', "confirmrs") || (int)get_module_pref('timess', "confirmrs") >= 1) throw new DomainException("Not allowed.");
				if ((string)$session['user']['specialty'] === "") throw new DomainException("Too late.");
				$session['user']['specialty'] = "";
				set_module_pref('timess', (int)get_module_pref('timess', "confirmrs") + 1, "confirmrs");
			}
			set_module_pref("pending", implode(",", array_diff(explode(",", (string)get_module_pref("pending", "confirmrs")), array($which))), "confirmrs");
		});
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, "Invalid request.", $title, "That did not work. Nothing was changed.", array("Back to the new day", "newday.php"));
	} catch (DomainException $error) {
		resurrection_refuse_page(409, "Your choice can no longer be taken back.", $title, "Your choice can no longer be taken back. Nothing was changed.", array("Back to the new day", "newday.php"));
	} catch (Throwable $error) {
		\Resurrection\Http\FailureLog::record($error);
		resurrection_refuse_page(500, "Nothing was changed.", $title, "That did not work. Nothing was changed.", array("Back to the new day", "newday.php"));
	}
	redirect("newday.php");
}
