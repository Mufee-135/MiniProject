<?php
include("../Assets/Connection/Connection.php");
$cat="";
$eid="";
if(isset($_POST["btn"]))
{
	$category=$_POST["txt_cat"];
	$eid=$_POST['txt_eid'];
	if($eid=="")
	{
		$Qry= "insert into tbl_category(category_name)values('".$category."')";
		if($Con->query($Qry))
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
		$upQry="update tbl_category set category_name='".$cat."' where category_id='".$eid."'";
		if($Con->query($upQry))
		{
			?>
			<script>
			alert("updated");
			window.location="Category.php";
			</script>
			<?php
		}
 	}
}
if(isset($_GET['cid']))
{
	$QUERY="delete from tbl_category where category_id=".$_GET['cid'];
	if($Con->query($QUERY))
	{
		?>
        <script>
		alert("deleted");
		window.location="Category.php";
		</script>
        <?php
	}
}
if(isset($_GET['eid']))
{
	$editSel="select * from tbl_category where category_id='".$_GET['eid']."'";
	$editResult=$Con->query($editSel);
	$editRow=$editResult->fetch_assoc();
	$cat=$editRow['category_name'];
	$eid=$editRow['category_id'];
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
      <td>
     Category</td>
      <td><label for="txt_cat"></label>
      <input type="hidden" name="txt_eid" id="txt_eid" value="<?php echo $eid?>"/>
      <input type="text" name="txt_cat" id="txt_cat" value="<?php echo $cat?>" required/>
       </td>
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
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$q="select * from tbl_category";
	$result=$Con->query($q);
	while($row=$result->fetch_assoc())
	{
		$i++;
?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $row['category_name'];?></td>
      <td><a href="Category.php?cid=<?php echo $row['category_id']?>">Delete</a>
    <a href="Category.php?eid=<?php echo $row['category_id']?>">Edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  
</form>
</body>
</html>