<?php
	//from Lonny Luberts' Garland's Stable
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'Red Dragon Egg'";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing Red Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Red Dragon Egg',' Red Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:14\"Red Dragon Egg\";s:8:\"roundmsg\";s:42:\"Your Red Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:29:\"Your Red Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your Red Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your Red Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your Red Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Red Dragon Egg Mount!`n");
		}else{
			output("`4 Red Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling Red Dragon','Hatchling Red Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Hatchling Red Dragon\";s:8:\"roundmsg\";s:45:\"Your Hatchling Red Dragon bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Hatchling Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling Red Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling Red Dragon Mount!`n");
		}else{
			output("`4Hatchling Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby Red Dragon','Baby Red Dragon','Dragons','a:7:{s:4:\"name\";s:15:\"Baby Red Dragon\";s:8:\"roundmsg\";s:57:\"Your Baby Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:30:\"Your Baby Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby Red Dragon Mount!`n");
		}else{
			output("`4Baby Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young Red Dragon','Young Red Dragon','Dragons','a:7:{s:4:\"name\";s:16:\"Young Red Dragon\";s:8:\"roundmsg\";s:58:\"Your Young Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:31:\"Your Young Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young Red Dragon Mount!`n");
		}else{
			output("`4Young Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile Red Dragon','Juvenile Red Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Juvenile Red Dragon\";s:8:\"roundmsg\";s:61:\"Your Juvenile Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Juvenile Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile Red Dragon Mount!`n");
		}else{
			output("`4Juvenile Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent Red Dragon','Adolescent Red Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Adolescent Red Dragon\";s:8:\"roundmsg\";s:63:\"Your Adolescent Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Adolescent Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent Red Dragon Mount!`n");
		}else{
			output("`4Adolescent Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult Red Dragon','Adult Red Dragon','Dragons','a:7:{s:4:\"name\";s:16:\"Adult Red Dragon\";s:8:\"roundmsg\";s:58:\"Your Adult Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:31:\"Your Adult Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult Red Dragon Mount!`n");
		}else{
			output("`4Adult Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature Red Dragon','Mature Red Dragon','Dragons','a:7:{s:4:\"name\";s:17:\"Mature Red Dragon\";s:8:\"roundmsg\";s:59:\"Your Mature Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:32:\"Your Mature Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature Red Dragon Mount!`n");
		}else{
			output("`4Mature Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal Red Dragon','Immortal Red Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Immortal Red Dragon\";s:8:\"roundmsg\";s:61:\"Your Immortal Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Immortal Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal Red Dragon Mount!`n");
		}else{
			output("`4Immortal Red Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial Red Dragon','Celestial Red Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Celestial Red Dragon\";s:8:\"roundmsg\";s:62:\"Your Celestial Red Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Celestial Red Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial Red Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial Red Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial Red Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial Red Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial Red Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial Red Dragon Mount!`n");
		}else{
			output("`4Celestial Red Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Red Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id1",$row['mountid']);
			output("`2Set ID for Red Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Red Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id1",$row['mountid']);
			output("`2Set ID for Hatchling Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id1",$row['mountid']);
			output("`2Set ID for Baby Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id1",$row['mountid']);
			output("`2Set ID for Young Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id1",$row['mountid']);
			output("`2Set ID for Juvenile Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id1",$row['mountid']);
			output("`2Set ID for Adolescent Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id1",$row['mountid']);
			output("`2Set ID for Adult Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id1",$row['mountid']);
			output("`2Set ID for Mature Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id1",$row['mountid']);
			output("`2Set ID for Immortal Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal Red Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial Red Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id1",$row['mountid']);
			output("`2Set ID for Celestial Red Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial Red Dragon!`n");
		}
	}
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'Blue Dragon Egg'";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing Blue Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Blue Dragon Egg',' Blue Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:15\"Blue Dragon Egg\";s:8:\"roundmsg\";s:43:\"Your Blue Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:30:\"Your Blue Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your Blue Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your Blue Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your Blue Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Blue Dragon Egg Mount!`n");
		}else{
			output("`4 Blue Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling Blue Dragon','Hatchling Blue Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Hatchling Blue Dragon\";s:8:\"roundmsg\";s:46:\"Your Hatchling Blue Dragon bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Hatchling Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling Blue Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling Blue Dragon Mount!`n");
		}else{
			output("`4Hatchling Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby Blue Dragon','Baby Blue Dragon','Dragons','a:7:{s:4:\"name\";s:16:\"Baby Blue Dragon\";s:8:\"roundmsg\";s:58:\"Your Baby Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:31:\"Your Baby Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby Blue Dragon Mount!`n");
		}else{
			output("`4Baby Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young Blue Dragon','Young Blue Dragon','Dragons','a:7:{s:4:\"name\";s:17:\"Young Blue Dragon\";s:8:\"roundmsg\";s:59:\"Your Young Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:32:\"Your Young Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young Blue Dragon Mount!`n");
		}else{
			output("`4Young Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile Blue Dragon','Juvenile Blue Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Juvenile Blue Dragon\";s:8:\"roundmsg\";s:62:\"Your Juvenile Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Juvenile Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile Blue Dragon Mount!`n");
		}else{
			output("`4Juvenile Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent Blue Dragon','Adolescent Blue Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Adolescent Blue Dragon\";s:8:\"roundmsg\";s:64:\"Your Adolescent Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Adolescent Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent Blue Dragon Mount!`n");
		}else{
			output("`4Adolescent Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult Blue Dragon','Adult Blue Dragon','Dragons','a:7:{s:4:\"name\";s:17:\"Adult Blue Dragon\";s:8:\"roundmsg\";s:59:\"Your Adult Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:32:\"Your Adult Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult Blue Dragon Mount!`n");
		}else{
			output("`4Adult Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature Blue Dragon','Mature Blue Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Mature Blue Dragon\";s:8:\"roundmsg\";s:60:\"Your Mature Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Mature Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature Blue Dragon Mount!`n");
		}else{
			output("`4Mature Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal Blue Dragon','Immortal Blue Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Immortal Blue Dragon\";s:8:\"roundmsg\";s:62:\"Your Immortal Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Immortal Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal Blue Dragon Mount!`n");
		}else{
			output("`4Immortal Blue Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial Blue Dragon','Celestial Blue Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Celestial Blue Dragon\";s:8:\"roundmsg\";s:63:\"Your Celestial Blue Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Celestial Blue Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial Blue Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial Blue Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial Blue Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial Blue Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial Blue Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial Blue Dragon Mount!`n");
		}else{
			output("`4Celestial Blue Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Blue Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id2",$row['mountid']);
			output("`2Set ID for Blue Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Blue Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id2",$row['mountid']);
			output("`2Set ID for Hatchling Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id2",$row['mountid']);
			output("`2Set ID for Baby Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id2",$row['mountid']);
			output("`2Set ID for Young Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id2",$row['mountid']);
			output("`2Set ID for Juvenile Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id2",$row['mountid']);
			output("`2Set ID for Adolescent Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id2",$row['mountid']);
			output("`2Set ID for Adult Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id2",$row['mountid']);
			output("`2Set ID for Mature Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id2",$row['mountid']);
			output("`2Set ID for Immortal Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal Blue Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial Blue Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id2",$row['mountid']);
			output("`2Set ID for Celestial Blue Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial Blue Dragon!`n");
		}
	}
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'Black Dragon Egg ";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing Black Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Black Dragon Egg',' Black Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:16\"Black Dragon Egg\";s:8:\"roundmsg\";s:44:\"Your Black Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:31:\"Your Black Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your Black Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your Black Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your Black Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Black Dragon Egg Mount!`n");
		}else{
			output("`4 Black Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling Black Dragon','Hatchling Black Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Hatchling Black Dragon\";s:8:\"roundmsg\";s:47:\"Your Hatchling Black Dragon bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Hatchling Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling Black Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling Black Dragon Mount!`n");
		}else{
			output("`4Hatchling Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby Black Dragon','Baby Black Dragon','Dragons','a:7:{s:4:\"name\";s:17:\"Baby Black Dragon\";s:8:\"roundmsg\";s:59:\"Your Baby Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:32:\"Your Baby Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby Black Dragon Mount!`n");
		}else{
			output("`4Baby Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young Black Dragon','Young Black Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Young Black Dragon\";s:8:\"roundmsg\";s:60:\"Your Young Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Young Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young Black Dragon Mount!`n");
		}else{
			output("`4Young Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile Black Dragon','Juvenile Black Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Juvenile Black Dragon\";s:8:\"roundmsg\";s:63:\"Your Juvenile Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Juvenile Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile Black Dragon Mount!`n");
		}else{
			output("`4Juvenile Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent Black Dragon','Adolescent Black Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Adolescent Black Dragon\";s:8:\"roundmsg\";s:65:\"Your Adolescent Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Adolescent Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent Black Dragon Mount!`n");
		}else{
			output("`4Adolescent Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult Black Dragon','Adult Black Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Adult Black Dragon\";s:8:\"roundmsg\";s:60:\"Your Adult Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Adult Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult Black Dragon Mount!`n");
		}else{
			output("`4Adult Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature Black Dragon','Mature Black Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Mature Black Dragon\";s:8:\"roundmsg\";s:61:\"Your Mature Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Mature Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature Black Dragon Mount!`n");
		}else{
			output("`4Mature Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal Black Dragon','Immortal Black Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Immortal Black Dragon\";s:8:\"roundmsg\";s:63:\"Your Immortal Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Immortal Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal Black Dragon Mount!`n");
		}else{
			output("`4Immortal Black Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial Black Dragon','Celestial Black Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Celestial Black Dragon\";s:8:\"roundmsg\";s:64:\"Your Celestial Black Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Celestial Black Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial Black Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial Black Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial Black Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial Black Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial Black Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial Black Dragon Mount!`n");
		}else{
			output("`4Celestial Black Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Black Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id3",$row['mountid']);
			output("`2Set ID for Black Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Black Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id3",$row['mountid']);
			output("`2Set ID for Hatchling Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id3",$row['mountid']);
			output("`2Set ID for Baby Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id3",$row['mountid']);
			output("`2Set ID for Young Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id3",$row['mountid']);
			output("`2Set ID for Juvenile Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id3",$row['mountid']);
			output("`2Set ID for Adolescent Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id3",$row['mountid']);
			output("`2Set ID for Adult Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id3",$row['mountid']);
			output("`2Set ID for Mature Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id3",$row['mountid']);
			output("`2Set ID for Immortal Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal Black Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial Black Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id3",$row['mountid']);
			output("`2Set ID for Celestial Black Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial Black Dragon!`n");
		}
	}
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'White Dragon Egg ";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing White Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('White Dragon Egg',' White Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:16\"White Dragon Egg\";s:8:\"roundmsg\";s:44:\"Your White Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:31:\"Your White Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your White Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your White Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your White Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed White Dragon Egg Mount!`n");
		}else{
			output("`4 White Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling White Dragon','Hatchling White Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Hatchling White Dragon\";s:8:\"roundmsg\";s:47:\"Your Hatchling White Dragon bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Hatchling White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling White Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling White Dragon Mount!`n");
		}else{
			output("`4Hatchling White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby White Dragon','Baby White Dragon','Dragons','a:7:{s:4:\"name\";s:17:\"Baby White Dragon\";s:8:\"roundmsg\";s:59:\"Your Baby White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:32:\"Your Baby White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby White Dragon Mount!`n");
		}else{
			output("`4Baby White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young White Dragon','Young White Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Young White Dragon\";s:8:\"roundmsg\";s:60:\"Your Young White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Young White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young White Dragon Mount!`n");
		}else{
			output("`4Young White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile White Dragon','Juvenile White Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Juvenile White Dragon\";s:8:\"roundmsg\";s:63:\"Your Juvenile White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Juvenile White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile White Dragon Mount!`n");
		}else{
			output("`4Juvenile White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent White Dragon','Adolescent White Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Adolescent White Dragon\";s:8:\"roundmsg\";s:65:\"Your Adolescent White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Adolescent White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent White Dragon Mount!`n");
		}else{
			output("`4Adolescent White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult White Dragon','Adult White Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Adult White Dragon\";s:8:\"roundmsg\";s:60:\"Your Adult White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Adult White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult White Dragon Mount!`n");
		}else{
			output("`4Adult White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature White Dragon','Mature White Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Mature White Dragon\";s:8:\"roundmsg\";s:61:\"Your Mature White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Mature White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature White Dragon Mount!`n");
		}else{
			output("`4Mature White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal White Dragon','Immortal White Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Immortal White Dragon\";s:8:\"roundmsg\";s:63:\"Your Immortal White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Immortal White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal White Dragon Mount!`n");
		}else{
			output("`4Immortal White Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial White Dragon','Celestial White Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Celestial White Dragon\";s:8:\"roundmsg\";s:64:\"Your Celestial White Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Celestial White Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial White Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial White Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial White Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial White Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial White Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial White Dragon Mount!`n");
		}else{
			output("`4Celestial White Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'White Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id5",$row['mountid']);
			output("`2Set ID for White Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for White Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id5",$row['mountid']);
			output("`2Set ID for Hatchling White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id5",$row['mountid']);
			output("`2Set ID for Baby White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id5",$row['mountid']);
			output("`2Set ID for Young White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id5",$row['mountid']);
			output("`2Set ID for Juvenile White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id5",$row['mountid']);
			output("`2Set ID for Adolescent White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id5",$row['mountid']);
			output("`2Set ID for Adult White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id5",$row['mountid']);
			output("`2Set ID for Mature White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id5",$row['mountid']);
			output("`2Set ID for Immortal White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal White Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial White Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id5",$row['mountid']);
			output("`2Set ID for Celestial White Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial White Dragon!`n");
		}
	}
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'Purple Dragon Egg ";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing Purple Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Purple Dragon Egg',' Purple Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:17\"Purple Dragon Egg\";s:8:\"roundmsg\";s:45:\"Your Purple Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:32:\"Your Purple Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your Purple Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your Purple Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your Purple Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Purple Dragon Egg Mount!`n");
		}else{
			output("`4 Purple Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling Purple Dragon','Hatchling Purple Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Hatchling Purple Dragon\";s:8:\"roundmsg\";s:48:\"Your Hatchling Purple Dragon bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Hatchling Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling Purple Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling Purple Dragon Mount!`n");
		}else{
			output("`4Hatchling Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby Purple Dragon','Baby Purple Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Baby Purple Dragon\";s:8:\"roundmsg\";s:60:\"Your Baby Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Baby Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby Purple Dragon Mount!`n");
		}else{
			output("`4Baby Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young Purple Dragon','Young Purple Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Young Purple Dragon\";s:8:\"roundmsg\";s:61:\"Your Young Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Young Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young Purple Dragon Mount!`n");
		}else{
			output("`4Young Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile Purple Dragon','Juvenile Purple Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Juvenile Purple Dragon\";s:8:\"roundmsg\";s:64:\"Your Juvenile Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Juvenile Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile Purple Dragon Mount!`n");
		}else{
			output("`4Juvenile Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent Purple Dragon','Adolescent Purple Dragon','Dragons','a:7:{s:4:\"name\";s:24:\"Adolescent Purple Dragon\";s:8:\"roundmsg\";s:66:\"Your Adolescent Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:39:\"Your Adolescent Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent Purple Dragon Mount!`n");
		}else{
			output("`4Adolescent Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult Purple Dragon','Adult Purple Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Adult Purple Dragon\";s:8:\"roundmsg\";s:61:\"Your Adult Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Adult Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult Purple Dragon Mount!`n");
		}else{
			output("`4Adult Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature Purple Dragon','Mature Purple Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Mature Purple Dragon\";s:8:\"roundmsg\";s:62:\"Your Mature Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Mature Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature Purple Dragon Mount!`n");
		}else{
			output("`4Mature Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal Purple Dragon','Immortal Purple Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Immortal Purple Dragon\";s:8:\"roundmsg\";s:64:\"Your Immortal Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Immortal Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal Purple Dragon Mount!`n");
		}else{
			output("`4Immortal Purple Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial Purple Dragon','Celestial Purple Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Celestial Purple Dragon\";s:8:\"roundmsg\";s:65:\"Your Celestial Purple Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Celestial Purple Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial Purple Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial Purple Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial Purple Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial Purple Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial Purple Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial Purple Dragon Mount!`n");
		}else{
			output("`4Celestial Purple Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Purple Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id6",$row['mountid']);
			output("`2Set ID for Purple Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Purple Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id6",$row['mountid']);
			output("`2Set ID for Hatchling Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id6",$row['mountid']);
			output("`2Set ID for Baby Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id6",$row['mountid']);
			output("`2Set ID for Young Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id6",$row['mountid']);
			output("`2Set ID for Juvenile Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id6",$row['mountid']);
			output("`2Set ID for Adolescent Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id6",$row['mountid']);
			output("`2Set ID for Adult Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id6",$row['mountid']);
			output("`2Set ID for Mature Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id6",$row['mountid']);
			output("`2Set ID for Immortal Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal Purple Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial Purple Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id6",$row['mountid']);
			output("`2Set ID for Celestial Purple Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial Purple Dragon!`n");
		}
	}
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'Pink Dragon Egg'";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing Pink Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Pink Dragon Egg',' Pink Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:15\"Pink Dragon Egg\";s:8:\"roundmsg\";s:43:\"Your Pink Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:30:\"Your Pink Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your Pink Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your Pink Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your Pink Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Pink Dragon Egg Mount!`n");
		}else{
			output("`4 Pink Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling Pink Dragon','Hatchling Pink Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Hatchling Pink Dragon\";s:8:\"roundmsg\";s:46:\"Your Hatchling Pink Dragon bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Hatchling Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling Pink Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling Pink Dragon Mount!`n");
		}else{
			output("`4Hatchling Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby Pink Dragon','Baby Pink Dragon','Dragons','a:7:{s:4:\"name\";s:16:\"Baby Pink Dragon\";s:8:\"roundmsg\";s:58:\"Your Baby Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:31:\"Your Baby Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby Pink Dragon Mount!`n");
		}else{
			output("`4Baby Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young Pink Dragon','Young Pink Dragon','Dragons','a:7:{s:4:\"name\";s:17:\"Young Pink Dragon\";s:8:\"roundmsg\";s:59:\"Your Young Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:32:\"Your Young Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young Pink Dragon Mount!`n");
		}else{
			output("`4Young Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile Pink Dragon','Juvenile Pink Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Juvenile Pink Dragon\";s:8:\"roundmsg\";s:62:\"Your Juvenile Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Juvenile Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile Pink Dragon Mount!`n");
		}else{
			output("`4Juvenile Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent Pink Dragon','Adolescent Pink Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Adolescent Pink Dragon\";s:8:\"roundmsg\";s:64:\"Your Adolescent Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Adolescent Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent Pink Dragon Mount!`n");
		}else{
			output("`4Adolescent Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult Pink Dragon','Adult Pink Dragon','Dragons','a:7:{s:4:\"name\";s:17:\"Adult Pink Dragon\";s:8:\"roundmsg\";s:59:\"Your Adult Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:32:\"Your Adult Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult Pink Dragon Mount!`n");
		}else{
			output("`4Adult Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature Pink Dragon','Mature Pink Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Mature Pink Dragon\";s:8:\"roundmsg\";s:60:\"Your Mature Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Mature Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature Pink Dragon Mount!`n");
		}else{
			output("`4Mature Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal Pink Dragon','Immortal Pink Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Immortal Pink Dragon\";s:8:\"roundmsg\";s:62:\"Your Immortal Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Immortal Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal Pink Dragon Mount!`n");
		}else{
			output("`4Immortal Pink Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial Pink Dragon','Celestial Pink Dragon','Dragons','a:7:{s:4:\"name\";s:21:\"Celestial Pink Dragon\";s:8:\"roundmsg\";s:63:\"Your Celestial Pink Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:36:\"Your Celestial Pink Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial Pink Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial Pink Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial Pink Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial Pink Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial Pink Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial Pink Dragon Mount!`n");
		}else{
			output("`4Celestial Pink Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Pink Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id7",$row['mountid']);
			output("`2Set ID for Pink Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Pink Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id7",$row['mountid']);
			output("`2Set ID for Hatchling Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id7",$row['mountid']);
			output("`2Set ID for Baby Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id7",$row['mountid']);
			output("`2Set ID for Young Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id7",$row['mountid']);
			output("`2Set ID for Juvenile Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id7",$row['mountid']);
			output("`2Set ID for Adolescent Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id7",$row['mountid']);
			output("`2Set ID for Adult Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id7",$row['mountid']);
			output("`2Set ID for Mature Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id7",$row['mountid']);
			output("`2Set ID for Immortal Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal Pink Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial Pink Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id7",$row['mountid']);
			output("`2Set ID for Celestial Pink Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial Pink Dragon!`n");
		}
	}
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'Orange Dragon Egg ";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing Orange Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Orange Dragon Egg',' Orange Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:17\"Orange Dragon Egg\";s:8:\"roundmsg\";s:45:\"Your Orange Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:32:\"Your Orange Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your Orange Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your Orange Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your Orange Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Orange Dragon Egg Mount!`n");
		}else{
			output("`4 Orange Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling Orange Dragon','Hatchling Orange Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Hatchling Orange Dragon\";s:8:\"roundmsg\";s:48:\"Your Hatchling Orange Dragon bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Hatchling Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling Orange Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling Orange Dragon Mount!`n");
		}else{
			output("`4Hatchling Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby Orange Dragon','Baby Orange Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Baby Orange Dragon\";s:8:\"roundmsg\";s:60:\"Your Baby Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Baby Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby Orange Dragon Mount!`n");
		}else{
			output("`4Baby Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young Orange Dragon','Young Orange Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Young Orange Dragon\";s:8:\"roundmsg\";s:61:\"Your Young Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Young Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young Orange Dragon Mount!`n");
		}else{
			output("`4Young Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile Orange Dragon','Juvenile Orange Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Juvenile Orange Dragon\";s:8:\"roundmsg\";s:64:\"Your Juvenile Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Juvenile Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile Orange Dragon Mount!`n");
		}else{
			output("`4Juvenile Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent Orange Dragon','Adolescent Orange Dragon','Dragons','a:7:{s:4:\"name\";s:24:\"Adolescent Orange Dragon\";s:8:\"roundmsg\";s:66:\"Your Adolescent Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:39:\"Your Adolescent Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent Orange Dragon Mount!`n");
		}else{
			output("`4Adolescent Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult Orange Dragon','Adult Orange Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Adult Orange Dragon\";s:8:\"roundmsg\";s:61:\"Your Adult Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Adult Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult Orange Dragon Mount!`n");
		}else{
			output("`4Adult Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature Orange Dragon','Mature Orange Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Mature Orange Dragon\";s:8:\"roundmsg\";s:62:\"Your Mature Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Mature Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature Orange Dragon Mount!`n");
		}else{
			output("`4Mature Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal Orange Dragon','Immortal Orange Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Immortal Orange Dragon\";s:8:\"roundmsg\";s:64:\"Your Immortal Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Immortal Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal Orange Dragon Mount!`n");
		}else{
			output("`4Immortal Orange Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial Orange Dragon','Celestial Orange Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Celestial Orange Dragon\";s:8:\"roundmsg\";s:65:\"Your Celestial Orange Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Celestial Orange Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial Orange Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial Orange Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial Orange Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial Orange Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial Orange Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial Orange Dragon Mount!`n");
		}else{
			output("`4Celestial Orange Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Orange Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id8",$row['mountid']);
			output("`2Set ID for Orange Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Orange Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id8",$row['mountid']);
			output("`2Set ID for Hatchling Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id8",$row['mountid']);
			output("`2Set ID for Baby Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id8",$row['mountid']);
			output("`2Set ID for Young Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id8",$row['mountid']);
			output("`2Set ID for Juvenile Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id8",$row['mountid']);
			output("`2Set ID for Adolescent Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id8",$row['mountid']);
			output("`2Set ID for Adult Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id8",$row['mountid']);
			output("`2Set ID for Mature Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id8",$row['mountid']);
			output("`2Set ID for Immortal Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal Orange Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial Orange Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id8",$row['mountid']);
			output("`2Set ID for Celestial Orange Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial Orange Dragon!`n");
		}
	}
	$sql = "SELECT mountname FROM ".db_prefix("mounts")." where mountname = 'Yellow Dragon Egg ";
	$result = mysql_query($sql);
	if (db_num_rows($result) < 1){
		output("Installing Yellow Dragon Mounts!");
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Yellow Dragon Egg',' Yellow Dragon Egg ','Dragons','a:7:{s:4:\"name\";s:17\"Yellow Dragon Egg\";s:8:\"roundmsg\";s:45:\"Your Yellow Dragon Egg rolls at your Opponent\";s:7:\"wearoff\";s:32:\"Your Yellow Dragon Egg is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your Yellow Dragon Egg to your back and head out for some adventure!','`&Remembering that is has been quite some time since you last warmed your Yellow Dragon Egg, you decide this is a perfect time to relax and hug it close to your body. You doze off enjoying this peaceful serenity.`0','`&You sit down and take out your Yellow Dragon Egg for a moment to give it a warming hug.  As you lean back in the grass to watch the clouds, you hear a soft cooing sound from inside the egg.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Yellow Dragon Egg Mount!`n");
		}else{
			output("`4 Yellow Dragon Egg Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Hatchling Yellow Dragon','Hatchling Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Hatchling Yellow Dragon\";s:8:\"roundmsg\";s:48:\"Your Hatchling Yellow Dragon bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Hatchling Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Hatchling Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Hatchling Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Hatchling Yellow Dragon to graze for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your dragon squawks softly and flies off into the sky.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Hatchling Yellow Dragon Mount!`n");
		}else{
			output("`4Hatchling Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Baby Yellow Dragon','Baby Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:18:\"Baby Yellow Dragon\";s:8:\"roundmsg\";s:60:\"Your Baby Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:33:\"Your Baby Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Baby Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Baby Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Baby Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Baby Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Baby Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Baby Yellow Dragon Mount!`n");
		}else{
			output("`4Baby Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Young Yellow Dragon','Young Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Young Yellow Dragon\";s:8:\"roundmsg\";s:61:\"Your Young Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Young Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Young Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Young Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Young Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Young Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Young Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Young Yellow Dragon Mount!`n");
		}else{
			output("`4Young Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Juvenile Yellow Dragon','Juvenile Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Juvenile Yellow Dragon\";s:8:\"roundmsg\";s:64:\"Your Juvenile Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Juvenile Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Juvenile Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Juvenile Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Juvenile Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Juvenile Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Juvenile Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Juvenile Yellow Dragon Mount!`n");
		}else{
			output("`4Juvenile Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adolescent Yellow Dragon','Adolescent Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:24:\"Adolescent Yellow Dragon\";s:8:\"roundmsg\";s:66:\"Your Adolescent Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:39:\"Your Adolescent Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adolescent Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adolescent Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adolescent Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adolescent Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adolescent Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adolescent Yellow Dragon Mount!`n");
		}else{
			output("`4Adolescent Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Adult Yellow Dragon','Adult Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:19:\"Adult Yellow Dragon\";s:8:\"roundmsg\";s:61:\"Your Adult Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:34:\"Your Adult Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Adult Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Adult Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Adult Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Adult Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Adult Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Adult Yellow Dragon Mount!`n");
		}else{
			output("`4Adult Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Mature Yellow Dragon','Mature Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:20:\"Mature Yellow Dragon\";s:8:\"roundmsg\";s:62:\"Your Mature Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:35:\"Your Mature Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Mature Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Mature Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Mature Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Mature Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Mature Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Mature Yellow Dragon Mount!`n");
		}else{
			output("`4Mature Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Immortal Yellow Dragon','Immortal Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:22:\"Immortal Yellow Dragon\";s:8:\"roundmsg\";s:64:\"Your Immortal Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:37:\"Your Immortal Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Immortal Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Immortal Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Immortal Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Immortal Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Immortal Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Immortal Yellow Dragon Mount!`n");
		}else{
			output("`4Immortal Yellow Dragon Mount install failed!`n");
		}
		$sql = "INSERT INTO ".db_prefix("mounts")."  (mountname,mountdesc,mountcategory,mountbuff,mountcostgems,mountcostgold,mountactive,mountforestfights,newday,recharge,partrecharge) VALUES ('Celestial Yellow Dragon','Celestial Yellow Dragon','Dragons','a:7:{s:4:\"name\";s:23:\"Celestial Yellow Dragon\";s:8:\"roundmsg\";s:65:\"Your Celestial Yellow Dragon flies around and bites your Opponent\";s:7:\"wearoff\";s:38:\"Your Celestial Yellow Dragon is tired.\";s:6:\"rounds\";s:2:\"10\";s:6:\"atkmod\";s:3:\"1.0\";s:6:\"defmod\";s:3:\"1.0\";s:8:\"activate\";s:15:\"offense,defense\";}',5,1000,0,0,'You strap your {weapon} to your Celestial Yellow Dragon, and head out for some adventure!','`&Remembering that is has been quite some time since you last fed your Celestial Yellow Dragon, you decide this is a perfect time to relax and allow it to fly around the field a bit. You doze off enjoying this peaceful serenity.`0','`&You dismount in the field to allow your Celestial Yellow Dragon to hunt for a moment even though it has recently been fully fed.  As you lean back in the grass to watch the clouds, your Celestial Yellow Dragon squawks softly and trots off into the underbrush.  You search for a while before returning to the fields hoping that it\'ll return.  A short time later, your Celestial Yellow Dragon flies back into the clearing holding its head high, looking much more energized and with a very excited grin on its face.`0')";
		db_query($sql) or die(db_error(LINK));
		if (db_affected_rows(LINK)>0){
			output("`2Installed Celestial Yellow Dragon Mount!`n");
		}else{
			output("`4Celestial Yellow Dragon Mount install failed!`n");
		}

		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Yellow Dragon Egg'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("1id9",$row['mountid']);
			output("`2Set ID for Yellow Dragon Egg to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Yellow Dragon Egg!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Hatchling Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("2id9",$row['mountid']);
			output("`2Set ID for Hatchling Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Hatchling Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Baby Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("3id9",$row['mountid']);
			output("`2Set ID for Baby Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Baby Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Young Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("4id9",$row['mountid']);
			output("`2Set ID for Young Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Young Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Juvenile Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("5id9",$row['mountid']);
			output("`2Set ID for Juvenile Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Juvenile Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adolescent Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("6id9",$row['mountid']);
			output("`2Set ID for Adolescent Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adolescent Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Adult Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("7id9",$row['mountid']);
			output("`2Set ID for Adult Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Adult Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Mature Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("8id9",$row['mountid']);
			output("`2Set ID for Mature Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Mature Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Immortal Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("9id9",$row['mountid']);
			output("`2Set ID for Immortal Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Immortal Yellow Dragon!`n");
		}
		$sql = "SELECT mountid FROM ".db_prefix("mounts")." where mountname = 'Celestial Yellow Dragon'";
		$result = db_query($sql) or die(db_error(LINK));
		$row = db_fetch_assoc($result);
		if ($row['mountid'] > 0){
			set_module_setting("10id9",$row['mountid']);
			output("`2Set ID for Celestial Yellow Dragon to ".$row['mountid'].".`n");
		}else{
			output("`4Failed to Set ID for Celestial Yellow Dragon!`n");
		}
	}
?>
