<?php
	switch($hookname){
		case "footer-bank":
		if (get_module_setting('exchange')==1){
			addnav("The Exchange");
			addnav("Currency Exchange","runmodule.php?module=altcurrency&mode=exchange");
		}
		break;
		case "charstats":
		if(get_module_pref("user_showinstats")==1) {
			$title = translate_inline("Personal Info");		
			$sql = "SELECT name FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				setcharstat($title,$row['name'],get_module_pref($row['name'])+0);
			}
		}
		break;
		case "superuser":
		if (get_module_pref('moderate') == 1){
			addnav("Editors");
			addnav("Currency Editor","runmodule.php?module=altcurrency&mode=editor&op=view");
		}
		break;
		case "battle-victory":
		if ($badguy['type']=='pvp'){
			$sql = "SELECT name,id,goldval FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				if ($row['goldval'] > 0){
					$wincurrency = get_module_pref($row['name'],'altcurrency',$badguy['acctid']);
					set_module_pref($row['name'],get_module_pref($row['name']) + $wincurrency);
					set_module_pref($row['name'],0,'altcurrency',$badguy['acctid']);
					if ($wincurrency > 0) output("`n`&`bYou examine the spoils of battle and find `6%s `&%s!`b`n`n",$wincurrency,$row['name']);
				}
			}
		} else {
			if ($badguy['type'] <> 'train' && $session['user']['alive'] == 1){
				$sql = "SELECT name,findmax,battlepercent FROM ".db_prefix("altcurrency")." WHERE battle=1 ORDER BY RAND(".e_rand().") LIMIT 1";
				$result = db_query($sql);
				$row = db_fetch_assoc($result);
				$quantity = e_rand(1,$row['findmax']);
				$currency = $row['name'];
				if (e_rand(0,99) < $row['battlepercent']){	
					output("`n`&`bYou examine the spoils of battle and find `6%s `&%s!`b`n`n",$quantity,$currency);
					set_module_pref($currency,get_module_pref($currency) + $quantity);
				}
			}
		}
		break;
		case "battle-defeat":
		if ($badguy['type']=='pvp'){
			$sql = "SELECT name,id,goldval FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				if ($row['goldval'] > 0){
					$wincurrency = get_module_pref($row['name'],'altcurrency',$badguy['acctid']);
					set_module_pref($row['name'],get_module_pref($row['name'],'altcurrency',$badguy['acctid']) + $wincurrency,'altcurrency',$badguy['acctid']);
					set_module_pref($row['name'],0,'altcurrency');
					if ($wincurrency > 0) output("`#You loose `6%s`# %s!`n",$wincurrency,$row['name']);
				}
			}
	 	} else{
			if ($badguy['type'] <> 'train'){
				$sql = "SELECT name,id,goldval FROM ".db_prefix("altcurrency");
				$result = db_query($sql);
				for ($i=0;$i<db_num_rows($result);$i++){
					$row = db_fetch_assoc($result);
					if ($row['goldval'] > 0){
						set_module_pref($row['name'],0);
						output("``3All %s on hand was lost!",$row['name']);
					}
				}
			}
		}
		break;
		case "dragonkill":
		$sql = "SELECT name,id,goldval FROM ".db_prefix("altcurrency");
		$result = db_query($sql);
		for ($i=0;$i<db_num_rows($result);$i++){
			$row = db_fetch_assoc($result);
			if ($row['goldval'] > 0){
				set_module_pref($row['name'],0);
			}
		}
		break;
		case "footer-hof":
		addnav("Alternate Currencies");
		$sql = db_query("SELECT name FROM ".db_prefix("altcurrency")." WHERE goldval='0'");
		while($val = db_fetch_assoc($sql)) {
			addnav($val['name'], "runmodule.php?module=altcurrency&mode=hof&op=".$val['name']);
		}
		break;
	}
?>