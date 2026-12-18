<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*
 * Title:       Default Commentary Color Selection
 * Date:	Sep 06, 2004
 * Version:	1.11
 * Author:      Joshua Ecklund
 * Email:       m.prowler@cox.net
 * Purpose:     Allow user to select a default color for their
 *              commentary and/or emote text.
 *
 * --Change Log--
 *
 * Date:        Sep 06, 2004
 * Version:	1.0
 * Purpose:     Initial Release
 *
 * Date:        Sep 06, 2004
 * Version:	1.1
 * Purpose:     Fixed emote bug, emotes are now colored just like
 *              other commentary.
 *
 * Date:        Sep 06, 2004
 * Version:	1.11
 * Purpose:     Changed to allow each user to set both commentary
 *              color and emote color for themselves.
 *
 */

function defaultcolor_getmoduleinfo() {
	$info = array(
		"name"=>"Default Commentary Color Selection",
		"version"=>"2.0.1",
		"author"=>"Joshua Ecklund<br>Converted by Eric Baugh",
		"category"=>"General",
                "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/defaultcolor/defaultcolor.zip",
		"prefs"=>array(
			"Default Commentary Color Preferences,title",
                        "user_color"=>"Default color code to use for commentary,string,12|",
                        "user_emote"=>"Default color code to use for emotes,string,12|",
                ),
	);
	return $info;
}

function defaultcolor_install() {
        module_addhook("commentary");
        return(true);
}

function defaultcolor_uninstall() {
	return(true);
}

/**
 * A stored colour setting as it may be used: one to six codes, each a grave accent and a colour or one of the bold,
 * italic and emphasis codes (the codes the game's colour table has), or an empty string when the value is anything else.
 */
function defaultcolor_code($value) {
	$value = (string)$value;
	if ($value === "" || $value[0] !== "`") return "";
	return preg_match('/\A(?:`[0-9!@#$%^&)~eEgGjJkKlLmMpPqQRTtVvxXyYbih]){1,6}\z/', $value) === 1 ? $value : "";
}

function defaultcolor_dohook($hookname, $args) {

        $color = defaultcolor_code(get_module_pref("user_color", "defaultcolor"));
        $emote = defaultcolor_code(get_module_pref("user_emote", "defaultcolor"));

	if ($hookname=="commentary" && $color != "") {
                $comment = (string)($args['commentline'] ?? '');
                // An empty line, and a game master's /game line, are left as they are.
                if ($comment === "" || strncmp($comment, "/game", 5) === 0) return($args);

                // check if this is an emote line
                $isemote = ($comment[0] == ":" || $comment[0] == "/");
                if ($isemote && $emote != "") {
                        $len = strlen($comment);
                        if (substr($comment,0,2) == "::") {
                                $comment = "::" . $emote . substr($comment,2,$len-2);
                        } elseif ($comment[0] == ":") {
                                $comment = ":" . $emote . substr($comment,1,$len-1);
                        } elseif (substr($comment,0,3) == "/me") {
                                $comment = "/me" . $emote . substr($comment,3,$len-3);
                        } else $comment = $emote . $comment;

                        $new = $comment;

                } elseif (!$isemote) $new = $color . $comment;
                // A line the game would refuse as too long (200 characters with its emote wrapper) is left as it was typed.
                $talk = (string)($args['commenttalk'] ?? 'says');
                $over = ($talk !== 'says') ? mb_strlen($talk, 'UTF-8') + 12 : 0;
                if (isset($new) && mb_strlen($new, 'UTF-8') + $over <= 200) $args['commentline'] = $new;
        }

        return($args);
}

function defaultcolor_run() {
}
