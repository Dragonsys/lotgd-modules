<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function alignment_getmoduleinfo(){
	$info = array(
		"name"=>"Alignment Core",
		"author"=>"Chris Vorndran - `6Original Script by: `QWebPixie`0<br>Converted by Eric Baugh",
		"version"=>"2.0.1",
		"category"=>"Stat Display",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/alignment/alignment.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Sichae/",
		"description"=>"This module will display the alignment of a character (Evil, Neutral, Good). Certain events in the LotGD universe will affect this alignment.",
		"settings"=>array(
			"Alignment Settings,title",
				"evilalign"=>"What number is evil alignment,int|33",
				"Any number under the evil number will make the user show up evil. You can use negative numbers.,note",
				"goodalign"=>"What number is good alignment,int|66",
				"Any number above the good number will make the user show up good,note",
				"Any number between evil and good number the user shows up neutral,note",
				"display-num"=>"Display a number alongside of the Alignment statement?,bool|1",
			"Maximum/Minimum Settings,title",
				"reset"=>"Reset user's alignment if it goes over/under the maximum/minimum (see below),bool|0",
				"max-num"=>"What is the maximum alignment?,int|100",
				"min-num"=>"What is the minimum alignment?,int|0",
				"A player without an alignment number starts halfway between the minimum and the maximum.,note",
			"Other Settings,title",
				"shead"=>"What Stat heading does this go under,text|Vital Info",
				"pvp"=>"Does PVP affect Alignment,bool|1",
				"Whether to remove or add is based on a comparison of the warrior's alignment.,note",
				"How much to remove or add is based from the character's level divided by two.,note",
				"In the neutral case it is a 50/50 chance either way. Level is divided by 3 for amount to change.,note",
		),
		"prefs-mounts"=>array(
			"Mount Alignment Settings,title",
			"Please note that this change happens at newday.,note",
			"al"=>"How much does having this mount affect a person's alignment?,int|0",
			"0 This value to disable. You may also set negative numbers.,note",
		),
		"prefs-creatures"=>array(
			"Creature Alignment Settings,title",
			"al"=>"How much does slaying this creature affect a person's alignment?,int|0",
			"0 This value to disable. You may also set negative numbers.,note",
		),
		"prefs"=>array(
		    "Alignment user preferences,title",
			"alignment"=>"Current alignment number,int|50",
		),
		// No "requires" entry: this module hooks charstats, a page-wide hook (see README).
	);
	return $info;
}

function alignment_install(){
	module_addhook("biostat");
	module_addhook("charstats");
	module_addhook("newday");
	module_addhook("battle-victory");
    return true;
}

function alignment_uninstall(){
    return true;
}

function alignment_dohook($hookname,$args){
	global $session,$badguy,$options;
	require_once("modules/alignment/func.php");
	$title = translate_inline("Alignment");
	$area = get_module_setting("shead");
	$good = translate_inline("`@Good`0");
	$evil = translate_inline("`\$Evil`0");
	$neutral = translate_inline("`6Neutral`0");
	$evilalign = (int)get_module_setting('evilalign','alignment');
	$goodalign = (int)get_module_setting('goodalign','alignment');
    switch($hookname){
		case "newday":
			// A player whose stored alignment is not a number (1.1.2's "none") or who has none yet gets the midpoint
			// stored here, once; a player with a number is not written to.
			alignment_ensure_stored();
			$id = (int)$session['user']['hashorse'];
			if ($id){
				$al = get_module_objpref("mounts",$id,"al","alignment");
				if ($al !== null && $al != ""){
					align((int)$al);
				}
			}
			if (get_module_setting("reset")){
				$max_num = (int)get_module_setting("max-num");
				$min_num = (int)get_module_setting("min-num");
				$align = get_align();
				if ($align > $max_num){
					set_align($max_num);
				}elseif ($align < $min_num){
					set_align($min_num);
				}
			}
			break;
		case "charstats":
			// Read only: a value that is not a number shows as the midpoint until the next new day stores it.
			$val = get_align();
			$extra = "";
			if (get_module_setting("display-num")) $extra = "(`b$val`b)";
			$color = sprintf("`b%s`b %s",$neutral,$extra);
			if ($val >= $goodalign){
				$color = sprintf("`b%s`b %s",$good,$extra);
			}
			if ($val <= $evilalign){
				$color = sprintf("`b%s`b %s",$evil,$extra);
			}
			if ($val > $evilalign && $val < $goodalign){
				$color = sprintf("`b%s`b %s",$neutral,$extra);
			}
			setcharstat($area,$title,$color);
			break;
		case "biostat":
			$target = (int)($args['acctid'] ?? 0);
			if ($target < 1) break;
			$useralign = get_align($target);
			if ($useralign >= $goodalign) output("`^Alignment: %s`n",$good);
			if ($useralign <= $evilalign) output("`^Alignment: %s`n",$evil);
			if ($useralign > $evilalign && $useralign < $goodalign) output("`^Alignment: %s`n", $neutral);
			break;
		case "battle-victory":
			$type = (string)($options['type'] ?? '');
			if ($type == "pvp" && get_module_setting("pvp")){
				$ual = get_align();
				$victim = (int)($badguy['acctid'] ?? 0);
				$al = ($victim > 0) ? get_align($victim) : alignment_midpoint();
				if ($al > $goodalign && $ual < $evilalign){
					$new = (int)round($session['user']['level']/2);
					output("`n`bYou have smote a good person, and as your are evil... it makes you more evil.`b`0`n");
					align(-$new);
				}elseif($al < $evilalign && $ual > $goodalign){
					$new = (int)round($session['user']['level']/2);
					output("`n`bYou have destroyed an evil person, and as you are good... it makes you more good.`b`0`n");
					align($new);
				}else{
					switch (e_rand(1,2)){
						case 1:
							$new = (int)round($session['user']['level']/3);
							output("`n`bYou have destroyed a person... strangely, it makes you more good.`b`0`n");
							align($new);
							break;
						case 2:
							$new = (int)round($session['user']['level']/3);
							output("`n`bYou have destroyed a person... strangely, it makes you more evil.`b`0`n");
							align(-$new);
							break;
						}
					}
			}
			// 'travel' is the Cities module's fight type; Resurrection has no Cities module, so that half never fires.
			if ($type == 'forest' || $type == 'travel'){
				$id = (int)($badguy['creatureid'] ?? 0);
				$al = get_module_objpref("creatures",$id,"al","alignment");
				if ($al !== null && $al != ""){
					align((int)$al);
				}
			}
			break;
	}
	return $args;
}
