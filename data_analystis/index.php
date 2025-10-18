<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'connect.php';
$db = new sqloperation2();
$info_branch =  $db->getsales_branch();
$info_branch = json_encode($info_branch,JSON_NUMERIC_CHECK);
$info_treatment =  $db->getsales_treatment();
$info_treatment = json_encode($info_treatment,JSON_NUMERIC_CHECK);
$info_dashboad =  $db->getsales_infodashborad();
$info_sales_mouth =  $db->getsales_mouth();
$info_sales_target = $db->getsales_target2022();
$info_contract_listing = $db->getcontact_listing();
$info_customer_sales = $db->getcustomer_sales();
$info_service_top = $db->getservice_top();
$info_daily =  $db->getdaily_sales();

$top5_service = implode(',',array_column( $db->getservice_top5(), 'sales')); 
$top5_package = implode(',',array_column($db->getpackege_top5(), 'sales')); 

$top5_service_name = implode("','",array_column( $db->getservice_top5(), 'service_name')); 

$info_actual_target =  $db->getactual_target();
$info_actual_target = json_encode($info_actual_target,JSON_NUMERIC_CHECK);
$mouth = implode(",",array_column( $info_sales_mouth, 'Month'));
$sales_mouth = implode(",",array_column( $info_sales_mouth, 'Total_Sales'));
$info_sales_target_branch =  implode("','",array_column( $info_sales_target, 'branch'));
$info_sales_target_sales =  implode(",",array_column( $info_sales_target, 'sales'));
$info_sales_target_target =  implode(",",array_column( $info_sales_target, 'target'));

$daily_mouth = implode("','",array_column( $info_daily, 'date'));
$daily_sum = implode(",",array_column($info_daily, 'sum'));

$service_type = implode("','",array_column( $info_service_top, 'service_type'));
$sevice_sales = implode(",",array_column($info_service_top, 'sales'));


// $array = array_merge($info_dashboad[0], $info_dashboad[1],$info_dashboad[2],$info_dashboad[3]);
// print_r($array);
// $b=array_flip($array);
// print_r($b);
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>::dashborad::</title>
<style>
.highcharts-figure,
.highcharts-data-table table {
  min-width: 320px;
  max-width: 100%;
  margin: 1em auto;
}

.highcharts-data-table table {
  font-family: Verdana, sans-serif;
  border-collapse: collapse;
  border: 1px solid #ebebeb;
  margin: 10px auto;
  text-align: center;
  width: 100%;
  max-width: 500px;
}

.highcharts-data-table caption {
  padding: 1em 0;
  font-size: 1.2em;
  color: #555;
}

.highcharts-data-table th {
  font-weight: 600;
  padding: 0.5em;
}

.highcharts-data-table td,
.highcharts-data-table th,
.highcharts-data-table caption {
  padding: 0.5em;
}

.highcharts-data-table thead tr,
.highcharts-data-table tr:nth-child(even) {
  background: #f8f8f8;
}

