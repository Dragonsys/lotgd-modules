<?php
global $session;
$op = httpget('op');
$op2 = httpget('op2');
if ($op!="superuser"){
	$buy = $_POST['buy'];
	if ($buy < 0) $buy = 0;
	$sell = $_POST['sell'];
	if ($sell < 0) $sell = 0;
	$town = $session['user']['location'];
	page_header("%s Trading Post",$town);
	output("`@`c`bTrading Post`b`c`n");
	$myname=$session['user']['name'];
	$prefarray=array("","fox","fish","worms","bat","newt","dog","frog","wort","heads","wool","cloth","leather");
	$textarray=array("","Fox Pelts","Fish Eyes","Worms","Bat Wings","Eye of Newt","Puppy Dog Tails","Frog Legs","Wort","Shrunken Heads","Wool","Cloth","Leather");
	//check and display inventory
	$allprefs=unserialize(get_module_pref('allprefs'));
	$fox=$allprefs['fox'];
	if ($fox=="") $fox=0;
	$fish=$allprefs['fish'];
	if ($fish=="") $fish=0;
	$worms=$allprefs['worms'];
	if ($worms=="") $worms=0;
	$bat=$allprefs['bat'];
	if ($bat=="") $bat=0;
	$newt=$allprefs['newt'];
	if ($newt=="") $newt=0;
	$dog=$allprefs['dog'];
	if ($dog=="") $dog=0;
	$frog=$allprefs['frog'];
	if ($frog=="") $frog=0;
	$wort=$allprefs['wort'];
	if ($wort=="") $wort=0;
	$heads=$allprefs['heads'];
	if ($heads=="") $heads=0;
	$wool=$allprefs['wool'];
	if ($wool=="") $wool=0;
	$cloth=$allprefs['cloth'];
	if ($cloth=="") $cloth=0;	
	$leather=$allprefs['leather'];
	if ($leather=="") $leather=0;
	$dailytrades=$allprefs['dailytrades'];
	if ($dailytrades=="") $dailytrades=0;
	output("`2You have in your `3backpack`2:`n");
	output("`1Fox Pelts - %s`n",$fox);
	output("`!Fish Eyes - %s`n",$fish);
	output("`1Worms - %s`n",$worms);
	output("`!Bat Wings - %s`n",$bat);
	output("`1Eye of Newt - %s`n",$newt);
	output("`!Puppy Dog Tails - %s`n",$dog);
	output("`1Frog Legs - %s`n",$frog);
	output("`!Wort - %s`n",$wort);
	output("`1Shrunken Heads - %s`n",$heads);
	output("`n`2You have in your `qsac`2:`n");
	output("`!Wool - %s`n",$wool);
	output("`1Cloth - %s`n",$cloth);
	output("`!Leather - %s`n",$leather);
	output("`7`nYou have `^%s`7 %s left.`n",$dailytrades,translate_inline($dailytrades<>1?"transactions":"transaction"));
	$room1 = get_module_setting("room1");
	$room2 = get_module_setting("room2");
	$inventory1=$allprefs['fox']+$allprefs['fish']+$allprefs['worms']+$allprefs['bat']+$allprefs['newt']+$allprefs['dog']+$allprefs['frog']+$allprefs['wort']+$allprefs['heads'];
	$inventory2=$allprefs['wool']+$allprefs['cloth']+$allprefs['leather'];
	$space1=($room1 - $inventory1);
	$space2=($room2 - $inventory2);
	if ($inventory1 < $room1) output("`n`2You have space left in your `3backpack`2 for %s more %s.`n(Your `3backpack`2 holds Fox Pelts to Shrunken Heads)`n`n",$space1,translate_inline($space1>1?"items":"item"));
	else output("`n`4You notice that your `3backpack`4 is full.`n(Your `3backpack`4 holds Fox Pelts to Shrunken Heads)`n`n");
	if ($inventory2 < $room2) output("`2You have space left in your `qsac`2 for %s more %s.`n(Your `qsac`2 holds Wool, Cloth, and Leather)`n`n",$space2,translate_inline($space2>1?"items":"item"));
	else output("`4You notice that your `qsac`4 is full.`n`4(Your `qsac`4 holds Wool, Cloth, and Leather)`n`n");
}
if ($op=="superuser"){
	require_once("modules/allprefseditor.php");
	allprefseditor_search();
	page_header("Allprefs Editor");
	$subop=httpget('subop');
	$id=httpget('userid');
	addnav("Navigation");
	addnav("Return to the Grotto","superuser.php");
	villagenav();
	addnav("Edit user","user.php?op=edit&userid=$id");
	modulehook('allprefnavs');
	$allprefse=unserialize(get_module_pref('allprefs',"trading",$id));
	if ($allprefse['fox']=="") $allprefse['fox']=0;
	if ($allprefse['fish']=="") $allprefse['fish']=0;
	if ($allprefse['worms']=="") $allprefse['worms']= 0;
	if ($allprefse['bat']=="") $allprefse['bat']= 0;
	if ($allprefse['newt']=="") $allprefse['newt']= 0;
	if ($allprefse['dog']=="") $allprefse['dog']= 0;
	if ($allprefse['frog']=="") $allprefse['frog']= 0;
	if ($allprefse['wort']=="") $allprefse['wort']= 0;
	if ($allprefse['heads']=="") $allprefse['heads']= 0;
	if ($allprefse['wood']=="") $allprefse['wool']= 0;
	if ($allprefse['cloth']=="") $allprefse['cloth']= 0;
	if ($allprefse['leather']=="") $allprefse['leather']= 0;
	if ($allprefse['foxprice']=="") $allprefse['foxprice']= 0;
	if ($allprefse['fishprice']=="") $allprefse['fishprice']= 0;
	if ($allprefse['wormsprice']=="") $allprefse['wormsprice']= 0;
	if ($allprefse['batprice']=="") $allprefse['batprice']= 0;
	if ($allprefse['newtprice']=="") $allprefse['newtprice']= 0;
	if ($allprefse['dogprice']=="") $allprefse['dogprice']= 0;
	if ($allprefse['frogprice']=="") $allprefse['frogprice']= 0;
	if ($allprefse['wortprice']=="") $allprefse['wortprice']= 0;
	if ($allprefse['headsprice']=="") $allprefse['headsprice']= 0;
	if ($allprefse['woolprice']=="") $allprefse['woolprice']= 0;
	if ($allprefse['clothprice']=="") $allprefse['clothprice']= 0;
	if ($allprefse['leatherprice']=="") $allprefse['leatherprice']= 0;
	if ($allprefse['foxavail']=="") $allprefse['foxavail']= 0;
	if ($allprefse['fishavail']=="") $allprefse['fishavail']= 0;
	if ($allprefse['wormsavail']=="") $allprefse['wormsavail']= 0;
	if ($allprefse['batavail']=="") $allprefse['batavail']= 0;
	if ($allprefse['newtavail']=="") $allprefse['newtavail']= 0;
	if ($allprefse['dogavail']=="") $allprefse['dogavail']= 0;
	if ($allprefse['frogavail']=="") $allprefse['frogavail']= 0;
	if ($allprefse['wortavail']=="") $allprefse['wortavail']= 0;
	if ($allprefse['headsavail']=="") $allprefse['headsavail']= 0;
	if ($allprefse['woolavail']=="") $allprefse['woolavail']= 0;
	if ($allprefse['clothavail']=="") $allprefse['clothavail']= 0;
	if ($allprefse['leatheravail']=="") $allprefse['leatheravail']= 0;
	if ($allprefse['dailytrades']=="") $allprefse['dailytrades']= 0;
	if ($allprefse['shop']=="") $allprefse['shop']= "";
	set_module_pref('allprefs',serialize($allprefse),'trading',$id);
	if ($subop!='edit'){
		$allprefse=unserialize(get_module_pref('allprefs',"trading",$id));
		$allprefse['fox']= httppost('fox');
		$allprefse['fish']= httppost('fish');
		$allprefse['worms']= httppost('worms');
		$allprefse['bat']= httppost('bat');
		$allprefse['newt']= httppost('newt');
		$allprefse['dog']= httppost('dog');
		$allprefse['frog']= httppost('frog');
		$allprefse['wort']= httppost('wort');
		$allprefse['heads']= httppost('heads');
		$allprefse['wool']= httppost('wool');
		$allprefse['cloth']= httppost('cloth');
		$allprefse['leather']= httppost('leather');
		$allprefse['foxprice']= httppost('foxprice');
		$allprefse['fishprice']= httppost('fishprice');
		$allprefse['wormsprice']= httppost('wormsprice');
		$allprefse['batprice']= httppost('batprice');
		$allprefse['newtprice']= httppost('newtprice');
		$allprefse['dogprice']= httppost('dogprice');
		$allprefse['frogprice']= httppost('frogprice');
		$allprefse['wortprice']= httppost('wortprice');
		$allprefse['headsprice']= httppost('headsprice');
		$allprefse['woolprice']= httppost('woolprice');
		$allprefse['clothprice']= httppost('clothprice');
		$allprefse['leatherprice']= httppost('leatherprice');
		$allprefse['foxavail']= httppost('foxavail');
		$allprefse['fishavail']= httppost('fishavail');
		$allprefse['wormsavail']= httppost('wormsavail');
		$allprefse['batavail']= httppost('batavail');
		$allprefse['newtavail']= httppost('newtavail');
		$allprefse['dogavail']= httppost('dogavail');
		$allprefse['frogavail']= httppost('frogavail');
		$allprefse['wortavail']= httppost('wortavail');
		$allprefse['headsavail']= httppost('headsavail');
		$allprefse['woolavail']= httppost('woolavail');
		$allprefse['clothavail']= httppost('clothavail');
		$allprefse['leatheravail']= httppost('leatheravail');
		$allprefse['dailytrades']= httppost('dailytrades');
		$allprefse['shop']= httppost('shop');
		set_module_pref('allprefs',serialize($allprefse),'trading',$id);
		output("Allprefs Updated`n");
		$subop="edit";
	}
	if ($subop=="edit"){
		require_once("lib/showform.php");
		$form = array(
			"Trading,title",
			"fox"=>"Fox Pelts,int",
			"fish"=>"Fish Eyes,int",
			"worms"=>"Worms,int",
			"bat"=>"Bat Wings,int",
			"newt"=>"Eye of Newt,int",
			"dog"=>"Puppy Dog Tails,int",
			"frog"=>"Frog Legs,int",
			"wort"=>"Wort,int",
			"heads"=>"Shrunken Heads,int",
			"wool"=>"Wool,int",
			"cloth"=>"Cloth,int",
			"leather"=>"Leather,int",
			"foxprice"=>"Fox Pelts Price,int",
			"fishprice"=>"Fish Eyes Price,int",
			"wormsprice"=>"Worms Price,int",
			"batprice"=>"Bat Wings Price,int",
			"newtprice"=>"Eye of Newt Price,int",
			"dogprice"=>"Puppy Dog Tails Price,int",
			"frogprice"=>"Frog Legs Price,int",
			"wortprice"=>"Wort Price,int",
			"headsprice"=>"Shrunken Heads Price,int",
			"woolprice"=>"Wool Price,int",
			"clothprice"=>"Cloth Price,int",
			"leatherprice"=>"Leather Price,int",
			"foxavail"=>"Fox Pelts Available,int",
			"fishavail"=>"Fish Eyes Available,int",
			"wormsavail"=>"Worms Available,int",
			"batavail"=>"Bat Wings Available,int",
			"newtavail"=>"Eye of Newt Available,int",
			"dogavail"=>"Puppy Dog Tails Available,int",
			"frogavail"=>"Frog Legs Available,int",
			"wortavail"=>"Wort Available,int",
			"headsavail"=>"Shrunken Heads Available,int",
			"woolavail"=>"Wool Available,int",
			"clothavail"=>"Cloth Available,int",
			"leatheravail"=>"Leather Available,int",
			"dailytrades"=>"Daily Trades,int",
			"shop"=>"Last visited Shop,text",
		);
		$allprefse=unserialize(get_module_pref('allprefs',"trading",$id));
		rawoutput("<form action='runmodule.php?module=trading&op=superuser&userid=$id' method='POST'>");
		showform($form,$allprefse,true);
		$click = translate_inline("Save");
		rawoutput("<input id='bsave' type='submit' class='button' value='$click'>");
		rawoutput("</form>");
		addnav("","runmodule.php?module=trading&op=superuser&userid=$id");
	}
}
//build first time navigation
if ($op==""){
	require_once("modules/trading/trading_build.php");
	trading_build();
}
//cancelled buy or sell navigation
if ($op=="trade" || $op=="" || $op=="buy3" || $op=="sell3"){
	$allprefs=unserialize(get_module_pref('allprefs'));
	set_module_pref('shop',$town);
	if ($allprefs['dailytrades'] > 0){
		if (get_module_setting("changeprice")>0){
			$foxprice=$allprefs['foxprice'];
			$fishprice=$allprefs['fishprice'];
			$wormsprice=$allprefs['wormsprice'];
			$batprice=$allprefs['batprice'];
			$newtprice=$allprefs['newtprice'];
			$dogprice=$allprefs['dogprice'];
			$frogprice=$allprefs['frogprice'];
			$wortprice=$allprefs['wortprice'];
			$headsprice=$allprefs['headsprice'];
			$woolprice=$allprefs['woolprice'];
			$clothprice=$allprefs['clothprice'];
			$leatherprice=$allprefs['leatherprice'];
			$foxavail=$allprefs['foxavail'];
			$fishavail=$allprefs['fishavail'];
			$wormsavail=$allprefs['wormsavail'];
			$batavail=$allprefs['batavail'];
			$newtavail=$allprefs['newtavail'];
			$dogavail=$allprefs['dogavail'];
			$frogavail=$allprefs['frogavail'];
			$wortavail=$allprefs['wortavail'];
			$headsavail=$allprefs['headsavail'];
			$woolavail=$allprefs['woolavail'];
			$clothavail=$allprefs['clothavail'];
			$leatheravail=$allprefs['leatheravail'];
		}else{
			$foxprice=get_module_setting('foxprice');
			$fishprice=get_module_setting('fishprice');
			$wormsprice=get_module_setting('wormsprice');
			$batprice=get_module_setting('batprice');
			$newtprice=get_module_setting('newtprice');
			$dogprice=get_module_setting('dogprice');
			$frogprice=get_module_setting('frogprice');
			$wortprice=get_module_setting('wortprice');
			$headsprice=get_module_setting('headsprice');
			$woolprice=get_module_setting('woolprice');
			$clothprice=get_module_setting('clothprice');
			$leatherprice=get_module_setting('leatherprice');
			$foxavail=get_module_setting("foxavail");
			$fishavail=get_module_setting('fishavail');
			$wormsavail=get_module_setting('wormsavail');
			$batavail=get_module_setting('batavail');
			$newtavail=get_module_setting('newtavail');
			$dogavail=get_module_setting('dogavail');
			$frogavail=get_module_setting('frogavail');
			$wortavail=get_module_setting('wortavail');
			$headsavail=get_module_setting('headsavail');
			$woolavail=get_module_setting('woolavail');
			$clothavail=get_module_setting('clothavail');
			$leatheravail=get_module_setting('leatheravail');
		}
		if ($op=="") output("`5There's a pretty Teenage girl behind the counter, she says \"`6May I help you?`5\"`n");
		if ($op=="trade") output("`5The teenage girl says \"`6Is there anything else I can do for you?`5\"`n");
		if ($foxavail > 1) addnav(array("`!Fox Pelts `^(%s gold)",$foxprice),"runmodule.php?module=trading&op=1&op2=$foxprice");
		if ($fishavail > 3) addnav(array("`!Fish Eyes `^(%s gold)",$fishprice),"runmodule.php?module=trading&op=2&op2=$fishprice");
		if ($wormsavail > 5) addnav(array("`!Worms `^(%s gold)",$wormsprice),"runmodule.php?module=trading&op=3&op2=$wormsprice");
		if ($batavail > 8) addnav(array("`!Bat Wings `^(%s gold)",$batprice),"runmodule.php?module=trading&op=4&op2=$batprice");
		if ($newtavail > 10) addnav(array("`!Eye of Newt `^(%s gold)",$newtprice),"runmodule.php?module=trading&op=5&op2=$newtprice");
		if ($dogavail > 12) addnav(array("`!Puppy Dog Tails `^(%s gold)",$dogprice),"runmodule.php?module=trading&op=6&op2=$dogprice");
		if ($frogavail > 14) addnav(array("`!Frog Legs `^(%s gold)",$frogprice),"runmodule.php?module=trading&op=7&op2=$frogprice");
		if ($wortavail > 15) addnav(array("`!Wort `^(%s gold)",$wortprice),"runmodule.php?module=trading&op=8&op2=$wortprice");
		if ($headsavail > 16) addnav(array("`!Shrunken Heads `^(%s gold)",$headsprice),"runmodule.php?module=trading&op=9&op2=$headsprice");
		if ($woolavail > 17) addnav(array("`!Wool `5(%s gems)",$woolprice),"runmodule.php?module=trading&op=10&op2=$woolprice");
		if ($clothavail > 19) addnav(array("`!Cloth `5(%s gems)",$clothprice),"runmodule.php?module=trading&op=11&op2=$clothprice");
		if ($leatheravail > 21) addnav(array("`!Leather `5(%s gems)",$leatherprice),"runmodule.php?module=trading&op=12&op2=$leatherprice");
	}else output("`4You Cannot Trade anymore today.`n");
}

