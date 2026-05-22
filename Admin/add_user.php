<!DOCTYPE php>
<?php
session_start();
error_reporting(0);
include("connection/connect.php");

if(isset($_POST['submit'] ))
{
    if(empty($_POST['del_name']) ||
   	    empty($_POST['del_email'])|| 
		empty($_POST['phone']) ||  
		empty($_POST['vehicle_number'])||
		empty($_POST['start_hr'])||
		empty($_POST['end_hr']) ||
        empty($_POST['job_type']) ||
        empty($_POST['pin']) ||
		empty($_POST['address']))
		{
			$error = '<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>All fields Required!</strong>
															</div>';
		}
	else
	{
		
	$check_username= mysqli_query($db, "SELECT 	Email FROM deliveryboy where Email = '".$_POST['del_email']."' ");
	$check_phone = mysqli_query($db, "SELECT phone FROM deliveryboy where phone = '".$_POST['phone']."' ");
		

	
	
    if(!filter_var($_POST['del_email'], FILTER_VALIDATE_EMAIL)) // Validate email address
    {
       	$error = '<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>invalid email!</strong>
															</div>';
    }
	
	
	elseif(strlen($_POST['phone']) < 10)
	{
		$error = '<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>invalid phone!</strong>
															</div>';
	}
	elseif(mysqli_num_rows($check_username) > 0)
     {
    	$error = '<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>Username already exist!</strong>
															</div>';
     }
	elseif(mysqli_num_rows($check_phone) > 0)
     {
    	$error = '<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>Phone Number already exist!</strong>
															</div>';
     }
	else{
     echo "Hello";  
	
	$mql = "INSERT INTO deliveryboy(DeliveryBoyName ,Email ,phone ,Vehicle_Number ,StartHour ,endHour ,JobType ,pin ,address,status ) VALUES('".$_POST['del_name']."','".$_POST['del_email']."','".$_POST['phone']."','".$_POST['vehicle_number']."','".$_POST['start_hr']."','".$_POST['end_hr']."','".$_POST['job_type']."','".$_POST['pin']."','".$_POST['address']."','Not Assign')";
	mysqli_query($db, $mql);
			$success = 	'<div class="alert alert-success alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong></strong> New Delivery Boy Added Successfully.</br></div>';
	
    }
	}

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


                    <?php  
                                            // echo var_dump($_POST);
									        echo $error;
									        echo $success; 
                                            ?>
									



                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-black">Add Delivery Boy</h4>
                            </div>
                            <div class="card-body">
                                <form action='' method='post' enctype="multipart/form-data">
                                    <div class="form-body">

                                        <hr>
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Delivery Boy Name</label>
                                                    <input type="text" name="del_name" class="form-control" placeholder="John doe" id="example-text-input-1" onkeypress="return isFname(event)">
                                                    <span id="usernamecheck" style="color: red;"></span>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-6">
                                                <div class="form-group has-danger">
                                                    <label class="control-label">Delivery Boy E-mail</label>
                                                    <input type="text" name="del_email" class="form-control form-control-danger" id="exampleInputEmail1" onkeyup="ValidateEmail();" placeholder="example@gmail.com">
                                                    <span id="lblError" style="color: red;"></span>
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Phone </label>
                                                    <input type="text" name="phone" class="form-control" id="example-tel-input-3" placeholder="555-555-5555" onkeypress="return isNumber(event)">
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-6">
                                                <div class="form-group has-danger">
                                                    <label class="control-label">Vehicle Number</label>
                                                    <input type="text" name="vehicle_number" id="example-lincense-input-3" class="form-control form-control-danger" placeholder="HR26DQ5551">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Time Form</label>
                                                    <select name="start_hr" class="form-control custom-select" data-placeholder="Choose a hours">
                                                 <option>--Select your Hours--</option>
                                                    <option value="6am">6am</option>
                                                    <option value="7am">7am</option> 
                                                    <option value="8am">8am</option>
                                                    <option value="9am">9am</option>
                                                    <option value="10am">10am</option>
                                                    <option value="11am">11am</option>
                                                </select>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Time To</label>
                                                    <select name="end_hr" class="form-control custom-select" data-placeholder="Choose a hours">
                                                 <option>--Select your Hours--</option>
                                                    <option value="3pm">3pm</option>
                                                    <option value="4pm">4pm</option> 
                                                    <option value="5pm">5pm</option>
                                                    <option value="6pm">6pm</option>
                                                    <option value="7pm">7pm</option>
                                                    <option value="8pm">8pm</option>
                                                </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Job Type</label>
                                                    <select name="job_type" class="form-control custom-select" data-placeholder="Choose a Job Type" tabindex="1">
                                                    <option>--Select your Job Type--</option>
                                                    <option value="mon-tue">Part Time</option>
                                                    <option value="mon-wed">Full Time</option> 
                                                </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">

                                                    <label class="control-label">Pincode</label>
                                                    <input class="form-control form-control-danger" type="text" name="pin" id="example-pin-input-3" placeholder="Pincode" onkeypress="return isPin(event)">

                                                </div>
                                            </div>

                                        </div>
                                        <!--/row-->
                                        <h5 class="box-title m-t-40">Store Address</h5>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-12 ">
                                                <div class="form-group">

                                                    <textarea name="address" type="text" style="height:100px;" maxlength='100' class="form-control"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!--/span-->
                                    </div>
                            </div>
                            <div class="form-actions">
                                <input type="submit" name="submit" class="btn btn-success" value="save">
                                <a href="index.php" class="btn btn-inverse">Cancel</a>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>




























                <footer class="footer"> © 2021 All rights reserved. </footer>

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
    <script src="js/lib/jquery/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="js/jquery.slimscroll.js"></script>
    <!--Menu sidebar -->
    <script src="js/sidebarmenu.js"></script>
    <!--stickey kit -->
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <!--Custom JavaScript -->
    <script src="js/custom.min.js"></script>
    <script src="js/validation.js"></script>
</body>

</php>