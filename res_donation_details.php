<?php
include('connect.php');

$appointment_id = $_GET['appointment_id'] ?? 0;
if(!$appointment_id){
    die("Invalid appointment ID.");
}

// Fetch resident info
$queryResident = "
SELECT resident_name, resident_phone, donation_datetime
FROM tbl_donations
WHERE appointment_id = ?
LIMIT 1
";
$stmtRes = $connectDB->prepare($queryResident);
$stmtRes->bind_param("i", $appointment_id);
$stmtRes->execute();
$resResult = $stmtRes->get_result();
$resident = $resResult->fetch_assoc();

// Fetch aggregated products
$queryProducts = "
SELECT 
    i.product_name,
    SUM(d.quantity) AS total_qty,
    GROUP_CONCAT(o.description SEPARATOR ', ') AS other_descriptions
FROM tbl_donations d
JOIN tbl_inventory i ON d.product_id = i.id
LEFT JOIN tbl_donation_others o ON d.id = o.donation_id
WHERE d.appointment_id = ?
GROUP BY i.product_name
";
$stmtProd = $connectDB->prepare($queryProducts);
$stmtProd->bind_param("i", $appointment_id);
$stmtProd->execute();
$productsResult = $stmtProd->get_result();

// Calculate total quantity
$totalQty = 0;
$products = [];
while($row = $productsResult->fetch_assoc()){
    $products[] = $row;
    $totalQty += intval($row['total_qty']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donation Receipt - Appointment <?php echo $appointment_id; ?></title>
    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 20px; font-size: 14px; }
            h3 { margin-bottom: 10px; }
            table { width: 100%; border-collapse: collapse; }
            table th, table td { border: 1px solid #000; padding: 8px; text-align: left; }
        }
        .receipt-header { text-align: center; margin-bottom: 20px; }
        .receipt-table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="receipt-header">
        <h2>MANDACARES</h2>
        <h4>Donation Receipt</h4>
        <hr>
    </div>

    <div class="mb-3">
        <p><strong>Appointment ID:</strong> <?php echo $appointment_id; ?></p>
        <p><strong>Resident Name:</strong> <?php echo htmlspecialchars($resident['resident_name']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($resident['resident_phone']); ?></p>
        <p><strong>Donation Date:</strong> <?php echo date("F j, Y", strtotime($resident['donation_datetime'])); ?></p>
    </div>

    <h5>Products Donated</h5>
    <table class="table table-bordered receipt-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Description (if Others)</th>
                <th>Total Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($products as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                <td><?php echo htmlspecialchars($row['other_descriptions']); ?></td>
                <td><?php echo intval($row['total_qty']); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="2">Total Items Donated</th>
                <th><?php echo $totalQty; ?></th>
            </tr>
        </tbody>
    </table>

    <div class="mt-4">
        <p><strong>Prepared By:</strong> ______________________</p>
    </div>
       <div class="mt-4">
        <p><strong>Conformed By:</strong> <?php echo htmlspecialchars($resident['resident_name'] );?> 
</p>
     <p id="donor"><strong>Donor</strong></p>    </div>


    <button onclick="window.print();" class="btn btn-primary no-print mt-3">Print Receipt</button>
    <a href="res_track_donation.php" class="btn btn-secondary no-print mt-3">Back</a>
</div>
</body>
<style>
    #donor{
        margin-left: 114px;
        margin-top: -20px;
    }
</style>
</html>
