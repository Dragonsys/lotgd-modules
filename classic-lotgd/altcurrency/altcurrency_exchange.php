<?php
	page_header("Currency Exchange");
	$from = "runmodule.php?module=altcurrency&mode=exchange&";
	$curr = httpget('curr');
	if ($op <> ""){
		$sql = "SELECT name,id,goldval,gemval FROM ".db_prefix("altcurrency")." WHERE id = ".$curr." LIMIT 1";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
	}
	if ($op == ""){
		output("`7`c`bWelcome to the Currency exchange.`b`c`n`0");
		output("`&`bNote:`b `%Any Currency that exchanges for `^gold `%is lost after a `2Dragon kill.`n`n`0");
		$sql = "SELECT name,id,goldval,gemval,exchange,allowbuy FROM ".db_prefix("altcurrency");
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			if ($row['exchange'] == 1) {
				output("`&`b%s`b `^: currently exchanging for ",$row['name']);
				if ($row['goldval'] > 0) output("%s `&gold ",$row['goldval']);
				if ($row['goldval'] > 0 && $row['gemval'] > 0) output("`^&");
				if ($row['gemval'] > 0) output ("`%%s gems",$row['gemval']);
				output("`n`0");
				addnav("The Exchange");
				addnav($row['name']);
				addnav("Sell", $from."op=sell&curr=".$row['id']);
				if($row['allowbuy'] == 1) {
					addnav("Buy", $from."op=buy&curr=".$row['id']);
				}
			}else{
				output("`4The Bank is not Exchanging %s.`n`0",$row['name']);
			}
		}
	} elseif ($op == "buy"){
		output("`%How many %ss would you like to buy?`n",$row['name']); 
	    rawoutput("<form action='".$from."op=buy2&curr=".$row['id']."' method='POST'><input name='howmany' id='howmany'><input type='submit' class='button' value='buy'></form>");
	    rawoutput("<script language='JavaScript'>document.getElementById('howmany').focus();</script>");
	    addnav("", $from."op=buy2&curr=".$row['id']);
	    addnav("Cancel Transaction","runmodule.php?module=altcurrency&mode=exchange");
	}elseif ($op == "sell"){
		output("`%How many %ss would you like to sell?`n",$row['name']); 
		rawoutput("<form action='".$from."op=sell2&curr=".$row['id']."' method='POST'><input name='howmany' id='howmany'><input type='submit' class='button' value='sell'></form>");
	    rawoutput("<script language='JavaScript'>document.getElementById('howmany').focus();</script>");
	    addnav("", $from."op=sell2&curr=".$row['id']);
	    addnav("Cancel Transaction","runmodule.php?module=altcurrency&mode=exchange");
	}elseif ($op == "buy2"){
		$howmany = httppost('howmany');
		if ($howmany < 0){
			output("`4`b`cWhat are you trying to do CHEAT?`b`c`0");
		} else {
			if ($session['user']['gems'] < $howmany * $row['gemval'] || $session['user']['gold'] < $howmany * $row['goldval']){
				output("`4You can't afford that many!`n`0");
				addnav("Continue","runmodule.php?module=altcurrency&mode=exchange");
			} else {
				$session['user']['gold'] -= $howmany * $row['goldval'];
				$session['user']['gems'] -= $howmany * $row['gemval'];
				altcurrency_adjustup($row['name'],$howmany);
				output("The Banker takes your ");
				if ($howmany * $row['goldval'] > 0) output("%s gold ",$howmany * $row['goldval']);
				if ($howmany * $row['goldval'] > 0 && $howmany * $row['gemval'] > 0) output("&");
				if ($howmany * $row['gemval'] > 0) output ("%s gems ",$howmany * $row['gemval']);
				output(" and hands you %s %s.`n",$howmany,$row['name']);
				addnav("Continue","runmodule.php?module=altcurrency&mode=exchange");
			}
		}
	} elseif ($op == "sell2") {
		$howmany = httppost('howmany');
		if ($howmany < 0){
			output("`4`b`cWhat are you trying to do CHEAT?`b`c`0");
		} else {
			if ($howmany > get_module_pref($row['name'])){
				output("`4You don't have that many!`n`0");
				addnav("Continue","runmodule.php?module=altcurrency&mode=exchange");
			} else {
				$session['user']['gold'] += $howmany * $row['goldval'];
				$session['user']['gems'] += $howmany * $row['gemval'];
				altcurrency_adjustdown($row['name'],$howmany);
				output("The Banker takes your %s %s and hands you ",$howmany,$row['name']);
				if ($howmany * $row['goldval'] > 0) output("%s gold ",$howmany * $row['goldval']);
				if ($howmany * $row['goldval'] > 0 && $howmany * $row['gemval'] > 0) output("&");
				if ($howmany * $row['gemval'] > 0) output ("%s gems",$howmany * $row['gemval']);
				output(".`n");
				addnav("Continue","runmodule.php?module=altcurrency&mode=exchange");
			}
		}
	} else {
		//should not be here redirect to exchange
		redirect("runmodule.php?module=altcurrency&mode=exchange");
	}
	addnav("Other");
	addnav("Back to the Lobby","bank.php");
	villagenav();
?>