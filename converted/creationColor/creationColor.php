<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function creationColor_getmoduleinfo()
{
    return [
        'name' => 'Creation Color',
        'author' => 'Stephen Kise<br>Converted by Eric Baugh',
        'version' => '2.0.1',
        'download' => 'https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creationColor/creationColor.zip',
        'category' => 'Account',
        'description' => 'Characters start with one selected color.',
        'prefs' => [
            'color' => 'Color the player chose:, viewonly|`&',
        ]
    ];
}

function creationColor_install()
{
    module_addhook('everyhit-loggedin');
    module_addhook('create-form');
    module_addhook('check-create');
    module_addhook('process-create');
    return true;
}

function creationColor_uninstall()
{
    return true;
}

/** The colour codes a player may choose, each with its name: the only values ever stored or put in front of a name. */
function creationColor_colors()
{
    return [
        '`!' => 'Blue',
        '`@' => 'Green',
        '`#' => 'Cyan',
        '`$' => 'Red',
        '`%' => 'Magenta',
        '`^' => 'Yellow',
        '`&' => 'White',
        '`)' => 'Gray'
    ];
}

/** The submitted colour when it is one of the eight codes, else null. */
function creationColor_posted()
{
    $color = httppost('color');
    if (is_string($color) && array_key_exists($color, creationColor_colors())) {
        return $color;
    }
    return null;
}

/** A name without a lone backtick at the end (the game's text encoder stops on it). */
function creationColor_clean($name)
{
    $name = (string)$name;
    if (preg_match('/`+$/', $name, $m) && strlen($m[0]) % 2 === 1) {
        $name = substr($name, 0, -1);
    }
    return $name;
}

function creationColor_dohook($hook, $args)
{
    switch ($hook) {
        case 'everyhit-loggedin':
            require_once('lib/names.php');
            global $session;
            $base = get_player_basename();
            if (substr($base, 0, 1) != '`') {
                $color = (string)get_module_pref('color', 'creationColor');
                if (!array_key_exists($color, creationColor_colors())) {
                    $color = '`&';
                }
                $base = creationColor_clean($base);
                if ($base === '') {
                    break;
                }
                $newname = change_player_name($color . $base);
                // A name that does not fit the account's name column is left as it is.
                if (function_exists('resurrection_name_fits') && !resurrection_name_fits($newname, (string)($session['user']['title'] ?? ''))) {
                    break;
                }
                $session['user']['name'] = $newname;
                debuglog("`2Default name color was missing. Automatically changed player base name to " . $color . $base . "`2.");
            }
            break;
        case 'create-form':
            $label = htmlspecialchars(translate_inline('Choose your default color:'), ENT_QUOTES, 'UTF-8');
            rawoutput("<p><label for='create-color'>" . $label . "</label> <select name='color' id='create-color'>");
            foreach (creationColor_colors() as $code => $color) {
                rawoutput("<option value='" . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . "'>"
                    . htmlspecialchars(translate_inline($color), ENT_QUOTES, 'UTF-8') . "</option>");
            }
            rawoutput("</select></p>");
            break;
        case 'check-create':
            if (creationColor_posted() === null) {
                $args['message'] = 'You must choose a proper color!';
                $args['blockaccount'] = true;
            }
            break;
        case 'process-create':
            $id = (int)($args['acctid'] ?? 0);
            if ($id > 0) {
                set_module_pref(
                    'color',
                    creationColor_posted() ?? '`&',
                    'creationColor',
                    $id
                );
            }
            break;
    }
    return $args;
}
