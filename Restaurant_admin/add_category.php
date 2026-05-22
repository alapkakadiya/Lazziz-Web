<!DOCTYPE php>
<?php
include("../connection/connect.php");
error_reporting(0);
session_start();


if(isset($_POST['submit'] ))
{
    if(empty($_POST['c_name']))
		{
			$error = '<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>field Required!</strong>
															</div>';
		}
	else
	{
		
	$check_cat= mysqli_query($db, "SELECT c_name FROM res_category where c_name = '".$_POST['c_name']."' ");

	
	
	if(mysqli_num_rows($check_cat) > 0)
     {
    	$error = '<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>Category already exist!</strong>
															</div>';
     }
	else{
       
	
	$mql = "INSERT INTO res_category(c_name) VALUES('".$_POST['c_name']."')";
	mysqli_query($db, $mql);
			$success = 	'<div class="alert alert-success alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>Congrass!</strong> New Category Added Successfully.</br></div>';
	
    }
	}

}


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
            <div class="container-fluid page-body-wrapper">
                <!-- partial:partials/_sidebar.php -->
                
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

                                                                    <div class="container-fluid">
                                                                        <!-- Start Page Content -->

                                                                        <div class="col-lg-12">
                                                                            <div class="card card-outline-primary">
                                                                                <div class="card-header">
                                                                                    <h4 class="m-b-0 text-white">Add
                                                                                        Restaurant Category</h4>
                                                                                </div>
                                                                                <div class="card-body">
                                                                                    <form action='' method='post'>
                                                                                        <div class="form-body">

                                                                                            <hr>
                                                                                            <div class="row p-t-20">
                                                                                                <div class="col-md-12">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            class="control-label">Category</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            name="c_name"
                                                                                                            class="form-control"
                                                                                                            placeholder="Category Name">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!--/span-->

                                                                                            </div>
                                                                                            <div class="form-actions">
                                                                                                <input type="submit"
                                                                                                    name="submit"
                                                                                                    class="btn btn-success"
                                                                                                    value="save">
                                                                                                <a href="dashboard.php"
                                                                                                    class="btn btn-inverse">Cancel</a>
                                                                                            </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>

                                                                    <div class="col-12">


                                                                        <div class="card">
                                                                            <div class="card-body">
                                                                                <h4 class="card-title">Listed Categories
                                                                                </h4>

                                                                                <div class="table-responsive m-t-40">
                                                                                    <table id="myTable"
                                                                                        class="table table-bordered table-striped">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th>ID#</th>
                                                                                                <th>Category Name</th>
                                                                                                <th>Date</th>

                                                                                                <th>Action</th>

                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                           
											
											<?php
												$sql="SELECT * FROM res_category order by c_id desc";
												$query=mysqli_query($db,$sql);
												
													if(!mysqli_num_rows($query) > 0 )
														{
															echo '<td colspan="7"><center>No Categories-Data!</center></td>';
														}
													else
														{				
																	while($rows=mysqli_fetch_array($query))
																		{
																					
																				
																				
																					echo ' <tr><td>'.$rows['c_id'].'</td>
																								<td>'.$rows['c_name'].'</td>
																								<td>'.$rows['date'].'</td>
																								
																									 <td><a href="delete_category.php?cat_del='.$rows['c_id'].'" class="btn btn-danger btn-flat btn-addon btn-xs m-b-10"><i class="fa fa-trash-o" style="font-size:16px"></i></a> 
																									 <a href="update_category.php?cat_upd='.$rows['c_id'].'" " class="btn btn-info btn-flat btn-addon btn-sm m-b-10 m-l-5"><i class="ti-settings"></i></a>
																									</td></tr>';
																					 
																						
																						
																		}	
														}
												
											
											?>
                                             
                                            
                                           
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
                                                                                © bootstrapdash.com 2020</span>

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
    </body>

</php>