<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }


function halloween_getmoduleinfo(){
	$info = array(
		"name"=>"`qHallo`Qween `~Surprise`0",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Holidays|Halloween",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/halloween/halloween.zip",
		"prefs"=>array(
			"Halloween Surprise - User Preferences,title",
			"encounter"=>"Monster fight in progress (forest encounter id),viewonly",
		),
	);
	return $info;
}

function halloween_install(){
	module_addhook("header-pvp");
	module_addhook("newday");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addhook("alter-gemchance");
	return true;
}

function halloween_uninstall(){
	return true;
}

/** True once this request has won a Halloween monster fight (the forest's gem roll comes after battle-victory). */
function halloween_justwon(bool $set = false): bool {
	static $won = false;
	if ($set) $won = true;
	return $won;
}

/**
 * The target of a PvP attack about to be shown (GET pvp.php?act=attack&name=N), or 0 when this is not one, or the
 * player could not start a fight now. Checked as pvp.php checks its own request; pvp.php itself checks it again.
 */
function halloween_attacktarget(): int {
	global $session;
	if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') return 0;
	if (array_diff(array_keys($_GET), array('act','name','inn','c')) !== array()) return 0;
	if (($_GET['act'] ?? '') !== 'attack') return 0;
	$name = $_GET['name'] ?? '';
	if (!is_string($name) || !preg_match('/\A[1-9][0-9]{0,9}\z/', $name)) return 0;
	$target = (int)$name;
	if ($target > 2147483647 || $target === (int)$session['user']['acctid']) return 0;
	if (empty($session['loggedin']) || empty($session['user']['alive']) || (int)$session['user']['hitpoints'] <= 0) return 0;
	if ((int)$session['user']['playerfights'] <= 0 || !getsetting('pvp', 1)) return 0;
	if ((string)$session['user']['badguy'] !== '' || (string)$session['user']['specialinc'] !== '') return 0;
	return $target;
}

/** The real target's name and experience, or null when the account is gone. */
function halloween_targetrow(int $target): ?array {
	$rows = db_query("SELECT name, experience FROM " . db_prefix("accounts") . " WHERE acctid=?", true, array($target));
	return count($rows) === 1 ? $rows[0] : null;
}

/** Hand a fight to the forest (pattern 9c). False (nothing stored) when the forest would not start one now. */
function halloween_startfight(array $enemy, $denyflawless = false): bool {
	global $session;
	require_once("lib/forest_combat.php");
	$session['user']['specialinc'] = "";
	try { resurrection_forest_state(true); } catch (DomainException $e) { return false; }
	$enemy += array("creatureid"=>2147483647, "creaturegold"=>0, "creatureexp"=>0, "diddamage"=>0,
		"playerstarthp"=>(int)$session['user']['hitpoints']);
	$enemy['creaturehealth'] = max(1, (int)$enemy['creaturehealth']);
	$enemy['creaturemaxhealth'] = $enemy['creaturehealth'];
	$encounter = bin2hex(random_bytes(16));
	$options = array("type"=>"forest", "encounter"=>$encounter);
	if ($denyflawless !== false) $options['denyflawless'] = $denyflawless;
	$session['user']['badguy'] = createstring(array("enemies"=>array($enemy), "options"=>$options));
	try { resurrection_forest_state(); }
	catch (DomainException $e) { $session['user']['badguy'] = ""; return false; }
	set_module_pref("encounter", $encounter, "halloween");
	return true;
}

/** In battle-victory / battle-defeat: is this the monster fight halloween handed over? */
function halloween_isours(array $args): bool {
	global $options;
	$id = (string)get_module_pref("encounter", "halloween");
	return ($args['type'] ?? '') === 'forest' && $id !== '' && is_array($options) && ($options['encounter'] ?? '') === $id;
}

/** One of the ten monsters, as in the original's switch. */
function halloween_monster(): array {
	switch(e_rand(0,9)) {
		case 0:
			return array(translate_inline("`!Freddy Kruger"), translate_inline("Razorsharp Claws"));
		case 1:
			return array(translate_inline("`qPump`Qkin `4Man"), translate_inline("Neither Sweets nor Sour Stuff"));
		case 2:
			return array(translate_inline("`~Dead`4inside"), translate_inline("`~Instant`4kill"));
		case 3:
			return array(translate_inline("`vHa`tll`vo`qween Whopper from Hell"), translate_inline("`3Calories"));
		case 4:
			return array(translate_inline("`~Wicked `5Witch"), translate_inline("`lNasty `gBroom"));
		case 5:
			return array(translate_inline("`vHa`tll`vo`qween `@B`2o`@r`2g"), translate_inline("`lSweets`2! `2Resistance`g is futile`2!"));
		case 6:
			return array(translate_inline("`qLone `QPump`qkin"), translate_inline("`7Lone`6liness `5At Home"));
		case 7:
			return array(translate_inline("`vSpirit of `vHa`tll`vo`qween"), translate_inline("`tUnbelievable `)H`~o`)rr`~o`)r"));
		case 8:
			return array(translate_inline("`)Headless `~Horseman"), translate_inline("`QFlaming `qPumpkin `QLance"));
		default:
			return array(translate_inline("`tGrinning `qScarecrow"), translate_inline("`7Rusty `)Scythe"));
	}
}

