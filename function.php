<?php
use XoopsModules\Tadtools\Utility;

// 需要單位名稱模組 (e_stud_import) 1.9 以上
if (!file_exists(XOOPS_ROOT_PATH . '/modules/e_stud_import/es_comm_function.php')) {
    redirect_header('http://campus-xoops.tn.edu.tw/modules/tad_modules/index.php?module_sn=33', 3, '需要單位名稱模組(e_stud_import)1.9以上');
}
require_once XOOPS_ROOT_PATH . '/modules/e_stud_import/es_comm_function.php';

//------------------------------------------------------------
if (!defined('_TAD_ASSIGNMENT_UPLOAD_DIR')) {
    define('_TAD_ASSIGNMENT_UPLOAD_DIR', XOOPS_ROOT_PATH . '/uploads/es_exam/');
}
if (!defined('_TAD_ASSIGNMENT_UPLOAD_URL')) {
    define('_TAD_ASSIGNMENT_UPLOAD_URL', XOOPS_URL . '/uploads/es_exam/');
}

/**
 * 禁止上傳與解壓的危險副檔名黑名單
 */
function es_exam_dangerous_extensions(): array
{
    return [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar', 'pht', 'phps',
        'shtml', 'shtm', 'cgi', 'pl', 'py', 'rb', 'jsp', 'jspx', 'asp', 'aspx', 'asa', 'cer',
        'sh', 'bash', 'zsh', 'exe', 'dll', 'bat', 'cmd', 'com', 'vbs', 'vbe', 'wsf',
        'js', 'mjs', 'cjs', 'htm', 'html', 'xhtml', 'mhtml',
        'htaccess', 'htpasswd', 'ini', 'user', 'config',
    ];
}

/**
 * 確保上傳目錄具備防執行 .htaccess 與防列目錄 index.html
 */
function es_exam_protect_upload_dir(string $dir = ''): void
{
    $baseDir = rtrim(_TAD_ASSIGNMENT_UPLOAD_DIR, '/\\');
    if (!is_dir($baseDir)) {
        @mkdir($baseDir, 0755, true);
    }

    $htaccessPath = $baseDir . '/.htaccess';
    if (!is_file($htaccessPath)) {
        $rules = "Options -Indexes -ExecCGI\n"
            . "<FilesMatch \"\\.(?i:php[0-9]?|phtml|phar|pht|phps|shtml|cgi|pl|py|jsp|asp|aspx|sh|bat|cmd|exe|htm|html)$\">\n"
            . "    <IfModule mod_authz_core.c>\n"
            . "        Require all denied\n"
            . "    </IfModule>\n"
            . "    <IfModule !mod_authz_core.c>\n"
            . "        Order allow,deny\n"
            . "        Deny from all\n"
            . "    </IfModule>\n"
            . "</FilesMatch>\n";
        @file_put_contents($htaccessPath, $rules);
    }

    $indexFile = $baseDir . '/index.html';
    if (!is_file($indexFile)) {
        @file_put_contents($indexFile, '<script>history.go(-1);</script>');
    }

    if ('' !== $dir) {
        $subDir = rtrim($dir, '/\\');
        if (!is_dir($subDir)) {
            @mkdir($subDir, 0755, true);
        }
        $subIndex = $subDir . '/index.html';
        if (!is_file($subIndex)) {
            @file_put_contents($subIndex, '<script>history.go(-1);</script>');
        }
    }
}

/**
 * 取得安全且經過驗證的用戶端 IP
 */
function es_exam_get_client_ip(): string
{
    $remoteAddr = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    if (filter_var($remoteAddr, FILTER_VALIDATE_IP)) {
        return $remoteAddr;
    }
    return '';
}

/**
 * 由資料庫檔名取得安全的小寫副檔名
 */
function es_exam_get_file_ext(string $fileName): string
{
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    return preg_replace('/[^a-z0-9]/', '', $ext);
}

/**
 * 載入模組前台樣式（帶版本號防快取）
 */
function es_exam_add_module_css(): void
{
    global $xoTheme, $xoopsModule;
    if (isset($xoTheme) && is_object($xoTheme) && isset($xoopsModule) && is_object($xoopsModule)) {
        $mod_dir   = $xoopsModule->getVar('dirname');
        $mod_css_v = @filemtime(XOOPS_ROOT_PATH . "/modules/{$mod_dir}/css/module.css") ?: 1;
        $xoTheme->addStylesheet("modules/{$mod_dir}/css/module.css?v={$mod_css_v}");
    }
}

/**
 * 取得學生上次傳的作業資料
 */
