<?php
$conn = new mysqli("localhost","root","","bikeride");

$start = $_POST["start_point"];
$destination = $_POST["destination"];
$km = $_POST["km"];

$sql = "INSERT INTO rides(start_point, destination, km) 
        VALUES('$start', '$destination', '$km')";

if($conn->query($sql)){
    header("Location: web_act1.php");
}
else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
