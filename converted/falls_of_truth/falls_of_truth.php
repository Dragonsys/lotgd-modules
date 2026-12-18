<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function falls_of_truth_getmoduleinfo(){
	$info = array(
		"name"=>"The Falls of Truth",
		"author"=>"`LKurt Mills`0<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/falls_of_truth/falls_of_truth.zip",
		"settings"=>array(
            "The Falls of Truth - Settings,title",
			"falls_of_truthloc"=>"Where does the game appear,string|".getsetting("villagename", LOCATION_FIELDS) //Kumogakure
        ),
		"prefs"=>array(
			"seentoday"=>"Has the player been to the falls today?,bool|0",
			),
		"requires"=>array(
			"alignment"=>"1.82|Chris Vorndran, Alignment Core",
		),
	);
	return $info;
}

function falls_of_truth_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("changesetting");
	module_addhook("scene");
	return true;
}
function falls_of_truth_uninstall(){
	return true;
}

function falls_of_truth_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'falls_of_truth') {
			$args['file'] = 'assets/falls_of_truth/scene.webp';
			$args['alt'] = translate_inline("Gardens: The Falls of Truth");
		}
		break;
	case "changesetting":
		if (($args['setting'] ?? '') == "villagename") {
			if (($args['old'] ?? '') == get_module_setting("falls_of_truthloc")) {
				set_module_setting("falls_of_truthloc", $args['new'] ?? '');
			}
		}
		break;
	case "newday":
		set_module_pref("seentoday",0);
		break;
	case "village":
		if ($session['user']['location'] == get_module_setting("falls_of_truthloc")) {
            tlschema($args['schemas']['tavernnav'] ?? 'village');
			addnav($args['tavernnav'] ?? 'Tavern Street');
            tlschema();
			addnav("Falls of Truth","runmodule.php?module=falls_of_truth&op=");
		}
		break;
	}
	return $args;
}

function falls_of_truth_run(){
	global $session;
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("modules/alignment/func.php");
	$op = (string)httpget("op");
	$faceurl = "runmodule.php?module=falls_of_truth&op=face";
	$context = (string)$session['user']['acctid'].":face";
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	// Facing your true self changes prefs, so it is a POST with a one-use action token. A GET of op=face (a reload,
	// a kept page) only shows the falls.
	if ($op == "face" && !$post) $op = "";
	if ($post && $op != "face") {
		resurrection_refuse_page(400, 'Invalid Falls of Truth request. Nothing was changed.', 'The Falls of Truth',
			'Invalid Falls of Truth request. Nothing was changed.', array('Return to the Falls of Truth', 'runmodule.php?module=falls_of_truth&op='));
	}
	$result = null;
	if ($op == "face") {
		// A press from a page loaded before the day rolled over: the falls page begins the new day first.
		if (resurrection_day_rolled_over()) {
			resurrection_require_post();
			resurrection_refuse_page(409, 'You did not face your true self. Nothing was changed.', 'The Falls of Truth',
				'You did not face your true self. Nothing was changed.', array('Return to the Falls of Truth', 'runmodule.php?module=falls_of_truth&op='));
		}
		resurrection_consume_action('falls_of_truth', $context);
		try {
			$result = resurrection_player_mutation(function () {
				global $session;
				$uid = (int)$session['user']['acctid'];
				db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename IN (?,?) AND userid=? FOR UPDATE",
					true, array("falls_of_truth", "alignment", $uid));
				unset($GLOBALS['module_prefs'][$uid]['falls_of_truth'], $GLOBALS['module_prefs'][$uid]['alignment']);
				if ((int)get_module_pref('seentoday','falls_of_truth') != 0) throw new DomainException('Already seen today.');
				set_module_pref("seentoday",1,'falls_of_truth');
				$align=falls_of_truth_get();
				$change=e_rand(0,1);
				// 1.1.2 used increment_module_pref(), which fails on a stored "none" and, for a player with no stored
				// value, stores the change alone; get_align() reads the current number (or the midpoint).
				set_module_pref('alignment', get_align() + ($change==0 ? -1 : 1), 'alignment');
				return array('align'=>$align, 'change'=>$change);
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, 'You did not face your true self. Nothing was changed.', 'The Falls of Truth',
				"`~You can't bring yourself to again today.", array('Return to the Falls of Truth', 'runmodule.php?module=falls_of_truth&op='));
		}
	} else {
		resurrection_checkday_on_rollover();
	}
	page_header("The Falls of Truth");
	addnav("Navigation");
	villagenav();
	if($op==''){
		$seentoday=(int)get_module_pref('seentoday');
		if($seentoday==0){
			output("`~You stand before the famed Falls of Truth.`n");
			output("It is said that those who approach will be able to face their true selves, and gain victory over them.`n");
			output("As you step closer, you see a near mirror image of you through the waters.");
			// 1.1.2: addnav("Face your true self", ...&op=face), a GET that changed prefs.
			rawoutput("<br>".resurrection_content_form($faceurl, 'falls_of_truth', $context)
				. "<button class='".resurrection_button_class(true)."'>"
				. htmlspecialchars(translate_inline("Face your true self"), ENT_QUOTES, 'UTF-8') . "</button></form>");
		}else output("`~You can't bring yourself to again today.");

	}elseif($op=="face" && is_array($result)){
		output("`~You lunge at your true self, the same moment it goes for you.`n");
		switch($result['align']){
		case 0:
			output("The evil in you heart is embodied in this being you fight. Blow after blow you engage in what seems tobe an endless battle.`n`n");
		break;
		case 1:
			output("The mirror of you is in perfect balance, much as you are also. Locked in an impossible battle, you fight on.`n`n");
		break;
		case 2:
			output("The good inside you shines through this strange mirror of you. You engage in an eternal struggle against one another.`n`n");
		break;
		}
		if($result['change']==0){
			output("The darkness wins. You feel more `\$evil`~.");
		}else{
			output("The good overcomes. You feel more `@good`~.");
		}
	}
	page_footer();
}

//Borrowed this from you. =D
function falls_of_truth_get() {
	require_once("modules/alignment/func.php");
	$evilalign = (int)get_module_setting('evilalign','alignment');
	$goodalign = (int)get_module_setting('goodalign','alignment');
	$useralign = get_align();
	//0 equals evil, 1 equals neutral, 2 equals good alignment
	if ($useralign <= $evilalign) return 0;
	if ($useralign >= $goodalign) return 2;
	return 1;
}
