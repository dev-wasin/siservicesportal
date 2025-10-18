<?php
 include '../dbconfig/config.php';

 $table = $_GET["table"];
 $db = new sqloperation();
 $conn = $db->connect();
 $result = $db->getdata($conn,$table); 

echo "<div class='table-responsive'>";
echo "<table id='example' class='table table-striped table-bordered second' style='width:100%'>";
echo "<thead><tr><th>Date</th><th>Branch</th><th>Service</th><th>costomer name</th><th>total(bath)</th></tr></thead><div id='tabledata'></div></table>";
echo "<tbody>";
    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $date = $row["Date"];
        $branch = $row["Branch"];
        $servicename = $row["ServiceName"];
        $customername = $row["CustomerName"];
        $Total_AFVAT = $row["Total_AFVAT"];
echo "<tr>";
echo "<td>$date</td>";
echo "<td>$branch</td>";
echo "<td>$servicename</td>";
echo "<td>$customername</td>";
echo "<td>$Total_AFVAT</td>";
    }
echo "</tr>";
echo "</tbody>";
echo "</table>";
?>