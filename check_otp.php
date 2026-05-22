<?php
session_start();
$con=mysqli_connect('localhost:3307','root','','online_rest');
$otp=$_POST['otp'];
//$email=$_SESSION['EMAIL'];
$uid = $_SESSION["user_id"];
$res=mysqli_query($con,"select * from users where u_id='$uid' and otp='$otp'");
$count=mysqli_num_rows($res);
if($count>0){
	mysqli_query($con,"update users set otp='' where  u_id='$uid'");
	$_SESSION["user_id"] = $uid;
	//$_SESSION['IS_LOGIN']=$email;
	echo "yes";
}else{
	echo "not_exist";
}
?>