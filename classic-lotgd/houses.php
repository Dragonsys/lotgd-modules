<?
require_once "common.php";
function houses_getmoduleinfo(){
        $info = array(
        "name"=>"Houses",
        "author"=>"`b`&Ka`6laza`&ar`b",
        "version"=>"1.0",
        "category"=>"Village",
        "download" => "http://dragonprime.net/index.php?module=Downloads;catd=11",
        "description"=>"Houses",
        "settings"=>array(
        "Houses Settings,title",
        "houseloc"=>"Where do the Houses appear,location|".getsetting("villagename", LOCATION_FIELDS),
        "The base cost will multiply *3 5 and 15 respectively for purchases - for all available set the base dk to 0,note",
        "hw"=>"Base wood to buy house,int|5",
        "hs"=>"Base stone to buy house,int|2",
        "hdk"=>"Base dk limit,int|5",
        "cg"=>"Gold Cost for closet,int|1000",
        "cge"=>"Gem Cost for closet,int|5",
        ),
        "prefs"=>array(
				"Houses Prefs,title",
				"own"=>"house owned and type,enum,0,none,1,hut,2,farmhouse,3,townhouse,4,castle,|0",
				"houseid"=>"house visiting id,int",
				"House Gold/Gems,title",
				"gold"=>"Amount of gold in this users house,int|0",
				"gems"=>"Amount of gems in this users house,int|0",
				"These are for coding purposes only,note",
				"Closet,title",
				"closet"=>"Does this user have a closet?,bool|0",
				"closweap" => "Weapon in closet, int|Fists",
				"closweapdam" => "Weapon in closet damage, int|",
				"closweapval" =>"Weapon in closet value, int|",
				"closarm" => "Armor in closet, int|t-shirt",
				"closarmdef" => "Armor in closet defense, int|",
				"closarmval" =>"Armor in closet value, int|",
				"weaponcloset"=>"Weapon added to closet, int|Fists",
				"weaponclosetdamage"=>"Weapon added to closet damage, int|",
				"weaponclosetvalue"=>"Value of weapon added to closet, int|",
				"armorcloset"=>"Armor added to closet, int|t-shirt",
				"armorclosetdefense"=>"Armor added to closet defense, int|",
				"armorclosetvalue"=>"Value of armor added to closet, int|",
		),
		);
        return $info;
}
function houses_install(){
	module_addhook("biostat");
	module_addhook("village");
	module_addhook("changesetting");
	return true;
}
function houses_uninstall(){
	return true;
}
function houses_dohook($hookname,$args){
	global $session;
  switch($hookname){
	  case "biostat":
  	  $char = httpget('char');
      $sql = "SELECT acctid FROM ".db_prefix("accounts")." WHERE login='$char'";
      $res = db_query($sql);
      $row = db_fetch_assoc($res);
      $id = $row['acctid'];
      $house = get_module_pref("own","houses",$id);
      if($house>0){
	      if ($house==1){
		      $house1="hut";
	      }elseif ($house==2){
		      $house1="farmhouse";
	      }elseif ($house==3){
		      $house1="townhouse";
	      }elseif ($house==4){
		      $house1="castle";
	      }
	  	  output("%s `^is the proud owner of a $house1`n",$args['name']);
      }
      break;
     case "changesetting":
     	if ($args['setting'] == "villagename") {
				if ($args['old'] == get_module_setting("houseloc")) {
				set_module_setting("houseloc", $args['new']);
				}
			}
     break;
     case "village":
     if ($session['user']['location'] == get_module_setting("houseloc"))
			tlschema($args['schemas']['marketnav']);
		    addnav($args['marketnav']);
			tlschema();
     addnav("Real Estate","runmodule.php?module=houses&op=office");
     if (get_module_pref("own")<>0){
	   	if ($session['user']['location'] == get_module_setting("houseloc"))
				tlschema($args['schemas']['gatenav']);
		    addnav($args['gatenav']);
				tlschema();
	     	addnav("`#My House","runmodule.php?module=houses&op=house");
     	}
     break;
		}
    return $args;
}
function houses_run(){
	global $session;
	page_header("Houses");
	$op=httpget('op');
	$ht=get_module_pref("own");
	$dk=$session['user']['dragonkills'];
	$w=get_module_pref("squares","lumberyard");
	$s=get_module_pref("blocks","quarry");
	$gold=get_module_pref("gold");
	$gems=get_module_pref("gems");
	$id=$session['user']['acctid'];
	$hw=get_module_setting("hw");
	$hs=get_module_setting("hs");
	$hdk=get_module_setting("hdk");
	$cg=get_module_setting("cg");
	$cge=get_module_setting("cge");
	if ($ht==1) $house="Hut";if($ht==2) $house="Farmhouse";if($ht==3) $house="Townhouse";if($ht==4) $house="Castle";if ($ht==5) $house="`$ W`2illow`$ T`@ree";
	if ($op=="office"){
		output("Welcome to the Estates, would you like to purchase a House, or perhaps upgrade the one you already have?");
		output(" We have the following available:");
		output_notl("`n`n");
		output("`qHuts - %s squares of wood, %s blocks of stone (%s dragon kills)",$hw,$hs,$hdk);
		output_notl("`n`n");
		output("`4Farmhouses - %s squares of wood and %s blocks of stone (Limit %s dragonkills)",($hw*3),($hs*3),($hdk*3));
		output_notl("`n`n");
		output("`6Townhouses - %s squares of wood and %s blocks of stone (%s dragon kills)",($hw*5),($hs*5),($hdk*5));
		output_notl("`n`n");
		output("`&Castles - %s squares of wood and %s blocks of stone (Limit %s dragonkills)",($hw*15),($hs*15),($hdk*15));
		output_notl("`n`n`0");
		if ($ht<1){
			if ($dk>=$hdk){
				addnav("Build Hut","runmodule.php?module=houses&op=hut");
			}
			if ($dk>=($hdk*3)){
				addnav("Build Farmhouse","runmodule.php?module=houses&op=farm");
			}
			if ($dk>=($hdk*5)){
				addnav("Build Townhouse","runmodule.php?module=houses&op=town");
			}
			if ($dk>=($hdk*15)){
				addnav("Build Castle","runmodule.php?module=houses&op=castle");
			}
		}else{
			addnav("Your $house","runmodule.php?module=houses&op=house");
			addnav("Upgrades");
			if (get_module_pref("closet")==0){
				output("`^Closets - %s gold and %s gems",$cg,$cge);
				addnav("Buy Closet","runmodule.php?module=houses&op=bclos");
			}
			output("`n`nOr perhaps you'd like to demolish your current house?  To build a new one!");
			addnav("Demolish","runmodule.php?module=houses&op=sell");

		}
		modulehook("estate");
		addnav("Village");
		villagenav();
	}
	if ($op=="sell"){
		output("Are you sure you wish to demolish your current house?`n`nYou will loose any add-on's to the house eg. your closet.");
		addnav("Demolish","runmodule.php?module=houses&op=sell1");
		addnav("Don't","runmodule.php?module=houses&op=office");
	}
	if ($op=="sell1"){
		output("You have demolished your house");
		set_module_pref("own",0);
		set_module_pref("closet",0);
		clear_module_pref("closweap");
    clear_module_pref("closweapdam");
    clear_module_pref("closweapval");
    clear_module_pref("weaponcloset");
    clear_module_pref("weaponclosetdamage");
    clear_module_pref("weaponclosetvalue");
    clear_module_pref("closarm");
    clear_module_pref("closarmdef");
    clear_module_pref("closarmval");
    clear_module_pref("armorcloset");
    clear_module_pref("armorclosetdefense");
    clear_module_pref("armorclosetvalue");
    addnav("Office","runmodule.php?module=houses&op=office");
  }
	if ($op=="bclos"){
		if ($session['user']['gold']<$cg && $session['user']['gems']<$cge){
			output("Sorry you do not have the needed gold nor gems to buy this upgrade");
		}elseif ($session['user']['gold']<$cg && $session['user']['gems']>=$cge){
			output("Sorry you do not have the needed gold to buy this upgrade, perhaps a visit to the bank?");
			addnav("Ye Olde Bank","bank.php");
		}elseif($session['user']['gold']>=$cg && $session['user']['gems']<$cge){
			output("Sorry you do not have the needed gems to buy this upgrade");
		}else{
			$session['user']['gold']-=$cg;
			$session['user']['gems']-=$cge;
			output("You have purchased a closet, it has been installed in your %s",$house);
			addnav(array("Your %s",$house),"runmodule.php?module=houses&op=house");
			set_module_pref("closet",1);
		}
		villagenav();
	}
	if ($op=="hut"){
		if ($w<$hw && $s<$hs){
			output("You do not have the necessary wood or stone to build a hut");
		}elseif ($w>=$hw && $s<$hs){
			output("You do not have the necessary stone to build a hut");
		}elseif ($w<$hw && $s>=$hs){
			output("You do not have the necessary wood to build a hut");
		}else{
			output("You have built a hut");
			addnav("Your hut","runmodule.php?module=houses&op=house");
			set_module_pref("own",1);
			$wn=$w-$hw;
			$sn=$s-$hs;
			set_module_pref("squares",$wn,"lumberyard",$id);
			set_module_pref("blocks",$sn,"quarry",$id);
		}
		villagenav();
	}
	if ($op=="farm"){
		if ($w<($hw*3) && $s<($hs*3)){
			output("You do not have the necessary wood or stone to build a farmhouse");
		}elseif ($w>=($hw*3) && $s<($hs*3)){
			output("You do not have the necessary stone to build a farmhouse");
		}elseif ($w<($hw*3) && $s>=($hs*3)){
			output("You do not have the necessary wood to build a farmhouse");
		}else{
			output("You have built a farmhouse");
			addnav("Your hut","runmodule.php?module=houses&op=house");
			set_module_pref("own",2);
			$wn=$w-($hw*3);
			$sn=$s-($hw*3);
			set_module_pref("squares",$wn,"lumberyard",$id);
			set_module_pref("blocks",$sn,"quarry",$id);
		}
		villagenav();
	}
	if ($op=="town"){
		if ($w<($hw*5) && $s<($hs*5)){
			output("You do not have the necessary wood or stone to build a hut");
		}elseif ($w>=($hw*5) && $s<($hs*5)){
			output("You do not have the necessary stone to build a hut");
		}elseif ($w<($hw*5) && $s>=($hs*5)){
			output("You do not have the necessary wood to build a hut");
		}else{
			output("You have built a townhouse");
			addnav("Your hut","runmodule.php?module=houses&op=house");
			set_module_pref("own",3);
			$wn=$w-($hw*5);
			$sn=$s-($hs*5);
			set_module_pref("squares",$wn,"lumberyard",$id);
			set_module_pref("blocks",$sn,"quarry",$id);
		}
		villagenav();
	}
	if ($op=="castle"){
		if ($w<($hw*15) && $s<($hs*15)){
			output("You do not have the necessary wood or stone to build a hut");
		}elseif ($w>=($hw*15) && $s<($hs*15)){
			output("You do not have the necessary stone to build a hut");
		}elseif ($w<($hw*15) && $s>=($hs*15)){
			output("You do not have the necessary wood to build a hut");
		}else{
			output("You have built a castle");
			addnav("Your hut","runmodule.php?module=houses&op=house");
			set_module_pref("own",4);
			$wn=$w-($hw*15);
			$sn=$s-($hs*15);
			set_module_pref("squares",$wn,"lumberyard",$id);
			set_module_pref("blocks",$sn,"quarry",$id);
		}
		villagenav();
	}
	if ($op=="house"){
		output("Welcome to your $house`n`n`");
		output("`^Gold in chest $gold`n`n`2Gems in chest $gems");
		addnav("Your Bedroom","runmodule.php?module=houses&op=bedroom");
		addnav("Deposit Gold","runmodule.php?module=houses&op=dgold");
		addnav("Deposit Gems","runmodule.php?module=houses&op=dgems");
		addnav("Withdraw Gold","runmodule.php?module=houses&op=wgold");
		addnav("Withdraw Gems","runmodule.php?module=houses&op=wgems");
		if (get_module_pref("closet")==1){
			addnav("Your Closet","runmodule.php?module=houses&op=closet");
		}
		modulehook("houses");
		addnav("Village");
		villagenav();
	}
	if ($op=="dgold"){
		page_header("Deposit Gold");
    output("`^You have `6%s gold `^on hand.`n`n", $session['user']['gold']);
    if ($session ['user']['gold']<=0){
	    output("You don't have any gold to deposit!");
		}else{
    	output("Deposit how much?");
      rawoutput("<form action='runmodule.php?module=houses&op=dgfin' method='POST'>");
      rawoutput(" <input id='input' name='depgoldamount' width=5 > <input type='submit' class='button' value='deposit gold'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      rawoutput("</form>");
      rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		addnav("","runmodule.php?module=houses&op=dgfin");
		}
		addnav("Nevermind then","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="dgems"){
		page_header("Deposit Gems");
    output("`2You have `@%s gems `2on hand.`n`n", $session['user']['gems']);
    if ($session ['user']['gems']<=0){
	    output("You don't have any gems to deposit!");
		}else{
    	output("Deposit how much?");
      rawoutput("<form action='runmodule.php?module=houses&op=dgefin' method='POST'>");
      rawoutput(" <input id='input' name='depgemamount' width=5 > <input type='submit' class='button' value='deposit gems'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      rawoutput("</form>");
      rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		addnav("","runmodule.php?module=houses&op=dgefin");
		}
		addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="dgfin"){
		page_header("Deposit Gold");
    $dga = abs((int)httppost('depgoldamount'));
    if ($dga==0){
			$dga=$session['user']['gold'];
		}
		if ($dga>$session['user']['gold']){
			output("You try to toss  $dga gold into your trunk and realize you don't have that much on hand!");
			addnav("Try again","runmodule.php?module=house&op=dgold");
		}else{
			output("`@You deposit  $dga gold into the trunk.");
			$session['user']['gold']-=$dga;
			set_module_pref("gold",get_module_pref("gold")+$dga);
		}
		addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="dgefin"){
		page_header("Deposit Gems");
    $dga = abs((int)httppost('depgemamount'));
    if ($dga==0){
			$dga=$session['user']['gems'];
		}
		if ($dga>$session['user']['gems']){
			output("You try to toss $dga gems into your trunk and realize you don't have that many on hand!");
			addnav("Try again","runmodule.php?module=house&op=dgold");
		}else{
			output("`@You deposit  $dga gems into the trunk.");
			$session['user']['gems']-=$dga;
			set_module_pref("gems",get_module_pref("gems")+$dga);
		}
		addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgold"){
		page_header("Withdraw Gold");
    output("`^You have `6%s gold `^in your trunk.`n`n", $gold);
    if ($gold<=0){
	    output("You don't have any gold to withdraw!");
		}else{
    	output("Withdraw how much?");
      rawoutput("<form action='runmodule.php?module=houses&op=wgfin' method='POST'>");
      rawoutput(" <input id='input' name='wgoldamount' width=5 > <input type='submit' class='button' value='withdraw gold'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      rawoutput("</form>");
      rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		addnav("","runmodule.php?module=houses&op=wgfin");
		}
		addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgems"){
		page_header("Withdraw Gems");
    output("`2You have `@%s gems `2in your trunk.`n`n", $gems);
    if ($gems<=0){
	    output("You don't have any gems to withdraw!");
		}else{
    	output("Withdraw how much?");
      rawoutput("<form action='runmodule.php?module=houses&op=wgefin' method='POST'>");
      rawoutput(" <input id='input' name='wgemamount' width=5 > <input type='submit' class='button' value='withdraw gems'>");
      output("`n`iEnter 0 or nothing to deposit it all`i");
      rawoutput("</form>");
      rawoutput("<script language='javascript'>document.getElementById('input').focus();</script>",true);
  		addnav("","runmodule.php?module=houses&op=wgefin");
		}
		addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgfin"){
		page_header("Withdraw Gold");
    $dga = abs((int)httppost('wgoldamount'));
    if ($dga==0){
			$dga=$gold;
		}
		if ($dga>$gold){
			output("You try to grab $dga gold from your trunk, realizing you don't have that much in there!");
			addnav("Try again","runmodule.php?module=house&op=wgold");
		}else{
			output("`@You withdraw $dga gold from the trunk.");
			$session['user']['gold']+=$dga;
			set_module_pref("gold",get_module_pref("gold")-$dga);
		}
		addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="wgefin"){
		page_header("Withdraw Gems");
    $dga = abs((int)httppost('wgemamount'));
    if ($dga==0){
			$dga=$gems;
		}
		if ($dga>$gems){
			output("You try to grab $dga gems from your trunk, realizing you don't have that much in there!");
			addnav("Try again","runmodule.php?module=house&op=wgems");
		}else{
			output("`@You withdraw $dga gems from the trunk.");
			$session['user']['gems']+=$dga;
			set_module_pref("gems",get_module_pref("gems")-$dga);
		}
		addnav("Your $house","runmodule.php?module=houses&op=house");
		page_footer();
	}
	if ($op=="bedroom"){
		//if ($ht<=1){
			//output("Your $house is small and as such only one person may reside here");

		//}else{
			output("As the owner of a $house both you may logout safely here");
			//output("`n`n `b`&Spouses sleeping in houses and possibly shared houses to come`b");
		//}
		addnav("Go to sleep","runmodule.php?module=houses&op=sleep");
	}
	if ($op=="sleep"){
		$session['user']['location'] = "house";
		if ($session['user']['loggedin']){
    	$session['user']['restorepage'] = "runmodule.php?module=houses&op=login";
    	$sql = "UPDATE " . db_prefix("accounts") . " SET loggedin=0, location='".translate_inline("$house")."', restorepage='{$session['user']['restorepage']}' WHERE acctid = ".$session['user']['acctid'];
    	db_query($sql);
    	invalidatedatacache("charlisthomepage");
    	invalidatedatacache("list.php-warsonline");
		}
		$session=array();
    redirect("index.php");
  }
  if ($op=="login"){
	  checkday();
	  $session['user']['alive'] = 1;
  	$session['user']['location'] = getsetting("villagename", LOCATION_FIELDS);
		redirect("runmodule.php?module=houses&op=house");
	}
	if ($op=="closet"){
        page_header("Your Closet");
        $weapon=get_module_pref("closweap");
        $weapdam=get_module_pref("closweapdam");
        $weapval=get_module_pref("closweapval");
        $armor=get_module_pref("closarm");
        $armdef=get_module_pref("closarmdef");
        $armval=get_module_pref("closarmval");
        output_notl("`n");
        output_notl("`n");
        output("`^Weapon Name:   `@%s`0",$weapon);
        output_notl("`n");
        output("`^Weapon Damage: `@%s`0",$weapdam);
        output_notl("`n");
        output("`^Weapon Value:  `@%s`0",$weapval);
        output_notl("`n");
        output("`^Armor Name:    `@%s`0",$armor);
        output_notl("`n");
        output("`^Armor Damage:  `@%s`0",$armdef);
        output_notl("`n");
        output("`^Armor Value:   `@%s`0",$armval);
        addnav("Switch Weapon", "runmodule.php?module=houses&op=weapon");
        addnav("Swith Armor", "runmodule.php?module=houses&op=armor");
        addnav("Switch Both", "runmodule.php?module=houses&op=waboth");
        addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
}
if ($op=="weapon"){
        page_header("Switch Weapon");
        $weapon=$session['user']['weapon'];
        $weapondamage=$session['user']['weapondmg'];
        $weaponvalue=$session['user']['weaponvalue'];
        $session['user']['attack']-=$weapondamage;
        set_module_pref("weaponcloset",$weapon);
        set_module_pref("weaponclosetdamage",$weapondamage);
        set_module_pref("weaponclosetvalue",$weaponvalue);
        $weap=get_module_pref("closweap");
        $weapdam=get_module_pref("closweapdam");
        $weapval=get_module_pref("closweapval");
        $session['user']['weapon']=$weap;
        $session['user']['weapondmg']=$weapdam;
        $session['user']['weaponvalue']=$weapval;
        $session['user']['attack']+=$weapdam;
        $weaponcloset=get_module_pref("weaponcloset");
        $weaponclosetdamage=get_module_pref("weaponclosetdamage");
        $weaponclosetvalue=get_module_pref("weaponclosetvalue");
        set_module_pref("closweap",$weaponcloset);
        set_module_pref("closweapdam",$weaponclosetdamage);
        set_module_pref("closweapval",$weaponclosetvalue);
        clear_module_pref("weaponcloset");
    		clear_module_pref("weaponclosetdamage");
    		clear_module_pref("weaponclosetvalue");
        addnav("You've Switched Your Weapon");
        addnav("Return to Closet", "runmodule.php?module=houses&op=closet");
        addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
}
if ($op=="armor"){
        page_header("Switch Armor");
        $armor=$session['user']['armor'];
        $armordefense=$session['user']['armordef'];
        $armorvalue=$session['user']['armorvalue'];
        $session['user']['defense']-=$armordefense;
        set_module_pref("armorcloset", $armor);
        set_module_pref("armorclosetdefense", $armordefense);
        set_module_pref("armorclosetvalue", $armorvalue);
        $arm=get_module_pref("closarm");
        $armdef=get_module_pref("closarmdef");
        $armval=get_module_pref("closarmval");
        $session['user']['armor']=$arm;
        $session['user']['armordef']=$armdef;
        $session['user']['armorvalue']=$armval;
        $session['user']['defense']+=$armdef;
        $armorcloset=get_module_pref("armorcloset");
        $armorclosetdefense=get_module_pref("armorclosetdefense");
        $armorclosetvalue=get_module_pref("armorclosetvalue");
        set_module_pref("closarm",$armorcloset);
        set_module_pref("closarmdef",$armorclosetdefense);
        set_module_pref("closarmval",$armorclosetvalue);
        clear_module_pref("armorcloset");
    		clear_module_pref("armorclosetdefense");
    		clear_module_pref("armorclosetvalue");
        addnav("You've Switched Your Armor");
        addnav("Return to Closet", "runmodule.php?module=houses&op=closet");
        addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
}
if($op=="waboth"){
        page_header("Switch Weapon and Armor");
        $weapon=$session['user']['weapon'];
        $weapondamage=$session['user']['weapondmg'];
        $weaponvalue=$session['user']['weaponvalue'];
        $session['user']['attack']-=$weapondamage;
        set_module_pref("weaponcloset", $weapon);
        set_module_pref("weaponclosetdamage", $weapondamage);
        set_module_pref("weaponclosetvalue", $weaponvalue);
        $weap=get_module_pref("closweap");
        $weapdam=get_module_pref("closweapdam");
        $weapval=get_module_pref("closweapval");
        $session['user']['weapon']=$weap;
        $session['user']['weapondmg']=$weapdam;
        $session['user']['weaponvalue']=$weapval;
        $session['user']['attack']+=$weapdam;
        $weaponcloset=get_module_pref("weaponcloset");
        $weaponclosetdamage=get_module_pref("weaponclosetdamage");
        $weaponclosetvalue=get_module_pref("weaponclosetvalue");
        set_module_pref("closweap",$weaponcloset);
        set_module_pref("closweapdam",$weaponclosetdamage);
        set_module_pref("closweapval",$weaponclosetvalue);
        set_module_pref("weaponcloset",randomtext);
        set_module_pref("weaponclosetdamage",randomtext);
        set_module_pref("weaponclosetvalue",randomtext);
        $armor=$session['user']['armor'];
        $armordefense=$session['user']['armordef'];
        $armorvalue=$session['user']['armorvalue'];
        $session['user']['defense']-=$armordefense;
        set_module_pref("armorcloset", $armor);
        set_module_pref("armorclosetdefense", $armordefense);
        set_module_pref("armorclosetvalue", $armorvalue);
        $arm=get_module_pref("closarm");
        $armdef=get_module_pref("closarmdef");
        $armval=get_module_pref("closarmval");
        $session['user']['armor']=$arm;
        $session['user']['armordef']=$armdef;
        $session['user']['armorvalue']=$armval;
        $session['user']['defense']+=$armdef;
        $armorcloset=get_module_pref("armorcloset");
        $armorclosetdefense=get_module_pref("armorclosetdefense");
        $armorclosetvalue=get_module_pref("armorclosetvalue");
        set_module_pref("closarm",$armorcloset);
        set_module_pref("closarmdef",$armorclosetdefense);
        set_module_pref("closarmval",$armorclosetvalue);
        set_module_pref("armorcloset",randomtext);
        set_module_pref("armorclosetdefense",randomtext);
        set_module_pref("armorclosetvalue",randomtext);
        addnav("You've Switched Your Weapon and Armor");
        addnav("Return to Closet", "runmodule.php?module=houses&op=closet");
        addnav("Return to House", "runmodule.php?module=houses&op=house");
        page_footer();
}
page_footer();
}
?>