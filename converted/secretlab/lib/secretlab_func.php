<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

// The bottles' names, for the buttons' text alternatives (1.1.2 named them in the nav: Blue, Green, Yellow, Red,
// Orange, Violet).
function secretlab_jarnames(){
	return array(1=>"Blue", 2=>"Green", 3=>"Yellow", 4=>"Red", 5=>"Orange", 6=>"Violet");
}

// The picture and the six bottles. 1.1.2 made each bottle a GET link (and a nav); adding a chemical changes the
// player's mix, so each bottle is now a button in a POST form with the game's one-use action token. $start marks the
// first bottle of a visit, which also stirs the jars (1.1.2 did that when the lab page opened).
function secretlab_dodisplay($main, $start=false){
	global $session;
	$context = (string)$session['user']['acctid'].":".(int)get_module_pref('mix', 'secretlab');
	$display = resurrection_presentation("center")."<table><tr><td colspan=\"6\">";
	$display .= "<img src=\"./images/".htmlspecialchars($main, ENT_QUOTES, 'UTF-8')."\" width=\"288\" height=\"215\" alt=\"\"></td>";
	$display .= "</tr><tr>";
	foreach (secretlab_jarnames() as $i => $color) {
		$url = "runmodule.php?module=secretlab&op=jar".$i.($start ? "&start=1" : "");
		$label = htmlspecialchars(sprintf_translate("Add %s Chemical", translate_inline($color)), ENT_QUOTES, 'UTF-8');
		// All six forms carry the same intent (one per scope); the bottle is in the address.
		$display .= "<td>".resurrection_content_form($url, 'secretlab', $context, resurrection_presentation('inline-form'))
			."<button type=\"submit\"".resurrection_presentation('link-button')." title=\"".$label."\">"
			."<img src=\"./images/secret_lab_jar".$i.".gif\" width=\"48\" height=\"108\" alt=\"".$label."\"></button></form></td>";
	}
	$display .= "</tr></table></div>";
	output("`b`cMix a Potion!`c`b`n");
	rawoutput($display);
	output("`c`b`@Click a bottle to add that potion to the base.`b`c`n");
}

function secretlab_nonavdisplay($main){
	$display = resurrection_presentation("center")."<table><tr><td colspan=\"6\">";
	$display .= "<img src=\"./images/".htmlspecialchars($main, ENT_QUOTES, 'UTF-8')."\" width=\"288\" height=\"215\" alt=\"\"></td>";
	$display .= "</tr><tr>";
	for ($i = 1; $i <= 6; $i++) {
		$display .= "<td><img src=\"./images/secret_lab_jar".$i.".gif\" width=\"48\" height=\"108\" alt=\"\"></td>";
	}
	$display .= "</tr></table></div>";
	output("`b`cMix a Potion!`c`b`n");
	rawoutput($display);
}

function secretlab_bigtext($text){
	rawoutput("<big>");
	$text = translate_inline($text);
	output_notl($text);
	rawoutput("</big>");
}

// 1.1.2's op=smallexplode and op=explode pages, which the third bottle redirected to; now shown by that bottle's page.
function secretlab_explode($small){
	global $session;
	output("`b`cSecret Laboratory!`c`b`n");
	$display = resurrection_presentation("center")."<img src=\"./images/secret_lab_explode.gif\" width=\"288\" height=\"215\" alt=\"\"></div>";
	rawoutput($display);
	secretlab_bigtext("`c`bOooops!`b`c");
	if ($small){
		$session['user']['hitpoints'] = (int)round($session['user']['hitpoints'] * .05);
		addnav("Continue","forest.php");
	}else{
		$session['user']['hitpoints'] = 0;
		$session['user']['alive'] = 0;
		if (is_module_active("morgue")){
			$diedhow = translate_inline(" - Blown up in the secret laboratory");
			set_module_pref("died",$diedhow,"morgue");
			set_module_pref("killdate",date("Y-m-D h:m:s"),"morgue");
		}
		addnav("Continue","shades.php");
	}
}
