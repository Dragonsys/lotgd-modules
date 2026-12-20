<?php
	global $session;
	$op = httpget("op");
	$op2 = httpget("op2");
	$op3 = httpget("op3");
	page_header("Hoan's Detective Agency");
	$victim=array("","Palace Guard","Tax Collector","Archbishop","Regent","Royal Cartographer");
	$location=array("","The Petshop","The Haunted Library","The Igloo Inn","Saucy's Kitchen","Haberdashery","Sichae's Apple Shop","The Hall of Fame","Bluspring's Training","Ye Olde Bank","The Gardens");
	$weapon=array("","Sleep Spell","Morning Star","Frying Pan","Magic Rope","Mild Hemlock","Dragon Dust","Putrid Dung","Coma Spell","Candlestick","Pillow");
	$person=array("","Jester","Advisor","Duke","Sheriff","Count","Bishop","Councilman","Coiffeur","General","Cardinal");
	$who=get_module_setting("who");
	$inv=get_module_setting("involved");
	$aweapon=get_module_setting("aweapon");
	$alocation=get_module_setting("alocation");
	$aperson=get_module_setting("aperson");
	$left=get_module_setting("left");
	$sturns=get_module_setting("turns");
	if($op==""){
		if (get_module_setting("left")==0){
			output("`c`b`^The Assault has been Solved!`b`c`2`n");
			$sql3 = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'clues' AND setting = 'solved' AND value = 1";
			$result3 = db_query($sql3);
			if (db_num_rows($result3)==0){
				output("Unfortunately, nobody from the kingdom was able to solve the mystery successfully so `@Detective Hoan`2 figured it out on his own.");
				output("`n`nThe Assailant was: `b`^The %s`b`2.",$person[$aperson]);
				output("`nThe Weapon was: `b`^%s`b`2.",$weapon[$aweapon]);
				output("`nThe Location was: `b`^%s`b`2.",$location[$alocation]);
			}else{
				output("The mystery has been solved and an award has been sent to `b`^%s`b`2.",get_module_setting("name"));
				output("`n`nThe Assailant was: `b`^The %s`b`2.",$person[$aperson]);
				output("`nThe Weapon was: `b`^%s`b`2.",$weapon[$aweapon]);
				output("`nThe Location was: `b`^%s`b`2.",$location[$alocation]);
				output("`n`n`nHere is a complete list of all detectives that had the correct answer:`n`n");
				for ($i=0;$i<db_num_rows($result3);$i++){
					$row3 = db_fetch_assoc($result3);
					$id3 = $row3['acctid'];
					$name3=$row3['name'];
					output("`c`2~ `^%s `2~`c",$name3);
				}
			}
			output("`n`n`\$Hoan's Detective Agency will be closed until another Mystery occurs.");
			villagenav();
		}else{
			output("`c`b`^Detective Hoan's Office`b`c`2`n");
			output("You enter a dimly lit office and see `@Hoan the Detective`2 sitting at his desk.`n`n");
			if (get_module_pref("start")==0){
				$asked=get_module_pref("asked");
				$turns=3-get_module_pref("turns");
				output("`3'Thank you for stopping by'`2 he says. `3'You see, we have a problem in the kingdom. It seems like there's been an attack on the `%%s`3 and he's been found unconscious.",$victim[$who]);
				output("I'm going to need your help to figure out who committed this horrible deed.'");
				output("`n`nYou wait for the Detective to explain more.");
				output("`n`n`3'Err... that's pretty much all I can tell you.  You have to figure who the assailant was, where the assault occurred, and what the weapon used in the assault was.'");
				output("`n`n`#'Can you tell me ANYTHING else??'`2 you ask.");
				output("`n`n`3'Here, take a look at the rules. I wrote them down for you to review,'`2 he says as he hands you a piece of paper.");
				output("`n`n`2The Detective reminds you that you can perform `^%s`2 %s today. You will be able to ask for inside info about weapons `^%s `2%s today.",$asked,translate_inline($asked<>1?"inquiries":"inquiry"),$turns,translate_inline($turns<>1?"times":"time"));
				addnav("Read the Rules","runmodule.php?module=clues&op=rules");
				set_module_pref("start",1);
			}else{
				if (get_module_pref("solved")==0){
					$asked=get_module_pref("asked");
					$turns=3-get_module_pref("turns");
					output("`3'Welcome back,'`2 says the detective.  `3'Are you ready to solve the mystery of who assaulted the `%%s`3? Remember, you only get one chance to do it!'",$victim[$who]);
					if ($left==1) output("`n`n`3'Also, today is the last day you'll have a chance to enter a solution. The king is demanding an answer.'");
					if ($asked>0) output("`n`n`2The Detective reminds you that you can perform `^%s`2 %s today. You will be able to ask for inside info about weapons `^%s `2%s today.",$asked,translate_inline($asked<>1?"inquiries":"inquiry"),$turns,translate_inline($turns<>1?"times":"time"));
					else output("`n`n`2The Detective reminds you that you're out of inquiries that you can perform today.");
					rawoutput("<form action='runmodule.php?module=clues&op=submit' method='POST'>");
					if ($inv==6){
						$form = array(
							"person"=>"Assailant,enum,0,<Assailant>,1,Jester,2,Advisor,3,Duke,4,Sheriff,5,Count,6,Bishop",
							"weapon"=>"Weapon,enum,0,<Weapon>,1,Sleep Spell,2,Morning Star,3,Frying Pan,4,Magic Rope,5,Mild Hemlock,6,Dragon Dust",
							"location"=>"Location,enum,0,<Location>,1,Petshop,2,The Haunted Library,3,Igloo Inn,4,Saucy's Kitchen,5,Haberdashery,6,Sichae's Apple Shop",
						);
					}elseif($inv==7){
						$form = array(
							"Submitting a Solution,note",
							"person"=>"Assailant,enum,0,<Assailant>,1,Jester,2,Advisor,3,Duke,4,Sheriff,5,Count,6,Bishop,7,Councilman",
							"weapon"=>"Weapon,enum,0,<Weapon>,1,Sleep Spell,2,Morning Star,3,Frying Pan,4,Magic Rope,5,Mild Hemlock,6,Dragon Dust,7,Putrid Dung",
							"location"=>"Location,enum,0,<Location>,1,Petshop,2,The Haunted Library,3,Igloo Inn,4,Saucy's Kitchen,5,Haberdashery,6,Sichae's Apple Shop,7,Hall of Fame",
						);
					}elseif($inv==8){
						$form = array(
							"Submitting a Solution,note",
							"person"=>"Assailant,enum,0,<Assailant>,1,Jester,2,Advisor,3,Duke,4,Sheriff,5,Count,6,Bishop,7,Councilman,8,Coiffeur",
							"weapon"=>"Weapon,enum,0,<Weapon>,1,Sleep Spell,2,Morning Star,3,Frying Pan,4,Magic Rope,5,Mild Hemlock,6,Dragon Dust,7,Putrid Dung,8,Coma Spell",
							"location"=>"Location,enum,0,<Location>,1,Petshop,2,The Haunted Library,3,Igloo Inn,4,Saucy's Kitchen,5,Haberdashery,6,Sichae's Apple Shop,7,Hall of Fame,8,Training",
						);
					}elseif($inv==9){
						$form = array(
							"Submitting a Solution,note",
							"person"=>"Assailant,enum,0,<Assailant>,1,Jester,2,Advisor,3,Duke,4,Sheriff,5,Count,6,Bishop,7,Councilman,8,Coiffeur,9,General",
							"weapon"=>"Weapon,enum,0,<Weapon>,1,Sleep Spell,2,Morning Star,3,Frying Pan,4,Magic Rope,5,Mild Hemlock,6,Dragon Dust,7,Putrid Dung,8,Coma Spell,9,Candlestick",
							"location"=>"Location,enum,0,<Location>,1,Petshop,2,The Haunted Library,3,Igloo Inn,4,Saucy's Kitchen,5,Haberdashery,6,Sichae's Apple Shop,7,Hall of Fame,8,Training,9,Bank",
						);
					}elseif($inv==10){
						$form = array(
							"Submitting a Solution,note",
							"person"=>"Assailant,enum,0,<Assailant>,1,Jester,2,Advisor,3,Duke,4,Sheriff,5,Count,6,Bishop,7,Councilman,8,Coiffeur,9,General,10,Cardinal",
							"weapon"=>"Weapon,enum,0,<Weapon>,1,Sleep Spell,2,Morning Star,3,Frying Pan,4,Magic Rope,5,Mild Hemlock,6,Dragon Dust,7,Putrid Dung,8,Coma Spell,9,Candlestick,10,Pillow",
							"location"=>"Location,enum,0,<Location>,1,Petshop,2,The Haunted Library,3,Igloo Inn,4,Saucy's Kitchen,5,Haberdashery,6,Sichae's Apple Shop,7,Hall of Fame,8,Training,9,Bank,10,Gardens",
						);
					}
					require_once("lib/showform.php");
					showform($form, array(), true);
					$mix = translate_inline("Submit Your Solution");
					rawoutput("<input type='submit' class='button' value='$mix'>");
					rawoutput("</form>");
					addnav("", "runmodule.php?module=clues&op=submit");
				}else{
					output("`3'It's nice to see you back.  However, since you've already entered a solution there's not too much more for you to do here,'`2 explains the detective.");
				}
				addnav("Review the Rules","runmodule.php?module=clues&op=rules");
				villagenav();
			}
		}
	}elseif($op=="submit"){
		$subper=httppost('person');
		$subwea=httppost('weapon');
		$subloc=httppost('location');
		if ($subper==0 || $subwea==0 || $subloc==0){
			output("`3'Since you only get one chance to submit an answer, I strongly recommend you try to have an answer for all three parts to the solution. Why don't you try again?'`2 says the detective.");
			addnav("Try Again","runmodule.php?module=clues");
		}else{
			output("`3'Thank you very much! Your answer has been recorded.  If you are correct, you'll receive a notice by YoM when the King reviews the case. If you're wrong, your answer will fade into obscurity,'`2 says the detective.");
			if ($subper==get_module_setting("aperson") && $subwea==get_module_setting("aweapon") && $subloc==get_module_setting("alocation")){
				set_module_pref("solved",1);
				increment_module_pref("solvedhof",1);
				debuglog("submitted the correct solution to Hoan's Mystery.");
			}else{
				set_module_pref("solved",2);
				debuglog("submitted the incorrect solution to Hoan's Mystery.");
			}
		}
		villagenav();
	}elseif($op=="rules"){
		rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
		rawoutput("<tr class='trhead'><td>");
		rawoutput("<big>");
		output("`c`bRules For Solving the Assault of the %s`c`b",$victim[$who]);
		rawoutput("</big>");
		rawoutput("</td></tr>");
		rawoutput("<tr class='trhilight'><td>");
		output("`c`b`@General Plan`c`b");
		output("`n1. You will need to find out three pieces of information to solve the crime:`n`n`b`cWhere the assault occurred`nWith What Weapon`nWho did it`b`c");
		if ($left>1) output("`n`22. The King needs an answer to these 3 questions within the next `^%s`2 %s.  If you believe you know the answers then come here and give your report.",$left,translate_inline($left>1?"days":"day"));
		else output("`n`22. The King needs an answer to these 3 questions TODAY! If you believe you know the answers then come here and give your report.",$left,translate_inline($left>1?"days":"day"));
		output("`n`@3. You may give only one report.  You won't know if you're right or wrong until after the King has closed the inquiry.");
		output("`n`24. Gather information by going to any of the `^%s locations`2 where it is believed that the assault occurred.",$inv);
		output("`n`@5. Each new day you may ask a question.  Go to any of the assault locations to ask for more information about the area you are currently researching.");
		output("Don't worry.  If you miss a day, you will be able to save up to 3 days worth of questioning if you can't ask something every day.");
		output("`n`26.  Think carefully about sharing information. There's going to be a reward given once the mystery is solved. However, the reward will only be given to one detective drawn randomly from the list of detectives that have successfully solved the case.");
		output("If you have the correct answer and tell everyone, it means your odds of winning go down!");
		if(get_module_setting("token")>0) output("Of course, all participants that submit a correct answer will at least get a token gift.");
		output("`n`@7.  There's no penalty for guessing, but once you put in your answer you're done for this mystery!");
		output("`c`b`&`nDetails About Location`c`b");
		output("`nThe following locations are believed to be where the Assault occurred:`c`n");
		for ($i=1;$i<=$inv;$i++) {
			output("`&~ `@%s `&~`n",$location[$i]);
		}
		output("`n`cThe owner at the location will only tell you if you're in the right place if you ask at the location where the assault occurred.");
		output("In other words, if you keep records or get lucky, you can figure out where the assault occurred without too much effort.");
		output("`c`b`^`nDetails About the Weapon`c`b");
		output("`nFor some reason, it seems like a lot of the owners know what weapon was used. If you go to any location you can ask if the owner knows what the weapon was.");
		output("`nMost of the time you'll get an answer about what weapon wasn't used.  Keep careful track and you can figure it out through the process of elimination.");
		output("`nAn owner at one location every day will know exactly what the weapon was.  However, the person who knows changes everyday.");
		output("`n`nIf you decide to spend `b%s `b%s at a location chatting with the owner you can find out if this site has the 'inside information' about the weapon. You can 'chat up' the owners at 3 different locations before asking for details on the weapon.",$sturns,translate_inline($sturns>1?"turns":"turn"));
		output("Spend time at the right place and you'll find out what the weapon is!");
		output("`c`b`Q`nDetails About Who Committed the Assault`c`b`n");
		output("Finding the assailant will be the hardest part of the investigation.  You'll never get a straight answer about who did it. The owner of each store can only testify who they know DIDN'T commit the crime.");
		output("Only through peristence and the process of elimination will you be able to figure out who did it.  This can be frustrating though, because despite the best research you may not know for sure who did it before the time is up.");
		rawoutput("</td></tr>");
		rawoutput("</table>");
		addnav("Back to the Office","runmodule.php?module=clues");
		villagenav();
	}elseif($op=="research"){
		$header=array("","Ye Olde Pet Shoppe","The Haunted Library","The Igloo Inn","Saucy's Kitchen","Deimos' Haberdashery","Sichae's Apple Shop","Hall of Fame","Bluspring's Warrior Training","Ye Olde Bank","The Gardens");
		$title=array("","","`c`b`QThe `\$Haunted `QLibrary`c`b`n","`&`c`bThe Igloo Inn`b`c`n","`&`b`cSaucy's Kitchen`b`c","`c`b`\$Deimos' Haberdashery`b`c","","`b`^`cHall of Fame`c`b","`b`cBluspring's Warrior Training`c`b","`^`b`cYe Olde Bank`c`b","`2`b`cThe Gardens`c`b`n`n");
		$owner=array("","`2the small woman","the Spectre","the Bartender","`QSaucy`\$Wench","`\$Deimos","Sichae","the Archivist","the Master","`@Elessa","the Gardener");
		$speakc=array("","`2","`4","`&","`&","`\$","`6","`2","`^","`5","`2");
		$textc=array("","`2","`Q","`0","`0","`0","`2","`2","`0","`6","`0");
		page_header("%s",$header[$op3]);
		output("%s%s",$title[$op3],$textc[$op3]);
		if ($op2=="chat"){
			if (get_module_pref("asked")==0){
				output("You begin to chat with %s%s but before you get anywhere in the conversation you realize that you've already finished your inquiry for today.",$owner[$op3],$textc[$op3]);
				output("`n`nYou'll have to wait until tomorrow to chat with anyone.");
			}elseif ($session['user']['turns']<get_module_setting("turns")){
				output("You begin to chat with %s%s but you realize that you're running out of time!! You better head out. Maybe next time you can chat when you have some more turns.",$owner[$op3],$textc[$op3]);
			}else{
				output("You decide to chat with %s%s. You try to act casually but some of your anxiety shows.  You're very interested in finding out if %s%s knows which weapon was used in the assault.`n`n",$owner[$op3],$textc[$op3],$owner[$op3],$textc[$op3]);
				if (get_module_setting("inloc")==$op3){
					output("%s'Now that you mention it, I think I do have some inside information on what weapon was used,' %s%s%s says.",$speakc[$op3],$textc[$op3],$owner[$op3],$textc[$op3]);
					output("`n`nAfter further talks, you finally figure out that the weapon used in the assault was a `b`%%s%s`b.",$weapon[$aweapon],$textc[$op3]);
					output("`n`nCongratulations! You have found out the weapon used in the assault! You've used your inquiry for the day and `^%s `@%s%s but it was well worth it.",$sturns,translate_inline($sturns>1?"turns":"turn"),$textc[$op3]);
					increment_module_pref("asked",-1);
					debuglog("used $sturns turns and their inquiry to find out the weapon used in Hoan's Mystery.");
				}else{
					output("%s'Well, I appreciate you spending the time talking with me about this.  However, I have to admit that I don't know what weapon was used in the assault.  I may be able to help narrow it down for you by telling you which weapon `iwasn't`i used, but I can't do too much more,'%s explains %s%s.",$speakc[$op3],$textc[$op3],$owner[$op3],$textc[$op3]);
					output("`n`nIt looks like you won't get a definitive answer about the weapon from here today. You've spent `^%s `@%s%s.",$sturns,translate_inline($sturns>1?"turns":"turn"),$textc[$op3]);
					debuglog("used $sturns turns but were unable to get any new information while chatting in Hoan's Mystery.");
				}
				increment_module_pref("turns",1);
				$session['user']['turns']-=$sturns;
			}
		}elseif ($op2=="location"){
			if (get_module_pref("asked")==0){
				output("You're about to ask if the assault occurred here but you remember that you're out of inquiries for the day.");
			}else{
				output("You ask if the assault occurred here.`n`n");
				if (get_module_setting("alocation")==$op3){
					output("%s'Yes! You're right.  There was some very suspicious activity here the night of the incident.  I'm 100 percent sure that the assault happened here!'%s exclaims %s%s.",$speakc[$op3],$textc[$op3],$owner[$op3],$textc[$op3]);
					output("`n`nCongratulations! You have figured out the location of the assault.  You've used your inquiry for the day but it was definitely worth it!");
					debuglog("used their inquiry to find out that $noloc WAS the location of the assault in Hoan's Mystery.");
				}else{
					$noloc=$location[$op3];
					output("%s'No, I'm sorry, it didn't happen here. I hope that information helps you,'%s says %s%s.",$speakc[$op3],$textc[$op3],$owner[$op3],$textc[$op3]);
					debuglog("used their inquiry to find out that $noloc was NOT the location of the assault in Hoan's Mystery.");
				}
				increment_module_pref("asked",-1);
			}
		}elseif ($op2=="person" || $op2=="weapon"){
			if (get_module_pref("asked")==0){
				if ($op2=="person") output("You're about to ask who committed the assault but you remember that you're out of inquiries for the day.");
				else output("You're about to ask about the weapon that was used in the assault but you remember that you're out of inquiries for the day.");
			}else{
				$guess=e_rand(1,get_module_setting("involved"));
				if ($guess==get_module_setting("a".$op2)) $guess++;
				if ($guess>get_module_setting("involved")) $guess=1;
				output("You start asking some careful questions about the assault.");
				if ($op2=="person"){
					output("`#'Can you tell me who committed the crime?'%s you ask.",$textc[$op3]);
					$no=$person[$guess];
				}else{
					output("`#'Can you tell me what weapon was used to commit the crime?'%s you ask.",$textc[$op3]);
					$no=$weapon[$guess];
				}
				output("`n`n%s'Unfortunately, I don't know the answer to that question.",$speakc[$op3]);
				if ($op2=="person") output("However, I can tell you someone who I know is completely innocent.  The assailant is not the `b%s`b,'%s says %s%s.",$no,$textc[$op3],$owner[$op3],$textc[$op3]);
				else output("However, I can tell you that I know one of the weapons that wasn't used.  There's no way the assailant used a `b%s`b to commit the crime,'%s says %s%s.",$no,$textc[$op3],$owner[$op3],$textc[$op3]);
				debuglog("used their inquiry to find out that $no was not the $op2 involved in the assault in Hoan's Mystery.");
				increment_module_pref("asked",-1);
			}
		}
		if ($op3==1) addnav("Return to the Front Desk","runmodule.php?module=petshop&op=entershop");
		elseif ($op3==2) addnav("Return to the Library","runmodule.php?module=hauntedlibrary");
		elseif ($op3==3) addnav("Return to the Igloo Inn","runmodule.php?module=holidayhotel");
		elseif ($op3==4) addnav("Return to Saucy's Kitchen","runmodule.php?module=kitchen&op=food");
		elseif ($op3==5) addnav("Return to Deimos' Haberdashery","runmodule.php?module=haberdasher");
		elseif ($op3==6) addnav("Return to Sichae's Apple Shop","runmodule.php?module=sichshop&op=enter");
		elseif ($op3==7) addnav("Return to the Hall of Fame","runmodule.php?module=hof");
		elseif ($op3==8) addnav("Return to Bluspring's Training","runmodule.php?module=train");
		elseif ($op3==9) addnav("Return to Ye Olde Bank","bank.php");
		elseif ($op3==10) addnav("Return to the Gardens","runmodule.php?module=gardens");
		villagenav();
	}elseif ($op=="hof"){
		$page = httpget('page');
		page_header("Hall of Fame");
		$pp = 40;
		$pageoffset = (int)$page;
		if ($pageoffset > 0) $pageoffset--;
		$pageoffset *= $pp;
		$limit = "LIMIT $pageoffset,$pp";
		$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename = 'clues' AND setting = 'solvedhof' AND value > 0";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$total = $row['c'];
		$count = db_num_rows($result);
		if (($pageoffset + $pp) < $total){
			$cond = $pageoffset + $pp;
		}else{
			$cond = $total;
		}
		$sql = "SELECT ".db_prefix("module_userprefs").".value, ".db_prefix("accounts").".name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'clues' AND setting = 'solvedhof' AND value > 0 ORDER BY (value+0) DESC $limit";
		$result = db_query($sql);
		$rank = translate_inline("Rank");
		$name = translate_inline("Name");
		$mysteryhof = translate_inline("Mysteries Solved");
		$none = translate_inline("No Mysteries Solved");
		output("`b`c`@Greatest `2Detectives `@in the Land`c`b`n");
		rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
		rawoutput("<tr class='trhead'><td>$rank</td><td>$name</td><td>$mysteryhof</td></tr>");
		if (db_num_rows($result)==0) output_notl("<tr class='trlight'><td colspan='4' align='center'>`&$none`0</td></tr>",true);
		else{
			for($i = $pageoffset; $i < $cond && $count; $i++) {
				$row = db_fetch_assoc($result);
				if ($row['name']==$session['user']['name']){
					rawoutput("<tr class='trhilight'><td>");
				}else{
					rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td>");
				}
				$j=$i+1;
				output_notl("$j.");
				rawoutput("</td><td>");
				output_notl("`&%s`0",$row['name']);
				rawoutput("</td><td>");
				output_notl("`c`b`Q%s`c`b`0",$row['value']);
				rawoutput("</td></tr>");
			}
		}
		rawoutput("</table>");
		if ($total>$pp){
			addnav("Pages");
			for ($p=0;$p<$total;$p+=$pp){
				addnav(array("Page %s (%s-%s)", ($p/$pp+1), ($p+1), min($p+$pp,$total)), "runmodule.php?module=clues&op=hof&page=".($p/$pp+1));
			}
		}
		addnav("Return");
		addnav("Back to HoF", "hof.php");
		villagenav();
	}
page_footer();
?>