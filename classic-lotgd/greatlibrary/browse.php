<?php

output("You peruse the shelves of the %s, searching through the assorted", $strLibraryName);
output("aisles for the book of your choice.`n`n");
$strSQL = "SELECT * FROM ".db_prefix("library")." ORDER BY Name ASC;";
$queBook = db_query($strSQL);

if(db_num_rows($queBook) == 0)
{
	output("After some time spent searching, nothing you find catches your interest.");
}
else
{
	while($arrBook = db_fetch_assoc($queBook))
	{
		$intBookID = $arrBook["BookID"];
		$strName = $arrBook["Name"];
		$intAuthor = $arrBook["Author"];
		$strAuthorName = $arrBook["AuthorName"];
		if($strAuthorName == null)
		{
			$strAuthorName = "Unknown Author";
		}
		
		$strText = translate_inline("written by");
		
		$strLink = appendcount("runmodule.php?module=greatlibrary&op=read&id=$intBookID");
		addnav("", $strLink);
		
		if(get_module_setting("nocolours") == 1)
		{
			$strName = prevent_colors($strName);
		}
		
		rawoutput("<a href=\"$strLink\"><strong>");
		output($strName);
		rawoutput("</strong> $strText");
		output($strAuthorName);
		rawoutput("</a><br />");
	}
}
addnav("Return to the entrance", "runmodule.php?module=greatlibrary&op=enter");
?>