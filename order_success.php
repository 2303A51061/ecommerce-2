<?php
if (!isset($_GET['order_id'])) {
    header("Location: ../index.php");
    exit();
}
$order_id = $_GET['order_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success</title>
    <style>
        body { font-family: Arial; background: #f8f9fa; text-align: center; padding: 50px; }
        .box { background: white; display: inline-block; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #28a745; }
        a { display: inline-block; margin-top: 20px; text-decoration: none; background-color: #007bff; color: white; padding: 10px 15px; border-radius: 5px; }
        a:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🎉 Order Placed Successfully!</h2>
        <p>Your Order ID is <strong>#<?= htmlspecialchars($order_id) ?></strong>.</p>
        <a href="../index.php">Continue Shopping</a>
    </div>
</body>
</html>
