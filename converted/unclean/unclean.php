<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// this is a module that should be able to keep track of recent dirty
// commentary before it is filtered.
// the unclean commentary should show up in the bad word editor screen, if
// there are any, with the option to show a nav that allows the most recent
// one to be deleted, if it exists.
// the last unclean commentary made by a specific user should show up in
// the user's character biography.
// the module should also show how many times the player has tripped the
// filter in the character biography.

function unclean_getmoduleinfo()
{
	$info = array(
		"name"=>"Unclean Commentary Tracker",
		"category"=>"Administrative",
		"author"=>"dying<br>Converted by Eric Baugh",
		"version"=> "1.0.1",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/unclean/unclean.zip",
		"settings"=> array(
			"Unclean Commentary Settings, title",
			"hidenav"=>"Hide nav to clear most recent comment,bool|0",
			"maxhistory"=>"Maximum number of comments to keep in history,int|5",
			"comments"=> "History,viewonly"
		),
		"prefs"=>array(
			"Unclean Commentary Preferences, title",
			"This counter does not increment if the user has the SU_EDIT_COMMENTS flag set.,note",
			"filthiness"=>"How many times has this user tripped the filter?,int|0",
			"usercomment"=>"Last unclean comment,textarea"
		)
	);
   return $info;
}

function unclean_install()
{
   module_addhook("censor");
   module_addhook("header-badword");
   module_addhook("biostat");

   return true;
}

function unclean_uninstall()
{
   return true;
}

function unclean_dohook($hookname, $args)
{
	switch ($hookname) {
	case "censor":
		global $session;

		$page = substr((string)($_SERVER['REQUEST_URI'] ?? ''), 1);

		if ( strstr( $page, "logdnet.php" ) === $page )
			break;   // don't log filter tripping on logdnet.php

		$serializedcomments = (string)get_module_setting("comments");

		$comments = unclean_comments($serializedcomments);

		$maxhistory = (int)get_module_setting("maxhistory");

		if ($maxhistory < 0) {
			$maxhistory = 0;
			set_module_setting ("maxhistory", $maxhistory);
		}

		if ($maxhistory < 2) $comments = array();
		else $comments = unclean_prunecomments($comments, $maxhistory - 1);

		$username = (string)($session['user']['name'] ?? "");
		if ($username == "") $username = "`\$no name";

		if ( strstr( $page, "village.php" ) === $page )
			$city = " {`5" . $session['user']['location'] . "`0}";
		else $city = "";

		if ($maxhistory > 0)
			array_push($comments, "`0[`&" . $username . "`0]"
					. " (`7" . $page . "`0)"
					. $city
					. " `#" . (string)($args["input"] ?? "") . "`0");

		set_module_setting("comments", serialize($comments));

		// add unclean comment in user history
		set_module_pref("usercomment", (string)($args["input"] ?? ""));

		set_module_pref("filthiness", (int)get_module_pref("filthiness") + 1);
		break;
	case "header-badword":
		$serializedcomments = (string)get_module_setting("comments");

		$comments = unclean_comments($serializedcomments);

		$maxhistory = (int)get_module_setting("maxhistory");

		// Resurrection: clearing the newest comment is a POST to this module's own page
		// (unclean_run()), not a GET on badword.php.
		if ($maxhistory < 0) {
			$maxhistory = 0;
			set_module_setting("maxhistory", $maxhistory);
		}

		if (count($comments) > $maxhistory) {
			$comments = unclean_prunecomments($comments, $maxhistory);
			set_module_setting("comments", serialize($comments));
		}

		$numhistory = count($comments);

		if ($numhistory) {
			// there is at least one unclean comment in the history
			$showclear = !(get_module_setting("hidenav"));

			output("`b`^Recently filtered comment%s`b`n",
					($numhistory > 1) ? "s" : "" );

			$reversecomments = array_reverse($comments);

			foreach($reversecomments as $comment)
				output_notl($comment . "`n");

			if ($showclear) {
				require_once("lib/content_editor.php");
				rawoutput(resurrection_content_form("runmodule.php?module=unclean&op=clearfirst",
						"unclean-clearfirst", unclean_context(serialize(array_values($comments))))
					. "<button type='submit' class='button'>"
					. htmlspecialchars(translate_inline("Clear Most Recent Comment"), ENT_QUOTES, 'UTF-8')
					. "</button></form>");
			}

			output_notl("`n");
			rawoutput("<hr>");
			output_notl("`n");
		}
		break;
	case "biostat":
		global $session;

		if ($session['user']['superuser'] & SU_EDIT_COMMENTS) {
			$usercomment = get_module_pref("usercomment",
					false, $args['acctid'] ?? 0);
			$userfilthiness = (int)get_module_pref("filthiness", false,
					$args['acctid'] ?? 0);

			if ($userfilthiness != 0)
				output("`^Filter Trips: `@%s`0`n", $userfilthiness);

			if ($usercomment != "")
				output("`^Last Unclean Comment: `@%s`n", $usercomment);
		}
		break;
	}
	return $args;
}

// The stored history as an array; anything that is not a serialized array reads as empty.
function unclean_comments($serializedcomments)
{
	if ($serializedcomments == "") return array();
	try {
		$comments = unserialize($serializedcomments, array("allowed_classes"=>false));
	} catch (\Throwable $error) {
		// A damaged history raises a warning, which Resurrection turns into an exception.
		return array();
	}
	return is_array($comments) ? array_values($comments) : array();
}

// Binds the clear form to the staff member and the history it was shown for.
function unclean_context($serializedcomments)
{
	global $session;
	return (string)$session['user']['acctid'] . ":" . sha1((string)$serializedcomments);
}

// Removes the most recent comment from the history (1.1.2: badword.php?unclean_op=clearfirst).
function unclean_run()
{
	check_su_access(SU_EDIT_COMMENTS);
	require_once("lib/redirect.php");
	if (httpget("op") !== "clearfirst" || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
		redirect("badword.php");
	}
	$comments = unclean_comments((string)get_module_setting("comments"));
	resurrection_consume_action("unclean-clearfirst", unclean_context(serialize($comments)));
	array_pop($comments);
	set_module_setting("comments", serialize($comments));
	redirect("badword.php");
}

function unclean_prunecomments($comments, $size)
{
   if (count($comments) > $size) {
	   $reversecomments = array_reverse($comments);

	   do
		   array_pop($reversecomments);
	   while (count($reversecomments) > $size);

	   return (array_reverse($reversecomments));
   } else return $comments;
}
