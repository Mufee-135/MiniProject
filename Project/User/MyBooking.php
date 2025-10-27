<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Booking</title>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f9fafd;
        margin: 0;
        padding: 20px;
        color: #333;
    }

    form {
        max-width: 900px;
        margin: 30px auto;
        background-color: #ffffff;
        padding: 20px 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th, td {
        padding: 14px 18px;
        vertical-align: middle;
    }

    th {
        background-color: #1fb8adff;
        color: white;
        font-weight: 600;
        font-size: 16px;
    }

    tr:nth-child(even) {
        background-color: #f7f9fb;
    }

    tr:hover {
        background-color: #d1e9e9;
        transition: background-color 0.3s ease;
    }

    a {
        display: inline-block;
        padding: 6px 12px;
        background-color: #1fb8adff;
        color: white;
        text-decoration: none;
        font-weight: 600;
        border-radius: 6px;
        transition: background-color 0.3s ease;
        font-size: 14px;
    }

    a:hover {
        background-color: #147e7b;
    }

    /* Responsive */
    @media (max-width: 600px) {
        form {
            padding: 15px 20px;
        }

        th, td {
            padding: 10px 8px;
            font-size: 14px;
        }

        a {
            font-size: 12px;
            padding: 5px 10px;
        }
    }
</style>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="367" border="1">
    <tr>
      <td width="36">Sl.No</td>
      <td width="75">Booking Date</td>
      <td width="108">Booking Amount</td>
      <td width="56">Cart Qty</td>
      <td width="58">Action</td>
    </tr>
    
     <?php
  $i=0;
 $Query="select * from  tbl_cart c inner join tbl_booking b on c.booking_id=b.booking_id";
$result=$Con->query($Query);
while($row=$result->fetch_assoc())
{
$i++;	
 ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["booking_date"];?></td>
      <td><?php echo $row["booking_amount"];?></td>
       <td><?php echo $row["cart_qty"];?></td>
        <td><a href="ViewBookedProduct.php?bid=<?php echo $row['booking_id'];?>">ViewBookedProduct</a>
       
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
