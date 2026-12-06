<?php
function specialty_whitelighterskills_getmoduleinfo(){
$info = array(
"name" => "Specialty - Whitelighter Skills",
"author" => "Justin (Diego) Holland`0 - Built with Module Builder by `3Lonny Luberts`0",
"version" => "1.0",
"download" => "specialty_whitelighterskills.zip",
"description"=>"This Module is for the Race Whitelighter.",
"vertxtloc"=>"",
"category" => "Specialties",
"settings"=> array(
"Specialty - Whitelighter Skills Settings,title",
"mindk"=>"How many DKs do you need before the specialty is available?,int|10",
"cost"=>"How many points do you need before the specialty is available?,int|0",
),
"prefs" => array(
"Specialty - Whitelighter Skills Skills User Prefs,title",
"skill"=>"Skill points in Whitelighter Skills Skills,int|0",
"uses"=>"Uses of Whitelighter Skills Skills allowed,int|0",
),
);
return $info;
}

function specialty_whitelighterskills_install(){
$specialty="WS";
module_addhook("apply-specialties");
module_addhook("castlelib");
module_addhook("castlelibbook");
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

function specialty_whitelighterskills_uninstall(){
$sql = "UPDATE " . db_prefix("accounts") . " SET specialty='' WHERE specialty='WS'";
db_query($sql);
return true;
}

function specialty_whitelighterskills_dohook($hookname,$args){
global $session,$resline;
tlschema("fightnav");

$spec = "WS";
$name = "Whitelighter Skills";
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
apply_buff('WS1', array(
"startmsg"=>"You are now able to confuse your opponent by orbing in any place in the blink of an eye.",
"name"=>"Orb",
"rounds"=>"2",
"wearoff"=>"You must wait until it\'s safe again to orb.",
"damageshield"=>"2",
"atkmod"=>"2",
"defmod"=>"2",
"effectmsg"=>"You orb behind {badguy} and cut them down to size.",
"effectnodmg"=>"You orb behiind {badguy} but he catches you and hits you.",
"effectfailmsg"=>"You try to orb behind {badguy} but you grabs you before you can get away.",
"maxbadguydamage"=>round($session['user']['level']/2,0)+2,
"schema"=>"specialty_whitelighterskills"
));
break;
case 2:
apply_buff('WS2', array(
"startmsg"=>"You are now able to heal any living thing of good nature.",
"name"=>"Healin Touch",
"rounds"=>"3",
"wearoff"=>"You have to wait until your energy recharges until you can heal once more.",
"atkmod"=>"3",
"defmod"=>"3",
"effectmsg"=>"You heal yourself, and are able to hit {badguy} with your {weapon}.",
"effectnodmg"=>"You heal yourself, but are to slow and are not able to hit {baguy} in time to caus any damage.",
"effectfailmsg"=>"You try to heal yourself but you are stopped by {badguy}.",
"maxbadguydamage"=>round($session['user']['level']/2,0)+3,
"schema"=>"specialty_whitelighterskills"
));
break;
case 3:
apply_buff('WS3', array(
"startmsg"=>"You are now able to hit your enemies with white orbs.",
"name"=>"White Orb",
"rounds"=>"4",
"wearoff"=>"You will have to wait until your energy recharges until you are able to use your white orbs again.",
"atkmod"=>"4",
"defmod"=>"4",
"effectmsg"=>"You hit {badguy} with a white orb.",
"effectnodmg"=>"You hit {baguy} with a white orb, but it just barley hits him.",
"effectfailmsg"=>"You try to hit {badguy with a white orb, but you miss.",
"maxbadguydamage"=>round($session['user']['level']/2,0)+4,
"schema"=>"specialty_whitelighterskills"
));
break;
case 5:
apply_buff('WS5', array(
"startmsg"=>"You are now, at the level of Whitelighter Elder and are able to use, Lighting.",
"name"=>"Blue Lighting",
"rounds"=>"5",
"wearoff"=>"You are weakened, and have to rest before you can use lighting again.",
"atkmod"=>"5",
"defmod"=>"5",
"effectmsg"=>"You hit {badguy} with your blue ligthing.",
"effectnodmg"=>"You hit {badguy} with your blue lighting, but are not able to maintain the attack.",
"effectfailmsg"=>"You try to hit {badguy} with your blue lighting, but you miss.",
"maxbadguydamage"=>round($session['user']['level']/2,0)+5,
"schema"=>"specialty_whitelighterskills"
));
break;
}
set_module_pref("uses", get_module_pref("uses") - $l);
}else{
apply_buff('WS0', array(
"startmsg"=>"Your attempt to use a skill failed!",
"rounds"=>1,
"schema"=>"specialty_whitelighterskills"
));
}
}
break;
case "castlelib":
if ($op69 == 'tactics'){
output("You sit down and open up .`n");
output("You read for a while... in the time it takes you to read you use up`n");
output("3 Turns.`n`n");
output("`n");
$session['user']['turns']-=3;
set_module_pref('skill',(get_module_pref('skill','specialty_whitelighterskills') + 1),'specialty_whitelighterskills');
set_module_pref('uses', get_module_pref("uses",'specialty_whitelighterskills') + 1,'specialty_whitelighterskills');
addnav("Continue","runmodule.php?module=lonnycastle&op=library");
}
break;
case "castlelibbook":
output(". (3 Turns)`n");
addnav("Read a Book");
addnav("","runmodule.php?module=lonnycastle&op=library&op69=whitelighterskills");
break;

case "choose-specialty":
if ($session['user']['dragonkills']>=get_module_setting("mindk")) {
if ($session['user']['specialty'] == "" ||
$session['user']['specialty'] == '0') {
addnav("$ccode$name`0","newday.php?setspecialty=".$spec."$resline");
$t1 = translate_inline("You always thought you were special, one day you got in a horroible car crash, and went to heaven, where you meet the ones know as the Elders, and they gave you the task of gaurding the innocent, you are now a whitelighter.");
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
addnav(array("%s &#149; Orb`7 (%s)`0", $ccode, 1),
$script."op=fight&skill=$spec&l=1", true);
}
if ($uses > 1) {
addnav(array("%s &#149; Healin Touch`7 (%s)`0", $ccode, 2),
$script."op=fight&skill=$spec&l=2",true);
}
if ($uses > 2) {
addnav(array("%s &#149; White Orb`7 (%s)`0", $ccode, 3),
$script."op=fight&skill=$spec&l=3",true);
}
if ($uses > 4) {
addnav(array("%s &#149; Blue Lighting`7 (%s)`0", $ccode, 5),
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
$str = translate("The Whitelighter Skills Specialty is availiable upon reaching %s Dragon Kills and %s points.");
$str = sprintf($str, get_module_setting("mindk"),$cost);
}
output($format, $str, true);
break;

case "set-specialty":
if($session['user']['specialty'] == $spec) {
page_header($name);
$session['user']['donationspent'] = $session['user']['donationspent'] + $cost;
output("`7You are now a whitelighter. ");
}
break;

case "specialtycolor":
$args[$spec] = $ccode;
break;

case "specialtymodules":
$args[$spec] = "specialty_whitelighterskills";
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

function specialty_whitelighterskills_run(){
}

?>
