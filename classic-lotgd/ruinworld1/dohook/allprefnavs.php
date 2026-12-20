<?php
	$id=httpget('userid');
	addnav("Forest Specials");
	addnav("Ruin World 1: Advanced Weapons Shop","runmodule.php?module=ruinworld1&op=superuser&subop=edit&userid=$id");
?>