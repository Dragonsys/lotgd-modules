<?php
function proxyblock_getmoduleinfo(){
	$info = array(
		"name"=>"Proxy Blocker",
		"author"=>"`%Simon Welsh",
		"version"=>"1.1.0",
		"category"=>"Administrative",
		"description"=>"Attempts to stop people logging in from behind a proxy",
		"settings"=>array(
			'Proxy Blocker Settings,title',
			'whitelist'=>'IPs to always allow (comma separated list)?|text',
			'Can also contain partial IPs,note'
		)
	);
	return $info;
}
function proxyblock_install(){
	debug("Installing module proxyblock.");
	module_addhook("check-login");
	return true;
}
function proxyblock_uninstall(){
	debug("Uninstalling module.");
	return true;
}
function proxyblock_dohook($hookname, $args){
	switch($hookname){
		case "check-login":
			$ips = explode(',', get_module_setting('whitelist'));
			if(in_array($_SERVER['REMOTE_ADDR'], $ips) || in_array($_SERVER['HTTP_X_FORWARDED_FOR'], $ips)) {
				break;
			}
			$blocks = explode('.', $_SERVER['REMOTE_ADDR']);
			$blocks2 = explode('.', $_SERVER['HTTP_X_FORWARDED_FOR']);
			array_pop($blocks);
			array_pop($blocks2);
			if(in_array(implode('.', $blocks), $ips) || in_array(implode('.', $blocks2), $ips)) {
				break;
			}
			array_pop($blocks);
			array_pop($blocks2);
			if(in_array(implode('.', $blocks), $ips) || in_array(implode('.', $blocks2), $ips)) {
				break;
			}
			array_pop($blocks);
			array_pop($blocks2);
			if(in_array(implode('.', $blocks), $ips) || in_array(implode('.', $blocks2), $ips)) {
				break;
			}
			if(isset($_SERVER['HTTP_X_FORWARDED_FOR']) && $_SERVER['REMOTE_ADDR'] != $_SERVER['HTTP_X_FORWARDED_FOR']) {
				proxyblock_doblock();
			}
			if(version_compare('4.3.11', PHP_VERSION) == 1 || !function_exists('mhash')) {
				break;
			}
			@include_once 'Net/DNSBL.php';
			if(!class_exists('Net_DBLS')) {
				set_include_path(get_include_path() . PATH_SEPARATOR . dirname(__FILE__) . 'proxyblock/classes');
				include_once 'Net/DNSBL.php';
			}
			$checker = new Net_DNSBL();
			$checker->setBlacklists(array_merge($checker->getBlacklists(), array('proxies.dnsbl.sorbs.net', 'list.dsbl.org', 'multihop.dsbl.org')));
			if($checker->isListed($_SERVER['REMOTE_ADDR'])) {
				proxyblock_doblock();
			}
			break;
	}
	return $args;
}

function proxyblock_doblock() {
	global $session;
	$session['message'] .= "You appear to be coming from behind a proxy. This has been disallowed by the site administrator.";
	tlschema();
	header("Location: index.php");
	exit();
}
