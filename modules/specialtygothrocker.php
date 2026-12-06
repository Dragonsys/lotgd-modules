<?php function specialtygothrocker_getmoduleinfo(){
$info = array(
"name" => "Specialty - Goth Rocker",
"author" => "Justin (Diego) Holland based on Lunarian Powers by Zena Silverwinds`0",
"version" => "1.0",
"download" => "specialtygothrocker.zip",
"description"=>"Calling on the power of the greatest rock legends of all time.",
"vertxtloc"=>"E:",
"category" => "Specialties",
"settings"=> array(
"Specialty - Goth Rocker Settings,title",
"mindk"=>"How many DKs do you need before the specialty is available?,int|10",
"cost"=>"How many points do you need before the specialty is available?,int|0",
),
"prefs" => array(
"Specialty - Goth Rocker Skills User Prefs,title",
"skill"=>"Skill points in Gother Rocker Skills,int|0",
"uses"=>"Uses of Goth Rocker Skills allowed,int|0",
),
);
return $info;
}

function specialtygothrocker_install(){
$specialty="GR";
module_addhook("apply-specialties");
module_addhook("choose-specialty");
module_addhook("dragonkill");
module_addhook("fightnav-specialties");
module_addhook("incrementspecialty");
module_addhook("newday");
module_addhook("pointsdesc");
module_addhook("set-specialty");
module_addhook("specialtycolor");
module_addhook("specialtymodules");
module_addhook("specialtynames");
return true;
}

function specialtygothrocker_uninstall(){
$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='GR'";
db_query($sql);
return true;
}

