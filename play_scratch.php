<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------function區--------------*/
$asfsn = Request::getInt('asfsn', 0, 'GET');

// 取得作業
$data = list_one_exam($asfsn);
if (empty($data)) {
    exit('找不到此作品資料');
}

$assn      = (int) ($data['assn'] ?? 0);
$file_name = (string) ($data['file_name'] ?? '');
$filepart  = '' !== $file_name ? explode('.', $file_name) : [];
$sub_name  = count($filepart) > 1 ? strtolower((string) end($filepart)) : '';
$realFile  = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}.{$sub_name}";

if ('' !== $sub_name && preg_match('/^(sb|sb2|sb3)$/i', $sub_name) && is_file($realFile)) {
    $sb3ExtPath = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}";

    // 如果已解開過，就不再解壓
    if (!is_dir($sb3ExtPath)) {
        $zip = new \ZipArchive();
        if (true === $zip->open($realFile)) {
            $zip->extractTo($sb3ExtPath);
            $zip->close();
        }
    }
}

/*-----------秀出結果區--------------*/
if (!class_exists('XoopsTpl')) {
    require_once XOOPS_ROOT_PATH . '/class/template.php';
}
$xoopsTpl = new \XoopsTpl();
$xoopsTpl->assign('sb3_path', "../../uploads/es_exam/{$assn}/{$asfsn}/");
$xoopsTpl->display('db:es_exam_scratch.tpl');
