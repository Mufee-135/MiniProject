<?php
include("../Assets/Connection/Connection.php");

session_start();
include("Head.php");

$sel = "SELECT * FROM tbl_deliverypartner WHERE deliverypartner_id='" . $_SESSION['bid'] . "'";
$result1 = $Con->query($sel);
$data = $result1->fetch_assoc();
$place = $data['place_id'];

if (isset($_GET['cid'])) {
    $upQry = "UPDATE tbl_booking SET booking_status=4, deliverypartner_id='" . $_SESSION['bid'] . "' WHERE booking_id='" . $_GET['cid'] . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Collected");
            window.location = "ViewOrders.php";
        </script>
        <?php
    }
}

if (isset($_GET['pid'])) {
    $upQry = "UPDATE tbl_booking SET booking_status=5 WHERE booking_id='" . $_GET['pid'] . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Paid");
            window.location = "ViewOrders.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $upQry = "UPDATE tbl_booking SET booking_status=6 WHERE booking_id='" . $_GET['did'] . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Delivered");
            window.location = "ViewOrders.php";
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
    <title>View Orders</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f8ff;
        }

        .container {
            max-width: 95%;
            margin: 40px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 12px 10px;
            text-align: center;
        }

        th {
            background-color: #00796b;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e0f7fa;
        }

        a {
            text-decoration: none;
            padding: 8px 12px;
            background-color: #00796b;
            color: white;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        a:hover {
            background-color: #19aa92ff;
        }

        .status {
            font-weight: bold;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

    </style>
</head>

<body>
    <div class="container">
        <h2>View Orders</h2>
        <form id="form1" name="form1" method="post" action="">
            <table border="1">
                <tr>
                    <th>Sl.No</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Booking Date</th>
                    <th>Booking Amount</th>
                    <th>Cart Qty</th>
                    <th>Action</th>
                </tr>
                <?php
                $i = 0;
                $q = "SELECT * FROM tbl_cart c 
                        INNER JOIN tbl_booking b ON c.booking_id = b.booking_id 
                        INNER JOIN tbl_product p ON p.product_id = c.product_id 
                        INNER JOIN tbl_user u ON u.user_id = b.user_id 
                        WHERE b.booking_status >= 3 AND u.place_id = '$place'";
                $result = $Con->query($q);
                while ($row = $result->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row['user_name'] ?></td>
                        <td><?php echo $row['user_email'] ?></td>
                        <td><?php echo $row['user_contact'] ?></td>
                        <td><?php echo $row['user_address'] ?></td>
                        <td><?php echo $row['booking_date'] ?></td>
                        <td><?php echo $row['booking_amount'] ?></td>
                        <td><?php echo $row['cart_qty'] ?></td>
                        <td>
                            <?php
                            if ($row['booking_status'] == 3) {
                                ?>
                                <a href="ViewOrders.php?cid=<?php echo $row['booking_id'] ?>">Collect</a>
                                <?php
                            } elseif ($row['booking_status'] == 4) {
                                echo '<span class="status">Product Collected</span>';
                                ?>
                                <a href="ViewOrders.php?pid=<?php echo $row['booking_id'] ?>">Complete Payment</a>
                                <?php
                            } elseif ($row['booking_status'] == 5) {
                                echo '<span class="status">Payment Completed</span>';
                                ?>
                                <a href="ViewOrders.php?did=<?php echo $row['booking_id'] ?>">Deliver</a>
                                <?php
                            } elseif ($row['booking_status'] == 6) {
                                echo '<span class="status">Product Delivered</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </table>
        </form>
    </div>
</body>

</html>

<?php include("Foot.php") ?>
