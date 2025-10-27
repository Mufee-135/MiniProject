<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$SelQry="select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id  where user_id=".$_SESSION['uid'];
$result=$Con->query($SelQry);
$row=$result->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Profile</title>
<h4>My Profile</h4>
<style>
    body {
      font-family: Arial, sans-serif;
      /* background: #2b4249ff; */
      
      /* display: flex;
      justify-content: center; */
    }

    form {
      background: #ffffff;
      padding: 20px 30px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      padding: 10px;
      vertical-align: top;
      font-size: 14px;
    }

    td:first-child {
      font-weight: bold;
      width: 35%;
      color: #333;
    }

    .img {
      border-radius: 50%;
      object-fit: cover;
      display: block;
      margin: 0 auto 10px;
      border: 2px solid #ddd;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .a {
      display: inline-block;
      margin-right: 10px;
      margin-top: 10px;
      padding: 8px 12px;
      background-color: #007BFF;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      font-size: 13px;
      transition: background-color 0.3s;
    }

    .a:hover {
      background-color: #0056b3;
    }

    td[colspan="2"] {
      text-align: center;
    }
      
  </style>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td colspan="2">
      <img class= "img" src="../Assets/Files/User/Photo/<?php echo $row['user_photo'];?>" width="100" height="100" />
      </td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $row['user_name']?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $row['user_email']?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $row['user_contact']?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $row['user_address']?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $row['place_name']?></td>
    </tr>
    <tr>
      <td colspan="2">
        <a class="a"href="EditProfile.php">Edit Profile</a>
      <a class= "a" href="ChangePassword.php">Change Password</a>
      
      </td>
    </tr>
  </table>
  
</form>
</body>
</html>
<?php
include("Foot.php");
?>