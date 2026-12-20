<?php
global $session;
$op = httpget('op');
$op2 = httpget('op2');
$op3 = httpget('op3');
$cname = httpget('cname');
require_once("lib/sanitize.php");
require_once("lib/names.php");
require_once("lib/titles.php");
$storename=get_module_setting("storename");
$header = color_sanitize($storename);
page_header("%s",$header);
$dks=$session['user']['dragonkills'];
$dkenter=get_module_setting("dkenter");
$titledk=get_module_setting("dktitle")+$dkenter;
$dkboth=get_module_setting("dkboth")+$titledk;
$perdkname=get_module_setting("perdkname");
$perdktitle=get_module_setting("perdktitle");
$perdkboth=get_module_setting("perdkboth");
$dkncharge=get_module_setting("dkncharge");
$dkncostx=get_module_setting("dkncostx");
$dktcharge=get_module_setting("dktcharge");
$dktcostx=get_module_setting("dktcostx");
$goldn=floor(($dks-$dkncharge)/$dkncostx)*get_module_setting("dkncost1");
$gemn=floor(($dks-$dkncharge)/$dkncostx)*get_module_setting("dkncost2");
$goldt=floor(($dks-$dktcharge)/$dktcostx)*get_module_setting("dktcost1");
$gemt=floor(($dks-$dktcharge)/$dktcostx)*get_module_setting("dktcost2");

