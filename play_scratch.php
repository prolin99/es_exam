<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------function區--------------*/
$asfsn = Request::getInt('asfsn', 0, 'GET');

// 取得作業作品
$data = list_one_exam($asfsn);
if (empty($data)) {
    http_response_code(404);
    exit('找不到此作品資料');
}

$assn = (int) ($data['assn'] ?? 0);
$exam = get_tad_assignment($assn);
if (empty($exam)) {
    http_response_code(404);
    exit('找不到此作業主題');
}

// 權限檢查：未開放展示的作業僅允許模組管理員觀看
if ((int) ($exam['open_show'] ?? 0) === 0 && !$isAdmin) {
    http_response_code(403);
    exit('本主題不開放作品展示！');
}

$file_name = (string) ($data['file_name'] ?? '');
$sub_name  = es_exam_get_file_ext($file_name);
$realFile  = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}.{$sub_name}";

if ('' !== $sub_name && preg_match('/^(sb|sb2|sb3)$/i', $sub_name) && is_file($realFile)) {
    $sb3ExtPath = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}";

    // 如果已解開過，就不再解壓
    if (!is_dir($sb3ExtPath)) {
        $zip = new \ZipArchive();
        if (true === $zip->open($realFile)) {
            $allowedAssetExts = ['json', 'svg', 'png', 'jpg', 'jpeg', 'gif', 'bmp', 'wav', 'mp3', 'ogg', 'txt', 'ttf', 'otf', 'woff', 'woff2'];
            $maxFiles         = 2000;
            $maxTotalBytes    = 100 * 1024 * 1024; // 100 MB 防 Zip Bomb
            $totalBytes       = 0;

            es_exam_protect_upload_dir($sb3ExtPath);
            $realBaseDir = realpath($sb3ExtPath);

            if (false !== $realBaseDir) {
                $numFiles = min($zip->numFiles, $maxFiles);
                for ($i = 0; $i < $numFiles; ++$i) {
                    $entryName = $zip->getNameIndex($i);
                    if (false === $entryName || '' === $entryName) {
                        continue;
                    }

                    // 防止 Zip Slip：禁止任何目錄層級、..、絕對路徑或反斜線
                    $normalized = str_replace('\\', '/', $entryName);
                    if (
                        strpos($normalized, '..') !== false
                        || strpos($normalized, '/') !== false
                        || str_starts_with($normalized, '.')
                    ) {
                        continue;
                    }

                    // 僅允許 Scratch 3 合法資產副檔名白名單
                    $entryExt = es_exam_get_file_ext($normalized);
                    if ('' === $entryExt || !in_array($entryExt, $allowedAssetExts, true)) {
                        continue;
                    }

                    $stat = $zip->statIndex($i);
                    $size = (int) ($stat['size'] ?? 0);
                    if ($size < 0 || ($totalBytes + $size) > $maxTotalBytes) {
                        break;
                    }

                    $stream = $zip->getStream($entryName);
                    if (false === $stream) {
                        continue;
                    }

                    $targetPath = $realBaseDir . DIRECTORY_SEPARATOR . basename($normalized);
                    $out        = @fopen($targetPath, 'wb');
                    if (false !== $out) {
                        while (!feof($stream)) {
                            $chunk = fread($stream, 8192);
                            if (false === $chunk) {
                                break;
                            }
                            $totalBytes += strlen($chunk);
                            if ($totalBytes > $maxTotalBytes) {
                                break;
                            }
                            fwrite($out, $chunk);
                        }
                        fclose($out);
                    }
                    fclose($stream);
                }
            }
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
