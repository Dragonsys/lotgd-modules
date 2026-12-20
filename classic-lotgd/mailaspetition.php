<?php
function mailaspetition_getmoduleinfo(){
	$info = array(
		"name" => "Mail as petiton",
		"version" => "1.1",
		"author" => "`2R`@o`ghe`2n `Qvon `2Fa`@lk`genbr`@uch`0",
		"category" => "Mail",
		"override_forced_nav"=>true,
		"settings"=>array(
			"Main settings, title",
			"removeaftersend"=>"Remove the redirected mail from the postbox,bool|0"
		)
	);
	return $info;
}

function mailaspetition_install(){
	module_addhook_priority("mailfunctions", INT_MAX);
	return true;
}

function mailaspetition_uninstall(){
	return true;
}

function mailaspetition_dohook($hookname, $args){
	global $session;
	$mail = db_prefix('mail');
	$acctid = $session['user']['acctid'];
	$sql = false;
	$id = (int)httpget("id");
	switch($hookname) {
		case "mailfunctions":
			if(!defined("OVERRIDE_FORCED_NAV")) define("OVERRIDE_FORCED_NAV",true);
			$op=httpget('op');
			if ($session['user']['superuser']>0 && $op=='read') {
				$peti = translate_inline("As Petition");
				array_push($args,array("mail.php?opmailaspet=peti&id=$id",$peti));
			}
			switch(httpget('opmailaspet')) {
				case 'peti':
					$mail = db_prefix('mail');
					$accounts = db_prefix('accounts');
					$sql = "SELECT $mail.*, $accounts.name, $accounts.emailaddress FROM $mail LEFT JOIN $accounts ON $accounts.acctid=$mail.msgfrom WHERE msgto='{$session['user']['acctid']}' AND messageid='$id'";
					$result=db_query($sql);
					$row=db_fetch_assoc($result);
					if (isset($row['body'])) {
//						$row['body']=;
						if ($row['msgfrom']==0) {
							$body="[charname] = ´^System\r\n[description] = " . addslashes($row['body']);
						} else {
							$body="[charname] = " . $row['name'] . "\r\n[email] = " . $row['emailaddress'] . "\r\n[description] = " . addslashes($row['body']);
						}
						$from=$row['msgfrom'];
						$sent=$row['sent'];
						$sql="INSERT INTO " . db_prefix("petitions") . " (author, date, status, body) VALUES($from,'$sent',0,'$body')";
						db_query($sql);
						$rval=db_affected_rows();
						if ($rval===1) {
							require_once('lib/systemmail.php');
							$body=translate_inline("`7Your message to %s `7has been redirected as a petition.");
							systemmail($from,"Support",sprintf($body,$session['user']['name']));
							if (get_module_setting("removeaftersend")==true) {
								$sql="DELETE FROM " . db_prefix("mail") . " WHERE messageid=\"" . $id . "\"";
								db_query($sql);
							}
							invalidatedatacache("mail-$acctid");
							invalidatedatacache("petitioncounts");
						}
					}
					$sql="";
					break;
			}
			break;
	}
	return $args;
}

function mailaspetition_run() {
}