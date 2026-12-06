<?php
	if ($op2 == "ntower") addnav("Continue","runmodule.php?module=lonnycastle&op=ntower");
	if ($op2 == "stower") addnav("Continue","runmodule.php?module=lonnycastle&op=stower");
	if ($op2 == "wtower") addnav("Continue","runmodule.php?module=lonnycastle&op=wtower");
	if ($op2 == "etower") addnav("Continue","runmodule.php?module=lonnycastle&op=etower");
	$sql = "SELECT login,acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and acctid <> ".$session['user']['acctid']." ORDER BY RAND(".e_rand().")";
output("You hit....");
$name=$session['user']['name'];
$result = db_query($sql);
for ($i=0;$i<db_num_rows($result);$i++){
    $row = db_fetch_assoc($result);
if (get_module_pref('pqevent','lonnycastle',$row['acctid']) == "" AND $row['location']==$session['user']['location'] and $row['acctid'] <> $session['user']['acctid'] AND $row['loggedin']==1 AND $row['laston'] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
	$inchat = $row['name'];
	if ($inchat <> ""){
		addnews("%s dumped water from a castle tower on %s!",$name,$inchat);
		$message="\"";
		$message.=translate_inline("`7You have been soaked! ");
		$message.=$name;
		$message.=translate_inline("`7  dumped water on you from a tower in %s Castle while you were standing below.\"",$town);
		set_module_pref('pqevent',$message,'lonnycastle',$row['acctid']);
		if (is_module_active('odor')) {
		set_module_pref('odor',0,'odor',$row['acctid']);
		}
		$water=1;
	}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($water == 1) $i=db_num_rows($result)+1;
}
}
if ($water <> 1) output("no one!  You missed!");
?>