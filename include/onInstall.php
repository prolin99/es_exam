<?php
use XoopsModules\Tadtools\Utility;

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

function xoops_module_install_es_exam(&$module) {

	Utility::mk_dir(XOOPS_ROOT_PATH."/uploads/es_exam");
	require_once dirname(__DIR__) . '/function.php';
	es_exam_protect_upload_dir();

	return true;
}
 
?>
