<?php
	output("What did you think you could fly?  How stupid.`n");
	set_module_pref('pqspecial',0);
	$sql = "SELECT login,acctid,location,name,loggedin,laston,hitpoints FROM ".db_prefix("accounts")." ORDER BY RAND(".e_rand().")";
output("You fell on....");
$name=$session['user']['name'];
$result = db_query($sql);
for ($i=0;$i<db_num_rows($result);$i++){
    $row = db_fetch_assoc($result);
if ($row['location']==$session['user']['location'] and $row['acctid'] <> $session['user']['acctid'] AND $row[laston] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
	$inchat = $row['name'];
	if ($inchat <> ""){
	addnews("%s jumped from a castle tower and landed on %s!",$name,$inchat);
	$message="\"";
	$message.=$name;
	$message.="`7 has fell on you when they jumped from a tower!  You have been hurt.\"";
	set_module_pref('pqevent',$message,'lonnycastle',$row['acctid']);
	$hit=1;
	$newhit=$row['hitpoints']*=.75;
	$sql2 = ("UPDATE ".db_prefix("accounts")." SET hitpoints=$newhit WHERE login = '{$row['login']}'");
	db_query($sql2);
}
	output("%s`7..`6",$inchat);	
	$inchat = "";
	if ($hit == 1) $i = db_num_rows($result) + 1;
}
}
if ($hit <> 1) output("no one!`n");

	if ($op2 == "north") $news=("`4 ".$name.translate_inline(" jumped from the north tower today and "));
	if ($op2 == "south") $news=("`4 ".$name.translate_inline(" jumped from the south tower today and "));
	if ($op2 == "west") $news=("`4 ".$name.translate_inline(" jumped from the west tower today and "));
	if ($op2 == "east") $news=("`4 ".$name.translate_inline(" jumped from the east tower today and "));
	switch(e_rand(1,10)){
	case 1:
	case 2:
		output("You broke your leg!`n");
		addnews("%s broke a leg!",$news);
		$session['user']['hitpoints']*=.5;
		addnav("Continue","village.php");
		break;
	case 3:
	case 4:
		output("You broke both legs!`n");
		addnews("%s broke both legs!",$news);
		$session['user']['hitpoints']*=.25;
		addnav("Continue","village.php");
		break;
	case 5:
	case 6:
		output("You broke an arm!`n");
		addnews("%s broke both legs!",$news);
		$session['user']['hitpoints']*=.75;
		addnav("Continue","village.php");
		break;
	case 7:
	case 8:
	case 9:
		output("You broke both legs and an arm!`n");
		addnews("%s broke both legs and an arm!",$news);
		$session['user']['hitpoints']=1;
		addnav("Continue","village.php");
		break;
	case 10:
		output("You splattered everywhere! You are dead!`n");
		addnews("%s and died!",$news);
		$session['user']['hitpoints']=0;
		addnav("Continue","shades.php");
		break;
}
?>