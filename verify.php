<?php

require('config.php');
session_start();
include("connection/connect.php");


require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = true;

$error = "Payment Failed";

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

if (empty($_POST['razorpay_payment_id']) === false)
{
    $api = new Api($keyId, $keySecret);

    try
    {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);
    }
    catch(SignatureVerificationError $e)
    {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
}

if ($success === true)
{
    // echo "<script>alert(Your payment was successfully)</script> " ;
    

    // $html = "<p>Your payment was successful</p>
    //          <p>Payment ID: {$_POST['razorpay_payment_id']}</p>";
    $oid = $_SESSION['oid'];
    $razorpayOrder = $_SESSION['Payment_id'];
    $razorpayOrderId = $_SESSION['razorpay_order_id'];

    //echo $oid ;
    //echo $razorpayOrder;
   // echo $razorpayOrderId;
    //mysqli_query($db, "update  users_orders_master set Payment_Id = '$razorpayOrder' , Razorpay_Order_Id = '$razorpayOrderId' where u_id='".$_SESSION['user_id']."' and o_id='$oid'");

       $mobile= mysqli_query($db,"select phone from users where u_id='".$_SESSION['user_id']."'");
       $row_Mobile=mysqli_fetch_array($mobile);
       $m=$row_Mobile['phone'];
       sendSMS("$m", "You have sucessfully place an order.");
        header('location:your_orders.php');
 }
else
{
    $html = "<p>Your payment failed</p>
             <p>{$error}</p>";
}

echo $html;
?>