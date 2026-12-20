<?php
	output("`2Un-Installing Dragon Stable Module.`n");
	for ($i=1;$i<=9;$i++) {
		$id1=get_module_setting($i."id1");
		$id2=get_module_setting($i."id2");
		$id3=get_module_setting($i."id3");
		$id4=get_module_setting($i."id4");
		$id5=get_module_setting($i."id5");
		$id6=get_module_setting($i."id6");
		$id7=get_module_setting($i."id7");
		$id8=get_module_setting($i."id8");
		$id9=get_module_setting($i."id9");
		$sql1 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id1";
		db_query($sql1);
		$sql2 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id2";
		db_query($sql2);
		$sql3 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id3";
		db_query($sql3);
		$sql4 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id4";
		db_query($sql4);
		$sql5 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id5";
		db_query($sql5);
		$sql6 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id6";
		db_query($sql6);
		$sql7 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id7";
		db_query($sql7);
		$sql8 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id8";
		db_query($sql8);
		$sql9 = "DELETE FROM ".db_prefix("mounts")." where mountid=$id9";
		db_query($sql9);
	}

?>