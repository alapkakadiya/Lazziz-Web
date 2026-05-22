<?php
header('Content-Type: application/json');
// include("connection/connect.php");
// error_reporting(0);
// session_start();

$db = mysqli_connect("localhost:3307", "root", "", "online_rest");
//$conn = mysqli_connect("localhost:3307","root","","phpsamples");
// SELECT student_id,student_name,marks FROM tbl_marks ORDER BY rs_id
//select count() as c from users_orders
$sqlQuery = "SELECT count(dish_id) as c, FROM SELECT student_id,student_name,marks FROM tbl_marks ORDER BY student_id ORDER BY student_id";
//select * from users_orders
$result = mysqli_query($db,$sqlQuery);

$data = array();
foreach ($result as $row) {
	$data[] = $row;
}

mysqli_close($db);

echo json_encode($data);
?>