<!DOCTYPE html>
<html lang="en">
<?php
include("connection/connect.php");
error_reporting(0);
session_start();
if(empty($_SESSION["adm_id"]))
{
	header('location:index.php');
}
else
{
    $dataPoints = array();

    $sqlQuery = "select year(date) as d from users_orders_master group by year(date)";
    $result = mysqli_query($db,$sqlQuery); 
    while($rows=mysqli_fetch_array($result))
    {
        $date=$rows['d'];
        $sql = "select sum(totalPrice) as c from users_orders_master where year(date)={$date}";
        $res = mysqli_query($db,$sql); 
        $row=mysqli_fetch_array($res);
        
        $data = array("label"=>$rows['d'],"y" => $row['c'])  ;
        array_push($dataPoints, $data);
    }  

    $Points = array();

    $sqlQuery1 = "select month(date) as d from users_orders_master group by month(date)";
    $result1 = mysqli_query($db,$sqlQuery1); 
    while($rows1=mysqli_fetch_array($result1))
    {
        $date1=$rows1['d'];
        $sql1 = "select sum(totalPrice) as c from users_orders_master where month(date)={$date1}";
        $res1 = mysqli_query($db,$sql1); 
        $row1=mysqli_fetch_array($res1);
        
        $data_points = array("label"=>$rows1['d'],"y" => $row1['c'])  ;
        array_push($Points, $data_points);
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

    
    
    <script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	exportEnabled: true,
	theme: "light1", // "light1", "light2", "dark1", "dark2"
	title:{
		text: "Year wise Total Income"
	},
	axisY:{
		includeZero: true
	},
    
	data: [{
		type: "column", //change type to bar, line, area, pie, etc
		//indexLabel: "{y}", //Shows y value on all Data Points
		indexLabelFontColor: "#5A5757",
		indexLabelPlacement: "outside",   
		dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
	}]
});

var chart1 = new CanvasJS.Chart("chartContainer1", {
	animationEnabled: true,
	exportEnabled: true,
	theme: "light1", // "light1", "light2", "dark1", "dark2"
	title:{
		text: "month wise Total Income"
	},
	axisY:{
		includeZero: true
	},
    
	data: [{
		type: "column", //change type to bar, line, area, pie, etc
		//indexLabel: "{y}", //Shows y value on all Data Points
		indexLabelFontColor: "#5A5757",
		indexLabelPlacement: "outside",   
		dataPoints: <?php echo json_encode($Points, JSON_NUMERIC_CHECK); ?>
	}]
});
chart1.render();
chart.render();

 
}

</script>
<!-- <script>
window.onload = function () {
 


 
}

</script> -->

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
        
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row" id="proBanner">
                        <div class="col-12">
                        </div>
                    </div>
                    <div class="d-xl-flex justify-content-between align-items-start">
                        <h2 class="text-dark font-weight-bold mb-2"> Overview dashboard </h2>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-sm-flex justify-content-between align-items-center transaparent-tab-border {">
                            </div>
                            <div class="tab-content tab-transparent-content">
                                <div class="tab-pane fade show active" id="business-1" role="tabpanel" aria-labelledby="business-tab">
                                    <div class="row">
                                      
                                    </div>
                                    <div class="row">
                                        <div class="col-6 grid-margin">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row">
                                                        
                                                        <div class="container-fluid">
                                                            <!-- Start Page Content -->
                                                            <div class="row">
                                                            <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                                                            <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
                                                               
                                                            </div>

                                                          
                                                        </div>
                                                        
                                                       
                                                    </div></br>
                                                   
                                                 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 grid-margin">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row">
                                                        
                                                        <div class="container-fluid">
                                                            <!-- Start Page Content -->
                                                            <div class="row">
                                                            <div id="chartContainer1" style="height: 370px; width: 100%;"></div>
                                                            <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
                                                               
                                                            </div>

                                                          
                                                        </div>
                                                        
                                                       
                                                    </div></br>
                                                   
                                                 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 grid-margin">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row">
                                                        
                                                        <div class="container-fluid">
                                                            <!-- Start Page Content -->
                                                            <div class="row">
                                                               
                                                            </div>

                                                          
                                                        </div>
                                                        
                                                       
                                                    </div></br>
                                                   
                                                 
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    </div>
                                                        

                                                <footer class="footer">
                                                                <div class="footer-inner-wraper">
                                                                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                                                                        <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © bootstrapdash.com 2020</span>
                                                                        
                                                                    </div>
                                                                </div>
                                                            </footer>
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

                                                <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

</body>

<?php
}
?>