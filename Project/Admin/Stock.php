<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$pid="";
if(isset($_POST["btn"]))
{
	$quantity=$_POST["txt_quan"];
	$query="insert into tbl_stock (stock_quantity,stock_date,product_id)values('".$quantity."',curdate(),'".$_GET['pid']."')";
	if($Con->query($query))
	{
		?>
        <script>
		alert("stock added successfully");
		window.location="Stock.php?pid=<?php echo $_GET['pid']?>";
		</script>
        <?php
	}
}
if(isset($_GET['did']))
{
	$QUERY="delete from tbl_stock where stock_id=".$_GET['did'];
	if($Con->query($QUERY))
	{
		?>
        <script>
		alert("deleted");
		window.location="Stock.php?pid=<?php echo $_GET['pid']?>";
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
      <td>Quantity</td>
      <td><label for="txt_quan"></label>
      <input type="text" name="txt_quan" id="txt_quan" required title="it must be digits" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>Sl.No</td>
      <td>Quantity</td>
      <td>Date</td>
      <td>Action</td>
    </tr>
     <?php
  $i=0;
 $Query="select * from  tbl_stock where product_id='".$_GET['pid']."'";
$result=$Con->query($Query);
while($row=$result->fetch_assoc())
{
$i++;	
 ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["stock_quantity"];?></td>
      <td><?php echo $row["stock_date"];?></td>
       <td><a href="Stock.php?did=<?php echo $row['stock_id']?>&pid=<?php echo  $_GET['pid']?>">Delete</a></td>
    </tr>
    <?php
}
?>
  </table>
  <p>&nbsp;</p>
  
  
</form>
</body>
</html>
<?php
include("Foot.php");
?>