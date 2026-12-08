<?php

$intBookID = httpget("id");
$intPlayer = $session["user"]["acctid"];

$intBookID = htmlentities(stripslashes($intBookID));

$strSQL = "SELECT Content, Name FROM ".db_prefix("library")." WHERE BookID = '$intBookID' AND Author = '$intPlayer';";
$queBook = db_query($strSQL);
if(db_num_rows($queBook) == 0)
{
	output("You could not find the book you were seeking on the shelves. Perplexed, you head back to the entrance of the %s.", $strLibraryName);
	addnav("Return to the entrance", "runmodule.php?module=greatlibrary&op=enter");
	return false;
}

$arrBook = db_fetch_assoc($queBook);
$strName = $arrBook["Name"];
$strCurrent = $arrBook["Content"];

$strAction = appendcount("runmodule.php?module=greatlibrary&op=republish&id=$intBookID");
addnav("", $strAction);

$strWelcome1 = translate_inline("You sit down and pull");
$strWelcome2 = translate_inline("from the shelves, considering the revisions you wish to make.");
$strBookTitle = translate_inline("Book Title");
$strContents = translate_inline("Contents");
$strSubmitValue = translate_inline("Place book back on the shelves");

rawoutput("<form method=\"post\" action=\"$strAction\">");
rawoutput("<p>$strWelcome1 $strName $strWelcome2</p>");
rawoutput("<p>$strBookTitle: <input type=\"text\" name=\"n\" value=\"$strName\" size=\"40\" /></p>");
rawoutput("<p>$strContents:</p><textarea style=\"background-color: #FFFFBB;\"name=\"c\" rows=\"15\" cols=\"80\">$strCurrent</textarea>");
rawoutput("<p><input type=\"submit\" value=\"$strSubmitValue\" /></p>");
rawoutput("</form>");

addnav("Browse the books", "runmodule.php?module=greatlibrary&op=browse");
addnav("Return to the entrance", "runmodule.php?module=greatlibrary&op=enter");
villagenav();

?>