<?php

if($session["user"]["superuser"] & 16)
{
	$intBookID = httpget("id");
	$intConfirm = httpget("con");
	
	$intBookID = htmlentities(stripslashes($intBookID));
	
	if($intConfirm == 1)
	{
		output("A fire erupts outside the %s`0 to both cheers and gasps.`n`n", $strLibraryName);
		output("The day's dark deed is complete.");
		
		$strSQL = "SELECT Name FROM ".db_prefix("library")." WHERE BookID = '$intBookID';";
		$queBook = db_query($strSQL);
		$arrBook = db_fetch_assoc($queBook);
		$strName = $arrBook["Name"];
		
		$strSQL = "DELETE FROM ".db_prefix("library")." WHERE BookID = '$intBookID';";
		db_query($strSQL);
		$strSQL = "DELETE FROM ".db_prefix("bookcarry")." WHERE Book = '$intBookID';";
		db_query($strSQL);
		
		if(get_module_setting("publicburn") == 1)
		{
			addnews("%s burnt all copies of the book %s`0 in a public pyre.", $session["user"]["name"], $strBook);
		}
	}
	else
	{
		output("You make a roll call to the entire land, hunting out every copy of %s`0 in order", $strName);
		output("that you may burn it. There are mutterings of discontent amongst scholars, whilst the");
		output("working classes cheer at the spectacle.");
		if(get_module_setting("discworld") == 1)
		{
			output("The orangutan librarian is going absolutely ape (*thwack*) in the background.");
		}
		output("`n`n");
		output("`\$Now is your last chance to turn back.`0");
		addnav("Set fire to the pyre", "runmodule.php?module=greatlibrary&op=burn&con=1&id=$intBookID");
	}
}
else
{
	if(get_module_setting("discworld") == 1)
	{
		output("The orangutan librarian sees what you are trying to do and lunges at you, beating you to a");
		output("bloody pulp before discarding your body neatly outside.");
	}
	else
	{
		output("The Gods have smitten you, striking you down for your heretical biblioclasm.");
	}
	$session["user"]["alive"] = false;
	$session["user"]["hitpoints"] = 0;
	addnav("Daily News", "news.php");
}
addnav("Continue browsing", "runmodule.php?module=greatlibrary&op=browse");

?>