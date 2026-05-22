<!DOCTYPE html>
<html lang="en">

<!-- 1.database-->
<?php

session_start(); //temp session
error_reporting(0); // hide undefine index
include("connection/connect.php"); // connection
if(isset($_POST['submit'] )) //if submit btn is pressed
{
     if(empty($_POST['c_name'])||empty($_POST['res_name'])||$_POST['email']==''||$_POST['phone']==''||$_POST['o_hr']==''||$_POST['c_hr']==''||$_POST['o_days']==''||$_POST['address']==''||$_POST['lisence']=='')
		{
			$message = "All fields must be Required!";
		}
	else
	{
		//cheching username & email if already present
	$check_username= mysqli_query($db, "SELECT email FROM  restaurant where email = '".$_POST['email']."' ");
	//$check_email = mysqli_query($db, "SELECT email FROM users where email = '".$_POST['email']."' ");
		

	
	
	if(mysqli_num_rows($check_username) > 0)  //check username
     {
    	$message = 'Restaurant Already exists!';
     }
	
	else{


        $fname = $_FILES['file']['name'];
								$temp = $_FILES['file']['tmp_name'];
								$fsize = $_FILES['file']['size'];
								$extension = explode('.',$fname);
								$extension = strtolower(end($extension));  
								$fnew = uniqid().'.'.$extension;
                                //echo $fnew;
								$store = "Res_img/".basename($fnew);                      // the path to store the upload image
	
					if($extension == 'jpg'||$extension == 'png'||$extension == 'gif' )
					{        
									if($fsize>=1000000)
										{
		
		
                                            $message = 	'Max Image Size is 1024kb !';
	   
										}
		
                                        else
										{
												
                                            //echo "database";
												$res_name=$_POST['res_name'];
                                                $id=$_POST['c_name'];
				                                //print_r($_POST);
                                                //  res_name,email,phone,lincense,o_hr,c_hr,file,c_name,address 
												$sql = "INSERT INTO restaurant(c_id,title,email,phone,lincense,o_hr,c_hr,o_days,address,image) VALUES('".$_POST['c_name']."','".$res_name."','".$_POST['email']."','".$_POST['phone']."','".$_POST['lincense']."','".$_POST['o_hr']."','".$_POST['c_hr']."','".$_POST['o_days']."','".$_POST['address']."','".$fnew."')";  // store the submited data ino the database :images
												//echo $sql;
                                                mysqli_query($db, $sql); 
												move_uploaded_file($temp, $store);
                                                $success = "Restaurant Added successfully! <p>You will be redirected in <span id='counter'>5</span> second(s).</p>
                                                <script type='text/javascript'>
                                                function countdown() {
                                                    var i = document.getElementById('counter');
                                                    if (parseInt(i.innerHTML)<=0) {
                                                        location.href = 'login.php';
                                                    }
                                                   i.innerHTML = parseInt(i.innerHTML)-1;
                                                }
                                                setInterval(function(){ countdown(); },1000);
                                                </script>'";

                                                header("refresh:5;url=index.php"); 
                
	
										}
					}
					else if($extension == '')
					{
						$error = 	'select image';
					}
					else{
					
											$error = 	'invalid extension!';
						
	   
						} 
       
	 //inserting values into db
	
    }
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
   
    <script>
        function checkPasswordMatch() 
        {
            var password = $("#exampleInputPassword1").val();
              var confirmPassword = $("#exampleInputPassword2").val();
           if (password != confirmPassword)
                  $("#divCheckPasswordMatch").html("Password do not match!");
              else
                  $("#divCheckPasswordMatch").html("Password match.");
        }
      </script>
      <script>
		function isNumber(evt) 
		{
 			evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-tel-input-3');
  			if (charCode > 31 && (charCode < 48 || charCode > 57)) 
			{
    				return false;
 			}
  			else
		    {
				if (tel.value.length < 10)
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
      <script type="text/javascript">
            function ValidateEmail() 
            {
             var email = document.getElementById("exampleInputEmail1").value;
             var lblError = document.getElementById("lblError");
             lblError.innerHTML = "";
             var expr = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;	
             if (!expr.test(email)) 
            {
                   lblError.innerHTML = "Invalid email address.";
            }
         }
   </script>
   <script>
		function isPin(evt) 
		{
 		        evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-pin-input-3');
  			if (charCode > 31 && (charCode < 48 || charCode > 57)) 
			{
    				return false;
 			}
  			else
		        {
				if (tel.value.length < 6)
				{
					return true;
				}
				else
				{
					//alert("Please enter only 6 Numbers.");
					return false;
				}
			}
		}
      </script>
      <script>
		function isFname(evt) 
		{
 		   evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-text-input-1');
  			if (charCode > 31 && (charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) ) 
			{
    				return false;
 			}
  			else
		        {
				if (tel.value.length < 20)
				{
					return true;
				}
				else
				{
					//alert("Please enter only Alphabets Numbers.");
					return false;
				}
			}
		}
      </script>
       <script>
		function isLname(evt) 
		{
 		   evt = (evt) ? evt : window.event;
  			var charCode = (evt.which) ? evt.which : evt.keyCode;
			var tel = document.getElementById('example-text-input-2');
  			if (charCode > 31 && (charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) ) 
			{
    				return false;
 			}
  			else
		        {
				if (tel.value.length < 20)
				{
					return true;
				}
				else
				{
					//alert("Please enter only Alphabets Numbers.");
					return false;
				}
			}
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
								<?php echo $success; 
                                echo $error; ?>
										</span>
					  
					</a></li>
                    
                  </ul>
               </div>
            </div>
            <section class="contact-page inner-page">
               <div class="container">
                  <div class="row">
                     <!-- REGISTER -->
                     <div class="col-md-8">
                        <div class="widget">
                           <div class="widget-body">
                              
							  <form action="" method="post" enctype="multipart/form-data">
                                 <div class="row">
								  <div class="form-group col-sm-6">
                                       <label for="exampleInputEmail1">Restaurant Name</label>
                                       <input class="form-control" type="text" name="res_name" id="example-text-input-1" aria-describedby="emailHelp" placeholder="John doe"  onkeypress="return isFname(event)"
                                                         autofocus> 
                                       <span id="usernamecheck" style="color: red;"></span>
                                    </div>
                                    <div class="form-group col-sm-6">
                                       <label for="exampleInputEmail1">Bussiness E-mail</label>
                                       <input class="form-control" type="text" name="email"  id="exampleInputEmail1" placeholder="example@gmail.com"   onkeyup="ValidateEmail();">
                                       <span id="lblError" style="color: red;"></span>
                                    </div>
                                    <div class="form-group col-sm-6">
                                       <label for="exampleInputEmail1">Phone</label>
                                       <input class="form-control" type="text" name="phone" id="example-tel-input-3"  onkeypress="return isNumber(event)" placeholder="9909108590">
                                       
                                    </div>
                                    <div class="form-group col-sm-6">
                                       <label for="exampleInputEmail1">website URL</label>
                                       <input class="form-control" type="text" name="url" placeholder="http://example.com">
                                      
                                    </div>
                                    <!--<div class="form-group col-sm-6">
                                       <label for="exampleInputEmail1">Email address</label>
                                       <input type="text" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email"  onkeyup="ValidateEmail();"> 
                                       <span id="lblError" style="color:red"></span>
                                    </div>-->
                                    
                                    <div class="form-group col-sm-6">
                                    <label class="control-label">Open Hours</label>
                                                    <select name="o_hr" class="form-control custom-select" data-placeholder="Choose a Category">
                                                         <option>--Select your Hours--</option>
                                                            <option value="6am">6am</option>
                                                            <option value="7am">7am</option> 
                                                            <option value="8am">8am</option>
                                                            <option value="9am">9am</option>
                                                            <option value="10am">10am</option>
                                                            <option value="11am">11am</option>
                                                        </select>
                                    </div>
                                    <div class="form-group col-sm-6">
                                    <label class="control-label">Close Hours</label>
                                                    <select name="c_hr" class="form-control custom-select" data-placeholder="Choose a Category">
                                                         <option>--Select your Hours--</option>
                                                              <option value="3pm">3pm</option>
                                                            <option value="4pm">4pm</option> 
                                                            <option value="5pm">5pm</option>
                                                            <option value="6pm">6pm</option>
                                                            <option value="7pm">7pm</option>
                                                            <option value="8pm">8pm</option>
                                                        </select>
                                    </div>
                                    <div class="form-group col-sm-6">
                                    <label class="control-label">Open Days</label>
                                                    <select name="o_days" class="form-control custom-select" data-placeholder="Choose a Category" tabindex="1">
                                                            <option>--Select your Days--</option>
                                                            <option value="mon-tue">mon-tue</option>
                                                            <option value="mon-wed">mon-wed</option> 
                                                            <option value="mon-thu">mon-thu</option>
                                                            <option value="mon-fri">mon-fri</option>
                                                            <option value="mon-sat">mon-sat</option>
                                                            <option value="24hr-x7">24hr-x7</option>
                                                        </select>
                                    </div>
                                    <div class="form-group col-sm-6">
                                        <label class="control-label">Image</label>
                                        <input type="file" name="file" id="lastName" class="form-control form-control-danger" placeholder="12n">
								    </div>

                                    <div class="form-group col-sm-6">
                                    <label class="control-label">Select Category</label>
                                                    <select name="c_name" class="form-control custom-select" data-placeholder="Choose a Category" tabindex="1">
                                                            <option>--Select Category--</option>
                                                            <?php $ssql ="select * from res_category";
													$res=mysqli_query($db, $ssql); 
													while($row=mysqli_fetch_array($res))  
													{
                                                       echo' <option value="'.$row['c_id'].'">'.$row['c_name'].'</option>';;
													}  
                                                 
													?>
                                                         </select>
                                    </div>

                                    <div class="form-group col-sm-6">
                                    <label for="exampleInputEmail1">Lisence Number</label>
                                       <input class="form-control" type="number" mexlength="10" name="lisence" id="example-tel-input-3"  placeholder="9909108590">
                                       
                                    </div>
                                    
                                    <div class="form-group col-sm-12">
                                       <label for="exampleTextarea">Address</label>
                                       <textarea class="form-control" type="text" style="height:100px;" id="exampleTextarea"  name="address" rows="3"></textarea>
                                    </div>
                                   
                                 </div>
                                
                                 <div class="row">
                                    <div class="col-sm-4">
                                       <p> <input type="submit" value="Register" name="submit" class="btn theme-btn"> </p>
                                    </div>
                                 </div>
                              </form>
                           
						   </div>
                           <!-- end: Widget -->
                        </div>
                        <!-- /REGISTER -->
                     </div>
                     <!-- WHY? -->
                     <div class="col-md-4">
                        <!--<h4>Registration is fast, easy, and free.</h4>
                        <p>Once you"re registered, you can:</p>-->
                        <hr>
                        <img src="images/registration_logo.jpg" alt="" class="img-fluid">
                        <p></p>
                        <div class="panel">
                           <div class="panel-heading">
                              <h4 class="panel-title"><a data-parent="#accordion" data-toggle="collapse" class="panel-toggle collapsed" href="#faq1" aria-expanded="false"><i class="ti-info-alt" aria-hidden="true"></i>Can I viverra sit amet quam eget lacinia?</a></h4>
                           </div>
                           <div class="panel-collapse collapse" id="faq1" aria-expanded="false" role="article" style="height: 0px;">
                              <div class="panel-body"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam rutrum ut erat a ultricies. Phasellus non auctor nisi, id aliquet lectus. Vestibulum libero eros, aliquet at tempus ut, scelerisque sit amet nunc. Vivamus id porta neque, in pulvinar ipsum. Vestibulum sit amet quam sem. Pellentesque accumsan consequat venenatis. Pellentesque sit amet justo dictum, interdum odio non, dictum nisi. Fusce sit amet turpis eget nibh elementum sagittis. Nunc consequat lacinia purus, in consequat neque consequat id. </div>
                           </div>
                        </div>
                        <!-- end:panel -->
                        <div class="panel">
                           <div class="panel-heading">
                              <h4 class="panel-title"><a data-parent="#accordion" data-toggle="collapse" class="panel-toggle" href="#faq2" aria-expanded="true"><i class="ti-info-alt" aria-hidden="true"></i>Can I viverra sit amet quam eget lacinia?</a></h4>
                           </div>
                           <div class="panel-collapse collapse" id="faq2" aria-expanded="true" role="article">
                              <div class="panel-body"> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam rutrum ut erat a ultricies. Phasellus non auctor nisi, id aliquet lectus. Vestibulum libero eros, aliquet at tempus ut, scelerisque sit amet nunc. Vivamus id porta neque, in pulvinar ipsum. Vestibulum sit amet quam sem. Pellentesque accumsan consequat venenatis. Pellentesque sit amet justo dictum, interdum odio non, dictum nisi. Fusce sit amet turpis eget nibh elementum sagittis. Nunc consequat lacinia purus, in consequat neque consequat id. </div>
                           </div>
                        </div>
                        <!-- end:Panel -->
                        <h4 class="m-t-20">Contact Customer Support</h4>
                        <p> If you"re looking for more help or have a question to ask, please </p>
                        <p> <a href="contact.html" class="btn theme-btn m-t-15">contact us</a> </p>
                     </div>
                     <!-- /WHY? -->
                  </div>
               </div>
            </section>
           <!-- <section class="app-section">
               <div class="app-wrap">
                  <div class="container">
                     <div class="row text-img-block text-xs-left">
                        <div class="container">
                           <div class="col-xs-12 col-sm-6  right-image text-center">
                              <figure> <img src="images/app.png" alt="Right Image"> </figure>
                           </div>
                           <div class="col-xs-12 col-sm-6 left-text">
                              <h3>The Best Food Delivery App</h3>
                              <p>Now you can make food happen pretty much wherever you are thanks to the free easy-to-use Food Delivery &amp; Takeout App.</p>
                              <div class="social-btns">
                                 <a href="#" class="app-btn apple-button clearfix">
                                    <div class="pull-left"><i class="fa fa-apple"></i> </div>
                                    <div class="pull-right"> <span class="text">Available on the</span> <span class="text-2">App Store</span> </div>
                                 </a>
                                 <a href="#" class="app-btn android-button clearfix">
                                    <div class="pull-left"><i class="fa fa-android"></i> </div>
                                    <div class="pull-right"> <span class="text">Available on the</span> <span class="text-2">Play store</span> </div>
                                 </a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>-->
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