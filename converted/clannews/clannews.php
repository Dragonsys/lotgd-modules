<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// this is a module that should be able to present the recent news items
// of a clan's members in the clan hall.

function clannews_getmoduleinfo()
{
	$info = array(
		"name"=>"Clan News",
		"category"=>"Clan",
		"author"=>"dying<br>Converted by Eric Baugh",
		"version"=> "1.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clannews/clannews.zip",
		"settings"=> array(
			"Clan News Settings, title",
			"maxevents"=>"Maximum number of news events to display,range,0,25,1|5"
		)
	);
   return $info;
}

function clannews_install()
{
   module_addhook("clanhall");

   return true;
}

function clannews_uninstall()
{
   return true;
}

function clannews_dohook($hookname, $args)
{
	switch ($hookname) {
	case "clanhall":
		global $session, $claninfo;

		$maxevents = max(0, (int)get_module_setting("maxevents"));

		$sql = "SELECT " . db_prefix("news") . ".* FROM " . db_prefix("news") . " INNER JOIN " . db_prefix("accounts")
			. " ON " . db_prefix("news") . ".accountid = " . db_prefix("accounts") . ".acctid"
			. " WHERE " . db_prefix("accounts") . ".clanid = ?"
			. " ORDER BY " . db_prefix("news") . ".newsid DESC LIMIT ?";
		$res = db_query($sql, true, [(int)$session['user']['clanid'], $maxevents]);

		if (db_num_rows($res)) {
			output("`n`n`b`&Recent News for %s:`b`0`n", $claninfo['clanname'] ?? '');
			rawoutput("<ul type='square'>");

			tlschema("news");

			$i = 0;
			while ($row = db_fetch_assoc($res)) {
				// Read the stored arguments as news.php does; a line whose arguments fail the
				// game's schema is skipped. (1.1.2 overwrote the hook's $args here.)
				try {
					$newsargs = \Resurrection\Security\NewsArguments::read($row['arguments']);
				} catch (DomainException $error) {
					continue;
				}
				tlschema($row['tlschema']);
				if ($row['arguments'] != "") {
					array_unshift($newsargs, $row['newstext']);
					$news = call_user_func_array("sprintf_translate", $newsargs);
				} else {
					$news = translate_inline($row['newstext']);
				}
				tlschema();
				if ($i!=0) clannews_outputseparator();
				rawoutput("<li>");
				output_notl("`@$news`0");
				$i++;
			}
			rawoutput("</ul>");

			tlschema();
		}
		break;
	}
	return $args;
}

function clannews_outputseparator()
{
	// the line below is the output used to separate news events in
	// news.php.  however, it doesn't work well with the page layout
	// of clan.php, since it takes up a bit more vertical space than
	// the style of the other elements on the page does.
	// output_notl("`c`2-=-`@=-=`2-=-`@=-=`2-=-`@=-=`2-=-`0`c");
	rawoutput("<table cellspacing=0><tr><td height=5></td></tr></table>");
}