function specialtygothrocker_dohook($hookname,$args){
global $session,$resline;
tlschema("fightnav");

$spec = "GR";
$name = "Goth Rocker";
$ccode = "`7";
$cost = get_module_setting("cost");
$op69 = httpget('op69');

switch ($hookname) {

case "apply-specialties":
$skill = httpget('skill');
$l = httpget('l');
if ($skill==$spec){
if (get_module_pref("uses") >= $l){
switch($l){
case 1:
apply_buff('GR1', array(
"startmsg"=>"You take your guitar in hand and you play a overpowering power cord.",
"name"=>"Power Cord",
"rounds"=>"3",
"wearoff"=>"Your power cord rings out in the forest and fades.",
"lifetap"=>"1.9",
"atkmod"=>2.5,
"defmod"=>2.9,
"regen"=>round($session['user']['level']+1),
"effectmsg"=>"The power cord rings loudly through the forest and defense and enables you to heal yourself.",
"schema"=>"specialtygothrocker"
));
break;
case 2:
apply_buff('GR2', array(
"startmsg"=>"Using your knowledage of rock, you weaken {badguy} extensively.",
"name"=>"Demonic Riff",
"rounds"=>"15",
"wearoff"=>"{badguy} covers it's hears to get rid of the demonic sound.",
"badguydefmod"=>"0",
"effectmsg"=>"With your demonic riff, {badguy} can barely move, amazed by your kills as a rocker.",
"maxbadguydamage"=>round($session['user']['level']/2,0)+0,
"schema"=>"specialtygothrocker"
));
break;
case 3:
apply_buff('GR3', array(
"startmsg"=>"You raise you fist in the air, and slam on your guitar makeing your amp blast out through the forest shaking {badguy}.",
"name"=>"Blasting Amp",
"rounds"=>"7",
"wearoff"=>"The amp sounds and suddenly goes mute leaving the {badguy} uneffected.",
"damageshield"=>"25",
"effectmsg"=>"The amp sound wave hits {badguy} with it's power for {damage} damage",
"minioncount"=>round($session['user']['level']/2)+7,
"maxbadguydamage"=>round($session['user']['level']/2,0)+0,
"schema"=>"specialtygothrocker"
));
break;
case 5:
apply_buff('GR5', array(
"startmsg"=>"You play another power cord combing all of your skills calling upon the power of the legends of rock and hitting {badguy} with your distortion cord .",
"name"=>"Distortion",
"rounds"=>"3",
"wearoff"=>"The Distortion setting on your amp was to low and leaves the {badguy} unphased.",
"damageshield"=>"1.6",
"lifetap"=>"1.3",
"regen"=>$session['user']['level']+500,
"atkmod"=>"51",
"defmod"=>"55",
"badguydefmod"=>"0",
"effectmsg"=>"You play another power cord combing all of your skills calling upon the power of the legends of rock and our amp's distortion sit high yu blast{badguy} for (damage) damage.",
"minioncount"=>round($session['user']['level']/2)+9,
"maxbadguydamage"=>round($session['user']['level']/2,0)+0,
"schema"=>"specialtygothrocker"
));
break;
}
set_module_pref("uses", get_module_pref("uses") - $l);
}else{
apply_buff('GR0', array(
"startmsg"=>"Your attempt to play your guitar failed it was not plugged in!",
"rounds"=>1,
"schema"=>"specialtygothrocker"
));
}
}
break;

case "choose-specialty":
if ($session['user']['dragonkills']>=get_module_setting("mindk")) {
if ($session['user']['specialty'] == "" ||
$session['user']['specialty'] == '0') {
addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
$t1 = translate_inline("You loved rock and roll ever sense you were a child, so you practiced and practiced and now you are a gothrocker.");
$t2 = appoencode(translate_inline("$ccode$name`0"));
rawoutput("$t1 ($t2)
");
addnav("","newday.php?setspecialty=$spec$resline");
}
}
break;
case "dragonkill":
set_module_pref("uses", 0);
set_module_pref("skill", 0);
break;
case "fightnav-specialties":
$uses = get_module_pref("uses");
$script = $args['script'];
if ($uses > 0) {
addnav(array("%s%s (%s points)`0", $ccode, translate_inline($name), $uses), "");
addnav(array("%s &#149; Power Cord`7 (%s)`0", $ccode, 1), 
$script."op=fight&skill=$spec&l=1", true);
}
if ($uses > 1) {
addnav(array("%s &#149; Demonic Sound`7 (%s)`0", $ccode, 2),
$script."op=fight&skill=$spec&l=2",true);
}
if ($uses > 2) {
addnav(array("%s &#149; Blasting Amp`7 (%s)`0", $ccode, 3),
$script."op=fight&skill=$spec&l=3",true);
}
if ($uses > 4) {
addnav(array("%s &#149; Distortion`7 (%s)`0", $ccode, 5),
$script."op=fight&skill=$spec&l=5",true);
}
break;

case "incrementspecialty":
if($session['user']['specialty'] == $spec) {
$new = get_module_pref("skill") + 1;
set_module_pref("skill", $new);
$c = $args['color'];
$name=translate_inline($name);
output("`n%sYou gain a level in `&%s%s to `#%s%s!",
$c, $name, $c, $new, $c);
$x = $new % 3;
if ($x == 0){
output("`n`^You gain an extra use point!`n");
set_module_pref("uses", get_module_pref("uses") + 1);
}else{
if (3-$x == 1) {
output("`n`^Only 1 more skill level until you gain an extra use point!`n");
} else {
output("`n`^Only %s more skill levels until you gain an extra use point!`n", (3-$x));
}
}
output_notl("`0");
}
break;

case "newday":
$bonus = getsetting("specialtybonus", 1);
if($session['user']['specialty'] == $spec) {
$name=translate_inline($name);
if ($bonus == 1) {
output("`n`2For being interested in %s%s`2, you receive `^1`2 extra `&%s%s`2 use for today.`n",$ccode,$name,$ccode,$name);
} else {
output("`n`2For being interested in %s%s`2, you receive `^%s`2 extra `&%s%s`2 uses for today.`n",$ccode,$name,$bonus,$ccode,$name);
}
}
$amt = (int)(get_module_pref("skill") / 3);
if ($session['user']['specialty'] == $spec) $amt++;
set_module_pref("uses", $amt);
break;

case "pointsdesc":
$cost = get_module_setting("cost");
if ($cost > 0){
$args['count']++;
$format = $args['format'];
$str = translate("The Goth Rocker Specialty is availiable upon reaching %s Dragon Kills and %s points.");
$str = sprintf($str, get_module_setting("mindk"),$cost);
}
output($format, $str, true);
break;

case "set-specialty":
if($session['user']['specialty'] == $spec) {
page_header($name);
$session['user']['donationspent'] = $session['user']['donationspent'] + $cost;
output("`7You loved rock and roll ever sense you were a child, so you practiced and practiced and now you are a gothrocker. ");
}
break;

case "specialtycolor":
$args[$spec] = $ccode;
break;

case "specialtymodules":
$args[$spec] = "specialtygothrocker";
break;

case "specialtynames":
$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
if ($session['user']['superuser'] & SU_EDIT_USERS || $session['user']['dragonkills'] >= get_module_setting("mindk") || get_module_setting("cost") <= $pointsavailable){
$args[$spec] = translate_inline($name);
}
break;

}
return $args;
}

function specialtygothrocker_run(){
}

 
?>
