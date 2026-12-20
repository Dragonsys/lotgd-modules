<?php

/*
	*****************************
	*****      NPC Chat     *****
	*****    Version 0.31   *****
	*****************************
	
	Developer: Danny Moules
	Website: http://www.rushyo.com/lotgd/
	Version: Developed + Tested on 1.1.1 DragonPrime Edition
	
	Required Modules:
		o None
		
	Additional Modules for Full Function: 
		o Dycedarg's Academy by Chris Vorndran
		o Pet Shop by Eth
		
	Module Hooks:
		o commentary
		o viewcommentary
	
	Licensed under Attribution-Non-Commercial-Share Alike 2.0 UK: England & Wales
	http://creativecommons.org/licenses/by-nc-sa/2.0/uk/
	
	Attribution Text (In all derived scripts):
		//Derived from NPC Chat developed by Danny Moules (Rushyo)
	
	Attribution Text (In Module Author field):
		Original by Danny Moules (Rushyo)
*/

function npcchat_getmoduleinfo()
{
	$arrInfo = array(
		"name" => "NPC Chat",
		"version" => "0.31",
		"author" => "Danny Moules (Rushyo)",
		"category" => "General",
		"description" => "Allows players to chat on behalf of their NPC compatriates.",
		"download" => "http://www.rushyo.com/lotgd/",
		"settings" => array("NPC Chat - Settings,title",
							"enablenpc" => "Allow use of generic NPC emotes (/npc)?,bool|0",
							"enablenpcsay" => "Allow use of generic NPC chat (/npcsay)?,bool|0",
							"npctoken" => "A piece of text to prefix to a generic NPC's name when speaking/emoting",
							"`n`b`i`&The following settings apply only when the Dycedarg's Academy module is active`&`i`b`n`n,note",
							"enablesq" => "Allow squires to emote (/sq)?,bool|1",
							"enablesqsay" => "Allow squires to speak (/sqsay)?,bool|1",
							"deadspeak" => "Allow dead Squires to speak/emote?,bool|1",
							"squiretoken" => "A piece of text to prefix to a Squire's name when speaking/emoting",
							"`n`b`i`&The following settings apply only when the Pet Shop module is active`&`i`b`n`n,note",
							"enablepet" => "Allow pets to emote (/pet)?,bool|1",
							"pettoken" => "A piece of text to prefix to a pet's name when emoting"),
		"prefs" => array("NPC Chat,title",
				"user_npcsaycolour" => "Choose a colour code to use for your generic NPC commentary (if any)",
				"user_npcemcolour" => "Choose a colour code to use for your generic NPC emoting (if any)",
				"user_squiresaycolour" => "Choose a colour code to use for your Squire commentary (if any)",
				"user_squireemcolour" => "Choose a colour code to use for your Squire emoting (if any)",
				"user_petemcolour" => "Choose a colour code to use for your Pet emoting (if any)")
	);
	return $arrInfo;
}

function npcchat_install()
{
	$strSQL = "ALTER ".db_prefix("commentary")."
		MODIFY comment varchar(255)";
	db_query($strSQL);
	debug($strSQL);
	module_addhook("commentary");
	module_addhook("viewcommentary");
	return true;
}

function npcchat_uninstall()
{	
	$strSQL = "DELETE FROM ".db_prefix("commentary")."
		WHERE comment LIKE '%;;SQ;;%' OR comment LIKE '%;;SQSAY;;%'
		OR comment LIKE '%;;PET;;%' OR comment LIKE '%;;NPC;;%'
		OR comment LIKE '%;;NPCSAY;;%'";
	db_query($strSQL);
	debug($strSQL);
	return true;
}

