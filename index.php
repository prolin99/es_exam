<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'es_exam_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------function區--------------*/

// 列出所有開放上傳的作業主題
function list_tad_assignment_menu(): void
{
    global $xoopsTpl;

    // 取得中文班名
    $class_list_c = es_class_name_list_c('long');

    // 出現可以上傳的作業
    $data = get_exam_list('upload');
    $assn = Request::getInt('assn', 0, 'GET');

    $xoopsTpl->assign('class_list_c', $class_list_c);
    $xoopsTpl->assign('all', $data);
    $xoopsTpl->assign('assn', $assn);
    $xoopsTpl->assign('now_op', 'list_tad_assignment_menu');
}

// 進入上傳畫面
function tad_assignment_file_form($assn = 0): void
{
    global $xoopsTpl;

    $assn   = Request::getInt('assn', (int) $assn, 'POST');
    $passwd = Request::getString('passwd', '', 'POST');
    $sit_id = Request::getInt('sit_id', 0, 'POST');

    $assignment = get_tad_assignment($assn);
    if (empty($assignment)) {
        redirect_header($_SERVER['PHP_SELF'], 3, '找不到此作業主題！');
        exit;
    }

    if ($passwd !== (string) $assignment['passwd']) {
        redirect_header($_SERVER['PHP_SELF'] . "?assn={$assn}", 3, _TAD_ASSIGNMENT_WRONG_PASSWD);
        exit;
    }

    // 不可以上傳
    if ((int) $assignment['upload_mode'] === 0) {
        redirect_header($_SERVER['PHP_SELF'], 3, '這個作業不開放上傳！');
        exit;
    }

    foreach ($assignment as $k => $v) {
        $xoopsTpl->assign($k, $v);
    }

    $class_id = (string) ($assignment['class_id'] ?? '');
    $ext_file = trim((string) ($assignment['ext_file'] ?? ''));
    $note     = (string) ($assignment['note'] ?? '');

    // 取得學生資料
    $stud_data = get_stud_name($class_id, $sit_id);
    if (empty($stud_data)) {
        redirect_header($_SERVER['PHP_SELF'] . "?assn={$assn}", 3, '找不到合適的學生，請重新輸入座號');
        exit;
    }

    // 取得中文班名
    $class_list_c = es_class_name_list_c('long');

    $j_ext_file     = '';
    $accept_filestr = '';
    if ('' !== $ext_file) {
        $extParts = array_filter(array_map('trim', explode(',', $ext_file)));
        if (!empty($extParts)) {
            $j_ext_file     = implode('|', array_map(static fn ($e) => preg_quote($e, '/'), $extParts));
            $accept_filestr = ' accept=".' . htmlspecialchars(implode(',.', $extParts), ENT_QUOTES, 'UTF-8') . '" ';
        }
    }

    // 取得上次作業的說明文字
    $old_file = get_stud_old_exam($assn, $class_id, $sit_id);

    $xoopsTpl->assign('class_list_c', $class_list_c);
    $xoopsTpl->assign('note', nl2br($note));
    $xoopsTpl->assign('sit_id', $sit_id);
    $xoopsTpl->assign('stud_data', $stud_data);
    $xoopsTpl->assign('desc', $old_file['memo']);
    $xoopsTpl->assign('show_name', $old_file['show_name']);
    $xoopsTpl->assign('team_sitid_list', $old_file['team_sitid_list']);
    $xoopsTpl->assign('j_ext_file', $j_ext_file);
    $xoopsTpl->assign('accept_filestr', $accept_filestr);
    $xoopsTpl->assign('XOOPS_TOKEN', $GLOBALS['xoopsSecurity']->getTokenHTML());
    $xoopsTpl->assign('now_op', 'tad_assignment_file_form');
}

