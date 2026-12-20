<?php
/*
Details:
 * This is a module that allows you to run an easteregg hunt
 * Hall of Fame code based upon code by Billie Kennedy in the Orchard module
History Log:
 v1.0:
 o Stable
*/

function easteregghunt_getmoduleinfo(){
	$info = array(
		"name"=>"Easter Egg Hunt", 
		"version"=>"1.0",
		"author"=>"`@CortalUX", 
		"download"=>"http://dragonprime.net/users/CortalUX/easterpack.zip", 
		"category"=>"General",
		"settings"=>array(
			"Easter Egg Hunt - Distribution,title",
			"abigail"=>"What letters does abigail sell?,text|abigail",
			"abigail-gems"=>"How many gems does she charge for a letter,int|10",
			"markun"=>"What letters does markun sell?,text|wxyzmakko",
			"markun-gems"=>"How many gems does he charge for a letter,int|10",
			"Easter Egg Hunt - Points,title",
			"pointsforname"=>"Points for making loginname?,int|100",
			"codeone"=>"Code one?,text|green",
			"pcodeone"=>"Points for making code one?,int|50",
			"codetwo"=>"Code two?,text|dragon",
			"pcodetwo"=>"Points for making code two?,int|60",
			"codethree"=>"Code three?,text|qexelcrag",
			"pcodethree"=>"Points for making code three?,int|50",
			"codefour"=>"Code four?,text|easter",
			"pcodefour"=>"Points for making code four?,int|50",
			"(only login redeeming can be turned off by setting points to 0),note",
			"Easter Egg Hunt - Pages,title",
			"hallfame"=>"Show users with most points in hall of fame?,bool|1",
		),
		"prefs"=>array(
			"Easter Egg Hunt - General,title",
			"points"=>"Easter Egg Hunt points?,int|0",
			"letters"=>"Current Letters,viewonly",
			"(comma seperated left side is letter right side is amount),note",
			"Easter Egg Hunt - Vendors,title",
			"vchance"=>"Vendor chances left?,int|3",
			"chance"=>"Seen all vendors?,bool|0",
			"curvendor"=>"Vendor?,enum,0,None,1,Abigail",
		),
		"requires"=>array(
			"eastertown" => "1.0|`@CortalUX, http://dragonprime.net/users/CortalUX/easterpack.zip",
			"easterbank" => "1.0|`@CortalUX, http://dragonprime.net/users/CortalUX/easterpack.zip",
		),
	);
	return $info;
}

function easteregghunt_install(){
	module_addhook("newday");
	module_addhook("village");
	module_addhook("villagetext");
	module_addhook("easterbank-text");
	module_addhook("easterbank-footer");
	module_addhook("footer-hof");
	module_addhook("charstats");
	module_addhook("training-victory");
	module_addhook("training-defeat");
	module_addhook("pvpwin");
	module_addhook("pvploss");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");
	module_addeventhook("village","\$chance=get_module_pref(\"chance\", \"easteregghunt\");return (\$bought?0:50);");
	return true;
}

function easteregghunt_uninstall(){
	return true;
}

