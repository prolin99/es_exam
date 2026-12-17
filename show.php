<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'es_exam_show.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------function區--------------*/

// 列出所有作業主題選單
function list_tad_assignment_menu(): void
{
    global $xoopsTpl;

    $class_list_c = es_class_name_list_c('long');
    $alldata      = get_exam_list('');

    $xoopsTpl->assign('class_list_c', $class_list_c);
    $xoopsTpl->assign('select_assn_all', $alldata);
}

// 列出所有作業上傳檔案資料
function list_tad_assignment_file($assn = 0, $order = ''): void
{
    global $xoopsDB, $xoopsTpl, $xoopsModuleConfig;

    $assn = (int) $assn;
    $DBV  = get_tad_assignment($assn);
    if (empty($DBV)) {
        return;
    }

    foreach ($DBV as $k => $v) {
        $xoopsTpl->assign($k, $v);
    }
    $title = (string) ($DBV['title'] ?? '');

    if ('num_id' === $order) {
        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `assn` = {$assn} ORDER BY `sit_id` ASC, `up_time` DESC";
    } else {
        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `assn` = {$assn} ORDER BY `up_time` DESC, `sit_id` ASC";
    }
    $result = $xoopsDB->query($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());

    $bar_base_score = isset($xoopsModuleConfig['ESEXAM_BASE']) ? (float) $xoopsModuleConfig['ESEXAM_BASE'] : 70.0;
    $scoreRange     = (100 - $bar_base_score) > 0 ? (100 - $bar_base_score) : 30.0;
    $myts           = \MyTextSanitizer::getInstance();

    $data       = [];
    $files_has  = [];
    $ifram_show = 0;
    $file_mode  = '';
    $i          = 0;

    while ($all = $xoopsDB->fetchArray($result)) {
        $data[$i] = $all;

        // 只出現姓氏保護隱私
        $data[$i]['author'] = mb_substr((string) $all['author'], 0, 1, 'UTF-8') . '同學';

        // 分數拉 bar 與星等
        $score = (float) ($all['score'] ?? 0);
        if ($score > 0) {
            $data[$i]['bar']        = floor(($score - $bar_base_score) / ($scoreRange / 7)) * 14 + 10;
            $data[$i]['score_star'] = max(0, ($score - $bar_base_score) / ($scoreRange / 5));
        } else {
            $data[$i]['bar']        = 0;
            $data[$i]['score_star'] = 0;
        }
        $data[$i]['score_bar'] = max(0, $score - $bar_base_score);

        // 作品說明
        $data[$i]['memo']       = $myts->displayTarea((string) ($all['memo'] ?? ''));
        $data[$i]['memo_plain'] = strip_tags($data[$i]['memo']);

        // 上傳網址檢查是否可做 iframe
        $show_name = (string) ($all['show_name'] ?? '');
        if ('' !== $show_name) {
            $d         = get_url_iframe($show_name, $all['asfsn'], $all['assn'], $all['sit_id'] . '.' . $data[$i]['author'] . ' ' . $all['up_time']);
            $show_name = $d['link'];
        }

        $file_name = (string) ($all['file_name'] ?? '');
        $filepart  = '' !== $file_name ? explode('.', $file_name) : [];
        $sub_name  = count($filepart) > 1 ? strtolower((string) end($filepart)) : 'txt';

        if ('' !== $file_name && preg_match('/^(sb|sb2|sb3|swf|pdf)$/i', $sub_name)) {
            $ifram_show = 1;
        }

        $data[$i]['sub_name']  = $sub_name;
        $data[$i]['show_name'] = $show_name;

        $up_ip                  = (string) ($all['up_ip'] ?? '');
        $ip_split               = '' !== $up_ip ? preg_split('/[:.]+/', $up_ip) : [];
        $data[$i]['up_ip_all']  = $up_ip;
        $data[$i]['up_ip']      = !empty($ip_split) ? (string) end($ip_split) : '';

        // 判別是否有多個檔案，後面的為舊檔
        $stud_id = (string) ($all['stud_id'] ?? '');
        if (!empty($files_has[$stud_id])) {
            $data[$i]['old_file'] = 1;
        } else {
            $files_has[$stud_id]  = 1;
            $data[$i]['old_file'] = 0;
        }

        ++$i;
    }

    // 同步取得班級名單與同組組員資訊（會 assign class_students）
    list_exam_file($assn);

    $xoopsTpl->assign('title', $title);
    $xoopsTpl->assign('assn', $assn);
    $xoopsTpl->assign('order', $order);
    $xoopsTpl->assign('file_data', $data);
    $xoopsTpl->assign('now_op', 'list_tad_assignment_file');
    $xoopsTpl->assign('ifram_show', $ifram_show);
    $xoopsTpl->assign('file_mode', $file_mode);
}

/*-----------執行動作判斷區----------*/
$op      = Request::getString('op', '');
$assn    = Request::getInt('assn', 0);
$asfsn   = Request::getInt('asfsn', 0);
$stud_id = Request::getString('stud_id', '');
$order   = Request::getString('order', '', 'GET');

switch ($op) {
    // 刪除資料（僅限管理員透過 POST + CSRF Token 執行）
    case 'delete_tad_assignment_file':
        if (!$isAdmin) {
            redirect_header("show.php?assn={$assn}", 3, '權限不足，無法刪除作品！');
            exit;
        }
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header("show.php?assn={$assn}", 3, '安全驗證失敗，請重新整理後再試！');
            exit;
        }
        delete_tad_assignment_file($asfsn, $stud_id);
        header("location: show.php?assn={$assn}");
        exit;

    default:
        list_tad_assignment_menu();
        if ($assn > 0) {
            list_tad_assignment_file($assn, $order);
        }
        break;
}

/*-----------秀出結果區--------------*/
es_exam_add_module_css();
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('bootstrap', Utility::get_bootstrap());
$xoopsTpl->assign('jquery', Utility::get_jquery(true));
$xoopsTpl->assign('isAdmin', $isAdmin);
$xoopsTpl->assign('assn', $assn);
$xoopsTpl->assign('es_exam_token', $GLOBALS['xoopsSecurity']->createToken());

require_once XOOPS_ROOT_PATH . '/footer.php';
