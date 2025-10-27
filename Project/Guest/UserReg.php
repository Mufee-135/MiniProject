<?php 
include("../Assets/Connection/Connection.php");
if(isset($_POST["btn_sub"]))
{
	$name=$_POST["txt_name"];
	$email=$_POST["txt_mail"];
	$contact=$_POST["txt_con"];
	$address=$_POST["txt_add"];
	$placeid=$_POST["txt_place"];
	$password=$_POST["txt_pass"];
	  
	$photo=$_FILES['txt_photo']["name"];
	$temp=$_FILES['txt_photo']['tmp_name'];
	move_uploaded_file($temp,'../Assets/Files/User/Photo/'.$photo);

	$q="SELECT * from tbl_user where user_email='".$email."'";
  
	$result=$Con->query($q);
  $del="SELECT * from tbl_deliverypartner where deliverypartner_email='".$email."'";
  $result1=$Con->query($del);
	if($row=$result->fetch_assoc()||$row=$result1->fetch_assoc())
	{
	  ?>
	  <script>
	    alert("Email already exists");
	    window.location="UserReg.php";
	  </script>
	  <?php
	}
	else
	{	
		$query="insert into tbl_user(user_name,user_email,user_contact,user_address,user_photo,user_password,place_id)values('".$name."','".$email."','".$contact."','".$address."','".$photo."','".$password."','".$placeid."')";
		if($Con->query($query))
		{
			?>
	        <script>
			alert("Registered successfully");
			window.location="Login.php";
			</script>
	        <?php
		}
	}
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>User Registration</title>

<style>
  body.ureg-body {
    background: linear-gradient(to right, #dbe6f6, #c5796d);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 40px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
  }

  .ureg-form-container {
    background-color: #ffffffee;
    padding: 40px 45px;
    border-radius: 12px;
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
    width: 100%;
    max-width: 700px;
  }

  .ureg-form-title {
    text-align: center;
    margin-bottom: 25px;
    font-size: 28px;
    color: #2c3e50;
    border-bottom: 2px solid #ccc;
    padding-bottom: 10px;
  }

  .ureg-table {
    width: 100%;
    border-collapse: collapse;
  }

  .ureg-table td {
    padding: 12px 10px;
    vertical-align: top;
  }

  .ureg-label {
    font-weight: bold;
    color: #34495e;
    width: 30%;
  }

  .ureg-input,
  .ureg-select,
  .ureg-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #999;
    border-radius: 6px;
    font-size: 14px;
    transition: 0.3s ease;
  }

  .ureg-input:focus,
  .ureg-select:focus,
  .ureg-textarea:focus {
    border-color: #2980b9;
    box-shadow: 0 0 5px rgba(41, 128, 185, 0.5);
    outline: none;
  }

  .ureg-textarea {
    resize: vertical;
    min-height: 80px;
  }

  .ureg-btn-submit,
  .ureg-btn-cancel {
    background-color: #27ae60;
    color: white;
    padding: 10px 25px;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    margin: 10px 5px 0 5px;
  }

  .ureg-btn-cancel {
    background-color: #c0392b;
  }

  .ureg-btn-submit:hover {
    background-color: #219150;
  }

  .ureg-btn-cancel:hover {
    background-color: #a93226;
  }

  @media screen and (max-width: 600px) {
    .ureg-form-container {
      padding: 25px;
    }

    .ureg-table td {
      display: block;
      width: 100%;
    }

    .ureg-label {
      margin-bottom: 5px;
      display: block;
    }
  }
</style>
</head>

<body class="ureg-body">

<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1" class="ureg-form-container">
  <h2 class="ureg-form-title">User Registration</h2>
  <table class="ureg-table">
    <tr>
      <td class="ureg-label">Name</td>
      <td>
        <input required type="text" name="txt_name" id="txt_name" class="ureg-input"
          placeholder="Amrutha Suresh"
          title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
          pattern="^[A-Z]+[a-zA-Z ]*$" />
      </td>
    </tr>
    <tr>
      <td class="ureg-label">Email</td>
      <td>
        <input required type="email" name="txt_mail" id="txt_mail" class="ureg-input" />
      </td>
    </tr>
    <tr>
      <td class="ureg-label">Contact</td>
      <td>
        <input required type="text" name="txt_con" id="txt_con" class="ureg-input"
          pattern="[7-9]{1}[0-9]{9}"
          title="Phone number with 7-9 and remaining 9 digits with 0-9"
          placeholder="9987654321" />
      </td>
    </tr>
    <tr>
      <td class="ureg-label">Address</td>
      <td>
        <textarea name="txt_add" id="txt_add" class="ureg-textarea" required></textarea>
      </td>
    </tr>
    <tr>
      <td class="ureg-label">Place</td>
      <td>
        <select name="txt_place" required id="txt_place" class="ureg-select">
          <option value="">--Select Place--</option>
          <?php
            $placeSel="select * from tbl_place";
            $placeResult=$Con->query($placeSel);
            while($placeRow=$placeResult->fetch_assoc()) {
          ?>
              <option value="<?php echo $placeRow['place_id']?>"><?php echo $placeRow['place_name']?></option>
          <?php } ?>
        </select>
      </td>
    </tr>
    <tr>
      <td class="ureg-label">Photo</td>
      <td>
        <input name="txt_photo" required type="file" id="txt_photo" class="ureg-input" />
      </td>
    </tr>
    <tr>
      <td class="ureg-label">Password</td>
      <td>
        <input type="text" name="txt_pass" id="txt_pass" class="ureg-input"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
          title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"
          required placeholder="Ammu@1357" />
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_sub" id="btn_sub" value="Submit" class="ureg-btn-submit" />
        <input name="btn_cancel" type="submit" id="btn_cancel" value="Cancel" class="ureg-btn-cancel" />
      </td>
    </tr>
  </table>
</form>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function(response) {
        $('#txt_place').html(response);
      }
    });
  }
</script>

</body>
</html>

