<?php

require 'library/excel/vendor/autoload.php';
require_once("dbconfig/config.php");
 
$db = new sqloperation();
$conn = $db->connect();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
 
use PhpOffice\PhpSpreadsheet\Settings;
Settings::setChartRenderer(\PhpOffice\PhpSpreadsheet\Chart\Renderer\JpGraph::class);
 
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;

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

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet(); 

//--------------------------------------------------------table1-------------------------------------------------//
$arrayData = array();
$mount = array("01","02","03","04","05","06","07","08","09","10","11","12");

    $company = $table;
    foreach ($mount as $value) {
    $result = $db->getdatasum_site($conn,$value,$company); 
    if($result && $result->rowCount()>0){  
        array_push($arrayData,$result->fetch(PDO::FETCH_ASSOC));
        $totalRow = $result->rowCount();
    } 
}
$totalRow = $totalRow + 1;
$sheet->setCellValue('A1', 'สรุปรายงานประจำปี'); 
$sheet->setCellValue('A2', 'เดือน'); 
$sheet->setCellValue('B2', 'มูลค่าสินค้าหรือบริการ');
$sheet->setCellValue('C2', 'จำนวนเงินภาษีมูลค่าเพิ่ม');
$sheet->setCellValue('D2', 'มูลค่ารวมสุทธิ'); 

$sheet->setCellValue('A3', 'มกราคม'); 
$sheet->setCellValue('A4', 'กุมภาพันธ์'); 
$sheet->setCellValue('A5', 'มีนาคม'); 
$sheet->setCellValue('A6', 'เมษายน');
$sheet->setCellValue('A7', 'พฤษภาคม'); 
$sheet->setCellValue('A8', 'มิถุนายน'); 
$sheet->setCellValue('A9', 'กรกฏาคม');
$sheet->setCellValue('A10', 'สิงหาคม'); 
$sheet->setCellValue('A11', 'กันยายน'); 
$sheet->setCellValue('A12', 'ตุลาคม'); 
$sheet->setCellValue('A13', 'พฤศจิกายน'); 
$sheet->setCellValue('A14', 'ธันวาคม'); 
$sheet->setCellValue('A15', 'รวมรายได้ประจำปี'); 

$sheet->getStyle('B3:D14')
->getNumberFormat()
->setFormatCode( \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

foreach(range('A','D') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}
$sheet->fromArray(
    $arrayData,  
    NULL,      
    'B3',      
    true 
);
$sheet ->mergeCells('A1:D1');
$sheet->getStyle('A1')
->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A1')->getFont()->setBold(true);
$sheet->getStyle('B2:D2')->getFont()->setBold(true);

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
$sheet->getStyle('A2:D15')->applyFromArray($styleArray_Data);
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
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, 'Worksheet!$D$3:$D$14', null, 12),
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
 
$legend = new Legend(Legend::POSITION_TOP, null, false); 

$title = new Title('ยอดรายได้ปี 2021 ('.$company.')');

$yAxisLabel = new Title('จำนวน (หน่วย:ล้าน)'); // ข้อความอธิบายกำกับแกน Y
 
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
 
$chart->setTopLeftPosition('H2');
$chart->setBottomRightPosition('P19');
 
$sheet->addChart($chart);
 
//--------------------------------------------------------table1-------------------------------------------------//
 

//--------------------------------------------------------table2-------------------------------------------------//
$arrayData = array();
$company = $table;
$result = $db->getdatasum_sumsite($conn,$value,$company); 
    if($result && $result->rowCount()>0){  
        $arrayData = $result->fetchAll(PDO::FETCH_ASSOC);
        $totalRow2 = $result->rowCount(); 
    }
$Last_table2 = $totalRow2 + 21;
$sheet->setCellValue('A17', 'สรุปข้อมูลลูกค้าประจำปี'); // กำหนดค่าใน cell A1
$sheet->setCellValue('A18', 'รหัสสาขา'); // กำหนดค่าใน cell B1
$sheet->setCellValue('B18', 'ชื่อสาขา'); // กำหนดค่าใน cell B1
$sheet->setCellValue('C18', 'มูลค่าสินค้าหรือบริการ'); // กำหนดค่าใน cell B1
$sheet->setCellValue('D18', 'จำนวนเงินภาษีมูลค่าเพิ่ม'); // กำหนดค่าใน cell B1
$sheet->setCellValue('E18', 'มูลค่ารวมสุทธิ'); // กำหนดค่าใน cell B1

