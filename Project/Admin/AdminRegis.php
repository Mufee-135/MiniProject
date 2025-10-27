<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST["btn"]))
{
	$name=$_POST["txt_name"];
	$email=$_POST["txt_email"];
	$pass=$_POST["txt_pass"];
	$Q="insert into tbl_admin(admin_name,admin_email,admin_password)values('".$name."','".$email."','".$pass."')";
if($Con->query($Q))
{
	?>
    <script>
	alert("Values inserted");
	window.location="AdminRegis.php";
	</script>
    <?php
	}
}
if(isset($_GET['aid']))
{
	$q="delete from tbl_admin where admin_id=".$_GET["aid"];
	if($Con->query($q))
	{
		?>
        <script>
	alert("deleted");
	window.location="AdminRegis.php";
	</script>
    <?php
    }
}
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input required type="email" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_pass"></label>
      <input type="text" name="txt_pass" id="txt_pass" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
    </tr>
  </table>
   <p>&nbsp;</p>
  <table width="212" height="94" border="1">
    <tr>
      <td height="42">SLNO</td>
      <td>Name</td>
      <td>Email</td>
      <td>Password</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$query="select * from tbl_admin";
	$result=$Con->query($query);
	while($row=$result->fetch_assoc())
	{
$i++;
?>
    <tr>
   <td><?php echo $i?></td>
      <td><?php echo $row["admin_name"];?></td>
      <td><?php echo $row["admin_email"];?></td>
      <td><?php echo $row["admin_password"];?></td>
      <td><a href="AdminRegis.php?aid=<?php echo $row["admin_id"]?>">delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
 </form>
</body>
</html>