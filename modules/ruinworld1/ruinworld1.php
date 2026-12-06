<?php
	global $session;
	$op = httpget('op');
	$op2 = httpget('op2');
	$id = httpget('id');
	$cost = httpget('cost');
	$page = httpget('page');
	$skill = httpget('skill');
	$shopname=get_module_setting("shopname");
	require_once("lib/sanitize.php");
	$header = color_sanitize($shopname);
	page_header("%s",$header);
	$allowp=get_module_setting("allowp");
	$weapon1=get_module_setting("weapon1");
	$weapon2=get_module_setting("weapon2");
	$weapon3=get_module_setting("weapon3");
	$weapon4=get_module_setting("weapon4");
	$weapon5=get_module_setting("weapon5");
	$weapon6=get_module_setting("weapon6");
	$allprefs=unserialize(get_module_pref('allprefs'));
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
	$allprefse=unserialize(get_module_pref('allprefs',"ruinworld1",$id));
	if ($allprefse['']=="") $allprefse['oldweapon']= "";
	if ($allprefse['']=="") $allprefse['practice']= "";
	if ($allprefse['']=="") $allprefse['hof1']= "";
	if ($allprefse['']=="") $allprefse['hof2']= "";
	if ($allprefse['']=="") $allprefse['hof3']= "";
	if ($allprefse['']=="") $allprefse['hof4']= "";
	if ($allprefse['']=="") $allprefse['hof5']= "";
	if ($allprefse['']=="") $allprefse['hof6']= "";
	set_module_pref('allprefs',serialize($allprefse),'ruinworld1',$id);
	if ($subop!='edit'){
		$allprefse=unserialize(get_module_pref('allprefs',"ruinworld1",$id));
		$allprefse['oldweapon']= httppost('oldweapon');
		$allprefse['hearprice']= httppost('hearprice');
		$allprefse['purchased']= httppost('purchased');
		$allprefse['weaponbuy']= httppost('weaponbuy');
		$allprefse['practice']= httppost('practice');
		$allprefse['hof1']= httppost('hof1');
		$allprefse['hof2']= httppost('hof2');
		$allprefse['hof3']= httppost('hof3');
		$allprefse['hof4']= httppost('hof4');
		$allprefse['hof5']= httppost('hof5');
		$allprefse['hof6']= httppost('hof6');
		set_module_pref('allprefs',serialize($allprefse),'ruinworld1',$id);
		output("Allprefs Updated`n");
		$subop="edit";
	}
	if ($subop=="edit"){
		require_once("lib/showform.php");
		$form = array(
			"Ruin World 1: Advanced Weapon Shop,title",
			"oldweapon"=>"What was the player's old weapon,text",
			"hearprice"=>"Has player heard the currency spiel?,bool",
			"purchased"=>"Has player purchased a weapon today?,bool",
			"weaponbuy"=>"Which weapon did the player buy,enum,0,None,1,Weapon 1,2,Weapon 2,3,Weapon 3,4,Weapon 4,5,Weapon 5,6,Weapon 6",
			"practice"=>"How many hits did the player use on the firing range?,int",
			"Wall of Fame,title",
			"hof1"=>"Record Wall for Weapon 1:,int",
			"hof2"=>"Record Wall for Weapon 2:,int",
			"hof3"=>"Record Wall for Weapon 3:,int",
			"hof4"=>"Record Wall for Weapon 4:,int",
			"hof5"=>"Record Wall for Weapon 5:,int",
			"hof6"=>"Record Wall for Weapon 6:,int",
		);
		$allprefse=unserialize(get_module_pref('allprefs',"ruinworld1",$id));
		rawoutput("<form action='runmodule.php?module=ruinworld1&op=superuser&userid=$id' method='POST'>");
		showform($form,$allprefse,true);
		$click = translate_inline("Save");
		rawoutput("<input id='bsave' type='submit' class='button' value='$click'>");
		rawoutput("</form>");
		addnav("","runmodule.php?module=ruinworld1&op=superuser&userid=$id");
	}
}
if ($op=="enter"){
	if ($session['user']['dragonkills']<get_module_setting("mindk")){
		page_header("Ancient Ruins");
		output("Nope... turns out that it was nothing.");
		if ($op2==1 || is_module_active("lostruins")==0) addnav("Return","forest.php");
		else addnav("Return","runmodule.php?module=lostruins&op=enter");
	}elseif ($allprefs['purchased']==1){
		output("`@You step through a shimmering haze and feel quite disoriented.`n`nYou walk up to the door of a store called `&'%s'`@ but they appear to be closed.",$shopname);
		output("`n`nThere doesn't seem to be much you can do here.");
		if ($op2==1 || is_module_active("lostruins")==0) addnav("Return","forest.php");
		else addnav("Return","runmodule.php?module=lostruins&op=enter");
	}else{
		output("`b`c`&%s`b`c`n",$shopname);
		output("`@You step through a shimmering haze and feel quite disoriented.");
		output("`n`nAfter a couple minutes you look around and notice that you must have stepped through a worm hole entirely localized around your body.");
		output("`n`nYou must have been transported into a different world!  You look around and it seems like you're in some type of weapons store.");
		output("The disorienting part of this visit is that it's unlike any weapon store you've ever seen.");
		output("You study the wall and read `&'%s'`@.",$shopname);
		addnav("Continue","runmodule.php?module=ruinworld1&op=continue");
		$session['user']['specialinc']="module:ruinworld1";
	}
	if (is_module_active("lostruins") && $op2==""){
		$allprefsl=unserialize(get_module_pref('allprefs','lostruins',$session['user']['acctid']));
		$allprefsl['ruin1found']=0;
		set_module_pref('allprefs',serialize($allprefsl),'lostruins',$session['user']['acctid']);
	}
	blocknav("runmodule.php?module=ruinworld1&op=leave");
}
if ($op=="continue"){
	require_once("modules/ruinworld1/ruinworld1_continue.php");
	ruinworld1_continue();
}
if ($op=="buy"){
	output("`b`c`&%s`b`c`n",$shopname);
	if ($allprefs['hearprice']==0){
		output("`@You ask what these `i'dollars'`i are and the %s`@ owner looks at you and rolls his eyes.",$shopname);
		output("`n`n`#'Listen buddy, I don't care what games you like to play on the weekend but if you ain't got the cash you don't get the stash.'");
		if ($session['user']['race'] == 'Dwarf') $language="elvish";
		else $language="dwarvish";
		output("`@You stare at him, thinking that he must have just spoken something in the %s language.",$language);
		output("`n`nThe shop owner mumbles something about `3'Why does every weirdo have to walk into MY store?'`@ He looks up at you and talks in a very slow and deliberate language:");
		output("`#'You need money.  You know, greenbacks? Bucks? Cash? Currency backed by `^gold`#?'");
		output("`n`n`@You hear the magic word `^gold`@ and suddenly you understand what he's talking about.");
		output("You smile and nod with a sudden clarity.  There may be some problem with currency exchange here.");
		$allprefs['hearprice']=1;
		set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(get_module_pref('allprefs'));
		addnav("Continue","runmodule.php?module=ruinworld1&op=buy&id=$id");
	}else{
		$weapon=get_module_setting("weapon".$id);
		if ($id==1) output("`#'Well, your %s`# there is your pretty standard weapon.'`n`n'It doesn't have a lot of power, but it does give you a nice warm feeling when you're being threatened.",$weapon);
		if ($id==2) output("`#'The %s`# was the favored weapon from long ago.  It's got a nice little kick and feels nice and natural in your hands.`n`n'It's definately stronger than a weapon like a %s.'",$weapon,get_module_setting("weapon1"));
		if ($id==3) output("`#'The nice thing about a %s`# is that even a beginner won't miss the target with this little beauty.",$weapon);
		if ($id==4) output("`#'Now this here %s`# is a real weapon.  You can punch a hole through a concrete wall with this big boy.",$weapon);
		if ($id==5) output("`#'Ah... good choice. The %s`# is a nice weapon for killing anything.  Yup.  You point, you wave, and call in the clean up crew.",$weapon);
		if ($id==6) output("`#'Oh yeah. The %s`#.  Nothing could be finer. I promise you. This will kill anything. Now, it can be a little rough to hold and it really has quite a kick. But don't worry.  Nothing will harm you when you've got one of these puppies hugging you at night.",$weapon);
		addnav("Return to the Display Case","runmodule.php?module=ruinworld1&op=continue");		
		addnav("Talk about the Price","runmodule.php?module=ruinworld1&op=buyweapon&id=$id");
		output("You interested?'`n`n`@You really don't know what a %s`@ can do against a Green Dragon, but it sounds like it might be worth a try.",$weapon);
	}
}
if ($op=="buyweapon"){
	addnav("Return to the Display Case","runmodule.php?module=ruinworld1&op=continue");
	output("`b`c`&%s`b`c`n",$shopname);
	$usergold=$session['user']['gold'];
	$gem=get_module_setting("gemw".$id);
	$gold=get_module_setting("goldw".$id);
	$weapon=get_module_setting("weapon".$id);
	if ($usergold>=$gold){
		output("`@You discuss the price of these `idollars`i and pull out your `^gold`@ pouch. After some negotiation, it seems like the owner willl accept `^%s gold`@ in exchange for the %s`@.",$gold,$weapon);
		addnav(array("Buy the %s",$weapon),"runmodule.php?module=ruinworld1&op=purchase&id=$id&cost=gold");
	}elseif ($session['user']['gems']>=$gem && $gem>0){
		if ($usergold>0) output("`@You can't negotiate a price in gold pieces that he finds reasonable.");
		if ($usergold==0) output("`@You realize you don't have any `^gold`@ to negotiate with.");
		output("In desperation, you take out some of your `%gems `@and show them to the store owner. He looks them over and slowly starts to smile.");
		output("`n`n`#'I think this could do.  You give me `%%s %s`# and you can have this %s`#.'",$gem,translate_inline($gem>1?"gems":"gem"),$weapon);
		addnav(array("Buy the %s",$weapon),"runmodule.php?module=ruinworld1&op=purchase&id=$id&cost=gem");
	}else output("`@Although you really like the %s`@, you can't negotiate a reasonable price for it.",$weapon);
}
if ($op=="purchase"){
	output("`b`c`&%s`b`c`n",$shopname);
	$allprefs['oldweapon']=$session['user']['weapon'];
	$usergold=$session['user']['gold'];
	$session['user']['weapon']=get_module_setting("weapon".$id);
	$goldcost=get_module_setting("goldw".$id);
	$gemcost=get_module_setting("gemw".$id);
	$weapon=get_module_setting("weapon".$id);
	$allprefs['weaponbuy']=$id;
	$attack=get_module_setting("atkw".$id);
	$defense=get_module_setting("defw".$id);
	output("`@You hand over your");
	if ($cost=="gold"){
		output("`^%s gold",$goldcost);
		$session['user']['gold']-=$goldcost;
	}
	if ($cost=="gem"){
		output("`%%s %s",$gemcost,translate_inline($gemcost>1?"gems":"gem"));
		$session['user']['gems']-=$gemcost;
	}
	apply_buff("gunbuff",array(
		"name"=>$weapon,
	 	"atkmod"=>$attack,
	 	"defmod"=>$defense,
		"rounds"=>-1,
	));
	$allprefs['purchased']=1;
	set_module_pref('allprefs',serialize($allprefs));
	$allprefs=unserialize(get_module_pref('allprefs'));
	output("`@and you gingerly pick up your %s`@ and wave it around feeling pretty tough.",$session['user']['weapon']);
	output("`n`n`#'WHOA WHOA there cowboy.  Don't go waving that thing around like that!");
	output("If you need some time at the practice range, you just head down the hall there.'");
	addnav("Review Top 10 Lists","runmodule.php?module=ruinworld1&op=top10");
	addnav("Practice Range","runmodule.php?module=ruinworld1&op=practice");
	if ($allowp==1)  addnav("Return to the Display Case","runmodule.php?module=ruinworld1&op=continue");
}
if ($op=="practice"){
	output("`@You head out to the practice room.  There's many different people practicing with their newly purchased weapons.`n`n");
	output("There are a couple of open spaces available.  You will be able to shoot at your target to see how well your weapon handles.");
	output("There's a board over in the corner showing the most accurate users of each weapon.  Perhaps you'll get on the board!");
	addnav("Shoot","runmodule.php?module=ruinworld1&op=attack");
	addnav("Review Records","runmodule.php?module=ruinworld1&op=top10");
}
if ($op=="weapstore"){
	page_header("MightyE's Weapons");
	output("`c`b`&MightyE's Weapons`0`c`b");
	output("`!MightyE`0 looks at your weapon and tells you to leave.");
	output("`n`n\"`#I don't like the looks of that weapon. I think you need to leave. Maybe you can come back tomorrow.`0\"");
	blocknav("runmodule.php?module=ruinworld1&op=leave");
	villagenav();
}
if ($op=="range"){
	require_once("modules/ruinworld1/ruinworld1_range.php");
	ruinworld1_range();
}
if ($op=="top10"){
	require_once("modules/ruinworld1/ruinworld1_top10.php");
	ruinworld1_top10();
}
if ($op=="leave") {
	$weaplose=get_module_setting("weaplose");
	$armolose=get_module_setting("armolose");
	$session['user']['specialinc']="";
	addnav("To the Forest","forest.php");
	output("`@You turn around and head towards the glowing light in the back of the shop.");
	
	if ($allprefs['purchased']==1 && (($weaplose==1 && $session['user']['weapondmg']>0) || ($armolose==1 && $session['user']['armordef']>0))){
		output("`n`nYou try to step through but you don't fit!! It seems like you're carrying too much equipment.");
		output("`\$It looks like you'll have to leave your");
		if ($armolose==1 && $session['user']['armordef']>0) {
			output("old armor");
			$session['user']['defense']-=$session['user']['armordef'];
			$session['user']['armor']=get_module_setting("ndarmor");
			$session['user']['armorvalue']=0;
			$session['user']['armordef'] = 0;
			debuglog("lost their old armor leaving the gunshop.");
		}
		if (($weaplose==1 && $session['user']['weapondmg']>0) && ($armolose==1 && $session['user']['armordef']>0)) output("and");
		if ($weaplose==1 && $session['user']['weapondmg']>0){
			output("old weapon");
			$allprefs['oldweapon']="";
			set_module_pref('allprefs',serialize($allprefs));
		}
		output("behind in order to get back to your world!`@`n`n");
	}
	output("You step through and suddenly notice you're back in the forest!");
	blocknav("runmodule.php?module=ruinworld1&op=leave");
}

