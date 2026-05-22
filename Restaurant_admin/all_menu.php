<!DOCTYPE php>
<?php
include("connection/connect.php");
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
                                                                    <div class="col-12">


                                                                        <div class="card">
                                                                            <div class="card-body">
                                                                                <h4 class="card-title">All Menu data
                                                                                </h4>
                                                                                <h6 class="card-subtitle">Export data to
                                                                                    Copy, CSV, Excel, PDF & Print</h6>

                                                                                <div class="table-responsive m-t-40">
                                                                                    <table id="example23"
                                                                                        class="display nowrap table table-hover table-striped table-bordered"
                                                                                        cellspacing="0" width="100%">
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
                                                                                        <tbody>
										
                                           
                                        <?php
                                     $id=$_SESSION['rs_id'];
                                    
                                     $sql="SELECT * FROM dishes where rs_id='$id' order by dish_id  desc";
                                     $query=mysqli_query($db,$sql);
                                     
                                         if(!mysqli_num_rows($query) > 0 )
                                             {
                                                 echo '<td colspan="11"><center>No Dish-Data!</center></td>';
                                             }
                                         else
                                             {				
                                                         while($rows=mysqli_fetch_array($query))
                                                             {
                                                                     $mql="SELECT * from restaurant where rs_id='".$rows['rs_id']."'";
                                                                     $newquery=mysqli_query($db,$mql);
                                                                     $fetch=mysqli_fetch_array($newquery);
                                                                     
                                                                     
                                                                         echo '<tr><td>'.$fetch['title'].'</td>
                                                                         
                                                                                     <td>'.$rows['title'].'</td>
                                                                                     <td>'.$rows['slogan'].'</td>
                                                                                     <td><i class="fa fa-rupee"></i>'.$rows['price'].'</td>
                                                                                     
                                                                                     
                                                                                     <td><div class="col-md-3 col-lg-8 m-b-10">
                                                                                     <center><img src="Res_img/dishes/'.$rows['img'].'" class="img-responsive  radius" style="max-height:100px;max-width:150px;" /></center>
                                                                                     </div></td>
                                                                                     
                                                                                 
                                                                                          <td><a href="delete_menu.php?menu_del='.$rows['dish_id'].'" class="btn btn-danger btn-flat btn-addon btn-xs m-b-10"><i class="fa fa-trash-o" style="font-size:16px"></i></a> 
                                                                                          <a href="update_menu.php?menu_upd='.$rows['dish_id'].'" class="btn btn-info btn-flat btn-addon btn-sm m-b-10 m-l-5"><i class="ti-settings"></i></a>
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
                                                                    </span>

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


    <script src="js/lib/datatables/datatables.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="js/lib/datatables/cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
    <script src="js/lib/datatables/datatables-init.js"></script>
    </body>

</php>