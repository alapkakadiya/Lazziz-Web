<?php 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/phpmailer/src/Exception.php';
require_once __DIR__ . '/vendor/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/src/SMTP.php';

    
    $mail = new PHPMailer;
    $mail->isSMTP();
    
    $mail->Host = 'relay-hosting.secureserver.net';
    $mail->Port = 25;
    $mail->SMTPAuth = false;
    
    $mail->Username = 'test@gmail.com'; // Your Email Username
    $mail->Password = 'test@123'; // Your Email Password
    
    $mail->setFrom('test@gmail.com', 'LAZZIZ'); // Your Compnay Email
    $mail->addAddress('test@gmail.com', 'Dear Customer '); // Your Reciver Email address
     

	// Get the form fields and remove whitespace.
	$name = strip_tags(trim($_POST["name"]));
	$name = str_replace(array("\r","\n"),array(" "," "),$name);
	$email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
	$subjects = trim($_POST["subjects"]);
	$message = trim($_POST["message"]);
	$number = trim($_POST["number"]);

	$email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
	// Check that data was sent to the mailer.
	if ( empty($name) OR empty($subjects) OR empty($number) OR empty($message) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
	// Set a 400 (bad request) response code and exit.
	 	http_response_code(400);
		echo "Please complete the form and try again.";
		 exit;
	}



    if ($mail->addReplyTo($_POST['email'], $_POST['name'])) {
        $mail->Subject = ($_POST['subjects']);
        $mail->isHTML(false);
        $mail->Body = <<<EOT
           This is inquiry form your site DB Justice
            Name: {$_POST['name']}
            Number: {$_POST['number']}
            Email: {$_POST['email']}
            Corporate Law: {$_POST['subjects']}            
            Message: {$_POST['message']}
        EOT;
        if (!$mail->send()) {
                echo "Sorry, something went wrong. Please try again later.";
        } else {
            echo "Thank You! Your message has been sent.";
        }
    } else {
        echo "Please complete the form and try again.";
    };
?>