function get_stud_old_exam($assn, $class_id, $sit_id): array
{
    global $xoopsDB;
    $assn     = (int) $assn;
    $class_id = $xoopsDB->escape((string) $class_id);
    $sit_id   = (int) $sit_id;

    $data = [
        'old_asfsn'       => 0,
        'stud_id'         => '',
        'memo'            => '',
        'show_name'       => '',
        'team_sitid_list' => '',
    ];

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `assn` = {$assn} AND `class_id` = '{$class_id}' AND `sit_id` = {$sit_id} ORDER BY `asfsn` DESC LIMIT 1";
    $result = $xoopsDB->query($sql);
    if ($result && ($row = $xoopsDB->fetchArray($result))) {
        $data['old_asfsn']       = (int) $row['asfsn'];
        $data['stud_id']         = (string) $row['stud_id'];
        $data['memo']            = (string) $row['memo'];
        $data['show_name']       = (string) $row['show_name'];
        $data['team_sitid_list'] = (string) ($row['team_sitid_list'] ?? '');
    }

    return $data;
}

/**
 * 填入空作業紀錄（外部作業評分用）
 */
function exam_set_empfile($assn, $class_id): void
{
    global $xoopsDB;
    $assn     = (int) $assn;
    $class_id = $xoopsDB->escape((string) $class_id);

    $class_students = [];
    $sql            = 'SELECT `class_sit_num`, `name`, `stud_id` FROM `' . $xoopsDB->prefix('e_student') . "` WHERE `class_id` = '{$class_id}' ORDER BY `class_sit_num`";
    $result         = $xoopsDB->query($sql);
    if ($result) {
        while ($row = $xoopsDB->fetchArray($result)) {
            $class_students[$row['class_sit_num']] = $row;
        }
    }

    if (empty($class_students)) {
        return;
    }

    $class_students_r = array_reverse($class_students, true);
    foreach ($class_students_r as $sit_id => $stud) {
        $sit_id_int = (int) $sit_id;
        $stud_id    = $xoopsDB->escape((string) $stud['stud_id']);
        $stud_name  = $xoopsDB->escape((string) $stud['name']);
        $sql        = 'INSERT INTO `' . $xoopsDB->prefix('exam_files') . "` (`asfsn`, `assn`, `class_id`, `sit_id`, `stud_id`, `file_name`, `file_size`, `file_type`, `show_name`, `memo`, `author`, `score`, `comment`, `up_time`)
                       VALUES (0, {$assn}, '{$class_id}', {$sit_id_int}, '{$stud_id}', '', 0, '', '', '外部作業', '{$stud_name}', '0', '', NOW())";
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    }
}

/**
 * 取得作業主題清單
 */
function get_exam_list($mode, $order = 'class_id, assn DESC', $semester = 1): array
{
    global $xoopsDB, $xoopsUser;
    $and_date_sql = '';
    $sql_and      = '';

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

    if ('upload' === $mode) {
        $sql_and = " AND `upload_mode` = '1'";
    } elseif ('show' === $mode) {
        $sql_and = " AND `open_show` = '1'";
    } elseif ('teacher' === $mode && $xoopsUser) {
        $my_uid  = (int) $xoopsUser->uid();
        $sql_and = " AND `uid` = {$my_uid}";
    }

    // 允許的排序白名單
    $allowedOrders = [
        'class_id, assn DESC',
        ' class_id ,  assn desc',
        'class_id ,  assn',
        'class_id, assn',
    ];
    $safeOrder = in_array($order, $allowedOrders, true) ? $order : 'class_id, assn DESC';

    $sql    = 'SELECT `assn`, `title`, `uid`, `class_id`, `open_show` FROM `' . $xoopsDB->prefix('exam') . "` WHERE 1 {$sql_and} {$and_date_sql} ORDER BY {$safeOrder}";
    $result = $xoopsDB->query($sql);
    $i      = 0;
    $data   = [];

    if ($result) {
        while (list($assn, $title, $uid, $class_id, $open_show) = $xoopsDB->fetchRow($result)) {
            $uid_name = \XoopsUser::getUnameFromId((int) $uid, 1);
            if (empty($uid_name)) {
                $uid_name = \XoopsUser::getUnameFromId((int) $uid, 0);
            }
            $data[$i]['assn']      = (int) $assn;
            $data[$i]['title']     = (string) $title;
            $data[$i]['uid_name']  = (string) $uid_name;
            $data[$i]['class_id']  = (string) $class_id;
            $data[$i]['open_show'] = (int) $open_show;
            ++$i;
        }
    }

    return $data;
}

