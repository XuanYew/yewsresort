<?php
session_start();

// Redirect to admin login if not logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "resort_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Success message variable
$successMsg = "";

// Handle delete request
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    if ($conn->query("DELETE FROM bookings WHERE id = $deleteId") === TRUE) {
        $_SESSION['successMsg'] = "Booking deleted successfully ✅";
        header("Location: dashboard.php");
        exit;
    }
}

// Show message if available from session
if (isset($_SESSION['successMsg'])) {
    $successMsg = $_SESSION['successMsg'];
    unset($_SESSION['successMsg']);
}

// Fetch bookings (including room)
$sql = "SELECT id, name, email, phone, checkin, checkout, guests, room FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        a.delete-btn {
            color: white;
            background-color: red;
            padding: 4px 8px;
            text-decoration: none;
            border-radius: 4px;
        }
        a.delete-btn:hover { background-color: darkred; }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <h2>Booking Records</h2>

    <?php if ($successMsg) { ?>
        <div class="success"><?= htmlspecialchars($successMsg) ?></div>
    <?php } ?>

    <?php if ($result->num_rows > 0) { ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Guests</th>
            <th>Room</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['checkin']) ?></td>
            <td><?= htmlspecialchars($row['checkout']) ?></td>
            <td><?= htmlspecialchars($row['guests']) ?></td>
            <td><?= htmlspecialchars($row['room']) ?></td>
            <td>
                <a class="delete-btn" href="dashboard.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this booking?');">
                    Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } else { ?>
        <p>No bookings found.</p>
    <?php } ?>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
<?php $conn->close(); ?>