foreach(range('A','E') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}
$sheet->fromArray(
    $arrayData,  // ตัวแปร array ข้อมูล
    NULL,        // ค่าข้อมูลที่ตรงตามค่านี้ จะไม่ถูกำหนด
    'A19',         // จุดพิกัดเริ่มต้น ที่ใช้งานข้อมูล เริ่มทึ่มุมบนซ้าย  หากไม่กำหนดจะเป็น "A1" ค่าเริ่มต้น
    true // มีเพิ่มการกำหนดให้มีการเปรียบข้อมูลที่เป็นค่า null ด้วย หรือก็คือ ถ้ามีค่า null ให้นำมาเปรียบเทียบด้วย
);

$sheet ->mergeCells('A17:E17');
$sheet->getStyle('A17:E17')
->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A17:E18')->getFont()->setBold(true);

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
$sheet->getStyle('A17:E17')->applyFromArray($styleArray_header);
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
$sheet->getStyle('A19:E'.$Last_table2)->applyFromArray($styleArray_Data);

//--------------------------------------------------------table3-------------------------------------------------//

//--------------------------------------------------------table2-------------------------------------------------//
$arrayData = array();
$arrayData2 = array();
$arrayData3 = array();
$company = $table;
$result = $db->getdatasum_sumcus($conn,$value,$company); 
    if($result && $result->rowCount()>0){ 

        $arrayData = $result->fetchAll(PDO::FETCH_ASSOC);
        foreach($arrayData as $value2) {
            array_push($arrayData2,$value2[3]);
        }
        $totalRow3 = $result->rowCount(); 
    } 
$arrayData3 = array_chunk(array_count_values($arrayData2),1);
// print_r($arrayData3);
$arrayData2 = array_chunk(array_unique($arrayData2), 1);
$sheet->setCellValue('A'.$Last_table2, 'สรุปข้อมูลลูกค้าประจำปี'); // กำหนดค่าใน cell A1
$sheet->setCellValue('A'.$Last_table2 + 1, 'รหัสลูกค้า'); // กำหนดค่าใน cell B1
$sheet->setCellValue('B'.$Last_table2 + 1, 'ชื่อ-นามสกุลลูกค้า'); // กำหนดค่าใน cell B1
$sheet->setCellValue('C'.$Last_table2 + 1, 'จำนวนครั้งที่ใช้บริการ'); // กำหนดค่าใน cell B1
$sheet->setCellValue('D'.$Last_table2 + 1, 'จำนวนครั้งที่เข้ารับบริการ'); // กำหนดค่าใน cell B1
$sheet->setCellValue('E'.$Last_table2 + 1, 'จำนวนที่ลูกค้าเข้าใช้บริการรายคน(รวม)'); // กำหนดค่าใน cell B1
$sheet->setCellValue('D'.$Last_table2, 'สรุปจำนวนลูกค้าเข้าใช้บริการประจำปี'); // กำหนดค่าใน cell A1

foreach(range('A','E') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}
$sheet->fromArray(
    $arrayData,  
    NULL,        
    'A'.$Last_table2 + 2,       
    true
);
$sheet->fromArray(
    $arrayData2,  
    NULL,        
    'D'.$Last_table2 + 2,         
    true 
);
$sheet->fromArray(
    $arrayData3, 
    NULL,       
    'E'.$Last_table2 + 2,       
    true 
);

$sheet->mergeCells('A'.$Last_table2.':C'.$Last_table2);
$sheet->mergeCells('D'.$Last_table2.':E'.$Last_table2);
$sheet->getStyle('A'.$Last_table2.':E'.$Last_table2)
->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A'.$Last_table2.':E'.$Last_table2)->getFont()->setBold(true);
$sheet->getStyle('B'.$Last_table2 +1 .':E'.$Last_table2+1)->getFont()->setBold(true);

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
$sheet->getStyle('A'.$Last_table2.':C'.$Last_table2)->applyFromArray($styleArray_header);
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
$sheet->getStyle('A'.$Last_table2.':E'.$totalRow3)->applyFromArray($styleArray_Data);

