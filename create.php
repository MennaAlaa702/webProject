<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shippee_dp";

$sender_name      = $_POST['sender_name'] ?? '';
$sender_email     = $_POST['sender_email'] ?? '';
$sender_phone     = $_POST['sender_phone'] ?? '';
$sender_address   = $_POST['sender_address'] ?? '';
$receiver_name    = $_POST['receiver_name'] ?? '';
$receiver_email   = $_POST['receiver_email'] ?? '';
$receiver_phone   = $_POST['receiver_phone'] ?? '';
$receiver_address = $_POST['receiver_address'] ?? '';
$package_type     = $_POST['package_type'] ?? '';
$weight           = $_POST['weight'] ?? '';

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($sender_name)) $errors['sender_name'] = "Sender name is required"; else $sender_name = test_input($sender_name);
    if (empty($sender_email)) $errors['sender_email'] = "Sender email is required";
    elseif (!filter_var($sender_email, FILTER_VALIDATE_EMAIL)) $errors['sender_email'] = "Invalid email format";
    else $sender_email = test_input($sender_email);

    if (empty($sender_phone)) $errors['sender_phone'] = "Sender phone is required"; else $sender_phone = test_input($sender_phone);
    if (empty($sender_address)) $errors['sender_address'] = "Sender address is required"; else $sender_address = test_input($sender_address);

    if (empty($receiver_name)) $errors['receiver_name'] = "Receiver name is required"; else $receiver_name = test_input($receiver_name);
    if (empty($receiver_email)) $errors['receiver_email'] = "Receiver email is required";
    elseif (!filter_var($receiver_email, FILTER_VALIDATE_EMAIL)) $errors['receiver_email'] = "Invalid email format";
    else $receiver_email = test_input($receiver_email);

    if (empty($receiver_phone)) $errors['receiver_phone'] = "Receiver phone is required"; else $receiver_phone = test_input($receiver_phone);
    if (empty($receiver_address)) $errors['receiver_address'] = "Receiver address is required"; else $receiver_address = test_input($receiver_address);

    if (empty($package_type)) $errors['package_type'] = "Package type is required"; else $package_type = test_input($package_type);
    if (empty($weight)) $errors['weight'] = "Weight is required"; else $weight = test_input($weight);

    if (!empty($errors)) {
        $query = http_build_query($errors);
        header("Location: create.html?$query");
        exit();
    }

    $conn = new mysqli($servername, $username, $password);
    if ($conn->connect_error) die("Connection failed");

    $conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
    $conn->close();

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) die("Connection failed");

    $conn->query("CREATE TABLE IF NOT EXISTS shipments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_name VARCHAR(100),
        sender_email VARCHAR(100),
        sender_phone VARCHAR(20),
        sender_address VARCHAR(255),
        receiver_name VARCHAR(100),
        receiver_email VARCHAR(100),
        receiver_phone VARCHAR(20),
        receiver_address VARCHAR(255),
        package_type VARCHAR(50),
        package_weight VARCHAR(20),
        status VARCHAR(50),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $status = "Under Review";
    $stmt = $conn->prepare("INSERT INTO shipments 
        (sender_name, sender_email, sender_phone, sender_address,
         receiver_name, receiver_email, receiver_phone, receiver_address,
         package_type, package_weight, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "sssssssssss",
        $sender_name, $sender_email, $sender_phone, $sender_address,
        $receiver_name, $receiver_email, $receiver_phone, $receiver_address,
        $package_type, $weight, $status
    );

    if ($stmt->execute()) {
        $tracking_id = $stmt->insert_id;
        echo "<div style='border:2px solid #28a745; background:#e9fbe9; padding:15px; margin:20px auto; border-radius:5px; width:400px; text-align:center;'>
                <h3>Shipment Created Successfully!</h3>
                <p><b>Tracking ID:</b> $tracking_id</p>
              </div>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: ".$stmt->error."</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
