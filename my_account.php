<!DOCTYPE html>
<html lang="en">

    <!-- 1.database-->
    <?php
    session_start(); //temp session
    error_reporting(0); // hide undefine index
    include("connection/connect.php"); // connection
    if(isset($_POST['update']))
	{
		
		$contactno=$_POST['contactno'];
		$query=mysqli_query($db,"update users set phone='$contactno' where u_id='".$_SESSION["user_id"]."'");
		if($query)
		{
         $success = "Your info has been updated";
         
		}
	}

if(isset($_POST['submit']))
{
$sql=mysqli_query($db,"SELECT password FROM  users where password='".md5($_POST['cpass'])."' && u_id='".$_SESSION["user_id"]."'");
$num=mysqli_fetch_array($sql);
if($num>0)
{
 $con=mysqli_query($db,"update users set password='".md5($_POST['newpass'])."' where u_id='".$_SESSION["user_id"]."'");
 $success ="Password Changed Successfully ";
}
else
{
	$message = "Current Password not match !!";
}
}
    ?>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <meta name="description" content="">
        <meta name="author" content="">
        <link rel="icon" href="#">
        <title>Lazziz</title>
        <!-- Bootstrap core CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/font-awesome.min.css" rel="stylesheet">
        <link href="css/animsition.min.css" rel="stylesheet">
        <link href="css/animate.css" rel="stylesheet">
        <!-- Custom styles for this template -->
        <link href="css/style.css" rel="stylesheet"> 

        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
	    
	    <!-- Customizable CSS -->
	    <link rel="stylesheet" href="assets/css/main.css">
	    <link rel="stylesheet" href="assets/css/green.css">
	    <link rel="stylesheet" href="assets/css/owl.carousel.css">
		<link rel="stylesheet" href="assets/css/owl.transitions.css">
		<!--<link rel="stylesheet" href="assets/css/owl.theme.css">-->
		<link href="assets/css/lightbox.css" rel="stylesheet">
		<link rel="stylesheet" href="assets/css/animate.min.css">
		<link rel="stylesheet" href="assets/css/rateit.css">
		<link rel="stylesheet" href="assets/css/bootstrap-select.min.css">

		<!-- Demo Purpose Only. Should be removed in production -
		<link rel="stylesheet" href="assets/css/config.css">

		<link href="assets/css/green.css" rel="alternate stylesheet" title="Green color">
		<link href="assets/css/blue.css" rel="alternate stylesheet" title="Blue color">
		<link href="assets/css/red.css" rel="alternate stylesheet" title="Red color">
		<link href="assets/css/orange.css" rel="alternate stylesheet" title="Orange color">
		<link href="assets/css/dark-green.css" rel="alternate stylesheet" title="Darkgreen color">
		<link rel="stylesheet" href="assets/css/font-awesome.min.css">
		<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
		<link rel="shortcut icon" href="assets/images/favicon.ico">-->
      <script type="text/javascript">
