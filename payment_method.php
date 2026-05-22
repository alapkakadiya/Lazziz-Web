<?php
session_start();
error_reporting(0);
include("connection/connect.php");

function sendSMS($mobileNo, $message)
{
   
    $curl = curl_init();

    $api_key = "fr3quZxltjFVwTN6XWGpc0Dv8EzJRmU4HgIKSyOB91onsAheb5BGUK6OA1nRoNFMJa34syf0EcPi8QXL";
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2?authorization=" . $api_key . "&sender_id=TXTIND&message=" . urlencode($message) . "&route=v3&numbers=" . urlencode($mobileNo),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            "cache-control: no-cache"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        // echo $response;
    }
}

if(empty($_SESSION["user_id"]))
{   
header('location:login.php');
}
else{
	if (isset($_POST['submit'])) {
        $paymenttype = $_POST['paymethod'];
        $oid = $_SESSION['oid'];

        if($paymenttype == "PayPal")
        {
            header('location:pay.php');
            mysqli_query($db,"update  users_orders_master set paymentMethod='".$_POST['paymethod']."' , paymentPrice='".$_SESSION['tp']."'  where u_id='".$_SESSION["user_id"]."' and o_id='$oid' and paymentMethod is null ");
		    unset($_SESSION['cart']);

                //echo("You chose the first button. Good choice. :D");
        }
        else if($paymenttype == "COD")
        {
            mysqli_query($db,"update  users_orders_master set 	paymentMethod='".$_POST['paymethod']."' , paymentPrice='".$_SESSION['tp']."' where u_id='".$_SESSION["user_id"]."' and paymentMethod is null ");
            unset($_SESSION['cart']);
            $mobile= mysqli_query($db,"select * from users where u_id='".$_SESSION['user_id']."'");
            $row_Mobile=mysqli_fetch_array($$mobile);
            $m=$row_Mobile['phone'];
      
       sendSMS("$m", "You have sucessfully place an order."); 
            header('location:your_orders.php');
        }
        //echo $paymenttype;
		// mysqli_query($db,"update  users_orders set 	paymentMethod='".$_POST['paymethod']."' where u_id='".$_SESSION["user_id"]."' and paymentMethod is null ");
		// unset($_SESSION['cart']);
	    //header('location:your_orders.php');

	}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Meta -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <meta name="description" content="">
        <meta name="author" content="">
        <link rel="icon" href="#">
        <title>Lazziz System</title>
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

        <!-- Demo Purpose Only. Should be removed in production -->
        <!-- <link rel="stylesheet" href="assets/css/config.css">

        <link href="assets/css/green.css" rel="alternate stylesheet" title="Green color">
        <link href="assets/css/blue.css" rel="alternate stylesheet" title="Blue color">
        <link href="assets/css/red.css" rel="alternate stylesheet" title="Red color">
        <link href="assets/css/orange.css" rel="alternate stylesheet" title="Orange color">
        <link href="assets/css/dark-green.css" rel="alternate stylesheet" title="Darkgreen color">
         Demo Purpose Only. Should be removed in production : END 

        
        
        <link rel="stylesheet" href="assets/css/font-awesome.min.css">


        <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
        
        
        <link rel="shortcut icon" href="assets/images/favicon.ico"> 

         HTML5 elements and media queries Support for IE8 : HTML5 shim and Respond.js -->
        <!--[if lt IE 9]>
                <script src="assets/js/html5shiv.js"></script>
                <script src="assets/js/respond.min.js"></script>
        [endif]-->

    </head>
    <body class="cnt-home">



        <!-- ============================================== HEADER ============================================== -->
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
if (empty($_SESSION["user_id"])) { // if user is not login
    echo '<li class="nav-item"><a href="login.php" class="nav-link active">login</a> </li>
							  <li class="nav-item"><a href="registration.php" class="nav-link active">signup</a> </li>
                             
                              <li class="nav-item"><a href="restaurant_registration.php" class="nav-link active">Register Restaurant</a> </li>';
} else {
    //if user is login
    echo '<li class="nav-item"><a href="my_account.php" class="nav-link active"><i class="icon fa fa-user"></i> My Account</a></li>';
    echo '<li class="nav-item"><a href="your_orders.php" class="nav-link active">your orders</a> </li>';
    echo '<li class="nav-item"><a href="logout.php" class="nav-link active">logout</a> </li>';
}
?>

                        </ul>

                    </div>
                </div>
            </nav>
            <!-- /.navbar -->
        </header>
        <!-- ============================================== HEADER : END ============================================== -->
    <div class="page-wrapper">    
        <div class="breadcrumb">
            <div class="container">
                <div class="breadcrumb-inner">
                    <ul class="list-inline list-unstyled">
                        <li><a href="index.php">Home</a></li>
                        <li class='active'>Payment Method</li>
                    </ul>
                </div><!-- /.breadcrumb-inner -->
            </div><!-- /.container -->
        </div><!-- /.breadcrumb -->

        <div class="body-content outer-top-bd">
	<div class="container">
		<div class="checkout-box faq-page inner-bottom-sm">
			<div class="row">
				<div class="col-md-12">
					<h2>Choose Payment Method</h2>
					<div class="panel-group checkout-steps" id="accordion">
						<!-- checkout-step-01  -->
<div class="panel panel-default checkout-step-01">

	<!-- panel-heading -->
		<div class="panel-heading">
    	<h4 class="unicase-checkout-title">
	        <a data-toggle="collapse" class="" data-parent="#accordion" href="#collapseOne">
	         Select your Payment Method
	        </a>
	     </h4>
    </div>
    <!-- panel-heading -->

	<div id="collapseOne" class="panel-collapse collapse in">

		<!-- panel-body  -->
	    <div class="panel-body">
	    <form name="payment" method="post">
	    <input type="radio" name="paymethod" value="COD" checked="checked">  COD <img src="images/COD.jpg" alt="" height="30" width="50"></br>
	     <input type="radio" name="paymethod" value="PayPal">  RezorPAy  <img src="images/paypal.jpg" alt="" width="90"> </br>
	     <input type="radio" name="paymethod" value="Debit / Credit card"> Debit / Credit card  <img src="images/mastercard.png" alt="" width="50"><br /><br />
	     <input type="submit" value="submit" name="submit" class="btn btn-primary">
	    	

	    </form>		
		</div>
		<!-- panel-body  -->

	</div><!-- row -->
</div>
<!-- checkout-step-01  -->
					  
					  	
					</div><!-- /.checkout-steps -->
				</div>
			</div><!-- /.row -->
		</div><!-- /.checkout-box -->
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

            <script src="switchstylesheet/switchstylesheet.js"></script>

            <script>
                $(document).ready(function () {
                    $(".changecolor").switchstylesheet({seperator: "color"});
                    $('.show-theme-options').click(function () {
                        $(this).parent().toggleClass('open');
                        return false;
                    });
                });

                $(window).bind("load", function () {
                    $('.show-theme-options').delay(2000).trigger('click');
                });
            </script>
            <!-- For demo purposes – can be removed on production : End -->
    </body>
</html>
<?php } ?>