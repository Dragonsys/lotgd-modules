<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function welcomemail_getmoduleinfo(){
	$info = array(
		"name"=>"Welcome Mail",
		"version"=>"2.0.1",
		"author"=>"`2Oliver Brendel`0<br>Converted by Eric Baugh",
		"category"=>"Mail",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/welcomemail/welcomemail.zip",
		"settings"=>array(
			"Welcome Mail - Settings,title",
			"subject"=>"Subject of the welcome mail,text|Welcome to the realm!",
			"body"=>"Text of the welcome mail (colour codes allowed),textarea|`\$Welcome to the realm!`n`n`jAfter your first few clicks and the welcome message, here are a few things you might want to know:`n`n`4* Petition the staff if you find game errors, odd codes or any other problem.`n`j* Read the FAQ for answers to the most common questions.`n`n`2Enjoy playing!`n`kThe Staff",
		),
	);
	return $info;
}

function welcomemail_install(){
	module_addhook("process-create");
	return true;
}

function welcomemail_uninstall(){
	return true;
}

function welcomemail_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "process-create":
			$subject = translate_mail(array((string)get_module_setting("subject","welcomemail")),0);
			$text=translate_mail(array((string)get_module_setting("body","welcomemail")),0);
			require_once("lib/systemmail.php");
			try {
				systemmail((int)($args['acctid'] ?? 0),$subject,$text);
			} catch (\DomainException $error) {
				// The account is already made: a mail the game refuses is logged and skipped, not a failed sign-up page.
				\Resurrection\Http\FailureLog::record($error);
			}

		break;
	}
	return $args;
}

function welcomemail_run(){
}