/**
 * 列出所有 exam_files 資料
 */
function list_exam_file($assn = 0, $my_order = ' `up_time` DESC , `sit_id` ASC '): array
{
    global $xoopsDB, $xoopsTpl, $xoopsModuleConfig;

    $assn       = (int) $assn;
    $base_score = isset($xoopsModuleConfig['ESEXAM_BASE']) ? (float) $xoopsModuleConfig['ESEXAM_BASE'] : 70.0;
    $scoreRange = (100 - $base_score) > 0 ? (100 - $base_score) : 30.0;

    // 作業主題
    $DBV      = get_tad_assignment($assn);
    $class_id = '';
    if (!empty($DBV)) {
        foreach ($DBV as $k => $v) {
            if ('class_id' === $k) {
                $class_id = (string) $v;
            }
            $xoopsTpl->assign($k, $v);
        }
    }

    // 班級名單
    $class_students = [];
    if ('' !== $class_id) {
        $safeClassId = $xoopsDB->escape($class_id);
        $sql         = 'SELECT `class_sit_num`, `name` FROM `' . $xoopsDB->prefix('e_student') . "` WHERE `class_id` = '{$safeClassId}' ORDER BY `class_sit_num`";
        $result      = $xoopsDB->query($sql);
        if ($result) {
            while ($row = $xoopsDB->fetchArray($result)) {
                $class_students[$row['class_sit_num']] = [
                    'name'                  => (string) $row['name'],
                    'in'                    => 0,
                    'team_sitid_list_name'  => '',
                    'team_sitid_list_rname' => '',
                ];
            }
        }
    }

    // 排序白名單
    $safeOrder = (strpos((string) $my_order, 'sit_id') !== false && strpos((string) $my_order, 'up_time') === false)
        ? '`sit_id` ASC, `up_time` DESC'
        : '`up_time` DESC, `sit_id` ASC';

    // 個人作品
    $sql       = 'SELECT * FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `assn` = {$assn} ORDER BY {$safeOrder}";
    $result    = $xoopsDB->query($sql);
    $data      = [];
    $files_has = [];
    $myts      = \MyTextSanitizer::getInstance();
    $i         = 0;

    if ($result) {
        while ($all = $xoopsDB->fetchArray($result)) {
            $data[$i] = $all;
            $asfsn    = (int) $all['asfsn'];
            $sit_id   = (int) $all['sit_id'];
            $stud_id  = (string) $all['stud_id'];
            $author   = (string) $all['author'];
            $up_time  = (string) $all['up_time'];
            $file_name = (string) ($all['file_name'] ?? '');
            $show_name = (string) ($all['show_name'] ?? '');

            // 作品說明做處理
            $data[$i]['memo']       = $myts->displayTarea((string) ($all['memo'] ?? ''));
            $data[$i]['memo_plain'] = trim(strip_tags($data[$i]['memo']));

            // 上傳網址放在 show_name，檢查是否可做 iframe
            if ('' !== $show_name) {
                $d         = get_url_iframe($show_name, $asfsn, $assn, "{$sit_id}.{$author} {$up_time}");
                $show_name = $d['link'];
            }

            $filepart = '' !== $file_name ? explode('.', $file_name) : [];
            $sub_name = count($filepart) > 1 ? strtolower((string) end($filepart)) : 'txt';

            // 檔案可以 iframe
            if ('' !== $file_name && preg_match('/^(jpg|jpeg|swf|bmp|png|gif|sb|sb2|sb3|svg|pdf)$/i', $sub_name)) {
                $safeTitle    = htmlspecialchars("{$sit_id} {$author} {$up_time}", ENT_QUOTES, 'UTF-8');
                $safeFileName = htmlspecialchars($file_name, ENT_QUOTES, 'UTF-8');
                $show_name    = "<a href='show_file.php?asfsn={$asfsn}&amp;sub_name={$sub_name}' class='assignment_fancy_{$assn}' rel='group' target='show' title='{$safeTitle}'>{$safeFileName}</a>";
            }

            $data[$i]['sub_name']  = $sub_name;
            $data[$i]['show_name'] = $show_name;

            // 作品座號標記
            if (!isset($class_students[$sit_id])) {
                $class_students[$sit_id] = [
                    'name'                  => $author,
                    'in'                    => 1,
                    'team_sitid_list_name'  => '',
                    'team_sitid_list_rname' => '',
                ];
            } else {
                $class_students[$sit_id]['in'] = 1;
            }

            // 同組組員也要標記
            $team_list_raw = trim((string) ($all['team_sitid_list'] ?? ''));
            if ('' !== $team_list_raw) {
                $sit_list = preg_split('/[\s,]+/', $team_list_raw);
                foreach ($sit_list as $sid) {
                    $int_id = (int) $sid;
                    if ($int_id > 0 && isset($class_students[$int_id])) {
                        $class_students[$int_id]['in']                  = 1;
                        $class_students[$sit_id]['team_sitid_list_name']  .= "({$int_id})" . mb_substr($class_students[$int_id]['name'], 0, 1, 'UTF-8') . '同學 ';
                        $class_students[$sit_id]['team_sitid_list_rname'] .= "({$int_id})" . $class_students[$int_id]['name'] . ' ';
                    }
                }
            }

            // 判別是否有多個檔案，後面的為舊檔
            if (!empty($files_has[$stud_id])) {
                $data[$i]['old_file'] = 1;
            } else {
                $files_has[$stud_id]  = 1;
                $data[$i]['old_file'] = 0;
            }

            $score                 = (float) ($all['score'] ?? 0);
            $data[$i]['score_bar'] = max(0, $score - $base_score);
            $data[$i]['score_star'] = max(0, ($score - $base_score) / ($scoreRange / 5));

            ++$i;
        }
    }

    $xoopsTpl->assign('class_students', $class_students);

    return $data;
}

