<?php
session_start();
error_reporting(0);
include("connection/connect.php");
if (isset($_POST['submit'])) {
    if (!empty($_SESSION['cart'])) {
        foreach ($_POST['quantity'] as $key => $val) {
            if ($val == 0) {
                unset($_SESSION['cart'][$key]);
            } else {
                $_SESSION['cart'][$key]['quantity'] = $val;
            }
        }
        echo "<script>alert('Your Cart has been Updated');</script>";
    }
}
// Code for Remove a Product from Cart
if (isset($_POST['remove_code'])) {

    if (!empty($_SESSION['cart'])) {
        foreach ($_POST['remove_code'] as $key) {

            unset($_SESSION['cart'][$key]);
        }
        echo "<script>alert('Your Cart has been Updated');</script>";
    }
}
// code for insert product in order table


if (isset($_POST['ordersubmit'])) {
    $gtotal = $_POST['gtotal'];
    // echo "<script>alert($gtotal)</script> " ;

    if (empty($_SESSION["user_id"])) {
        header('location:login.php');
    } else {
       
        $rid = $_SESSION['restaurant_id'];
        
        //$price=
        $quantity = $_POST['quantity'];
        
        $pdd = $_SESSION['pid'];
        $dish = $_SESSION['dish'];
        

        $mql="select * from dishes where dish_id=$dish";
		$newquery=mysqli_query($db,$mql);
	    $fetch=mysqli_fetch_array($newquery);
        $restaurant_id = $fetch['rs_id'];
        $title = $fetch['title'];
        $price = $fetch['price'];

       
        $value = array_combine($pdd,$quantity);
        
        mysqli_query($db, "insert into users_orders_master(u_id,totalPrice) values('".$_SESSION['user_id']."','$gtotal')");
        $_SESSION['oid'] = $db->insert_id;
        foreach ($value as $qty  => $val) {

            $od = $_SESSION['oid'];
           
            $rsidQuery="select * from dishes where dish_id=$qty";
            $query=mysqli_query($db,$rsidQuery);
            $fetch_rs_id=mysqli_fetch_array($query);
            $rs = $fetch_rs_id['rs_id'];

            $p = $fetch_rs_id['price']*$val; // $p = total quantity * food price

            echo "<script>alert($p)</script> " ;
             //mysqli_query($db, "insert into orders(u_id,price,quantity,dish_id,rs_id) values('".$_SESSION['user_id']."','$price','$val','$qty','$rid')");
             mysqli_query($db, "insert into users_orders(o_id,quantity,dish_id,rs_id,total_food_price) values('$od','$val','$qty','$rs','$p')");
            
            header('location:payment_method.php');
        }
    } 
}

// code for billing address updation



