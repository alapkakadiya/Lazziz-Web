<?php
header('Content-Type: application/json');
// include("connection/connect.php");
// error_reporting(0);
// session_start();

$db = mysqli_connect("localhost:3307", "root", "", "online_rest");
//$conn = mysqli_connect("localhost:3307","root","","phpsamples");
// SELECT student_id,student_name,marks FROM tbl_marks ORDER BY student_id
//select sum(price*quantity) as c from users_orders
$sqlQuery = "select sum(price*quantity) as c from users_orders";
//select * from users_orders
$result = mysqli_query($db,$sqlQuery);

$data = array();
foreach ($result as $row) {
	$data[] = $row;
}

mysqli_close($db);

echo json_encode($data);
?>