/**
 * 取得單筆學生作品資料
 */
function list_one_exam($asfsn): array
{
    global $xoopsDB, $xoopsModuleConfig;

    $asfsn      = (int) $asfsn;
    $base_score = isset($xoopsModuleConfig['ESEXAM_BASE']) ? (float) $xoopsModuleConfig['ESEXAM_BASE'] : 70.0;
    $scoreRange = (100 - $base_score) > 0 ? (100 - $base_score) : 30.0;

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `asfsn` = {$asfsn}";
    $result = $xoopsDB->query($sql);

    $data = [];
    if ($result && ($all = $xoopsDB->fetchArray($result))) {
        $data = $all;
    }

    $score              = (float) ($data['score'] ?? 0);
    $data['score_bar']  = max(0, $score - $base_score);
    $data['score_star'] = max(0, ($score - $base_score) / ($scoreRange / 5));

    return $data;
}

/**
 * 以流水號取得某筆 exam 資料
 */
function get_tad_assignment($assn = 0): array
{
    global $xoopsDB;
    $assn = (int) $assn;
    if ($assn <= 0) {
        return [];
    }
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('exam') . "` WHERE `assn` = {$assn}";
    $result = $xoopsDB->query($sql);
    $data   = $result ? $xoopsDB->fetchArray($result) : false;

    return is_array($data) ? $data : [];
}

/**
 * 轉換成時間戳記
 */
function day2ts($day = '', $sy = '-'): int
{
    if (empty($day)) {
        $day = date('Y-m-d H:i:s');
    }
    $dt = explode(' ', $day);
    $d  = explode($sy, $dt[0]);
    $t  = isset($dt[1]) ? explode(':', $dt[1]) : [0, 0, 0];

    return (int) mktime((int) ($t[0] ?? 0), (int) ($t[1] ?? 0), (int) ($t[2] ?? 0), (int) ($d[1] ?? 1), (int) ($d[2] ?? 1), (int) ($d[0] ?? 1970));
}

/**
 * 刪除 exam 某筆資料及相關作品
 */
function delete_tad_assignment($assn = 0): void
{
    global $xoopsDB;
    $assn = (int) $assn;
    if ($assn <= 0) {
        return;
    }

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('exam') . "` WHERE `assn` = {$assn}";
    $xoopsDB->queryF($sql);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `assn` = {$assn}";
    $xoopsDB->queryF($sql);

    // 刪除目錄
    if (is_dir(_TAD_ASSIGNMENT_UPLOAD_DIR . $assn)) {
        Utility::delete_directory(_TAD_ASSIGNMENT_UPLOAD_DIR . $assn);
    }
}

/**
 * 刪除 exam_files 某筆資料
 */
