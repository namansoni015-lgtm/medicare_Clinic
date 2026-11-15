<?php
session_start();
include('../config/database.php');

// Ensure admin is logged in
if(!isset($_SESSION['admin']) || !isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit;
}

if(isset($_POST['change'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Fetch admin record from DB
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->execute([$_SESSION['admin_username']]);
    $admin = $stmt->fetch();

    if(!$admin) {
        $error = "Admin not found!";
    } elseif(
                !password_verify($current, $admin['password']) 
                && md5($current) != $admin['password']
            ) {
        $error = "Current password is incorrect!";
    } elseif($new != $confirm) {
        $error = "New passwords do not match!";
    } else {
        // Update password
        $stmt = $pdo->prepare("UPDATE admin SET password=? WHERE username=?");
        $newPassword = password_hash($new, PASSWORD_DEFAULT);
        $stmt->execute([$newPassword, $_SESSION['admin_username']]);
        $success = "Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - MediCare Clinic</title>
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem 2.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .form-logo {
            font-size: 2.5rem;
            color: #00eaff;
            margin-bottom: 0.5rem;
            text-shadow: 0 0 15px rgba(0, 234, 255, 0.4);
        }

        h2 {
            color: white;
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
            font-size: 1rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s;
        }

        .form-group input:focus {
            border-color: #00eaff;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 10px rgba(0, 234, 255, 0.3);
        }

        .btn-change {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            border: none;
            border-radius: 10px;
            color: #0f2027;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(56, 249, 215, 0.2);
            margin-top: 1rem;
        }

        .btn-change:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(56, 249, 215, 0.4);
        }

        .btn-back {
            display: inline-block;
            margin-top: 1.5rem;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s;
        }

        .btn-back:hover {
            color: #00eaff;
        }

        .error-message {
            background: rgba(255, 77, 77, 0.15);
            border: 1px solid rgba(255, 77, 77, 0.3);
            color: #ff4d4d;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .success-message {
            background: rgba(56, 249, 215, 0.15);
            border: 1px solid rgba(56, 249, 215, 0.3);
            color: #38f9d7;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-logo">
        <i class="fas fa-key"></i>
    </div>
    <h2>Change Password</h2>

    <?php if(isset($error)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if(isset($success)): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Current Password</label>
            <div class="input-wrapper">
                <i class="fas fa-lock-open"></i>
                <input type="password" name="current_password" placeholder="Enter current password" required>
            </div>
        </div>

        <div class="form-group">
            <label>New Password</label>
            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input type="password" name="new_password" placeholder="Enter new password" required>
            </div>
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <div class="input-wrapper">
                <i class="fas fa-shield-alt"></i>
                <input type="password" name="confirm_password" placeholder="Confirm new password" required>
            </div>
        </div>

        <button type="submit" name="change" class="btn-change">
            Change Password
        </button>
    </form>

    <a href="dashboard.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

</body>
</html>