function easteregghunt_dohook($hookname, $args){
	global $session;
	switch ($hookname){
		case "newday":
			set_module_pref("chance",0);
		break;
		case "villagetext":
		break;
		case "village":
		break;
		case "easterbank-text":
			output("`n`7\"&By the way %s, I can redeem easter eggs for ye %s,`7\" Whitton whispers, with a large smile.",$session['user']['sex']?"Miss":"Miladdo");
			output("`n`@Code one: `^%s",get_module_setting("codeone"));
			output("`n`@Code two: `^%s",get_module_setting("codetwo"));
			output("`n`@Code three: `^%s",get_module_setting("codethree"));
			output("`n`@Code four: `^%s",get_module_setting("codefour"));
		break;
		case "easterbank-footer":
			addnav("Easter Egg Points");
			if (get_module_setting("pointsforname")>0) {
				addnav("Your Login","runmodule.php?module=easteregghunt&op=redeem&type=login");
			}
			addnav("Code One","runmodule.php?module=easteregghunt&op=redeem&type=one");
			addnav("Code Two","runmodule.php?module=easteregghunt&op=redeem&type=two");
			addnav("Code Three","runmodule.php?module=easteregghunt&op=redeem&type=three");
			addnav("Code Four","runmodule.php?module=easteregghunt&op=redeem&type=four");
		break;
		case "footer-hof":
			if (get_module_setting('hallfame')==1) {
				addnav("Warrior Rankings");
				addnav("Easter Egg Hunt", "runmodule.php?module=easteregghunt&op=hallfame");
			}
		break;
		case "charstats":
			addcharstat("Personal Info");
			addcharstat("Easter Egg Letters",easteregghunt_getletters($session['user']['acctid']));
			addcharstat("Personal Info");
			addcharstat("Easter Egg Points",get_module_pref('points'));
		break;
		case "training-victory":
			$l = easteregghunt_inrletter("trainingwin");
			easteregghunt_addletter($session['user']['acctid'],$l,1);
			output("`n`^Your old Master hands you a letter `@%s`^ Egg for the Easter Egg hunt.",$l);
		break;
		case "training-defeat":
			$l = easteregghunt_inrletter("trainingdefeat");
			easteregghunt_addletter($session['user']['acctid'],$l,1);
			output("`n`^Your Master hands you a letter `@%s`^ Egg for the Easter Egg hunt.",$l);
		break;
		case "pvpwin":
			easteregghunt_addletter($session['user']['acctid'],"P",2);
			output("`n`^You find two letter `@P`^ Eggs lying on the ground for the Easter Egg hunt.");
		break;
		case "pvploss":
			$l = easteregghunt_inrletter("pvplose");
			if (easteregghunt_amletter($session['user']['acctid'],$l)>0) {
				easteregghunt_setletter($session['user']['acctid'],0,$l);
				output("`n`c`b`@While you keel over from losing the battle, you drop all your letter `^%s`@ eggs for the easter egg hunt.`b`c`0",$l);
			}
		break;
		case "battle-victory":
			if($args['type']=="forest"&&e_rand(1,10)==1) {
				$l = easteregghunt_inrletter("forestwin");
				easteregghunt_addletter($session['user']['acctid'],$l,1);
				output("`n`^You find a letter `@%s`^ egg lying on the ground for the Easter Egg hunt.",$l);
			}
		break;
		case "battle-defeat":
			if ($args['type']=="forest"&&e_rand(1,10)==1) {
				$l = easteregghunt_inrletter("forestlose");
				if (easteregghunt_amletter($session['user']['acctid'],$l)>0) {
					easteregghunt_setletter($session['user']['acctid'],0,$l);
					output("`n`c`b`@While you keel over from losing the battle, you drop all your letter `^%s`@ eggs for the easter egg hunt.`b`c`0",$l);
				}
			}
		break;
	}
	return $args;
}

function easteregghunt_run(){
	global $session;
	$op = httpget('op');
	switch ($op) {
		case "hallfame":
			easteregghunt_hallfame();
		break;
		case "redeem":
			easteregghunt_redeem();
		break;
		case "shop":
			easteregghunt_redeem();
		break;
	}
}

