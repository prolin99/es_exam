<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'es_exam_adm_score.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';

/*-----------執行動作判斷區----------*/
$assn  = Request::getInt('assn', 0);
$op    = Request::getString('op', '');
$order = Request::getString('order', '', 'GET');

// 列出教師指定各項作業，作為選單
$exam_list    = get_exam_list('teacher');
$class_list_c = es_class_name_list_c('long');

$xoopsTpl->assign('class_list_c', $class_list_c);
$xoopsTpl->assign('exam_list', $exam_list);
$xoopsTpl->assign('assn', $assn);
$xoopsTpl->assign('order', $order);
$xoopsTpl->assign('es_exam_token', $GLOBALS['xoopsSecurity']->createToken());

if ($assn > 0) {
    $data         = [];
    $data['exam'] = get_tad_assignment($assn);

    if (empty($data['exam'])) {
        redirect_header('main.php', 3, '找不到此作業主題！');
        exit;
    }

    // 檢查有無權限
    $my_uid = (int) $xoopsUser->uid();
    if (!in_array(1, $xoopsUser->groups(), true) && $my_uid !== (int) $data['exam']['uid']) {
        redirect_header('main.php', 3, '非作業管理人，無法打成績！');
        exit;
    }

    // 刪除檔案（POST + CSRF Token）
    if ('delete_tad_assignment_file' === $op) {
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header("score.php?assn={$assn}", 3, '安全驗證失敗，請重新整理後再試！');
            exit;
        }
        $asfsn   = Request::getInt('asfsn', 0, 'POST');
        $stud_id = Request::getString('stud_id', '', 'POST');
        delete_tad_assignment_file($asfsn, $stud_id);
        header("location: score.php?assn={$assn}");
        exit;
    }

    // 填入空作業記錄，以提供成績輸入（POST + CSRF Token）
    if ('emp_job' === $op) {
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header("score.php?assn={$assn}", 3, '安全驗證失敗，請重新整理後再試！');
            exit;
        }
        exam_set_empfile($assn, $data['exam']['class_id']);
        redirect_header("score.php?assn={$assn}", 2, '已建立外部作業紀錄');
        exit;
    }

    // 取得作業作品清單
    if ('num_id' === $order) {
        $data['stud'] = list_exam_file($assn, ' sit_id ');
    } else {
        $data['stud'] = list_exam_file($assn);
    }

    // 已交作業數
    $data['count_exams'] = count($data['stud']);

    // 判別是否要以框架出現（評分用）或強制以 google view
    if (!empty($data['exam']['ext_file'])) {
        $data['ifram_show'] = preg_match('/(jpg|jpeg|swf|bmp|png|gif|sb|sb2|sb3|svg|pdf)/i', (string) $data['exam']['ext_file']);
    } else {
        $data['ifram_show'] = 0;
    }
    if (!empty($data['exam']['gview_mode'])) {
        $data['ifram_show'] = 1;
    }

    // 基本分與未交分數
    $base_score = isset($xoopsModuleConfig['ESEXAM_BASE']) ? (int) $xoopsModuleConfig['ESEXAM_BASE'] : 70;
    $bar_max    = 100 - $base_score;
    $score_lost = isset($xoopsModuleConfig['ESEXAM_LOST']) ? (int) $xoopsModuleConfig['ESEXAM_LOST'] : 60;

    $xoopsTpl->assign('data', $data);
    $xoopsTpl->assign('base_score', $base_score);
    $xoopsTpl->assign('bar_max', $bar_max);
    $xoopsTpl->assign('score_lost', $score_lost);
    $xoopsTpl->assign('gview_mode', (int) ($data['exam']['gview_mode'] ?? 0));
}

/*-----------秀出結果區--------------*/
require_once __DIR__ . '/footer.php';
