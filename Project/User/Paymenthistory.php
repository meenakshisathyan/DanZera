<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment History</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f2f5;
        margin: 20px;
    }
    .container {
        max-width: 800px;
        margin: auto;
    }
    .card {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    .card h2 {
        margin-top: 0;
        color: #333;
    }
    .payment-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #f7f7f7;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        font-size: 14px;
    }
    .payment-info span {
        color: green;
        font-weight: bold;
    }
    .payment-link {
        display: inline-block;
        padding: 10px 20px;
        background-color: #007BFF;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 10px;
        transition: 0.3s;
    }
    .payment-link:hover {
        background-color: #0056b3;
    }
    .no-payment {
        text-align: center;
        padding: 30px;
        background-color: #fff3f3;
        border: 1px solid #f5c6c6;
        color: #d9534f;
        border-radius: 10px;
        font-size: 16px;
    }
</style>
</head>
<body>
<div class="container">
<?php 
$rid = (int)$_GET['rid']; // sanitize input
$sel = "SELECT * FROM tbl_payment WHERE request_id='$rid'";
$res = $Con->query($sel);

if($res->num_rows > 0)
{
    $sell = "SELECT * FROM tbl_payment WHERE MONTH(payment_date) = MONTH(CURDATE()) AND request_id='$rid'";
    $ress = $Con->query($sell);

    echo '<div class="card"><h2>Payment History</h2>';

    while($row = $res->fetch_assoc())
    {
        echo '<div class="payment-info">';
        echo '<span>Payment Date: '.$row['payment_date'].'</span>';
        echo '<span>Status: Payment Completed</span>';
        echo '</div>';
    }

    if($ress->num_rows > 0)
    {
        echo '<p style="color:red; font-weight:bold; text-align:center;">Payment Already Made This Month</p>';
    }
    else
    {
        echo '<a class="payment-link" href="Payment.php?rid='.$rid.'">Make Payment</a>';
    }

    echo '</div>';
}
else
{
    echo '<div class="no-payment">';
    echo '<h2>No Payment Made Yet</h2>';
echo '<a class="payment-link" href="Payment.php?rid='.$rid.'&amount='.$_GET['amount'].'">Make Payment</a>';    echo '</div>';
}
?>
</div>
</body>
</html>
<?php
include('Footer.php');
?>