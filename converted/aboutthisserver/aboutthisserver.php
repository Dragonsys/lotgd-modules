<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function aboutthisserver_getmoduleinfo()
{
    return [
        'name' => 'About this Server',
        'author' => 'Stephen Kise<br>Converted by Eric Baugh',
        'version' => '2.0.1',
        'download' => 'https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aboutthisserver/aboutthisserver.zip',
        'category' => 'Administrative',
        'description' => 'Changes the way the about page is displayed.',
        'allowanonymous' => true,
        'settings' => [
            'name' => 'Name of the server:, text|Legend of the Green Dragon',
            'short_name' => 'Short name of the server, text|LoGD',
            'message' =>
                'Describe your server:, textarea|This is a LoGD server!',
            'Make sure that you explain what your theme is!, note',
            'This message is shown on the About page, under the server name, note'
        ]
    ];
}

function aboutthisserver_install()
{
    module_addhook('footer-about');
    module_addhook_priority('about', 99);
    module_addhook('index');
    module_addhook('footer-news');
    return true;
}

function aboutthisserver_uninstall()
{
    return true;
}

function aboutthisserver_dohook($hook, $args)
{
    global $SCRIPT_NAME;
    $shortName = (string)get_module_setting('short_name');
    $page = 'runmodule.php?module=aboutthisserver';
    switch ($hook) {
        case 'about':
            // The core About page (about.php with no op) is replaced by this module's page.
            if ($SCRIPT_NAME == 'about.php' && (string)httpget('op') == '') {
                redirect($page);
            }
            break;
        case 'footer-about':
            // The setup, module and license pages link back here instead of to the core About page.
            if ($SCRIPT_NAME == 'about.php') {
                blocknav('about.php');
                addnav('About LoGD');
                addnav(['About %s', $shortName], $page);
            }
            break;
        case 'index':
        case 'footer-news':
            if ($hook == 'footer-news') {
                addnav('News');
            }
            else {
                addnav('Other Info');
            }
            blocknav('about.php');
            blocknav('about.php?op=setup');
            addnav(['About %s', $shortName], $page);
            break;
    }
    return $args;
}

function aboutthisserver_run()
{
    global $session;
    $name = (string)get_module_setting('name');
    $shortName = (string)get_module_setting('short_name');
    page_header('%s', sanitize($name));
    modulehook('about');
    addnav(['About %s', $shortName]);
    addnav('Game Setup Info', 'about.php?op=setup');
    addnav('Module Info', 'about.php?op=listmodules');
    addnav('License Info', 'about.php?op=license');
    if (empty($session['user']['loggedin'])) {
        addnav('Login Page', 'index.php');
    }
    else {
        addnav('Return to the news', 'news.php');
    }
    rawoutput('<h1>' . htmlspecialchars('About ' . sanitize($name), ENT_QUOTES, 'UTF-8') . '</h1>');
    output_notl('`n%s', (string)get_module_setting('message'));
    page_footer();
}
