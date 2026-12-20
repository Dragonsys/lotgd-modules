<?php //This script concept is is partly adapted on Violetnpc by Lonny Luberts
function AnglerNPC_update(){
	set_module_setting('lastupdate',date("Y-m-d H:i:s",strtotime("+ 300 seconds")));
	$sqlz2="UPDATE ".db_prefix("accounts")." SET laston = '".date("Y-m-d H:i:s",strtotime("+ 300 seconds"))."', alive = '1', loggedin = '1', lasthit = '".date("Y-m-d H:i:s",strtotime("+ 300 seconds"))."', location = '".get_module_setting('npcloc')."', hitpoints = '1000' WHERE acctid = '".get_module_setting('npcid')."'";
	db_query($sqlz2);
	$sqlz2 = "DELETE FROM ".db_prefix("mail")." WHERE msgto='".get_module_setting('npcid')."'";
	db_query($sqlz2);
}

function AnglerNPC_comment(){
			global $session,$texts;
			
			$custom1 = get_module_setting('comment1');
			$custom1 = get_module_setting('comment1');
			$custom1 = get_module_setting('comment3');
			
			$comm1 = translate_inline($custom1);
			$comm2 = translate_inline($custom2);
			$comm3 = translate_inline($custom3);
								       
			{
				$sqlz4 = "SELECT name,acctid,value FROM ".db_prefix("accounts")." LEFT JOIN ".db_prefix("module_userprefs")." ON (acctid = userid) WHERE modulename = 'lonnycastle' and setting = 'evil' ORDER BY RAND(".e_rand().") LIMIT 1";
				$resultz4 = db_query($sqlz4);
			    $rowz4 = db_fetch_assoc($resultz4);
				if ($rowz4['value']>=33) $evil=translate_inline("Evil");
				if ($rowz4['value']<33 and $rowz4['value']>-32) $evil=translate_inline("Neutral");
				if ($rowz4['value']<=-32) $evil=translate_inline("Good");
				$comm7 = call_user_func_array("sprintf_translate",array ("I hear that %s is %s *shocked*",$rowz4['name'],$evil));
				db_free_result($resultz4);
			}
			{
				$sqlz4 = "SELECT name,value FROM ".db_prefix("accounts")." LEFT JOIN ".db_prefix("module_userprefs")." ON (acctid = userid) WHERE modulename = 'jobs' and setting = 'job' ORDER BY RAND(".e_rand().") LIMIT 1";
				$resultz4 = db_query($sqlz4);
			    $rowz4 = db_fetch_assoc($resultz4);
				if ($rowz4['value']==0) $job=translate_inline("Slacker");	
				if ($rowz4['value']==1) $job=translate_inline("Farmer");
				if ($rowz4['value']==2) $job=translate_inline("Miller");
				if ($rowz4['value']==3) $job=translate_inline("Textile Miller");
				if ($rowz4['value']==4) $job=translate_inline("Brewer");
				if ($rowz4['value']==5) $job=translate_inline("Foundry Worker");
				if ($rowz4['value']==6) $job=translate_inline("Farm Manager");
				if ($rowz4['value']==7) $job=translate_inline("Mill Manager");
				if ($rowz4['value']==8) $job=translate_inline("Textile Mill Manager");
				if ($rowz4['value']==9) $job=translate_inline("Brewery Manager");
				if ($rowz4['value']==10) $job=translate_inline("Foundry Manager");
				$comm8 = call_user_func_array("sprintf_translate",array ("I hear that %s is %s. *wink*",$rowz4['name'],$job));
				db_free_result($resultz4);
			}
			$sqlz4 = "SELECT name,charm FROM ".db_prefix("accounts")." ORDER BY RAND(".e_rand().") LIMIT 1";
			$resultz4 = db_query($sqlz4);
		    $rowz4 = db_fetch_assoc($resultz4);
			if ($rowz4['charm'] > -1 and $rowz4['charm'] < 10) $charm="pretty darn ugly";
			if ($rowz4['charm'] > 9 and $rowz4['charm'] < 20) $charm="ugly";
			if ($rowz4['charm'] > 29) $charm="average";
			$comm9 = call_user_func_array("sprintf_translate",array ("I hear that %s is %s. *wink2*", $rowz4['name'], $charm));
			db_free_result($resultz4);
										
			
			
			$user = $session['user']['name'];						//Just for faster writing of the strings.
									
			$comm10 = translate_inline("Hello everyone.");
			$comm12 = translate_inline("What's up? *biggrin*");
			$comm13 = translate_inline("Ack....");
			$comm14 = translate_inline("What? ");	
			$comm15	= translate_inline(":: reads the latest news");
			$comm16 = call_user_func_array("sprintf_translate",array ("What a wounderful day. Maybe not for %s, but who cares about this person?", $user));
			$comm17 = translate_inline(":: sits on the bench next to Dracos Diner");
			$comm18 = call_user_func_array("sprintf_translate",array (":: hits %s", $user));
			$comm19 = translate_inline(":: wants somthing to eat");
			$comm20	= translate_inline(":: wants a drink");
			$comm21 = translate_inline("::slams an Ale");
			$comm22 = translate_inline(":: falls asleep");
			$comm23 = translate_inline(":: slaps ".$user);
			$comm24 = translate_inline("I wish that everybody hates me");
			$comm25	= call_user_func_array("sprintf_translate",array ("Hi stupid %s.", $user));
			$comm26 = translate_inline("Are you nuts? ");
			$comm27 = translate_inline("Are you crazy? ");
			$comm28 = translate_inline("This is a stupid city.");
			$comm29 = call_user_func_array("sprintf_translate",array ("%s are you this stupid guy I'm searching?", $user));
			$comm30	= translate_inline("Huh? ");
			$comm31 = call_user_func_array("sprintf_translate",array ("Hi %s.", $user));
			$comm32 = call_user_func_array("sprintf_translate",array ("Hey %s .", $user));
			$comm33 = translate_inline("*news* I have fallen and can't get up.*news*");
			$comm34 = call_user_func_array("sprintf_translate",array ("*news* %s `7has fallen and can't get up.", $user));
			$comm35	= call_user_func_array("sprintf_translate",array ("Schni-Scha-Schnappi. Schnappi-Schappi-Schu. %s If you think I'm stupid, Look on yourself", $user));	
			$comm36 = call_user_func_array("sprintf_translate",array (":: pokes %s ", $user));
			$comm37 = call_user_func_array("sprintf_translate",array (":: kicks %s ", $user));
			$comm38 = call_user_func_array("sprintf_translate",array (":: gives %s `&a wedgie.",$user));
			$comm39 = call_user_func_array("sprintf_translate",array (":: puts a kick-me sign on %s's `&back", $user));
			$comm40	= call_user_func_array("sprintf_translate",array (":: takes %s's %s `&and shoves it up their nose. ", $user, $session['user']['weapon']));	
			$comm41 = call_user_func_array("sprintf_translate",array ("%s I wish a bad day", $user));
			$comm42 = call_user_func_array("sprintf_translate",array ("Do you smell something bad?  Oh it's just %s .", $user));
			$comm43 = call_user_func_array("sprintf_translate",array ("%s may look like an idiot and talk like an idiot but don't let that fool you. %s really is an idiot.", $user, $user));
			$comm44 = call_user_func_array("sprintf_translate",array ("%s  Are you always this stupid or are you making a special effort today?", $user));
			$comm45	= call_user_func_array("sprintf_translate",array ("%s Don't let you mind wander - it's far too small to be let out on its own ", $user));	
			$comm46 = call_user_func_array("sprintf_translate",array ("%s  doesn't know the meaning of the word fear - but then again %s doesn't know the meaning of most words.", $user, $user));
			$comm47 = call_user_func_array("sprintf_translate",array (" %s Oh my God, look at you. Anyone else hurt in the accident?  ", $user));
			$comm48 = call_user_func_array("sprintf_translate",array (" %s do you still love nature, despite what it did to you? ", $user));
			$comm49 = call_user_func_array("sprintf_translate",array ("Hey %s I've seen people like you before, but I had to pay admission! ", $user));
			$comm50	= call_user_func_array("sprintf_translate",array ("Hey %s how did you get here? Did someone leave your cage open? ", $user));	
			$comm51 = call_user_func_array("sprintf_translate",array ("Hey %s you've got the perfect weapon - yer face. ", $user));
			$comm52 = call_user_func_array("sprintf_translate",array ("Hey %s you've got the perfect armor - yer face. ", $user));
			$comm53 = call_user_func_array("sprintf_translate",array ("Hey %s You will never find the dragon. The dragon is to clever for you.", $user));
			$comm54 = translate_inline("Hello everyone. I wish a bad day");
			$comm55 = call_user_func_array("sprintf_translate",array ("%sYou're worser as a bad dream", $user));
			$comm56 = call_user_func_array("sprintf_translate",array ("%sSend Ramius Greeting. You're surely see him on you next dieing.", $user));
			$comm57 = call_user_func_array("sprintf_translate",array ("Oh no! It's %s I tought there was an important person", $user));
			$comm58 = call_user_func_array("sprintf_translate",array ("%sWas your last battle successul? I hope not.", $user));
			$comm59 = call_user_func_array("sprintf_translate",array ("*news* %s `7Is stupid.", $user));
			$comm60 = call_user_func_array("sprintf_translate",array (":: steals %s's weapon %s. You hear %s saying. Give it back or you will be a death Angler", $user, $session['user']['weapon'], $user));
			$comm61 = call_user_func_array("sprintf_translate",array (":: throws stones at %s. You hear %s screaming. Aua Aua.", $user, $user));
			$comm62 = translate_inline("Why is everybody so stupid in this city?");
			$comm63 = call_user_func_array("sprintf_translate",array (":: laughts about %s.", $user));
			$comm64 = call_user_func_array("sprintf_translate",array ("When %s lives in a city the IQ decreases abou hunderet percent", $user));
			$comm65 = call_user_func_array("sprintf_translate",array (":: thinks %s is stupid.", $user));
			$comm66 = call_user_func_array("sprintf_translate",array ("%s Don't go into the forrest. You'll never find the way back.", $user));
			$comm67 = call_user_func_array("sprintf_translate",array (":: puts a %s is supid sign on %s neck.", $user, $user));
			$comm68 = call_user_func_array("sprintf_translate",array ("%s please don't go to the dragon place. A dragon schouln' die with the tought all inhabitants of the city are stuipd.", $user));
			$comm69 = translate_inline(":: takes out his weapon Kleiner Taschendrache and makes fire. Two trees are burning. s.", $user);
			$comm70 = translate_inline("Is there any intelligent beeing in this city exept me");
			$comm71 = translate_inline(":: clims on the roof of the bank.");
			$comm72 = translate_inline(":: shoots on birds");
			$comm73 = translate_inline(":: eats fish");
			$comm74 = translate_inline(":: destroys a bench"); 
			$comm75 = translate_inline(":: destroys the door of the inn");
			$comm76 = call_user_func_array("sprintf_translate",array (":: puts on every door a %s is wated for a crime sign.", $user));
			$comm77 = call_user_func_array("sprintf_translate",array (":: read  %s is wated for a crime.", $user));
			$comm78 = call_user_func_array("sprintf_translate",array (":: askes %s. Have I ever told you, that you have terrible eys?", $user));
			$comm79 = call_user_func_array("sprintf_translate",array ("%s I'm your worst dream.", $user));
			$comm80 = translate_inline(":: puts a bananaskin on the gound");
			
			$k = e_rand(1,80);
			$sayit = array(
						1=>$comm1, 
						2=>$comm1,
						3=>$comm2,
						4=>$comm2,
						5=>$comm3,
						6=>$comm3,
						7=>$comm7,
						8=>$comm8,
						9=>$comm9,
						10=>$comm10,
						11=>$comm11,
						12=>$comm12,
						13=>$comm13,
						14=>$comm14,
						15=>$comm15,
						16=>$comm16,
						17=>$comm17,
						18=>$comm18,
						19=>$comm19,
						20=>$comm20,
						21=>$comm21,
						22=>$comm22,
						23=>$comm23,
						24=>$comm24,
						25=>$comm25,
						26=>$comm26,
						27=>$comm27,
						28=>$comm28,
						29=>$comm29,
						30=>$comm30,
						31=>$comm31,
						32=>$comm32,
						33=>$comm33,
						34=>$comm34,
						35=>$comm35,
						36=>$comm36,
						37=>$comm37,
						38=>$comm38,
						39=>$comm39,
						40=>$comm40,
						41=>$comm41,
						42=>$comm42,
						43=>$comm43,
						44=>$comm44,
						45=>$comm45,
						46=>$comm46,
						47=>$comm47,
						48=>$comm48,
						49=>$comm49,
						50=>$comm50,
						51=>$comm51,
						52=>$comm52,
						53=>$comm53,
						54=>$comm54,
						55=>$comm55,
						56=>$comm56,
						57=>$comm57,
						58=>$comm58,
						59=>$comm59,
						60=>$comm60,
						61=>$comm61,
						62=>$comm62,
						63=>$comm63,
						64=>$comm64,
						65=>$comm65,
						66=>$comm66,
						67=>$comm67,
						68=>$comm68,
						69=>$comm69,
						70=>$comm70,
						71=>$comm71,
						72=>$comm72,
						73=>$comm73,
						74=>$comm74,
						75=>$comm75,
						76=>$comm76,
						77=>$comm77,
						78=>$comm78,
						79=>$comm79,
						80=>$comm80,
						
						);
			//end setup commentary array
			{
				db_query("INSERT INTO ".db_prefix("commentary")." (postdate,section,author,comment) VALUES (now(),'".$texts['section']."','".get_module_setting('npcid')."',\"".$sayit[$k]."\")");
			}
}
?>