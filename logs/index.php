<?php
$showThankYou = false; // Flag to control showing the Thank You card

$server = "localhost";
$username = "root";
$password = "";
$database = "sushi_fukushima";

$con = mysqli_connect($server, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    // Prepared statement
    $stmt = $con->prepare("INSERT INTO contact (name, email, subject, message) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $showThankYou = true; // Show Thank You card
        }

        $stmt->close();
    }

}

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<?php if($showThankYou): ?>
<!-- Thank You Card -->
<div id="thankYouCard" class="mt-4 p-5 rounded-4 shadow-lg text-center animate__animated animate__fadeIn"
     style="background: linear-gradient(135deg, #4a335a, #332437); color:#fff; max-width:500px; margin:50px auto;">
    <h4 class="fw-bold mb-3">🎉 Thank You!</h4>
    <p class="mb-4">Your message has been sent successfully.<br>We’ll get back to you shortly.</p>

    <div style="display:flex; justify-content:center; gap:20px;">
        <a href="../index.html" class="btn btn-light fw-bold">Go to Home</a>
        <a href="../contact.html" class="btn btn-light fw-bold">Send Another Message</a>
    </div>
</div>
<?php else: ?>
<!-- If someone opens this page directly, redirect to the form -->
<?php header("Location: ../contact.html"); exit; ?>
<?php endif; ?>

<script src="../assets/script.js"></script>
</body>
</html>