function easteregghunt_redeem() {
	global $session;
	$type = httpget('type');
	$conf = httpget('conf');
	if ($conf=="yes") {
		if ($type!='one') {
			$code = easteregghunt_filter($session['user']['login']);
			$points = get_module_setting("pointsforname");
			$n = "yer login";
		} else {
			$code = easteregghunt_filter(get_module_setting("code".$type));
			$points = get_module_setting("pcode".$type);
			$n = "code ".$type;
		}
		foreach (easteregghunt_str_split($code) as $x) {
			easteregghunt_remletter($session['user']['acctid'],$x,1);
		}
		set_module_pref('points',get_module_pref('points')+$points);
		output("`7\"`&Here ye go, %s points for %s.`7\" Whitton says, as he hands %s points to you.",$points,$n,$points);
	} else {
		output("`7\"&So, ye wan me ta redeem eggs for ye. I can redeem easter eggs for ye %s,`7\" Whitton whispers, with a large smile.",$session['user']['sex']?"Miss":"Miladdo");
	}
	output("`n`@Code one: `^%s",easteregghunt_filter(get_module_setting("codeone")));
	output("`n`@Code two: `^%s",easteregghunt_filter(get_module_setting("codetwo")));
	output("`n`@Code three: `^%s",easteregghunt_filter(get_module_setting("codethree")));
	output("`n`@Code four: `^%s",easteregghunt_filter(get_module_setting("codefour")));
	output("`n`#Code one redeems %s points, code two redeems %s points, code three redeems %s points and code four redeems %s points.",get_module_setting('pcodeone'),get_module_setting('pcodetwo'),get_module_setting('pcodethree'),get_module_setting('pcodefour'));
	if (get_module_setting("pointsforname")>0) {
		output("`n`@Your Login Eggs are '`^%s`@' and I can redeem that fer `#%s`@ points.",easteregghunt_filter($session['user']['login']),get_module_setting("pointsforname"));
		if (easteregghunt_lcheck($session['user']['login'],easteregghunt_filter($session['user']['login']))) {
			output("`n`QYe have the eggs for %s.","yer login");
			addnav("Redeem Yer Login","runmodule.php?module=easteregghunt&op=login&type=four&conf=yes");
		} else {
			output("`n`%Ye haven't got the eggs for %s.",translate_inline("yer login"));
		}
	}
	if (easteregghunt_lcheck($session['user']['login'],easteregghunt_filter(get_module_setting("codeone")))) {
		output("`n`QYe have the eggs for %s.",translate_inline("code one"));
		addnav("Redeem Code One","runmodule.php?module=easteregghunt&op=redeem&type=one&conf=yes");
	} else {
		output("`n`%Ye haven't got the eggs for %s.",translate_inline("code one"));
	}
	if (easteregghunt_lcheck($session['user']['login'],easteregghunt_filter(get_module_setting("codetwo")))) {
		output("`n`QYe have the eggs for %s.",translate_inline("code two"));
		addnav("Redeem Code Two","runmodule.php?module=easteregghunt&op=redeem&type=two&conf=yes");
	} else {
		output("`n`%Ye haven't got the eggs for %s.",translate_inline("code two"));
	}
	if (easteregghunt_lcheck($session['user']['login'],easteregghunt_filter(get_module_setting("codethree")))) {
		output("`n`QYe have the eggs for %s.",translate_inline("code three"));
		addnav("Redeem Code Three","runmodule.php?module=easteregghunt&op=redeem&type=three&conf=yes");
	} else {
		output("`n`%Ye haven't got the eggs for %s.",translate_inline("code three"));
	}
	if (easteregghunt_lcheck($session['user']['login'],easteregghunt_filter(get_module_setting("codefour")))) {
		output("`n`QYe have the eggs for %s.",translate_inline("code four"));
		addnav("Redeem Code Four","runmodule.php?module=easteregghunt&op=redeem&type=four&conf=yes");
	} else {
		output("`n`%Ye haven't got the eggs for %s.",translate_inline("code four"));
	}
}

function easteregghunt_runevent($type) {
	global $session;
	$vchance = get_module_pref('vchance');
	$chance = get_module_pref('chance');
	if ($vchance<=0) {
		set_module_pref('chance',1);
		set_module_pref('vchance',3);
	} elseif (get_module_pref('curvendor')!=0) {
		easteregghunt_vendor();
	} elseif (get_module_pref('curvendor')==0) {
		set_module_pref('vchance',$vchance-1);
		$t = e_rand(1,2);
		set_module_pref('curvendor',$t);
		easteregghunt_vendor();
	}
}