if ($op!="superuser"){
	output("`c`b%s`b`c`n",$storename);
	villagenav();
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
	if ($subop!='edit'){
		$allprefse=unserialize(get_module_pref('allprefs',"colorworld",$id));
		$allprefse['first']= httppost('first');
		$allprefse['namecolordk']=httppost('namecolordk');
		$allprefse['titlecolordk']=httppost('titlecolordk');
		set_module_pref('allprefs',serialize($allprefse),'colorworld',$id);
		output("Allprefs Updated`n");
		$subop="edit";
	}
	if ($subop=="edit"){
		require_once("lib/showform.php");
		$form = array(
			"Color World,title",
			"first"=>"Has the player been in color world?,bool",
			"namecolordk"=>"Has player changed the color of their name this dk?,bool",
			"titlecolordk"=>"Has player changed the color of their title this dk?,bool",
		);
		$allprefse=unserialize(get_module_pref('allprefs',"colorworld",$id));
		rawoutput("<form action='runmodule.php?module=colorworld&op=superuser&userid=$id' method='POST'>");
		showform($form,$allprefse,true);
		$click = translate_inline("Save");
		rawoutput("<input id='bsave' type='submit' class='button' value='$click'>");
		rawoutput("</form>");
		addnav("","runmodule.php?module=colorworld&op=superuser&userid=$id");
	}
}
if ($op=="enter"){
	$owner=get_module_setting("owner");
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['first']==0){
		$allprefs['first']=1;
		set_module_pref('allprefs',serialize($allprefs));
		$allprefs=unserialize(get_module_pref('allprefs'));
		output("%s `@greets you at the door.  `#'Welcome. You have earned the right to change the color of your name.'",$owner);
	}else{
		output("`#'Welcome back,' `@says %s`@.",$owner);
	}
	if(($perdkname==1 && $allprefs['namecolordk']==0)||$perdkname==0){
		output("`n`n`#'You may change the color of your name if you'd");
		addnav("Change Name Color","runmodule.php?module=colorworld&op=colorchange&op2=name");
		if ($goldn>0 || $gemn>0){
			output("like.  However, due to your veteran status as a `@dragon killer`#, we have instituted a slight fee for changing your name color. You will need to pay");
			if ($goldn>0) output("`^%s gold`#",$goldn);
			if ($gemn>0 && $goldn>0) output("and");
			if ($gemn>0) output("`%%s %s`#",$gemn,translate_inline($gemn>1?"gems":"gem"));
			output(" to change the color of your name.'");
		}else output("like.'");
	}else output("`n`n`#'You have already changed your name color this dragon kill.'");
	if ($dks>=$titledk && (($perdktitle==1 && $allprefs['titlecolordk']==0)||$perdktitle==0)){
		output("`n`n`#'You may change the color of your title if you'd");
		addnav("Change Title Color","runmodule.php?module=colorworld&op=colorchange&op2=title");
		if ($goldt>0 || $gemt>0){
			output("like.  However, due to your veteran status as a `@dragon killer`#, we have instituted a slight fee for changing your title color. You will need to pay");
			if ($goldt>0) output("`^%s gold`#",$goldt);
			if ($gemt>0 && $goldt>0) output("and");
			if ($gemt>0) output("`%%s %s`#",$gemt,translate_inline($gemt>1?"gems":"gem"));
			output(" to change the color of your title.'");
		}else output("like.'");
		output("`^`n`nPlease Note: Custom names cannot be changed through this shop.  NO REFUNDS!");
	}else output("`n`n`#'You have already changed your title color this dragon kill.'");
}
if ($op=="colorchange"){
	output("`n`n'If you'd like to change the color of your");
	if ($op2=="title"){
		addnav("Title Color Change");
		output("title (however, not your name),");
	}
	if ($op2=="name"){
		addnav("Name Color Change");
		output("name (however, not your title),");
	}
	output("please choose one of the following colors:'`n`n");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=!\">`!Navy</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=!");
	addnav("`!Navy","runmodule.php?module=colorworld&op=color&op2=$op2&cname=!");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=1\">`1Blue</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=1");
	addnav("`1Blue","runmodule.php?module=colorworld&op=color&op2=$op2&cname=1");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=ba\">`#Bright Aqua</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=ba");
	addnav("`#Bright Aqua","runmodule.php?module=colorworld&op=color&op2=$op2&cname=ba");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=3\">`3Aqua</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=3");
	addnav("`3Aqua","runmodule.php?module=colorworld&op=color&op2=$op2&cname=3");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=@\">`@Green</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=@");
	addnav("`@Green","runmodule.php?module=colorworld&op=color&op2=$op2&cname=@");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=2\">`2Forest</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=2");
	addnav("`2Forest","runmodule.php?module=colorworld&op=color&op2=$op2&cname=2");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=^\">`^Yellow</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=^");
	addnav("`^Yellow","runmodule.php?module=colorworld&op=color&op2=$op2&cname=^");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=6\">`6Gold</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=6");
	addnav("`6Gold","runmodule.php?module=colorworld&op=color&op2=$op2&cname=6");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=Q\">`QOrange</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=Q");
	addnav("`QOrange","runmodule.php?module=colorworld&op=color&op2=$op2&cname=Q");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=$\">`\$Bright Red</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=$");
	addnav("`\$Bright Red","runmodule.php?module=colorworld&op=color&op2=$op2&cname=$");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=4\">`4Red</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=4");
	addnav("`4Red","runmodule.php?module=colorworld&op=color&op2=$op2&cname=4");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=%\">`%Bright Purple</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=%");
	addnav("`%Bright Purple","runmodule.php?module=colorworld&op=color&op2=$op2&cname=%");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=5\">`5Purple</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=5");
	addnav("`5Purple","runmodule.php?module=colorworld&op=color&op2=$op2&cname=5");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=white\">`&White</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=white");
	addnav("`&White","runmodule.php?module=colorworld&op=color&op2=$op2&cname=white");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=)\">`)Black</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=)");
	addnav("`)Black","runmodule.php?module=colorworld&op=color&op2=$op2&cname=)");
	output("<a href=\"runmodule.php?module=colorworld&op=color&op2=$op2&cname=q\">`qBrown</a>",true);
	addnav("","runmodule.php?module=colorworld&op=color&op2=$op2&cname=q");
	addnav("`qBrown","runmodule.php?module=colorworld&op=color&op2=$op2&cname=q");
}
if ($op=="color"){
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($op2=="name"){
		if ($goldn>0 || $gemn>0){
			if ($session['user']['gold']<$goldn || $session['user']['gems']<$gemn ){
				output("`#'You seem to be a little short on");
				if ($session['user']['gold']<$goldn) output("`^gold`#");
				if ($session['user']['gems']<$gemn && $session['user']['gold']<$goldn) output("and");
				if ($session['user']['gems']<$gemn) output("`%gems`#");
				output("to change your name color.  Stop buy when you have more funds.'");
			}else{
				output("You pay");
				if ($goldn>0){
					output("`^%s gold`#",$goldn);
					$session['user']['gold']-=$goldn;
				}
				if ($gemn>0 && $goldn>0) output("and");
				if ($gemn>0) {
					output("`%%s gem%s`#",$gemn,translate_inline($gemn>1?"s":""));
					$session['user']['gems']-=$gemn;
				}
				output("to change your name color.`n`n");
				$oname= get_player_basename();
				$dname = color_sanitize($oname);
				$name="`".$cname.$dname;
				if($cname=="white") $name="`&".$dname;
				if($cname=="ba") $name="`#".$dname;
				$newname = change_player_name($name);
				$session['user']['name'] = $newname;
				output("This is your new name:`n`n`c`^%s`c",$session['user']['name']);
				$allprefs['namecolordk']=1;
				set_module_pref('allprefs',serialize($allprefs));
			}
		}else{
			$oname= get_player_basename();
			$dname = color_sanitize($oname);
			$name="`".$cname.$dname;
			if($cname=="white") $name="`&".$dname;
			if($cname=="ba") $name="`#".$dname;
			$newname = change_player_name($name);
			$session['user']['name'] = $newname;
			output("This is your new name:`n`n`c`^%s`c",$session['user']['name']);
			$allprefs['namecolordk']=1;
			set_module_pref('allprefs',serialize($allprefs));
		}
	}
	if ($op2=="title"){
		if ($goldt>0 || $gemt>0){
			if ($session['user']['gold']<$goldt || $session['user']['gems']<$gemt ){
				output("`#'You seem to be a little short on");
				if ($session['user']['gold']<$goldt) output("`^gold`#");
				if ($session['user']['gold']<$goldt && $session['user']['gems']<$gemt) output("and");
				if ($session['user']['gems']<$gemt) output("`%gems`#");
				output("to change your title color.  Stop by when you have more funds.'");
			}else{
				output("You pay");
				if ($goldt>0){
					output("`^%s gold`#",$goldt);
					$session['user']['gold']-=$goldt;
				}
				if ($gemt>0 && $goldt>0) output("and");
				if ($gemt>0) {
					output("`%%s gem%s`#",$gemt,translate_inline($gemt>1?"s":""));
					$session['user']['gems']-=$gemt;
				}
				output("to change your title color.`n`n");
				$otitle=get_player_title();
				$dtitle = color_sanitize($otitle);
				$title="`".$cname.$dtitle;
				if ($cname=="white") $title="`&".$dtitle;
				if ($cname=="ba") $title="`#".$dtitle;
				$newname = change_player_title($title);
				$session['user']['title'] = $title;
				$session['user']['name'] = $newname;
				output("This is your new name:`n`n`c`^%s`c",$session['user']['name']);
				$allprefs['titlecolordk']=1;
				set_module_pref('allprefs',serialize($allprefs));
			}
		}else{
			$otitle=get_player_title();
			$dtitle = color_sanitize($otitle);
			$title="`".$cname.$dtitle;
			if ($cname=="white") $title="`&".$dtitle;
			if ($cname=="ba") $title="`#".$dtitle;
			$newname = change_player_title($title);
			$session['user']['title'] = $title;
			$session['user']['name'] = $newname;
			output("This is your new name:`n`n`c`^%s`c",$session['user']['name']);
			$allprefs['titlecolordk']=1;
			set_module_pref('allprefs',serialize($allprefs));
		}
	}
}
page_footer();

?>