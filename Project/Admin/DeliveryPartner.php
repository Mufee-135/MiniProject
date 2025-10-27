<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST["btn"]))
{
	$name=$_POST["txt_name"];
	$email=$_POST["txt_email"];
	$contact=$_POST["txt_contact"];
	$address=$_POST['txt_address'];
	$place=$_POST["sel_place"];
	$password=$_POST["txt_password"];

  $q="SELECT * from tbl_deliverypartner where deliverypartner_email='".$email."'";
$result=$Con->query($q);
$q1="SELECT * from tbl_user where user_email='".$email."'";
  $result1=$Con->query($q1);
if($row=$result->fetch_assoc()|| $row=$result1->fetch_assoc())
{
  ?>
  <script>
    alert("Email already exists");
    window.location="DeliveryPartner.php";
    </script>
    <?php
}
else
  {
 $query="insert into tbl_deliverypartner(deliverypartner_name,deliverypartner_email,deliverypartner_contact,deliverypartner_address,place_id,deliverypartner_password)values('".$name."','".$email."','".$contact."','".$address."','".$place."','".$password."')";
	if($Con->query($query))
	{
		?>
        <script>
		alert("Data inserted");
		window.location="DeliveryPartner.php";
		</script>
        <?php
	}
  
  }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Delivery Boy Registration</title>
<style>
  body.reg-body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f2f2f2;
    margin: 0;
    padding: 0;
  }

  .reg-form-container {
    width: 460px;
    margin: 40px auto;
    background: #fff;
    padding: 20px 25px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
  }

  .reg-form-title {
    text-align: center;
    color: #333;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 18px;
  }

  .reg-table {
    width: 100%;
    border-collapse: collapse;
  }

  .reg-table td {
    padding: 6px 4px;
    vertical-align: middle;
  }

  .reg-label {
    text-align: right;
    font-weight: 500;
    color: #333;
    width: 28%; /* reduced width */
    padding-right: 6px; /* smaller padding */
    font-size: 14px;
    white-space: nowrap;
  }

  .reg-table input[type="text"],
  .reg-table input[type="email"],
  .reg-table select,
  .reg-table textarea {
    width: 100%;
    padding: 7px 8px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
  }

  .reg-table textarea {
    min-height: 60px;
    resize: vertical;
  }

  .reg-table input[type="text"]:focus,
  .reg-table input[type="email"]:focus,
  .reg-table select:focus,
  .reg-table textarea:focus {
    border-color: #007bff;
    outline: none;
  }

  input[type="submit"] {
    background-color: #28a745;
    border: none;
    padding: 9px 22px;
    color: #fff;
    font-size: 14px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin-top: 10px;
  }

  input[type="submit"]:hover {
    background-color: #218838;
  }

  .reg-table tr:last-child td {
    text-align: center;
  }
</style>

</head>

<body class="reg-body">
<form id="form1" name="form1" method="post" action="" class="reg-form-container">
    <h2 class="reg-form-title">Delivery Partner Registration</h2>
  <table width="200" border="1" class="reg-table">
    <tr>
      <td width="98" class="reg-label">Name</td>
      <td width="86"><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"  /></td>
    </tr>
    <tr>
      <td class="reg-label">Email</td>
      <td><label for="txt_email"></label>
      <input type="email" required name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td class="reg-label">Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" pattern="[7-9]{1}[0-9]{9}" 
                title="Phone number with 7-9 and remaing 9 digit with 0-9" required /></td>
    </tr>
    <tr>
      <td class="reg-label">Address</td>
      <td><label for="txt_address"></label>
      <textarea name="txt_address" id="txt_address" cols="45" rows="5" required></textarea></td>
    </tr>
     <tr>
      <td class="reg-label">Place</td>
      <td><label for="sel_place"></label>
        <select name="sel_place" required id="sel_place">
          <option value="" > ---Select Place----</option>
          
          <?php
		  $placeSel="select * from tbl_place";
		  $placeResult=$Con->query($placeSel);
		  while($placeRow=$placeResult->fetch_assoc())
		  {
		  ?>
     <option value="<?php echo $placeRow['place_id']?>"><?php echo $placeRow['place_name']?></option>
     <?php
		  }
		  ?>
          </select>
          </td>
          </tr>
    <tr>
      <td class="reg-label">Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
    </tr>
  </table>
 
</form>
</body>
</html>
<?php
include("Foot.php");
?>