function halloween_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "newday":
		if ((int)$session['user']['playerfights']<30) {
			$session['user']['playerfights']=30;
		}
		$id = (string)get_module_pref("encounter","halloween");
		if ($id !== '' && !str_contains((string)$session['user']['badguy'], $id)) clear_module_pref("encounter","halloween");
		break;
	case "header-pvp":
		// The original swapped 1 attack in 10 for a monster in pvpadjust. Resurrection's PvP always settles the fight
		// on the real target's account, so the swap happens before the attack: the player is sent to the monster.
		$target = halloween_attacktarget();
		if ($target > 0 && e_rand(0,9)==7 && halloween_targetrow($target) !== null) {
			redirect("runmodule.php?module=halloween&op=monster&target=".$target);
		}
		break;
	case "battle-victory":
		if (!halloween_isours($args)) break;
		clear_module_pref("encounter","halloween");
		halloween_justwon(true);
		addnews("`4%s`3 defeated `4%s`3 in fair combat in the fields of %s.", $session['user']['name'], $args['creaturename'] ?? '', $session['user']['location']);
		break;
	case "battle-defeat":
		if (!halloween_isours($args)) break;
		clear_module_pref("encounter","halloween");
		break;
	case "alter-gemchance":
		// A PvP win never found a gem.
		if (halloween_justwon()) $args['chance'] = 2147483647;
		break;
	}
	return $args;
}

function halloween_run(){
	global $session;
	require_once("lib/player_mutation.php");
	require_once("lib/content_editor.php");
	require_once("lib/villagenav.php");
	try {
		if (\Resurrection\Http\Input::string($_GET, 'op') !== 'monster') throw new InvalidArgumentException();
		$target = \Resurrection\Http\Input::integer($_GET, 'target', 0, 1);
		if ($target < 1 || $target > 2147483647) throw new InvalidArgumentException();
	} catch (InvalidArgumentException $error) {
		resurrection_refuse_page(400, "Invalid Halloween action. Nothing was changed.", "PvP Combat!", "Invalid Halloween action. Nothing was changed.");
	}
	$url = "runmodule.php?module=halloween&op=monster&target=".$target;
	$context = (string)$session['user']['acctid'].":monster:".$target;
	$row = halloween_targetrow($target);
	$refused = "The Halloween monster is gone. Nothing was changed.";
	if ($row === null) resurrection_refuse_page(409, $refused, "PvP Combat!", $refused);

	page_header("PvP Combat!");
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		output("`c`b`i`qH`Qa`qpp`Q`qy`Q `vHa`tll`vo`qween`0`b`c`i`n`n");
		output("`\$ OH NO! This is not %s`0! You are being deceived by an unbelievable monster lurking in the darkest nights!`n`n",$row['name']);
		rawoutput(resurrection_content_form($url, "halloween", $context)
			. '<button class="' . resurrection_button_class(true) . '">'
			. htmlspecialchars(translate_inline("Face the monster"), ENT_QUOTES, 'UTF-8') . '</button></form>');
		page_footer();
	}
	resurrection_consume_action("halloween", $context);
	try {
		resurrection_player_mutation(function () use ($row) {
			global $session;
			if ((int)$session['user']['playerfights'] <= 0 || !getsetting('pvp', 1)) throw new DomainException('No PvP fight left.');
			[$name, $weapon] = halloween_monster();
			// The original's reward: pvpvictory() on a target with no account (acctid 0) paid no gold and the usual
			// share of the real target's experience; nothing at level 15.
			$exp = (int)round(getsetting("pvpattgain",10)*(int)$row['experience']/100);
			if ((int)$session['user']['level'] == 15) $exp = 0;
			$started = halloween_startfight(array(
				"creaturename"=>$name,
				"creatureweapon"=>$weapon,
				"creaturelevel"=>max(1, (int)$session['user']['level']),
				"creaturehealth"=>(int)round($session['user']['hitpoints']*e_rand(100,200)/100,0),
				"creatureattack"=>(int)round($session['user']['attack']*e_rand(75,200)/100,0),
				"creaturedefense"=>(int)$session['user']['defense'],
				"creatureexp"=>max(0, $exp),
				"creaturewin"=>sprintf_translate("`b`&You have been slain by `%%s`&!!!`b", $name),
			), translate_inline("A Halloween monster gives no extra turn."));
			if (!$started) throw new DomainException('No fight can start now.');
			$session['user']['playerfights']--;
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $refused, "PvP Combat!", $refused);
	}
	redirect("forest.php?op=fight");
}
