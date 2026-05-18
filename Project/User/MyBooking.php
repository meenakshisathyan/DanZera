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
<title>My Requests</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
    }
    .card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        padding: 20px;
        margin-bottom: 25px;
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-3px);
    }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    .card-header h3 {
        margin: 0;
        color: #333;
    }
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        color: #fff;
    }
    .status-accepted { background-color: #28a745; }
    .status-rejected { background-color: #dc3545; }
    .status-pending { background-color: #ffc107; color: #333; }

    .request-info {
        font-size: 14px;
        color: #555;
        margin-bottom: 15px;
    }
    .request-info a {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 16px;
        background-color: #007bff;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        transition: 0.3s;
    }
    .request-info a:hover {
        background-color: #0056b3;
    }
    .chat-btn {
        background-color: #17a2b8 !important;
    }
    .chat-btn:hover {
        background-color: #117a8b !important;
    }

    .item-container {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }
    .item-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px;
        width: 200px;
        background-color: #fafafa;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .item-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .item-card img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 5px;
        margin-bottom: 10px;
    }
    .item-card p {
        margin: 5px 0;
        font-size: 14px;
        color: #333;
    }
</style>
</head>
<body>

<?php
$sel = "SELECT 
            b.request_id, b.request_date, b.request_amount, b.request_status,
            c.dancesubform_name, c.dancesubform_photo, c.dancesubform_amount,
            df.danceform_name, s.slot_name, u.student_type,
            g.staff_id
        FROM 
            tbl_request b
            INNER JOIN tbl_requestitem g ON g.request_id = b.request_id
            INNER JOIN tbl_student u ON b.student_id = u.student_id
            INNER JOIN tbl_dancesubform c ON c.dancesubform_id = g.dancesubform_id
            INNER JOIN tbl_danceform df ON df.danceform_id = c.danceform_id
            INNER JOIN tbl_slot s ON s.slot_id = g.slot_id
        WHERE 
            b.student_id = '" . $_SESSION["uid"] . "'
        ORDER BY b.request_id DESC";

$res = $Con->query($sel);

// Group items by request_id
$requests = [];
while($row = $res->fetch_assoc()){
    $requests[$row['request_id']]['date'] = $row['request_date'];
    $requests[$row['request_id']]['amount'] = $row['dancesubform_amount'];
    $requests[$row['request_id']]['sttype'] = $row['student_type'];
    $requests[$row['request_id']]['status'] = $row['request_status'];
    $requests[$row['request_id']]['items'][] = $row;
}

// Display each request as a card
foreach($requests as $request_id => $request){
    echo '<div class="card">';
    echo '<div class="card-header">';
    echo '<h3>Request #' . $request_id . '</h3>';

    // Status badge
    if($request['status']==2){
        echo '<span class="status-badge status-accepted">Accepted</span>';
    } elseif($request['status']==3){
        echo '<span class="status-badge status-rejected">Rejected</span>';
    } else {
        echo '<span class="status-badge status-pending">Pending</span>';
    }
    echo '</div>'; // card-header

    echo '<div class="request-info">';
    echo '<strong>Date:</strong> ' . $request['date'] . ' | ';
    
    // Calculate amount based on student type
    $originalAmount = $request['amount'];
    $displayAmount = 0;
    
    switch($request['sttype']) {
        case 0: // Full amount
            $displayAmount = $originalAmount;
            echo '<strong>Total Amount:</strong> ' . $displayAmount . ' (Full Amount)';
            break;
        case 1: // Zero amount
            $displayAmount = 0;
            echo '<strong>Total Amount:</strong> ' . $displayAmount . ' (Free)';
            break;
        case 2: // 30% of amount
            $displayAmount = $originalAmount * 0.7;
            echo '<strong>Total Amount:</strong> ' . $displayAmount . ' (30% off from ' . $originalAmount . ')';
            break;
        default:
            $displayAmount = $originalAmount;
            echo '<strong>Total Amount:</strong> ' . $displayAmount;
            break;
    }

    // Payment button (if applicable)
    // Payment button - show ONLY after accepted and amount is not zero
    if($request['status'] == 2 && $displayAmount > 0){
        echo '<br><a href="Paymenthistory.php?rid='.$request_id.'&amount='.$displayAmount.'" class="pay-btn">Make Payment ('.$displayAmount.')</a>';
    } elseif($request['status'] == 2 && $displayAmount == 0) {
        echo '<br><span>No Payment Required</span>';
    }

    // Get staff_id from first item of request
    $staffId = $request['items'][0]['staff_id'];

    // Chat button
    echo '<br><a href="Chat.php?staffId='.$staffId.'" class="chat-btn">Chat</a>';

    echo '</div>'; // request-info

    echo '<div class="item-container">';
    foreach($request['items'] as $item){
        echo '<div class="item-card">';
        echo '<img src="../Assets/Files/Dance/' . $item['dancesubform_photo'] . '" alt="' . $item['dancesubform_name'] . '">';
        echo '<p><strong>' . $item['dancesubform_name'] . '</strong></p>';
        echo '<p>' . $item['danceform_name'] . '</p>';
        echo '<p>Amount: ' . $item['dancesubform_amount'] . '</p>';
        echo '<p>Slot: ' . $item['slot_name'] . '</p>';
        echo '</div>';
    }
    echo '</div>'; // item-container
    echo '</div>'; // card
}
?>

</body>
</html>
<?php
include('Footer.php');
?>