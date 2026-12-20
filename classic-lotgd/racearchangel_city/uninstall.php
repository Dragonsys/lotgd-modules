<?php
global $session;
$vname = getsetting("villagename", LOCATION_FIELDS);
$gname = get_module_setting("villagename");
$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
db_query($sql);
if ($session['user']['location'] == $gname) $session['user']['location'] = $vname;
$sql = "UPDATE " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Archangel'";
db_query($sql);
if ($session['user']['race'] == 'Archangel') $session['user']['race'] = RACE_UNKNOWN;
?>