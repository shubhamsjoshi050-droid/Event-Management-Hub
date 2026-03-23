<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eventmangement");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);}
if (!isset($_SESSION['user'])) {
    header("Location: Accountpage.php");
    exit();}
$user = $_SESSION['user'];
$userEmail = $user['Email'];
$stmt = $conn->prepare("SELECT EventName FROM events WHERE Email=?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$result = $stmt->get_result();
$events = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$eventPrices = ["Music Concert" => ["Ticket" => 800, "Food & Beverages" => 600, "Decoration / Setup" => 700, "Travel / Logistics" => 400],
    "Marriage Ceremony" => ["Ticket" => 1000, "Food & Beverages" => 900, "Decoration / Setup" => 700, "Travel / Logistics" => 300],
    "Tech Conference" => ["Ticket" => 700, "Food & Beverages" => 500, "Decoration / Setup" => 400, "Travel / Logistics" => 300],
    "Corporate Meetup" => ["Ticket" => 600, "Food & Beverages" => 400, "Decoration / Setup" => 300, "Travel / Logistics" => 200],
    "Festival Celebration" => ["Ticket" => 500, "Food & Beverages" => 400, "Decoration / Setup" => 300, "Travel / Logistics" => 200],
    "Sports Event" => ["Ticket" => 700, "Food & Beverages" => 500, "Decoration / Setup" => 400, "Travel / Logistics" => 300], ];
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Billing - <?php echo htmlspecialchars($user['Firstname']); ?></title>
<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #eaf2ff;
    margin: 0;
    padding: 0;
}
.container {
    width: 80%;
    margin: 30px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    padding: 30px;
    
}
.header {
    text-align: center;
    margin-bottom: 30px;
}
.header h1 {
    color: #0056b3;
    margin-bottom: 5px;
}
.header p {
    color: #555;
}
.bill-section {
    border: 2px solid #cce0ff;
    border-radius: 10px;
    margin-bottom: 25px;
    padding: 20px;
    background: #f7fbff;
}
.bill-section h2 {
    color: #0056b3;
    border-bottom: 2px solid #0073e6;
    padding-bottom: 8px;
}
.bill-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
.bill-table th, .bill-table td {
    padding: 10px;
    text-align: left;
}
.bill-table th {
    background: #0073e6;
    color: white;
}
.bill-table tr:nth-child(even) {
    background: #e6f2ff;
}
.total {
    text-align: right;
    font-weight: bold;
    color: #003366;
    margin-top: 10px;
    font-size: 18px;
}
.final-total {
    text-align: right;
    font-weight: bold;
    color: #004080;
    font-size: 20px;
    border-top: 3px solid #0073e6;
    padding-top: 10px;
}
.user-info {
    background: #f2f7ff;
    border-radius: 12px;
    padding: 15px 25px;
    border-left: 5px solid #007bff;
    margin-bottom: 30px;
}
.user-info p {
    margin: 5px 0;
    color: #333;
}
.download-btn {
    display: inline-block;
    margin: 20px 0;
    text-decoration: none;
    color: #fff;
    background: #0073e6;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.download-btn:hover {
    background: #005bb5;
}
footer {
    background: #333;
    color: white;
    text-align: center;
    padding: 15px;
    margin-top: 30px;
}
.download-btn-container {
    display: flex;
    justify-content: center; /* centers horizontally */
    margin: 20px 0;
}

#downloadBtn {
    background: #0073e6;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

#downloadBtn:hover {
    background: #005bb5;
    transform: scale(1.05); /* subtle pop effect */
}

</style>
</head>
<body>
<div class="container" id="billDiv">
    <div class="header">
        <div class="user-info">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['Firstname']." ".$user['Lastname']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?></p>
            <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($user['number']); ?></p>
        </div>
        <?php date_default_timezone_set('Asia/Kolkata'); ?>
        <p>Generated on <?php echo date("d M Y, h:i A"); ?></p>
    </div>

    <?php 
    $grandTotal = 0;
    if (!empty($events)) {
        foreach ($events as $event) {
            $eventName = $event['EventName'];
            if (isset($eventPrices[$eventName])) {
                $items = $eventPrices[$eventName];
                $eventTotal = array_sum($items);
                $grandTotal += $eventTotal;
    ?>
    <div class="bill-section">
        <h2><?php echo htmlspecialchars($eventName); ?></h2>
        <table class="bill-table">
            <tr>
                <th>Service</th>
                <th>Price (₹)</th>
            </tr>
            <?php foreach ($items as $key => $value) { ?>
            <tr>
                <td><?php echo htmlspecialchars($key); ?></td>
                <td><?php echo number_format($value, 2); ?></td>
            </tr>
            <?php } ?>
        </table>
        <p class="total">Event Total: ₹<?php echo number_format($eventTotal, 2); ?></p>
    </div>
    <?php
            }
        }
    } else {
        echo "<p style='text-align:center; color:#777;'>No events registered yet.</p>";
    }
    ?>

    <div class="final-total">
        Final Amount Payable: ₹<?php echo number_format($grandTotal, 2); ?>
    </div>


    <footer>
        <p>&copy; 2025 Event Hub. All rights reserved.</p>
    </footer>
</div>
<!-- Download Button -->
    <div class="download-btn-container">
    <button id="downloadBtn">Download Bill</button>
    </div>

<!-- HTML2Canvas JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
document.getElementById("downloadBtn").addEventListener("click", function() {
    html2canvas(document.getElementById("billDiv")).then(function(canvas) {
        let link = document.createElement("a");
        link.download = "Event_Bill_<?php echo htmlspecialchars($user['Firstname']); ?>.png";
        link.href = canvas.toDataURL("image/png");
        link.click();
    });
});
</script>
</body>
</html>
