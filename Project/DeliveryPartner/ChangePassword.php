<?php 
include("../Assets/Connection/Connection.php");

session_start();
include("Head.php");
$Qry = "SELECT * FROM tbl_deliverypartner WHERE deliverypartner_id='" . $_SESSION['bid'] . "'";
$result = $Con->query($Qry);
$row = $result->fetch_assoc();
$boyPassword = $row['deliverypartner_password'];

if (isset($_POST["btn"])) {
    $Old = $_POST["txt_old"];
    $New = $_POST["txt_new"];
    $Retype = $_POST["txt_retype"];

    if ($Old == $boyPassword) {
        if ($New == $Retype) {
            $q = "UPDATE tbl_deliverypartner SET deliverypartner_password='" . $New . "' WHERE deliverypartner_id='" . $_SESSION['bid'] . "' ";
            if ($Con->query($q)) {
?>
                <script>
                    alert("Password updated");
                    window.location = "MyProfile.php";
                </script>
            <?php
            }
        } else {
            ?>
            <script>
                alert("Passwords didn't match");
                window.location = "MyProfile.php";
            </script>
        <?php
        }
    } else {
        ?>
        <script>
            alert("Old password is incorrect");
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
    <title>Change Password</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #74ebd5, #9face6);
            min-height: 100vh;
        }

        .form-container {
            max-width: 500px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        table {
            width: 100%;
            border: none;
        }

        td {
            padding: 10px 0;
        }

        td:first-child {
            width: 40%;
            font-weight: bold;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            border-color: #5b9bd5;
            outline: none;
            box-shadow: 0 0 5px rgba(91, 155, 213, 0.5);
        }

        input[type="submit"] {
            background-color: #5b9bd5;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #407ec9;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <form id="form1" name="form1" method="post" action="">
            <h2>Change Password</h2>
            <table border="0">
                <tr>
                    <td>Old Password</td>
                    <td><input type="text" name="txt_old" id="txt_old" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters" required /></td>
                </tr>
                <tr>
                    <td>New Password</td>
                    <td><input type="text" name="txt_new" id="txt_new" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required /></td>
                </tr>
                <tr>
                    <td>Retype Password</td>
                    <td><input type="text" name="txt_retype" id="txt_retype" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required /></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="btn" id="btn" value="Submit" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>

</html>

<?php
include("Foot.php");
?>