function npcchat_dohook($strHookName, $arrArgs)
{
	global $session;
	if($strHookName == "commentary")
	{
		$strLine = $arrArgs["commentline"];

		if(is_module_active("academy"))
		{
			if(strpos($strLine, "/sq") !== false)
			{
				// /sqsay
				if(get_module_setting("enablesqsay") == 1)
				{
					if(preg_match("/\\/sqsay\\s?(.+)/", $strLine, $arrMatches) == 1)
					{
						$strSquireName = get_module_pref("name", "academy");
						$strSquireName = str_replace(";;", "", $strSquireName);
						
						$intSquireDead = get_module_pref("dead", "academy");
						if($intSquireDead == 1 && get_module_setting("deadspeak") == 0)
						{
							$strSquireName = "";
						}
						if($strSquireName == "")
						{
							$strSquireName = "NULL";
						}
						$strContent = $arrMatches[1];
						$strContent = str_replace(";;", "", $strContent);
						
						$strColour = get_module_pref("user_squiresaycolour");
						if(strlen($strColour) != 2)
						{
							$strColour = "";
						}
						
						$strLine = ";;SQSAY;;$strSquireName;;$strContent;;$strColour;;";
						$arrArgs["commentline"] = $strLine;
						$arrArgs["commenttalk"] = "";
					}
				}
				
				// /sq
				if(get_module_setting("enablesq") == 1)
				{
					if(preg_match("/\\/sq\\s?(.+)/", $strLine, $arrMatches) == 1)
					{
						$strSquireName = get_module_pref("name", "academy");
						$strSquireName = str_replace(";;", "", $strSquireName);
						
						$intSquireDead = get_module_pref("dead", "academy");
						if($intSquireDead == 1 && get_module_setting("deadspeak") == 0)
						{
							$strSquireName = "";
						}
						if($strSquireName == "")
						{
							$strSquireName = "NULL";
						}
					
						$strContent = $arrMatches[1];
						$strContent = str_replace(";;", "", $strContent);
						
						$strColour = get_module_pref("user_squireemcolour");
						if(strlen($strColour) != 2)
						{
							$strColour = "";
						}
						
						$strLine = ";;SQ;;$strSquireName;;$strContent;;$strColour;;";
						
						$arrArgs["commentline"] = $strLine;
					}
				}
			}
		}
		
		if(is_module_active("petshop"))
		{
			if(strpos($strLine, "/pet") !== false && get_module_setting("enablepet") == 1)
			{
				// /pet
				if(preg_match("/\\/pet\\s?(.+)/", $strLine, $arrMatches) == 1)
				{
					$strPetName = get_module_pref("customname", "petshop");
					$strPetName = str_replace(";;", "", $strPetName);
					if($strPetName == "" || get_module_pref("haspet", "petshop") == 0)
					{
						$strPetName = "NULL";
					}
					$strContent = $arrMatches[1];
					$strContent = str_replace(";;", "", $strContent);
					
					$strColour = get_module_pref("user_petemcolour");
					if(strlen($strColour) != 2)
					{
						$strColour = "";
					}
					
					$strLine = ";;PET;;$strPetName;;$strContent;;$strColour;;";
					$arrArgs["commentline"] = $strLine;
					$arrArgs["commenttalk"] = "";
				}
			}
		}
		
		if(strpos($strLine, "/npc") !== false)
		{
			if(get_module_setting("enablenpc") == 1)
			{
				// /npc
				if(preg_match("/\\/npc\\s\\[(.+)\\]\\s(.+)/", $strLine, $arrMatches) == 1)
				{
					$strNPCName = str_replace(";;", "", $arrMatches[1]);
					if($strNPCName == "")
					{
						$strNPCName = "NULL";
					}
					$strContent = $arrMatches[2];
					$strContent = str_replace(";;", "", $strContent);
					
					$strColour = get_module_pref("user_npcemcolour");
					if(strlen($strColour) != 2)
					{
						$strColour = "";
					}
					$intAuthor = $session["user"]["acctid"];
					
					$strLine = ";;NPC;;$strNPCName;;$strContent;;$strColour;;$intAuthor;;";
					$arrArgs["commentline"] = $strLine;
					$arrArgs["commenttalk"] = "";
				}
			}
			
			if(get_module_setting("enablenpcsay") == 1)
			{
				// /npcsay
				if(preg_match("/\\/npcsay\\s\\[(.+)\\]\\s(.+)/", $strLine, $arrMatches) == 1)
				{
					$strNPCName = str_replace(";;", "", $arrMatches[1]);
					if($strNPCName == "")
					{
						$strNPCName = "NULL";
					}
					$strContent = $arrMatches[2];
					$strContent = str_replace(";;", "", $strContent);
					
					$strColour = get_module_pref("user_npcsaycolour");
					if(strlen($strColour) != 2)
					{
						$strColour = "";
					}
					$intAuthor = $session["user"]["acctid"];
					
					$strLine = ";;NPCSAY;;$strNPCName;;$strContent;;$strColour;;$intAuthor;;";
					$arrArgs["commentline"] = $strLine;
					$arrArgs["commenttalk"] = "";
				}
			}
		}
	}
	
	
	
	
	
	
	if($strHookName == "viewcommentary")
	{
		$strLine = $arrArgs["commentline"];
		
		// /sqsay
		if(strpos($strLine, ";SQSAY;") !== false)
		{
			if(preg_match("/;;SQSAY;;(.+);;(.*);;(.*);;/", $strLine, $arrMatches) == 1)
			{
				if(is_module_active("academy"))
				{		
					$strSquireName = $arrMatches[1];
					$strContent = $arrMatches[2];
					$strColour = $arrMatches[3];
					if($strSquireName != "NULL")
					{
						$strOldLine = $strLine;
						$strLine = "";
						if($session["user"]["superuser"] & SU_EDIT_COMMENTS)
						{
							if(preg_match("/(`.\\[.+Del.+\\]`.)/", $strOldLine, $arrMatches) == 1)
							{
								$strLine .= $arrMatches[1]." ";
							}
						}
						$strToken = get_module_setting("squiretoken");
						$strSquireName = str_replace("`b", "", $strSquireName);
						$strSquireName = str_replace("`i", "", $strSquireName);
						$strSquireName = str_replace("`c", "", $strSquireName);
						
						$strLine .= "$strToken`3$strSquireName`3 says, \"$strColour$strContent`3\"`0`n";
					}
					else
					{
						$strLine = "";
					}
				}
				else
				{
					debug("npcchat: Academy module not detected");
					$strLine = "";
				}
				$arrArgs["commentline"] = $strLine;
			}
		}
		
		// /sq
		if(strpos($strLine, ";SQ;") !== false)
		{
			if(preg_match("/;;SQ;;(.+);;(.*);;(.*);;/", $strLine, $arrMatches) == 1)
			{
				if(is_module_active("academy"))
				{		
					$strSquireName = $arrMatches[1];
					$strContent = $arrMatches[2];
					$strColour = $arrMatches[3];
					if($strSquireName != "NULL")
					{
						$strOldLine = $strLine;
						$strLine = "";
						if($session["user"]["superuser"] & SU_EDIT_COMMENTS)
						{
							if(preg_match("/(`2\\[.+Del.+\\]`0)/", $strOldLine, $arrMatches) == 1)
							{
								$strLine .= $arrMatches[1]." ";
							}
						}
						$strToken = get_module_setting("squiretoken");
						$strSquireName = str_replace("`b", "", $strSquireName);
						$strSquireName = str_replace("`i", "", $strSquireName);
						$strSquireName = str_replace("`c", "", $strSquireName);
						$strLine .= "$strToken`3$strSquireName`3 $strColour$strContent`0`n";
					}
					else
					{
						$strLine = "";
					}
				}
				else
				{
					debug("npcchat: Academy module not detected");
					$strLine = "";
				}
				$arrArgs["commentline"] = $strLine;
			}
		}
		
		// /pet
		if(strpos($strLine, ";PET;") !== false)
		{
			if(preg_match("/;;PET;;(.+);;(.*);;(.*);;/", $strLine, $arrMatches) == 1)
			{
				if(is_module_active("petshop"))
				{		
					$strPetName = $arrMatches[1];
					$strContent = $arrMatches[2];
					$strColour = $arrMatches[3];
					if($strPetName != "NULL")
					{
						$strOldLine = $strLine;
						$strLine = "";
						if($session['user']['superuser'] & SU_EDIT_COMMENTS)
						{
							if(preg_match("/(`.\\[.+Del.+\\]`.)/", $strOldLine, $arrMatches) == 1)
							{
								$strLine .= $arrMatches[1]." ";
							}
						}
						$strToken = get_module_setting("pettoken");
						$strPetName = str_replace("`b", "", $strPetName);
						$strPetName = str_replace("`i", "", $strPetName);
						$strPetName = str_replace("`c", "", $strPetName);

						$strLine .= "$strToken`3$strPetName`3 $strColour$strContent`0`n";
					}
					else
					{
						$strLine = "";
					}
				}
				else
				{
					debug("npcchat: Pet Shop module not detected");
					$strLine = "";
				}
				$arrArgs["commentline"] = $strLine;
			}
		}
		
		// /npc
		if(strpos($strLine, ";NPC;") !== false)
		{
			if(preg_match("/;;NPC;;(.+);;(.*);;(.*);;([0-9]*);;/", $strLine, $arrMatches) == 1)
			{
				$strNPCName = $arrMatches[1];
				$strContent = $arrMatches[2];
				$strColour = $arrMatches[3];
				$intAuthor = $arrMatches[4];
				if($strNPCName != "NULL")
				{
					$strOldLine = $strLine;
					$strLine = "";
					if($session['user']['superuser'] & SU_EDIT_COMMENTS)
					{
						if(preg_match("/(`.\\[.+Del.+\\]`.)/", $strOldLine, $arrMatches) == 1)
						{
							$strLine .= $arrMatches[1]." ";
						}
					}
					$strToken = get_module_setting("npctoken");
					$strNPCName = str_replace("`b", "", $strNPCName);
					$strNPCName = str_replace("`i", "", $strNPCName);
					$strNPCName = str_replace("`c", "", $strNPCName);
					
					if($session["user"]["superuser"] & SU_EDIT_COMMENTS)
					{
						$strSQL = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid = '$intAuthor';";
						$queAuthor = db_query($strSQL);
						$arrAuthor = db_fetch_assoc($queAuthor);
						$strAuthorName = $arrAuthor["name"];
						$strLine .= "($strAuthorName`3) ";
					}
					$strLine .= "$strToken`3$strNPCName`3 $strColour$strContent`0`n";
				}
				else
				{
					$strLine = "";
				}
				$arrArgs["commentline"] = $strLine;
			}
		}
		
		
		// npcsay
		if(strpos($strLine, ";NPCSAY;") !== false)
		{
			if(preg_match("/;;NPCSAY;;(.+);;(.*);;(.*);;([0-9]*);;/", $strLine, $arrMatches) == 1)
			{
				$strNPCName = $arrMatches[1];
				$strContent = $arrMatches[2];
				$strColour = $arrMatches[3];
				$intAuthor = $arrMatches[4];
				if($strNPCName != "NULL")
				{
					$strOldLine = $strLine;
					$strLine = "";
					if($session["user"]["superuser"] & SU_EDIT_COMMENTS)
					{
						if(preg_match("/(`.\\[.+Del.+\\]`.)/", $strOldLine, $arrMatches) == 1)
						{
							$strLine .= $arrMatches[1]." ";
						}
					}
					$strToken = get_module_setting("npctoken");
					$strNPCName = str_replace("`b", "", $strNPCName);
					$strNPCName = str_replace("`i", "", $strNPCName);
					$strNPCName = str_replace("`c", "", $strNPCName);
					
					if($session["user"]["superuser"] & SU_EDIT_COMMENTS)
					{
						$strSQL = "SELECT name FROM ".db_prefix("accounts")." WHERE acctid = '$intAuthor';";
						$queAuthor = db_query($strSQL);
						$arrAuthor = db_fetch_assoc($queAuthor);
						$strAuthorName = $arrAuthor["name"];
						$strLine .= "($strAuthorName) ";
					}
					$strLine .= "$strToken`3$strNPCName`3 says, \"$strColour$strContent`3\"`0`n";
				}
				else
				{
					$strLine = "";
				}
				$arrArgs["commentline"] = $strLine;
			}
		}
	}
	return $arrArgs;
}

?>
