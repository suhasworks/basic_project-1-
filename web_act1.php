<!DOCTYPE html>
<html>
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Orbitron:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>Bike Ride Tracker</title>
    <style>
        body{
            background:#111;
            color:white;
            font-family:Arial;
            text-align:center;
        }
        .gallery {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-bottom: 30px;
        }

        .img-box {
            text-align: center;
            font-family: 'Poppins', sans-serif;
        }

        .img-box img {
            width: 200px;
            height: 140px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 0 12px #00ffcc;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .img-box img:hover {
            transform: scale(1.08);
            box-shadow: 0 0 20px #00ff99;
        }

        .img-name {
            margin-top: 10px;
            font-size: 18px;
            font-weight: 600;
            font-family: 'Orbitron', sans-serif;
            color: #00ff00;   /* Bright green name */
            text-shadow: 0 0 10px #00ff00;
        }
        .signature-title {
            font-family: 'Great Vibes', cursive;
            font-size: 70px; 
            color: #ff4d4d; /* red neon */
            text-align: center;
            margin-top: 20px;
            letter-spacing: 2px;

            text-shadow:
                0 0 8px #ff1a1a,
                0 0 15px #ff1a1a,
                0 0 25px #e60000,
                0 0 35px #cc0000;
    
            animation: neonPulse 2s infinite ease-in-out;
        }

        @keyframes neonPulse {
            0% { text-shadow: 0 0 10px #ff1a1a, 0 0 20px #e60000; }
            50% { text-shadow: 0 0 20px #ff3333, 0 0 40px #ff0000; }
            100% { text-shadow: 0 0 10px #ff1a1a, 0 0 20px #e60000; }
        }
        .gallery img{
            width:200px;
            height:140px;
            border-radius:10px;
            object-fit:cover;
            box-shadow:0 0 10px #00f7ff;
        }
        .form-box{
            width:350px;
            margin:auto;
            padding:20px;
            background:#222;
            border-radius:12px;
            box-shadow:0 0 12px cyan;
        }
        input{
            width:90%;
            padding:10px;
            margin:10px;
            border-radius:6px;
        }
        button{
            padding:10px 25px;
            background:cyan;
            border:none;
            border-radius:8px;
            font-size:18px;
            cursor:pointer;
        }
        table{
            margin:auto;
            margin-top:20px;
            border-collapse: collapse;
            width:70%;
        }
        table, th, td{
            border:1px solid cyan;
            padding:10px;
        }
    </style>
</head>
<body>

<h1 class="signature-title">Bike Ride Tracker</h1>
<div class="gallery">
    
    <div class="img-box">
        <img src="images/suhasbik.jpg">
        <p class="img-name">Suhas Pulsar N160</p>
    </div>

    <div class="img-box">
        <img src="images/samhith.jpg">
        <p class="img-name">Samhith Hero Xpulse</p>
    </div>

    <div class="img-box">
        <img src="images/thrishal.jpg">
        <p class="img-name">Thrishal RE Himalayan</p>
    </div>

    <div class="img-box">
        <img src="images/skanda.jpg">
        <p class="img-name">Skanda KTM Duke</p>
    </div>

</div>

<div class="form-box">
    <h2>Add Your Ride</h2>
   <form action="sendweb_act1.php" method="POST">
    <input type="text" name="start_point" placeholder="Starting Point" required>
    <input type="text" name="destination" placeholder="Destination" required>
    <input type="number" name="km" placeholder="KM" required>
    <button type="submit">Add Ride</button>
</form>
</div>

<?php
// show table + total km
$conn = new mysqli("localhost","root","","bikeride");
$result = $conn->query("SELECT * FROM rides");
$total = $conn->query("SELECT SUM(km) AS total_km FROM rides")->fetch_assoc();
?>

<h2>Total KM Travelled: 
    <span style="color:cyan;">
        <?php echo $total['total_km'] ?? 0; ?>
    </span>
</h2>

<table>
<tr><th>Start</th><th>Destination</th><th>KM</th></tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['start_point']; ?></td>
    <td><?php echo $row['destination']; ?></td>
    <td><?php echo $row['km']; ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
