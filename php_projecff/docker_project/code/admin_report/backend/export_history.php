<?php

require 'library/excel/vendor/autoload.php';
// โค้ดไฟล์ dbconnect.php ดูได้ที่ http://niik.in/que_2398_5642
require_once("dbconfig/config.php");
 
$db = new sqloperation();
$conn = $db->connect();


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
 
// กำหนดการใช้งาน JpGraph สำหรับสร้างแผนภูมิ
use PhpOffice\PhpSpreadsheet\Settings;
Settings::setChartRenderer(\PhpOffice\PhpSpreadsheet\Chart\Renderer\JpGraph::class);
 
// เรียกใช้งาน class ที่ใช้ในการสร้างแผนภูมิร่วมกับ JpGraph 
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
 
// Set value binder
//\PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder( new \PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder() );
\PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder( new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder() );
 
$dir = date('Y-m-d');
$file = $dir.'_'.$table.'.xlsx';
$pathfile = './fileexport/'.$dir.'/'.$file;
if(file_exists('./fileexport/'.$dir.'/'.$file) && !empty($table)){
   
    echo "<script>";
    echo "location.replace('../../../$pathfile');";
    echo "setTimeout(function() {alert('Download Complete!');window.close();}, 1000);";
    echo "</script>";

}
else if(!empty($table)){
    if(!file_exists('./fileexport/'.$dir))
        mkdir("./fileexport/".$dir, 0777);
    
$spreadsheet = new Spreadsheet(); // สร้าง speadsheet object
$sheet = $spreadsheet->getActiveSheet(); // กำหนดการทำงานที่่แผ่นงานปัจจุบัน

//-------------------------------------------------------------ตาราง 1 กราฟ 1-----------------------------------------------------//

$arrayData = array();
$mount = array("01","02","03","04","05","06","07","08","09","10","11","12");

    $company = $table;
    // foreach ($mount as $value) {
    $result = $db->getdata_sumservice($conn,"LIMIT 10",$company); 
    if($result && $result->rowCount()>0){  // คิวรี่ข้อมูลสำเร็จหรือไม่ และมีรายการข้อมูลหรือไม่
        // echo $result->rowCount();
        $arrayData = $result->fetchAll(PDO::FETCH_ASSOC);
        //array_push($arrayData,$result->fetchall(PDO::FETCH_ASSOC));
        $totalRow = $result->rowCount() + 2; // จำนวนแถวข้อมูลทั้งหมด
    // } 
}

// print_r($arrayData);
$sheet->setCellValue('A1', 'สรุปรายงานประจำปี'); // กำหนดค่าใน cell A1
$sheet->setCellValue('A2', 'รหัสสาขา'); // กำหนดค่าใน cell B1
$sheet->setCellValue('B2', 'รหัสบริการ'); // กำหนดค่าใน cell B1
$sheet->setCellValue('C2', 'ชื่อบริการ'); // กำหนดค่าใน cell B1
$sheet->setCellValue('D2', 'จำนวนครั้งที่ใช้บริการ'); // กำหนดค่าใน cell B1

foreach(range('A','D') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}
$sheet->fromArray(
    $arrayData,  // ตัวแปร array ข้อมูล
    NULL,        // ค่าข้อมูลที่ตรงตามค่านี้ จะไม่ถูกำหนด
    'A3',         // จุดพิกัดเริ่มต้น ที่ใช้งานข้อมูล เริ่มทึ่มุมบนซ้าย  หากไม่กำหนดจะเป็น "A1" ค่าเริ่มต้น
    true // มีเพิ่มการกำหนดให้มีการเปรียบข้อมูลที่เป็นค่า null ด้วย หรือก็คือ ถ้ามีค่า null ให้นำมาเปรียบเทียบด้วย
);
$sheet ->mergeCells('A1:D1');
$sheet->getStyle('A1')
->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1')->getFont()->setBold(true);
$sheet->getStyle('A2:D2')->getFont()->setBold(true);

$styleArray_header = [
    'font' => [ // จัดตัวอักษร
        'bold' => true, // กำหนดเป็นตัวหนา
    ],
    'alignment' => [  // จัดตำแหน่ง
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ],
    'borders' => [ // กำหนดเส้นขอบ
        'allBorders' => [ // กำหนดเส้นขอบทั้งหม
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
    'fill' => [ // กำหนดสีพื้นหลัง
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_GRADIENT_LINEAR, // รูปแบบพื้นหลัง
        'rotation' => 90, // กำหนดองศาทิศทางการไล่เฉด
        'startColor' => [ // สีที่ 1
            'argb' => 'FF3CB371',  // argb คือ Alpha rgb มี 8 ตัว หรือใช้เป็น rgb มี 6 ตัว 
        ],
        'endColor' => [ // สีที่ 2
            'argb' => 'FF2E8B57',  // argb คือ Alpha rgb มี 8 ตัว หรือใช้เป็น rgb มี 6 ตัว FFFFFF
        ],
    ],
];
$sheet->getStyle('A1:D1')->applyFromArray($styleArray_header);
$styleArray_Data = [
    'borders' => [ // กำหนดเส้นขอบ
        'vertical' => [ // เส้นขอบแนวตั้งด้านใน
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
        'outline' => [ // เส้นขอบด้านนอก
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A2:D'.$totalRow)->applyFromArray($styleArray_Data);

$dataSeriesLabels = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$3', null, 1), // 2016
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$4', null, 1), // 2017
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$5', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$6', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$7', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$8', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$9', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$10', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$11', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$12', null, 1), // 2018
];

$xAxisTickValues = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$3:$A$12', null, 10), // Q1 to Q4
];

$dataSeriesValues = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, 'Worksheet!$D$3:$D$12', null, 10),
];

$series = new DataSeries(
    DataSeries::TYPE_LINECHART, // ประเภทของแผนภูมิ
    DataSeries::GROUPING_STANDARD, // การจัดกลุ่มข้อมูล 
    range(0, count($dataSeriesValues) - 1), // ลำดับข้อมูล เรียงจาก array 0 - 2
    $dataSeriesLabels, // ชื่อกำกับชุดข้อมูล 
    $xAxisTickValues, // ข้อความสำหรับแกน x
    $dataSeriesValues        // ค่าข้อมูล
);
// นำชุดข้อมูลไปกำหนดใช้งานในพื้นที่พิกัดของชุดช้อมูล สำหรับสร้างแผนภูมิ 
$plotArea = new PlotArea(null, [$series]);
 
// กำหนดคำอธิบายของแผนภูมิ และการจัดตำแหน่งคำอธิบาย
$legend = new Legend(Legend::POSITION_TOP, null, false); // กำหนดตำแหน่งของคำอธิบายชุดข้อมูล
// ตำแหน่งต่างๆ เพิ่มเติม 
// https://phpoffice.github.io/PhpSpreadsheet/master/PhpOffice/PhpSpreadsheet/Chart/Legend.html
// POSITION_RIGHT | POSITION_LEFT | POSITION_BOTTOM | POSITION_TOP | POSITION_TOPRIGHT
$title = new Title('ยอดการใช้บริการสูงสุดประจำสาขา'); // หัวข้อแผนภูมิ
// $xAxisLabel = new Title('xxxxx'); // ข้อความอธิบายกำกับแกน X // (ถ้ามี)
$yAxisLabel = new Title('จำนวนครั้งใช้บริการ'); // ข้อความอธิบายกำกับแกน Y
 
// สร้างแผนภูมิ โดยใช้ค่าต่างๆ จากตัวแปรที่กำหนด 
$chart = new Chart(
    'chart1', // กำหนดชื่อ
    $title, // กำหนดชื่อเรื่องหรือหัวข้อกำกับ
    $legend, // ตำแหน่งคำอธิบายของชุดข้อมูล 
    $plotArea, // พิกัดพื้นที่ชุดข้อมูล
    true, // กำหนดให้แสดงแผนภูมิ
    0, // กำหนดหากเป็นค่าว่าง ให้ใช้ค่านี้แทน ในที่นี้คือ 0
    null,  // ข้อความอธิบายกำกับแกน X ในที่นี้ไม่มีกำหนด
    $yAxisLabel  // ข้อความอธิบายกำกับแกน Y
);
 
// กำหนดพิกัดมุมบนซ้าย และมุมล่างขวา เป็นพื้นที่สำหรับแสดงแผนภูมิ
$chart->setTopLeftPosition('H2');
$chart->setBottomRightPosition('P19');
 
// เพิ่มแผนภูมิ ไปในแผ่นงาน
$sheet->addChart($chart);

$tbl1 = $totalRow + 2;
//-------------------------------------------------------------ตาราง 1 กราฟ 1-----------------------------------------------------//
 
//-------------------------------------------------------------ตาราง 2 -----------------------------------------------------//

$arrayData = array();
$mount = array("01","02","03","04","05","06","07","08","09","10","11","12");

    $company = $table;
    // foreach ($mount as $value) {
    $result = $db->getdata_sumcus($conn,"LIMIT 10",$company); 
    if($result && $result->rowCount()>0){  // คิวรี่ข้อมูลสำเร็จหรือไม่ และมีรายการข้อมูลหรือไม่
        // echo $result->rowCount();
        $arrayData = $result->fetchAll(PDO::FETCH_ASSOC);
        //array_push($arrayData,$result->fetchall(PDO::FETCH_ASSOC));
        $totalRow = $result->rowCount() + 2; // จำนวนแถวข้อมูลทั้งหมด
    // } 
}

// print_r($arrayData);
$sheet->setCellValue('A'.$tbl1, 'สรุปรายงานประจำปี'); // กำหนดค่าใน cell A1
$sheet->setCellValue('A'.$tbl1+1, 'รหัสสาขา'); // กำหนดค่าใน cell B1
$sheet->setCellValue('B'.$tbl1+1, 'รหัสลูกค้า'); // กำหนดค่าใน cell B1
$sheet->setCellValue('C'.$tbl1+1, 'ชื่อ-นามสกุล ลูกค้า'); // กำหนดค่าใน cell B1
$sheet->setCellValue('D'.$tbl1+1, 'จำนวนครั้งที่ใช้บริการ'); // กำหนดค่าใน cell B1

foreach(range('A','D') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}
$sheet->fromArray(
    $arrayData,  // ตัวแปร array ข้อมูล
    NULL,        // ค่าข้อมูลที่ตรงตามค่านี้ จะไม่ถูกำหนด
    'A'.$tbl1+2,         // จุดพิกัดเริ่มต้น ที่ใช้งานข้อมูล เริ่มทึ่มุมบนซ้าย  หากไม่กำหนดจะเป็น "A1" ค่าเริ่มต้น
    true // มีเพิ่มการกำหนดให้มีการเปรียบข้อมูลที่เป็นค่า null ด้วย หรือก็คือ ถ้ามีค่า null ให้นำมาเปรียบเทียบด้วย
);
$sheet ->mergeCells('A'.$tbl1.':D'.$tbl1);
$sheet->getStyle('A'.$tbl1)
->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A'.$tbl1.':D'.$tbl1+1)->getFont()->setBold(true);

$styleArray_header = [
    'font' => [ // จัดตัวอักษร
        'bold' => true, // กำหนดเป็นตัวหนา
    ],
    'alignment' => [  // จัดตำแหน่ง
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ],
    'borders' => [ // กำหนดเส้นขอบ
        'allBorders' => [ // กำหนดเส้นขอบทั้งหม
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
    'fill' => [ // กำหนดสีพื้นหลัง
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_GRADIENT_LINEAR, // รูปแบบพื้นหลัง
        'rotation' => 90, // กำหนดองศาทิศทางการไล่เฉด
        'startColor' => [ // สีที่ 1
            'argb' => 'FF3CB371',  // argb คือ Alpha rgb มี 8 ตัว หรือใช้เป็น rgb มี 6 ตัว 
        ],
        'endColor' => [ // สีที่ 2
            'argb' => 'FF2E8B57',  // argb คือ Alpha rgb มี 8 ตัว หรือใช้เป็น rgb มี 6 ตัว FFFFFF
        ],
    ],
];
$sheet->getStyle('A'.$tbl1.':D'.$tbl1+1)->applyFromArray($styleArray_header);
$styleArray_Data = [
    'borders' => [ // กำหนดเส้นขอบ
        'vertical' => [ // เส้นขอบแนวตั้งด้านใน
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
        'outline' => [ // เส้นขอบด้านนอก
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];
$sheet->getStyle('A'. $tbl1+2 .':D'.$totalRow)->applyFromArray($styleArray_Data);

//-------------------------------------------------------------ตาราง 2-----------------------------------------------------//
 
//--------------------------------------------------------sheet 2------------------------------------------------//
$newsheet = $spreadsheet->createSheet();
$newsheet->setCellValue('A1', 'สรุปรายงานประจำปี'); // กำหนดค่าใน cell A1

$arrayData = array();
$mount = array("01","02","03","04","05","06","07","08","09","10","11","12");

    $company = $table;
    // foreach ($mount as $value) {
    $result = $db->getdata_sumservice($conn,"LIMIT 2000",$company); 
    if($result && $result->rowCount()>0){  // คิวรี่ข้อมูลสำเร็จหรือไม่ และมีรายการข้อมูลหรือไม่
        // echo $result->rowCount();
        $arrayData = $result->fetchAll(PDO::FETCH_ASSOC);
        //array_push($arrayData,$result->fetchall(PDO::FETCH_ASSOC));
        $totalRow = $result->rowCount() + 2; // จำนวนแถวข้อมูลทั้งหมด
    // } 
}

// print_r($arrayData);
$newsheet->setCellValue('A1', 'สรุปรายงานประจำปี'); // กำหนดค่าใน cell A1
$newsheet->setCellValue('A2', 'รหัสสาขา'); // กำหนดค่าใน cell B1
$newsheet->setCellValue('B2', 'รหัสบริการ'); // กำหนดค่าใน cell B1
$newsheet->setCellValue('C2', 'ชื่อบริการ'); // กำหนดค่าใน cell B1
$newsheet->setCellValue('D2', 'จำนวนครั้งที่ใช้บริการ'); // กำหนดค่าใน cell B1

foreach(range('A','D') as $column) {
    $newsheet->getColumnDimension($column)->setAutoSize(true);
}
$newsheet->fromArray(
    $arrayData,  // ตัวแปร array ข้อมูล
    NULL,        // ค่าข้อมูลที่ตรงตามค่านี้ จะไม่ถูกำหนด
    'A3',         // จุดพิกัดเริ่มต้น ที่ใช้งานข้อมูล เริ่มทึ่มุมบนซ้าย  หากไม่กำหนดจะเป็น "A1" ค่าเริ่มต้น
    true // มีเพิ่มการกำหนดให้มีการเปรียบข้อมูลที่เป็นค่า null ด้วย หรือก็คือ ถ้ามีค่า null ให้นำมาเปรียบเทียบด้วย
);
$newsheet ->mergeCells('A1:D1');
$newsheet->getStyle('A1')
->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$newsheet->getStyle('A1')->getFont()->setBold(true);
$newsheet->getStyle('A2:D2')->getFont()->setBold(true);

$styleArray_header = [
    'font' => [ // จัดตัวอักษร
        'bold' => true, // กำหนดเป็นตัวหนา
    ],
    'alignment' => [  // จัดตำแหน่ง
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ],
    'borders' => [ // กำหนดเส้นขอบ
        'allBorders' => [ // กำหนดเส้นขอบทั้งหม
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
    'fill' => [ // กำหนดสีพื้นหลัง
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_GRADIENT_LINEAR, // รูปแบบพื้นหลัง
        'rotation' => 90, // กำหนดองศาทิศทางการไล่เฉด
        'startColor' => [ // สีที่ 1
            'argb' => 'FF3CB371',  // argb คือ Alpha rgb มี 8 ตัว หรือใช้เป็น rgb มี 6 ตัว 
        ],
        'endColor' => [ // สีที่ 2
            'argb' => 'FF2E8B57',  // argb คือ Alpha rgb มี 8 ตัว หรือใช้เป็น rgb มี 6 ตัว FFFFFF
        ],
    ],
];
$newsheet->getStyle('A1:D1')->applyFromArray($styleArray_header);
$styleArray_Data = [
    'borders' => [ // กำหนดเส้นขอบ
        'vertical' => [ // เส้นขอบแนวตั้งด้านใน
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
        'outline' => [ // เส้นขอบด้านนอก
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
        ],
    ],
];
$newsheet->getStyle('A2:D'.$totalRow)->applyFromArray($styleArray_Data);


//--------------------------------------------------------sheet 2------------------------------------------------//
// ส่วนของการสร้างไฟล์ excel
$writer = new Xlsx($spreadsheet);
$output_file = "hello_world2.xlsx"; // กำหนดชื่อไฟล์ excel ที่ต้องการ
$writer->setIncludeCharts(true); // กำหนดให้มี แผนภูมิในไฟล์ที่สร้าง
$writer->save($pathfile); // สร้าง excel
 
if(file_exists($pathfile)){ // ตรวจสอบว่ามีไฟล์ หรือมีการสร้างไฟล์ แล้วหรือไม่
    echo "<script>";
    echo "location.replace('../../../$pathfile');";
    echo "setTimeout(function() {alert('Download Complete!');window.close();}, 1000);";
    echo "</script>";

}
}
else{
    echo "<script>";
    echo "setTimeout(function() {alert('ไม่สามารถดาวน์โหลดไฟล์ได้');window.close();}, 1000);";
    echo "location.replace('../');";
    echo "</script>";
}
?>