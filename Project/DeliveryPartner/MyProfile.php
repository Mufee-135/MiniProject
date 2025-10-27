<?php
include("../Assets/Connection/Connection.php");

session_start();
include("Head.php");
$SelQry = "select * from tbl_deliverypartner u inner join tbl_place p on u.place_id=p.place_id where deliverypartner_id=" . $_SESSION['bid'];
$result = $Con->query($SelQry);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
<h4>My Profile</h4>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f2f5f7;
        padding: 30px;
        margin: 0;
        color: #333;
    }

    table {
        margin: 0 auto;
        border-collapse: collapse;
        width: 50%;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    td {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
        font-size: 15px;
    }

    td:first-child {
        font-weight: bold;
        background-color: #f8f9fa;
        width: 40%;
        color: #333;
    }

    td[colspan="2"] {
        text-align: center;
        padding: 20px;
        background-color: #f1f1f1;
        border-bottom: none;
    }

    a {
        text-decoration: none;
        color: #ffffff;
        background-color: #1fb8ad;
        padding: 10px 20px;
        margin: 5px;
        border-radius: 5px;
        font-weight: 600;
        display: inline-block;
        transition: background-color 0.3s ease;
    }


    a:hover {
        background-color: #147e7b;
    }

    @media (max-width: 768px) {
        table {
            width: 90%;
        }

        td {
            font-size: 14px;
            padding: 10px 15px;
        }

        a {
            padding: 8px 14px;
            font-size: 14px;
        }
    }
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td>Name</td>
      <td><?php echo $row['deliverypartner_name'] ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $row['deliverypartner_email'] ?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $row['deliverypartner_contact'] ?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $row['deliverypartner_address'] ?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $row['place_name'] ?></td>
    </tr>
    <tr>
      <td colspan="2">
        <a href="EditProfile.php">Edit Profile</a>
        <a href="ChangePassword.php">Change Password</a>
      </td>
    </tr>
  </table>
</form>
</body>
</html>

<?php
include("Foot.php");
?>
