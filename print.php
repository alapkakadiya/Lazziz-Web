<?php 

include("connection/connect.php");
error_reporting(0);
session_start();

if(empty($_SESSION['user_id']))  //if usser is not login redirected baack to login page
{
	header('location:login.php');
}
else
{}
  require ("fpdf/fpdf.php");
  require ("word.php");
  //require "config.php"; 

  //customer and invoice details
  $info=[
    "customer"=>"",
    "shippingAddress"=>",",
    "shippingState"=>"",
    "shippingCity"=>"",
    "shippingPincode"=>"",
    "invoice_no"=>"",
    "invoice_date"=>"",
    "total_amt"=>"",
    "words"=>"",
  ];
  
  //Select Invoice Details From Database
  $oredrNo = $_GET['view_order'];
  $sql="select * from users_orders_master where o_id=$oredrNo";
  $sql_user="select * from users where u_id='".$_SESSION['user_id']."'";
  $res=$db->query($sql);
  $res_user=$db->query($sql_user);
  if($res->num_rows>0){

    if($res_user->num_rows>0){

	  $row=$res->fetch_assoc();
    $rows=$res_user->fetch_assoc();
	  
	  $obj=new IndianCurrency($row["totalPrice"]);
	 

	  $info=[
		"customer"=>$rows["f_name"],
    "shippingAddress"=>$rows["shippingAddress"],
    "shippingState"=>$rows["shippingState"],
    "shippingCity"=>$rows["shippingCity"],
    "shippingPincode"=>$rows["shippingPincode"],
		
		
		"invoice_no"=>$row["o_id"],
		"invoice_date"=>date("d-m-Y",strtotime($row["date"])),
		"total_amt"=>$row["totalPrice"],
		"words"=> $obj->get_words(),
	  ];
  }
  }
  
  //invoice Products
  $products_info=[];
  
  //Select Invoice Product Details From Database
  $sql="select * from users_orders  where o_id=$oredrNo";
  $res=$db->query($sql);
  
  if($res->num_rows>0){
	  while($row=$res->fetch_assoc()){
      $id=$row["dish_id"];
      $sql_dish="select * from dishes  where dish_id=$id";
      $res_dish=$db->query($sql_dish);
      $rows=$res_dish->fetch_assoc();

		   $products_info[]=[
			"name"=>$rows["title"],
			"price"=>$rows["price"],
			"qty"=>$row["quantity"],
			"total"=>$row["total_food_price"],
		   ];
	  }
  }
  
  class PDF extends FPDF
  {
    function Header(){
      
      //Display Company Info
      $this->SetFont('Arial','B',14);
      $this->Cell(50,10,"LAZZIZ",0,1);
      $this->SetFont('Arial','',14);
      $this->Cell(50,7,"Uka Tarsadia,",0,1);
      $this->Cell(50,7,"Bardoli 636002.",0,1);
      $this->Cell(50,7,"PH : 8778731770",0,1);
      
      //Display INVOICE text
      $this->SetY(15);
      $this->SetX(-40);
      $this->SetFont('Arial','B',18);
      $this->Cell(50,10,"INVOICE",0,1);
      
      //Display Horizontal line
      $this->Line(0,48,210,48);
    }
    
    function body($info,$products_info){
      
      //Billing Details
      $this->SetY(55);
      $this->SetX(10);
      $this->SetFont('Arial','B',12);
      $this->Cell(50,10,"Bill To: ",0,1);
      $this->SetFont('Arial','',12);
      $this->Cell(50,7,$info["customer"],0,1);
      $this->Cell(50,7,$info["shippingAddress"],0,1);
      $this->Cell(50,7,$info["shippingState"],0,1);
      $this->Cell(50,7,$info["shippingCity"],0,1);
      //$this->Cell(50,7,$info["shippingPincode"],0,1);
      
      //Display Invoice no
      $this->SetY(55);
      $this->SetX(-60);
      $this->Cell(50,7,"Invoice No : ".$info["invoice_no"]);
      
      //Display Invoice date
      $this->SetY(63);
      $this->SetX(-60);
      $this->Cell(50,7,"Invoice Date : ".$info["invoice_date"]);
      
      //Display Table headings
      $this->SetY(95);
      $this->SetX(10);
      $this->SetFont('Arial','B',12);
      $this->Cell(80,9,"Dish Name",1,0);
      $this->Cell(40,9,"PRICE",1,0,"C");
      $this->Cell(30,9,"QTY",1,0,"C");
      $this->Cell(40,9,"TOTAL",1,1,"C");
      $this->SetFont('Arial','',12);
      
      //Display table product rows
      foreach($products_info as $row){
        $this->Cell(80,9,$row["name"],"LR",0);
        $this->Cell(40,9,$row["price"],"R",0,"R");
        $this->Cell(30,9,$row["qty"],"R",0,"C");
        $this->Cell(40,9,$row["total"],"R",1,"R");
      }
      //Display table empty rows
      for($i=0;$i<12-count($products_info);$i++)
      {
        $this->Cell(80,9,"","LR",0);
        $this->Cell(40,9,"","R",0,"R");
        $this->Cell(30,9,"","R",0,"C");
        $this->Cell(40,9,"","R",1,"R");
      }
      //Display table total row
      $this->SetFont('Arial','B',12);
      $this->Cell(150,9,"TOTAL",1,0,"R");
      $this->Cell(40,9,$info["total_amt"],1,1,"R");
      
      //Display amount in words
      $this->SetY(225);
      $this->SetX(10);
      $this->SetFont('Arial','B',12);
      $this->Cell(0,9,"Amount in Words ",0,1);
      $this->SetFont('Arial','',12);
      $this->Cell(0,9,$info["words"],0,1);
      
    }
    function Footer(){
      
      //set footer position
      $this->SetY(-50);
      $this->SetFont('Arial','B',12);
      $this->Cell(0,10,"from LAZZIZ",0,1,"R");
      $this->Ln(15);
      $this->SetFont('Arial','',12);
      $this->Cell(0,10,"Authorized Signature",0,1,"R");
      $this->SetFont('Arial','',10);
      
      //Display Footer Text
      $this->Cell(0,10,"This is a computer generated invoice",0,1,"C");
      
    }
    
  }
  //Create A4 Page with Portrait 
  $pdf=new PDF("P","mm","A4");
  $pdf->AddPage();
  $pdf->body($info,$products_info);
  $pdf->Output();
?>