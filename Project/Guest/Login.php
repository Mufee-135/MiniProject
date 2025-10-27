<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST["btn"]))
{
	$email=$_POST["txt_mail"];
	$password=$_POST["txt_pass"];

	$SelUser="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
	$resultUser=$Con->query($SelUser);

	$SelBoy="select * from tbl_deliverypartner where deliverypartner_email='".$email."' and deliverypartner_password='".$password."'";
	$resultBoy=$Con->query($SelBoy);

	$SelAdmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	$resultAdmin=$Con->query($SelAdmin);

	if($rowUser=$resultUser->fetch_assoc())
	{
		$_SESSION['uid']=$rowUser['user_id'];
		header("location:../User/HomePage.php");
	}
	else if($rowBoy=$resultBoy->fetch_assoc())
	{
		$_SESSION['bid']=$rowBoy['deliverypartner_id'];
		header("location:../DeliveryPartner/HomePage.php");
	}
	else if($rowAdmin=$resultAdmin->fetch_assoc())
	{
		$_SESSION['aid']=$rowAdmin['admin_id'];
		header("location:../Admin/HomePage.php");
	}
	else
	{
		?>
		<script>
		alert("Invalid email or password");
		window.location="Login.php";
		</script>
		<?php
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Login</title>

<style>
  body.login-body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #2c3e50, #3498db);
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .login-form {
    background-color: #ffffffee;
    padding: 35px 40px;
    border-radius: 10px;
    box-shadow: 0px 0px 20px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
  }

  .login-table {
    width: 100%;
    border: none;
  }

  .login-table td {
    padding: 10px 0;
  }

  .login-label {
    font-weight: bold;
    color: #2c3e50;
  }

  .login-input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
  }

  .login-input:focus {
    outline: none;
    border-color: #2980b9;
    box-shadow: 0 0 5px rgba(41, 128, 185, 0.3);
  }

  .login-btn {
    background-color: #2980b9;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
  }

  .login-btn:hover {
    background-color: #21618c;
  }

  .login-title {
    text-align: center;
    font-size: 24px;
    color: #333;
    margin-bottom: 25px;
  }

  @media screen and (max-width: 480px) {
    .login-form {
      padding: 25px;
    }
  }
</style>
</head>

<body class="login-body">
  <form id="form1" name="form1" method="post" action="" class="login-form">
    <div class="login-title">Login</div>
    <table class="login-table">
      <tr>
        <td class="login-label">E-mail</td>
        <td><label for="txt_mail"></label>
        <input type="email" required name="txt_mail" id="txt_mail" class="login-input" placeholder="abc@gmail.com"/></td>
      </tr>
      <tr>
        <td class="login-label">Password</td>
        <td><label for="txt_pass"></label>
        <input type="text" name="txt_pass" id="txt_pass" required class="login-input"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
          title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn" id="btn" value="Submit" class="login-btn" />
        </td>
      </tr>
    </table>
  </form>
</body>
</html>