$dataSeriesLabels = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$25', null, 1), // 2016
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$26', null, 1), // 2017
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$27', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$28', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$29', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$30', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$31', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$32', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$33', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$34', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$35', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$36', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$37', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$38', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$39', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$40', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$41', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$42', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$43', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$44', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$45', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$46', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$47', null, 1), // 2018
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$48', null, 1), // 2018
];
// กำหนด ข้อความสำหรับแกน x ในที่นี้จะใช้ ข้อมูลที่เป็นการระบุ ไตรมาส จาก Q1 - Q4
//     ชนิดข้อมูล DATASERIES_TYPE_STRING | DATASERIES_TYPE_NUMBER
//     พิกัด cell อ้างอิงข้อมูล
//     การจัดรูปแบบข้อมูล
//     จำนวนจุดในชุดข้อมูล ในที่นี้คือ 1 คือ ปีนั้นๆ
//     ค่าข้อมูล ในที่นี้ไม่มีการกำหนด เป็น array ค่าว่างเป็นค่าเริ่มต้น
//     ข้อมูล marker ในที่นี้ไม่มีการกำหนด ใช้ค่าเริ่มต้นเป็น null
$xAxisTickValues = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, 'Worksheet!$D$25:$D$48', null, 23), // Q1 to Q4
];
// กำหนด ค่าของแต่ละชุดข้อมูล ที่จะสร้างแผนภูมิ ซึ่งประกอบด้วยค่าต่างๆ ในที่นี้คือชุดข้อมูลของแต่ละปี
//     ชนิดข้อมูล DATASERIES_TYPE_STRING | DATASERIES_TYPE_NUMBER
//     พิกัด cell อ้างอิงข้อมูล
//     การจัดรูปแบบข้อมูล
//     จำนวนจุดในชุดข้อมูล ในที่นี้คือ 1 คือ ปีนั้นๆ
//     ค่าข้อมูล ในที่นี้ไม่มีการกำหนด เป็น array ค่าว่างเป็นค่าเริ่มต้น
//     ข้อมูล marker ในที่นี้ไม่มีการกำหนด ใช้ค่าเริ่มต้นเป็น null
$dataSeriesValues = [
    new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, 'Worksheet!$E$25:$E$48', null, 23),
];
// ปรับแต่งเพิ่มเติม กำหนดขนาดเส้นของ ข้อมูลปีสุดท้าย ปี 2018
// $dataSeriesValues[2]->setLineWidth(60000);
 
// สร้างชุดข้อมูล ที่จะใช้สร้างแผนภูมิ
$series = new DataSeries(
    DataSeries::TYPE_BARCHART, // ประเภทของแผนภูมิ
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
$title = new Title('จำนวนลูกค้าที่ใช้งาน'); // หัวข้อแผนภูมิ
// $xAxisLabel = new Title('xxxxx'); // ข้อความอธิบายกำกับแกน X // (ถ้ามี)
$yAxisLabel = new Title('จำนวนลูกค้าที่เข้าใช้งานรายคน'); // ข้อความอธิบายกำกับแกน Y
 
// สร้างแผนภูมิ โดยใช้ค่าต่างๆ จากตัวแปรที่กำหนด 
$chart = new Chart(
    'chart1', // กำหนดชื่อ
    $title, // กำหนดชื่อเรื่องหรือหัวข้อกำกับ
    $legend, // ตำแหน่งคำอธิบายของชุดข้อมูล 
    $plotArea, // พิกัดพื้นที่ชุดข้อมูล
    true, // กำหนดให้แสดงแผนภูมิ
    0, // กำหนดหากเป็นค่าว่าง ให้ใช้ค่านี้แทน ในที่นี้คือ 0
    new Title("จำนวนครั้งที่รับบริการ"),  // ข้อความอธิบายกำกับแกน X ในที่นี้ไม่มีกำหนด
    $yAxisLabel  // ข้อความอธิบายกำกับแกน Y
);

// กำหนดพิกัดมุมบนซ้าย และมุมล่างขวา เป็นพื้นที่สำหรับแสดงแผนภูมิ
$chart->setTopLeftPosition('H25');
$chart->setBottomRightPosition('P47');
// $chart->setsty
// เพิ่มแผนภูมิ ไปในแผ่นงาน
$sheet->addChart($chart);
 
//--------------------------------------------------------table2-------------------------------------------------//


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