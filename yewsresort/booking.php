<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $checkin  = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $guests   = $_POST['guests'];
    $room     = $_POST['room'];

    $sql = "INSERT INTO bookings (name, email, phone, checkin, checkout, guests, room) 
            VALUES ('$name', '$email', '$phone', '$checkin', '$checkout', '$guests', '$room')";

    if ($conn->query($sql) === TRUE) {
        header("Location: success.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$roomName = isset($_GET['room']) ? $_GET['room'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Your Stay - Yew's Resort</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: url('https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?_gl=1*1b022rj*_ga*MTI0NzgyMzQzNy4xNzU0OTkxNTQ0*_ga_8JE65Q40S6*czE3NTQ5OTE1NDQkbzEkZzEkdDE3NTQ5OTE1NTAkajU0JGwwJGgw') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 0;
        }
        .booking-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            padding: 30px 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            backdrop-filter: blur(12px);
            animation: fadeUp 0.8s ease-out;
        }
        @keyframes fadeUp {
            from { transform: translateY(40px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        h2 {
            text-align: center;
            font-family: 'Playfair Display', serif;
            color: #b9975b;
            font-size: 2rem;
            margin-bottom: 5px;
        }
        p.sub {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 25px;
        }
        label {
            font-weight: 500;
            color: #444;
            margin-top: 10px;
            display: block;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background: #fdfdfd;
            transition: 0.3s;
            font-size: 0.95rem;
        }
        input:focus, select:focus {
            border-color: #b9975b;
            box-shadow: 0 0 8px rgba(185,151,91,0.4);
            outline: none;
        }
        button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: linear-gradient(135deg, #b9975b, #d4af37);
            color: white;
            font-size: 1rem;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }
        button:hover {
            background: linear-gradient(135deg, #d4af37, #b9975b);
            box-shadow: 0 4px 15px rgba(185,151,91,0.4);
        }
        .summary-box {
            background: rgba(185,151,91,0.08);
            padding: 12px;
            margin-top: 15px;
            border-radius: 10px;
            font-size: 0.9rem;
            color: #444;
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="booking-card">
    <h2>Book Your Stay</h2>
    <p class="sub">Experience luxury & comfort at Yew's Resort</p>
    <form method="POST" id="bookingForm">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="John Doe" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="example@email.com" required>

        <label>Phone</label>
        <input type="text" name="phone" placeholder="+60 12-345 6789" required>

        <label>Check-in Date</label>
        <input type="date" name="checkin" id="checkin" required>

        <label>Check-out Date</label>
        <input type="date" name="checkout" id="checkout" required>

        <label>Number of Guests</label>
        <input type="number" name="guests" min="1" required>

        <label>Room Type</label>
        <select name="room" id="roomRate" required>
            <option value="Deluxe Ocean View" data-rate="180" <?= $roomName == 'Deluxe Ocean View' ? 'selected' : '' ?>>Deluxe Ocean View - $180</option>
            <option value="Garden Suite" data-rate="120" <?= $roomName == 'Garden Suite' ? 'selected' : '' ?>>Garden Suite - $120</option>
            <option value="Presidential Suite" data-rate="250" <?= $roomName == 'Presidential Suite' ? 'selected' : '' ?>>Presidential Suite - $250</option>
        </select>

        <div class="summary-box" id="summaryBox">
            Fill in your dates to see total cost.
        </div>

        <button type="submit">✅ Confirm Booking</button>
    </form>
</div>

<script>
document.getElementById('bookingForm').addEventListener('input', function () {
    const checkin = new Date(document.getElementById('checkin').value);
    const checkout = new Date(document.getElementById('checkout').value);
    const roomRate = parseInt(document.querySelector('#roomRate option:checked').dataset.rate);

    if (checkin && checkout && checkout > checkin) {
        const diff = (checkout - checkin) / (1000 * 60 * 60 * 24);
        const total = diff * roomRate;
        document.getElementById('summaryBox').innerHTML = `<strong>Total:</strong> $${total} for ${diff} nights in the <em>${document.querySelector('#roomRate').value}</em>.`;
    } else {
        document.getElementById('summaryBox').innerHTML = "Fill in your dates to see total cost.";
    }
});
</script>

</body>
</html>
