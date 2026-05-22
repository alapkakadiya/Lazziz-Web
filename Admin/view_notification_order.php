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
    <script language="javascript" type="text/javascript">
var popUpWin=0;
function popUpWindow(URLStr, left, top, width, height)
{
 if(popUpWin)
{
if(!popUpWin.closed) popUpWin.close();
}
popUpWin = open(URLStr,'popUpWin', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=yes,width='+600+',height='+600+',left='+left+', top='+top+',screenX='+left+',screenY='+top+'');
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
                            <!-- <span class="d-flex align-items-center purchase-popup"> -->
                            <!-- <p>Like what you see? Check out our premium version for more.</p> -->
                            <!-- <a href="https://github.com/BootstrapDash/ConnectPlusAdmin-Free-Bootstrap-Admin-Template" target="_blank" class="btn ml-auto download-button">Download Free Version</a>
                  <a href="http://www.bootstrapdash.com/demo/connect-plus/jquery/template/" target="_blank" class="btn purchase-button">Upgrade To Pro</a> -->
                            <!-- <i class="mdi mdi-close" id="bannerClose"></i> -->
                            <!-- </span> -->
                        </div>
                    </div>


                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">View user Orders</h4>

                            <div class="table-responsive m-t-20">
                                <table id="myTable" class="table table-bordered table-striped">

                                <tbody>
                                           <?php
                                           $isRead = 1;
                                           $mql = "update users_orders_master set IsRead='$isRead' where o_id='$_GET[user_upd]' ";
                                           mysqli_query($db, $mql);
											$sql="SELECT users.*, users_orders_master.* FROM users INNER JOIN users_orders_master ON users.u_id=users_orders_master.u_id where o_id='".$_GET['user_upd']."'";
												$query=mysqli_query($db,$sql);
												$rows=mysqli_fetch_array($query);
												
												
																		
												?>
											
											<tr>
													<td><strong>username:</strong></td>
												    <td><center><?php echo $rows['username']; ?></center></td>
													   <td colspan="2"><center>
													   <a href="javascript:void(0);" onClick="popUpWindow('order_update.php?form_id=<?php echo htmlentities($rows['o_id']);?>');" title="Update order">
															 <button type="button" class="btn btn-primary">Take Action</button></a>
															 </center>
											 </td>
												  
																																					
											</tr>
                                            <tr>
													<td><strong>Shipping Address:</strong></td>
												    <td><center><?php echo $rows['shippingAddress']; ?></center></td>
                                                    <td colspan="2"><center>
													   <a href="javascript:void(0);" onClick="popUpWindow('userprofile.php?newform_id=<?php echo htmlentities($rows['o_id']);?>');" title="Update order">
														<button type="button" class="btn btn-primary">View User Detials</button></a>
											
													   </center></td> 
												   																							
											</tr>
                                            <tr>
												<td><center><strong>Title:</strong></center></td>
                                                <td><center><strong>Quantity:</strong></center></td>
                                                <td><center><strong>Per food Price:</strong></center></td>	
                                                <td><center><strong>Status:</strong></center></td>																							
											</tr>		
                                            <?php 
                                            $sql_food="SELECT  dishes.*, users_orders.* FROM dishes INNER JOIN users_orders ON dishes.dish_id = users_orders.dish_id where o_id='".$rows['o_id']."'";
                                            $query_food=mysqli_query($db,$sql_food);
                                            
                                            while($row=mysqli_fetch_array($query_food))
											{
                                            
                                            ?>

											
											<tr>
													
                                                    <td><center><?php echo $row['title']; ?></center></td>
												    <td><center><?php echo $row['quantity']; ?></center></td>
                                                    <td><center><?php echo $row['price']; ?></center></td>
                                                    <td><center><?php 
                                                                       $status=$row['status'];
                                                                       if($status=="" or $status=="NULL")
                                                                       {
                                                                       ?>
                                                                       <button type="button" class="btn btn-info" style="font-weight:bold;"><span class="fa fa-bars"  aria-hidden="true" > Null</button>
                                                                      <?php 
                                                                         }
                                                                          if($status=="InCompleted")
                                                                        { ?>
                                                                       <button type="button" class="btn btn-warning"><span class="fa fa-cog fa-spin"  aria-hidden="true" ></span> InCompleted</button> 
                                                                       <?php
                                                                           }
                                                                       if($status=="Completed")
                                                                           {
                                                                       ?>
                                                                       <button type="button" class="btn btn-success" ><span  class="fa fa-check-circle" aria-hidden="true"> Completed</button>
                                                                       <?php 
                                                                       } 
                                                                       ?></center></td>
													  
												   																							
											</tr>
                                           <?php } ?>
											<tr>
													<td><strong>Total Price:</strong></td>
                                                    <td></td>
												    <td colspan="2"><strong><center><i class="fa fa-rupee"></i><?php echo $rows['totalPrice']; ?></center></strong></td>
													   
												   																							
											</tr>
											
											<tr>
													<td><strong>Date:</strong></td>
												     <td><center><?php echo $rows['date']; ?></center></td>
													  
												   																							
											</tr>
											<tr>
													<td><strong>status:</strong></td>
													<?php 
																			$status=$rows['status'];
																			if($status=="" or $status=="NULL")
																			{
																			?>
																			<td> <center><button type="button" class="btn btn-info" style="font-weight:bold;"><span class="fa fa-bars"  aria-hidden="true" >Dispatch</button></center></td>
																		   <?php 
																			  }
																			   if($status=="in process")
																			 { ?>
																			<td>   <center><button type="button" class="btn btn-warning"><span class="fa fa-cog fa-spin"  aria-hidden="true" ></span>On a Way!</button></center></td> 
																			<?php
																				}
																			if($status=="closed")
																				{
																			?>
																			<td>  <center><button type="button" class="btn btn-success" ><span  class="fa fa-check-circle" aria-hidden="true">Delivered</button></center></td> 
																			<?php 
																			} 
																			?>
																			<?php
																			if($status=="rejected")
																				{
																			?>
																			<td>  <center><button type="button" class="btn btn-danger"> <i class="fa fa-close"></i>cancelled</button> </center></td> 
																			<?php 
																			} 
																			?>
													  
												   																							
											</tr>
											
                                           
                                        </tbody>
                                </table>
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
</body>

</php>