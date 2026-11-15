<?php
include 'config/database.php';
$settings = $pdo->query("SELECT * FROM settings WHERE id=1")->fetch();
?>



<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'MediCare Clinic'; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav class="container">
        <div class="logo">
			<i class="fas fa-heartbeat"></i> <?= htmlspecialchars($settings['site_name'] ?: 'MediCare Clinic') ?>
		</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="doctors.php">Doctors</a></li>
            <li><a href="appointments.php">Book Appointment</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
        <a href="appointments.php" class="appointment-btn">
            <i class="fas fa-calendar-plus"></i> Book Now
        </a>
    </nav>
</header>