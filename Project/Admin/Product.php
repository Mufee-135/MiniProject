<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$pid="";
if(isset($_POST["btn"]))
{
	$name=$_POST["txt_name"];
	$details=$_POST["txt_details"];
	$category=$_POST["sel_category"];
	$price=$_POST["txt_price"];
	$photo=$_FILES['txt_photo']["name"];
	$temp=$_FILES['txt_photo']['tmp_name'];
	move_uploaded_file($temp,'../Assets/Files/Product/Photo/'.$photo);
	$query="insert into tbl_product(product_name,product_details,product_photo,product_price,category_id)values('".$name."','".$details."','".$photo."','".$price."','".$category."')";
	if($Con->query($query))
	{
		?>
        <script>
		alert("Product added successfully");
		window.location="Product.php";
		</script>
        <?php
	}
}
if(isset($_GET['pid']))
{
	$Q="insert into tbl_stock where stock_id=".$_GET['pid'];
	if($Con->query($Q))
	{
		?>
        <script>
		alert("stock inserted");
		window.location="Stock.php";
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
<style>
  /* Global Body Styling */
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 20px;
  }

  /* Form Container */
  form {
    max-width: 900px;
    margin: 0 auto;
    background-color: #ffffff;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  }

  /* Form Table Styling */
  .form-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
    background-color: transparent;
  }

  .form-table td {
    padding: 10px 12px;
    font-size: 14px;
    vertical-align: middle;
  }

  .form-table input[type="text"],
  .form-table input[type="file"],
  .form-table textarea,
  .form-table select {
    width: 100%;
    padding: 8px 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    transition: 0.3s border-color ease;
  }

  .form-table input[type="text"]:focus,
  .form-table input[type="file"]:focus,
  .form-table textarea:focus,
  .form-table select:focus {
    border-color: #007bff;
    outline: none;
  }

  .form-table textarea {
    resize: vertical;
    min-height: 80px;
  }

  /* Submit Button Styling */
  input[type="submit"] {
    background-color: #28a745;
    color: white;
    padding: 10px 25px;
    font-size: 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
    margin-top: 10px;
  }

  input[type="submit"]:hover {
    background-color: #218838;
  }

  /* Product Table Styling */
  .product-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
    background-color: #fff;
    border: 1px solid #ddd;
    box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
    border-radius: 6px;
    overflow: hidden;
  }

  .product-table tr:first-child {
    background-color: #343a40;
    color: #fff;
    text-align: left;
  }

  .product-table td {
    padding: 10px 12px;
    font-size: 14px;
    border-bottom: 1px solid #ddd;
    vertical-align: middle;
  }

  .product-table tr:nth-child(even):not(:first-child) {
    background-color: #f9f9f9;
  }

  .product-table img {
    border-radius: 4px;
    object-fit: cover;
    width: 100px;
    height: 100px;
  }

  /* Link styling */
  a {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
  }

  a:hover {
    text-decoration: underline;
  }
</style>

</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1" class="form-table">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" required /></td>
    </tr>
    <tr>
      <td>Details</td>
      <td><label for="txt_details"></label>
      <textarea name="txt_details" id="txt_details" cols="45" rows="5" required></textarea></td>
    </tr>
    <tr>
      <td>Category</td>
      <td><label for="txt_category"></label>
        <select name="sel_category" id="sel_category" required>
        <option value="" > ---Select category----</option>
          
          <?php
		  $catSel="select * from tbl_category";
		  $catResult=$Con->query($catSel);
		  while($catRow=$catResult->fetch_assoc())
		  {
		  ?>
     <option value="<?php echo $catRow['category_id']?>"><?php echo $catRow['category_name']?></option>
     <?php
		  }
		  ?>
      </select></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="txt_photo"></label>
      <input required type="file" name="txt_photo" id="txt_photo" /></td>
    </tr>
    <tr>
      <td>Price</td>
      <td><label for="txt_price"></label>
      <input type="text" name="txt_price" id="txt_price" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1" class="product-table">
    <tr>
      <td>Sl.No</td>
      <td>Name</td>
      <td>Details</td>
      <td>Category</td>
      <td>Photo</td>
      <td>Price</td>
      <td>Action</td>
    </tr>
     <?php
  $i=0;
 $Query="select * from  tbl_product p inner join tbl_category c on p.category_id=c.category_id ";
$result=$Con->query($Query);
while($row=$result->fetch_assoc())
{
$i++;	
 ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["product_name"];?></td>
      <td><?php echo $row["product_details"];?></td>
      <td><?php echo $row["category_name"];?></td>
      <td> <img src="../Assets/Files/Product/Photo/<?php echo $row['product_photo'];?>" width="100" height="100" /></td>
      <td><?php echo $row["product_price"];?></td>
      <td><a href="Stock.php?pid=<?php echo $row['product_id']?>">Add Stock</a></td>
    </tr>
    <?php
}
?>
  </table>
  
</form>
</body>
</html>
<?php
include("Foot.php");
?>