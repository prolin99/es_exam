<?php
//  ------------------------------------------------------------------------ //
// 本模組由 prolin 製作
// 製作日期：2014-05-01
// $Id:$
// ------------------------------------------------------------------------- //
use Xmf\Request;

/*-----------引入檔案區--------------*/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/function.php';
$xoopsLogger->activated = false;

if (!$xoopsUser || !$xoopsModule || !$xoopsUser->isAdmin($xoopsModule->getVar('mid'))) {
    redirect_header(XOOPS_URL, 3, '權限不足，無法匯出成績！');
    exit;
}

require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel.php'; //引入 PHPExcel 物件庫
require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php'; //引入PHPExcel_IOFactory 物件庫

/*-----------function區--------------*/


//取得一項作業的成績
function get_score($assn, $class_stud_list)
{
    global $xoopsDB;
    $assn = (int) $assn;
    $data = [];
    //個人作品
    $sql = 'SELECT `stud_id`, `score`, `team_sitid_list` FROM `' . $xoopsDB->prefix('exam_files') . "` WHERE `assn` = {$assn} ORDER BY `sit_id`";

    $result = $xoopsDB->query($sql) or die($sql . '<br>' . $xoopsDB->error());
    while ($row = $xoopsDB->fetchArray($result)) {
        if ((float) $row['score'] == 0) {
            $row['score'] = '未評';
        }
        $data[$row['stud_id']] = $row['score'];
        //組員的分數
        if (!empty($row['team_sitid_list'])) {
            $sit_list = preg_split('/[\s,]+/', $row['team_sitid_list']);
            foreach ($sit_list as $sid) {
                $int_id = (int) $sid;
                if ($int_id > 0 && isset($class_stud_list[$int_id]['stud_id'])) {
                    $gstud_id        = $class_stud_list[$int_id]['stud_id'];
                    $data[$gstud_id] = $row['score'];
                }
            }
        }
    }
    return $data;
}


function get_class_stud_list($class_id)
{
    //取得該班的學生名冊
    global $xoopsDB;
    $safeClass = $xoopsDB->escape((string) $class_id);
    $data      = [];

    $sql    = 'SELECT `class_id`, `stud_id`, `class_sit_num`, `name` FROM `' . $xoopsDB->prefix('e_student') . "` WHERE `class_id` = '{$safeClass}' ORDER BY `class_sit_num`";
    $result = $xoopsDB->query($sql) or die($sql . '<br>' . $xoopsDB->error());
    while ($row = $xoopsDB->fetchArray($result)) {
        $sit_id        = $row['class_sit_num'];
        $data[$sit_id] = $row;
    }
    return $data;
}

/*-----------執行動作判斷區----------*/
$op = Request::getString('op', '', 'GET');

if ('' !== $op) {
    //未交作業，給的分數
    $score_lost = isset($xoopsModuleConfig['ESEXAM_LOST']) ? (int) $xoopsModuleConfig['ESEXAM_LOST'] : 60;

    //取得所屬作業 排序 班級-作業
    $exam_list  = get_exam_list('teacher', 'class_id ,  assn');
    $class_id   = Request::getString('class', '', 'GET');
    $now_class  = '';
    $stud_data  = [];
    $score_data = [];
    //取得各班的多項成績
    $ei = 0;
    foreach ($exam_list as $exam) {
        if ('all' === $op) {
            if ($now_class !== $exam['class_id']) {
                //換班，分數序歸 0
                $now_class             = $exam['class_id'];
                $ei                    = 0;
                $stud_data[$now_class] = get_class_stud_list($now_class);
            }
            //取得成績
            $score_data[$now_class][$ei] = get_score($exam['assn'], $stud_data[$now_class]);
            $ei++;
        } else {
            if ((string) $exam['class_id'] === $class_id) {
                //單一班級
                if (empty($stud_data[$class_id])) {
                    $stud_data[$class_id] = get_class_stud_list($class_id);
                }
                //取得成績
                $score_data[$class_id][$ei] = get_score($exam['assn'], $stud_data[$class_id]);
            }
            $ei++;
        }
    }



 	$objPHPExcel = new PHPExcel();
	$objPHPExcel->setActiveSheetIndex(0);  //設定預設顯示的工作表
	$objActSheet = $objPHPExcel->getActiveSheet(); //指定預設工作表為 $objActSheet
	$objActSheet->setTitle("學期成績");  //設定標題
  	//設定框線
	$objBorder=$objActSheet->getDefaultStyle()->getBorders();
	$objBorder->getBottom()
          	->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)
          	->getColor()->setRGB('000000');
	$objActSheet->getDefaultRowDimension()->setRowHeight(15);


	$row= 1 ;
	/*
       //標題行
      	$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $row, '班級')
            ->setCellValue('B' . $row, '座號')
            ->setCellValue('C' . $row, '姓名') ;

	//成績欄
      	$col ='C' ;
      	for ($i =1 ; $i <=10;$i++) {
		$col++ ;
		$col_str =$col .$row ;
		$objPHPExcel->setActiveSheetIndex(0)->setCellValue($col_str ,$i) ;
      	}
 */
  //取得中文班名
  $class_list_c = es_class_name_list_c('long')  ;

    //資料區 ，取出各班
  foreach ( $stud_data  as $class_id => $class_list )  {

		if ($row<>1)  {
			//分頁
			$row += 4 ;		//多班級時，間隔
			$objPHPExcel->setActiveSheetIndex(0)->setBreak('A' . ($row -1) , PHPExcel_Worksheet::BREAK_ROW);

		}

		//標題行
		$objPHPExcel->setActiveSheetIndex(0)
		->setCellValue('A' . $row, '班級')
		->setCellValue('B' . $row, '座號')
		->setCellValue('C' . $row, '姓名') ;

		//成績欄
		$col ='C' ;
		$i=1 ;
		foreach ($score_data[$class_id]  as $ei=>$score_one) {
		//for ($i =1 ; $i <=10;$i++) {
			$i_str='作業'.$i ;
			$col++ ;
			$col_str =$col .$row ;
			$objPHPExcel->setActiveSheetIndex(0)->setCellValue($col_str ,$i_str) ;
			$i++ ;
		}
		$col++ ;
		$col_str =$col .$row ;
		$objPHPExcel->setActiveSheetIndex(0)->setCellValue($col_str ,'平均') ;


		$stud_order = 0;
		foreach ( $class_list  as $order => $stud )  {
			$row++ ;
			$stud_order++ ;

			$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A'.$row, $class_list_c[$stud['class_id']] ?? $stud['class_id'])
				->setCellValue('B'.$row , $stud['class_sit_num'])
				->setCellValue('C'.$row ,$stud['name']) ;
			$stud_id= $stud['stud_id']  ;
			//成績
			$col ='C' ;

			foreach ($score_data[$class_id]  as $ei=>$score_one) {

					$col++ ;
					$col_str =$col .$row ;

					//成績，未交給設定分
					$my_data = $score_one[$stud_id] ?? '';
					if ($my_data =='' )  {
						$my_data=$score_lost ;
						$objPHPExcel->getActiveSheet(0)->getStyle($col_str)->getFont()->getColor()->setARGB('FF808080');
					}
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue($col_str , $my_data) ;


			}	//end foreach --成績
		}	//end foreach --班級



	}

    // 把前面所有不需要的輸出清掉
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
	//header('Content-Type: application/vnd.ms-excel');
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment;filename=score'.date("mdHi").'.xlsx' );
	header('Cache-Control: max-age=0');

	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	//$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');

	$objWriter->save('php://output');
	exit;

}
?>
