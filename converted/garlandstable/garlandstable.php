<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function garlandstable_getmoduleinfo(){
	$info = array(
		"name"=>"Garland's Stables",
		"version"=>"3.0.1",
		"author"=>"`#Lonny Luberts`0<br>Converted by Eric Baugh",
		"category"=>"PQcomp",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/garlandstable/garlandstable.zip",
		"prefs"=>array(
			"Garland's Stables Module User Preferences,title",
			"garlandstable"=>"Admin/Moderator Access,bool|0",
			"eggage"=>"Egg Age,int|0",
		),
		"settings"=>array(
			"Garland's Stables Module Settings,title",
			"garlandloc"=>"Where does Garland's Stables appear (village name),string,25|".getsetting("villagename", LOCATION_FIELDS),
			"Changing these values not recommended!,note",
			"They must match the mountid for these mounts!,note",
			"eggid"=>"Egg Mount ID,int",
			"babyid"=>"Baby Ostrich Mount ID,int",
			"juvenileid"=>"Juvenile Ostrich Mount ID,int",
			"adultid"=>"Adult Ostrich Mount ID,int",
			"matureid"=>"Mature Ostrich Mount ID,int",
		),
	);
	return $info;
}

/** The five ostrich mounts, as the module's installer made them: setting name => array(name, description, gems, gold, extra forest fights, buff, new day text, recharge text, partial recharge text). */
function garlandstable_mounts(){
	$mounts = array(
		"eggid"=>array("Egg", "Ostrich Egg", 10, 100000, 0,
			array("name"=>"Egg", "roundmsg"=>"You are extra careful so as not to break your egg.", "rounds"=>"500", "defmod"=>"1.1", "activate"=>"offense,defense"),
			"You carefully pick up your egg and put it in your pack.", "", ""),
	);
	// stage => array(name, lower case name, gems, gold, extra forest fights, what it does each round, rounds, attack and defence)
	$stages = array(
		"babyid"=>array("Baby Ostrich", "baby ostrich", 12, 125000, 2, "Pecks at", "200", "1.3"),
		"juvenileid"=>array("Juvenile Ostrich", "juvenile ostrich", 15, 150000, 4, "kicks", "300", "1.5"),
		"adultid"=>array("Adult Ostrich", "adult ostrich", 17, 175000, 6, "flys around and kicks", "400", "1.8"),
		"matureid"=>array("Mature Ostrich", "mature ostrich", 20, 200000, 9, "flys around and kicks", "500", "1.9"),
	);
	foreach ($stages as $key=>$s) {
		$mounts[$key] = array($s[0], $s[0], $s[2], $s[3], $s[4],
			array("name"=>$s[0], "roundmsg"=>"Your ".$s[0]." ".$s[5]." your Opponent", "wearoff"=>"Your ".$s[0]." is tired.",
				"rounds"=>$s[6], "atkmod"=>$s[7], "defmod"=>$s[7], "activate"=>"offense,defense"),
			"You strap your {weapon} to your ".$s[1].", and head out for some adventure!",
			"`&Remembering that it has been quite some time since you last fed your ".$s[1].", you decide this is a perfect time to relax and allow it to graze the field a bit. You doze off enjoying this peaceful serenity.`0",
			"`&You dismount in the field to allow your ".$s[1]." to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your ostrich clucks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it'll return.  A short time later, your ostrich trots back into the clearing holding its head high, looking much more energized and with a very avian grin on its face.`0");
	}
	return $mounts;
}