function delete_tad_assignment_file($asfsn, $stud_id = ''): void
{
    global $xoopsDB;
    $asfsn   = (int) $asfsn;
    $stud_id = $xoopsDB->escape((string) $stud_id);

    if ($asfsn <= 0) {
        return;
    }

    $whereStud = '' !== $stud_id ? " AND `stud_id` = '{$stud_id}'" : '';
    $sql       = 'SELECT * FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `asfsn` = {$asfsn}{$whereStud}";
    $result    = $xoopsDB->query($sql);
    $row       = $result ? $xoopsDB->fetchArray($result) : false;

    if (!empty($row)) {
        $assn      = (int) $row['assn'];
        $file_name = (string) ($row['file_name'] ?? '');
        if ('' !== $file_name) {
            $filepart = explode('.', $file_name);
            $sub_name = count($filepart) > 1 ? strtolower((string) end($filepart)) : '';
            $filePath = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}.{$sub_name}";
            if ('' !== $sub_name && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $dirPath = _TAD_ASSIGNMENT_UPLOAD_DIR . "{$assn}/{$asfsn}";
        if (is_dir($dirPath)) {
            Utility::delete_directory($dirPath);
        }

        $delSql = 'DELETE FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `asfsn` = {$asfsn}";
        $xoopsDB->queryF($delSql);
    }
}

/**
 * 標記 exam_files 某筆檔案為舊版本
 */
function mark_old_tad_assignment_file($asfsn, $stud_id = ''): void
{
    global $xoopsDB;
    $asfsn = (int) $asfsn;
    if ($asfsn <= 0) {
        return;
    }
    $sql = 'UPDATE `' . $xoopsDB->prefix('exam_files') . "` SET `old_file` = 1 WHERE `asfsn` = {$asfsn}";
    $xoopsDB->queryF($sql);
}

/********************* 預設函數 *********************/

/**
 * 取得全校班級列表
 */
function get_class_list(): array
{
    global $xoopsDB;
    $data   = [];
    $sql    = 'SELECT `class_id` FROM `' . $xoopsDB->prefix('e_student') . '` GROUP BY `class_id` ORDER BY `class_id`';
    $result = $xoopsDB->query($sql);
    if ($result) {
        while ($row = $xoopsDB->fetchArray($result)) {
            $data[$row['class_id']] = $row['class_id'];
        }
    }

    return $data;
}

/**
 * 取得學生姓名與 stud_id
 */
function get_stud_name($class_id, $sit_id): array
{
    global $xoopsDB;
    $class_id = $xoopsDB->escape((string) $class_id);
    $sit_id   = (int) $sit_id;
    $data     = [];

    $sql    = 'SELECT `stud_id`, `name` FROM `' . $xoopsDB->prefix('e_student') . "` WHERE `class_id` = '{$class_id}' AND `class_sit_num` = {$sit_id}";
    $result = $xoopsDB->query($sql);
    if ($result && ($row = $xoopsDB->fetchArray($result))) {
        $data = $row;
    }

    return $data;
}

/**
 * 解析外部網址是否可轉為 iframe 展示
 */
function get_url_iframe($url, $asfsn = 0, $assn = 0, $author_title = ''): array
{
    $myts         = \MyTextSanitizer::getInstance();
    $trimUrl      = trim((string) $url);
    $asfsn        = (int) $asfsn;
    $assn         = (int) $assn;
    $safeTitle    = htmlspecialchars((string) $author_title, ENT_QUOTES, 'UTF-8');
    $d            = [
        'mode'       => '',
        'project_id' => '',
        'link'       => '',
    ];

    if (preg_match('/^https:\/\/scratch\.mit\.edu\/projects\/(\d+)/', $trimUrl, $matches)) {
        $project_id      = $matches[1];
        $d['mode']       = 'scratchWeb';
        $d['project_id'] = $project_id;
        $d['link']       = "<a href='show_file.php?asfsn={$asfsn}' class='assignment_fancy_{$assn}' rel='group' target='show' title='{$safeTitle}'>Scratch 專案 {$project_id}</a>";
    } elseif (preg_match('/^https:\/\/(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $trimUrl, $matches)) {
        $project_id      = $matches[1];
        $d['mode']       = 'youtube';
        $d['project_id'] = $project_id;
        $d['link']       = "<a href='show_file.php?asfsn={$asfsn}' class='assignment_fancy_{$assn}' rel='group' target='show' title='{$safeTitle}'>YouTube 影片 {$project_id}</a>";
    } elseif (preg_match('/^https:\/\/www\.tinkercad\.com\/things\/([a-zA-Z0-9_-]+)/', $trimUrl, $matches)) {
        $project_id      = $matches[1];
        $d['mode']       = 'tinkercad';
        $d['project_id'] = $project_id;
        $d['link']       = "<a href='show_file.php?asfsn={$asfsn}' class='assignment_fancy_{$assn}' rel='group' target='show' title='{$safeTitle}'>Tinkercad 3D：{$project_id}</a>";
    } else {
        $d['link'] = $myts->displayTarea($trimUrl);
    }

    return $d;
}
