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
                                                                    <h4 class="card-title mb-0">Add Restaurant</h4>
                                                                    <div class="dropdown dropdown-arrow-none">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="container-fluid">



                                                                <!-- Start Page Content -->

                                                                <div class="col-lg-12">
                                                                    <div class="card card-outline-primary">
                                                                        <div class="card-header">
                                                                            <h4 class="m-b-0 text-white">Add Restaurant
                                                                            </h4>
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
                                                                                                    class="control-label">Restaurant
                                                                                                    Name</label>
                                                                                                <input type="text"
                                                                                                    name="res_name"
                                                                                                    class="form-control"
                                                                                                    placeholder="John doe"
                                                                                                    id="example-text-input-1"
                                                                                                    onkeypress="return isFname(event)">
                                                                                                <span id="usernamecheck"
                                                                                                    style="color: red;"></span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="form-group has-danger">
                                                                                                <label
                                                                                                    class="control-label">Bussiness
                                                                                                    E-mail</label>
                                                                                                <input type="text"
                                                                                                    name="email"
                                                                                                    class="form-control form-control-danger"
                                                                                                    id="exampleInputEmail1"
                                                                                                    onkeyup="ValidateEmail();"
                                                                                                    placeholder="example@gmail.com">
                                                                                                <span id="lblError"
                                                                                                    style="color: red;"></span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                    </div>
                                                                                    <!--/row-->
                                                                                    <div class="row p-t-20">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label
                                                                                                    class="control-label">Phone
                                                                                                </label>
                                                                                                <input type="text"
                                                                                                    name="phone"
                                                                                                    class="form-control"
                                                                                                    id="example-tel-input-3"
                                                                                                    placeholder="555-555-5555"
                                                                                                    onkeypress="return isNumber(event)">
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="form-group has-danger">
                                                                                                <label
                                                                                                    class="control-label">Lincense
                                                                                                    Number</label>
                                                                                                <input type="text"
                                                                                                    name="lincense"
                                                                                                    id="example-lincense-input-3"
                                                                                                    class="form-control form-control-danger"
                                                                                                    onkeypress="return isLincense(event)"
                                                                                                    placeholder="12345678909876">
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                    </div>
                                                                                    <!--/row-->
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label
                                                                                                    class="control-label">Open
                                                                                                    Hours</label>
                                                                                                <select name="o_hr"
                                                                                                    class="form-control custom-select"
                                                                                                    data-placeholder="Choose a Category">
                                                                                                    <option>--Select
                                                                                                        your Hours--
                                                                                                    </option>
                                                                                                    <option value="6am">
                                                                                                        6am</option>
                                                                                                    <option value="7am">
                                                                                                        7am</option>
                                                                                                    <option value="8am">
                                                                                                        8am</option>
                                                                                                    <option value="9am">
                                                                                                        9am</option>
                                                                                                    <option
                                                                                                        value="10am">
                                                                                                        10am</option>
                                                                                                    <option
                                                                                                        value="11am">
                                                                                                        11am</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <!--/span-->
                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label
                                                                                                    class="control-label">Close
                                                                                                    Hours</label>
                                                                                                <select name="c_hr"
                                                                                                    class="form-control custom-select"
                                                                                                    data-placeholder="Choose a Category">
                                                                                                    <option>--Select
                                                                                                        your Hours--
                                                                                                    </option>
                                                                                                    <option value="3pm">
                                                                                                        3pm</option>
                                                                                                    <option value="4pm">
                                                                                                        4pm</option>
                                                                                                    <option value="5pm">
                                                                                                        5pm</option>
                                                                                                    <option value="6pm">
                                                                                                        6pm</option>
                                                                                                    <option value="7pm">
                                                                                                        7pm</option>
                                                                                                    <option value="8pm">
                                                                                                        8pm</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label
                                                                                                    class="control-label">Open
                                                                                                    Days</label>
                                                                                                <select name="o_days"
                                                                                                    class="form-control custom-select"
                                                                                                    data-placeholder="Choose a Category"
                                                                                                    tabindex="1">
                                                                                                    <option>--Select
                                                                                                        your Days--
                                                                                                    </option>
                                                                                                    <option
                                                                                                        value="mon-tue">
                                                                                                        mon-tue</option>
                                                                                                    <option
                                                                                                        value="mon-wed">
                                                                                                        mon-wed</option>
                                                                                                    <option
                                                                                                        value="mon-thu">
                                                                                                        mon-thu</option>
                                                                                                    <option
                                                                                                        value="mon-fri">
                                                                                                        mon-fri</option>
                                                                                                    <option
                                                                                                        value="mon-sat">
                                                                                                        mon-sat</option>
                                                                                                    <option
                                                                                                        value="24hr-x7">
                                                                                                        24hr-x7</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>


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
                                                                                        <!--/span-->



                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">
                                                                                                <label
                                                                                                    class="control-label">Select
                                                                                                    Category</label>
                                                                                                <select name="c_name"
                                                                                                    class="form-control custom-select"
                                                                                                    data-placeholder="Choose a Category"
                                                                                                    tabindex="1">
                                                                                                    <option>--Select
                                                                                                        Category--
                                                                                                    </option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="col-md-6">
                                                                                            <div class="form-group">

                                                                                                <label
                                                                                                    class="control-label">Pincode</label>
                                                                                                <input
                                                                                                    class="form-control form-control-danger"
                                                                                                    type="text"
                                                                                                    name="pin"
                                                                                                    id="example-pin-input-3"
                                                                                                    placeholder="Pincode"
                                                                                                    onkeypress="return isPin(event)">

                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                    <!--/row-->
                                                                                    <h5 class="box-title m-t-40">Store
                                                                                        Address</h5>
                                                                                    <hr>
                                                                                    <div class="row">
                                                                                        <div class="col-md-12 ">
                                                                                            <div class="form-group">

                                                                                                <textarea name="address"
                                                                                                    type="text"
                                                                                                    style="height:100px;"
                                                                                                    maxlength='100'
                                                                                                    class="form-control"></textarea>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <!--/span-->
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