<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function domain_move_getmoduleinfo(){
	$info = array(
		"name"=>"Domain Has Moved Notifier",
		"version"=>"2.0.1",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/domain_move/domain_move.zip",
		"settings"=>array(
			"Domain Has Moved Notifier Settings,title",
			"The moved page shows only while one of the two lists below is filled in and the address a visitor used fails it. A regular expression is matched against http://HOST/ followed by the request path.,note",
			"valid_list"=>"RegExp of valid domain names (if set an address that does not match it is a moved one),string,255|",
			"invalid_list"=>"RegExp of invalid domain names (an address that matches it is a moved one),string,255|",
			"dest_url"=>"Actual value for live server (the full address of the new site),string,255|",
			"message"=>"Message to display,textarea|Please update your bookmarks."
		),
	);
	return $info;
}

function domain_move_install(){
	module_addhook("header-home");
	return true;
}

function domain_move_uninstall(){
	return true;
}

// Whether $pattern (a regular expression written without delimiters) matches $subject. A pattern the engine cannot
// read answers $broken, so a mistake in a setting never stops the home page.
function domain_move_matches($pattern, $subject, $broken){
	try {
		$found = preg_match("/".str_replace("/", "\\/", str_replace("\\/", "/", $pattern))."/", $subject);
	} catch (\Throwable $error) {
		return $broken;
	}
	return $found === false ? $broken : $found === 1;
}

// The new address's host name, in lower case, or '' when the address is not a web address.
function domain_move_dest_host($dest){
	if (!preg_match('~\Ahttps?://~i', $dest)) return '';
	return strtolower((string)parse_url($dest, PHP_URL_HOST));
}

function domain_move_dohook($hookname,$args){
	switch($hookname){
	case "header-home":
		$valid = trim((string)get_module_setting("valid_list"));
		$invalid = trim((string)get_module_setting("invalid_list"));
		$dest = trim((string)get_module_setting("dest_url"));
		$message = (string)get_module_setting("message");
		$host = (string)($_SERVER['HTTP_HOST'] ?? '');
		$url = "http://".$host."/".(string)($_SERVER['REQUEST_URI'] ?? '');
		$fail = false;
		// A list that cannot be read is not held against the visitor.
		if ($valid !== "" && !domain_move_matches($valid, $url, true)) $fail = true;
		if ($invalid !== "" && domain_move_matches($invalid, $url, false)) $fail = true;
		// A visitor already on the new address has not been moved: this also keeps a wrong list from locking out the live site.
		$desthost = domain_move_dest_host($dest);
		if ($fail && $desthost !== "" && $desthost === strtolower((string)preg_replace('/:\d+\z/', '', $host))) $fail = false;
		if ($fail){
			require_once("lib/nltoappon.php");
			popup_header("This website has moved");
			clearnav();
			output("`\$This website has moved.`n");
			rawoutput("<blockquote>");
			output_notl("%s", nltoappon($message));
			rawoutput("</blockquote>");
			if ($desthost !== ""){
				addnav("", $dest);
				rawoutput("<p><a href=\"".htmlspecialchars($dest, ENT_QUOTES, 'UTF-8')."\">".htmlspecialchars(translate_inline("Please click here to continue."), ENT_QUOTES, 'UTF-8')."</a></p>");
			}
			popup_footer();
		}
		break;
	}
	return $args;
}
