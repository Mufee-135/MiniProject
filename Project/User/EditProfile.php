<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

$SelQry = "select * from tbl_user where user_id='" . $_SESSION['uid'] . "'";
$result = $Con->query($SelQry);
$row = $result->fetch_assoc();

if (isset($_POST["btn"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_mail"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $query = "update tbl_user set user_name='" . $name . "',user_email='" . $email . "',user_contact='" . $contact . "',user_address='" . $address . "' where user_id='" . $_SESSION['uid'] . "' ";

    if ($Con->query($query)) {
?>
        <script>
            alert("updated");
            window.location = "MyProfile.php";
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>My Profile</title>
    <style>
        /* Reset some default spacing */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        /* Container to center the form */
        .form-container {
            max-width: 500px;
            width: 90%;
            margin: 40px auto 60px auto; /* space above and below */
            padding: 30px 40px;
            background-color: #1fb8adff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
        }

        td {
            padding: 12px 8px;
            vertical-align: middle;
            font-weight: 600;
            font-size: 15px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #0d3f4d;
            font-size: 14px;
            box-sizing: border-box;
            font-weight: normal;
            color: #333;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            width: 100%;
            padding: 14px 0;
            border: none;
            background-color: #007bff;
            color: white;
            font-size: 18px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Responsive tweaks */
        @media (max-width: 480px) {
            .form-container {
                padding: 20px;
                margin: 20px auto;
            }

            td {
                font-size: 13px;
                padding: 10px 5px;
            }
        }
    </style>
</head>

<body>
    <div class="form-container">
        <form id="form1" name="form1" method="post" action="">
            <table border="0">
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="txt_name" required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" value="<?php echo $row['user_name'] ?>" /></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="email" required name="txt_mail" id="txt_mail" value="<?php echo $row['user_email'] ?>" /></td>
                </tr>
                <tr>
                    <td>Contact</td>
                    <td><input type="text" name="txt_contact" id="txt_contact" value="<?php echo $row['user_contact'] ?>" pattern="[7-9]{1}[0-9]{9}" title="Phone number with 7-9 and remaining 9 digits with 0-9" required /></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><textarea name="txt_address" id="txt_address" cols="45" rows="5" required><?php echo $row['user_address'] ?></textarea></td>
                </tr>
                <tr>
                    <td colspan="2" align="center"><input type="submit" name="btn" id="btn" value="Submit" /></td>
                </tr>
            </table>
        </form>
    </div>
</body>

</html>

<?php
include("Foot.php");
?>