function valid()
{
if(document.chngpwd.cpass.value=="")
{
alert("Current Password Filed is Empty !!");
document.chngpwd.cpass.focus();
return false;
}
else if(document.chngpwd.newpass.value=="")
{
alert("New Password Filed is Empty !!");
document.chngpwd.newpass.focus();
return false;
}
else if(document.chngpwd.cnfpass.value=="")
{
alert("Confirm Password Filed is Empty !!");
document.chngpwd.cnfpass.focus();
return false;
}
else if(document.chngpwd.newpass.value!= document.chngpwd.cnfpass.value)
{
alert("Password and Confirm Password Field do not match  !!");
document.chngpwd.cnfpass.focus();
return false;
}
return true;
}
</script>
    </head>

    <!--header starts-->
    <header id="header" class="header-scroll top-header headrom">
            <!-- .navbar -->
            <nav class="navbar navbar-dark">
                <div class="container">
                    <button class="navbar-toggler hidden-lg-up" type="button" data-toggle="collapse" data-target="#mainNavbarCollapse">&#9776;</button>
                    <a class="navbar-brand" href="index.php"> <img class="img-rounded" src="images/food-picky1-logo.png" alt=""> </a>
                    <div class="collapse navbar-toggleable-md  float-lg-right" id="mainNavbarCollapse">
                        <ul class="nav navbar-nav">
                            <li class="nav-item"> <a class="nav-link active" href="index.php">Home <span class="sr-only">(current)</span></a> </li>
                            <li class="nav-item"> <a class="nav-link active" href="restaurants.php">Restaurants <span class="sr-only"></span></a> </li>
                            <li class="nav-item"><a href="my_cart.php" class="nav-link active"><i class="icon fa fa-shopping-cart"></i> My Cart</a></li>
                            <li class="nav-item"><a href="my_wishlist.php" class="nav-link active"><i class="icon fa fa-heart"></i> WishList</a></li>
                           
                           
							<?php
						if(empty($_SESSION["user_id"])) // if user is not login
							{
								echo '<li class="nav-item"><a href="login.php" class="nav-link active">login</a> </li>
							  <li class="nav-item"><a href="registration.php" class="nav-link active">signup</a> </li>
                             
                              <li class="nav-item"><a href="restaurant_registration.php" class="nav-link active">Register Restaurant</a> </li>';
							}
						else
							{
									//if user is login
									echo '<li class="nav-item"><a href="my_account.php" class="nav-link active"><i class="icon fa fa-user"></i> My Account</a></li>';
									echo  '<li class="nav-item"><a href="your_orders.php" class="nav-link active">your orders</a> </li>';
									echo  '<li class="nav-item"><a href="logout.php" class="nav-link active">logout</a> </li>';
							}

						?>
							 
                        </ul>
						 
                    </div>
                </div>
            </nav>
            <!-- /.navbar -->
        </header>
    <div class="page-wrapper">
        <div class="breadcrumb">
            <div class="container">
                <ul>
                    <li><a href="#" class="active">

                            <!------- 3.Database  ------>
                            <span style="color:red;"><?php echo $message; ?></span>
                            <span style="color:green;">
<?php echo $success; ?>
                            </span>

                        </a></li>

                </ul>
            </div>
        </div>
        <div class="body-content outer-top-bd">
            <div class="container">
                <div class="checkout-box inner-bottom-sm">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="panel-group checkout-steps" id="accordion">
                                <!-- checkout-step-01  -->
                                <div class="panel panel-default checkout-step-01">

                                    <!-- panel-heading -->
                                    <div class="panel-heading">
                                        <h4 class="unicase-checkout-title">
                                            <a data-toggle="collapse" class="" data-parent="#accordion" href="#collapseOne">
                                                <span>1</span>My Profile
                                            </a>
                                        </h4>
                                    </div>
                                    <!-- panel-heading -->

                                    <div id="collapseOne" class="panel-collapse collapse in">

                                        <!-- panel-body  -->
                                        <div class="panel-body">
                                            <div class="row">		
                                                <h4>Personal info</h4>
                                                <div class="col-md-12 col-sm-12 already-registered-login">

