<?php 
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

$SelQry = "SELECT * FROM tbl_deliverypartner WHERE deliverypartner_id='" . $_SESSION['bid'] . "'";
$result = $Con->query($SelQry);
$row = $result->fetch_assoc();

if (isset($_POST["btn"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $query = "UPDATE tbl_deliverypartner SET 
                deliverypartner_name='$name',
                deliverypartner_email='$email',
                deliverypartner_contact='$contact',
                deliverypartner_address='$address' 
              WHERE deliverypartner_id='" . $_SESSION['bid'] . "'";

    if ($Con->query($query)) {
        ?>
        <script>
            alert("Updated");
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
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Edit Profile</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #e0f7fa, #80deea);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #00796b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px 8px;
            vertical-align: top;
        }

        td:first-child {
            width: 30%;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            background-color: #00796b;
            color: #fff;
            border: none;
            padding: 12px 25px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #004d40;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Edit Profile</h2>
        <form id="form1" name="form1" method="post" action="">
            <table border="0">
                <tr>
                    <td>Name</td>
                    <td>
                        <input type="text" name="txt_name" id="txt_name"
                               value="<?php echo $row['deliverypartner_name'] ?>"
                               title="Name allows only alphabets, spaces and first letter must be capital"
                               pattern="^[A-Z]+[a-zA-Z ]*$" required />
                    </td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>
                        <input type="email" name="txt_email" id="txt_email"
                               value="<?php echo $row['deliverypartner_email'] ?>" required />
                    </td>
                </tr>
                <tr>
                    <td>Contact</td>
                    <td>
                        <input type="text" name="txt_contact" id="txt_contact"
                               value="<?php echo $row['deliverypartner_contact'] ?>"
                               pattern="[7-9]{1}[0-9]{9}"
                               title="Phone number with 7-9 and remaining 9 digits from 0-9" required />
                    </td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td>
                        <textarea name="txt_address" id="txt_address" rows="4" required><?php echo $row['deliverypartner_address'] ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="text-center">
                        <input type="submit" name="btn" id="btn" value="Submit" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>

<?php include("Foot.php"); ?>
