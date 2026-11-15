<?php
session_start();

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../config/database.php';

// Counts
$doctors = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$appointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
?>

<?php
$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;
?>

<link rel="stylesheet" href="admin.css">

<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/admin-header.php'; ?>


<!-- ======= Content Area ======= -->
<div class="main">
<?php
$page = $_GET['page'] ?? '';

switch($page){
	
	case 'site-settings':   // <-- New case for site settings
		include 'site-settings.php';
		break;
	case 'services':
		include 'services-table.php';
		break;
	case 'add-service':
		include 'add-service.php';
		break;
	case 'edit-service':
		include 'edit-service.php';
		break;
    case 'contact-settings':   // ✅ New case for contact info
        include 'contact-settings.php';
        break;
    case 'doctors':
        include 'doctors-table.php';
        break;
    case 'add-doctor':
        include 'add-doctor.php';
        break;
    case 'edit-doctor':
        include 'edit-doctor.php';
        break;
    case 'appointments':
        include 'appointments-table.php';
        break;

    default:
        echo "<h2>Welcome to Admin Dashboard</h2>";
        echo "<div class='card'>👨‍⚕️ Total Doctors: $doctors</div>";
        echo "<div class='card'>📅 Total Appointments: $appointments</div>";
}
?>
</div>