function easteregghunt_vendor() {
	global $session;
	$array=array();
	$array['1']['name']="Abigail";
	$array['1']['male']="Sir";
	$array['1']['female']="Madam";
	$array['1']['wear']="a diminutive elf in a green cloak";
	$array['1']['greet']="Happy Easter to ye, %s!";
	$array['2']['name']="Markun";
	$array['2']['male']="Miladdo";
	$array['2']['female']="Miss";
	$array['2']['wear']="a huge elf in a set of chainmail";
	$array['2']['greet']="Ello, me old footfungus! Stop staring %s!";
	$cur = get_module_pref('curvendor');
	$from = "village.php?";
	$gemword="gems";
	$cost=get_module_setting($array[$cur]['name']."-gems");
	if ($cost==1){
		$gemword="gem";
	}
	$op = httpget('op');
	if ($op == "") {
		output("`7While you are wandering idly, minding your own business, you are approached by ".$array[$cur]['wear'].".`n`n");
		$greeting = translate_inline($session['user']['sex']?$array[$cur]['female']:$array[$cur]['male']);
		output("\"`&".$array[$cur]['greet'], $greeting);
		output("`nCan I interest you in an egg for the competition?");
		output("`n`@I stock the following: `^%s",easteregghunt_filter(get_module_setting($array[$cur]['name'])));
		if ($cost == 1) {
			output("And, for you, only `%%s`& gem for an egg!", $cost);
		} else  {
			output("And, for you, only `%%s`& gems for an egg!", $cost);
		}
		output_notl("`7\"`n`n");
		output("`7You try to decide which egg to choose..");
		output("`n`@Click to Choose:`^ ");
		foreach (easteregghunt_str_split(easteregghunt_filter(get_module_setting($array[$cur]['name']))) as $l) {
			output_notl("<a href='".$from."op=shop&l=%s'>%s</a> ",$l,$l,true);
			addnav("","".$from."op=shop&l=%s");
		}
		addnav("Don't buy anything",$from."op=nope");
	}elseif($op=="nope"){
		output("`7You decide not to buy the egg from ".$array[$cur]['name'].".`n`n");
	}elseif($session['user']['gems']<$cost){
		if($session['user']['gems']==0){
			output("`7".$array[$cur]['name']." stares at your empty hand.`n`n");
		} else {
			if($session['user']['gems']==1){
				output("`7".$array[$cur]['name']." stares at the single gem in your hand.`n`n");
			} else {
				output("`7".$array[$cur]['name']." stares at the %s gems in your hand.`n`n", $session['user']['gems']);
			}
		}
		output("`7How can you buy an egg without enough gems?");
		addnav("Walk Away",$from."op=leave");
	}elseif($op=="shop"){
		$l = httpget('l');
		set_module_pref("bought",1);
		$session['user']['gems']-=$cost;
		debuglog("spent $cost gems on the $l egg");
		if ($cost == 1) {
			output("`7Agreeing to buy the %s egg, you hand over the %s gem.`n`n",
					$l, $cost);
		} else {
			output("`7Agreeing to buy the %s egg, you hand over the %s gems.`n`n",
					$l, $cost);
		}
		output("`7".$array[$cur]['name']." gives you the %s egg.`n`n", $l);
		easteregghunt_addletter($session['user']['acctid'],$l,1);
	}
	
	if ($op == "leave") {
		output("`5Not having any gems to buy an egg for the competition, you walk away.`n`n");
	}
	if ($op!="") {
		$session['user']['specialinc'] = "";
		set_module_pref('curvendor',0);
		villagenav();
	}
}

function easteregghunt_hallfame() {
	global $session;
	$page = httpget('page');
	page_header("Hall of Fame");
	$perpage = get_module_setting('perpage');
	if ($page=="") $page=1;
	$min = ($page-1)*$perpage;
	$limit = "LIMIT $min,$perpage";
	$sql = "SELECT COUNT(*) AS c FROM " . db_prefix("module_userprefs") . " WHERE modulename='easteregghunt' AND setting = 'points' AND value > 0";
	$result = db_query($sql);
	$row = db_fetch_assoc($result);
	$total = $row['c'];
	addnav("Pages");
	for($i = 0; $i < $total; $i+= $perpage) {
		$pnum = ($i/$perpage+1);
		$min = ($i+1);
		$max = min($i+$perpage,$total);
		addnav(array("Page %s (%s-%s)", $pnum, $min, $max), "runmodule.php?module=easteregghunt&op=hallfame&page=$pnum");
	}
	$sql = "SELECT module_userprefs.value,accounts.name FROM " . db_prefix("module_userprefs") . "," . db_prefix("accounts") . " WHERE acctid = userid AND modulename = 'easteregghunt' AND setting = 'points' AND value > 0 ORDER BY (value+0) DESC $limit";
	$result = db_query($sql);
	$name = translate_inline("Name");
	$points = translate_inline("Most Egg Points");
	$none = translate_inline("No Egg Points");
	rawoutput("<table border='0' cellpadding='2' cellspacing='1' align='center' bgcolor='#999999'>");
	rawoutput("<tr class='trhead'><td>$name</td><td>$points</td></tr>");
	if (db_num_rows($result)==0){
		output_notl("<tr class='trlight'><td colspan='2' align='center'>`&$none`0</td></tr>",true);
	} else{
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			if ($row['name']==$session['user']['name']){
				rawoutput("<tr class='trhilight'><td>");
			} else {
				rawoutput("<tr class='".($i%2?"trdark":"trlight")."'><td>");
			}
			output_notl("`&%s`0",$row['name']);
			rawoutput("</td><td>");
			output_notl("`@%s`0",$names[$row['value']]);
			rawoutput("</td></tr>");
		}
	}
	rawoutput("</table>");
	addnav("Other");
	addnav("Back to HoF", "hof.php");
	villagenav();
	page_footer();
}

