<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
if(isset($_POST["btn"]))
{
	$placename=$_POST["txt_place"];
	// $districtid=$_POST["sel_district"];
	$query="insert into tbl_place(place_name)values('".$placename."')";
	if($Con->query($query))
	{
		?>
        <script>
		alert("Values Inserted");
		window.location="Place.php";
		</script>
        <?php
	}
}
if(isset($_GET['pid']))
{
	$Q="delete from tbl_place where place_id=".$_GET['pid'];
	if($Con->query($Q))
	{
		?>
        <script>
		alert("Deleted");
		window.location="Place.php";
        </script>
        <?php
	}
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f9f9f9;
    margin: 20px;
  }

  form {
    max-width: 600px;
    margin: 0 auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
  }

  table[border="1"] {
    border: 1px solid #ddd;
  }

  /* Header styling for the second table */
  form table:nth-of-type(2) tr:first-child td {
    background-color: #343a40;
    color: #fff;
    font-weight: 600;
  }

  td {
    padding: 10px 15px;
    vertical-align: middle;
    font-size: 14px;
    border: 1px solid #ddd;
  }

  /* Only inputs/select/textarea in the first table get white background */
  form table:first-of-type input[type="text"],
  form table:first-of-type input[type="file"],
  form table:first-of-type select,
  form table:first-of-type textarea {
    width: 100%;
    padding: 8px 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    background-color: #fff !important;
    color: #000;
    transition: border-color 0.3s ease;
  }

  form table:first-of-type input[type="text"]:focus,
  form table:first-of-type select:focus,
  form table:first-of-type textarea:focus {
    border-color: #007bff;
    outline: none;
    background-color: #fff !important;
  }

  input[type="submit"] {
    background-color: #28a745;
    color: white;
    padding: 10px 25px;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  input[type="submit"]:hover {
    background-color: #218838;
  }

  td[colspan="2"] {
    text-align: center;
  }

  a {
    color: #007bff;
    text-decoration: none;
    font-weight: 600;
  }

  a:hover {
    text-decoration: underline;
  }
</style>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <!-- <tr>
      <td>District</td>
      <td><label for="sel_district"></label>
        <select name="sel_district" required id="sel_district">
          <option value="" > ---Select District----</option>
          <?php
		  $districtSel="select * from tbl_district";
		  $disResult=$Con->query($districtSel);
		  while($disRow=$disResult->fetch_assoc())
		  {
		  ?>
     <option value="<?php echo $disRow['district_id']?>"><?php echo $disRow['district_name']?></option>
     <?php
		  }
		  ?>
      </select></td>
    </tr> -->
    <tr>
      <td>Place</td>
      <td><label for="txt_place"></label>
      <input type="text" name="txt_place" id="txt_place" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SlNo</td>
      <!-- <td>District</td> -->
      <td>Place</td>
      <td>Action</td>
    </tr>
   <?php
    $i=0;
	$SelQry="select * from tbl_place";
	$result=$Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    
    <tr>
      <td><?php echo $i;?></td>
      <!-- <td><?php echo $row["district_name"];?></td> -->
      <td><?php echo $row["place_name"];?></td>
      <td><a href="Place.php?pid=<?php echo $row["place_id"]?>">Delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp; </p>
  <p>&nbsp;</p>
</form>
</body>
</html>
<?php
include('Foot.php');
?>