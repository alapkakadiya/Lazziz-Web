<!DOCTYPE php>
<php lang="en">
<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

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

    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
                                            <div class="col-12 grid-margin">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                
                                                            </div>
                                                            <div class="container-fluid">

                                                                <!-- Start Page Content -->
                                                                <div class="row">
                                                                    <div class="col-12">


                                                                       
                                                                                <h4 class="card-title">All user Orders
                                                                                </h4>

                                                                                <div class="table-responsive m-t-40">
                                                                                <table id="myTable" class="table table-bordered table-striped">
                                       
                                       <tbody>
                                          <?php
                                           $sql="SELECT users.*, users_orders.* FROM users INNER JOIN users_orders ON users.u_id=users_orders.u_id where o_id='".$_GET['user_upd']."'";
                                               $query=mysqli_query($db,$sql);
                                               $rows=mysqli_fetch_array($query);
                                               
                                               
                                                                       
                                               ?>
                                           
                                           <tr>
                                                   <td><strong>username:</strong></td>
                                                   <td><center><?php echo $rows['username']; ?></center></td>
                                                      <td><center>
                                                      <a href="javascript:void(0);" onClick="popUpWindow('order_update.php?form_id=<?php echo htmlentities($rows['o_id']);?>');" title="Update order">
                                                            <button type="button" class="btn btn-primary">Take Action</button></a>
                                                            </center>
                                            </td>
                                                 
                                                                                                                                                   
                                           </tr>	
                                           <tr>
                                               <td><strong>Title:</strong></td>
                                                   <td><center><?php echo $rows['title']; ?></center></td>
                                                       <td><center>
                                                      <a href="javascript:void(0);" onClick="popUpWindow('userprofile.php?newform_id=<?php echo htmlentities($rows['o_id']);?>');" title="Update order">
                                                       <button type="button" class="btn btn-primary">View User Detials</button></a>
                                           
                                                      </center></td>
                                                                                                                                                  
                                           </tr>	
                                           <tr>
                                                   <td><strong>Quantity:</strong></td>
                                                   <td><center><?php echo $rows['quantity']; ?></center></td>
                                                     
                                                                                                                                              
                                           </tr>
                                           <tr>
                                                   <td><strong>Price:</strong></td>
                                                   <td><center><i class="fa fa-rupee"></i><?php echo $rows['price']; ?></center></td>
                                                      
                                                                                                                                              
                                           </tr>
                                           <tr>
                                                   <td><strong>Address:</strong></td>
                                                   <td><center><?php echo $rows['address']; ?></center></td>
                                                     
                                                                                                                                              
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
                                                        </div>
                                                    </div>
                                                    <!-- End PAge Content -->

                                                    <!-- content-wrapper ends -->
                                                    <!-- partial:partials/_footer.php -->
                                                   
                                                    <!-- partial -->
                                                </div>
                                                <!-- main-panel ends -->
                                            </div>
                                            <!-- page-body-wrapper ends -->
                                        </div>
                                        <!-- container-scroller -->
                                        <!-- plugins:js -->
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


    <script src="js/lib/datatables/datatables.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="js/lib/datatables/cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
    </body>

</php>