<!DOCTYPE php>
<php lang="en">
<?php
include("connection/connect.php");
error_reporting(0);
session_start();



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
                            <!-- <span class="d-flex align-items-center purchase-popup"> -->
                            <!-- <p>Like what you see? Check out our premium version for more.</p> -->
                            <!-- <a href="https://github.com/BootstrapDash/ConnectPlusAdmin-Free-Bootstrap-Admin-Template" target="_blank" class="btn ml-auto download-button">Download Free Version</a>
                  <a href="http://www.bootstrapdash.com/demo/connect-plus/jquery/template/" target="_blank" class="btn purchase-button">Upgrade To Pro</a> -->
                            <!-- <i class="mdi mdi-close" id="bannerClose"></i> -->
                            <!-- </span> -->
                        </div>
                    </div>


                    <div class="container-fluid">
                        <!-- Start Page Content -->

                        <?php  
									        echo $error;
									        echo $success; 
                                            ?>

                        <div class="col-lg-12">
                            <div class="card card-outline-primary">
                                <div class="card-header">
                                    <h4 class="m-b-0 text-black">Select Reports</h4>
                                </div>
                                <div class="card-body">
                                    <form action='View_Reports.php' method='get'>
                                        <div class="form-body">

                                            <hr>
                                            <div class="row p-t-20">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Select reports</label>
                                                        <select name="report" id="report_name" class="form-control custom-select" data-placeholder="Choose a reports Type">
                                                    <option>--Choose a reports Type--</option>
                                                    
                                                    <option value="Orders per Day">Orders per Day</option> 
                                                    <option value="Orders per Month">Orders per Month</option>
                                                    <option value="Most Selling Restaurants">Most Selling Restaurants</option>
                                                    
                                                    <option value="All Restaurant Selling">All Restaurant Selling</option> 
                                                </select>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Select restaurant</label>
                                                        <select name="restaurant_id" id="restaurant_name" class="form-control custom-select" data-placeholder="Choose a restaurant">
                                                 <option>--Select restaurant--</option>
                                                 <?php
									echo '<option value="11" >All Restaurant</option>';
                                    $sql="SELECT * FROM restaurant order by rs_id desc";
									$query=mysqli_query($db,$sql);
									
									while($rows=mysqli_fetch_array($query))
									{
									echo '<option value="'.$rows['rs_id'].'" >'.$rows['title'].'</option>';
									}
									?>
                                                </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <div class="row p-t-20">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">Start Date </label>
                                                        <input type="date" name="txtsdate" class="form-control" id="sdate" placeholder="Select Start Date">

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label">End Date</label>
                                                        <input type="date" name="txtedate" class="form-control" id="edate" placeholder="Select End Date">

                                                    </div>
                                                </div>
                                            </div> -->

                                        </div>
                                        <div class="form-actions">
                                            <input type="Submit" id="submit" name="generate" class="btn btn-success" value="Generate">
                                            <input type="reset" name="submit" class="btn btn-success" value="Reset">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
