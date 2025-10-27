<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn"]))
{
	$subcategory=$_POST["txt_sub"];
$Qry= "insert into tbl_subcategory(subcategory_name)values('".$subcategory."')";
if($Con->query($Qry))
{
	?>
    <script>
	alert("Values Inserted");
	</script>
    <?php
}
}
if(isset($_GET['sid']))
{
	$QUERY="delete from tbl_subcategory where subcategory_id=".$_GET['sid'];
	if($Con->query($QUERY))
	{
		?>
        <script>
		alert("deleted");
		window.location="Subcategory.php";
		</script>
        <?php
	}
}
if(isset($_GET['sid']))
{
	$editSel="select * from tbl_subcategory where subcategory_id='".$_GET['sid']."'";
	$editResult=$Con->query($editSel);
	$editRow=$editResult->fetch_assoc();
	$subcat=$editRow['subcategory_name'];
	$sid=$editRow['subcategory_id'];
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
      <td>Category</td>
      <td><label for="select"></label>
        <select name="select" id="select" required>
          <option value="">--Select Category-</option>
          <?php
		  $subcatSel="select * from tbl_subcategory";
		  $subcatResult=$Con->query($subcatSel);
		  while($subcatRow=$subcatResult->fetch_assoc())
		  {
		  ?>
     <option value="<?php echo $subcatRow['subcategory_id']?>"><?php echo $subcatRow['subcategory_name']?></option>
     <?php
		  }
		  ?>
      </select></td>
    </tr>
    <tr>
      <td>Subcategory</td>
      <td><label for="txt_sub"></label>
      <input type="text" name="txt_sub" id="txt_sub" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SlNo</td>
      <td>Category</td>
      <td>SubCategory</td>
      <td>Action</td>
    </tr>
    <?php
  $i=0;
 $Query="select * from  tbl_subcategory s inner join tbl_category c on c.category_id=s.category_id ";
$result=$Con->query($Query);
while($row=$result->fetch_assoc())
{
$i++;	
 ?>
  <tr>
    <td><?php echo $i;?></td>
    
    <td><?php echo $row["category_name"];?></td>
    <td><?php echo $row['subcategory_name'];?></td>
    <td><a href="Subcategory.php?did=<?php echo $row['subcategory_id']?>">Delete</a>
    <a href="Subcategory.php?eid=<?php echo $row['subcategory_id']?>">Edit</a></td>
  </tr>
 <?php
}
?>
    </table>
</form>
</body>
</html>