//buy or sell
if ($op==1 || $op==2 || $op==3 || $op==4 || $op==5 || $op==6 || $op==7 || $op==8 || $op==9 || $op==10 || $op==11 || $op==12){
	$price=$op2;
	$pref=$prefarray[$op];
	$text=$textarray[$op];
	$sellop=$op+12;
	$buyop=$op+24;
	$available=$allprefs[$pref];
	if ($available>0){
		if ($op>=10) $currency=translate_inline("`%gems");
		else $currency=translate_inline("`^gold");
		if ($op==5 || $op==8 || $op==10 || $op==11 || $op==12) $is=translate_inline("is");
		else $is=translate_inline("are");
		output("`3%s %s going for `^%s %s`3. Would you like to buy or sell?`n",$text,$is,$price,$currency);
		addnav(array("%s",$text));
		addnav("`2Buy","runmodule.php?module=trading&op=$buyop&op2=$op2");
		addnav("`4Sell","runmodule.php?module=trading&op=$sellop&op2=$op2");
	}else redirect("runmodule.php?module=trading&op=$buyop&op2=$op2");
	if (($op>9 && $inventory2 >= $room2) || ($op<=9 && $inventory1 >= $room1)) redirect("runmodule.php?module=trading&op=$sellop&op2=$op2");
	addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
	
//buy products
if ($op=="buy3"){
	output("%s",$allprefs["message"]);
}
//Buy Gold based: 25-33
if ($op==25 || $op==26  || $op==27 || $op==28 || $op==29 || $op==30 || $op==31 || $op==32 || $op==33){
	if ($inventory1>=$room1){
		output("`!You cannot carry any more in your pack.  You need to sell something first.`n");
	}elseif ($session['user']['gold'] < $op2){
		output("`!You don't have enough `^gold`! to even buy one of those!`n");
	}else{
		$pref=$prefarray[$op-24];
		$text=$textarray[$op-24];
		//Confirm sale of Gold Based: 37-45
		$tobuy=$op+12;
		if ($op==29 || $op==32) $many=translate_inline("much");
		else $is=translate_inline("many");
		output("`%How %s %s would you like to buy at `^%s gold`% each?`n",$many,$text,$op2);
		$linkcode="<form action='runmodule.php?module=trading&op=$tobuy&op2=$op2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
		$linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
		addnav("","runmodule.php?module=trading&op=$tobuy&op2=$op2");
	}
	addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
//Process Gold Based: 37-45
if ($op==37 || $op==38 || $op==39 || $op==40 || $op==41 || $op==42 || $op==43 || $op==44 || $op==45){
	if ($buy > ($room1 - $inventory1)) $buy = $room1 - $inventory1;
	if ($buy < 0) $buy = 0;
	if ($session['user']['gold'] < ($buy * $op2)){
		$allprefs['message']="You can't afford that.";
	}else{
		$pref=$prefarray[$op-36];
		$text=$textarray[$op-36];
		$allprefs['message']="`!The girl takes your gold and hands you $buy $text.";
		$cost=($buy * $allprefs[$pref.'price']);
		$session['user']['gold']-=$cost;
		$allprefs[$pref]=$allprefs[$pref] + $buy;
		$allprefs['dailytrades']=$allprefs['dailytrades']-1;
	}
	set_module_pref('allprefs',serialize($allprefs));
	redirect("runmodule.php?module=trading&op=buy3");
}
//Buy Gem based: 34-36
if ($op==34 || $op==35 || $op==36){
	if ($inventory2>=$room2){
		output("`!You cannot carry any more in your sac.  You need to sell something first.`n");
	}elseif ($session['user']['gems'] < $op2){
		output("`!You don't have enough `%gems`! to even buy one of those!`n");
	}else{
		$pref=$prefarray[$op-24];
		$text=$textarray[$op-24];
		//Confirm sale of Gem Based: 46-48
		$tobuy=$op+12;
		output("`%How much %s would you like to buy at %s gems each?`n",$text,$op2);
		$linkcode="<form action='runmodule.php?module=trading&op=$tobuy&op2=$op2' method='POST'><input name='buy' id='buy'><input type='submit' class='button' value='buy'></form>";
		output("%s",$linkcode,true);
		$linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
		output("%s",$linkcode,true);
		addnav("","runmodule.php?module=trading&op=$tobuy&op2=$op2");
	}
	addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
//Process Gem Based: 46-48
if ($op==46 || $op==47 || $op==48){
	if ($buy > ($room2 - $inventory2)) $buy = $room2 - $inventory2;
	if ($buy < 0) $buy = 0;
	$text=$textarray[$op-36];
	if ($session['user']['gems'] < ($buy * $op2)){
		$allprefs['message']="You can't afford that.";
	}elseif ($buy==0){
		$allprefs['message']="`!The girl looks at you suspiciously, then takes your invisible $text and hands you some invisible gems.";
		$allprefs['dailytrades']=$allprefs['dailytrades']-1;
	}else{
		$pref=$prefarray[$op-36];
		$allprefs['message']="`!The girl takes your gems and hands you $buy $text.";
		$cost=($buy * $allprefs[$pref.'price']);
		$session['user']['gems']-=$cost;
		$allprefs[$pref]=$allprefs[$pref] + $buy;
		$allprefs['dailytrades']=$allprefs['dailytrades']-1;
	}
	set_module_pref('allprefs',serialize($allprefs));
	redirect("runmodule.php?module=trading&op=buy3");
}

//sell
if ($op=="sell3"){
	output("%s",$allprefs["message"]);
}
//Sell
if ($op==13 || $op==14 || $op==15 || $op==16 || $op==17 || $op==18 || $op==19 || $op==20 || $op==21 || $op==22 || $op==23 || $op==24){
	$pref=$prefarray[$op-12];
	$text=$textarray[$op-12];
	$number=$allprefs[$pref];
	$tosell=$op+36;
	output("You have %s %s to sell.`n`n",$number,$text);
	output("`%How many %s would you like to sell?`n",$text); 
	$linkcode="<form action='runmodule.php?module=trading&op=$tosell&op2=$op2' method='POST'><input name='sell' id='sell'><input type='submit' class='button' value='sell'></form>";
	output("%s",$linkcode,true);
	$linkcode="<script language='JavaScript'>document.getElementById('bet').focus();</script>";
	output("%s",$linkcode,true);
	addnav("","runmodule.php?module=trading&op=$tosell&op2=$op2");
	addnav("`!Trade Something Else","runmodule.php?module=trading&op=trade");
}
//Sell Processing
if ($op==49 || $op==50 || $op==51 || $op==52 || $op==53 || $op==54 || $op==55 || $op==56 || $op==57 || $op==58 || $op==59 || $op==60){
	$pref=$prefarray[$op-48];
	if ($allprefs[$pref] < $sell){
		$allprefs['message']="`%You don't have that many!`n";
	}else{
		$text=$textarray[$op-48];
		$cost=($sell * $allprefs[$pref.'price']);
		if ($op<=57) $currency=translate_inline("gold");
		else $currency=translate_inline("gems");
		$allprefs['message']="`!The girl takes your $sell $text and hands you $cost $currency.`n";
		$session['user'][$currency]+=$cost;
		$allprefs[$pref]= $allprefs[$pref] - $sell;
		$allprefs['dailytrades']=$allprefs['dailytrades']-1;
	}
	set_module_pref('allprefs',serialize($allprefs));
	redirect("runmodule.php?module=trading&op=sell3");
}
if ($op!="superuser"){
	villagenav();
	//I cannot make you keep this line here but would appreciate it left in.
	output_notl("`n`n`n`n");
	rawoutput("<div style=\"text-align: left;\"><small><a href=\"http://www.pqcomp.com\" target=\"_blank\">Trading by Lonny @ http://www.pqcomp.com</a><br>"); 
}
page_footer();
?>