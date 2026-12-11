<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
if (is_module_active('itemdat_editor')) {
	addnav('Module Configurations');
	if ((int)$session['user']['superuser'] & SU_EDIT_MOUNTS) addnav('Item Editor','runmodule.php?module=itemdat_editor');
}