if ($op=="attack") {
	$level = $session['user']['level'];
	$badguy = array(
		"creaturename"=>"Practice Target",
		"creaturelevel"=>$level,
		"creatureweapon"=>"Painted Weapon",
		"creatureattack"=>0,
		"creaturedefense"=>$session['user']['defense'],
		"creaturehealth"=>$session['user']['maxhitpoints'],
		"type"=>"practicetarget");
	$session['user']['badguy']=createstring($badguy);
	apply_buff('practice', array(
		"name"=>"Practice Range",
		"rounds"=>-1,
		"invulnerable"=>1,
	));
	$op="fight";
}
if ($op=="fight") {
	$battle=true;
	blocknav("runmodule.php?module=ruinworld1&op=fight&auto=five");
	blocknav("runmodule.php?module=ruinworld1&op=fight&auto=ten");
	blocknav("runmodule.php?module=ruinworld1&op=fight&auto=full");
	$allprefs=unserialize(get_module_pref('allprefs'));
	$allprefs['turns']=$allprefs['turns']+1;
	set_module_pref('allprefs',serialize($allprefs));
}
if ($battle){       
	include("battle.php");
	blocknav("runmodule.php?module=ruinworld1&op=leave");
	if ($victory){
		apply_buff('practice', array());
		redirect("runmodule.php?module=ruinworld1&op=range");	
	}elseif($defeat){
		apply_buff('practice', array());
		addnav("Leave","runmodule.php?module=ruinworld1&op=leave");
		addnav("Return to the Display Case","runmodule.php?module=ruinworld1&op=continue");	
	}else{
		require_once("lib/fightnav.php");
		fightnav(false,false,"runmodule.php?module=ruinworld1");
	}
}
if ($op!="superuser"){
	addnav("Other");
	addnav("Leave","runmodule.php?module=ruinworld1&op=leave");
}
page_footer();
?>