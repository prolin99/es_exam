<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/function.php';

// 關閉除錯訊息並輸出 JSON
$xoopsLogger->activated = false;
while (ob_get_level() > 0) {
    ob_end_clean();
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

/**
 * 統一輸出 JSON 回應並結束
 */
function ajax_json_response(string $status, string $message, array $extra = [], int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode(array_merge([
        'status'  => $status,
        'message' => $message,
    ], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

// 1. 僅接受 POST 請求
if ('POST' !== Request::getMethod()) {
    ajax_json_response('error', '僅允許使用 POST 方式存取', [], 405);
}

// 2. 驗證登入與模組管理權限
if (!$xoopsUser || !$xoopsModule || !$xoopsUser->isAdmin($xoopsModule->getVar('mid'))) {
    ajax_json_response('error', '權限不足，請重新登入後再試', [], 403);
}

// 3. 驗證 CSRF Token（不清除 token，讓同頁可連續操作）
if (!$GLOBALS['xoopsSecurity']->check(false)) {
    ajax_json_response('error', '安全驗證失敗（Token 無效或已過期），請重新整理頁面', [], 403);
}

// 4. 取得並驗證參數
$id      = Request::getInt('id', 0, 'POST');
$do      = Request::getString('do', '', 'POST');
$id_mode = Request::getString('id_mode', '', 'POST');
$setdata = Request::getString('setdata', '', 'POST');

if ($id <= 0) {
    ajax_json_response('error', '無效的作業主題編號', [], 400);
}

// 依據 id_mode 對應動作
$modeMap = [
    'upload'    => 'upload',
    'openshow'  => 'show',
    'show'      => 'show',
    'gviewmode' => 'gviewmode',
    'pwd'       => 'pwd',
];
if ('' !== $id_mode && isset($modeMap[$id_mode])) {
    $do = $modeMap[$id_mode];
}

// 5. 確認作業存在且操作者具權限（系統管理員或作業建立者）
$exam = get_tad_assignment($id);
if (empty($exam)) {
    ajax_json_response('error', '找不到指定的作業主題', [], 404);
}

$my_uid = (int) $xoopsUser->uid();
if (!in_array(1, $xoopsUser->groups(), true) && $my_uid !== (int) $exam['uid']) {
    ajax_json_response('error', '非此作業管理人，無法修改設定', [], 403);
}

// 6. 執行對應更新
$table = $xoopsDB->prefix('exam');
$myts  = \MyTextSanitizer::getInstance();

switch ($do) {
    case 'pwd':
        $cleanPwd = trim($setdata);
        $safePwd  = $xoopsDB->escape($myts->htmlSpecialChars($cleanPwd));
        $sql      = "UPDATE `{$table}` SET `passwd` = '{$safePwd}' WHERE `assn` = {$id}";
        if (!$xoopsDB->queryF($sql)) {
            ajax_json_response('error', '密碼更新失敗', [], 500);
        }
        ajax_json_response('ok', '上傳密碼已更新', ['id' => $id, 'field' => 'passwd', 'value' => $cleanPwd]);
        break;

    case 'upload':
        $val = ('true' === $setdata || '1' === $setdata) ? 1 : 0;
        $sql = "UPDATE `{$table}` SET `upload_mode` = {$val} WHERE `assn` = {$id}";
        if (!$xoopsDB->queryF($sql)) {
            ajax_json_response('error', '上傳狀態更新失敗', [], 500);
        }
        ajax_json_response('ok', $val ? '已開放上傳' : '已關閉上傳', ['id' => $id, 'field' => 'upload_mode', 'value' => $val]);
        break;

    case 'show':
        $val = ('true' === $setdata || '1' === $setdata) ? 1 : 0;
        $sql = "UPDATE `{$table}` SET `open_show` = {$val} WHERE `assn` = {$id}";
        if (!$xoopsDB->queryF($sql)) {
            ajax_json_response('error', '展示狀態更新失敗', [], 500);
        }
        ajax_json_response('ok', $val ? '已開放作品展示' : '已關閉作品展示', ['id' => $id, 'field' => 'open_show', 'value' => $val]);
        break;

    case 'gviewmode':
        $val = ('true' === $setdata || '1' === $setdata) ? 1 : 0;
        $sql = "UPDATE `{$table}` SET `gview_mode` = {$val} WHERE `assn` = {$id}";
        if (!$xoopsDB->queryF($sql)) {
            ajax_json_response('error', '雲端觀看設定更新失敗', [], 500);
        }
        ajax_json_response('ok', $val ? '已啟用雲端觀看' : '已關閉雲端觀看', ['id' => $id, 'field' => 'gview_mode', 'value' => $val]);
        break;

    default:
        ajax_json_response('error', '不支援的操作類型', [], 400);
        break;
}