// code for Shipping address updation
if (isset($_POST['shipupdate'])) {
    
    $saddress = $_POST['shippingaddress'];
    $sstate = $_POST['shippingstate'];
    $scity = $_POST['shippingcity'];
    $spincode = $_POST['shippingpincode'];
    $query = mysqli_query($db, "update users set shippingAddress='$saddress',shippingState='$sstate',shippingCity='$scity',shippingPincode='$spincode' where u_id='" . $_SESSION["user_id"] . "'");
    if ($query) {
        echo "<script>alert('Shipping Address has been updated');</script>";
        
    }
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
        <script>
		function isNumber(evt) 
		{
 			evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('qty');
  			if (charCode > 31 && (charCode < 48 || charCode > 57)) 
			{
    				return false;
 			}
  			else
		    {
				if (tel.value.length < 3)
				{
					return true;
				}
				 else 
				{
					//alert("Please enter only 10 Numbers.");
					return false;
					
				} 
			}
		}
	</script>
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
                        <li class='active'>Shopping Cart</li>
                    </ul>
                </div><!-- /.breadcrumb-inner -->
            </div><!-- /.container -->
        </div><!-- /.breadcrumb -->

        <div class="body-content outer-top-xs">
            <div class="container">
                <div class="row inner-bottom-sm">
                    <div class="shopping-cart">
                        <div class="col-md-12 col-sm-12 shopping-cart-table ">
                            <div class="table-responsive">
                                <form name="cart" method="post">	
<?php
if (!empty($_SESSION['cart'])) {
    ?>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="cart-romove item">Remove</th>
                                                    <th class="cart-description item">Image</th>
                                                    <th class="cart-product-name item">Food Name</th>

                                                    <th class="cart-qty item">Quantity</th>
                                                    <th class="cart-sub-total item">Price Per unit</th>

                                                    <th class="cart-total last-item">Grandtotal</th>
                                                </tr>
                                            </thead><!-- /thead -->
                                            <tfoot>
                                                <tr>
                                                    <td colspan="7">
                                                        <div class="shopping-cart-btn">
                                                            <span class="">
                                                                <a href="javascript:window.history.go(-1)" class="btn btn-upper btn-primary outer-left-xs">Continue Shopping</a>
                                                                <input type="submit" name="submit" value="Update shopping cart" class="btn btn-upper btn-primary pull-right outer-right-xs">
                                                            </span>
                                                        </div><!-- /.shopping-cart-btn -->
                                                    </td>
                                                </tr>
                                            </tfoot>
                                            <tbody>
    <?php
    $pdtid = array();
    $sql = "SELECT * FROM dishes WHERE dish_id IN(";
    foreach ($_SESSION['cart'] as $id => $value) {
        $sql .= $id . ",";
    }
    $sql = substr($sql, 0, -1) . ") ORDER BY dish_id ASC";
    $query = mysqli_query($db, $sql);
    $totalprice = 0;
    $totalqunty = 0;
    if (!empty($query)) {
        while ($row = mysqli_fetch_array($query)) {
            $quantity = $_SESSION['cart'][$row['dish_id']]['quantity'];
            $subtotal = $_SESSION['cart'][$row['dish_id']]['quantity'] * $row['price'];
            $totalprice += $subtotal;
            $_SESSION['qnty'] = $totalqunty += $quantity;
            $_SESSION['dish'] = $row['dish_id'];
            array_push($pdtid, $row['dish_id']);
//print_r($_SESSION['pid'])=$pdtid;exit;
            ?>

                                                        <tr>
                                                            <td class="romove-item"><input type="checkbox" name="remove_code[]" value="<?php echo htmlentities($row['dish_id']); ?>" /></td>
                                                            <td class="cart-image">
                                                                <a class="entry-thumbnail" href="detail.html">
                                                                    <img src="Restaurant_admin/Res_img/dishes/<?php echo $row['img']; ?>" alt="" width="100" height="100">
                                                                </a>
                                                            </td>
                                                            <td class="cart-product-name-info">
                                                                <h4 class='cart-product-description'>
                                                                <a href="my_cart.php?dishid=<?php echo $row['dish_id'] ?>" ><?php echo $row['title'] ?></a>
                                                                    </h4>
                                                            </td>
                                                            <td class="cart-product-quantity">
                                                                <div class="quant-input">
                                                                    <div class="arrows">
                                                                        <div class="arrow plus gradient"><span class="ir"><i class="icon fa fa-sort-asc"></i></span></div>
                                                                        <div class="arrow minus gradient" ><span class="ir"><i class="icon fa fa-sort-desc"></i></span></div>
                                                                    </div>
                                                                    <input  onkeypress="return isNumber(event)" id="qty" type="text" value="<?php echo $_SESSION['cart'][$row['dish_id']]['quantity']; ?>" name="quantity[<?php echo $row['dish_id']; ?>]">

                                                                </div>
                                                            </td>
                                                            <td class="cart-product-sub-total"><span class="cart-sub-total-price"><?php echo "Rs" . " " . $row['price']; ?></span></td>

                                                            <td class="cart-product-grand-total"><span class="cart-grand-total-price"><?php echo ($_SESSION['cart'][$row['dish_id']]['quantity'] * $row['price']); ?></span></td>
                                                        </tr>

        <?php
        }
    }
    $_SESSION['pid'] = $pdtid;
    ?>

                                            </tbody><!-- /tbody -->
                                        </table><!-- /table -->

                                </div>
                            </div>
                            <!-- /.shopping-cart-table -->		

                            <div class="col-md-4 col-sm-12 estimate-ship-tax">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>
                                                <span class="estimate-title">Shipping Address</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="form-group">
    <?php
    $query = mysqli_query($db, "select * from users where u_id='" . $_SESSION["user_id"] . "'");
    while ($row = mysqli_fetch_array($query)) {
        ?>

                                                        <div class="form-group">
                                                            <label class="info-title" for="Shipping Address">Shipping Address<span>*</span></label>
                                                            <textarea class="form-control unicase-form-control text-input"  name="shippingaddress" required="required"><?php echo $row['shippingAddress']; ?></textarea>
                                                        </div>



                                                        <div class="form-group">
                                                            <label class="info-title" for="Billing State ">Shipping State  <span>*</span></label>
                                                            <input type="text" class="form-control unicase-form-control text-input" id="shippingstate" name="shippingstate" value="<?php echo $row['shippingState']; ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="info-title" for="Billing City">Shipping City <span>*</span></label>
                                                            <input type="text" class="form-control unicase-form-control text-input" id="shippingcity" name="shippingcity" required="required" value="<?php echo $row['shippingCity']; ?>" >
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="info-title" for="Billing Pincode">Shipping Pincode <span>*</span></label>
                                                            <input type="text" class="form-control unicase-form-control text-input" id="shippingpincode" name="shippingpincode" required="required" value="<?php echo $row['shippingPincode']; ?>" >
                                                        </div>


                                                        <button type="submit" name="shipupdate" class="btn-upper btn btn-primary checkout-page-button">Update</button>
    <?php } ?>


                                                </div>

                                            </td>
                                        </tr>
                                    </tbody><!-- /tbody -->
                                </table><!-- /table -->
                            </div>
                            <div class="col-md-4 col-sm-12 cart-shopping-total">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>

                                                <div class="cart-grand-total">
                                                    Grand Total<span class="inner-left-md"><input type="text" value="<?php echo $_SESSION['tp'] = "$totalprice" . ""; ?>" name="gtotal"/></span>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead><!-- /thead -->
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="cart-checkout-btn pull-right">
                                                    <input type="submit" name="ordersubmit" class="btn btn-primary" value="PROCCED TO CHEKOUT">

                                                </div>
                                            </td>
                                        </tr>
                                    </tbody><!-- /tbody -->
                                </table>
<?php
} else {
    echo "Your shopping Cart is empty";
}
?>
                            </div>			
                        </div>
                </div> 
                </form>

            </div>
</div>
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