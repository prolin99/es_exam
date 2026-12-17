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
function ajax_score_json_response(string $status, string $message, array $extra = [], int $httpCode = 200): void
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
    ajax_score_json_response('error', '僅允許使用 POST 方式存取', [], 405);
}

// 2. 驗證登入與模組管理權限
if (!$xoopsUser || !$xoopsModule || !$xoopsUser->isAdmin($xoopsModule->getVar('mid'))) {
    ajax_score_json_response('error', '權限不足，請重新登入後再試', [], 403);
}

// 3. 驗證 CSRF Token（不清除 token，讓同頁可連續評分）
if (!$GLOBALS['xoopsSecurity']->check(false)) {
    ajax_score_json_response('error', '安全驗證失敗（Token 無效或已過期），請重新整理頁面', [], 403);
}

// 4. 取得並驗證參數
$id      = Request::getInt('id', 0, 'POST');
$do      = Request::getString('do', '', 'POST');
$setdata = Request::getString('setdata', '', 'POST');

if ($id <= 0) {
    ajax_score_json_response('error', '無效的作品編號', [], 400);
}

// 5. 確認作品存在且操作者為該作業管理人或系統管理員
$fileTable = $xoopsDB->prefix('exam_files');
$examTable = $xoopsDB->prefix('exam');
$sqlCheck  = "SELECT f.`asfsn`, f.`assn`, e.`uid`
              FROM `{$fileTable}` AS f
              LEFT JOIN `{$examTable}` AS e ON f.`assn` = e.`assn`
              WHERE f.`asfsn` = {$id}";
$resCheck = $xoopsDB->query($sqlCheck);
$rowCheck = $resCheck ? $xoopsDB->fetchArray($resCheck) : false;

if (empty($rowCheck)) {
    ajax_score_json_response('error', '找不到指定的學生作品紀錄', [], 404);
}

$my_uid = (int) $xoopsUser->uid();
if (!in_array(1, $xoopsUser->groups(), true) && $my_uid !== (int) $rowCheck['uid']) {
    ajax_score_json_response('error', '非此作業管理人，無法進行評分或修改', [], 403);
}

// 6. 執行對應更新
$myts = \MyTextSanitizer::getInstance();

switch ($do) {
    case 'score':
        $trimmed = trim($setdata);
        if ('' === $trimmed) {
            $score = 0;
        } elseif (!is_numeric($trimmed)) {
            ajax_score_json_response('error', '分數格式不正確，請輸入 0 到 100 的數字', [], 400);
        } else {
            $score = (float) $trimmed;
            if ($score < 0 || $score > 100) {
                ajax_score_json_response('error', '分數必須介於 0 到 100 之間', [], 400);
            }
        }
        $sql = "UPDATE `{$fileTable}` SET `score` = '{$score}' WHERE `asfsn` = {$id}";
        if (!$xoopsDB->queryF($sql)) {
            ajax_score_json_response('error', '成績寫入失敗', [], 500);
        }
        ajax_score_json_response('ok', "成績已儲存（{$score} 分）", ['id' => $id, 'field' => 'score', 'value' => $score]);
        break;

    case 'comment':
        $cleanComment = trim($setdata);
        $safeComment  = $xoopsDB->escape($myts->htmlSpecialChars($cleanComment));
        $sql          = "UPDATE `{$fileTable}` SET `comment` = '{$safeComment}' WHERE `asfsn` = {$id}";
        if (!$xoopsDB->queryF($sql)) {
            ajax_score_json_response('error', '評語寫入失敗', [], 500);
        }
        ajax_score_json_response('ok', '評語已儲存', ['id' => $id, 'field' => 'comment', 'value' => $cleanComment]);
        break;

    case 'memo':
        $sql = "UPDATE `{$fileTable}` SET `memo` = '' WHERE `asfsn` = {$id}";
        if (!$xoopsDB->queryF($sql)) {
            ajax_score_json_response('error', '清除作品說明失敗', [], 500);
        }
        ajax_score_json_response('ok', '已清除作品說明文字', ['id' => $id, 'field' => 'memo', 'value' => '']);
        break;

    default:
        ajax_score_json_response('error', '不支援的操作類型', [], 400);
        break;
}