.highcharts-data-table tr:hover {
  background: #f1f7ff;
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/data.js"></script>
<script src="https://code.highcharts.com/modules/drilldown.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">


</head>
<body>

<div class="container-md">
   <div class="row">
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">annual sales</h5>
                                        <div class="metric-value d-inline-block">
                                            <h5 class="mb-1"><?=$info_dashboad["Sales"].' THB'?></h5>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <!-- <span><i class="fa fa-fw fa-arrow-up"></i></span><span>5.86%</span> -->
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue"></div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">Sales/Customers (Annual)</h5>
                                        <div class="metric-value d-inline-block">
                                            <h5 class="mb-1"><?=$info_dashboad["Custome_sales"].' THB'?></h5>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <!-- <span><i class="fa fa-fw fa-arrow-up"></i></span><span>-5.86%</span> -->
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue2"></div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">Sales Branch Max</h5>
                                        <div class="metric-value d-inline-block">
                                            <h5 class="mb-1"><?=$info_dashboad["max_branch"].' THB'?></h5>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-primary font-weight-bold">
                                            <!-- <span>N/A</span> -->
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue3"></div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">Sales Branch Min</h5>
                                        <div class="metric-value d-inline-block">
                                            <h5 class="mb-1"><?=$info_dashboad["min_branch"].' THB'?></h5>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-secondary font-weight-bold">
                                            <!-- <span>-2.00%</span> -->
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue4"></div>
                                </div>
                            </div>
                        </div>
  <div class="row">
    <div class="col-sm">
      <div class="card">
        <div class="card-header">
        ยอดขายต่อสาขา
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container"></div>
          </figure>
        </div>
      </div>
    </div>
    <div class="col-sm">
      <div class="card">
        <div class="card-header">
        ยอดขายแต่ละทรีทเมนท์
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container2"></div>
          </figure>
        </div>
      </div>
    </div>
     <div class="col-sm">
      <div class="card">
        <div class="card-header">
        ยอดขายต่อปี
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container3"></div>
          </figure>
        </div>
      </div>
    </div>
  </div>
    <div class="row">
     <div class="col-sm">
      <div class="card">
        <div class="card-header">
        ยอดขายบริการ / ยอดขายโปรโมชัน
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container7"></div>
          </figure>
        </div>
      </div>
    </div>
    <div class="col-sm">
     <div class="card">
        <div class="card-header">
        รายงานเงินรับ ประจำเดือน กันยายน
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container8"></div>
          </figure>
        </div>
      </div>
</div>
  </div>
  <div class="row">
    <div class="col-sm">
      <div class="card">
        <div class="card-header">
        ยอดขายต่อสาขาเทียบเป้า
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container4"></div>
          </figure>
        </div>
      </div>
    </div>
<div class="col-sm">
      <div class="card">
        <div class="card-header">
        ยอดขายจริงเทียบเป้า
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container5"></div>
          </figure>
        </div>
      </div>
    </div>
<div class="col-sm">
      <div class="card">
        <div class="card-header">
        ยอดขายประเภททรีตเมนท์
        </div>
        <div class="card-body">
          <figure class="highcharts-figure">
            <div id="container6"></div>
          </figure>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
     <div class="col-sm">
      <div class="card">
        <div class="card-header">
        รายการยอดขายจริง
        </div>
        <div class="card-body">
         <table id="contract_sales" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>date</th>
                <th>branch</th>
                <th>contract_id</th>
                <th>service_name</th>
                <th>service_type</th>
                <th>customer_name</th>
                <th>total</th>
            </tr>
        </thead>
       <tbody>
       </tbody>
    </table>
        </div>
      </div>
    </div>
    <div class="col-sm">
      <div class="card">
        <div class="card-header">
        รายได้ต่อลูกค้า
        </div>
        <div class="card-body">
        <table id="customer_sales" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>customer_id</th>
                <th>customer_name</th>
                <th>sales</th>
                <th>status</th>
            </tr>
        </thead>
        <tbody>
          <?php foreach($info_customer_sales as $row)  {?>
            <tr>
              <td><?=$row["customer_id"]?></td>
              <td><?=$row["customer_name"]?></td>
              <td><?=number_format($row["sales"])?></td>
               <td><?=$row["status"]?></td>
            </tr>
          <?php } ?>
        </tbody>
    </table>
        </div>
      </div>
    </div>
</div>


</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>


<script>
  $(document).ready( function () {
    $('#contract_sales').DataTable({
        order: [[0, 'desc']],
         scrollX: true,
           "processing": true,
            "serverSide": true,
            //"bPaginate"  : false,
            "ajax": {
                'url':'data_analystis/server-site/server_processing.php',
                'type': 'POST'
            },
    });

} );
    // });
 $(document).ready( function () {
    $('#customer_sales').DataTable({
        order: [[2, 'desc']],
         scrollX: true,
    });
} );
    // Create the chart
Highcharts.chart('container', {
  chart: {
    type: 'pie'
  },
  title: {
    text: 'ยอดขายต่อสาขา'
  },
  subtitle: {
    text: 'สามารถดูรายละเอียดได้ที่ (suc_detail)'
  },

  accessibility: {
    announceNewData: {
      enabled: true
    },
    point: {
      valueSuffix: '%'
    }
  },

  plotOptions: {
    series: {
      dataLabels: {
        enabled: true,
        format: '{point.name}: {point.y:.1f}%'
      }
    }
  },

  tooltip: {
    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> of total<br/>'
  },

  series: [
    {
      name: "Branch",
      colorByPoint: true,
      data: <?=$info_branch?>
    }
  ],
  drilldown: {
    series: [
      {
        name: "PK",
        id: "PK",
        data: [
          [
            "SM+SS+SD",
            0.1
          ],
          [
            "MegaLift",
            1.3
          ],
          [
            "EmSculp",
            53.02
          ],
          [
            "Premium Slim S Shape",
            1.4
          ],
          [
            "BSS",
            0.88
          ],
          [
            "Cyclone",
            0.56
          ],
          [
            "BS",
            0.45
          ],
          [
            "S4D1",
            0.49
          ],
          [
            "BSC",
            0.32
          ],
          [
            "Organic Detox",
            0.29
          ],
          [
            "Perfect Reborn",
            0.79
          ],
          [
            "Special fitting",
            0.18
          ],
          [
            "Deep Fat Break Down",
            0.13
          ],
          [
            "SMU",
            2.16
          ],
          [
            "CoolLoss",
            0.13
          ],
          [
            "TSC",
            0.11
          ],
          [
            "MTM",
            0.17
          ],
          [
            "Magnetic Muscle",
            0.26
          ]
        ]
      },
      {
        name: "Firefox",
        id: "Firefox",
        data: [
          [
            "v58.0",
            1.02
          ],
          [
            "v57.0",
            7.36
          ],
          [
            "v56.0",
            0.35
          ],
          [
            "v55.0",
            0.11
          ],
          [
            "v54.0",
            0.1
          ],
          [
            "v52.0",
            0.95
          ],
          [
            "v51.0",
            0.15
          ],
          [
            "v50.0",
            0.1
          ],
          [
            "v48.0",
            0.31
          ],
          [
            "v47.0",
            0.12
          ]
        ]
      },
      {
        name: "Internet Explorer",
        id: "Internet Explorer",
        data: [
          [
            "v11.0",
            6.2
          ],
          [
            "v10.0",
            0.29
          ],
          [
            "v9.0",
            0.27
          ],
          [
            "v8.0",
            0.47
          ]
        ]
      },
      {
        name: "Safari",
        id: "Safari",
        data: [
          [
            "v11.0",
            3.39
          ],
          [
            "v10.1",
            0.96
          ],
          [
            "v10.0",
            0.36
          ],
          [
            "v9.1",
            0.54
          ],
          [
            "v9.0",
            0.13
          ],
          [
            "v5.1",
            0.2
          ]
        ]
      },
      {
        name: "Edge",
        id: "Edge",
        data: [
          [
            "v16",
            2.6
          ],
          [
            "v15",
            0.92
          ],
          [
            "v14",
            0.4
          ],
          [
            "v13",
            0.1
          ]
        ]
      },
      {
        name: "Opera",
        id: "Opera",
        data: [
          [
            "v50.0",
            0.96
          ],
          [
            "v49.0",
            0.82
          ],
          [
            "v12.1",
            0.14
          ]
        ]
      }
    ]
  }
});

Highcharts.chart('container2', {
  chart: {
    type: 'pie'
  },
  title: {
    text: 'ทรีทเมนท์ขายดี'
  },
  subtitle: {
    text: 'สามารถดูรายละเอียดได้ที่ (suc_detail)'
  },

  accessibility: {
    announceNewData: {
      enabled: true
    },
    point: {
      valueSuffix: '%'
    }
  },

  plotOptions: {
    series: {
      dataLabels: {
        enabled: true,
        format: '{point.name}: {point.y:.1f}%'
      }
    }
  },

  tooltip: {
    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.2f}%</b> of total<br/>'
  },

  series: [
    {
      name: "Branch",
      colorByPoint: true,
      data: <?=$info_treatment?>
    }
  ],
  drilldown: {
    series: [
      {
        name: "PK",
        id: "PK",
        data: [
          [
            "SM+SS+SD",
            0.1
          ],
          [
            "MegaLift",
            1.3
          ],
          [
            "EmSculp",
            53.02
          ],
          [
            "Premium Slim S Shape",
            1.4
          ],
          [
            "BSS",
            0.88
          ],
          [
            "Cyclone",
            0.56
          ],
          [
            "BS",
            0.45
          ],
          [
            "S4D1",
            0.49
          ],
          [
            "BSC",
            0.32
          ],
          [
            "Organic Detox",
            0.29
          ],
          [
            "Perfect Reborn",
            0.79
          ],
          [
            "Special fitting",
            0.18
          ],
          [
            "Deep Fat Break Down",
            0.13
          ],
          [
            "SMU",
            2.16
          ],
          [
            "CoolLoss",
            0.13
          ],
          [
            "TSC",
            0.11
          ],
          [
            "MTM",
            0.17
          ],
          [
            "Magnetic Muscle",
            0.26
          ]
        ]
      },
      {
        name: "Firefox",
        id: "Firefox",
        data: [
          [
            "v58.0",
            1.02
          ],
          [
            "v57.0",
            7.36
          ],
          [
            "v56.0",
            0.35
          ],
          [
            "v55.0",
            0.11
          ],
          [
            "v54.0",
            0.1
          ],
          [
            "v52.0",
            0.95
          ],
          [
            "v51.0",
            0.15
          ],
          [
            "v50.0",
            0.1
          ],
          [
            "v48.0",
            0.31
          ],
          [
            "v47.0",
            0.12
          ]
        ]
      },
      {
        name: "Internet Explorer",
        id: "Internet Explorer",
        data: [
          [
            "v11.0",
            6.2
          ],
          [
            "v10.0",
            0.29
          ],
          [
            "v9.0",
            0.27
          ],
          [
            "v8.0",
            0.47
          ]
        ]
      },
      {
        name: "Safari",
        id: "Safari",
        data: [
          [
            "v11.0",
            3.39
          ],
          [
            "v10.1",
            0.96
          ],
          [
            "v10.0",
            0.36
          ],
          [
            "v9.1",
            0.54
          ],
          [
            "v9.0",
            0.13
          ],
          [
            "v5.1",
            0.2
          ]
        ]
      },
      {
        name: "Edge",
        id: "Edge",
        data: [
          [
            "v16",
            2.6
          ],
          [
            "v15",
            0.92
          ],
          [
            "v14",
            0.4
          ],
          [
            "v13",
            0.1
          ]
        ]
      },
      {
        name: "Opera",
        id: "Opera",
        data: [
          [
            "v50.0",
            0.96
          ],
          [
            "v49.0",
            0.82
          ],
          [
            "v12.1",
            0.14
          ]
        ]
      }
    ]
  }
});
Highcharts.chart('container3', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'เปรียบเทียบยอดขายประจำเดือน'
    },
    subtitle: {
        text: 'ดูรายละเอียดเพิ่มได้ที่นี่'
    },
    xAxis: {
        categories: [
            <?=$mouth?>
        ],
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'ยอดขาย (M)'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:,.1f} m</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [{
        name: 'sales',
        data: [<?=$sales_mouth?>]

    }]
});
Highcharts.chart('container4', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'เปรียบเทียบยอดขายของสาขาเทียบเป้ายอดขายประจำปี'
    },
    subtitle: {
        text: 'ดูรายละเอียดเพิ่มได้ที่นี่'
    },
    xAxis: {
        categories: [
            '<?=$info_sales_target_branch?>',
        ],
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'ยอดขาย (M)'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:,.1f} m</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [{
        name: 'sales',
        data: [<?=$info_sales_target_sales?>]

    },
  {
        name: 'target',
        data: [<?=$info_sales_target_target?>]

    }]
});
Highcharts.chart('container5', {
  chart: {
    type: 'pie'
  },
  title: {
    text: 'ยอดขายเทียบเป้า'
  },
  subtitle: {
    text: 'สามารถดูรายละเอียดได้ที่ (suc_detail)'
  },

  accessibility: {
    announceNewData: {
      enabled: true
    },
    point: {
      valueSuffix: '%'
    }
  },

  plotOptions: {
    series: {
      dataLabels: {
        enabled: true,
        format: '{point.name}: {point.y:.1f}%'
      }
    }
  },

  tooltip: {
    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:,.1f}%</b> of total<br/>'
  },

  series: [
    {
      name: "Branch",
      colorByPoint: true,
      data: <?=$info_actual_target?>
    //    dataLabels: {
    //             enabled: true,
    //             formatter: function() {
    //                 return '$'+ Highcharts.numberFormat(this.y, 0);
    //             }
    // }
  }
  ],
  });
  Highcharts.chart('container6', {
    chart: {
        type: 'bar'
    },
    title: {
        text: 'Stacked bar chart'
    },
    xAxis: {
        categories: ['<?=$service_type?>']
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Total fruit consumption'
        }
    },
    legend: {
        reversed: true
    },
      plotOptions: {
          series: {
            stacking: 'normal'
        }
        // line: {
        //     dataLabels: {
        //         enabled: true
        //     },
        //     enableMouseTracking: false
        // }
    },
    series: [{
        name: 'เงินได้',
        data: [<?=$sevice_sales?>]
    }]
});
Highcharts.chart('container7', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'เปรียบเทียบยอดขายของสาขาเทียบเป้ายอดขายประจำปี'
    },
    subtitle: {
        text: 'ดูรายละเอียดเพิ่มได้ที่นี่'
    },
    xAxis: {
        categories: [
            '<?=$top5_service_name?>'
        ],
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'ยอดขาย (M)'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:,.1f} m</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [{
        name: 'service',
        data: [<?=$top5_service?>]

    },
  {
        name: 'promotion',
        data: [<?=$top5_package?>]

    }]
});
Highcharts.chart('container8', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'รายงานเงินรับ'
    },
    subtitle: {
        text: 'ดูรายละเอียดเพิ่มได้ที่นี่'
    },
    xAxis: {
        categories: [
            '<?=$daily_mouth?>'
        ],
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'ยอดขาย (M)'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:,.1f} m</b></td></tr>',
        footerFormat: '</table>',
       shared: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [{
        name: 'sales',
        data: [<?=$daily_sum?>]

    }]
});
</script>