<?
$iname = getsetting("innname", LOCATION_INN);
page_header($iname);
output_notl("`c`b");
output($iname);
output_notl("`b`c");
require_once("lib/partner.php");
$partner=get_partner(false);
if ($session['user']['sex']==SEX_MALE) {
	output("`2As you start to approach %s`2, you remember your marriage.`n%s`2 turns around to give you an evil stare.`n%s`2 slaps you, then walks off, as she says, \"`^Who're you married to then.`2\"",$partner,$partner,$partner);
	} else {
	output("As you start to approach %s`2, you remember your marriage.`n%s`2 walks over to give you the evil eye.`n%s`2 whispers an evil song to you, then walks off, as he says, \"`^Who're you married to then.`2\"",$partner,$partner,$partner);
}
marriage_flirtdec();
addnav("Return");
addnav("I?Return to the Inn","inn.php");
villagenav();
page_footer();
?>