function garlandstable_install(){
	output("`2Installing Garland's Stables Module.`n");
	// The mounts are looked up by name first, so installing again (or upgrading) never makes a second set.
	foreach (garlandstable_mounts() as $setting=>$m) {
		$rows = db_query("SELECT mountid FROM ".db_prefix("mounts")." WHERE mountname=?", true, array($m[0]));
		if (count($rows) < 1) {
			db_query("INSERT INTO ".db_prefix("mounts")." (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES (?,?,?,?,?,?,?,?,?,?,?)", true,
				array($m[0], $m[1], "Exotic Creatures", serialize($m[5]), $m[2], $m[3], 0, $m[4], $m[6], $m[7], $m[8]));
			$rows = db_query("SELECT mountid FROM ".db_prefix("mounts")." WHERE mountname=?", true, array($m[0]));
			if (count($rows) > 0) output("`2Installed %s Mount!`n", $m[0]);
			else output("`4%s Mount install failed!`n", $m[0]);
		}
		if (count($rows) > 0 && (int)$rows[0]['mountid'] > 0) {
			set_module_setting($setting, (int)$rows[0]['mountid'], "garlandstable");
			output("`2Set ID for %s to %s.`n", $m[0], (int)$rows[0]['mountid']);
		} else {
			output("`4Failed to Set ID for %s!`n", $m[0]);
		}
	}
	module_addhook("village");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function garlandstable_uninstall(){
	global $session;
	output("`2Un-Installing Garland's Stables Module.`n");
	foreach (garlandstable_mounts() as $m) {
		$rows = db_query("SELECT mountid,mountcostgems,mountcostgold FROM ".db_prefix("mounts")." WHERE mountname=?", true, array($m[0]));
		foreach ($rows as $row) {
			$id = (int)$row['mountid'];
			// Whoever still has this mount loses it and gets its full price back, as when the mount editor deletes a mount
			// (players left holding a mount that no longer exists would break their pages).
			db_query("UPDATE ".db_prefix("accounts")." SET gems=gems+?, goldinbank=goldinbank+?, hashorse=0 WHERE hashorse=? AND acctid<>?", true,
				array((int)$row['mountcostgems'], (int)$row['mountcostgold'], $id, (int)($session['user']['acctid'] ?? 0)));
			if ((int)($session['user']['hashorse'] ?? 0) === $id) {
				$session['user']['gems'] += (int)$row['mountcostgems'];
				$session['user']['goldinbank'] += (int)$row['mountcostgold'];
				$session['user']['hashorse'] = 0;
			}
			db_query("DELETE FROM ".db_prefix("mounts")." WHERE mountid=?", true, array($id));
			db_query("DELETE FROM ".db_prefix("module_objprefs")." WHERE objtype=? AND objid=?", true, array('mounts', $id));
			invalidatedatacache("mountdata-$id");
		}
		output("%s Mount deleted.`n", $m[0]);
	}
	return true;
}

/** The ids of the five ostrich mounts as set: stage name => id (stages the module sets no id for are left out). */
function garlandstable_ids(){
	$ids = array();
	foreach (array("eggid", "babyid", "juvenileid", "adultid", "matureid") as $setting) {
		$id = (int)get_module_setting($setting, "garlandstable");
		if ($id > 0) $ids[$setting] = $id;
	}
	return $ids;
}

/** The mount's row, or null. */
function garlandstable_mountrow($id, $lock = false){
	if ((int)$id < 1) return null;
	$rows = db_query("SELECT * FROM ".db_prefix("mounts")." WHERE mountid=?".($lock ? " FOR UPDATE" : ""), true, array((int)$id));
	return count($rows) === 1 ? $rows[0] : null;
}

/** Make the player's mount the one with the id $id: the mount, its buff and the request's mount. False when it cannot be done. */
function garlandstable_setmount($id){
	global $session, $playermount;
	require_once("lib/stables_authority.php");
	require_once("lib/mounts.php");
	$mount = garlandstable_mountrow($id);
	if ($mount === null) return false;
	try {
		$buff = resurrection_stables_buff($mount);
	} catch (Throwable $error) {
		return false;
	}
	$session['user']['hashorse'] = (int)$mount['mountid'];
	apply_buff('mount', $buff);
	$playermount = getmount((int)$mount['mountid']);
	return true;
}

function garlandstable_dohook($hookname,$args){
	global $session, $playermount;
	switch($hookname){
		case "scene":
			// Garland's page has a banner of its own; no other page does.
			if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'garlandstable') {
				$args['file'] = 'assets/garlandstable/scene.webp';
				$args['alt'] = translate_inline("Garland's Stables");
			}
		break;
		case "village":
			if ((string)($session['user']['location'] ?? '') === (string)get_module_setting("garlandloc", "garlandstable")){
				tlschema($args['schemas']['tavernnav'] ?? 'village');
    			addnav($args['tavernnav'] ?? 'Tavern');
    			tlschema();
				addnav("Garland's Stables","runmodule.php?module=garlandstable");
			}
		break;
		case "newday":
			// Only a real new day ages the ostrich, not the early resurrection that also asks this hook.
			if (($args['resurrection'] ?? '') === 'true') break;
			$ids = garlandstable_ids();
			$age = (int)get_module_pref('eggage', "garlandstable");
			if ($age <> 0){
				$mountid = (int)($playermount['mountid'] ?? 0);
				if ($mountid > 0 && in_array($mountid, $ids, true)){
					$age++;
					set_module_pref('eggage', $age, "garlandstable");
					output("`#Your %s ages another day.`n", $playermount['mountname'] ?? '');
				}else{
					$age = 0;
					set_module_pref('eggage', 0, "garlandstable");
				}
			}
			$hashorse = (int)($session['user']['hashorse'] ?? 0);
			if ($age > 40 and isset($ids['eggid']) and isset($ids['babyid']) and $hashorse==$ids['eggid']){
				//lets hatch the egg
				if (garlandstable_setmount($ids['babyid'])) {
					output("Your Egg is Hatching!`n");
					output("You have hatched a Baby Ostrich!`7`n");
				}
			}
			$hashorse = (int)($session['user']['hashorse'] ?? 0);
			if ($age > 80 and isset($ids['babyid']) and isset($ids['juvenileid']) and $hashorse==$ids['babyid']){
				//lets make him a juvenile
				if (garlandstable_setmount($ids['juvenileid'])) {
					output("Your Ostrich is maturing!`n");
					output("Your Ostrich is now a Juvenile Ostrich.`7`n");
				}
			}
			$hashorse = (int)($session['user']['hashorse'] ?? 0);
			if ($age > 120 and isset($ids['juvenileid']) and isset($ids['adultid']) and $hashorse==$ids['juvenileid']){
				//lets make him an adult
				if (garlandstable_setmount($ids['adultid'])) {
					output("Your Ostrich is maturing!`n");
					output("Your Ostrich is now an Adult Ostrich!`7`n");
				}
			}
			$hashorse = (int)($session['user']['hashorse'] ?? 0);
			if ($age > 160 and isset($ids['adultid']) and isset($ids['matureid']) and $hashorse==$ids['adultid']){
				//lets make him mature
				//now we need to clear eggage
				if (garlandstable_setmount($ids['matureid'])) {
					output("Your Ostrich is maturing!`n");
					output("Your Ostrich has fully Matured!`7`n");
					set_module_pref('eggage', 0, "garlandstable");
				}
			}
		break;
	}
	return $args;
}

