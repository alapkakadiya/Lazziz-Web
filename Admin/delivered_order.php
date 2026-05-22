<?php
include("connection/connect.php");
error_reporting(0);
session_start();
//UPDATE users_orders SET d_id='".$_GET['order_del']."' WHERE id=2

// sending query
$query = "UPDATE users_orders_master SET d_id='".$_GET['order_del']."', view='Assign' WHERE o_id= '".$_GET['order_id']."'";
mysqli_query($db,$query);
$update_query = "UPDATE deliveryboy SET status='Assign' WHERE d_id='".$_GET['order_del']."'";
mysqli_query($db,$update_query);
header("location:all_orders.php");  

?>
