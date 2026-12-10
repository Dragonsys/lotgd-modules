<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function blockcorenavs_getmoduleinfo()
{
    return [
        'name' => 'Core Blocknavs',
        'author' => 'Stephen Kise<br>Converted by Eric Baugh',
        'version' => '2.0.1',
        'download' => 'https://github.com/Dragonsys/lotgd-modules/raw/master/converted/blockcorenavs/blockcorenavs.zip',
        'category' => 'Administrative',
        'description' => 'Removes some of core navs that are not necessary',
        'settings' => [
            'block' =>
                'Links to block (separate them with commas),textarea|'
        ]
    ];
}

function blockcorenavs_install()
{
    module_addhook('everyhit');
    return true;
}

function blockcorenavs_uninstall()
{
    return true;
}

function blockcorenavs_dohook($hook, $args)
{
    $settings = (string)get_module_setting('block');
    $list = explode(',', $settings);
    foreach ($list as $key => $nav) {
        $nav = trim($nav);
        // An empty entry would block every link-less nav line (headings' help text).
        if ($nav !== '') blocknav($nav);
    }
    return $args;
}
