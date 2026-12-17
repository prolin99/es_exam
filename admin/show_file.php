<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/function.php';

xoops_loadLanguage('main', $xoopsModule->getVar('dirname'));
$xoopsLogger->activated = false;

// 基本分、拉 bar 值與未交作業給分
$base_score = isset($xoopsModuleConfig['ESEXAM_BASE']) ? (int) $xoopsModuleConfig['ESEXAM_BASE'] : 70;
$bar_max    = 100 - $base_score;
$score_lost = isset($xoopsModuleConfig['ESEXAM_LOST']) ? (int) $xoopsModuleConfig['ESEXAM_LOST'] : 60;

/*-----------資料取得與權限檢查--------------*/
$asfsn    = Request::getInt('asfsn', 0, 'GET');
$gv       = Request::getInt('gv', 0, 'GET');
$old_file = Request::getInt('old_file', 0, 'GET');

$data = list_one_exam($asfsn);
if (empty($data)) {
    http_response_code(404);
    exit('找不到指定的作品資料');
}

// 確認為系統管理員或該作業建立者
$exam   = get_tad_assignment((int) ($data['assn'] ?? 0));
$my_uid = (int) $xoopsUser->uid();
if (!empty($exam) && !in_array(1, $xoopsUser->groups(), true) && $my_uid !== (int) $exam['uid']) {
    http_response_code(403);
    exit('非作業管理人，無法觀看評分！');
}

// 作品說明做處理
$myts               = \MyTextSanitizer::getInstance();
$data['memo']       = $myts->displayTarea((string) ($data['memo'] ?? ''));
$data['memo_plain'] = trim(strip_tags($data['memo']));

$file_mode  = '';
$sb3_base64 = '';

$d = get_url_iframe(trim((string) ($data['show_name'] ?? '')));
if (!empty($d['mode'])) {
    $file_mode          = $d['mode'];
    $data['project_id'] = $d['project_id'];
}

// 改以資料庫紀錄的檔名決定真實副檔名（不信任 GET 參數）
$sub_name = es_exam_get_file_ext((string) ($data['file_name'] ?? ''));
$assn     = (int) ($data['assn'] ?? 0);
$file     = _TAD_ASSIGNMENT_UPLOAD_URL . "{$assn}/{$asfsn}.{$sub_name}";
$realFile = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}.{$sub_name}";
$file_url = XOOPS_URL . "/uploads/es_exam/{$assn}/{$asfsn}.{$sub_name}";

if ('' !== $sub_name) {
    if (preg_match('/^(jpg|jpeg|bmp|png|gif|svg)$/i', $sub_name)) {
        $file_mode = 'picture';
    } elseif (preg_match('/^(sb|sb2|sb3)$/i', $sub_name)) {
        $file_mode = 'scratch3';
        if (is_file($realFile)) {
            $sb3_base64 = base64_encode((string) file_get_contents($realFile));
        }
    } elseif (preg_match('/^(swf)$/i', $sub_name)) {
        $file_mode = 'flash';
    } elseif (preg_match('/^(pdf)$/i', $sub_name)) {
        $file_mode = 'pdf';
    }
}

if ($gv && '' === $file_mode) {
    $file_mode = 'google';
}

$bootstrap = !empty($_SESSION['bootstrap']) ? (int) $_SESSION['bootstrap'] : 5;

/*-----------秀出結果區--------------*/
if (!class_exists('XoopsTpl')) {
    require_once XOOPS_ROOT_PATH . '/class/template.php';
}
$xoopsTpl = new \XoopsTpl();

$xoopsTpl->assign('sb3_base64', $sb3_base64);
$xoopsTpl->assign('base_score', $base_score);
$xoopsTpl->assign('bar_max', $bar_max);
$xoopsTpl->assign('score_lost', $score_lost);
$xoopsTpl->assign('all', $data);
$xoopsTpl->assign('old_file', $old_file);
$xoopsTpl->assign('file', $file);
$xoopsTpl->assign('file_url', $file_url);
$xoopsTpl->assign('file_mode', $file_mode);
$xoopsTpl->assign('bootstrap', $bootstrap);
$xoopsTpl->assign('es_exam_token', $GLOBALS['xoopsSecurity']->createToken());
$xoopsTpl->assign('xoops_pagetitle', htmlspecialchars((string) ($data['sit_id'] ?? '') . '號 ' . (string) ($data['author'] ?? '') . ' 作品評分', ENT_QUOTES, 'UTF-8'));
$xoopsTpl->assign('module_dir', $xoopsModule->dirname());
$xoopsTpl->assign('html_file', 'es_exam_adm_showfile.tpl');

$xoopsTpl->display('db:es_exam_empt.html');
