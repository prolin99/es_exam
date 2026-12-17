<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------function區--------------*/
$myts = \MyTextSanitizer::getInstance();

$asfsn    = Request::getInt('asfsn', 0, 'GET');
$sub_name = preg_replace('/[^a-zA-Z0-9]/', '', Request::getString('sub_name', '', 'GET'));

// 取得作業
$data = list_one_exam($asfsn);

// 作品說明做處理
$data['memo']       = $myts->displayTarea((string) ($data['memo'] ?? ''));
$data['memo_plain'] = trim(strip_tags($data['memo']));

$assn      = (int) ($data['assn'] ?? 0);
$file      = _TAD_ASSIGNMENT_UPLOAD_URL . "{$assn}/{$asfsn}.{$sub_name}";
$realFile  = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}.{$sub_name}";
$file_mode = '';
$sb3_base64 = '';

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

$d = get_url_iframe(trim((string) ($data['show_name'] ?? '')));
if (!empty($d['mode'])) {
    $file_mode          = $d['mode'];
    $data['project_id'] = $d['project_id'];
}

$bootstrap = !empty($_SESSION['bootstrap']) ? (int) $_SESSION['bootstrap'] : 5;

/*-----------秀出結果區--------------*/
if (!class_exists('XoopsTpl')) {
    require_once XOOPS_ROOT_PATH . '/class/template.php';
}
$xoopsTpl = new \XoopsTpl();

$xoopsTpl->assign('all', $data);
$xoopsTpl->assign('asfsn', $asfsn);
$xoopsTpl->assign('sb3_base64', $sb3_base64);
$xoopsTpl->assign('file', $file);
$xoopsTpl->assign('file_mode', $file_mode);
$xoopsTpl->assign('bootstrap', $bootstrap);
$xoopsTpl->assign('xoops_pagetitle', htmlspecialchars((string) ($data['file_name'] ?? '作品展示'), ENT_QUOTES, 'UTF-8'));
$xoopsTpl->assign('module_dir', $xoopsModule->dirname());
$xoopsTpl->assign('html_file', 'es_exam_showfile_view.tpl');

$xoopsTpl->display('db:es_exam_empt.html');
