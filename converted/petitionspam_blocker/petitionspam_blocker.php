<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready
function petitionspam_blocker_getmoduleinfo(){
	$message = "It looks like you are a spam bot.  Sorry, we don't like that sort around here.  If you're not actually a spam bot, please re-submit your petition using a different web browser (since your browser didn't submit this form correctly).";
	// The four field settings start empty: the module fills each with a random value of its own the first time the form is shown,
	// and keeps it (a default made at random here would be a new one on every call).
	$info = array(
		"name"=>"Spam blocker - petition.php",
		"version"=>"2.0.1",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/petitionspam_blocker/petitionspam_blocker.zip",
		"settings"=>array(
			'hidden_reqname'=>"Name of hidden field which must be populated (letters and digits; empty = a new random one),string,64|",
			'hidden_reqvalue'=>"Value of hidden field which must be populated (letters and digits; empty = a new random one),string,64|",
			'hidden_noname'=>"Name of hidden field which must NOT be populated (letters and digits; empty = a new random one),string,64|",
			'hidden_novalue'=>"Value of hidden field which must NOT be populated (letters and digits; empty = a new random one),string,64|",
			'spambottext'=>'Text to be displayed for potential spam bots:,textarea|'.$message,
		)
	);
	return $info;
}

function petitionspam_blocker_install(){
	module_addhook("addpetition");
	module_addhook("petitionform");

	return true;
}

function petitionspam_blocker_uninstall(){
	return true;
}

// The four field settings. One that is empty, or holds anything but letters and digits (8 to 64 of them), is replaced by a new
// random one and stored, so the form and the check always read the same values.
function petitionspam_blocker_fields(){
	$fields = array();
	foreach (array('hidden_reqname', 'hidden_reqvalue', 'hidden_noname', 'hidden_novalue') as $key){
		$value = (string)get_module_setting($key, "petitionspam_blocker");
		if (!preg_match('/\A[A-Za-z0-9]{8,64}\z/', $value)){
			$value = 'f'.bin2hex(random_bytes(15));
			set_module_setting($key, $value, "petitionspam_blocker");
		}
		$fields[$key] = $value;
	}
	// The two names must differ, or the check could never pass.
	if ($fields['hidden_reqname'] === $fields['hidden_noname']){
		$fields['hidden_noname'] = 'f'.bin2hex(random_bytes(15));
		set_module_setting('hidden_noname', $fields['hidden_noname'], "petitionspam_blocker");
	}
	return $fields;
}

function petitionspam_blocker_dohook($hookname,$args){
	switch($hookname){
	case "petitionform":
		$fields = petitionspam_blocker_fields();
		$input1 = "<input name='".$fields['hidden_reqname']."' value='".$fields['hidden_reqvalue']."' tabindex='-1' autocomplete='off'>";
		//disabled fields are not submitted with the form
		$input2 = "<input name='".$fields['hidden_noname']."' value='".$fields['hidden_novalue']."' tabindex='-1' autocomplete='off' disabled>";
		if (e_rand(0,1)){
			$input3 = $input2;
			$input2 = $input1;
			$input1 = $input3; // the two swap places, so the disabled field is first half of the time
		}
		// The block is hidden with the hidden attribute (no inline style is allowed).
		rawoutput("<div hidden><p><b>".htmlspecialchars(translate_inline("Please note, do not change these fields"), ENT_QUOTES, 'UTF-8')."</b>, ".
				htmlspecialchars(translate_inline("they are an anti-spam measure.  Most users will not see them; if you are seeing them though, then you're using a browser that doesn't recognize the attributes we use to hide them.  That's ok, just don't change their values!"), ENT_QUOTES, 'UTF-8').
				"<br>".$input1.$input2."</p></div>");
		break;
	case "addpetition":
		// The game keeps only the fields it knows in the petition, so the hidden fields are read from the posted form itself.
		$fields = petitionspam_blocker_fields();
		$required = $_POST[$fields['hidden_reqname']] ?? null;
		if (!is_string($required) || !hash_equals($fields['hidden_reqvalue'], $required) || array_key_exists($fields['hidden_noname'], $_POST)){
			$args['cancelpetition'] = true;
			$args['cancelreason'] = (string)get_module_setting("spambottext", "petitionspam_blocker");
		}
		break;
	}
	return $args;
}
