<?php
include "db_connect.php";

$result = null;
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $blood = trim($_POST["blood_type"] ?? "");
    $city  = trim($_POST["city"] ?? "");

    if ($blood === "") {
        $message = "Please select blood type.";
    } else {

        // البحث من جدول donors فقط
        $sql = "SELECT donor_id, full_name, blood_type, city, phone 
                FROM donors 
                WHERE blood_type = ? 
                AND city LIKE ?
                ORDER BY donor_id DESC";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            $likeCity = "%" . $city . "%";
            mysqli_stmt_bind_param($stmt, "ss", $blood, $likeCity);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) === 0) {
                $message = "No donors found.";
            }
        } else {
            $message = "Database query error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Find Donor</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="find-page">

<header class="header">
    <div class="logo">Blood Donor Finder</div>
    <nav class="nav">
        <a href="index.php">Home</a>
        <a href="find_donor.php">Find Donor</a>
        <a href="register_donor.php">Become Donor</a>
        <a href="about.php">About</a>
    </nav>
</header>

<div class="find-box">
    <h2>Search for Donor</h2>

    <form method="post" id="findForm" novalidate>
        <label>Blood Type</label>
        <select name="blood_type" id="find_blood">
            <option value="">-- Select --</option>
            <option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option>
            <option>AB+</option><option>AB-</option>
        </select>

        <label>City</label>
        <input type="text" name="city" id="find_city" placeholder="Enter city name">

        <input type="submit" value="Search" class="btn main">
    </form>

    <?php if ($message): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>

        <label style="font-weight:bold; margin-top:10px; display:block;">
            Quick filter (JavaScript)
        </label>
        <input type="text" id="tableFilter" placeholder="Type to filter results..."
               style="width:100%;padding:6px;">

        <table class="result-table" id="resultTable">
            <tr>
                <th>Name</th>
                <th>Blood Type</th>
                <th>City</th>
                <th>Phone</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($row["full_name"]) ?></td>
                    <td><?= htmlspecialchars($row["blood_type"]) ?></td>
                    <td><?= htmlspecialchars($row["city"]) ?></td>
                    <td><?= htmlspecialchars($row["phone"]) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

    <?php endif; ?>
</div>

<footer class="footer">
    &copy; <?php echo date("Y"); ?> Blood Donor Finder
</footer>

<script src="script.js"></script>
</body>
</html>

