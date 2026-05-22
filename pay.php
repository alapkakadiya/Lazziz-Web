

<?php

require('config.php');
require('razorpay-php/Razorpay.php');
session_start();
include("connection/connect.php");
// Create the Razorpay Order

use Razorpay\Api\Api;

$api = new Api($keyId, $keySecret);

//
// We create an razorpay order using orders api
// Docs: https://docs.razorpay.com/docs/orders
//

$amount = $_SESSION['tp'];
$query = mysqli_query($db, "select * from users where u_id='" . $_SESSION["user_id"] . "'");
$row = mysqli_fetch_array($query);
$email = $row['username'];
$phone = $row['phone'];

$orderData = [
    'receipt'         => 3456,
    'amount'          => $amount * 100, // 2000 rupees in paise
    'currency'        => 'INR',
    'payment_capture' => 1 // auto capture
];

$razorpayOrder = $api->order->create($orderData);

$razorpayOrderId = $razorpayOrder['id'];
$_SESSION['Payment_id'] = $razorpayOrder;
$_SESSION['razorpay_order_id'] = $razorpayOrderId;

//echo "Hello";
//echo $razorpayOrder;
//echo $razorpayOrderId;
$displayAmount = $amount = $orderData['amount'];
$uid = $_SESSION["user_id"];

//mysqli_query($db, "update  users_orders_master set Payment_Id = '$razorpayOrder' , Razorpay_Order_Id = '$razorpayOrderId' where u_id='$uid' ");


if ($displayCurrency !== 'INR')
{
    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
    $exchange = json_decode(file_get_contents($url), true);

    $displayAmount = $exchange['rates'][$displayCurrency] * $amount / 100;
}

$checkout = 'automatic';

if (isset($_GET['checkout']) and in_array($_GET['checkout'], ['automatic', 'manual'], true))
{
    $checkout = $_GET['checkout'];
}

$data = [
    "key"               => $keyId,
    "amount"            => $amount,
    "name"              => "LAZZIZ",
    "description"       => "Tron Legacy",
    "image"             => "https://s29.postimg.org/r6dj1g85z/daft_punk.jpg",
    "prefill"           => [
    "name"              => "Daft Punk",
    "email"             => $email,
    "contact"           => $phone,
    ],
    "notes"             => [
    "address"           => "Hello World",
    "merchant_order_id" => "12312321",
    ],
    "theme"             => [
    "color"             => "#F37254"
    ],
    "order_id"          => $razorpayOrderId,
];

if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = $displayCurrency;
    $data['display_amount']    = $displayAmount;
}

$json = json_encode($data);

require("checkout/{$checkout}.php");
