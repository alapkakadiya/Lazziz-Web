<!DOCTYPE php>
<php lang="en">
<?php
include("connection/connect.php");
error_reporting(0);
session_start();
if(empty($_SESSION["rs_id"]))
{
	header('location:index.php');
}
else
{
?>
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Restaurant Admin</title>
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
                            </div>
                        </div>
                        <div class="d-xl-flex justify-content-between align-items-start">
                            <h2 class="text-dark font-weight-bold mb-2"> Overview dashboard </h2>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div
                                    class="d-sm-flex justify-content-between align-items-center transaparent-tab-border {">
                                </div>
                                <div class="tab-content tab-transparent-content">
                                    <div class="tab-pane fade show active" id="business-1" role="tabpanel"
                                        aria-labelledby="business-tab">
                                        <div class="row">
                                            <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body text-center">
                                                        <h5 class="mb-2 text-dark font-weight-normal">Total Turn Over</h5>
                                                        <br><br>
                                                        <div
                                                            class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                                                            <i
                                                                class="mdi mdi-lightbulb icon-md absolute-center text-dark"></i>
                                                        </div>
                                                        <br><br>
                                                        <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?php 
                                    $id=$_SESSION['rs_id'];
                                    $sql="select sum(total_food_price) as c from users_orders where rs_id='$id'";
												$result=mysqli_query($db,$sql); 
                                                 while($rows=mysqli_fetch_array($result))
                                                 {
													
													echo (int)($rows['c']);
                                                    //echo '20,000';
                                                }
                                                    ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body text-center">
                                                        <h5 class="mb-2 text-dark font-weight-normal">Dishes</h5>
                                                        <br><br>
                                                        <div
                                                            class="dashboard-progress dashboard-progress-2 d-flex align-items-center justify-content-center item-parent">
                                                            <i
                                                                class="mdi mdi-account-circle icon-md absolute-center text-dark"></i>
                                                        </div>
                                                        <br><br>
                                                        <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?php 
                                                        $id=$_SESSION['rs_id'];
                                                        $sql="select count(*) from dishes where rs_id='$id'";
                                                                    $result=mysqli_query($db,$sql); 
                                                                        $rws=mysqli_num_rows($result);
                                                                        
                                                                        echo $rws;?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-3  col-lg-6 col-sm-6 grid-margin stretch-card">
                                                <div class="card">
                                                    <div class="card-body text-center">
                                                        <h5 class="mb-2 text-dark font-weight-normal">Total Orders</h5>
                                                        <br><br>
                                                        <div
                                                            class="dashboard-progress dashboard-progress-3 d-flex align-items-center justify-content-center item-parent">
                                                            <i
                                                                class="mdi mdi-eye icon-md absolute-center text-dark"></i>
                                                        </div>
                                                        <br><br>
                                                        <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?php 
                                    $id=$_SESSION['rs_id'];
                                    $sql="select count(*)  from users_orders where rs_id='$id' GROUP BY rs_id ";
												$result=mysqli_query($db,$sql); 
													$rws=mysqli_num_rows($result);
													echo $rws;?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 grid-margin">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-center mb-4">
                                                                    <h4 class="card-title mb-0">Recent Activity</h4>
                                                                    <div class="dropdown dropdown-arrow-none">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="container-fluid">



                                                                <!-- Start Page Content -->
                                                                <div class="row">
                                                                    <div class="col-6">


                                                                        <div class="card">
                                                                            <div class="card-body">
                                                                                <h4 class="card-title"><b>Today</b></h4>

                                                                                <div class="table-responsive m-t-40">
                                                                                    <table id="myTable"
                                                                                        class="table table-bordered">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td>Total Orders</td>
                                                                                                <td><b>0</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Total Sales</td>
                                                                                                <td><b>0</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Pending Orders</td>
                                                                                                <td><b>0</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Rejected Orders</td>
                                                                                                <td><b>0</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>delivered Orders
                                                                                                </td>
                                                                                                <td><b>0</b></td>
                                                                                            </tr>


                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-6">


                                                                        <div class="card">
                                                                            <div class="card-body">
                                                                                <h4 class="card-title"><b>This Week</b>
                                                                                </h4>

                                                                                <div class="table-responsive m-t-40">
                                                                                    <table id="myTable"
                                                                                        class="table table-bordered">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td>Total Orders</td>
                                                                                                <td><b>3</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Total Sales</td>
                                                                                                <td><b>3</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Pending Orders</td>
                                                                                                <td><b>1</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>Rejected Orders</td>
                                                                                                <td><b>0</b></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td>delivered Orders
                                                                                                </td>
                                                                                                <td><b>2</b></td>
                                                                                            </tr>




                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <!-- End PAge Content -->




                                                                
                                                                <!-- content-wrapper ends -->
                                                                <!-- partial:partials/_footer.php -->
                                                                <footer class="footer">
                                                                    <div class="footer-inner-wraper">
                                                                        <div
                                                                            class="d-sm-flex justify-content-center justify-content-sm-between">
                                                                            <span
                                                                                class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright
                                                                                Â© bootstrapdash.com 2020</span>

                                                                        </div>
                                                                    </div>
                                                                </footer>
                                                                <!-- partial -->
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
                                                    <script
                                                        src="assets/vendors/jquery-circle-progress/js/circle-progress.min.js">
                                                    </script>
                                                    <!-- End plugin js for this page -->
                                                    <!-- inject:js -->
                                                    <script src="assets/js/off-canvas.js"></script>
                                                    <script src="assets/js/hoverable-collapse.js"></script>
                                                    <script src="assets/js/misc.js"></script>
                                                    <!-- endinject -->
                                                    <!-- Custom js for this page -->
                                                    <script src="assets/js/dashboard.js"></script>
                                                    <!-- End custom js for this page -->
    </body></body>

</html>
<?php
}
?>

</php>