<?php
$servername = "localhost";
$username = "root";  // your MySQL username
$password = "";      // your MySQL password
$dbname = "tourism_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$country = $_POST['country'];
$remarks = $_POST['remarks'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO contacts (name, email, country, remarks) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $country, $remarks);

$success = $stmt->execute();

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Confirmation</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: black;
            color: white;
            font-family: var(--ff-roboto, Arial, sans-serif);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }
        .confirmation-box {
            background-color: #222;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.5);
        }
        h1 {
            color: #fc036b;
            margin-bottom: 20px;
        }
        a.ctn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #fc036b;
            color: white;
            text-decoration: none;
            border-radius: 30px;
        }
        a.ctn:hover {
            background: white;
            color: #fc036b;
        }
    </style>
</head>
<body>
    <div class="confirmation-box">
        <?php if ($success): ?>
            <h1>Thank You!</h1>
            <p>Your message has been received. We’ll get back to you shortly.</p>
        <?php else: ?>
            <h1>Submission Failed</h1>
            <p>Sorry, something went wrong. Please try again.</p>
        <?php endif; ?>
        <a href="main.html#contact" class="ctn">Back to Home</a>
    </div>
</body>
</html>
