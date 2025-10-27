<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style>
  <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5f7fa;
        margin: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th, td {
        padding: 12px;
        text-align: left;
        vertical-align: top;
    }

    th {
        background-color: #2c3e50;
        color: #fff;
        text-transform: uppercase;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
 a {
        display: inline-block;
        padding: 6px 10px;
        /* background-color: #2980b9; */
        color: white;
        text-decoration: none;
        border-radius: 4px;
        margin-top: 5px;
    }

    /* a:hover {
        background-color: #1c5980;
    } */

    td > a + a {
        margin-left: 8px;
    }
  

</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Sl.No</td>
      <td>User Details</td>
      <td>Title</td>
      <td>Details</td>
      <td>Action</td>
    </tr>
     <?php
    $i=0;
	$SelQry="select * from tbl_complaint c inner join tbl_user u on c.user_id=u.user_id";
	$result=$Con->query($SelQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row["user_name"];?>
      <?php echo $row["user_email"];?>
      <?php echo $row["user_contact"];?></td>
      <td><?php echo $row["complaint_title"];?></td>
      <td><?php echo $row["complaint_details"];?></td>
     <td>
      <?php 
	  if($row['complaint_status']==0)
	  {
		  ?>
      <a  class="button-link" href="Reply.php?pid=<?php echo $row["complaint_id"]?>">Reply</a>
      <?php
	  }
	  else
	  {
		  echo $row['complaint_reply'];
	  }
	  ?>
      </td>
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