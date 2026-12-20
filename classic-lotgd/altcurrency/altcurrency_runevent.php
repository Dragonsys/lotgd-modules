<?php
	if (e_rand(1,100) < get_module_setting("forestchance")){
		$sql = "SELECT name,findmax FROM ".db_prefix("altcurrency")." ORDER BY RAND(".e_rand().") LIMIT 1";
		$result = db_query($sql);
		$row = db_fetch_assoc($result);
		$quantity = e_rand(1,$row['findmax']);
		$currency = $row['name'];
		if ($type == "forest"){
			$placemess = translate_inline("wandering the forest");
		}else{
			$placemess = translate_inline("travelling");
		}	
		output("`# Lucky Day!`n`nWhile %s You find %s %s!`n",$placemess,$quantity,$currency);
		set_module_pref($currency,get_module_pref($currency) + $quantity);
	} else {
		if(e_rand(1,100) < get_module_setting("banditchance")) {
			output("`b`c`$Surprise!`0`c`b");
			output("`n`n`2Before you know what hit you, you find yourself lying on the ground, pinned by a very large masked bandit. ");
			output("While the big guy holds you down his buddies rifle through your stuff.`n");
			$sql = "SELECT name FROM ".db_prefix("altcurrency");
			$result = db_query($sql);
			for ($i=0;$i<db_num_rows($result);$i++){
				$row = db_fetch_assoc($result);
				$banditperc = get_module_setting("banditprec") / 100;
				$altloot = round(get_module_pref($row['name'],'altcurrency') * $banditperc);
				if ($altloot > 0) output("The Masked Bandits take %s %s.`n",$altloot,$row['name']);
				set_module_pref($row['name'],(get_module_pref($row['name'],'altcurrency') - $altloot),'altcurrency');
			}
		}
		output("`2The bandits leave as quickly as they appeared!`n");
	}
?>