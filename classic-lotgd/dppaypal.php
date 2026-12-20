<?php
function dppaypal_getmoduleinfo(){
	$info = array(
		"name"=>"DP PayPal Button",
		"author"=>"`%Simon Welsh",
		"version"=>"1.1.0",
		"category"=>"Administrative",
		"description"=>"Adds a PayPal button for DP",
	);
	return $info;
}
function dppaypal_install(){
	debug("Installing module dppaypal.");
	module_addhook("everyfooter");
	return true;
}
function dppaypal_uninstall(){
	debug("Uninstalling module.");
	return true;
}
function dppaypal_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "everyfooter":
			if(!isset($args['paypal'])) {
				$args['paypal'] = array();
			}
			if(!is_array($args['paypal'])) {
				$args['paypal'] = array($args['paypal']);
			}
			if(!isset($session['user']['name'])) $session['user']['name'] = "";
			if(!isset($session['user']['login'])) $session['user']['login'] = "";
			$args['paypal'][] = "<div style='text-align: center;'>\n";
			$args['paypal'][] = "<form action=\"https://www.paypal.com/cgi-bin/webscr\" method=\"post\" target=\"_blank\">\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"cmd\" value=\"_xclick\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"business\" value=\"derbugmeister@shaw.ca\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"item_name\" value=\"Legend of the Green Dragon DP Donation from " . full_sanitize($session['user']['name']) ."\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"item_number\" value=\"" . htmlentities($session['user']['login'], ENT_COMPAT, getsetting("charset", "ISO-8859-1")).":".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'] ."\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"no_shipping\" value=\"1\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"notify_url\" value=\"http://dragonprimelogd.net/payment.php\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"cn\" value=\"Your Character Name\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"cs\" value=\"1\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"currency_code\" value=\"USD\" />\n";
			$args['paypal'][] = "<input type=\"hidden\" name=\"tax\" value=\"0\" />\n";
			$args['paypal'][] = "<input type=\"image\" src=\"modules/dppaypal/paypal.gif\" border=\"0\" name=\"submit\" alt=\"Donate!\" />\n";
			$args['paypal'][] = "</form>\n";
			$args['paypal'][] = '</div>';
		break;
	}
	return $args;
}
