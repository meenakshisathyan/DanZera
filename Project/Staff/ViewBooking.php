<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Header.php");

define("STATUS_PENDING", 0);
define("STATUS_ACCEPTED", 2);
define("STATUS_REJECTED", 3);

// ✅ Handle Accept / Reject actions
if (isset($_GET['rid']) && isset($_GET['action'])) {
    $rid = (int)$_GET['rid'];
    $action = $_GET['action'];

    if ($action == "accept") {
        $upQry = "UPDATE tbl_request SET request_status=" . STATUS_ACCEPTED . " WHERE request_id='$rid'";
        $msg = "Request Accepted";
    } elseif ($action == "reject") {
        $upQry = "UPDATE tbl_request SET request_status=" . STATUS_REJECTED . " WHERE request_id='$rid'";
        $msg = "Request Rejected";
    }

    if (isset($upQry) && $Con->query($upQry)) {
        echo '<script>alert("' . $msg . '"); window.location="ViewBooking.php";</script>';
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Bookings</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
        color: #333;
    }

    h2 {
        text-align: center;
        font-weight: 600;
        color: #222;
        margin-bottom: 30px;
        letter-spacing: 0.5px;
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .card {
        background-color: #fff;
        border-radius: 12px;
        border: 1px solid #dee2e6;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        padding: 20px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.08);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }

    .card-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #212529;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
    }

    .status-accepted { background-color: #28a745; }
    .status-rejected { background-color: #dc3545; }
    .status-pending { background-color: #ffc107; color: #000; }

    .request-info {
        font-size: 14px;
        margin-bottom: 20px;
        color: #555;
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 10px 15px;
        line-height: 1.6;
        text-align: left;
    }

    .request-info p {
        margin: 4px 0;
    }

    .chat-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 16px;
        background-color: #17a2b8;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        transition: 0.3s;
    }

    .chat-btn:hover {
        background-color: #117a8b;
    }

    .item-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: flex-start;
    }

    .item-card {
        border: 1px solid #dee2e6;
        border-radius: 10px;
        background-color: #fdfdfd;
        padding: 10px;
        width: 190px;
        text-align: center;
        transition: all 0.25s ease;
    }

    .item-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .item-card img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .item-card p {
        margin: 3px 0;
        font-size: 13px;
        color: #343a40;
    }

    .item-card p strong {
        font-size: 14px;
        color: #212529;
    }

    .action-buttons {
        margin-top: 20px;
        text-align: right;
    }

    .action-btn {
        display: inline-block;
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        color: #fff;
        transition: background-color 0.3s ease;
        margin-left: 10px;
    }

    .accept-btn { background-color: #28a745; }
    .accept-btn:hover { background-color: #218838; }
    .reject-btn { background-color: #dc3545; }
    .reject-btn:hover { background-color: #b02a37; }

</style>
</head>
<body>

<h2>View Bookings</h2>
<div class="container">
<?php
$sel = "SELECT 
            b.request_id, b.request_date, b.request_status,
            c.dancesubform_name, c.dancesubform_photo, c.dancesubform_amount,
            df.danceform_name, s.slot_name,
            u.student_id, u.student_name, u.student_email, u.student_contact
        FROM 
            tbl_request b
            INNER JOIN tbl_requestitem g ON g.request_id = b.request_id
            INNER JOIN tbl_student u ON b.student_id = u.student_id
            INNER JOIN tbl_dancesubform c ON c.dancesubform_id = g.dancesubform_id
            INNER JOIN tbl_danceform df ON df.danceform_id = c.danceform_id
            INNER JOIN tbl_slot s ON s.slot_id = g.slot_id
        WHERE g.staff_id = '" . $_SESSION["sid"] . "'
        ORDER BY b.request_id DESC";

$res = $Con->query($sel);

$requests = [];
while ($row = $res->fetch_assoc()) {
    $requests[$row['request_id']]['date'] = $row['request_date'];
    $requests[$row['request_id']]['status'] = $row['request_status'];
    $requests[$row['request_id']]['student'] = [
        'id' => $row['student_id'],
        'name' => $row['student_name'],
        'email' => $row['student_email'],
        'contact' => $row['student_contact']
    ];
    $requests[$row['request_id']]['items'][] = $row;
}

foreach ($requests as $request_id => $request) {
    echo '<div class="card">';
    echo '<div class="card-header">';
    echo '<h3>Request #' . $request_id . '</h3>';

    if ($request['status'] == STATUS_ACCEPTED) {
        echo '<span class="status-badge status-accepted">Accepted</span>';
    } elseif ($request['status'] == STATUS_REJECTED) {
        echo '<span class="status-badge status-rejected">Rejected</span>';
    } else {
        echo '<span class="status-badge status-pending">Pending</span>';
    }
    echo '</div>';

    echo '<div class="request-info">';
    echo '<p><strong>Student:</strong> ' . $request['student']['name'] . '</p>';
    echo '<p><strong>Email:</strong> ' . $request['student']['email'] . '</p>';
    echo '<p><strong>Contact:</strong> ' . $request['student']['contact'] . '</p>';
    echo '<p><strong>Request Date:</strong> ' . $request['date'] . '</p>';
    
    // 💬 Chat button with UserId (student_id)
    echo '<a href="Chat.php?userId=' . $request['student']['id'] . '" class="chat-btn">Chat</a>';
    echo '</div>';

    echo '<div class="item-container">';
    foreach ($request['items'] as $item) {
        echo '<div class="item-card">';
        echo '<img src="../Assets/Files/Dance/' . $item['dancesubform_photo'] . '" alt="' . $item['dancesubform_name'] . '">';
        echo '<p><strong>' . $item['dancesubform_name'] . '</strong></p>';
        echo '<p>' . $item['danceform_name'] . '</p>';
        echo '<p>Amount: ₹' . $item['dancesubform_amount'] . '</p>';
        echo '<p>Slot: ' . $item['slot_name'] . '</p>';
        echo '</div>';
    }
    echo '</div>';

    if ($request['status'] != STATUS_ACCEPTED && $request['status'] != STATUS_REJECTED) {
        echo '<div class="action-buttons">';
        echo '<a class="action-btn accept-btn" href="ViewBooking.php?rid=' . $request_id . '&action=accept">Accept</a>';
        echo '<a class="action-btn reject-btn" href="ViewBooking.php?rid=' . $request_id . '&action=reject">Reject</a>';
        echo '</div>';
    }

    echo '</div>';
}
?>
</div>
</body>
</html>

<?php
include('Footer.php');
?>
