<?php
	set_module_pref('commons',14);
	$water="";
	output("`c`b`&The West Tower`0`b`c`n`n");
	output("From the West Tower You can see TT's Hut and Blayze's Hut and the Forest off in ");
	output("the distance.`n");
	output("You notice buckets of water sitting on the floor.`n");
	$sql1 = "SELECT userid FROM ".db_prefix("module_userprefs")." WHERE value = '".get_module_pref('commons')."' and modulename = 'lonnycastle' and setting = 'commons' and userid <> '".$session['user']['acctid']."'";
	$result1 = db_query($sql1);
	$sql2 = "SELECT name FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."'";
	$result2 = db_query($sql2);
	$k=db_num_rows($result2);
	for ($i=0;$i<db_num_rows($result1);$i++){
	    $row1 = db_fetch_assoc($result1);
		$sql = "SELECT name,acctid,location FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and acctid = '".$row1['userid']."' and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."' LIMIT 1";
	    $result = db_query($sql);
		$row = db_fetch_assoc($result);
		if ($row['name'] <> $session['user']['name'] and $row['location'] == $session['user']['location']){
			$inchat .= $row['name'];
			$j+=1;
			if ($i < $k - 2){
				$inchat .="`0, ";
			}elseif ($i < $k - 1){
				$inchat .="`0 & ";
			}	
		}
	}
if ($inchat <> "") output("Standing here with you is %s.`n`n",$inchat);
	output("`7You see...`n");

$sql1 = "SELECT userid FROM ".db_prefix("module_userprefs")." WHERE value = '12' and modulename = 'lonnycastle' and setting = 'commons' and userid <> '".$session['user']['acctid']."'";
	$result1 = db_query($sql1);
	$sql2 = "SELECT name FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."'";
	$result2 = db_query($sql2);
	$k=db_num_rows($result2);
	for ($i=0;$i<db_num_rows($result1);$i++){
	    $row1 = db_fetch_assoc($result1);
		$sql = "SELECT name,acctid,location FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and acctid = '".$row1['userid']."' and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."' LIMIT 1";
	    $result = db_query($sql);
		$row = db_fetch_assoc($result);
		if ($row['name'] <> $session['user']['name'] and $row['location'] == $session['user']['location']){
			$inchat .= $row['name'];
			$j+=1;
			if ($i < $k - 2){
				$inchat .="`0, ";
			}elseif ($i < $k - 1){
				$inchat .="`0 & ";
			}	
		}
	}
if ($inchat <> "") output("You see in the North tower %s.`n",$inchat);
$sql1 = "SELECT userid FROM ".db_prefix("module_userprefs")." WHERE value = '13' and modulename = 'lonnycastle' and setting = 'commons' and userid <> '".$session['user']['acctid']."'";
	$result1 = db_query($sql1);
	$sql2 = "SELECT name FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."'";
	$result2 = db_query($sql2);
	$k=db_num_rows($result2);
	for ($i=0;$i<db_num_rows($result1);$i++){
	    $row1 = db_fetch_assoc($result1);
		$sql = "SELECT name,acctid,location FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and acctid = '".$row1['userid']."' and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."' LIMIT 1";
	    $result = db_query($sql);
		$row = db_fetch_assoc($result);
		if ($row['name'] <> $session['user']['name'] and $row['location'] == $session['user']['location']){
			$inchat .= $row['name'];
			$j+=1;
			if ($i < $k - 2){
				$inchat .="`0, ";
			}elseif ($i < $k - 1){
				$inchat .="`0 & ";
			}	
		}
	}
if ($inchat <> "") output("You see in the South tower %s.`n",$inchat);
$sql1 = "SELECT userid FROM ".db_prefix("module_userprefs")." WHERE value = '15' and modulename = 'lonnycastle' and setting = 'commons' and userid <> '".$session['user']['acctid']."'";
	$result1 = db_query($sql1);
	$sql2 = "SELECT name FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."'";
	$result2 = db_query($sql2);
	$k=db_num_rows($result2);
	for ($i=0;$i<db_num_rows($result1);$i++){
	    $row1 = db_fetch_assoc($result1);
		$sql = "SELECT name,acctid,location FROM ".db_prefix("accounts")." WHERE location = '".$session['user']['location']."' and loggedin = 1 and acctid = '".$row1['userid']."' and name <> \"".$session['user']['name']."\" and laston > '".date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))."' LIMIT 1";
	    $result = db_query($sql);
		$row = db_fetch_assoc($result);
		if ($row['name'] <> $session['user']['name'] and $row['location'] == $session['user']['location']){
			$inchat .= $row['name'];
			$j+=1;
			if ($i < $k - 2){
				$inchat .="`0, ";
			}elseif ($i < $k - 1){
				$inchat .="`0 & ";
			}	
		}
	}
if ($inchat <> "") output("You see in the East tower %s.`n",$inchat);
	output("`7You also see standing below.`n");

$sql = "SELECT acctid,location,name,loggedin,laston FROM ".db_prefix("accounts")."";
$result = db_query($sql);
for ($i=0;$i<db_num_rows($result);$i++){
    $row = db_fetch_assoc($result);
if ($row['location']==$session['user']['location'] and $row['acctid'] <> $session['user']['acctid'] and $row[loggedin]==1 AND $row[laston] > date("Y-m-d H:i:s",strtotime("-".getsetting("LOGINTIMEOUT",300)." seconds"))){
	$inchat = $row['name'];
	if ($inchat <> "") $water=1;
	output("%s`7..`6",$inchat);	
}
}
if ($water <> 1) output("no one.`n");
	output("`n");
	addcommentary();
	viewcommentary($town."tower","Shout to the world",20,"shouts from west tower");
	if ($water == 1) addnav("Dump water on those Below","runmodule.php?module=lonnycastle&op=water&op2=wtower");
	if (get_module_pref("pqspecial") == 1) addnav("Jump","runmodule.php?module=lonnycastle&op=jump&op2=west");
	modulehook("castlewtower",$texts);
	addnav("Great Hall","runmodule.php?module=lonnycastle");
	
?>