<?php
$query = mysqli_query($db, "select * from users where u_id='" . $_SESSION["user_id"] . "'");
while ($row = mysqli_fetch_array($query)) {
    ?>

                                                        <form class="register-form" role="form" method="post">
                                                            <div class="form-group">
                                                                <label class="info-title" for="name">Name<span>*</span></label>
                                                                <input type="text" class="form-control unicase-form-control text-input" value="<?php echo $row['f_name']. " " .  $row['l_name']; ?>" readonly id="name" name="name" required="required">
                                                            </div>



                                                            <div class="form-group">
                                                                <label class="info-title" for="exampleInputEmail1">user Name<span>*</span></label>
                                                                <input type="email" class="form-control unicase-form-control text-input" id="exampleInputEmail1" value="<?php echo $row['username']; ?>" readonly>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="info-title" for="Contact No.">Contact No. <span>*</span></label>
                                                                <input type="text" class="form-control unicase-form-control text-input" id="contactno" name="contactno" required="required" value="<?php echo $row['phone']; ?>"  maxlength="10">
                                                            </div>
                                                            <button type="submit" name="update" class="btn-upper btn btn-primary checkout-page-button">Update</button>
                                                        </form>
<?php } ?>
                                                </div>	
                                                <!-- already-registered-login -->		

                                            </div>			
                                        </div>
                                        <!-- panel-body  -->

                                    </div><!-- row -->
                                </div>
                                <!-- checkout-step-01  -->
                                <!-- checkout-step-02  -->
                                <div class="panel panel-default checkout-step-02">
                                    <div class="panel-heading">
                                        <h4 class="unicase-checkout-title">
                                            <a data-toggle="collapse" class="collapsed" data-parent="#accordion" href="#collapseTwo">
                                                <span>2</span>Change Password
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="collapseTwo" class="panel-collapse collapse">
                                        <div class="panel-body">

                                            <form class="register-form" role="form" method="post" name="chngpwd" onSubmit="return valid();">
                                                <div class="form-group">
                                                    <label class="info-title" for="Current Password">Current Password<span>*</span></label>
                                                    <input type="password" class="form-control unicase-form-control text-input" id="cpass" name="cpass" required="required">
                                                </div>



                                                <div class="form-group">
                                                    <label class="info-title" for="New Password">New Password <span>*</span></label>
                                                    <input type="password" class="form-control unicase-form-control text-input" id="newpass" name="newpass">
                                                </div>
                                                <div class="form-group">
                                                    <label class="info-title" for="Confirm Password">Confirm Password <span>*</span></label>
                                                    <input type="password" class="form-control unicase-form-control text-input" id="cnfpass" name="cnfpass" required="required" >
                                                </div>
                                                <button type="submit" name="submit" class="btn-upper btn btn-primary checkout-page-button">Change </button>
                                            </form> 




                                        </div>
                                    </div>
                                </div>
                                <!-- checkout-step-02  -->

                            </div><!-- /.checkout-steps -->
                        </div>
                        <div class="col-md-4">
					<!-- checkout-progress-sidebar -->
<div class="checkout-progress-sidebar ">
	<div class="panel-group">
		<div class="panel panel-default">
			<div class="panel-heading">
		    	<h4 class="unicase-checkout-title">Your Checkout Progress</h4>
		    </div>
		    <div class="panel-body">
				<ul class="nav nav-checkout-progress list-unstyled">
					<li><a href="my_account.php">My Account</a></li>
					
					<li><a href="your_orders.php">Order History</a></li>
					<li><a href="pending-orders.php">Payment Pending Order</a></li>
				</ul>		
			</div>
		</div>
	</div>
