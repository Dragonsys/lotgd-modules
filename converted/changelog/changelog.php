<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function changelog_getmoduleinfo()
{
    return [
        'name' => 'Changelog',
        'author' => 'Stephen Kise<br>Converted by Eric Baugh',
        'version' => '1.0.1',
        'download' => 'https://github.com/Dragonsys/lotgd-modules/raw/master/converted/changelog/changelog.zip',
        'category' => 'Administrative',
        'description' => 'Display all changes made on the server.',
        'allowanonymous' => true,
        'settings' => [
            'infonav' => 'Do you want to display this changelog in the village?, bool|1',
            'category' => 'What category should we list all changes under?, string, 50|Changelog',
            'default_user' => 'Default name to use if the changelog entry comes from id of 0?, string, 50|System',
            'format' => 'How should we format each message?, text|`%%%s `@%s`0`n`n',
            'Note that the format needs exactly two %s for the changelog to work (the name first then the message) and %% prints a percent sign!, note',
        ],
    ];
}

function changelog_install()
{
    module_addhook('footer-modules');
    module_addhook('village');
    module_addhook('about');
    module_addhook('newday-runonce');
    module_addhook('scene');
    return true;
}

function changelog_uninstall()
{
    return true;
}

// The game log category the changelog lists and writes (the log column holds 50 characters).
function changelog_category()
{
    $category = trim((string)get_module_setting('category', 'changelog'));
    return $category === '' ? 'Changelog' : substr($category, 0, 50);
}

// Writes the module installs the Modules page has just made (the page's POST names them; only a module whose entry was
// made during this request is logged, so a refused request logs nothing).
function changelog_log_installs()
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') return;
    // The Modules page clears its own op once it has run, so the request's query string is read.
    parse_str((string)($_SERVER['QUERY_STRING'] ?? ''), $query);
    $op = (string)($query['op'] ?? '');
    if ($op === 'install') {
        $names = [$query['module'] ?? ''];
    } elseif ($op === 'mass' && isset($_POST['install'])) {
        $names = $_POST['module'] ?? [];
    } else {
        return;
    }
    if (!is_array($names)) return;
    $since = date('Y-m-d H:i:s', (int)($_SERVER['REQUEST_TIME'] ?? time()));
    $done = [];
    foreach ($names as $name) {
        if (!is_string($name) || !preg_match('/\A[A-Za-z][A-Za-z0-9_]*\z/', $name)) continue;
        $rows = db_query('SELECT modulename FROM ' . db_prefix('modules') . ' WHERE modulename=? AND installdate>=?', true, [$name, $since]);
        if ($rows) $done[$name] = $name;
    }
    $done = array_values($done);
    if (!$done) return;
    require_once('lib/gamelog.php');
    if (count($done) === 1) {
        $message = sprintf('`Qinstalled`@ the `^%s`@ module.', $done[0]);
    } else {
        $last = array_pop($done);
        $message = sprintf('`Qinstalled`@ the `^%s`@ and `^%s`@ modules.', implode('`@, `^', $done), $last);
    }
    gamelog($message, changelog_category());
}

// One line of the list, built from the stored format. A format that does not hold two placeholders (or a bad one) is
// replaced by the default, so a mistake in the setting cannot stop the page.
function changelog_line($name, $message)
{
    $default = '`%%%s `@%s`0`n`n';
    $format = (string)get_module_setting('format', 'changelog');
    $plain = str_replace('%%', '', $format);
    if (substr_count($plain, '%s') !== 2 || preg_match('/%(?!s)/', $plain)) $format = $default;
    try {
        return sprintf($format, $name, $message);
    } catch (\Throwable $error) {
        return sprintf($default, $name, $message);
    }
}

function changelog_dohook($hook, $args)
{
    global $session;
    switch ($hook) {
        case 'scene':
            if (($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'changelog') {
                $args['file'] = 'assets/changelog/scene.webp';
                $args['alt'] = translate_inline('Server Changelog');
            }
            break;
        case 'footer-modules':
            changelog_log_installs();
            break;
        case 'village':
            if (get_module_setting('infonav')) {
                tlschema($args['schemas']['infonav'] ?? 'village');
                addnav($args['infonav'] ?? 'Info');
                tlschema();
                addnav('View Changelog', 'runmodule.php?module=changelog&ret=village');
            }
            break;
        case 'about':
            addnav('View Changelog', 'runmodule.php?module=changelog&ret=about');
            break;
        case 'newday-runonce':
            // Keeps every changelog line out of the game log's monthly clean-up (the date is moved to now).
            db_query('UPDATE ' . db_prefix('gamelog') . ' SET date = ? WHERE category = ?', true, [date('Y-m-d H:i:s'), changelog_category()]);
            break;
    }
    return $args;
}

function changelog_run()
{
    global $session;
    $ret = (string)httpget('ret');
    $perpage = 25;
    $category = changelog_category();
    page_header('Server Changelog');
    $counted = db_query('SELECT COUNT(*) AS n FROM ' . db_prefix('gamelog') . ' WHERE category = ?', true, [$category]);
    $total = (int)($counted[0]['n'] ?? 0);
    $pages = max(1, (int)ceil($total / $perpage));
    $page = min($pages, max(1, (int)httpget('offset')));
    $offset = ($page - 1) * $perpage;
    // Only the pages the module itself links to are a way back; anything else goes to the village or the login page.
    if ($ret === 'about') {
        $back = 'about.php';
    } else {
        $ret = 'village';
        $back = !empty($session['loggedin']) ? 'village.php' : 'index.php';
    }
    addnav('Go back', $back);
    addnav('Changes');
    for ($i = 1; $i <= $pages; $i++) {
        addnav(
            sprintf(
                '%sPage %s (%s-%s)',
                ($page == $i ? '`^' : ''),
                $i,
                ($i - 1) * $perpage + 1,
                ($i * $perpage < $total ? $i * $perpage : $total)
            ),
            "runmodule.php?module=changelog&offset=$i&ret=$ret"
        );
    }
    $rows = db_query(
        'SELECT g.message, a.name FROM ' . db_prefix('gamelog') . ' AS g
        LEFT JOIN ' . db_prefix('accounts') . ' AS a ON g.who = a.acctid
        WHERE g.category = ? ORDER BY g.logid DESC LIMIT ? OFFSET ?',
        true,
        [$category, $perpage, $offset]
    );
    output("`c`@`bChangelog`b`c`n");
    foreach ($rows as $row) {
        $name = (string)($row['name'] ?? '');
        if ($name === '') {
            $name = (string)get_module_setting('default_user', 'changelog');
        }
        output_notl('%s', changelog_line($name, (string)$row['message']));
    }
    page_footer();
}
