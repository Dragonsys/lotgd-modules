<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function healer_buffremoval_getmoduleinfo(){
	$info = array(
			"name"=>"Healer removes bad buffs",
			"version"=>"2.1.0",
			"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
			"category"=>"Forest",
			"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/healer_buffremoval/healer_buffremoval.zip",
			"vertxtloc"=>"",
			"description"=>"Healer will remove certain buffs that are bad",
			"settings"=>array(
				"General Settings,title",
				"List buffs by unique name so they can be removed - separate by dash like \"buffname\"-\"Name\" and then by semicolon,note",
				"badbuffs"=>"Bad Buffs:,text|buffname-Poisonname;nextbuffname-Nextname",
				"price"=>"Price per player level for each buffremoval,int|100",
				),
		     );
	return $info;
}

function healer_buffremoval_install(){
	module_addhook("footer-healer");
	module_addhook("scene");
	return true;
}

function healer_buffremoval_uninstall(){
	return true;
}

function healer_buffremoval_getbadbuffs() {
	$bufflist = array();
	$badbuffs = explode(";",(string)get_module_setting('badbuffs','healer_buffremoval'));
	foreach ($badbuffs as $item) {
		$item = explode("-",$item);
		$buffrealname = "an unknown poison";
		if (isset($item[1])) $buffrealname=$item[1];
		if (isset($item[0])) {
			$buffname=$item[0];
			$bufflist[$buffname]=$buffrealname;
		}
	}
	return $bufflist;
}

/** The gold one removal costs the player now. */
function healer_buffremoval_cost(){
	global $session;
	return (int)get_module_setting('price','healer_buffremoval')*(int)$session['user']['level'];
}

/** Binds a removal form to the player, the listed buff and the price it showed. */
function healer_buffremoval_context($i, $buffname, $goldcost){
	global $session;
	return (string)$session['user']['acctid'] . ':removebuff:' . (int)$i . ':' . $buffname . ':' . (int)$goldcost;
}

function healer_buffremoval_dohook($hookname,$args){
	global $session;
	static $healer_buffremoval_did_i_run_yet = 0;
//	if ($session['user']['acctid']!=7) return $args; //me
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'healer_buffremoval') {
				$args['file'] = 'assets/healer_buffremoval/scene.webp';
				$args['alt'] = translate_inline("Healer: Healer removes bad buffs");
			}
			break;
		case "footer-healer":
			$goldcost = healer_buffremoval_cost();
			$badbuffs=healer_buffremoval_getbadbuffs();
			require_once("lib/buffs.php");
			if ($healer_buffremoval_did_i_run_yet==0) {
				$healer_buffremoval_did_i_run_yet=1;
				$i=1;
				foreach($badbuffs as $buffname=>$buffrealname) {
					if (has_buff($buffname)) {
						output("`n`n`4\"Oh my, you have a case of `\$%s`4! Let me help you for a low price.\"\n",$buffrealname);
						if ($session['user']['gold']<$goldcost) {
							addnav("Buff Removal");
							addnav(array("Remove %s - %s gold",$buffrealname,$goldcost),"");
						} else {
							// The removal is a form: 1.1.2's link removed the buff on a GET of the healer's page.
							require_once("lib/content_editor.php");
							$label = sprintf_translate("Remove %s - %s gold",$buffrealname,$goldcost);
							rawoutput("<br>" . resurrection_content_form("runmodule.php?module=healer_buffremoval&op=remove&removebuff=$i",
									"healer_buffremoval", healer_buffremoval_context($i, (string)$buffname, $goldcost))
								. "<button class='" . resurrection_button_class() . "'>"
								. htmlspecialchars(full_sanitize($label), ENT_QUOTES, 'UTF-8') . "</button></form>");
						}
					}
					$i++;
				}
			}
			break;

	}

	return $args;
}

function healer_buffremoval_run(){
	global $session;
	page_header("Healer's Hut");
	$plain = "No buff was removed. Nothing was changed.";
	$way = $session['user']['alive'] ? array("Back to the Healer","healer.php") : null;
	if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		// The removal is offered as a form on the healer's page; a GET changes nothing.
		output("`3The old creature points you back to its potions.");
		addnav("Back to the Healer","healer.php");
		page_footer();
	}
	$action = (int)httpget('removebuff');
	$goldcost = healer_buffremoval_cost();
	$badbuffs = healer_buffremoval_getbadbuffs();
	$names = array_keys($badbuffs);
	if ($action < 1 || !isset($names[$action-1])) {
		resurrection_refuse_page(400, $plain, "Healer's Hut", $plain, $way);
	}
	$buffname = (string)$names[$action-1];
	$buffrealname = $badbuffs[$names[$action-1]];
	require_once("lib/player_mutation.php");
	resurrection_consume_action("healer_buffremoval", healer_buffremoval_context($action, $buffname, $goldcost));
	try {
		resurrection_player_mutation(function () use ($buffname, $buffrealname, $goldcost) {
			global $session;
			require_once("lib/buffs.php");
			if (!$session['user']['alive'] || !has_buff($buffname) || $session['user']['gold'] < $goldcost) throw new DomainException();
			//found, now remove + pay
			$session['user']['gold']-=min($goldcost,$session['user']['gold']);
			strip_buff($buffname);
			output("`n`n`4\"Alright, `\$%s`4! has been cured!\"\n",$buffrealname);
		});
	} catch (DomainException $error) {
		resurrection_refuse_page(409, $plain, "Healer's Hut", $plain, $way);
	}
	addnav("Back to the Healer","healer.php");
	page_footer();
}
