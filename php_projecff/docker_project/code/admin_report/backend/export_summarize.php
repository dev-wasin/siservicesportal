<?php

require 'library/excel/vendor/autoload.php';

require_once("dbconfig/config.php");
 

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
 
\PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder( new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder() );

$db = new sqloperation();
$conn = $db->connect();
$dir = date('Y-m-d');
$file = $dir.'_'.$table.'.xlsx';
$pathfile = './fileexport/'.$dir.'/'.$file;
if(file_exists('./fileexport/'.$dir.'/'.$file) && !empty($table)){
    echo "<script>";
    echo "location.replace('../../../$pathfile');";
    echo "setTimeout(function() {alert('Download Complete!');window.close();}, 1000);";
    echo "</script>";
   // echo $pathfile;
}
else if(!empty($table)){
    if(!file_exists('./fileexport/'.$dir))
        mkdir("./fileexport/".$dir, 0777);

$spreadsheet = new Spreadsheet(); // สร้าง speadsheet object
$sheet = $spreadsheet->getActiveSheet(); // กำหนดการทำงานที่่แผ่นงานปัจจุบัน
$arrayData = array();
$mount = array("01","02","03","04","05","06","07","08","09","10","11","12");
    $company = $table;
    foreach ($mount as $value) {
    $result = $db->getdatasum($conn,$value,$company); 
    if($result && $result->rowCount()>0){  
        array_push($arrayData,$result->fetch(PDO::FETCH_ASSOC));
        $totalRow = $result->rowCount(); 
    } 
}

$sheet->setCellValue('A1', 'สรุปรายงานประจำปี'); // กำหนดค่าใน cell A1
$sheet->setCellValue('A2', 'เดือน'); // กำหนดค่าใน cell B1
$sheet->setCellValue('B2', 'ราคาขาย'); // กำหนดค่าใน cell B1
$sheet->setCellValue('C2', 'ราคาก่อน VAT'); // กำหนดค่าใน cell B1
$sheet->setCellValue('D2', 'ราคาหลัง VAT'); // กำหนดค่าใน cell B1
$sheet->setCellValue('E2', 'ราคารวมก่อน VAT'); // กำหนดค่าใน cell B1
$sheet->setCellValue('F2', 'ราคารวมหลัง VAT'); // กำหนดค่าใน cell B1

$sheet->setCellValue('A3', 'มกราคม'); // กำหนดค่าใน cell A1
$sheet->setCellValue('A4', 'กุมภาพันธ์'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A5', 'มีนาคม'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A6', 'เมษายน'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A7', 'พฤษภาคม'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A8', 'มิถุนายน'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A9', 'กรกฏาคม'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A10', 'สิงหาคม'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A11', 'กันยายน'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A12', 'ตุลาคม'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A13', 'พฤศจิกายน'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A14', 'ธันวาคม'); // กำหนดค่าใน cell B1
$sheet->setCellValue('A15', 'รวมรายได้ประจำปี'); // กำหนดค่าใน cell B1
$sheet->getStyle('B3:F14') // จำนวนแถวทั้งหมด + จำนวนแถวที่เป็นหัวข้อ
->getNumberFormat()
->setFormatCode( \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

foreach(range('A','F') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}
$sheet->fromArray(
    $arrayData,  // ตัวแปร array ข้อมูล
    NULL,        // ค่าข้อมูลที่ตรงตามค่านี้ จะไม่ถูกำหนด
    'B3',         // จุดพิกัดเริ่มต้น ที่ใช้งานข้อมูล เริ่มทึ่มุมบนซ้าย  หากไม่กำหนดจะเป็น "A1" ค่าเริ่มต้น
    true // มีเพิ่มการกำหนดให้มีการเปรียบข้อมูลที่เป็นค่า null ด้วย หรือก็คือ ถ้ามีค่า null ให้นำมาเปรียบเทียบด้วย
);
$sheet ->mergeCells('A1:F1');
$sheet->getStyle('A1')
->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1')->getFont()->setBold(true);
$sheet->getStyle('B2:F2')->getFont()->setBold(true);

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
$sheet->getStyle('A1:F1')->applyFromArray($styleArray_header);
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
$sheet->getStyle('A2:F15')->applyFromArray($styleArray_Data);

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
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$13', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$14', null, 1), // 2018
];

$xAxisTickValues = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$A$3:$A$14', null, 12), // Q1 to Q4
];

$dataSeriesValues = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, 'Worksheet!$F$3:$F$14', null, 12),
];

$series = new DataSeries(
    DataSeries::TYPE_LINECHART, // ประเภทของแผนภูมิ
    DataSeries::GROUPING_STANDARD, // การจัดกลุ่มข้อมูล 
    range(0, count($dataSeriesValues) - 1), // ลำดับข้อมูล เรียงจาก array 0 - 2
    $dataSeriesLabels, // ชื่อกำกับชุดข้อมูล 
    $xAxisTickValues, // ข้อความสำหรับแกน x
    $dataSeriesValues        // ค่าข้อมูล
);

$plotArea = new PlotArea(null, [$series]);
 
// กำหนดคำอธิบายของแผนภูมิ และการจัดตำแหน่งคำอธิบาย
$legend = new Legend(Legend::POSITION_TOP, null, false);

$title = new Title('ยอดรายได้ปี 2021 ('.$company.')'); // หัวข้อแผนภูมิ

$yAxisLabel = new Title('จำนวน (หน่วย:ล้าน)'); // ข้อความอธิบายกำกับแกน Y
 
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
    echo "location.replace('/');";
    echo "</script>";
    //echo "error";
}
?>