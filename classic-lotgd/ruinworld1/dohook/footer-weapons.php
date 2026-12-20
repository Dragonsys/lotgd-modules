<?php
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['purchased']==1) redirect("runmodule.php?module=ruinworld1&op=weapstore");
?>