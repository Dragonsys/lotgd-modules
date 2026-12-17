<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function displaycp_getmoduleinfo(){
	$info = array(
		"name"=>"Stat Display Control Panel",
		"author"=>"Chris Vorndran<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/displaycp/displaycp.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will display many different things for a user, including drunkeness, specialty, charm, DKs and many other things.",
		"settings"=>array(
			"Drunkeness Bar Settings,title",
			"sober"=>"Name of True Soberness,text|Sober",
			"level1"=>"Name of Level One of Drunkeness,text|Buzzed",
			"level2"=>"Name of Level Two of Drunkeness,text|Tipsy",
			"level3"=>"Name of Level Three of Drunkeness,text|Sloshed",
			"level4"=>"Name of Level Four of Drunkeness,text|Stumbling",
			"level5"=>"Name of True Drunkeness,text|Crap-Faced",
			"Favor Display Settings,title",
			"wo"=>"Which heading does this fall under,enum,0,Vital Info,1,Personal Info,2,Extra Info|0",
			"Admin Overrides,title",
			"spec"=>"Allow users to show Specialty,bool|1",
			"charm"=>"Allow users to show Charm,bool|1",
			"dk"=>"Allow users to show Dragonkills,bool|1",
			"dsdk"=>"Allow users to see Days Since DK,bool|1",
			"gib"=>"Allow users to show Gold in Bank,bool|1",
			"mast"=>"Allow users to show Seen Master,bool|1",
			"fav"=>"Allow users to show Favor,bool|1",
			"donate"=>"Allow users to show Donation Points,bool|1",
			"drunk"=>"Allow users to show Drunkeness,bool|1",
			"pf"=>"Allow users to show PvPs,bool|1",
		),
		"prefs"=>array(
			"Stat Display Control Panel,title",
			"user_showspec"=>"Do you wish for Specialty to be displayed?,bool|1",
			"user_showcharm"=>"Do you wish for Charm to be displayed?,bool|0",
			"user_showdk"=>"Do you wish for Dragonkills to be displayed?,bool|1",
			"user_showdsdk"=>"Do you wish for Day Since DK to be displayed?,bool|1",
			"user_showgib"=>"Do you wish for Gold In Bank to be displayed?,bool|0",
			"user_showmast"=>"Do you wish to see if you have fought your master yet today?,bool|0",
			"user_sfav"=>"Do you wish to see Favor whilst alive?,bool|0",
			"user_showpart"=>"Do you wish to see your current Donation Points?,bool|0",
			"user_showfull"=>"Do you wish to see your total Donation Points?,bool|0",
			"user_showdrunk"=>"Do you wish to see your Drunkeness?,bool|0",
			"user_showpf"=>"Do you wish to see your PvPs?,bool|0",
			"user_note"=>"Some of these may be overridden by your local Admin,note",
		),
	);
	return $info;
}
function displaycp_install(){
	module_addhook("charstats");
	return true;
}
function displaycp_uninstall(){
	return true;
}
function displaycp_dohook($hookname,$args){
	global $session;
	switch ($hookname){
		case "charstats":
			if (get_module_pref("user_showspec", "displaycp") && get_module_setting("spec", "displaycp")){
				$specialty = modulehook("specialtynames", array());
				$spec = (string)($specialty[$session['user']['specialty'] ?? ''] ?? '');
				// A player with no specialty yet gets no (empty) row.
				if ($spec !== '') setcharstat ("Vital Info","Specialty",htmlspecialchars($spec, ENT_QUOTES, 'UTF-8'));
			}
			if (get_module_pref("user_showdk", "displaycp") && get_module_setting("dk", "displaycp")){
				$amnt = (int)$session['user']['dragonkills'];
				setcharstat ("Extra Info","Dragonkills",$amnt);
			}
			if (get_module_pref("user_showdsdk", "displaycp") && get_module_setting("dsdk", "displaycp")){
				$amnt = (int)$session['user']['age'];
				setcharstat ("Extra Info","Days Since DK",$amnt);
			}
			if (get_module_pref("user_showcharm", "displaycp")  && get_module_setting("charm", "displaycp")){
				$amnt = (int)$session['user']['charm'];
				setcharstat ("Personal Info","Charm",$amnt);
			}
			if (get_module_pref("user_showgib", "displaycp") && get_module_setting("gib", "displaycp")){
				$amnt = (int)$session['user']['goldinbank'];
				setcharstat ("Personal Info","Gold in Bank",$amnt);
			}
			if (get_module_pref("user_showmast", "displaycp") && get_module_setting("mast", "displaycp")){
				$amnt = translate_inline($session['user']['seenmaster'] == 0?"No":"Yes");
				setcharstat("Personal Info","Seen Master",$amnt);
			}
			if (get_module_pref("user_sfav", "displaycp") && ($session['user']['alive'])
				&& get_module_setting("fav", "displaycp")){
				$title = "Vital Info";
				if (get_module_setting("wo", "displaycp")) $title = "Personal Info";
				if (get_module_setting("wo", "displaycp") == 2) $title = "Extra Info";
				$amnt = (int)$session['user']['deathpower'];
				setcharstat($title,"Favor",$amnt);
			}
			if (get_module_pref("user_showpart", "displaycp") && get_module_setting("donate", "displaycp")){
				$amnt = (int)$session['user']['donation']-(int)$session['user']['donationspent'];
				setcharstat("Extra Info","`&Donation Points (`#Available`&)`0",$amnt);
			}
			if (get_module_pref("user_showfull", "displaycp") && get_module_setting("donate", "displaycp")){
				$amnt = (int)$session['user']['donation'];
				setcharstat("Extra Info","`&Donation Points (`#Total`&)`0",$amnt);
			}
			if (get_module_pref('user_showdrunk', "displaycp") && get_module_setting("drunk", "displaycp")){
				$len = 0;
				$max = 100;
				$drunk = (int)get_module_pref("drunkeness","drinks");
				if($drunk > $max) $len = $max;
				else $len = $drunk;
				$pct = (int)round($len / $max * 100);
				if ($pct > 100) {
				   $pct = 100;
				} elseif ($pct < 0) {
				   $pct = 0;
				}
				if ($drunk < 5){
					$level = get_module_setting("sober", "displaycp");
				}elseif ($drunk < 20){
					$level = get_module_setting("level1", "displaycp");
				}elseif ($drunk < 40){
					$level = get_module_setting("level2", "displaycp");
				}elseif ($drunk < 60){
					$level = get_module_setting("level3", "displaycp");
				}elseif ($drunk < 80){
					$level = get_module_setting("level4", "displaycp");
				}else{
					$level = get_module_setting("level5", "displaycp");
				}
				$level = htmlspecialchars((string)$level, ENT_QUOTES, 'UTF-8');
				$drunk = "";
				$drunk .= "`b$level`b";
				// The game's own bar classes (the fill is one of rz-fill-0 to rz-fill-100): no inline style, one fill colour.
				$drunk .= "<div class='rz-statbar-track'><div class='rz-statbar-fill rz-fill-" . resurrection_fill_percent($pct) . "'></div></div>";
				setcharstat("Extra Info","Drunkeness",$drunk);
			}
			if (get_module_pref('user_showpf', "displaycp") && get_module_setting("pf", "displaycp")){
				setcharstat("Extra Info","Player Fights (PVPs)",(int)$session['user']['playerfights']);
			}
			break;
		}
	return $args;
}
function displaycp_run(){
}
