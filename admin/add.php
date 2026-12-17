<?php
use Xmf\Request;

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'es_exam_adm_add.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';

/*-----------function區--------------*/

// 作業主題編輯表單
function tad_assignment_form($assn = 0): void
{
    global $xoopsTpl;

    $assn = (int) $assn;
    $DBV  = $assn > 0 ? get_tad_assignment($assn) : [];

    $assn        = isset($DBV['assn']) ? (int) $DBV['assn'] : 0;
    $title       = (string) ($DBV['title'] ?? '');
    $passwd      = (string) ($DBV['passwd'] ?? '');
    $note        = (string) ($DBV['note'] ?? '');
    $open_show   = isset($DBV['open_show']) ? (int) $DBV['open_show'] : 1;
    $upload_mode = isset($DBV['upload_mode']) ? (int) $DBV['upload_mode'] : 1;
    $gview_mode  = isset($DBV['gview_mode']) ? (int) $DBV['gview_mode'] : 1;
    $no_file     = isset($DBV['no_file']) ? (int) $DBV['no_file'] : 0;
    $upload_url  = isset($DBV['upload_url']) ? (int) $DBV['upload_url'] : 0;
    $ext_file    = (string) ($DBV['ext_file'] ?? '');
    $class_id    = (string) ($DBV['class_id'] ?? '');
    $team_work   = isset($DBV['team_work']) ? (int) $DBV['team_work'] : 0;
    $class_list  = get_class_list();

    $op = $assn === 0 ? 'insert_tad_assignment' : 'update_tad_assignment';

    // 取得中文班名
    $class_list_c = es_class_name_list_c('long');

    $xoopsTpl->assign('class_list_c', $class_list_c);
    $xoopsTpl->assign('assn', $assn);
    $xoopsTpl->assign('title', $title);
    $xoopsTpl->assign('note', $note);
    $xoopsTpl->assign('passwd', $passwd);
    $xoopsTpl->assign('ext_file', $ext_file);
    $xoopsTpl->assign('upload_mode', $upload_mode);
    $xoopsTpl->assign('gview_mode', $gview_mode);
    $xoopsTpl->assign('no_file', $no_file);
    $xoopsTpl->assign('upload_url', $upload_url);
    $xoopsTpl->assign('team_work', $team_work);
    $xoopsTpl->assign('open_show', $open_show);
    $xoopsTpl->assign('class_list', $class_list);
    $xoopsTpl->assign('class_id', $class_id);
    $xoopsTpl->assign('op', $op);
    $xoopsTpl->assign('XOOPS_TOKEN', $GLOBALS['xoopsSecurity']->getTokenHTML());
}

// 新增作業主題
function insert_tad_assignment(): int
{
    global $xoopsDB, $xoopsUser;

    if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, '安全驗證失敗，請重新送出！');
        exit;
    }

    $uid       = (int) $xoopsUser->getVar('uid');
    $myts      = \MyTextSanitizer::getInstance();
    $title     = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('title', '', 'POST')));
    $passwd    = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('passwd', '', 'POST')));
    $note      = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('note', '', 'POST')));
    $ext_file  = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('ext_file', '', 'POST')));
    $open_show = Request::getInt('open_show', 0, 'POST');
    $upload_mode = Request::getInt('upload_mode', 0, 'POST');
    $gview_mode  = Request::getInt('gview_mode', 0, 'POST');
    $no_file     = Request::getInt('no_file', 0, 'POST');
    $upload_url  = Request::getInt('upload_url', 0, 'POST');
    $team_work   = Request::getInt('team_work', 0, 'POST');
    $class_ids   = Request::getArray('class_id', [], 'POST');

    if (empty($class_ids)) {
        redirect_header($_SERVER['PHP_SELF'], 3, '請至少選擇一個班級！');
        exit;
    }

    foreach ($class_ids as $class) {
        $safeClass = $xoopsDB->escape((string) $class);
        $sql       = 'INSERT INTO `' . $xoopsDB->prefix('exam') . "` (`title`, `class_id`, `passwd`, `note`, `uid`, `open_show`, `upload_mode`, `ext_file`, `create_date`, `gview_mode`, `no_file`, `upload_url`, `team_work`)
                      VALUES ('{$title}', '{$safeClass}', '{$passwd}', '{$note}', {$uid}, {$open_show}, {$upload_mode}, '{$ext_file}', NOW(), {$gview_mode}, {$no_file}, {$upload_url}, {$team_work})";
        $xoopsDB->query($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());
    }

    return (int) $xoopsDB->getInsertId();
}

// 更新作業主題
function update_tad_assignment($assn = 0): int
{
    global $xoopsDB, $xoopsUser;

    if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, '安全驗證失敗，請重新送出！');
        exit;
    }

    $assn   = (int) $assn;
    $exam   = get_tad_assignment($assn);
    $my_uid = (int) $xoopsUser->uid();
    if (empty($exam) || (!in_array(1, $xoopsUser->groups(), true) && $my_uid !== (int) $exam['uid'])) {
        redirect_header('main.php', 3, '非此作業管理人，無法修改！');
        exit;
    }

    $myts        = \MyTextSanitizer::getInstance();
    $title       = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('title', '', 'POST')));
    $passwd      = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('passwd', '', 'POST')));
    $note        = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('note', '', 'POST')));
    $ext_file    = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('ext_file', '', 'POST')));
    $open_show   = Request::getInt('open_show', 0, 'POST');
    $upload_mode = Request::getInt('upload_mode', 0, 'POST');
    $gview_mode  = Request::getInt('gview_mode', 0, 'POST');
    $no_file     = Request::getInt('no_file', 0, 'POST');
    $upload_url  = Request::getInt('upload_url', 0, 'POST');
    $team_work   = Request::getInt('team_work', 0, 'POST');

    $sql = 'UPDATE `' . $xoopsDB->prefix('exam') . "` SET
            `title` = '{$title}',
            `passwd` = '{$passwd}',
            `note` = '{$note}',
            `open_show` = {$open_show},
            `upload_mode` = {$upload_mode},
            `ext_file` = '{$ext_file}',
            `gview_mode` = {$gview_mode},
            `no_file` = {$no_file},
            `upload_url` = {$upload_url},
            `team_work` = {$team_work}
            WHERE `assn` = {$assn}";

    $xoopsDB->queryF($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());

    return $assn;
}

/*-----------執行動作判斷區----------*/
$op   = Request::getString('op', '');
$assn = Request::getInt('assn', 0);

switch ($op) {
    case 'insert_tad_assignment':
        insert_tad_assignment();
        header('location: main.php');
        exit;

    case 'tad_assignment_form':
        tad_assignment_form($assn);
        break;

    case 'delete_tad_assignment':
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('main.php', 3, '安全驗證失敗，請重新整理後再試！');
            exit;
        }
        $exam   = get_tad_assignment($assn);
        $my_uid = (int) $xoopsUser->uid();
        if (empty($exam) || (!in_array(1, $xoopsUser->groups(), true) && $my_uid !== (int) $exam['uid'])) {
            redirect_header('main.php', 3, '非此作業管理人，無法刪除！');
            exit;
        }
        delete_tad_assignment($assn);
        header('location: main.php');
        exit;

    case 'update_tad_assignment':
        update_tad_assignment($assn);
        header('location: main.php');
        exit;

    default:
        tad_assignment_form($assn);
        break;
}

/*-----------秀出結果區--------------*/
require_once __DIR__ . '/footer.php';