<br>
                    <div class="col-12">
                        
                       
                        <div class="card">
                            <div class="card-body">
                                <?php 
                        if(isset($_GET['generate']))
                        {
                            $reportName  = $_GET["report"];
                            $rest_id  = $_GET["restaurant_id"];
                            //$start_date  = $_GET["txtsdate"];
                            //$end_date  = $_GET["txtedate"];
                            //$sql ="SELECT users_orders.* ,restaurant.* , count(*) AS 'counted' from users_orders , restaurant where users_orders.rs_id = '$rest_id'  AND users_orders.rs_id = restaurant.rs_id group by users_orders.rs_id ORDER BY counted ";
                            
                            //echo "Hello";
                            echo "<h4 class='card-title'>";echo $reportName; 
                            echo "</h4>
                    
                            <div class='table-responsive m-t-40'>
                            <table id='myTable' class='table table-bordered table-striped'>";


                        if($reportName === "Orders per Day")
                         {

                            echo"
                            <thead>
                                <tr>
                                <th>Restaurant Id</th>
                                <th>Restaurant Name</th>
                                <th>Total Orders</th>
                                <th>Date </th>
                                </tr>
                                
                            
                            </thead>
                            <tbody>";


                            $sql ="SELECT users_orders.* ,restaurant.* ,users_orders.date as d ,count(users_orders.o_id) AS 'counted' 
                                    from users_orders , restaurant 
                                    where users_orders.rs_id = '$rest_id'
                                    group by users_orders.o_id,users_orders.date
                                    ORDER BY users_orders.date";
                            $query=mysqli_query($db,$sql);
                            while($rows=mysqli_fetch_array($query))
                            {
                               echo "
                                <tr>
                                    <td>";
                                    echo $rows['rs_id'];
                                    echo "</td><td>";
                                    echo $rows['title'];
                                    echo "</td><td>";
                                    echo $rows['counted'];
                                    echo "</td><td>";
                                    echo $rows['d'];
                                    echo "</td>
                                    </tr>";
                            }


                            echo "</tbody>";
                       }
                       else if($reportName === "Orders per Month")
                         {

                            echo"
                            <thead>
                                <tr>
                                <th>Restaurant Id</th>
                                <th>Restaurant Name</th>
                                <th>Total Orders</th>
                                <th>Date </th>
                                <th>Month</th>
                                </tr>
                                
                            
                            </thead>
                            <tbody>";


                            $sql ="SELECT users_orders.* ,restaurant.* ,MONTH(users_orders.user_orders_date) as 'monthname' , count(*) AS 'counted' 
                                    from users_orders , restaurant 
                                    where users_orders.rs_id = '$rest_id'  AND users_orders.rs_id = restaurant.rs_id 
                                    
                                    group by users_orders.rs_id , MONTH(users_orders.user_orders_date)
                                    ORDER BY counted";
                            $query=mysqli_query($db,$sql);
                            while($rows=mysqli_fetch_array($query))
                            {
                               echo "
                                <tr>
                                    <td>";
                                    echo $rows['rs_id'];
                                    echo "</td><td>";
                                    echo $rows['title'];
                                    echo "</td><td>";
                                    echo $rows['counted'];
                                    echo "</td><td>";
                                    echo $rows['user_orders_date'];
                                    echo "</td><td>";
                                    echo $rows['monthname'];
                                    echo "</td>
                                    </tr>";
                            }


                            echo "</tbody>";
                       }
                       else if($reportName === "All Restaurant Selling")
                       {

                          echo"
                          <thead>
                              <tr>
                              <th>Restaurant Id</th>
                              <th>Restaurant Name</th>
                              <th>Total Amount</th>
                              
                              </tr>
                              
                          
                          </thead>
                          <tbody>";

                        //   select StudentName,
                        //    sum(StudentMathScore) AS TOTAL_SCORE
                        //    from countRowValueDemo
                        //    group by StudentName
                        //    order by sum(StudentMathScore) desc;

                          $sql ="SELECT users_orders.rs_id,restaurant.title , SUM(total_food_price) as 'totalprice' 
                                  from users_orders , restaurant
                                  where users_orders.rs_id = restaurant.rs_id  
                                  group by users_orders.rs_id
                                  ;";
                          $query=mysqli_query($db,$sql);
                          while($rows=mysqli_fetch_array($query))
                          {
                             echo "
                              <tr>
                                  <td>";
                                  echo $rows['rs_id'];
                                  echo "</td><td>";
                                  echo $rows['title'];
                                  echo "</td><td>";
                                  echo $rows['totalprice'];
                                  echo "</td>
                                  
                                  </tr>";
                          }


                          echo "</tbody>";
                     }



                           echo "</table>
                            </div>";
                        }
  ?>             
                </div> 
      
      </div>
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

        <!-- <script type="text/javascript">
    $(document).ready(function(){
      $("#submit").click(function(){
          //alert("Hello");
              var reportName =jQuery("#report_name").val();
              var rest_id =jQuery("#restaurant_name").val();
              var start_date=jQuery("#sdate").val();
	          var end_date=jQuery("#edate").val();
              alert(reportName);alert(rest_id);//alert(start_date);alert(end_date);
      

              var data =
              {		
                    name : reportName,
                    id : rest_id,
                    sdate : start_date,
                    edate : end_date
              }
              jQuery.ajax({	
                                            type: "POST",
                                            url: "FetchAjaxReport.php",
                                            data: data,
                                            success: function(responce){
                                                    $("#loadData").html(responce);
                                            }	
            });
      });
    });
    </script> -->
</body>

</php>