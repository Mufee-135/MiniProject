<?php
include("../Assets/Connection/Connection.php");

// Fetch sales data (quantity per product per month)
$sql = " SELECT 
        DATE_FORMAT(b.booking_date, '%Y-%m') AS sale_month,
        p.product_name,
        SUM(c.cart_qty) AS total_quantity
    FROM 
        tbl_cart c
    JOIN 
        tbl_booking b ON c.booking_id = b.booking_id
    JOIN 
        tbl_product p ON c.product_id = p.product_id
    WHERE 
        b.booking_status = 6
    GROUP BY 
        sale_month, p.product_id
    ORDER BY 
        sale_month ASC, p.product_name
";

$result = $Con->query($sql);

// Initialize arrays
$raw_data = [];
$months = [];
$products = [];

// Step 1: Build raw structure
while($row = $result->fetch_assoc()) {
    $month = $row['sale_month'];
    $product = $row['product_name'];
    $qty = (int)$row['total_quantity'];

    if (!in_array($month, $months)) {
        $months[] = $month;
    }

    if (!isset($raw_data[$product])) {
        $raw_data[$product] = [];
        $products[] = $product;
    }

    $raw_data[$product][$month] = $qty;
}

// Step 2: Normalize data (fill missing months with 0)
$final_data = [];
foreach ($raw_data as $product => $data) {
    $dataset = [];
    foreach ($months as $month) {
        $dataset[] = isset($data[$month]) ? $data[$month] : 0;
    }
    $final_data[$product] = $dataset;
}

$Con->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monthly Product-wise Sales (Quantity)</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Monthly Product-wise Sales (Quantity Sold)</h2>
    <canvas id="salesChart" width="1200" height="900"></canvas>
<!-- <pre>
\*<?php
echo "Months:\n";
print_r($months);

echo "\n\nFinal Data:\n";
print_r($final_data);
?> *\
</pre> -->

    <script>
        const labels = <?php echo json_encode($months); ?>;

        const datasets = [
            <?php foreach ($final_data as $productName => $qtyArray): ?>
            {
                label: <?php echo json_encode($productName); ?>,
                data: <?php echo json_encode($qtyArray); ?>,
                borderWidth: 2,
                fill: false,
                <?php
                // Random color
                $r = rand(50, 200);
                $g = rand(50, 200);
                $b = rand(50, 200);
                ?>
                backgroundColor: 'rgba(<?="$r,$g,$b"?>, 0.4)',
                borderColor: 'rgba(<?="$r,$g,$b"?>, 1)',
            },
            <?php endforeach; ?>
        ];

        new Chart(document.getElementById('salesChart'), {
            type: 'bar', // use 'bar' if you prefer
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Monthly Sales by Product (Quantity Sold)'
                    },
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Quantity Sold'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
