<?php
// 載入 XOOPS 主設定檔（必要）
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
// 載入自訂的共同函數檔
require_once __DIR__ . '/function.php';

// 判斷是否對該模組有管理權限
$isAdmin = false;
if ($xoopsUser && $xoopsModule) {
    $module_id = $xoopsModule->getVar('mid');
    $isAdmin   = $xoopsUser->isAdmin($module_id);
}

// 前台工具列選單
$interface_menu = [];
$interface_icon = [];

$interface_menu[_TAD_TO_MOD] = 'index.php';
$interface_icon[_TAD_TO_MOD] = 'fa-upload';

$interface_menu[_MD_SHOW] = 'show.php';
$interface_icon[_MD_SHOW] = 'fa-list';

if ($isAdmin) {
    $interface_menu[_TAD_TO_ADMIN] = 'admin/main.php';
    $interface_icon[_TAD_TO_ADMIN] = 'fa-cog';
}
