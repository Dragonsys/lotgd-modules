<?php //This script concept is is partly adapted on Violetnpc by Lonny Luberts
function MarktfrauPetra_update(){
	set_module_setting('lastupdate',date("Y-m-d H:i:s",strtotime("+ 300 seconds")));
	$sqlz2="UPDATE ".db_prefix("accounts")." SET laston = '".date("Y-m-d H:i:s",strtotime("+ 300 seconds"))."', alive = '1', loggedin = '1', lasthit = '".date("Y-m-d H:i:s",strtotime("+ 300 seconds"))."', location = '".get_module_setting('npcloc')."', hitpoints = '1000' WHERE acctid = '".get_module_setting('npcid')."'";
	db_query($sqlz2);
	$sqlz2 = "DELETE FROM ".db_prefix("mail")." WHERE msgto='".get_module_setting('npcid')."'";
	db_query($sqlz2);
}

function MarktfrauPetra_comment(){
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
			if ($rowz4['charm'] > -1 and $rowz4['charm'] < 4) $charm="pretty darn ugly";
			if ($rowz4['charm'] > 3 and $rowz4['charm'] < 7) $charm="ugly";
			if ($rowz4['charm'] > 6 and $rowz4['charm'] < 11) $charm="average";
			if ($rowz4['charm'] > 10 and $rowz4['charm'] < 14) $charm="cute";
			if ($rowz4['charm'] > 13 and $rowz4['charm'] < 17) $charm="looking good";
			if ($rowz4['charm'] > 16 and $rowz4['charm'] < 20) $charm="Beautiful";
			if ($rowz4['charm'] > 19 and $rowz4['charm'] < 23) $charm="Hot`n";
			if ($rowz4['charm'] > 22 and $rowz4['charm'] < 27) $charm="Smokin' Hot";
			if ($rowz4['charm'] > 26 and $rowz4['charm'] < 30) $charm="Dreamy";
			if ($rowz4['charm'] > 29) $charm="one of the fairest in the land";
			$comm9 = call_user_func_array("sprintf_translate",array ("I hear that %s is %s. *wink2*", $rowz4['name'], $charm));
			db_free_result($resultz4);
										
			
			$castle= get_module_setting('castleloc','lonnycastle');	 //Just for faster writing of the strings.
			$user = $session['user']['name'];						//Just for faster writing of the strings.
									
			$comm10 = translate_inline("Hello everyone.");
			$comm12 = translate_inline("What's up? *biggrin*");
			$comm13 = translate_inline("Ack....");
			$comm14 = translate_inline("What? ");	
			$comm15	= call_user_func_array("sprintf_translate",array ("I've heard tales of ghosts in %s castle", $castle));	
			$comm16 = call_user_func_array("sprintf_translate",array ("What a wounderful day. Maybe not for %s, but who cares about this person?", $user));
			$comm17 = translate_inline("The Village Healer sells potions that you can carry along with you.");
			$comm18 = translate_inline("One can get tatooed at Petra's. ");
			$comm19 = translate_inline("Buy gifts for me or someone else at the giftshop. ");
			$comm20	= translate_inline("Earn Gems and Gold trading at the various Trading Posts!");	
			$comm21 = translate_inline("::slams an Ale");
			$comm22 = translate_inline(":: falls asleep");
			$comm23 = translate_inline(":: slaps ".$user);
			$comm24 = translate_inline("I wish that everybody likes me");
			$comm25	= call_user_func_array("sprintf_translate",array ("How bout that weather? I see it's %s. *biggrin*", translate_inline(get_module_setting('weather','weather'))));
			$comm26 = translate_inline("Are you nuts? ");
			$comm27 = translate_inline("Are you crazy? ");
			$comm28 = translate_inline("This is a stupid city.");
			$comm29 = translate_inline("This one time at Band Camp.... ");
			$comm30	= translate_inline("Huh? ");
			$comm31 = call_user_func_array("sprintf_translate",array ("Hi %s.", $user));
			$comm32 = call_user_func_array("sprintf_translate",array ("Hey %s .", $user));
			$comm33 = translate_inline("*news* I have fallen and can't get up.*news*");
			$comm34 = call_user_func_array("sprintf_translate",array ("*news* %s `7has fallen and can't get up.", $user));
			$comm35	= translate_inline("*news* I have a few too many ale's at the inn.*news*");	
			$comm36 = call_user_func_array("sprintf_translate",array (":: pokes %s ", $user));
			$comm37 = call_user_func_array("sprintf_translate",array (":: kicks %s ", $user));
			$comm38 = call_user_func_array("sprintf_translate",array (":: gives %s `&a wedgie.",$user));
			$comm39 = call_user_func_array("sprintf_translate",array (":: puts a kick-me sign on %s's `&back", $user));
			$comm40	= call_user_func_array("sprintf_translate",array (":: takes %s's %s `&and shoves it up their nose. ", $user, $session['user']['weapon']));	
			$comm41 = call_user_func_array("sprintf_translate",array ("You want a piece of me %s ?" , $user));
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
			$comm54 = call_user_func_array("sprintf_translate",array ("Hi %s Have you slept well?", $user));
			$comm55 = call_user_func_array("sprintf_translate",array ("Hi %s How are you?", $user));
			$comm56 = call_user_func_array("sprintf_translate",array ("Hi %s I've seen you once befor, haven't I?", $user));
			$comm57 = call_user_func_array("sprintf_translate",array ("Oh no! It's %s I tought there was an important person", $user));
			$comm58 = call_user_func_array("sprintf_translate",array (" %s Do you enjoy the food in Dracos Diner?", $user));
			$comm59 = translate_inline("Have you heard about our latest hero?");
			$comm60 = translate_inline("I am so tired");
			$comm61 = call_user_func_array("sprintf_translate",array ("%sYou look tired, don't you.", $user));
			$comm62 = call_user_func_array("sprintf_translate",array ("%sWas your last battle successul?", $user));
			$comm63 = call_user_func_array("sprintf_translate",array ("%sSend Ramius Greeting. You're surely see him on you next dieing.", $user));
			$comm64 = call_user_func_array("sprintf_translate",array ("%sYou look hungry. If I have enough time, I would give you someting free in the inn, I like you, but I haven't the time.", $user));
			$comm65 = call_user_func_array("sprintf_translate",array ("%sYou're better as a dream", $user));
			$comm66 = translate_inline("Hello everyone. I wish you a good day");
			$comm67 = call_user_func_array("sprintf_translate",array ("%s I wish a good day", $user));
			$comm68 = call_user_func_array("sprintf_translate",array ("Schni-Scha-Schnappi. Schnappi-Schappi-Schu. %s If think I'm stupid, Look on yourself", $user));
			$comm69 = translate_inline("This ist a great day");
			$comm70 = translate_inline(":: wants a drink");
			$comm71 = translate_inline(":: wants somthing to eat");
			$comm72 = call_user_func_array("sprintf_translate",array (":: kisses %s", $user));
			$comm73 = translate_inline(":: sits on the bench next to Dracos Diner");
			$comm74 = translate_inline("Hmmm, I forgot what I wanted to say.");
			$comm75 = translate_inline(":: wears red clothes");
			$comm76 = translate_inline("I'm in such a bad mood. All of my frieds aren't here.");
			$comm77 = call_user_func_array("sprintf_translate",array ("Hey %s. Do you want to be my friend? ", $user));
			$comm78 = translate_inline(":: reads the latest news");
			$comm79 = translate_inline("Wow. Have you heard the latest news?");
			$comm80 = translate_inline("sings a song");
			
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
						80=>$comm80
						);
			//end setup commentary array
			{
				db_query("INSERT INTO ".db_prefix("commentary")." (postdate,section,author,comment) VALUES (now(),'".$texts['section']."','".get_module_setting('npcid')."',\"".$sayit[$k]."\")");
			}
}
?>