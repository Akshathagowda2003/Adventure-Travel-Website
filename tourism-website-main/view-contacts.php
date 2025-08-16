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
    $conn->query("DELETE FROM contacts WHERE id = $delete_id");
    header("Location: view-contacts.php");
    exit();
}

// Handle delete all
if (isset($_GET['delete_all'])) {
    $conn->query("DELETE FROM contacts");
    $conn->query("ALTER TABLE contacts AUTO_INCREMENT = 1");
    header("Location: view-contacts.php");
    exit();
}

// Handle CSV download
if (isset($_GET['download_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="contacts.csv"');
    $output = fopen("php://output", "w");
    fputcsv($output, ['Contact No.', 'Name', 'Email', 'Country', 'Remarks', 'Submitted At']);

    $sql_download = "SELECT name, email, country, remarks, created_at FROM contacts ORDER BY id DESC";
    $result_download = $conn->query($sql_download);
    $contact_no = 1;
    while ($row = $result_download->fetch_assoc()) {
        fputcsv($output, [$contact_no++, $row['name'], $row['email'], $row['country'], $row['remarks'], $row['created_at']]);
    }
    fclose($output);
    exit();
}

// Fetch all contacts
$sql = "SELECT id, name, email, country, remarks, created_at FROM contacts ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Contacts</title>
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

    <!-- Contacts Section -->
    <section class="events" style="margin-top:100px;">
        <div class="container">
            <div class="title">
                <h1 class="dark">All Contact Submissions</h1>
                <div class="line"></div>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>Contact No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Country</th>
                        <th>Remarks</th>
                        <th>Submitted At</th>
                        <th>Action</th>
                    </tr>
                    <?php 
                        $contact_no = 1;
                        while($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $contact_no++; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= htmlspecialchars($row['country']); ?></td>
                            <td><?= htmlspecialchars($row['remarks']); ?></td>
                            <td><?= $row['created_at']; ?></td>
                            <td><a href="view-contacts.php?delete_id=<?= $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete this contact?');">Delete</a></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p class="font-color">No contacts found.</p>
            <?php endif; ?>

            <div class="bottom-buttons">
                <a href="main.html#contact" class="btn">Back to Home</a>
                <a href="view-contacts.php?delete_all=true" class="delete-all-btn" onclick="return confirm('Are you sure you want to delete ALL contacts?');">Delete All Contacts</a>
                <a href="view-contacts.php?download_csv=true" class="btn">Download Contacts as CSV</a>
            </div>

            <?php $conn->close(); ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <span>Created By Akshatha And Harsha | 2025</span>
    </footer>
</body>
</html>
