<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

$Qry = "select * from tbl_user where user_id='" . $_SESSION['uid'] . "'";
$result = $Con->query($Qry);
$row = $result->fetch_assoc();
$UserPassword = $row['user_password'];

if (isset($_POST["btn"])) {
    $Old = $_POST["txt_old"];
    $New = $_POST["txt_new"];
    $Retype = $_POST["txt_retype"];

    if ($Old == $UserPassword) {
        if ($New == $Retype) {
            $q = "update tbl_user set user_password='" . $New . "' where user_id='" . $_SESSION['uid'] . "' ";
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
                alert("Password didn't match");
                window.location = "MyProfile.php";
            </script>
        <?php
        }
    } else {
        ?>
        <script>
            alert("Old Password is incorrect");
            window.location = "MyProfile.php";
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <title>Change Password</title>

    <style>
        .pwd-wrapper {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .pwd-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pwd-table td {
            padding: 12px 10px;
            vertical-align: middle;
        }

        .pwd-table td:first-child {
            width: 40%;
            font-weight: bold;
            color: #2c3e50;
        }

        .pwd-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .pwd-input:focus {
            border-color: #2980b9;
            outline: none;
            box-shadow: 0 0 5px rgba(41, 128, 185, 0.3);
        }

        .pwd-submit {
            background-color: #2980b9;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .pwd-submit:hover {
            background-color: #21618c;
        }

        @media screen and (max-width: 600px) {
            .pwd-wrapper {
                padding: 25px;
                margin: 30px 15px;
            }

            .pwd-table td {
                display: block;
                width: 100%;
                padding: 10px 0;
            }

            .pwd-table td:first-child {
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="pwd-wrapper">
        <form id="form1" name="form1" method="post" action="">
            <table class="pwd-table">
                <tr>
                    <td>Old Password</td>
                    <td><input type="text" name="txt_old" id="txt_old" class="pwd-input" required
                            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                            title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
                    </td>
                </tr>
                <tr>
                    <td>New Password</td>
                    <td><input type="text" name="txt_new" id="txt_new" class="pwd-input" required
                            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                            title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
                    </td>
                </tr>
                <tr>
                    <td>Retype Password</td>
                    <td><input type="text" name="txt_retype" id="txt_retype" class="pwd-input" required
                            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                            title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="btn" id="btn" value="Submit" class="pwd-submit" />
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
