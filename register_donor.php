<?php
include "db_connect.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = trim($_POST["full_name"] ?? "");
    $age   = trim($_POST["age"] ?? "");
    $blood = trim($_POST["blood_type"] ?? "");
    $city  = trim($_POST["city"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($name === "" || $age === "" || $blood === "" || $city === "" || $phone === "") {
        $error = "Please fill all fields.";
    } elseif (!is_numeric($age) || (int)$age < 18 || (int)$age > 65) {
        $error = "Age must be between 18 and 65.";
    } elseif (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    } else {
        // Prepared Statement (آمن)
        $stmt = mysqli_prepare($conn, "INSERT INTO donors (full_name, age, blood_type, city, phone) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sisss", $name, $age, $blood, $city, $phone);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Thank you for registering as a donor!";
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Become a Donor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="donor-page">

<header class="header">
    <div class="logo">Blood Donor Finder</div>
    <nav class="nav">
        <a href="index.php">Home</a>
        <a href="find_donor.php">Find Donor</a>
        <a href="register_donor.php">Become Donor</a>
        <a href="about.php">About</a>
    </nav>
</header>

<h2 class="page-title">Become a Donor</h2>

<div class="donor-box">
    <?php if ($success) echo "<p class='success'>".htmlspecialchars($success)."</p>"; ?>
    <?php if ($error) echo "<p class='error'>".htmlspecialchars($error)."</p>"; ?>

    <form method="post" id="donorForm" novalidate>
        <label>Full Name</label>
        <input type="text" name="full_name" id="full_name">

        <label>Age</label>
        <input type="number" name="age" id="age">

        <label>Blood Type</label>
        <select name="blood_type" id="blood_type">
            <option value="">-- Select --</option>
            <option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option>
            <option>AB+</option><option>AB-</option>
        </select>

        <label>City</label>
        <input type="text" name="city" id="city">

        <label>Phone</label>
        <input type="text" name="phone" id="phone" placeholder="05xxxxxxxx">

        <input type="submit" value="Register" class="btn main">
    </form>
</div>

<footer class="footer">
    &copy; <?php echo date("Y"); ?> Blood Donor Finder
</footer>

<script src="script.js"></script>
</body>
</html>

