<?php
$city = get_module_setting('villagename');
if (is_module_active('cities')) $args["village-$race"]="City of $city";
?>