/** What buying the egg means for the signed-in player now, or null when there is no egg mount to sell. */
function garlandstable_offer(){
	global $session, $playermount;
	$ids = garlandstable_ids();
	$mount = isset($ids['eggid']) ? garlandstable_mountrow($ids['eggid']) : null;
	if ($mount === null) return null;
	$repaygold = $session['user']['hashorse'] > 0 && is_array($playermount) && $playermount ? (int)round($playermount['mountcostgold']*2/3, 0) : 0;
	$repaygems = $session['user']['hashorse'] > 0 && is_array($playermount) && $playermount ? (int)round($playermount['mountcostgems']*2/3, 0) : 0;
	return array($mount, $repaygold, $repaygems);
}

function garlandstable_context($mountid){
	global $session;
	$state = array("garlandstable-buy", (int)$mountid);
	foreach (array('acctid','hashorse','gold','gems','level','location') as $key) $state[] = (string)($session['user'][$key] ?? '');
	return hash('sha256', json_encode($state, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE));
}

function garlandstable_run(){
	global $session, $playermount;
	require_once("lib/content_editor.php");
	require_once("lib/stables_authority.php");
	$title = "Garland's Stables";
	$url = "runmodule.php?module=garlandstable";
	if (empty($session['loggedin'])) {
		resurrection_refuse_page(403, "Sign in to visit Garland.", $title, "Sign in to visit Garland. Nothing was changed.");
	}
	$op = (string)httpget('op');
	if (!in_array($op, array('', 'buy'), true)) {
		resurrection_refuse_page(400, "Invalid request.", $title, "That is not something Garland does. Nothing was changed.", array("Return to Garland's Stables", $url));
	}
	$posted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$offer = garlandstable_offer();

	if ($op === 'buy' && $posted) {
		try {
			if (array_diff(array_keys($_POST), array('csrf_token', 'action_token')) !== array()) throw new InvalidArgumentException('Unexpected field.');
			if ($offer === null) throw new DomainException('No egg to sell.');
			resurrection_consume_action("garlandstable-buy", garlandstable_context($offer[0]['mountid']));
			$bought = resurrection_player_mutation(function () {
				global $session, $playermount;
				if (empty($session['user']['alive'])) throw new DomainException('Not alive.');
				$ids = garlandstable_ids();
				$mount = isset($ids['eggid']) ? garlandstable_mountrow($ids['eggid'], true) : null;
				if ($mount === null) throw new DomainException('No egg to sell.');
				$repaygold = $session['user']['hashorse'] > 0 && $playermount ? (int)round($playermount['mountcostgold']*2/3, 0) : 0;
				$repaygems = $session['user']['hashorse'] > 0 && $playermount ? (int)round($playermount['mountcostgems']*2/3, 0) : 0;
				if (((int)$session['user']['gold']+$repaygold) < (int)$mount['mountcostgold']
					|| ((int)$session['user']['gems']+$repaygems) < (int)$mount['mountcostgems']) {
					return array('short', $mount, false);
				}
				$replaced = ($session['user']['hashorse'] > 0);
				$oldname = $replaced && $playermount ? (string)$playermount['mountname'] : '';
				$goldcost = $repaygold-(int)$mount['mountcostgold'];
				$gemcost = $repaygems-(int)$mount['mountcostgems'];
				if (!garlandstable_setmount($mount['mountid'])) throw new DomainException('The egg cannot be bought.');
				$session['user']['gold'] = (int)$session['user']['gold']+$goldcost;
				$session['user']['gems'] = (int)$session['user']['gems']+$gemcost;
				set_module_pref('eggage', e_rand(1,10), "garlandstable");
				debuglog(($goldcost <= 0?"spent ":"gained ") . abs($goldcost) . " gold and " . ($gemcost <= 0?"spent ":"gained ") . abs($gemcost) . " gems trading for a new mount");
				// As the stables do: the mount's special name is worked out again, and other modules hear of the new mount.
				modulehook("stable-mount", array());
				modulehook("boughtmount");
				return array('bought', $mount, $replaced ? $oldname : false);
			});
		} catch (Throwable $error) {
			if ($error instanceof InvalidArgumentException) {
				resurrection_refuse_page(400, "Invalid request.", $title, "That is not a request Garland understands. Nothing was changed.", array("Return to Garland's Stables", $url));
			}
			if ($error instanceof DomainException) {
				resurrection_refuse_page(409, "Garland could not sell you the egg.", $title, "Garland could not sell you the egg now. Nothing was changed.", array("Return to Garland's Stables", $url));
			}
			\Resurrection\Http\FailureLog::record($error);
			resurrection_refuse_page(500, "Nothing was changed.", $title, "Garland's stables could not be reached. Nothing was changed.", array("Return to Garland's Stables", $url));
		}
		list($outcome, $mount, $old) = $bought;
		page_header($title);
		output("`c`b`&Garland's Stables`0`b`c`n`n");
		if ($outcome === 'short') {
			output("`7Garland looks at you sorta sideways with his googly eyes.  \"`&'Yey, whatcha think yer doin'?  Can't you see that %s costs`^ %s`& gold an'`% %s`& gems?`7\"", $mount['mountname'], $mount['mountcostgold'], $mount['mountcostgems']);
		} else {
			if ($old !== false) {
				output("`7You hand over the reins to your %s `7and the purchase price of your new critter, and Garland brings out a fine new`& %s`7 for you!`n", $old, $mount['mountname']);
				output("`7Garland leads your %s `7over to a pen labeled \"Process into Ostrich food\", you wonder what that means.`n`n", $old);
			} else {
				output("`7You hand over the purchase price of your new egg, and Garland brings out a fine`& %s`7 for you!`n`n", $mount['mountname']);
			}
		}
		garlandstable_credit();
		addnav("Back to the Village","village.php");
		addnav("Garland's Stables", $url);
		page_footer();
	}

	page_header($title);
	output("`c`b`&Garland's Stables`0`b`c`n`n");
	if ($op === '') {
		output("`2You enter the stables and see the proprietor, Garland. He is wearing armor from head to toe.  ");
		output("Rumors say that he never takes it off, and that he wears it to hide scars of a battle with a  ");
		output("great dragon in which he lost all of his comrades. His helmet is cracked, but he seems to  ");
		output("wear it as some sort of badge of pride.`n");
		switch(e_rand(1,7)){
			case 1:
			output("`@Garland stares blankly at you and says nothing as he wipes the drool from his mouth.`n");
			break;
			case 2:
			output("`@Garland seems to be studying a few books and writing something down.`n");
			break;
			case 3:
			output("`@Garland heads into the back room. You hear a strange sound, between a hissing and`n");
			output("a roar, and then Garland comes back in. He asks what you have come here for.`n");
			break;
			case 4:
			output("`@Garland looks in your general direction, but it's hard to tell if he's actually`n");
			output("looking at you, as his eyes point in different directions.`n");
			break;
			case 5:
			output("`@Garland seems to be eating a very large fryed egg.`n");
			break;
			case 6:
			output("`@Garland is wearing a feather suit and sitting on an egg.`n");
			break;
			case 7:
			output("`@Garland is washing Ostrich poo from his face.`n");
			break;
		}
		output("`3Garland is a Ostrich Breeder, an Ostrich is a strange bird from a far away land.  These mounts are  ");
		output("very unique and very hard to come by.  Garland tells you that he has no Ostrich for sale as they  ");
		output("are in very high demand.  However he has an egg that you can buy, and if you care for it properly  ");
		output("it will hatch into an ostrich that will be very loyal to you, it's proud parent.  ");
		output("With patience and time your Ostrich will grow to a mighty beast.  ");
		if ($offer !== null) {
			output("Garland is selling his eggs for %s gold and %s gems.`n", (int)$offer[0]['mountcostgold'], (int)$offer[0]['mountcostgems']);
			if ($session['user']['hashorse']>0 && is_array($playermount) && $playermount){
				output("`#As the Ostrich egg is a mount you will have to give up your current mount to get it.  ");
				output("Garland tells you that he can find a good home for your %s,  ",$playermount['mountname']);
				output("and will give you %s gold and %s gems for it.`n",$offer[1],$offer[2]);
			}
			addnav("Buy Egg", $url."&op=buy");
		} else {
			output("But he has none for sale just now.`n");
		}
	} else {
		if ($offer === null) {
			output("`7Garland shrugs.  He has no egg for sale just now.`n");
		} else {
			$mount = $offer[0];
			$short = (((int)$session['user']['gold']+$offer[1]) < (int)$mount['mountcostgold'] || ((int)$session['user']['gems']+$offer[2]) < (int)$mount['mountcostgems']);
			if ($short) {
				output("`7Garland looks at you sorta sideways with his googly eyes.  \"`&'Yey, whatcha think yer doin'?  Can't you see that %s costs`^ %s`& gold an'`% %s`& gems?`7\"`n", $mount['mountname'], $mount['mountcostgold'], $mount['mountcostgems']);
			} else {
				output("`7Garland holds out a %s for `^%s`7 gold and `%%s`7 gems", $mount['mountname'], (int)$mount['mountcostgold'], (int)$mount['mountcostgems']);
				if ($session['user']['hashorse']>0 && is_array($playermount) && $playermount) {
					output("`7, less the `^%s`7 gold and `%%s`7 gems he gives you for your %s", $offer[1], $offer[2], $playermount['mountname']);
				}
				output("`7.`n`n");
				rawoutput(resurrection_content_form($url."&op=buy", "garlandstable-buy", garlandstable_context($mount['mountid']))
					."<button type='submit' class='button'>".htmlspecialchars(translate_inline("Buy Egg"), ENT_QUOTES, 'UTF-8')."</button></form>");
			}
		}
	}
	garlandstable_credit();
	addnav("Back to the Village","village.php");
	if ($op !== '') addnav("Garland's Stables", $url);
	page_footer();
}

/** The author's credit line, as the original asked to keep it (text only: no outside link, no inline style). */
function garlandstable_credit(){
	output("`n`n`&Garland's Stables by Lonny @ http://www.pqcomp.com`0`n");
}
