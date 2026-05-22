
<!DOCTYPE html>
<?php
include("connection/connect.php");
error_reporting(0);
session_start();

if(empty($_SESSION['user_id']))  //if usser is not login redirected baack to login page
{
	header('location:login.php');
}
?>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title></title>
    </head>
    <body>
        <?php
            if($_GET['minValue'] != null) {
                
                 $min = $_GET['minValue'];
                 $max = $_GET['maxValue'];
                 alert($min);
                $stmt = $db->prepare("select * from dishes AND price BETWEEN '$min' AND '$max'");
									$stmt->execute();
									$products = $stmt->get_result();
									if (!empty($products)) 
									{
									foreach($products as $product)
										{
        ?>
        <div class="col-md-6 mb-2">
            <div class="bg-light mb-4">
                <div class="position-relative">
                <?php echo '<img src="Restaurant_admin/Res_img/dishes/'.$product['img'].'" alt="Food logo">'; ?>
                    <a href="" class="position-absolute w-100 h-100 d-flex flex-column align-items-center justify-content-center   text-decoration-none p-4" style="top: 0; left: 0; background: rgba(0, 0, 0, .4);">
                        <h4 class="text-center text-white font-weight-medium mb-3"><?php echo $product['title']; ?></h4>

                    </a>
                </div>
                <p class="m-0 p-4">Slogan:<?php echo $product['slogan']; ?></p>
                                          
                <p class="m-0 p-4">Price:<i class='fa fa-rupee'></i>.<?php echo $product['price']; ?></p>
                
            </div>
        </div>
        <?php }
            } else {
                //out.println("No data found....");
            }
        }
            ?>
    </body>
</html>