</div> 
<!-- checkout-progress-sidebar -->				</div>
                    </div><!-- /.row -->
                </div><!-- /.checkout-box -->


            </div>
        </div>

        <!-- start: FOOTER -->
        <footer class="footer">
            <div class="container">
                <!-- top footer statrs -->
                <div class="row top-footer">
                    <div class="col-xs-12 col-sm-3 footer-logo-block color-gray">
                        <a href="#"> <img src="images/img.jpg" alt="Footer logo"> </a> <span>Order Delivery &amp; Take-Out </span> 
                    </div>
                    <div class="col-xs-12 col-sm-2 about color-gray">
                        <h5>About Us</h5>
                        <ul>
                            <li><a href="#">About us</a> </li>
                            <li><a href="#">History</a> </li>
                            <li><a href="#">Our Team</a> </li>
                            <li><a href="#">We are hiring</a> </li>
                        </ul>
                    </div>
                    <div class="col-xs-12 col-sm-2 how-it-works-links color-gray">
                        <h5>How it Works</h5>
                        <ul>
                            <li><a href="#">Enter your location</a> </li>
                            <li><a href="#">Choose restaurant</a> </li>
                            <li><a href="#">Choose meal</a> </li>
                            <li><a href="#">Pay via credit card</a> </li>
                            <li><a href="#">Wait for delivery</a> </li>
                        </ul>
                    </div>
                    <!-- <div class="col-xs-12 col-sm-2 pages color-gray">
                        <h5>Pages</h5>
                        <ul>
                           <li><a href="#">Search results page</a> </li>
                           <li><a href="#">User Sing Up Page</a> </li>
                           <li><a href="#">Pricing page</a> </li>
                           <li><a href="#">Make order</a> </li>
                           <li><a href="#">Add to cart</a> </li>
                        </ul>
                     </div> -->
                    <div class="col-xs-12 col-sm-3 popular-locations color-gray">
                        <h5>Popular locations</h5>
                        <ul>
                            <li><a href="#">Surat</a> </li>
                            <li><a href="#">Mumbai</a> </li>
                            <li><a href="#">Vadodra</a> </li>
                            <li><a href="#">Banglore</a> </li>
                            <li><a href="#">Bardoli</a> </li>
                            <li><a href="#">Kadodra</a> </li>
                            <li><a href="#">Puna</a> </li>
                            <li><a href="#">Delhi</a> </li>
                            <li><a href="#">Navi</a> </li>
                            <li><a href="#">Kolkata</a> </li>
                        </ul>
                    </div>
                </div>
                <!-- top footer ends -->
                <!-- bottom footer statrs -->
                <div class="row bottom-footer">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12 col-sm-3 payment-options color-gray">
                                <h5>Payment Options</h5>
                                <ul>
                                    <li>
                                        <a href="#"> <img src="images/paypal.png" alt="Paypal"> </a>
                                    </li>
                                    <li>
                                        <a href="#"> <img src="images/mastercard.png" alt="Mastercard"> </a>
                                    </li>
                                    <li>
                                        <a href="#"> <img src="images/maestro.png" alt="Maestro"> </a>
                                    </li>
                                    <li>
                                        <a href="#"> <img src="images/stripe.png" alt="Stripe"> </a>
                                    </li>
                                    <li>
                                        <a href="#"> <img src="images/bitcoin.png" alt="Bitcoin"> </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-xs-12 col-sm-4 address color-gray">
                                <h5>Address</h5>
                                <p>Maliba Campus, Bardoli-Mahuva Road, Tarsadi, Mahuva-Bardoli Rd, Gopal Vidhyanagar, Bardoli, Gujrat-39435-</p>
                                <h5>Phone: <a href="tel:+080000012222">02625 290 074</a></h5>
                            </div>
                            <div class="col-xs-12 col-sm-5 additional-info color-gray">
                                <h5>Addition informations</h5>
                                <p>Join the thousands of other restaurants who benefit from having their menus on TakeOff</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- bottom footer ends -->
            </div>
        </footer>
        <!-- end:Footer -->
    </div>
    <!-- end:page wrapper -->

    <!-- Bootstrap core JavaScript
    ================================================== -->
    <script src="assets/js/jquery-1.11.1.min.js"></script>
	
	<script src="assets/js/bootstrap.min.js"></script>
	
	<script src="assets/js/bootstrap-hover-dropdown.min.js"></script>
	<script src="assets/js/owl.carousel.min.js"></script>
	
	<script src="assets/js/echo.min.js"></script>
	<script src="assets/js/jquery.easing-1.3.min.js"></script>
	<script src="assets/js/bootstrap-slider.min.js"></script>
    <script src="assets/js/jquery.rateit.min.js"></script>
    <script type="text/javascript" src="assets/js/lightbox.min.js"></script>
    <script src="assets/js/bootstrap-select.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
	<script src="assets/js/scripts.js"></script>

	<!-- For demo purposes – can be removed on production -->
	<!--
	<script src="switchstylesheet/switchstylesheet.js"></script>
	
	<script>
		$(document).ready(function(){ 
			$(".changecolor").switchstylesheet( { seperator:"color"} );
			$('.show-theme-options').click(function(){
				$(this).parent().toggleClass('open');
				return false;
			});
		});

		$(window).bind("load", function() {
		   $('.show-theme-options').delay(2000).trigger('click');
		});
	</script>-->
    <script src="js/jquery.min.js"></script>
    <script src="js/tether.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/animsition.min.js"></script>
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/headroom.js"></script>
    <script src="js/foodpicky.min.js"></script>
    <script src="js/validation.js"></script>
</body>

</html>
