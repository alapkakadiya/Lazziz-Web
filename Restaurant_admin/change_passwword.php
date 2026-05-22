<!DOCTYPE php>
<php lang="en">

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
                                            <div class="col-12 grid-margin">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-sm-12">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-center mb-4">
                                                                    <h4 class="card-title mb-0">Change Password</h4>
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
                                                                                    <h4 class="m-b-0 text-white">Change
                                                                                        Password</h4>
                                                                                </div>
                                                                                <div class="card-body">
                                                                                    <form action='' method='post'
                                                                                        enctype="multipart/form-data">
                                                                                        <div class="form-body">

                                                                                            <hr>
                                                                                            <div class="row p-t-20">
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            class="control-label">Current
                                                                                                            Password
                                                                                                            *</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            name="curr_Pass"
                                                                                                            class="form-control"
                                                                                                            placeholder="Enter Current Password"
                                                                                                            id="txtCurrentPass">
                                                                                                        <span
                                                                                                            id="usernamecheck"
                                                                                                            style="color: red;"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!--/span-->
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group has-danger">
                                                                                                        <label
                                                                                                            class="control-label">New
                                                                                                            Password
                                                                                                            *</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            name="New_Pass"
                                                                                                            class="form-control form-control-danger"
                                                                                                            id="txtNewPass"
                                                                                                            placeholder="Enter New Password">
                                                                                                        <span
                                                                                                            id="lblError"
                                                                                                            style="color: red;"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!--/span-->
                                                                                            </div>
                                                                                            <!--/row-->
                                                                                            <div class="row p-t-20">
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            class="control-label">New
                                                                                                            Passord
                                                                                                            Repet
                                                                                                            *</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            name="New_Pass_repet"
                                                                                                            class="form-control"
                                                                                                            id="txtNewPassRepet"
                                                                                                            placeholder="Enter New PAssword">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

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