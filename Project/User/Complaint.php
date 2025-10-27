<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
if(isset($_POST["btn"]))
{
	$title=$_POST["txt_title"];
	$content=$_POST["txt_content"];
	$query="insert into tbl_complaint (complaint_title,complaint_details,user_id)values('".$title."','".$content."','".$_SESSION['uid']."')";
	if($Con->query($query))
	{
		?>
        <script>
		alert("complaint informed");
		window.location="Complaint.php";
		</script>
        <?php
	}
}
if(isset($_GET['pid']))
{
	$QUERY="delete from tbl_complaint where complaint_id=".$_GET['pid'];
	if($Con->query($QUERY))
	{
		?>
        <script>
		alert("deleted");
		window.location="Complaint.php";
		</script>
        <?php
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaint</title>
<h1>Complaint</h1>
<style>
/* Page container */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;
    margin: 0;
    padding: 20px;
}

/* Complaint Form Container */
form {
    max-width: 900px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Form Table */
form table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
}

/* Table Cell Styling */
form table td {
    padding: 12px;
    font-size: 1rem;
}

/* Input and Textarea Styling */
input[type="text"],
textarea {
    width: 100%;
    padding: 10px 12px;
    font-size: 1rem;
    border: 1px solid #ccc;
    border-radius: 6px;
    transition: border-color 0.3s ease;
    box-sizing: border-box;
}

input[type="text"]:focus,
textarea:focus {
    border-color: #007BFF;
    outline: none;
}

/* Submit Button Styling */
input[type="submit"] {
    background-color: #28a745;
    color: white;
    padding: 10px 25px;
    font-size: 1rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #218838;
}

/* Complaint List Table */
table[border="1"] {
    border-collapse: collapse;
    width: 100%;
    background-color: #ffffff;
    margin-top: 20px;
    font-size: 0.95rem;
}

/* Table Headings */
table[border="1"] tr:first-child {
    background-color: #007BFF;
    color: #fff;
    font-weight: bold;
}

/* Table Row Styling */
table[border="1"] td, 
table[border="1"] th {
    padding: 12px;
    text-align: left;
    border: 1px solid #ccc;
}

/* Alternating Row Color */
table[border="1"] tr:nth-child(even) {
    background-color: #f2f2f2;
}

/* Action Link Styling */
a {
    color: #dc3545;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}
.form-button-container {
    text-align: center;
    margin-top: 10px;
}
</style>

</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Title</td>
      <td><label for="txt_title2"></label>
      <input type="text" name="txt_title" id="txt_title2" required /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5" required></textarea></td>
    </tr>
    <tr>

      <td colspan="2" align="center">
       <div class="form-button-container">
          <input type="submit" name="btn" id="btn" value="Submit" />
</div</td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>Sl.No</td>
      <td>Title</td>
      <td>content</td>
      <td>Reply</td>
      <td>Action</td>
    </tr>
    <?php
    $i=0;
	$SelQry="select * from tbl_complaint";
	$result=$Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["complaint_title"];?></td>
      <td><?php echo $row["complaint_details"];?></td>
      <td>
      <?php
       if($row['complaint_status']==0)
       {
       echo "not replayed";
	   }
	   else
	   {                
	 echo $row["complaint_reply"];
     }
     ?>
      </td>
      <td><a href="Complaint.php?pid=<?php echo $row["complaint_id"]?>">Delete</a></td>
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