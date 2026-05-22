<?php

//fetch_data.php

include('database_connection.php');
//include("connection/connect.php");
error_reporting(0);
session_start();

if(isset($_POST["action"]))
{
	$query = "
		SELECT * FROM   dishes  where price BETWEEN '".$_POST["minimum_price"]."' AND '".$_POST["maximum_price"]."'
		";
	if(isset($_POST["brand"]))
	{
		$brand_filter = implode("','", $_POST["brand"]);
		$query .= "
		 AND title IN('".$brand_filter."')
		";
	}
	

	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	$total_row = $statement->rowCount();
	$output = '';
	if($total_row > 0)
	{
		foreach($result as $row)
		{
			$output .= '
			<div class="col-sm-4 col-lg-3 col-md-3">
				<div style="border:2px solid #ccc; border-radius:5px; padding:16px; margin-bottom:16px; height:450px;">
				<div class="image-wrap">
                                    <figure><img src="Restaurant_admin/Res_img/dishes/'.$row['img'].'" alt="Restaurant logo"></figure>
                                </div>
					
					<p align="center"><strong><a href="#">'. $row['title'] .'</a></strong></p>
					<h4 style="text-align:center;" class="text-danger" >'. $row['price'] .'</h4>
					<p>Camera : @3 MP<br />
					 Brand : Nirma <br />
					 RAM : 5gb GB<br />
					 Storage : 2 GB </p>
				</div>

			</div>
			';
			//<p>Camera : '. $row['product_camera'].' MP<br />
					// Brand : '. $row['product_brand'] .' <br />
					// RAM : '. $row['product_ram'] .' GB<br />
					// Storage : '. $row['product_storage'] .' GB </p>
		}
	}
	else
	{
		$output = '<h3>No Data Found</h3>';
	}
	echo $output;
}

?>