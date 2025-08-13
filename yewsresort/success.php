<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Successful - Yew's Resort</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: url('https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?_gl=1*1b022rj*_ga*MTI0NzgyMzQzNy4xNzU0OTkxNTQ0*_ga_8JE65Q40S6*czE3NTQ5OTE1NDQkbzEkZzEkdDE3NTQ5OTE1NTAkajU0JGwwJGgw') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }
        .success-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.92);
            color: #444;
            padding: 40px;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            animation: fadeIn 0.8s ease-out;
        }
        @keyframes fadeIn {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        h1 {
            font-family: 'Playfair Display', serif;
            color: #b9975b;
            margin-bottom: 10px;
        }
        p {
            font-size: 1rem;
            margin-bottom: 25px;
        }
        a {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #b9975b, #d4af37);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 500;
            transition: 0.3s;
        }
        a:hover {
            background: linear-gradient(135deg, #d4af37, #b9975b);
            box-shadow: 0 4px 15px rgba(185,151,91,0.4);
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="success-card">
    <h1>✅ Booking Confirmed!</h1>
    <p>Thank you for choosing <strong>Yew's Resort</strong>.  
    We look forward to hosting you. You will receive a confirmation email shortly.</p>
    <a href="index.html">← Return to Home</a>
</div>

</body>
</html>