// 上傳動作，新增資料到 exam_files
function insert_tad_assignment_file(): int
{
    global $xoopsDB, $xoopsModuleConfig;

    if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, '安全驗證失敗，請重新登入後再上傳。');
        exit;
    }

    $assn     = Request::getInt('assn', 0, 'POST');
    $passwd   = Request::getString('passwd', '', 'POST');
    $class_id = Request::getString('class_id', '', 'POST');
    $sit_id   = Request::getInt('sit_id', 0, 'POST');
    $stud_id  = Request::getString('stud_id', '', 'POST');

    // 密碼與狀態再次確認
    $assignment = get_tad_assignment($assn);
    if (empty($assignment) || $passwd !== (string) $assignment['passwd'] || (int) $assignment['upload_mode'] === 0) {
        redirect_header($_SERVER['PHP_SELF'], 3, _TAD_ASSIGNMENT_WRONG_PASSWD);
        exit;
    }

    $now      = date('Y-m-d H:i:s');
    $old_file = get_stud_old_exam($assn, $class_id, $sit_id);
    $no_real_del = !empty($xoopsModuleConfig['ESEXAM_MULTI_FILES']);

    if (!empty($old_file['old_asfsn'])) {
        if ($no_real_del) {
            mark_old_tad_assignment_file($old_file['old_asfsn'], $old_file['stud_id']);
        } else {
            delete_tad_assignment_file($old_file['old_asfsn'], $old_file['stud_id']);
        }
    }

    // 資料檢查
    $myts            = \MyTextSanitizer::getInstance();
    $desc            = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('desc', '', 'POST')));
    $author          = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('author', '', 'POST')));
    $show_name       = $xoopsDB->escape($myts->htmlSpecialChars(Request::getString('show_name', '', 'POST')));
    $team_sitid_raw  = Request::getString('team_sitid_list', '', 'POST');
    $team_sitid_list = $xoopsDB->escape(preg_replace('/[^0-9\s,]+/', '', $team_sitid_raw));
    $safeClassId     = $xoopsDB->escape($class_id);
    $safeStudId      = $xoopsDB->escape($stud_id);

    // 取得 IP (可能 IPv6 或 IPv4)
    $remoIP = !empty($_SERVER['HTTP_X_FORWARDED_FOR'])
        ? (string) $_SERVER['HTTP_X_FORWARDED_FOR']
        : (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    $safeIP = $xoopsDB->escape($remoIP);

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('exam_files') . "` (`assn`, `show_name`, `memo`, `class_id`, `sit_id`, `author`, `stud_id`, `up_time`, `comment`, `up_ip`, `team_sitid_list`)
            VALUES ({$assn}, '{$show_name}', '{$desc}', '{$safeClassId}', {$sit_id}, '{$author}', '{$safeStudId}', '{$now}', '', '{$safeIP}', '{$team_sitid_list}')";

    $xoopsDB->query($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());

    // 取得最後新增資料的流水編號
    $asfsn = (int) $xoopsDB->getInsertId();

    upload_file($asfsn, $assn);

    return $assn;
}

// 上傳檔案
function upload_file($asfsn = 0, $assn = 0): void
{
    global $xoopsDB;

    $asfsn = (int) $asfsn;
    $assn  = (int) $assn;

    if (empty($_FILES['file']['name'])) {
        return;
    }

    require_once XOOPS_ROOT_PATH . '/modules/tadtools/upload/class.upload.php';
    set_time_limit(0);
    ini_set('memory_limit', '150M');

    $flv_handle = new \Verot\upload\upload($_FILES['file'], 'zh_TW');
    if ($flv_handle->uploaded) {
        $flv_handle->file_safe_name     = false;
        $flv_handle->mime_check         = false;
        $flv_handle->auto_create_dir    = true;
        $flv_handle->file_new_name_body = (string) $asfsn;
        $flv_handle->process(_TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/");

        $now = date('Y-m-d H:i:s');
        if ($flv_handle->processed) {
            $flv_handle->clean();
            $safeName = $xoopsDB->escape((string) $_FILES['file']['name']);
            $safeSize = (int) ($_FILES['file']['size'] ?? 0);
            $safeType = $xoopsDB->escape((string) ($_FILES['file']['type'] ?? ''));

            $sql = 'UPDATE `' . $xoopsDB->prefix('exam_files') . "` SET `file_name` = '{$safeName}', `file_size` = '{$safeSize}', `file_type` = '{$safeType}', `up_time` = '{$now}' WHERE `asfsn` = {$asfsn}";
            $xoopsDB->queryF($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());
        } else {
            $sql = 'DELETE FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `asfsn` = {$asfsn}";
            $xoopsDB->queryF($sql) or redirect_header($_SERVER['PHP_SELF'], 3, $xoopsDB->error());
            redirect_header($_SERVER['PHP_SELF'], 3, 'Error: ' . $flv_handle->error);
            exit;
        }
    }
}

/*-----------執行動作判斷區----------*/
$op   = Request::getString('op', '');
$assn = Request::getInt('assn', 0);

switch ($op) {
    // 登入作業
    case 'login_es_exam':
        tad_assignment_file_form($assn);
        break;

    // 新增資料
    case 'insert_tad_assignment_file':
        $assn = insert_tad_assignment_file();
        header("location: show.php?assn={$assn}");
        exit;

    // 預設動作
    default:
        list_tad_assignment_menu();
        break;
}

/*-----------秀出結果區--------------*/
es_exam_add_module_css();
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('bootstrap', Utility::get_bootstrap());
$xoopsTpl->assign('jquery', Utility::get_jquery(true));
$xoopsTpl->assign('isAdmin', $isAdmin);

require_once XOOPS_ROOT_PATH . '/footer.php';
