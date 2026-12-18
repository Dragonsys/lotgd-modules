<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function petition_antispam_getmoduleinfo()
{
	$info = array(
		"name"=>"Petition Antispam",
		"description"=>"Stop spam petitions from people not logged in.",
		"version"=>"1.0.1",
		"author"=>"MarcTheSlayer<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/petition_antispam/petition_antispam.zip",
		"settings"=>array(
			"Settings,title",
				"length"=>"Length of antispam code string (4 to 64):,int,4,64|20",
				"playerspam"=>"Players must also enter the antispam code?,bool|0",
				"spamfile"=>"Check petition text against spam words file (inside the game folder):,text",
				"eg: './modules/spamwords.txt' or './spamdictionary.txt',note",
				"Search the web for files containing spam words/phrases or enter your own below.,note",
				"spamwords"=>"Enter words/phrases to block separated by a comma:,textarea",
		),
	);
	return $info;
}

function petition_antispam_install()
{
	module_addhook('addpetition');
	module_addhook('petitionform');
	return TRUE;
}

function petition_antispam_uninstall()
{
	return TRUE;
}

// The length of the code, always 4 to 64 whatever was stored.
function petition_antispam_length()
{
	$length = (int)get_module_setting('length','petition_antispam');
	if( $length < 1 ) $length = 20;
	return max(4, min(64, $length));
}

function petition_antispam_dohook($hookname,$args)
{
	global $session;

	if( !empty($session['user']['loggedin']) && (int)get_module_setting('playerspam','petition_antispam') === 0 ) return $args;

	switch( $hookname )
	{
		case 'addpetition':
			// The code the form showed is kept in the session (the game drops every field it does not know from the petition,
			// so the typed code is read from the posted form itself).
			$state = $session['petition_antispam'] ?? array();
			if( !is_array($state) ) $state = array();
			$first = is_string($state['first'] ?? NULL) ? $state['first'] : '';
			$second = is_string($state['second'] ?? NULL) ? $state['second'] : NULL;
			// To try and stop spammers simply clicking the back button on their browser and submitting again and again.
			// Save the code again so it can be compared with the next petition's code.
			if( $second !== NULL && $second === $first )
			{
				$args['cancelpetition'] = TRUE;
				$args['cancelreason'] = translate_inline('That code has been used before. This petition has been cancelled.');
				break;
			}
			$session['petition_antispam']['second'] = $first;
			// Has the code been entered correctly?
			$typed = $_POST['codelength'] ?? '';
			$typed = is_string($typed) ? trim($typed) : '';
			if( $first === '' || !hash_equals($first, $typed) )
			{
				$args['cancelpetition'] = TRUE;
				$args['cancelreason'] = translate_inline('You failed to enter the code string correctly. This petition has been cancelled.');
				break;
			}
			$description = (string)($args['description'] ?? '');
			// Does the petition contain any admin entered spam words?
			$spam = petition_antispam_searchstring(petition_antispam_wordlist((string)get_module_setting('spamwords','petition_antispam')), $description);
			if( $spam === FALSE )
			{
				// Does the petition contain any spam words that are inside the file?
				$spam = petition_antispam_searchstring(petition_antispam_filewords((string)get_module_setting('spamfile','petition_antispam')), $description);
			}
			if( $spam !== FALSE )
			{
				// The word is shown to the player: no colour codes or format characters from the list are passed on.
				$shown = str_replace(array('`','%'), array("'",''), $spam);
				$args['cancelpetition'] = TRUE;
				$args['cancelreason'] = sprintf_translate('`#A word/phrase in this petition was found to be spam related`n`@`b%s`b`n`#This petition has been cancelled.', $shown);
			}
		break;

		case 'petitionform':
			$length = petition_antispam_length();
			$string = petition_antispam_randomstring($length);
			// A visitor who is not signed in has no session unless one is asked for; the code must reach the next request.
			resurrection_session_keep();
			$session['petition_antispam'] = array('first'=>$string);
			output('`n`7Please verify that you\'re not a bot by copying and pasting the following code string into the box below.`n`b`&%s`0`b`n', $string);
			rawoutput('<input type="text" name="codelength" id="petition-antispam-code" aria-label="'.htmlspecialchars(translate_inline('Code string'), ENT_QUOTES, 'UTF-8').'" value="" size="'.$length.'" maxlength="'.$length.'" autocomplete="off" /><br />');
		break;
	}

	return $args;
}

// The words of the setting: separated by commas or line breaks, trimmed, empty entries dropped (an empty word would match every petition).
function petition_antispam_wordlist($text)
{
	$words = array();
	foreach( preg_split('/[,\r\n]+/', (string)$text) as $word )
	{
		$word = trim($word);
		if( $word !== '' ) $words[] = $word;
	}
	return $words;
}

// The words of the spam file: one a line. Only a plain file inside the game folder, of at most 1 MB, is read.
function petition_antispam_filewords($path)
{
	$path = trim((string)$path);
	if( $path === '' ) return array();
	$root = realpath(dirname(__DIR__));
	$full = realpath($path[0] === '/' ? $path : $root.'/'.$path);
	if( $root === FALSE || $full === FALSE || !str_starts_with($full, $root.DIRECTORY_SEPARATOR) || !is_file($full) || filesize($full) > 1048576 ) return array();
	$text = file_get_contents($full);
	if( $text === FALSE ) return array();
	$words = array();
	foreach( preg_split('/[\r\n]+/', $text) as $word )
	{
		$word = trim($word);
		if( $word !== '' ) $words[] = $word;
	}
	return $words;
}

function petition_antispam_searchstring($words, $description)
{
	foreach( $words as $word )
	{
		if( str_contains($description, $word) ) return $word;
	}
	return FALSE;
}

function petition_antispam_randomstring($length = 20)
{
	$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$strlen = strlen($characters);
	$randomstring = '';
	for( $i=0; $i<$length; $i++ ) $randomstring .= $characters[e_rand(0, $strlen - 1)];
	return $randomstring;
}
