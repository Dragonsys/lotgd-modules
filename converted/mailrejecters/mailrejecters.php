<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }


function mailrejecters_getmoduleinfo(){
	$info = array(
		"name"=>"Mail Rejecters Notice",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Mail",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mailrejecters/mailrejecters.zip",
		"settings"=>array(
			"Mail Rejecters Notice - Settings,title",
			"text"=>"Text to show on the character creation form (colour codes allowed),textarea|`2Some mail providers reject mail from game servers or move it to the spam folder. Please use an address whose mail you can read and check your spam folder for mail from this game.`0",
			),

		);
	return $info;
}

function mailrejecters_install(){
	module_addhook("create-form");
	return true;
}

function mailrejecters_uninstall() {

	return true;
}


function mailrejecters_dohook($hookname, $args){
	switch ($hookname)	{
		case "create-form":
			$ext=(string)get_module_setting('text','mailrejecters');
			if (trim($ext) === '') break;
			output_notl("`n%s`n", str_replace(array("\r\n","\r","\n"),"`n",$ext));
			break;
	}
	return $args;
}

function mailrejecters_run(){

}
