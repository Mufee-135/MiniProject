<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
if(isset($_POST["btn"]))
{
	
	$content=$_POST["txt_feedback"];
	$query="insert into tbl_feedback (feedback_content,user_id)values('".$content."','".$_SESSION['uid']."')";
	if($Con->query($query))
	{
		?>
        <script>
		alert("Feedback Recieved");
		window.location="Feedback.php";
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
<style>
.feedback-container {
    max-width: 900px;
    margin: 50px auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.feedback-container h1 {
    text-align: center;
    color: #007bff;
    margin-bottom: 30px;
}

.feedback-form-table, .feedback-list-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
}

.feedback-form-table td, .feedback-list-table th, .feedback-list-table td {
    border: 1px solid #ddd;
    padding: 10px;
}

.feedback-form-table textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    resize: vertical;
    font-size: 14px;
}

.feedback-form-buttons {
    text-align: center;
}

.feedback-form-buttons input[type="submit"],
.feedback-form-buttons input[type="reset"] {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 15px;
    cursor: pointer;
    margin: 0 10px;
    transition: background 0.3s;
}

.feedback-form-buttons input[type="submit"] {
    background-color: #28a745;
    color: #fff;
}

.feedback-form-buttons input[type="submit"]:hover {
    background-color: #218838;
}

.feedback-form-buttons input[type="reset"] {
    background-color: #dc3545;
    color: #fff;
}

.feedback-form-buttons input[type="reset"]:hover {
    background-color: #c82333;
}

.feedback-list-table th {
    background-color: #007bff;
    color: #fff;
}

.feedback-list-table tr:nth-child(even) {
    background-color: #f2f2f2;
}

.feedback-list-table td, .feedback-list-table th {
    text-align: center;
}
  </style>
<body>
  <div class="feedback-container">
    <h1>Feedback</h1>

<form name="form1" method="post" action="">
  <table width="200" border="1" class="feedback-form-table" align="center">
    <tr>
      <td>Feedback Content</td>
      <td><label for="txt_feedback"></label>
      <textarea name="txt_feedback" id="txt_feedback" cols="45" rows="5" required></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <div class="feedback-form-buttons">
          <input type="submit" name="btn" id="btn" value="Submit">
           <input type="reset" name="btn_reset" id="btn_reset" value="Cancel" />
                    </div></td>
    </tr>
  </table>
  
  <table width="200" border="1" class="feedback-list-table" align="center">
    <tr>
      <td>Sl.No</td>
      <td>Content</td>
    </tr>
    <?php
    $i=0;
	$SelQry="select * from tbl_feedback";
	$result=$Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo nl2br($row["feedback_content"]);?></td>
    </tr>
    <?php
  }
  ?>
  </table>
</div>
</form>

</body>
</html>
<?php
include("Foot.php");
?>