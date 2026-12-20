<?php
	global $session;
	$op = httpget("op");
	page_header("Orchard Treeguard");
	$makefence=get_module_setting("makefence");
	$fencegold=get_module_setting("fencegold");
	$fencewood=get_module_setting("fencewood");
	$fenceturn=get_module_setting("fenceturn");
	$fencetime=get_module_setting("fencetime");
	$treeguard=get_module_setting("treeguard");
	$guardgold=get_module_setting("guardgold");
	$guardtime=get_module_setting("guardtime");
	$makefence=get_module_setting("makefence");
	$treeguard=get_module_setting("treeguard");
	$allprefs=unserialize(get_module_pref('allprefs'));
    $fgold=$allprefs['fgold'];
    $fwood=$allprefs['fwood'];
    $fturn=$allprefs['fturn'];
    $ftime=$allprefs['ftime'];
    $tguard=$allprefs['tguard'];
    $fgleft=$fencegold-$fgold;
    $fwleft=$fencewood-$fwood;
    $ftleft=$fenceturn-$fturn;
    $ftimeleft=$fencetime-$ftime;
	$gtleft=$guardtime-$tguard;
if ($op!="superuser"){
	villagenav();	
	addnav("Return to the entrance","runmodule.php?module=orchard");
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
	$allprefse=unserialize(get_module_pref('allprefs',"treeguard",$id));
	if ($allprefse['fgold']=="") $allprefse['fgold']= 0;
	if ($allprefse['fwood']=="") $allprefse['fwood']= 0;
	if ($allprefse['fturn']=="") $allprefse['fturn']= 0;
	if ($allprefse['ftime']=="") $allprefse['ftime']= 0;
	if ($allprefse['fguard']=="") $allprefse['tguard']= 0;
	set_module_pref('allprefs',serialize($allprefse),'treeguard',$id);
	if ($subop!='edit'){
		$allprefse=unserialize(get_module_pref('allprefs',"treeguard",$id));
		$allprefse['fgold']= httppost('fgold');
		$allprefse['fwood']= httppost('fwood');
		$allprefse['fturn']= httppost('fturn');
		$allprefse['ftime']= httppost('ftime');
		$allprefse['tguard']= httppost('tguard');
		set_module_pref('allprefs',serialize($allprefse),'treeguard',$id);
		output("Allprefs Updated`n");
		$subop="edit";
	}
	if ($subop=="edit"){
		require_once("lib/showform.php");
		$form = array(
			"Tree Guard,title",
            "fgold"=>"How much gold have they put towards their fence?,int",
            "fwood"=>"How many squares of wood have they put towards their fence?,int",
            "fturn"=>"How many turns have they spent building the fence?,int",
            "ftime"=>"How many turns left for the fence to protect their tree?,int",
            "tguard"=>"How many turns left for the guard to protect their tree?,int",
		);
		$allprefse=unserialize(get_module_pref('allprefs',"treeguard",$id));
		rawoutput("<form action='runmodule.php?module=treeguard&op=superuser&userid=$id' method='POST'>");
		showform($form,$allprefse,true);
		$click = translate_inline("Save");
		rawoutput("<input id='bsave' type='submit' class='button' value='$click'>");
		rawoutput("</form>");
		addnav("","runmodule.php?module=treeguard&op=superuser&userid=$id");
	}
}
if ($op=="enter"){
	output("`!Elendir`0 explains the plan for helping protect your fruit tree:`!");
	if ($treeguard==1 && $makefence==1) output("`n`n'You can protect your tree with two different methods:'`n`n`^1. Build a Fence`n2.  Hire a Guard`n`n`!'Which method would you like to learn more about?'");
	elseif ($treeguard==1 && $makefence==0) output("`n`n'You can protect your tree by hiring a guard to protect it. Would you like to learn more?'");
	elseif ($treeguard==0 && $makefence==1) output("`n`n'You can protect your tree by building a fence to protect it. Would you like to learn more?'");
	else output("`n`n'Unfortunately, there's nothing available to protect your tree right now.'");
	if ($makefence==1){
		if ($ftime<=0) addnav("Discuss Building a Fence","runmodule.php?module=treeguard&op=fence");
		else addnav("Check on Your Fence","runmodule.php?module=treeguard&op=fencecheck");
	}
	if ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
}
if ($op=="guard"){
	output("`!'A guard will watch over your fruit tree and make it about 5 times less likely that some wayward lumberjack will accidentally chop down your tree.'");
	output("`n`nGuards can be expensive to hire, but they do an excellent job at guarding your tree.");
	output("Unfortunately, they do not stay at their post for very long.  Currently, a guard will protect your tree for `^%s game days`!.'",$guardtime);
	output("`n`n'You can always check back here to see how much longer your guard will stay at their post.'");
	output("`n`n'Currently, you need to pay `^%s gold`! to hire a guard.",$guardgold);
	output("Guards do not accept installment plans and therefore must be paid in full at the time of their hire.'");
	output("`n`n'Oh, and one last thing. You may have both a guard and a fence protecting your tree.'");
	if ($makefence==1){
		if ($ftime<=0) addnav("Discuss Building a Fence","runmodule.php?module=treeguard&op=fence");
		else addnav("Check on Your Fence","runmodule.php?module=treeguard&op=fencecheck");
	}
	addnav("Hire a Guard","runmodule.php?module=treeguard&op=hireguard");
}
if ($op=="hireguard"){
	$gold = $session['user']['gold'];
	if ($gold<$guardgold) output("`!'I'm sorry, but you don't have enough `^gold`! to hire a guard right now.  Please come back when you have more `^gold`!.'");
	else{
		$allprefs['tguard']=get_module_setting("guardtime");
		set_module_pref('allprefs',serialize($allprefs));
		output("`!'Excellent. A guard will be posted to watch over your tree for `^%s %s`!.'",$guardtime,translate_inline($guardtime>1?"days":"day"));
		output("You can always check back on your guard to see how more days of protection you have remaining.'");
		output("`n`n'I will send you a message by YoM when your tree is no longer guarded.'");
		$session['user']['gold']-=$guardgold;
		$tguard=get_module_setting("guardtime");
	}
	if ($makefence==1){
		if ($ftime<=0) addnav("Discuss Building a Fence","runmodule.php?module=treeguard&op=fence");
		else addnav("Check on Your Fence","runmodule.php?module=treeguard&op=fencecheck");
	}
}
if ($op=="guardcheck"){
	output("`!'Your guard will watch over your tree for `^%s %s`! more.'",$tguard,translate_inline($tguard>1?"days":"day"));
	output("`n`n'I will send you a message by YoM when your tree is no longer guarded.'");
	if ($makefence==1){
		if ($ftime<=0) addnav("Discuss Building a Fence","runmodule.php?module=treeguard&op=fence");
		else addnav("Check on Your Fence","runmodule.php?module=treeguard&op=fencecheck");
	}
}
if ($op=="fence"){
	output("`!'A fence will help protect your fruit tree and make it about 2 times less likely that some wayward lumberjack will accidentally chop down your tree.'");
	output("`n`n'Although a fence is kind of expensive to make, it will last quite a while.");
	output("With current technology, a new fence will last `^%s game %s`!.",$fencetime,translate_inline($fencetime>1?"days":"day"));
	output("You can always check back here to see how much longer your fence will last once you finish it.'");
	if ($fgleft<=0 && $fwleft<=0 && $ftleft<=0) {
		output("`n`n'It looks like your fence is complete.'");
		addnav("Check over the Fence","runmodule.php?module=treeguard&op=finishfence");
		blocknav("village.php");	
		blocknav("runmodule.php?module=orchard");
	}else{
		if ($treeguard==1){
			if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
			else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
		}
		output("`n`n'Currently, you need the following to make a fence:'`n`n");
		if ($fgleft>0) output("`c`^%s Gold`c",$fgleft);
		if ($fwleft>0) output("`c`&%s %s of Wood`c",$fwleft,translate_inline($fwleft>1?"Squares":"Square"));
		if ($ftleft>0) output("`c`@%s %s Building the Fence`c",$ftleft,translate_inline($ftleft>1?"Turns":"Turn"));
		output("`n`!'You may have both a guard and a fence protecting your tree.'");
		output("`n`n'Work and payment on your fence can be done in installments. Would you like to work on your fence?'");
	}
	if ($fgleft>0) addnav("Pay `^Gold","runmodule.php?module=treeguard&op=fgold");
	if ($fwleft>0) addnav("Pay `&Squares of Wood","runmodule.php?module=treeguard&op=fsquares");
	if ($ftleft>0) addnav("Work `@Turns","runmodule.php?module=treeguard&op=fturns");
}
if ($op=="fgold"){
	output("`!'You will have to pay `^%s gold`! to make the fence. How much would you like to pay?'",$fgleft);
	output("<form action='runmodule.php?module=treeguard&op=payoffgold' method='POST'><input name='goldp' id='goldp'><input type='submit' class='button' value='Pay Gold'></form>",true);
	addnav("","runmodule.php?module=treeguard&op=payoffgold");
	if ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
	if ($fwleft>0) addnav("Pay `&Squares of Wood","runmodule.php?module=treeguard&op=fsquares");
	if ($ftleft>0) addnav("Work `@Turns","runmodule.php?module=treeguard&op=fturns");
}
if ($op=="payoffgold"){
	$gold = httppost('goldp');
	$max = $session['user']['gold'];
	if ($gold < 0) $gold = 0;
	if ($gold >= $max) $gold = $max;
	if ($gold>$fgleft) {
		output("`!'Actually, I don't expect you to pay that much for the fence.");
		output("You only need to pay `^%s gold`!.'`n`n",$fgleft);
		$gold=$fgleft;
	}
	if ($gold>=$fgleft) {
		output("`0You hand over `^%s gold`0 and he counts it out carefully.",$fgleft);
		output("`n`n`!'Looks like that's enough `^gold`!.'");
	}elseif ($gold==0){
		output("`!'Actually, I meant that you have to give me gold, not air.'");
	}else{
		output("`0You hand over the `^%s gold`0 and he counts it out carefully.`n`n",$gold);
	}
	$session['user']['gold']-=$gold;
	$allprefs['fgold']=$allprefs['fgold']+$gold;
	set_module_pref('allprefs',serialize($allprefs));
	$fgold=$allprefs['fgold'];
	$fgleft=$fencegold-$fgold;
	if ($fgleft>0){
		output("`!'You will need `^%s gold`! more before you're paid in full for gold.'",$fgleft);
	}
	$session['user']['gold']-=$gold;
	if ($fgleft<=0 && $fwleft<=0 && $ftleft<=0) {
		addnav("Check over the Fence","runmodule.php?module=treeguard&op=finishfence");
		blocknav("village.php");	
		blocknav("runmodule.php?module=orchard");
	}elseif ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
	if ($fgleft>0) addnav("Pay More `^Gold","runmodule.php?module=treeguard&op=fgold");
	if ($fwleft>0) addnav("Pay `&Squares of Wood","runmodule.php?module=treeguard&op=fsquares");
	if ($ftleft>0) addnav("Work `@Turns","runmodule.php?module=treeguard&op=fturns");
}
if ($op=="fsquares"){
	output("`!'You will have to spend `&%s %s of wood`! to make the fence. How many would you like to use?'",$fwleft,translate_inline($fwleft>1?"squares":"square"));
	output("<form action='runmodule.php?module=treeguard&op=payoffsquares' method='POST'><input name='squarep' id='squarep'><input type='submit' class='button' value='Use Wood'></form>",true);
	addnav("","runmodule.php?module=treeguard&op=payoffsquares");
	if ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
	if ($fgleft>0) addnav("Pay `^Gold","runmodule.php?module=treeguard&op=fgold");
	if ($ftleft>0) addnav("Work `@Turns","runmodule.php?module=treeguard&op=fturns");
}
if ($op=="payoffsquares"){
	$squares = httppost('squarep');
	$allprefsl=unserialize(get_module_pref('allprefs','lumberyard'));
	$max = $allprefsl['squares'];
	if ($squares< 0) $squares= 0;
	if ($squares>= $max) $squares= $max;
	if ($squares>$fwleft) {
		output("`!'Actually, you don't need to use that much wood to make the fence.");
		output("You only need to use `&%s %s`!.'`n`n",$fwleft,translate_inline($fwleft>1?"squares":"square"));
		$squares=$fwleft;
	}
	if ($squares>=$fwleft) {
		output("`0You give `!Elendir `&%s %s of wood`0 for building the fence.",$fwleft,translate_inline($fwleft>1?"squares":"square"));
		output("`n`n`!'Looks like that's enough `&wood`!.'");
	}elseif ($squares==0){
		output("`!'Actually, I meant that you have to give me wood, not air.'");
	}else{
		output("`0You give `!Elendir `&%s %s of wood`0.",$squares,translate_inline($squares>1?"squares":"square"));
	}
	
	$allprefsl['squares']=$allprefsl['squares']-$squares;
	set_module_pref('allprefs',serialize($allprefsl),'lumberyard');
	$allprefs['fwood']=$allprefs['fwood']+$squares;
	set_module_pref("allprefs",serialize($allprefs));
	$fwood=$allprefs['fwood'];
	$fwleft=$fencewood-$fwood;
	if ($fwleft>0){
		output("`n`n`!'You will need `&%s %s of wood`! more before you've got enough wood for the fence.'",$fwleft,translate_inline($fwleft>1?"squares":"square"));
	}
	if ($fgleft<=0 && $fwleft<=0 && $ftleft<=0) {
		addnav("Check over the Fence","runmodule.php?module=treeguard&op=finishfence");
		blocknav("village.php");	
		blocknav("runmodule.php?module=orchard");
	}elseif ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
	if ($fwleft>0) addnav("Pay More `&Squares of Wood","runmodule.php?module=treeguard&op=fsquares");
	if ($fgleft>0) addnav("Pay `^Gold","runmodule.php?module=treeguard&op=fgold");
	if ($ftleft>0) addnav("Work `@Turns","runmodule.php?module=treeguard&op=fturns");
}
if ($op=="fturns"){
	output("`!'You will have to spend `@%s %s`! to make the fence. How many would you like to spend?'",$ftleft,translate_inline($ftleft>1?"turns":"turn"));
	output("<form action='runmodule.php?module=treeguard&op=payoffturns' method='POST'><input name='turnp' id='turnp'><input type='submit' class='button' value='Spend Turns'></form>",true);
	addnav("","runmodule.php?module=treeguard&op=payoffturns");
	if ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
	if ($fgleft>0) addnav("Pay `^Gold","runmodule.php?module=treeguard&op=fgold");
	if ($fwleft>0) addnav("Pay `&Squares of Wood","runmodule.php?module=treeguard&op=fsquares");
}
if ($op=="payoffturns"){
	$turns = httppost('turnp');
	$max = $session['user']['turns'];
	if ($turns < 0) $turns = 0;
	if ($turns >= $max) $turns = $max;
	if ($turns>$ftleft) {
		output("`!'Actually, you don't have to spend that much time on the fence.");
		output("You only need to pay spend `@%s %s`!.'`n`n",$ftleft,translate_inline($ftleft>1?"turns":"turn"));
		$turns=$ftleft;
	}
	if ($turns>=$ftleft) {
		output("`0You spend `@%s %s`0 working on the fence.",$ftleft,translate_inline($ftleft>1?"turns":"turn"));
		output("`n`n`!'That's enough `@turns`!.'");
	}elseif ($turns==0){
		output("`!'Actually, I meant that you have to spend time, not use up space.'");
	}else{
		output("`0You spend `@%s %s`0 working on the fence.",$turns,translate_inline($turns>1?"turns":"turn"));
	}
	$session['user']['turns']-=$turns;
	$allprefs['fturn']=$allprefs['fturn']+$turns;
	set_module_pref("allprefs",serialize($allprefs));
	$fturn=$allprefs['fturn'];
	$ftleft=$fenceturn-$fturn;
	if ($ftleft>0){
		output("`!'You will need to spend `@%s %s`! more before finishing your work.'",$ftleft,translate_inline($ftleft>1?"turns":"turn"));
	}
	if ($fgleft<=0 && $fwleft<=0 && $ftleft<=0) {
		addnav("Check over the Fence","runmodule.php?module=treeguard&op=finishfence");
		blocknav("village.php");	
		blocknav("runmodule.php?module=orchard");
	}elseif ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
	if ($fgleft>0) addnav("Pay More `^Gold","runmodule.php?module=treeguard&op=fgold");
	if ($fwleft>0) addnav("Pay `&Squares of Wood","runmodule.php?module=treeguard&op=fsquares");
	if ($ftleft>0) addnav("Work `@Turns","runmodule.php?module=treeguard&op=fturns");
}
if ($op=="finishfence"){
	output("`!'Excellent work.  You're fence will last for `^%s %s`!.",$fencetime,translate_inline($fencetime>1?"days":"day"));
	output("You can always check back on your fence to see how much longer it will last.'");
	output("`n`n'I will send you a message by YoM when your fence is no longer protecting your tree.'");
	if ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
	$allprefs['ftime']=$fencetime;
	$allprefs['fgold']=0;
	$allprefs['fwood']=0;
	$allprefs['fturn']=0;
	set_module_pref('allprefs',serialize($allprefs));
}
if ($op=="fencecheck"){
	output("`!'Your fence will last for `^%s %s`! more.'",$ftime,translate_inline($ftime>1?"days":"day"));
	output("`n`n'I will send you a message by YoM when your fence is no longer protecting your tree.'");
	if ($treeguard==1){
		if ($tguard<=0) addnav("Discuss Hiring a Guard","runmodule.php?module=treeguard&op=guard");
		else addnav("Check on Your Guard","runmodule.php?module=treeguard&op=guardcheck");
	}
}
page_footer();
?>