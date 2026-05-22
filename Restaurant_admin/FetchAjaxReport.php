
<?php
//print_r($_POST);

include("connection/connect.php");
error_reporting(0);
session_start();

   
    //extract($_POST);
    //$view_rec = "SELECT * FROM  patientInfo ";
    echo $name; 
         //$sql="SELECT MAX(DATENAME(MM,date)) AS OrderMonth, COUNT(1) AS counted  FROM users_orders where rs_id = '$id' AND date between month($sdate) AND month($edate) GROUP BY MONTH(date)";
		//$sql="SELECT MAX(DATENAME(MM,date)) AS OrderMonth, COUNT(1) AS counted  FROM users_orders where rs_id = '$id' AND date between month($sdate) AND month($edate) GROUP BY MONTH(date)";
       // $sql = "SELECT users_orders.rs_id , restaurant.title , count(*) AS 'counted' from users_orders , restaurant where users_orders.rs_id = '$id' AND users_orders.date between month($sdate) AND month($edate) group by users_orders.rs_id ORDER BY counted ";
        $sql ="SELECT users_orders.rs_id ,restaurant.title , count(*) AS 'counted' from users_orders , restaurant where users_orders.rs_id = '$id'  AND users_orders.rs_id = restaurant.rs_id group by users_orders.rs_id ORDER BY counted ";

         $query=mysqli_query($db,$sql);
									
		while($rows=mysqli_fetch_array($query))
		{
				 //echo '<option value="'.$rows['rs_id'].'" >'.$rows['title'].'</option>';
	    

echo "Hello";
        echo "<h4 class='card-title'>";echo $name; 
        echo "</h4>
                             
        <div class='table-responsive m-t-40'>
            <table id='myTable' class='table table-bordered table-striped'>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>Total Orders</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>";
                        echo $rows['rs_id'];
                        "</td><td>";
                        echo $rows['counted'];
                        "</td><td>";
                        echo $rows['title'];
                        "</td>
                        
                    </tr>
                </tbody>
            </table>
        </div>";
        }
        
   



?>