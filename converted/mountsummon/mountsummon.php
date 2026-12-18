<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
1.0 lets you switch your mount_buff on-off - it is deliberate that you need to be wounded to summon/unsommon....
*/

function mountsummon_getmoduleinfo()
{
	$info = array
		(
		"name"=>"Mount Summoning",
		"version"=>"2.1.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"description"=>"This module grants the user the power to switch his mount buff on/off at the healer",
		"category"=>"Forest",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mountsummon/mountsummon.zip",
		);
	return $info;
}

function mountsummon_install(){
	module_addhook("potion");
	module_addhook("scene");
	return true;
}

function mountsummon_uninstall(){
	return true;
}

function mountsummon_dohook($hookname,$args){
	global $session;
	switch ($hookname)
	{
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'mountsummon') {
			$args['file'] = 'assets/mountsummon/scene.webp';
			$args['alt'] = translate_inline("Healer: Mount Summoning");
		}
		break;
	case "potion":
		output("`n`n`3You can also let me summon or unsummon your mount for you... this is a free service.");
		if (has_buff('mount')) {
			require_once("lib/content_editor.php");
			if (!empty($session['bufflist']['mount']['suspended'])) {
				$sw=1;
				$action=translate_inline("Summon");
			} else {
				$sw=0;
				$action=translate_inline("Unsummon");
			}
			$label = sprintf_translate("%s your mount",$action);
			$url = "runmodule.php?module=mountsummon&op=$sw";
			rawoutput("<br>" . resurrection_content_form($url, "mountsummon", mountsummon_context($sw))
				. "<button class='" . resurrection_button_class() . "'>"
				. htmlspecialchars(full_sanitize($label), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}
		break;
	}
	return $args;
}

/** Binds the form to the player and to the switch it offers. */
function mountsummon_context($sw){
	global $session;
	return (string)$session['user']['acctid'] . ':mount:' . (int)$sw;
}

function mountsummon_run()
{
	global $session;
	page_header("Healer's Hut");	
	addnav("Back to the Healer","healer.php");
	output("`#`b`cHealer's Hut`c`b`n");
	require_once("lib/battle-skills.php");
	require_once("lib/player_mutation.php");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		// The switch is offered as a form on the healer's page; a GET changes nothing.
		output("`3The small bizzare creature points you back to its potions.");
		page_footer();
	}
	$plain = "Your mount was not changed. Nothing was changed.";
	try {
		$op = \Resurrection\Http\Input::choice($_GET, 'op', array('0','1'), '');
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, $plain, "Healer's Hut", $plain, array("Back to the Healer","healer.php"));
	}
	resurrection_consume_action("mountsummon", mountsummon_context($op));
	try {
		resurrection_player_mutation(function () use ($op) {
			global $session;
			if (!has_buff('mount')) throw new DomainException();
			// A mount buff straight from the stables has no `suspended` key until it is first suspended; the game's suspend_buff_by_name() reads it.
			if (!array_key_exists('suspended', $session['bufflist']['mount'])) $session['bufflist']['mount']['suspended'] = 0;
			$suspended = !empty($session['bufflist']['mount']['suspended']);
			switch ($op) {
			case '1':
				if (!$suspended) throw new DomainException();
				output("`3The small bizzare creature intonates some strange syllables... and you see that at your side your beloved companion appears...");
				output_notl("`n`n");
				unsuspend_buff_by_name('mount','`3You feel full of new inspiration along with your mount.');
				break;
			case '0':
				if ($suspended) throw new DomainException();
				output("`3The small bizzare creature intonates some strange syllables... and you see your beloved companion disappearing...");
				output_notl("`n`n");
				suspend_buff_by_name('mount','`3You will certainly miss your fellow comrade...');
				break;
			}
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Healer's Hut", $plain, array("Back to the Healer","healer.php"));
	}
	page_footer();
}
