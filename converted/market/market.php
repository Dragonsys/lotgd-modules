<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/* The Market module by Tifa Zabat
An optional module for PHP versions of Legend of the Green Dragon.
This module adds a location called "The Market".
Allows users to have a space for OoC chatter without disturbing general roleplay.
Displays the latest MoTD, polls, and news, above the Market's chat window.
CC-BY-SA 4.0 github:tifasnow https://github.com/tifasnow/logd_market/
    */

    function market_getmoduleinfo(){
        $info = array(
            "name"=>"Market",
            "author"=>"Tifa Zabat<br>Converted by Eric Baugh",
            "version"=>"2.1.0",
            "category"=>"Village",
            "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/market/market.zip",
            "prefs"=>array(
                "Market,title",
                "market"=>"Has the user visited the Market?,bool|0",
            ),
            "settings"=>array(
                "Market Settings,title",
                "show_motd"=>"Show the latest MoTD?,bool|1",
                "show_poll"=>"Show the latest poll?,bool|1",
                "show_news"=>"Show the latest news?,bool|1",
                "show_chat"=>"Show the chat window?,bool|1",
                "show_nav"=>"Show the Market in the Navigation Menu?,bool|1",
                "nav_name"=>"What should the Market be called in the Navigation Menu?,text|Market",
            ),
        );
        return $info;
    }
    function market_install(){
        module_addhook("village");
        module_addhook("scene");
        return true;
    }
    function market_uninstall(){
        return true;
    }
    function market_dohook($hookname,$args){
        global $session;
        switch($hookname){
            case "scene":
            	if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'market') {
            		$args['file'] = 'assets/market/scene.webp';
            		$args['alt'] = translate_inline("Village: Market");
            	}
            	break;
            case "village":
                    tlschema($args['schemas']['marketnav'] ?? 'village');
                    addnav($args['marketnav'] ?? 'Market Street');
                    tlschema();
                    addnav(market_name(),"runmodule.php?module=market&op=enter");
                break;
        }
        return $args;
    }
    /** The Market's name as set (never empty). */
    function market_name(): string
    {
        $name = (string)get_module_setting("nav_name","market");
        return $name === "" ? "Market" : $name;
    }
    function market_run()
    {
        global $session;
        require_once("lib/http.php");
        $op = httpget('op');
        $show_motd = (int)get_module_setting("show_motd","market");
        $show_poll = (int)get_module_setting("show_poll","market");
        $show_news = (int)get_module_setting("show_news","market");
        $show_chat = (int)get_module_setting("show_chat","market");
        $nav_name = market_name();
        page_header("%s", $nav_name);
        if ($op == "enter") {
            output("`c`b`&%s`0`b`c", $nav_name);
            if ($show_motd == 1) {
                output("`c`b`&The latest Message of the Day:`0`b`c");
                market_motd();
            }
            if ($show_poll == 1) {
                output("`c`b`&The latest poll:`0`b`c");
                market_poll_display();
            }
            if ($show_news == 1) {
                market_news_display();
            }
            if ($show_chat == 1) {
                market_chatroom();
            }
        }
        require_once ("lib/villagenav.php");
        villagenav();
        page_footer();
    }

function market_poll_display()
{
    //Currently don't utilise polls - if you're adding this to your site, feel free to submit a PR on GitHub!
}

function market_news_display()
{
    // This function displays the latest news, if there is any.
    tlschema("news");
                output("`n`2`c`bLatest News`b`c");
                output("`2`c-=-=-=-=-=-=-=-`c");
                $result = db_query("SELECT newstext,arguments,tlschema FROM " . db_prefix("news") . " ORDER BY newsid DESC LIMIT 1");
                $row = db_fetch_assoc($result);
                if ($row) {
                    // The stored arguments are read through the game's own reader, as news.php does; a line whose
                    // arguments fail it is left out.
                    try { $base_arguments = \Resurrection\Security\NewsArguments::read($row['arguments']); }
                    catch (DomainException $error) { $base_arguments = null; }
                    if ($base_arguments !== null) {
                        tlschema((string)($row['tlschema'] ?? '') !== '' ? $row['tlschema'] : 'news');
                        if ($base_arguments !== array()) {
                            $arguments = array();
                            array_push($arguments, $row['newstext']);
                            foreach ($base_arguments as $val) {
                                array_push($arguments, $val);
                            }
                            $newnews = call_user_func_array("sprintf_translate", $arguments);
                            rawoutput(tlbutton_clear());
                        } else {
                            $newnews = translate_inline($row['newstext']);
                        }
                        tlschema();
                        output("`c %s `c", $newnews);
                        output("`2`c-=-=-=-=-=-=-=-`c");
                    }
                }
                output("`n");
                tlschema();
}

function market_chatroom()
{
    $nav_name = market_name();
    require_once ("lib/commentary.php");
    addcommentary();
    commentdisplay(sprintf_translate("`c`b`&The %s's chat window:`0`b`c", $nav_name), "market", "Speak amongst the crowd", 25, "says" );
}

/** The latest Message of the Day, shown plain: its colour codes work, Markdown is not converted. */
function market_motd()
{
    // The original converted the text as Markdown with league/commonmark, which the game does not ship. Polls are kept
    // in the same table (motdtype 1, a JSON body), so only a real message (motdtype 0) is shown here.
    $result = db_query("SELECT motdtitle, motddate, motdbody, name AS motdauthorname FROM ".db_prefix("motd")." LEFT JOIN ".db_prefix("accounts")." ON ".db_prefix("accounts").".acctid = ".db_prefix("motd").".motdauthor WHERE ".db_prefix("motd").".motdtype=0 ORDER BY motddate DESC LIMIT 1");
    $row = db_fetch_assoc($result);
    if (!$row) {
        output("`7`c(There is no Message of the Day yet.)`c`0");
        return;
    }
    $author = (string)($row['motdauthorname'] ?? '');
    if ($author === "") $author = "`@Green Dragon Staff`0";
    require_once("lib/nltoappon.php");
    output_notl("`b`^%s`0`b`n", (string)$row['motdtitle']);
    output_notl("%s`n", nltoappon((string)$row['motdbody']));
    output_notl("`c`b`&Posted by %s on %s`0`b`c", $author, (string)$row['motddate']);
}

function market_runevent()
{
    return true;
}
