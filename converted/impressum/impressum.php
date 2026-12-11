<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

/*
Idee und Umsetzung von Sir Arvex; © 2005
Erstmalig auf Anagromataf.de erschienen
Bugs und Fehler an arvex@anagromataf.de
*/

require_once("lib/http.php");
require_once("lib/sanitize.php");

function impressum_getmoduleinfo(){
	$info = array(
		"name"=>"Legal Notice",
		"version"=>"2.0.1",
		"author"=>"`)Arvex`0<br>Converted by Eric Baugh",
		"allowanonymous"=>true,
		"category"=>"Informative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/impressum/impressum.zip",
		"settings"=>array(
			"Legal Notice,title",
				"vorname"=>"Operator's first name|",
				"nachname"=>"Operator's last name|",
				"straße"=>"Street|",
				"hausnr"=>"House number|",
				"plz"=>"Postcode|",
				"wohnort"=>"Town or city|",
				"These details must be correct: a false legal notice can break the law,note",
			"Contact details,title",
				"teleanz"=>"Show the operator's phone number,bool|0",
				"tele"=>"Operator's phone number (shown as written: include the country code),text|",
				"email"=>"Operator's email address|",
				"icqanz"=>"Show the ICQ number,bool|1",
				"icq"=>"ICQ number,text|",
				"pseu"=>"Operator's pseudonym|",
			"Second responsible person,title",
				"mivorhanden"=>"Is there a second responsible person?,bool|1",
				"mivorname"=>"Second person's first name|",
				"minachname"=>"Second person's last name|",
				"mistraße"=>"Street|",
				"mihausnr"=>"House number|",
				"miplz"=>"Postcode|",
				"miwohnort"=>"Town or city|",
				"miemail"=>"Second person's email address|",
				"These details must be correct: a false legal notice can break the law,note",
			"Responsibility and disclaimer,title",
				"verantwortlich"=>"Heading above the person responsible for the content|Responsible for the content:",
				"yor"=>"Show a disclaimer?,bool|1",
				"haftung"=>"Disclaimer,textarea|Disclaimer: Despite careful checks of the content we accept no liability for texts written by other players. The operators of linked sites are solely responsible for their content.",
		),
	);
	return $info;
}

function impressum_install(){
	module_addhook("index");
	return true;
}

function impressum_uninstall(){
	return true;
}

function impressum_dohook($hookname, $args){
	switch ($hookname){
		case "index":
		addnav("Legal Notice","runmodule.php?module=impressum");
		break;
	}
	return $args;
}

/** A setting shown as plain text: colour and format codes taken out (output() escapes the HTML). */
function impressum_value(string $setting): string {
	return full_sanitize((string)get_module_setting($setting, "impressum"));
}

function impressum_run(){
	$op = (string)httpget('op');
	if ($op==""){
		impressum_page();
	}
	page_footer();
}

// Formerly modules/arvex/impressum/impressum_run.php
function impressum_page(){
	page_header("Legal Notice");
		addnav("LotGD");
		addnav("Login Page","home.php");
		if (is_module_active('rassenbesch')) {
			addnav("Other");
			addnav("Race List","runmodule.php?module=rassenbesch");
		}
		if (is_module_active('rules')) {
			addnav("Other");
			addnav("Rules of This World","runmodule.php?module=rules&from=impressum");
		}

		$vorname = impressum_value("vorname");
		$nachname = impressum_value("nachname");

		output("`n`n`@`c`bLegal Notice`b`c`n`n");
		output("`b`QServer operator`b`n");
		output("`7%s %s`n",$vorname,$nachname);
		output("%s %s`n",impressum_value("straße"),impressum_value("hausnr"));
		output("%s %s`n`n",impressum_value("plz"),impressum_value("wohnort"));
		output("`b`QContact`b`n");
		if ((int)get_module_setting("teleanz", "impressum") == 1) {
			output("`7Phone: %s`n",impressum_value("tele"));
		}

		output("Email: %s`n",impressum_value("email"));

		if ((int)get_module_setting("icqanz", "impressum") == 1) {
			output("ICQ#: %s`n",impressum_value("icq"));
		}

		output("Pseudonym: %s`n`n",impressum_value("pseu"));

		if ((int)get_module_setting("mivorhanden", "impressum") == 1) {
			output("`b`qSecond responsible person`b`n");
			output("`)%s %s`n",impressum_value("mivorname"),impressum_value("minachname"));
			output("%s %s`n",impressum_value("mistraße"),impressum_value("mihausnr"));
			output("%s %s`n`n",impressum_value("miplz"),impressum_value("miwohnort"));
			output("Email: %s`n`n",impressum_value("miemail"));
		}

		output_notl("`@%s`n",impressum_value("verantwortlich"));
		output("%s %s (address as above)`n`n",$vorname,$nachname);

		if ((int)get_module_setting("yor", "impressum") == 1) {
			output_notl("%s",(string)get_module_setting("haftung", "impressum"));
		}
}
