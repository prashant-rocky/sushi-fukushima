<?php
$showThankYou = false; // Flag to show Thank You card

$server = "localhost";
$username = "root";
$password = "";
$db = "sushi_fukushima";

$con = mysqli_connect($server, $username, $password, $db);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $guest = $_POST['guest'] ?? '';
    $request = $_POST['request'] ?? '';

    // Prepared statement
    $stmt = $con->prepare("INSERT INTO reservation (name, email, phone, date, time, guest, request) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssis", $name, $email, $phone, $date, $time, $guest, $request);

    if ($stmt->execute()) {
        $showThankYou = true;
    }

    $stmt->close();
}

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<?php if($showThankYou): ?>
<div id="thankYouCard" class="mt-4 p-5 rounded-4 shadow-lg text-center animate__animated animate__fadeIn"
     style="background: linear-gradient(135deg, #4a335a, #332437); color:#fff; max-width:500px; margin:50px auto;">
    <h4 class="fw-bold mb-3">🎉 Thank You!</h4>
    <p class="mb-4">Your reservation has been sent successfully.<br>We’ll get back to you shortly.</p>

    <div class="btn-container" style="display:flex; justify-content:center; gap:20px;">
        <a href="../index.html" class="btn btn-light fw-bold"><i class="bi bi-house-door"></i> Go to Home</a>
        <a href="../reservation.html" class="btn btn-light fw-bold"><i class="bi bi-pencil-square"></i> Make Another Reservation</a>
    </div>
</div>
<?php else: ?>
<?php
// If someone opens this page directly, redirect to the reservation form
header("Location: ../reservation.html");
exit;
?>
<?php endif; ?>

<script src="../assets/script.js"></script>
</body>
</html>
    