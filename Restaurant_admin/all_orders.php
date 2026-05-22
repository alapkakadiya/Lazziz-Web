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
                                                                    <h4 class="card-title mb-0">All Orders</h4>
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
                                                                                <h4 class="card-title">All Restaurant Orders
                                                                                </h4>
                                                                                <!-- <h6 class="card-subtitle">Export data to
                                                                                    Copy, CSV, Excel, PDF & Print</h6> -->

                                                                                <div class="table-responsive m-t-40">
                                                                                    <table id="example23"
                                                                                        class="display nowrap table table-hover table-striped table-bordered"
                                                                                        cellspacing="0" width="100%">
                                                                                        <thead>
                                                                                            <tr>
                                                                                                <th>Username</th>
                                                                                                <th>Title</th>
                                                                                                <th>Quantity</th>
                                                                                                <th>price</th>
                                                                                                <th>Address</th>
                                                                                                <th>status</th>
                                                                                                <th>Reg-Date</th>
                                                                                                <th>Action</th>

                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody>
                                           
                                           <!-- 2.Database -->
                                           <?php
                                           $id=$_SESSION['rs_id'];
                                           $sql="SELECT users.*, users_orders_master.* FROM users INNER JOIN users_orders_master ON users.u_id=users_orders_master.u_id  ";
                                           $query=mysqli_query($db,$sql);

                                           $sql_id="SELECT * FROM users_orders  where users_orders.rs_id='$id' ";
                                            $query_id=mysqli_query($db,$sql_id);
                                           
                                               if(!mysqli_num_rows($query) > 0)
                                                   {
                                                       echo '<td colspan="8"><center>No Orders-Data!</center></td>';
                                                   }
                                               else
                                                   {				
                                                               while($rows=mysqli_fetch_array($query))
                                                                   {
                                                                    
                                                                    while($row=mysqli_fetch_array($query_id))
                                                                    { 
                                                                        
                                                                        while($row_id=mysqli_fetch_array($query_id))
                                                                    {  
                                                                        $title ="SELECT title FROM dishes  where dish_id='".$row['dish_id']."' "; 
                                                                        $query_title=mysqli_query($db,$title);
                                                                        $row_title=mysqli_fetch_array($query_title);                                                                               
                                                                           ?>
                                                                           <?php
                                                                               echo ' <tr>
                                                                                          <td>'.$rows['username'].'</td>
                                                                                            <td>'.$row_title['title'].'</td>
                                                                                            <td>'.$row_id['quantity'].'</td>
                                                                                           <td><i class="fa fa-rupee"></i>'.$row_id['total_food_price'].'</td>
                                                                                           <td>'.$rows['address'].'</td>'
                                                                                          
                                                                                           ;
                                                                                           ?>
                                                                                           <?php 
                                                                       $status=$row_id['status'];
                                                                       if($status=="" or $status=="NULL")
                                                                       {
                                                                       ?>
                                                                       <td> <button type="button" class="btn btn-info" style="font-weight:bold;"><span class="fa fa-bars"  aria-hidden="true" > Null</button></td>
                                                                      <?php 
                                                                         }
                                                                          if($status=="InCompleted")
                                                                        { ?>
                                                                       <td> <button type="button" class="btn btn-warning"><span class="fa fa-cog fa-spin"  aria-hidden="true" ></span> InCompleted</button></td> 
                                                                       <?php
                                                                           }
                                                                       if($status=="Completed")
                                                                           {
                                                                       ?>
                                                                       <td> <button type="button" class="btn btn-success" ><span  class="fa fa-check-circle" aria-hidden="true"> Completed</button></td> 
                                                                       <?php 
                                                                       } 
                                                                       ?>
                                                                       
                                                                       
                                                                                   <?php																									
                                                                                       echo '	<td>'.$rows['date'].'</td>';
                                                                                       ?>
                                                                                                <td>
                                                                                                
                                                                                                <a href="delete_orders.php?order_del=<?php echo $rows['o_id'];?>" onclick="return confirm('Are you sure?');" class="btn btn-danger btn-flat btn-addon btn-xs m-b-10"><i class="fa fa-trash-o" style="font-size:16px"></i></a> 
                                                                                                <a href="javascript:void(0);" onClick="popUpWindow('order_update_Restaurant.php?form_id=<?php echo htmlentities($row_id['o_id']);?>');" title="Update order">
															 <button type="button" class="btn btn-primary">Take Action</button></a>
															 </center>
                                                                                                  <?php
                                                                                           
                                                                                               
                                                                                
                                                                                   
                                                                   }               
                                                                   }	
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
                                                                    class="text-muted d-block text-center text-sm-left d-sm-inline-block">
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