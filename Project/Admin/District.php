<?php
include ("../Assets/Connection/Connection.php");
$district="";
$eid=0;

if(isset($_POST["btn"]))
{
	$district=$_POST["txt_district"];
	$eid=$_POST['txt_eid'];
	if($eid=="")
	{
		$insQry= "insert into tbl_district(district_name)values('".$district."')";
		if($Con->query($insQry))
		{
			?>
			<script>
			alert("Values Inserted");
			</script>
			<?php
		}
	}
	else
	{
		$upQry="update tbl_district set district_name='".$district."' where district_id='".$eid."'";
		if($Con->query($upQry))
		{
			?>
			<script>
			alert("updated");
			window.location="District.php";
			</script>
			<?php
		}
	}
}
if(isset($_GET['did']))
{
	$QUERY="delete from tbl_district where district_id=".$_GET['did'];
	if($Con->query($QUERY))
	{
		?>
        <script>
		alert("deleted");
		window.location="District.php";
		</script>
        <?php
	}
}
if(isset($_GET['eid']))
{
	$editSel="select * from tbl_district where district_id='".$_GET['eid']."'";
	$editResult=$Con->query($editSel);
	$editRow=$editResult->fetch_assoc();
	$district=$editRow['district_name'];
	$eid=$editRow['district_id'];
}
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DISTRICT</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">

<table width="200" border="1">
  <tr>
    <td>District</td>
    <td><label for="txt_district"></label>
    <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid?>"/>
    <input type="text" name="txt_district" id="txt_district" value="<?php echo $district?>" required/></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
  </tr>
</table>
<p>&nbsp;</p>
<table width="212" border="1">
  <tr>
    <td width="59">SLNO</td>
    <td width="66">District Name</td>
    <td width="65">Action</td>
  </tr>
  <?php
  $i=0;
 $Query="select * from  tbl_district";
$result=$Con->query($Query);
while($row=$result->fetch_assoc())
{
$i++;	
 ?>
  <tr>
    <td><?php echo $i;?></td>
    <td><?php echo $row["district_name"];?></td>
    <td><a href="District.php?did=<?php echo $row['district_id']?>">Delete</a>
    <a href="District.php?eid=<?php echo $row['district_id']?>">Edit</a></td>
  </tr>
 <?php
}
?>
</table>
</form>
</body>
</html>