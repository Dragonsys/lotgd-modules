<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function addpayment_getmoduleinfo(){
	$info = array(
		"name"=>"Additional Payment Methods",
		"version"=>"2.1.0",
		"author"=>"`!`bRolland`b`0<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"allowanonymous"=>true,
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addpayment/addpayment.zip",
		"settings"=>array(
			"Addition Payment Methods,title",
			"name"=>"Name:,text|",
			"street"=>"Street and house number:,text|",
			"town"=>"Town/City:,text|",
			"state"=>"State/County:,text|",
			"code"=>"Postal/Zip Code:,text|",
			"country"=>"Country:,text|",
		),
	);
	return $info;
}
function addpayment_install(){
	module_addhook("footer-lodge");
	module_addhook("scene");
	return true;
}
function addpayment_uninstall(){
	return true;
}
function addpayment_dohook($hookname,$args){
	switch($hookname){
		case "scene":
			if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'addpayment') {
				$args['file'] = 'assets/addpayment/scene.webp';
				$args['alt'] = translate_inline("Hunter's Lodge: Additional Payment Methods");
			}
			break;
		case "footer-lodge":
			addnav("Other Info");
			addnav("Additional Payment Methods","runmodule.php?module=addpayment");
		break;
	}
	return $args;
}
function addpayment_run(){
page_header("Additional Payment Methods");
$name=get_module_setting("name");
$street=get_module_setting("street");
$town=get_module_setting("town");
$state=get_module_setting("state");
$code=get_module_setting("code");
$country = get_module_setting("country");
output("`&If you dont have access to a paypal account or credit card you can donate through the mail. `n`nJust send a check or cash to:`n`n");
output("%s,`n",sanitize($name));
output("%s,`n",sanitize($street));
output("%s,`n",sanitize($town));
output("%s,`n",sanitize($state));
output("%s,`n",sanitize($code));
output("%s,`n`n",sanitize($country));
output("`&Also make sure its clear who the payment is from, make sure you include your username. Please be patient with manual donations, %s will give you the points as soon as they recieve your donation, but this may take a while.",sanitize($name));
addnav("Back to Lodge","lodge.php");
page_footer();
}
