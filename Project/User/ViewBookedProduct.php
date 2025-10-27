<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

if(isset($_GET['pid']))
{
    $upQry="update tbl_booking set booking_status=3 where booking_id='".$_GET['pid']."'";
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
    $upQry="update tbl_booking set booking_status=4 where booking_id='".$_GET['sid']."'";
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
if(isset($_GET['oid']))
{
    $upQry="update tbl_booking set booking_status=5 where booking_id='".$_GET['oid']."'";
    if($Con->query($upQry))
    {
        ?>
        <script>
        alert("On the way");
        window.location="ViewBooking.php";
        </script>
        <?php
    }
}
if(isset($_GET['did']))
{
    $upQry="update tbl_booking set booking_status=6 where booking_id='".$_GET['did']."'";
    if($Con->query($upQry))
    {
        ?>
        <script>
        alert("Delivered");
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
<title>Booking Details</title>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f7f9;
        margin: 0;
        padding: 30px;
        color: #333;
    }

    form {
        max-width: 1000px;
        margin: 0 auto;
        background: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        word-wrap: break-word;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px 15px;
        text-align: center;
        vertical-align: middle;
        font-size: 14px;
    }

    th {
        background-color: #1fb8adff;
        color: white;
        font-weight: 600;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #d4f0f0;
        transition: background-color 0.3s ease;
    }

    img {
        max-width: 100px;
        max-height: 100px;
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    a {
        text-decoration: none;
        background-color: #1fb8adff;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        transition: background-color 0.3s ease;
        display: inline-block;
        font-size: 13px;
        margin-top: 5px;
    }

    a:hover {
        background-color: #147e7b;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        form {
            padding: 15px 20px;
        }

        th, td {
            padding: 10px 8px;
            font-size: 12px;
        }

        img {
            max-width: 70px;
            max-height: 70px;
        }

        a {
            padding: 5px 10px;
            font-size: 11px;
        }
    }
</style>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <th>Sl.No</th>
      <th>Photo</th>
      <th>Product Name</th>
      <th>Details</th>
      <th>Price</th>
      <th>Category</th>
      <th>Action</th>
    </tr>
     <?php
      $i=0;
      $Query="select * from tbl_cart c 
              inner join tbl_product p on c.product_id=p.product_id 
              inner join tbl_category ct on ct.category_id=p.category_id 
              inner join tbl_booking b on c.booking_id=b.booking_id 
              where c.booking_id='".$_GET['bid']."'";
      $result=$Con->query($Query);
      while($row=$result->fetch_assoc())
      {
          $i++;	
     ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><img src="../Assets/Files/Product/Photo/<?php echo $row['product_photo'];?>" alt="Product Photo" /></td>
      <td><?php echo $row['product_name'];?></td>
      <td><?php echo $row["product_details"];?></td>
      <td><?php echo $row['product_price'];?></td>
      <td><?php echo $row['category_name'];?></td>
      <td>
         <?php 
         if($row['booking_status']==1)
         {
             echo 'Booked';
         }
         else if($row['booking_status']==2)
         {
             echo "Product Packed";
         }
         else if($row['booking_status']==3)
         {
             echo 'Product Shipped';
         }
         else if($row['booking_status']==4)
         {
             echo 'Product is on the way';
         }
         else if($row['booking_status']==5)
         {
             echo 'Paid';
         }
         else if($row['booking_status']==6)
         {
             echo 'Product Delivered';
             ?>
             <br/>
             <a href="Rating.php?rid=<?php echo $row['product_id']?>">Rating</a>
             <?php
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
