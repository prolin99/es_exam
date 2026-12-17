<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'es_exam_adm_main.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';

/*-----------function區--------------*/

// 列出所有作業主題資料
function list_tad_assignment($show_function = 1, $semester = 1): void
{
    global $xoopsDB, $xoopsTpl, $xoopsUser;

    $and_date_sql = '';
    $and_my_sql   = '';

    if ($semester) {
        // 只出現這學期的作業 02/01 或 08/01
        $month = (int) date('m');
        $year  = (int) date('Y');
        if ($month >= 2 && $month < 8) {
            $beg_date = date('Y-m-d', mktime(0, 0, 0, 2, 1, $year));
        } elseif ($month < 2) {
            $beg_date = date('Y-m-d', mktime(0, 0, 0, 8, 1, $year - 1));
        } else {
            $beg_date = date('Y-m-d', mktime(0, 0, 0, 8, 1, $year));
        }
        $and_date_sql = " AND `create_date` >= '{$beg_date}'";
    }

    // 非系統管理員只列出自己建立的
    $my_uid = (int) $xoopsUser->uid();
    if (!in_array(1, $xoopsUser->groups(), true)) {
        $and_my_sql = " AND `uid` = {$my_uid}";
    }

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('exam') . "` WHERE 1 {$and_my_sql} {$and_date_sql} ORDER BY `create_date` DESC, `class_id` ASC";

    $PageBar = Utility::getPageBar($sql, 20, 10);
    $bar     = $PageBar['bar'];
    $sql     = $PageBar['sql'];

    $result   = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    $all_data = [];
    $i        = 0;

    while ($all = $xoopsDB->fetchArray($result)) {
        $uid      = (int) $all['uid'];
        $uid_name = \XoopsUser::getUnameFromId($uid, 1);
        if (empty($uid_name)) {
            $uid_name = \XoopsUser::getUnameFromId($uid, 0);
        }

        $all_data[$i]['assn']        = (int) $all['assn'];
        $all_data[$i]['title']       = (string) $all['title'];
        $all_data[$i]['passwd']      = (string) $all['passwd'];
        $all_data[$i]['uid_name']    = (string) $uid_name;
        $all_data[$i]['is_own']      = ($uid === $my_uid);
        $all_data[$i]['open_show']   = (int) $all['open_show'];
        $all_data[$i]['upload_mode'] = (int) $all['upload_mode'];
        $all_data[$i]['gview_mode']  = (int) $all['gview_mode'];
        $all_data[$i]['no_file']     = (int) $all['no_file'];
        $all_data[$i]['class_id']    = (string) $all['class_id'];
        ++$i;
    }

    // 取得中文班名
    $class_list_c = es_class_name_list_c('long');

    $xoopsTpl->assign('class_list_c', $class_list_c);
    $xoopsTpl->assign('all_data', $all_data);
    $xoopsTpl->assign('bar', $bar);
    $xoopsTpl->assign('es_exam_token', $GLOBALS['xoopsSecurity']->createToken());
}

/*-----------執行動作判斷區----------*/
$op   = Request::getString('op', '');
$assn = Request::getInt('assn', 0);

switch ($op) {
    // 刪除資料（僅允許 POST + CSRF Token 且為系統管理員或作業建立者）
    case 'delete_tad_assignment':
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header($_SERVER['PHP_SELF'], 3, '安全驗證失敗，請重新整理後再試！');
            exit;
        }
        $exam   = get_tad_assignment($assn);
        $my_uid = (int) $xoopsUser->uid();
        if (!empty($exam) && (in_array(1, $xoopsUser->groups(), true) || $my_uid === (int) $exam['uid'])) {
            delete_tad_assignment($assn);
        } else {
            redirect_header($_SERVER['PHP_SELF'], 3, '非此作業管理人，無法刪除！');
            exit;
        }
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    // 預設動作
    default:
        list_tad_assignment();
        break;
}

/*-----------秀出結果區--------------*/
require_once __DIR__ . '/footer.php';
