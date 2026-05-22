<!DOCTYPE html>
<html lang="en" >

<head>
  <meta charset="UTF-8">
  <title>login</title>
  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">

  <link rel='stylesheet prefetch' href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900|RobotoDraft:400,100,300,500,700,900'>
<link rel='stylesheet prefetch' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css'>

      <link rel="stylesheet" href="css/login.css">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 

        <style type="text/css">
            .login-form {
                width: 340px;
                margin: 50px auto;
            }
            .login-form form {
                margin-bottom: 15px;
                background: #f7f7f7;
                box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
                padding: 30px;
            }
            .login-form h2 {
                margin: 0 0 15px;
            }
            .form-control, .btn {
                min-height: 38px;
                border-radius: 2px;
            }
            .btn {        
                font-size: 15px;
                font-weight: bold;
            }
            .first_box{margin-top: 10px;}
            #resend_otp{
		display: none;
	}

	.countdown{
		display: table;
		width: 100%;
		text-align: left;
		font-size: 15px;

	}
        </style>

	  <style type="text/css">
	  #buttn{
		  color:#fff;
		  background-color: #ff3300;
	  }
	  </style>
    <script>
            function send_otp() {
                var email = jQuery('#email').val();
                //var pass = jQuery('#password').val();
                $("#loading").show();
                jQuery.ajax({
                    url: 'send_otp.php',
                    type: 'post',
                    data: 'username=' + email,                     
                    success: function (result) {
                        if (result == 'yes') {
                            jQuery('.second_box').show();
                            jQuery('.first_box').hide();
                            $("#loading").hide();
                            timer();
                        }
                        if (result == 'not_exist') {
                            jQuery('#email_error').html('Please enter valid email');
                        }
                    }
                });
            }

            function submit_otp() {
                var otp = jQuery('#otp').val();
                jQuery.ajax({
                    url: 'check_otp.php',
                    type: 'post',
                    data: 'otp=' + otp,
                    success: function (result) {
                        if (result == 'yes') {
                            window.location = 'index.php'
                        }
                        if (result == 'not_exist') {
                            jQuery('#otp_error').html('Please enter valid otp');
                        }
                    }
                });
            }

            function timer(){

var timer2 = "00:31";
var interval = setInterval(function() {


var timer = timer2.split(':');
//by parsing integer, I avoid all extra string processing
var minutes = parseInt(timer[0], 10);
var seconds = parseInt(timer[1], 10);
--seconds;
minutes = (seconds < 0) ? --minutes : minutes;

seconds = (seconds < 0) ? 59 : seconds;
seconds = (seconds < 10) ? '0' + seconds : seconds;
//minutes = (minutes < 10) ?  minutes : minutes;
$('.countdown').html("Resend otp in:  <b class='text-primary'>"+ minutes + ':' + seconds + " seconds </b>");
//if (minutes < 0) clearInterval(interval);
if ((seconds <= 0) && (minutes <= 0)){
  clearInterval(interval);
  $('.countdown').html('');
  $('#resend_otp').css("display","block");
} 
timer2 = minutes + ':' + seconds;
}, 1000);

}
        </script>
         <style>
            .second_box{display:none;}
            .field_error{color:red;}
        </style>
  
</head>

<body>
       <!--  1. Database   -->
        <?php
// include("connection/connect.php"); //INCLUDE CONNECTION
// error_reporting(0); // hide undefine index errors
// session_start(); // temp sessions
// if(isset($_POST['submit']))   // if button is submit
// {
// 	$username = $_POST['username'];  //fetch records from login form
// 	$password = $_POST['password'];
	
// 	if(!empty($_POST["submit"]))   // if records were not empty
//      {
// 	$loginquery ="SELECT * FROM users WHERE username='$username' && password='".md5($password)."'"; //selecting matching records
// 	$result=mysqli_query($db, $loginquery); //executing
// 	$row=mysqli_fetch_array($result);
	
// 	                        if(is_array($row))  // if matching records in the array & if everything is right
// 								{
//                                     	$_SESSION["user_id"] = $row['u_id']; // put user id into temp session
// 										 header("refresh:1;url=index.php"); // redirect to index.php page
// 	                            } 
// 							else
// 							    {
//                                       	$message = "Invalid Username or Password!"; // throw error
//                                 }
// 	 }		
// }
?> 
<!-- Form Mixin-->
<!-- Input Mixin-->
<!-- Button Mixin-->
<!-- Pen Title-->
<div class="pen-title">
  <h1>Login Form</h1>
</div>
<!-- Form Module-->
<div class="module form-module">
  <div class="toggle">
   
  </div>
  <div class="form">
    <h2>Login to your account</h2>

	 <!--  2. Database   -->
   <span style="color:red;"><?php //echo $message; ?></span> 
   <span style="color:green;"><?php //echo $success; ?></span>
   <span style="color:green;" id="email_error" class="field_error"></span>
    <form action="" method="post">
      <div class="form-group first_box">
      <input class="form-control" type="text" id='email' placeholder="Please Enter Email"  name="username"/>
</div>
<!-- <div class="form-group first_box">
      <input class="form-control" id='password' type="password" placeholder="Password" name="password"/>
      </div> -->
      
      <div class="form-group first_box">
                    <button type="button" class="btn btn-primary btn-block" onclick="send_otp()">Send OTP</button>
      </div>
      <div class="form-group second_box">
            <input type="text" id="otp" class="form-control" placeholder="OTP" required="required">
            <span id="otp_error" class="field_error"></span>
      </div>
      <div  class="countdown">
      <a href="#" id="resend_otp" type="button" >Resend</a>
</div>
      <div class="form-group second_box">
           <button type="button" class="btn btn-primary btn-block" onclick="submit_otp()">Submit OTP</button>
      </div>  
      <div id="loading" style="width:150px;display: none; margin-left: auto;margin-right: auto;">
            <img src="loading.gif"height="150" width="150" alt="Loading..."/>
      </div>
      <!--<input type="submit" id="buttn" name="submit" value="login"  />-->
    </form>
  </div>
  
  <div class="cta">Not registered?<a href="registration.php" style="color:#f30;"> Create an account</a></div>
</div>
  <script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
  

  

   



</body>

</html>
