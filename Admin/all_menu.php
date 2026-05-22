<!DOCTYPE php>
<?php
include("connection/connect.php");
error_reporting(0);
session_start();



/******** pie chart */

$data_Pie = array();
$sqlQuery = "select * from dishes";
$result = mysqli_query($db,$sqlQuery); 
while($rows2=mysqli_fetch_array($result))
{
     $dish = $rows2['dish_id'];
     $sql1 = "select count(dish_id) as c from users_orders where dish_id={$dish} GROUP BY users_orders.dish_id";
     $sql2 = "select count(o_id) as o from users_orders_master";
     
     $res1 = mysqli_query($db,$sql1); 
     $row1 = mysqli_fetch_array($res1);
     $res2 = mysqli_query($db,$sql2); 
     $row2 = mysqli_fetch_array($res2);
     $val =  $row1['c'];
     $oid =  $row2['o'];
     $per = (($val/$oid) * 100);

    $d = array("label"=>$rows2['title'], "y"=>$per);
    array_push($data_Pie, $d);
    
}

 

?>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css" />
    <link rel="stylesheet" href="assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="assets/images/favicon.png" />

    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">



<script>
window.onload = function() {
 
 
var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	title: {
		text: "Percentage of food intake"
	},
	// subtitles: [{
	// 	text: "November 2017"
	// }],
	data: [{
		type: "pie",
		yValueFormatString: "#,##0.00\"%\"",
		indexLabel: "{label} ({y})",
		dataPoints: <?php echo json_encode($data_Pie, JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();
 
}
</script>
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.php -->
        <?php include("title.php"); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.php -->
            <?php include("navbar.php"); ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row" id="proBanner">
                        <div class="col-12">
                            
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">All stores data</h4>
                            <h6 class="card-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>

                            <div class="table-responsive m-t-40">
                                <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                            <tr>
											 <th>Restaurant</th>
                                                <th>Dish-Name</th>
                                                <th>Slogan</th>
                                                <th>Price</th>
                                                <th>Image</th>
                                               <th>Action</th>
												  
                                            </tr>
                                        </thead>
                                       <!-- <tfoot>
                                            <tr>
											 <th>Restaurant</th>
                                                <th>Dish-Name</th>
                                                <th>Slogan</th>
                                                <th>Price</th>
                                                <th>Image</th>
                                               <th>Action</th>
                                            </tr>
                                        </tfoot>-->
                                        <tbody>
										
                                           
                                               	<?php
												$sql="SELECT * FROM dishes order by dish_id desc";
												$query=mysqli_query($db,$sql);
												
													if(!mysqli_num_rows($query) > 0 )
														{
															echo '<td colspan="11"><center>No Dish-Data!</center></td>';
														}
													else
														{				
																	while($rows=mysqli_fetch_array($query))
																		{
																				$mql="select * from restaurant where rs_id='".$rows['rs_id']."'";
																				$newquery=mysqli_query($db,$mql);
																				$fetch=mysqli_fetch_array($newquery);
																				
																				
																					echo '<tr><td>'.$fetch['title'].'</td>
																					
																								<td>'.$rows['title'].'</td>
																								<td>'.$rows['slogan'].'</td>
																								<td><i class="fa fa-rupee"></i>'.$rows['price'].'</td>
																								
																								
																								<td><div class="col-md-3 col-lg-8 m-b-10">
																								<center><img src="/LAZZIZ//Restaurant_admin/Res_img/dishes/'.$rows['img'].'" class="img-responsive  radius" style="max-height:100px;max-width:150px;" /></center>
																								</div></td>
																								
																							
																									 <td><a href="delete_menu.php?menu_del='.$rows['d_id'].'" class="btn btn-danger btn-flat btn-addon btn-xs m-b-10"><i class="fa fa-trash-o" style="font-size:16px"></i></a> 
																									 <a href="update_menu.php?menu_upd='.$rows['d_id'].'" class="btn btn-info btn-flat btn-addon btn-sm m-b-10 m-l-5"><i class="ti-settings"></i></a>
																									</td></tr>';
																					 
																						
																						
																		}	
														}
												
											
											?>        
                                                         
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-body">
                            <div class="container-fluid">
                                                            <!-- Start Page Content -->
                                                            <div class="row">
                                                            <!-- <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                                                            <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script> -->
                                                            <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                                                            <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script> 
                                                                
                                                            </div></div>
                            
                            </div>
                        </div>
                    </div>


                    <!-- content-wrapper ends -->
                </div>
                <!-- main-panel ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>
        <!-- container-scroller -->
        <!-- plugins:js -->
        <script src="assets/vendors/js/vendor.bundle.base.js"></script>
        <!-- endinject -->
        <!-- Plugin js for this page -->
        <script src="assets/vendors/chart.js/Chart.min.js"></script>
        <script src="assets/vendors/jquery-circle-progress/js/circle-progress.min.js"></script>
        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="assets/js/off-canvas.js"></script>
        <script src="assets/js/hoverable-collapse.js"></script>
        <script src="assets/js/misc.js"></script>
        <!-- endinject -->
        <!-- Custom js for this page -->
        <script src="assets/js/dashboard.js"></script>
        <!-- End custom js for this page -->

        <script src="js/lib/datatables/datatables.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="js/lib/datatables/cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
    <script src="js/lib/datatables/datatables-init.js"></script>
<script>
        $(document).ready(function () {
            showGraph();
        });


        function showGraph()
        {
            {
                $.post("FetchChartAllMenudata.php",
                function (data)
                {
                    console.log(data);
                     var count = [];
                    //var marks = [];

                    for (var i in data) {
                        name.push(data[i].c);
                        //marks.push(data[i].price);
                    }

                    var chartdata = {
                        labels: name,
                        datasets: [
                            {
                                label: 'Menu',
                                backgroundColor: '#49e2ff',
                                borderColor: '#46d5f1',
                                hoverBackgroundColor: '#CCCCCC',
                                hoverBorderColor: '#666666',
                                data: marks
                            }
                        ]
                    };

                    var graphTarget = $("#graphCanvas");

                    var barGraph = new Chart(graphTarget, {
                        type: 'bar',
                        data: chartdata
                    });
                });
            }
        }
        </script>

</body>

