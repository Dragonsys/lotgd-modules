<?php

$strAction = appendcount("runmodule.php?module=greatlibrary&op=codify");
addnav("", $strAction);

$strWelcomeText = translate_inline("You sit down and, fiddling with your quill in the other hand, pull a blank tome from the available pile.");
$strBookTitle = translate_inline("Book Title");
$strContents = translate_inline("Contents");
$strSubmitValue = translate_inline("Place book on the shelves");

rawoutput("<form method=\"post\" action=\"$strAction\">");
rawoutput("<p>$strWelcomeText</p>");
rawoutput("<p>$strBookTitle: <input type=\"text\" name=\"n\" size=\"40\" /></p>");
rawoutput("<p>$strContents:</p><textarea style=\"background-color: #FFFFBB;\"name=\"c\" rows=\"15\" cols=\"80\"></textarea>");
rawoutput("<p><input type=\"submit\" value=\"$strSubmitValue\" /></p>");
rawoutput("</form>");

addnav("Browse the books", "runmodule.php?module=greatlibrary&op=browse");
addnav("Return to the entrance", "runmodule.php?module=greatlibrary&op=enter");
villagenav();

?>