function easteregghunt_getarray($user=1) {
	$letters = get_module_pref('letters',$user);
	$x = explode(",", $letters);
	$z = array();
	foreach ($x as $val) {
		$y = explode("|", $val);
		$a = $y[0];
		$b = $y[1];
		$z[$a]=$b;
	}
	return $z;
}

function easteregghunt_setarray($user=1,$array) {
	$w =(array)$array;
	$y = 0;
	foreach ($w as $letter => $amount) {
		$y++;
		if ($y==1) {
			$x=$letter."|".$amount;
		} else {
			$x.=",".$letter."|".$amount;
		}
	}
	set_module_pref('letters',$x,$user);
	return $z;
}

function easteregghunt_getletters($user=1) {
	$x = easteregghunt_getarray($user);
	$y = count($x);
	$z = 0;
	$a = "`@";
	foreach ($x as $letter => $amount) {
		$z++;
		$b = $y-1;
		if ($z==$y&&$y!==1) {
			$a.=" ".translate_inline("and")." `@".$amount."`^ '`@".$letter."`^'.";
		} elseif ($y==1||$z==1) {
			$a.=$amount."`^ '`@".$letter."`^'";
		} else {
			$a.="`^, `@".$amount."`^ '`@".$letter."`^'";
		}
	}
	if ($y==0) {
		$a = "`%".translate_inline("You have no easter egg letters.");
	}
}

function easteregghunt_addletter($user=1,$letter="A",$amount=1) {
	$w = easteregghunt_getarray($user);
	$x = strtoupper($letter);
	if (isset($w[$x])) {
		$w[$x]+=$amount;
	} else {
		$w[$x]=$amount;
	}
	easteregghunt_setarray($user,$w);
}

function easteregghunt_remletter($user=1,$letter="A",$amount=1) {
	$w = easteregghunt_getarray($user);
	$x = strtoupper($letter);
	if (isset($w[$x])) {
		$w[$x]-=$amount;
		if ($w[$x]<=0) {
			unset($w[$x]);
		}
	}
	easteregghunt_setarray($user,$w);
}

function easteregghunt_amletter($user=1,$letter="A") {
	$w = easteregghunt_getarray($user);
	$x = strtoupper($letter);
	if (isset($w[$x])) {
		$t=(int)$w[$x];
	} else {
		$t=(int)0;
	}
	return $t;
}

function easteregghunt_setletter($user=1,$amount=1,$letter="A") {
	$w = easteregghunt_getarray($user);
	$x = strtoupper($letter);
	$w[$x]=$amount;
	easteregghunt_setarray($user,$w);
}

function easteregghunt_outrletter($nletters) {
	$letters = array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
	foreach ($nletters as $val) {
		if (in_array($val, $letters)) {
			$t = array_search($val, $letters);
			unset($letters[$t],$t);
		}
	}
	$z = array_rand($letters, 1);
	return $z[0];
}

function easteregghunt_inrletter($l) {
	$x = easteregghunt_str_split($l);
	$letters = array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
	foreach ($letters as $val) {
		if (!in_array($val, $x)) {
			$t = array_search($val, $letters);
			unset($letters[$t],$t);
		}
	}
	$z = array_rand($letters, 1);
	return $z[0];
}

function easteregghunt_lcheck($user=1,$letters) {
	$x = easteregghunt_str_split(easteregghunt_filter($letters));
	$y = easteregghunt_getarray($user);
	$z = array();
	foreach ($x as $val) {
		if (isset($z[$val])) {
			$z[$val]++;
		} else {
			$z[$val]=1;
		}
	}
	$t = true;
	foreach ($z as $a => $b) {
		if ($y[$a]<$b) {
			$t = false;
		}
	}
	return $t;
}

function easteregghunt_filter($l) {
	$letters = array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
	$x = easteregghunt_str_split($l);
	$y = "";
	foreach ($x as $val) {
		if (in_array($val, $letters)) {
			$y.=strtoupper($val);
		}
	}
	return $y;
}

function easteregghunt_str_split($x="") {
	// PHP5 has the 'easteregghunt_str_split' function
	// PHP4 which has the most common usage DOESN'T thought
	// The curly braces can also be substituted for the substr function
	// This function has slightly more load than easteregghunt_str_split in PHP5 does, so I'll have to remember not to use it too much.
	$y = strlen($string);
	$z = 1;
	$a = array();
	while ($z<$y) {
		$a[]=$x{$z};
		$z++;
	}
}
?>