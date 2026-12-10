<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function newDayIndicator_getmoduleinfo()
{
    return [
        'name' => 'New Day Indicator',
        'version' => '2.0.1',
        'download' => 'https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newDayIndicator/newDayIndicator.zip',
        'author' => 'Joshua Ecklund, Stephen Kise<br>Converted by Eric Baugh',
        'category' => 'Quality of Life',
        'description' => 'Shows how close the new day is in the villages.',
    ];
}

function newDayIndicator_install()
{
    module_addhook('villagetext');
    return true;
}

function newDayIndicator_uninstall()
{
    return true;
}

function newDayIndicator_dohook($hook, $args)
{
    switch ($hook) {
        case 'villagetext':
            $clockMessage = str_replace('`n', ' ', (string)($args['clock'] ?? ''));
            $details = gametimedetails();
            debug(date('i', secondstonextgameday()));
            $secsToNewday = secondstonextgameday($details); // - time();
            $args['clock'] = "$clockMessage `@That means a new day is in `^" .
                date("H\\h i\\m s\\s", $secsToNewday) . "!`n";
            break;
    }
    return $args;
}
