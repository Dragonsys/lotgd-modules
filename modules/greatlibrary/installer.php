<?php

if (!db_table_exists(db_prefix("library")))
{
	
	$strSQL = "CREATE TABLE  " . db_prefix("library") . " (
	BookID int NOT NULL AUTO_INCREMENT, 
	PRIMARY KEY(BookID),
	Name varchar(255),
	Content text,
	Author int(11),
	AuthorName varchar(60)
	);";
	debug($strSQL);
	db_query($strSQL);
	if(!db_table_exists(db_prefix("library")))
	{
		debug("ERROR: Library table could not be created");
		return false;
	}
}

if (!db_table_exists(db_prefix("bookcarry")))
{
	$strSQL = "CREATE TABLE  " . db_prefix("bookcarry") . " (
	Book int(11),
	Owner int(11),
	PRIMARY KEY(Book, Owner),
	Name varchar(255)
	);";
	debug($strSQL);
	db_query($strSQL);
	if(!db_table_exists(db_prefix("bookcarry")))
	{
		debug("ERROR: Bookcarry table could not be created");
		return false;
	}
}

?>