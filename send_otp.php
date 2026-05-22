<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
 
include("connection/connect.php"); //INCLUDE CONNECTION
error_reporting(0); // hide undefine index errors
session_start(); // temp sessions

	$username = $_POST['username'];  //fetch records from login form
	//$password = $_POST['password'];
	//&& password='".md5($password)."'
	
	$loginquery ="SELECT * FROM users WHERE username='$username' "; //selecting matching records
	$result=mysqli_query($db, $loginquery); //executing
	$row=mysqli_fetch_array($result);
	
	                        if(is_array($row))  // if matching records in the array & if everything is right
								{
                                    $otp = rand(11111, 99999);
                                    mysqli_query($db, "update users set otp='$otp' where username='$username'");
                                    $html = "Your otp verification code is " . $otp;
                                    $_SESSION['EMAIL'] = $username;
                                    $_SESSION["user_id"] = $row['u_id'];
                                    smtp_mailer($username, 'OTP Verification', $html);
                                    echo "yes";
                                    //$_SESSION["user_id"] = $row['u_id']; // put user id into temp session
										 //header("refresh:1;url=index.php"); // redirect to index.php page
	                            } 
							else
							    {
                                    echo "not_exist";
                                      	//$message = "Invalid Username or Password!"; // throw error
                                }
	 
	
	


function smtp_mailer($to, $subject, $msg) {
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

//Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   //Enable SMTP authentication
        $mail->Username = 'hellolazziz@gmail.com';                     //SMTP username
        $mail->Password = 'bzsefjvwifwqmdoe';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        //Recipients
        $mail->setFrom('hellolazziz@gmail.com', 'LAZZIZ');
        $mail->addAddress($to, 'LAZZIZ');     //Add a recipient
//    $mail->addAddress('ellen@example.com');               //Name is optional
//    $mail->addReplyTo('info@example.com', 'Information');
//    $mail->addCC('cc@example.com');
//    $mail->addBCC('bcc@example.com');
        //Attachments
//    $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
//    $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body = $msg;
//    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->send();
        return 0;
    } catch (Exception $e) {
        return 1;
    }
}

?>