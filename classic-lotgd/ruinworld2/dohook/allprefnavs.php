<?php
	$id=httpget('userid');
	addnav("Forest Specials");
	addnav("Ruin World 2: Dinosaur World","runmodule.php?module=ruinworld2&op=superuser&subop=edit&userid=$id");
?>