<?php

$intBookID = httpget("id");
$intPlayer = $session["user"]["acctid"];

$intBookID = htmlentities(stripslashes($intBookID));

$strSQL = "SELECT * FROM ".db_prefix("library")." WHERE BookID = '$intBookID';";
$queBook = db_query($strSQL);
$arrBook = db_fetch_assoc($queBook);
$strName = $arrBook["Name"];
$strContent = $arrBook["Content"];
$intAuthor = $arrBook["Author"];
$strAuthorName = $arrBook["AuthorName"];
if($strAuthorName == null)
{
	$strAuthorName = "Unknown Author";
}

if(get_module_setting("nocolours") == 1)
{
	$strName = prevent_colors($strName);
}

$strContent = str_replace("\n", "`n", $strContent);

rawoutput("<h2>");
output($strName);
rawoutput("</h2>");
output("Written by `b%s`b`n`n$strContent", $strAuthorName);

$intCarried = httpget("cr");
if($intCarried == 1)
{
	villagenav();
}
else
{
	if($intPlayer == $intAuthor)
	{
		$boolRevise = true;
		if(get_module_setting("adminonly") == 1)
		{
			if(!($session["user"]["superuser"] & 16))
			{
				$boolRewrite = false;
			}
		}
		if($boolRevise == true)
		{
			addnav("Revise this book", "runmodule.php?module=greatlibrary&op=revise&id=$intBookID");
		}
	}
	if(get_module_setting("allowcheckout") == true)
	{
		$strSQL = "SELECT Book FROM  ".db_prefix("bookcarry")." WHERE Book = $intBookID AND Owner = $intPlayer";
		$queCarrying = db_query($strSQL);
		if(db_num_rows($queCarrying) == 0)
		{
			addnav("Check out this book", "runmodule.php?module=greatlibrary&op=checkout&id=$intBookID");
		}
		else
		{
			addnav("Replace this book", "runmodule.php?module=greatlibrary&op=replace&id=$intBookID");
		}
	}
	addnav("Continue browsing", "runmodule.php?module=greatlibrary&op=browse");
}

if($session["user"]["superuser"] & 16)
{
	addnav("Burn all copies", "runmodule.php?module=greatlibrary&op=burn&id=$intBookID");
}
?>