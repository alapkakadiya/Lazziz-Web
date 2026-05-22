<!DOCTYPE php>
<?php
include("connection/connect.php");
error_reporting(0);
session_start();




if(isset($_POST['submit']))           //if upload btn is pressed
{	
		if(empty($_POST['d_name'])||empty($_POST['about'])||$_POST['price']==''||$_POST['res_name']=='')
		{	
											$error = 	'<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>All fields Must be Fillup!</strong>
															</div>';
		}
	else
		{
		
				$fname = $_FILES['file']['name'];
								$temp = $_FILES['file']['tmp_name'];
								$fsize = $_FILES['file']['size'];
								$extension = explode('.',$fname);
								$extension = strtolower(end($extension));  
								$fnew = uniqid().'.'.$extension;
   
								$store = "Res_img/dishes/".basename($fnew);                      // the path to store the upload image
	
					if($extension == 'jpg'||$extension == 'png'||$extension == 'gif' )
					{        
									if($fsize>=1000000)
										{
		
		
												$error = 	'<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>Max Image Size is 1024kb!</strong> Try different Image.
															</div>';
	   
										}
		
									else
										{
												
												
												
                                                $id=$_SESSION['rs_id']; 
												$sql = "INSERT INTO dishes(rs_id,title,slogan,price,img,food_category_id) VALUE('$id','".$_POST['d_name']."','".$_POST['about']."','".$_POST['price']."','".$fnew."','".$_POST['res_name']."')";  // store the submited data ino the database :images
												mysqli_query($db, $sql); 
												move_uploaded_file($temp, $store);
			  
													$success = 	'<div class="alert alert-success alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																 New Dish Added Successfully.
															</div>';
                
	
										}
					}
					elseif($extension == '')
					{
						$error = 	'<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>select image</strong>
															</div>';
					}
					else{
					
											$error = 	'<div class="alert alert-danger alert-dismissible fade show">
																<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
																<strong>invalid extension!</strong>png, jpg, Gif are accepted.
															</div>';
						
	   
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
                <div class="main-panel">
                    <div class="content-wrapper">
                        <div class="row" id="proBanner">
                            <div class="col-12">
                            </div>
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
                                                                    <h4 class="card-title mb-0">Add Menu</h4>
                                                                    <div class="dropdown dropdown-arrow-none">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="container-fluid">



                                                                <!-- Start Page Content -->

                                                                <div class="col-lg-12">
                                                                    <div class="card card-outline-primary">
                                                                        <div class="card-header">
                                                                            <h4 class="m-b-0 text-white">Add Menu to
                                                                                Restaurant</h4>
                                                                        </div>
                                                                        <div class="card-body">
                                                                            <form action='' method='post'
                                                                                enctype="multipart/form-data">
                                                                                <div class="form-body">

                                                                                    <hr>
                                                                                    <div class="row p-t-20">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label
                                                                                                    class="control-label">Dish
                                                                                                    Name</label>
                                                                                                <input type="text"
                                                                                                    name="d_name"
                                                                                                    class="form-control"
                                                                                                    placeholder="Morzirella">
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="form-group has-danger">
                                                                                                <label
                                                                                                    class="control-label">About</label>
                                                                                                <input type="text"
                                                                                                    name="about"
                                                                                                    class="form-control form-control-danger"
                                                                                                    placeholder="slogan">
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                    </div>
                                                                                    <!--/row-->
                                                                                    <div class="row p-t-20">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label
                                                                                                    class="control-label">price
                                                                                                </label>
                                                                                                <input type="text"
                                                                                                    name="price"
                                                                                                    class="form-control">
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="form-group has-danger">
                                                                                                <label
                                                                                                    class="control-label">Image</label>
                                                                                                <input type="file"
                                                                                                    name="file"
                                                                                                    id="lastName"
                                                                                                    class="form-control form-control-danger"
                                                                                                    placeholder="12n">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <!--/row-->

                                                                                    <!--/span-->
                                                                                    <div class="row">






                                                                                    <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label">Select Category</label>
													<select name="res_name" class="form-control custom-select" data-placeholder="Choose a Category" tabindex="1">
                                                        <option>--Select Food Category--</option>
                                                        <?php $ssql ="SELECT * FROM food_category order by food_category_id desc";
													$res=mysqli_query($db, $ssql); 
													while($row=mysqli_fetch_array($res))  
													{
                                                       echo' <option value="'.$row['food_category_id'].'">'.$row['food_category_name'].'</option>';;
													}  
                                                 
													?>  
													 </select>
                                                </div>
                                            </div>
											
											


                                                                                    </div>

                                                                                </div>
                                                                        </div>
                                                                        <div class="form-actions">
                                                                            <input type="submit" name="submit"
                                                                                class="btn btn-success" value="save">
                                                                            <a href="dashboard.php"
                                                                                class="btn btn-inverse">Cancel</a>
                                                                        </div>
                                                                        </form>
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