<?php
$servername = "localhost";
$username = "root";  // your MySQL username
$password = "";      // your MySQL password
$dbname = "tourism_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle single deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM bookings WHERE id = $delete_id");
    header("Location: view-bookings.php");
    exit();
}

// Handle delete all
if (isset($_GET['delete_all'])) {
    $conn->query("DELETE FROM bookings");
    $conn->query("ALTER TABLE bookings AUTO_INCREMENT = 1");
    header("Location: view-bookings.php");
    exit();
}

// Handle CSV download
if (isset($_GET['download_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="bookings.csv"');
    $output = fopen("php://output", "w");
    fputcsv($output, ['Booking No.', 'Name', 'Age', 'Address', 'Event Type', 'Booking Date']);

    $sql_download = "SELECT name, age, address, event_type, created_at FROM bookings ORDER BY id DESC";
    $result_download = $conn->query($sql_download);
    $booking_no = 1;
    while ($row = $result_download->fetch_assoc()) {
        fputcsv($output, [$booking_no++, $row['name'], $row['age'], $row['address'], $row['event_type'], $row['created_at']]);
    }
    fclose($output);
    exit();
}

// Fetch all bookings for display
$sql = "SELECT id, name, age, address, event_type, created_at FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        table {
            width: 100%;
            margin-top: 20px;
            background-color: white;
            color: black;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        .btn, .delete-btn, .delete-all-btn {
            color: white;
            background-color: #fc036b;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover, .delete-btn:hover, .delete-all-btn:hover {
            background-color: white;
            color: #fc036b;
            border: 1px solid #fc036b;
        }
        .bottom-buttons {
            text-align: center;
            margin-top: 20px;
        }
        .bottom-buttons a {
            margin: 0 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar glass" style="height: 70px">
        <span>
            <a href="index.html#home" style="display: flex; align-items: center">
                <img class="img2" src="./img/mountain.png" width="40" style="margin: -25px -10px -25px -20px">
                <h1 class="logo">&nbsp;ADVENTURE</h1>
            </a>
        </span>
    </nav>

    <!-- Bookings Section -->
    <section class="events" style="margin-top:100px;">
        <div class="container">
            <div class="title">
                <h1 class="dark">All Bookings</h1>
                <div class="line"></div>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>Booking No.</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Address</th>
                        <th>Event Type</th>
                        <th>Booking Date</th>
                        <th>Action</th>
                    </tr>
                    <?php 
                        $booking_no = 1;
                        while($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $booking_no++; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= $row['age']; ?></td>
                            <td><?= htmlspecialchars($row['address']); ?></td>
                            <td><?= htmlspecialchars($row['event_type']); ?></td>
                            <td><?= $row['created_at']; ?></td>
                            <td><a href="view-bookings.php?delete_id=<?= $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this booking?');">Delete</a></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p class="font-color">No bookings found.</p>
            <?php endif; ?>

            <div class="bottom-buttons">
                <a href="main.html#home" class="btn">Back to Home</a>
                <a href="view-bookings.php?delete_all=true" class="delete-all-btn" onclick="return confirm('Are you sure you want to delete ALL bookings?');">Delete All Bookings</a>
                <a href="view-bookings.php?download_csv=true" class="btn">Download Bookings as CSV</a>
            </div>

            <?php $conn->close(); ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <span>Created By Akshatha And Harsha | 2025 </span>
    </footer>
</body>
</html>
