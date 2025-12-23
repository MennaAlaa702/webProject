<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shippee_dp";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo("<p style='color:red;'>Connection failed: " . $conn->connect_error . "</p>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tracking_id = intval($_POST['tracking_id']);

    $stmt = $conn->prepare("SELECT * FROM shipments WHERE id = ?");
    $stmt->bind_param("i", $tracking_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo "<div style='border:2px solid #007bff; background:#e9f5ff; padding:15px; margin:20px auto; border-radius:5px; width:400px; text-align:left;'>
                <h3 style='color:#0056b3;'>Shipment Details</h3>
                <p><b>Sender:</b> {$data['sender_name']}, {$data['sender_email']}, {$data['sender_phone']}, {$data['sender_address']}</p>
                <p><b>Receiver:</b> {$data['receiver_name']}, {$data['receiver_email']}, {$data['receiver_phone']}, {$data['receiver_address']}</p>
                <p><b>Package Type:</b> {$data['package_type']}</p>
                <p><b>Weight:</b> {$data['package_weight']} kg</p>
                <p><b>Status:</b> {$data['status']}</p>
              </div>";
    } else {
        echo "<p style='text-align:center; color:red;'>No shipment found with Tracking ID: $tracking_id</p>";
    }

    $stmt->close();
}
$conn->close();
?>
