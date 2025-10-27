<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_GET['pid']))
{
	$upQry="update tbl_booking set booking_status=2 where booking_id='".$_GET['pid']."'";
	if($Con->query($upQry))
		{
			?>
			<script>
			alert("Packed");
			window.location="ViewBooking.php";
			</script>
			<?php
		} 
}
if(isset($_GET['sid']))
{
	$upQry="update tbl_booking set booking_status=3 where booking_id='".$_GET['sid']."'";
	if($Con->query($upQry))
		{
			?>
			<script>
			alert("Shipped");
			window.location="ViewBooking.php";
			</script>
			<?php
		} 
}


	?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Booking Status</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5f7fa;
        margin: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th, td {
        padding: 12px;
        text-align: left;
        vertical-align: top;
    }

    th {
        background-color: #2c3e50;
        color: #fff;
        text-transform: uppercase;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    img {
        border-radius: 4px;
    }

    a {
        display: inline-block;
        padding: 6px 10px;
        /* background-color: #2980b9; */
        color: white;
        text-decoration: none;
        border-radius: 4px;
        margin-top: 5px;
    }

    /* a:hover {
        background-color: #1c5980;
    } */

    td > a + a {
        margin-left: 8px;
    }
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Sl.No</td>
      <td>User Details</td>
      <td>Product Photo</td>
      <td>Name</td>
      <td>Details</td>
      <td>Price</td>
      <td>Category</td>
      <td>Booking Date</td>
      <td>Booking Amount</td>
      <td>Cart Qty</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$query="select * from tbl_cart c inner join tbl_booking b on c.booking_id=b.booking_id inner join tbl_product p on p.product_id=c.product_id inner join tbl_user u on u.user_id=b.user_id inner join tbl_category ct on ct.category_id=p.category_id";
	$result=$Con->query($query);
while($row=$result->fetch_assoc())
{
$i++;	
 ?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['user_name'];?>
      <?php echo $row['user_email'];?>
      <?php echo $row['user_contact']?>
	  </td>
      <td><img src="../Assets/Files/Product/Photo/<?php echo $row['product_photo'];?>" width="100" height="100" /></td>
      <td><?php echo $row['product_name']?></td>
      <td><?php echo $row['product_details']?></td>
      <td><?php echo $row['product_price']?></td>
      <td><?php echo $row['category_name']?></td>
      <td><?php echo $row['booking_date']?></td>
      <td><?php echo $row['booking_amount']?></td>
      <td><?php echo $row['cart_qty']?></td>
      <td>
       <?php 
	  if($row['booking_status']==1)
	  {
		  echo 'Booked';
		  ?>
          <a href="ViewBooking.php?pid=<?php echo $row['booking_id']?>">Pack</a>
          <?php
	  }
	 
	  else if($row['booking_status']==2)
	  {
		  echo "Product Packed";
		   ?>
          <a href="ViewBooking.php?sid=<?php echo $row['booking_id']?>">Ship</a>
          <?php
	  }
	 
	  else if($row['booking_status']==3)
	  {
		  echo 'Product Shipped';
		 
	  }
	   else if($row['booking_status']==4)
	  {
		  echo 'Product Collected';
		  
	  }
	  else if($row['booking_status']==5)
	  {
		  echo 'Amount Paid';
	  }
	  else if($row['booking_status']==6)
	  {
		  echo 'Product Delivered';
	  }
	  ?>
      </td>
    </tr>
    <?php
}
?>
  </table>
</form>
</body>
</html>
<?php
include("Foot.php");
?>