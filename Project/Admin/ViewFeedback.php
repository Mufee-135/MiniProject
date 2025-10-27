<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Feedbacks</title>
<style>
/* ---------- MAIN LAYOUT FIX ---------- */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f6fa;
    margin: 0;
    padding: 0;
}

/* This targets the main content area next to your sidebar */
form {
    width: 100%;
    display: flex;
    justify-content: center; /* center the table */
    align-items: flex-start;
    padding: 50px 30px;
    box-sizing: border-box;
}

/* Force content area alignment */
#form1 {
    width: 100%;
    display: flex;
    justify-content: center;
}

/* ---------- TABLE CONTAINER ---------- */
table {
    width: 80%;
    max-width: 1100px;
    border-collapse: collapse;
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    margin: 0 auto; /* ensures center alignment */
}

/* ---------- HEADER ---------- */
table tr:first-child {
    background-color: #1f2a44;
    color: white;
    font-weight: 600;
    font-size: 16px;
    text-align: left;
}

table th, table td {
    padding: 15px 20px;
    border: none;
    vertical-align: top;
}

/* ---------- TABLE ROWS ---------- */
table tr {
    border-bottom: 1px solid #e0e0e0;
    transition: background 0.3s ease;
}

table tr:nth-child(even) {
    background-color: #f8f9fc;
}

/* table tr:hover {
    background-color: #eaf3ff;
} */

/* ---------- COLUMNS ---------- */
/* table td:first-child {
    text-align: center;
    font-weight: bold;
    color: #1f2a44;
    width: 5%;
} */

table td:nth-child(2) {
    width: 55%;
}

table td:nth-child(3) {
    width: 40%;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 992px) {
    table {
        width: 100%;
        font-size: 14px;
    }

    table, thead, tbody, th, td, tr {
        display: block;
    }

    table tr:first-child {
        display: none;
    }

    table tr {
        margin-bottom: 15px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        padding: 10px;
    }

    table td {
        display: flex;
        justify-content: space-between;
        padding: 10px;
        border: none;
    }

    table td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #1f2a44;
    }
}

</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Sl.No</td>
      <td>User Details</td>
      <td><p>Feedback Content</p>
      <p>&nbsp;</p></td>
    </tr>
	<?php
    $i=0;
	$SelQry="select * from tbl_feedback f inner join tbl_user u on f.user_id=u.user_id";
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
      <td><?php echo $row["feedback_content"]?>;</td>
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