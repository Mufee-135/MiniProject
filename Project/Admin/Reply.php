<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST["btn"]))
{
	
	$reply=$_POST["txt_reply"];
	$query="update tbl_complaint set complaint_reply='".$reply."',complaint_status=1 where complaint_id='".$_GET["pid"]."'";
	if($Con->query($query))
	{
		?>
        <script>
		alert("Complaint Noticed");
		window.location="ViewComplaint.php";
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
      <td width="157">Reply</td>
      <td width="27"><label for="txt_reply"></label>
      <textarea name="txt_reply" id="txt_reply" cols="45" rows="5" required></textarea></td>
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