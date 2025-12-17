<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Donor Finder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo">Blood Donor Finder</div>
    <nav class="nav">
        <a href="index.php">Home</a>
        <a href="find_donor.php">Find Donor</a>
        <a href="register_donor.php">Become Donor</a>
        <a href="about.php">About</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Find Blood Donors Easily</h1>
        <p>
            A simple platform that connects patients and volunteers
            based on blood type and city.
        </p>

        <div class="hero-buttons">
            <a href="find_donor.php" class="btn main">Find a Donor</a>
            <a href="register_donor.php" class="btn ghost">Become a Donor</a>
        </div>
    </div>

    <div class="hero-image"></div>
</section>

<footer class="footer">
    &copy; <?php echo date("Y"); ?> Blood Donor Finder
</footer>

<script src="script.js"></script>
</body>
</html>




