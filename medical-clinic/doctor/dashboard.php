<?php
session_start();
include('../config/database.php');

if(!isset($_SESSION['doctor'])){
    header("Location: login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];

// Fetch appointments
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE doctor_id=? ORDER BY date DESC, time DESC");
$stmt->execute([$doctor_id]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - MediCare Clinic</title>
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
            background: #f4f6f9;
            color: #333;
            min-height: 100vh;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar h2 {
            font-size: 1.4rem;
            color: #007bff;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(255, 65, 108, 0.2);
            transition: all 0.3s;
        }

        .btn-logout:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(255, 65, 108, 0.3);
        }

        /* ===== CONTAINER ===== */
        .dashboard-container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .welcome-card {
            background: linear-gradient(135deg, #007bff, #00c6ff);
            color: white;
            padding: 2.5rem;
            border-radius: 20px;
            margin-bottom: 2.5rem;
            box-shadow: 0 10px 25px rgba(0, 123, 255, 0.15);
            position: relative;
            overflow: hidden;
        }

        .welcome-card h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }

        .welcome-card p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .welcome-card i {
            position: absolute;
            right: 30px;
            bottom: -20px;
            font-size: 12rem;
            color: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }

        .alert-box {
            background: #d4edda;
            color: #155724;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 5px solid #28a745;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.1);
        }

        .alert-box.rejected {
            background: #fdeaea;
            color: #b02a37;
            border-left-color: #dc3545;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.1);
        }

        /* ===== TABLE CONTAINER ===== */
        .table-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 2rem;
            border: 1px solid rgba(0, 123, 255, 0.05);
        }

        .table-card h3 {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        table th {
            padding: 15px;
            color: #6c757d;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table td {
            padding: 18px 15px;
            border-bottom: 1px solid #e9ecef;
            color: #495057;
            font-size: 0.95rem;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table tr:hover td {
            background: #f8fbff;
        }

        /* ===== BADGES & ACTIONS ===== */
        .badge {
            display: inline-block;
            padding: 0.35rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-confirmed {
            background: #d4edda;
            color: #155724;
        }

        .badge-completed {
            background: #e2e3e5;
            color: #383d41;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 0.4rem 1rem;
            border-radius: 15px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-confirm {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .btn-confirm:hover {
            background: #28a745;
            color: white;
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.2);
        }

        .btn-reject {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .btn-reject:hover {
            background: #dc3545;
            color: white;
            box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);
        }

        .action-group {
            display: flex;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .welcome-card { padding: 1.5rem; }
            .welcome-card h1 { font-size: 1.6rem; }
            .table-card { padding: 1rem; overflow-x: auto; }
            table th, table td { padding: 12px 8px; font-size: 0.85rem; }
        }
    </style>
</head>
<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <h2><i class="fas fa-heartbeat"></i> MediCare Clinic</h2>
        <div class="user-info">
            <span style="font-weight: 500; color: #666;"><i class="fas fa-user-circle"></i> Portal</span>
            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- MAIN BODY -->
    <div class="dashboard-container">

        <!-- SUCCESS/REJECTED ALERTS -->
        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'confirmed'): ?>
                <div class="alert-box">
                    <i class="fas fa-check-circle"></i> Appointment confirmed successfully! An email update will be dispatched.
                </div>
            <?php elseif($_GET['msg'] == 'rejected'): ?>
                <div class="alert-box rejected">
                    <i class="fas fa-times-circle"></i> Appointment slot rejected and removed successfully.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- WELCOME CARD -->
        <div class="welcome-card">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['doctor_name']) ?></h1>
            <p>Manage your patient consultation slots and check appointment schedules below.</p>
            <i class="fas fa-user-md"></i>
        </div>

        <!-- APPOINTMENTS LIST -->
        <div class="table-card">
            <h3><i class="fas fa-list-ul"></i> Patient Schedule & Actions</h3>
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Email / Contact</th>
                        <th>Preferred Date</th>
                        <th>Time Slot</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($stmt->rowCount() > 0): ?>
                        <?php while($row = $stmt->fetch()): ?>
                        <tr>
                            <td style="font-weight: 600; color: #333;"><?= htmlspecialchars($row['patient_name']) ?></td>
                            <td>
                                <div><?= htmlspecialchars($row['email'] ?: 'No Email') ?></div>
                                <small style="color: #888;"><i class="fas fa-phone-alt"></i> <?= htmlspecialchars($row['phone']) ?></small>
                            </td>
                            <td><i class="far fa-calendar-alt" style="color: #007bff;"></i> <?= date('M j, Y', strtotime($row['date'])) ?></td>
                            <td><i class="far fa-clock" style="color: #ffc107;"></i> <?= date('g:i A', strtotime($row['time'])) ?></td>
                            <td>
                                <?php 
                                $status = htmlspecialchars($row['status']);
                                if ($status == 'Pending') {
                                    echo '<span class="badge badge-pending">Pending</span>';
                                } elseif ($status == 'Confirmed') {
                                    echo '<span class="badge badge-confirmed">Confirmed</span>';
                                } else {
                                    echo '<span class="badge badge-completed">Completed</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'Pending'): ?>
                                    <div class="action-group">
                                        <a href="update-status.php?id=<?= intval($row['id']) ?>&status=Confirmed" class="btn-action btn-confirm">
                                            <i class="fas fa-check"></i> Confirm
                                        </a>
                                        <a href="update-status.php?id=<?= intval($row['id']) ?>&status=Rejected" class="btn-action btn-reject" onclick="return confirm('Are you sure you want to reject this appointment? It will delete the record.');">
                                            <i class="fas fa-times"></i> Reject
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #aaa; font-style: italic;"><i class="fas fa-check-double" style="color: #28a745;"></i> Processed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #888; padding: 3rem 0;">
                                <i class="fas fa-calendar-times" style="font-size: 2.5rem; color: #ccc; display: block; margin-bottom: 10px;"></i>
                                No appointments booked under your profile yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <!-- Incoming Call Alert Modal Overlay -->
    <div id="video-call-alert" style="display: none;">
        <div class="call-alert-card">
            <div class="pulse-ring"></div>
            <div class="pulse-ring" style="animation-delay: 0.5s;"></div>
            <div class="call-alert-icon">
                <i class="fas fa-video animate-pulse"></i>
            </div>
            <h3>Incoming Video Call</h3>
            <p class="patient-name-label" id="alert-patient-name">Patient Name</p>
            <p class="patient-phone-label" id="alert-patient-phone">+1 234 567 890</p>
            
            <div class="alert-action-buttons">
                <button onclick="respondCall('accepted')" class="btn-alert-accept">
                    <i class="fas fa-phone"></i> Accept
                </button>
                <button onclick="respondCall('rejected')" class="btn-alert-reject">
                    <i class="fas fa-phone-slash"></i> Decline
                </button>
            </div>
        </div>
    </div>

    <style>
    /* Incoming Call Alert Style */
    #video-call-alert {
        position: fixed;
        top: 0; left: 0; width: 100vw; height: 100vh;
        background: rgba(15, 32, 39, 0.85);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s ease;
    }

    .call-alert-card {
        background: rgba(255, 255, 255, 0.98);
        padding: 3rem 2.5rem;
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        text-align: center;
        width: 90%;
        max-width: 400px;
        position: relative;
        border: 1px solid rgba(255,255,255,0.2);
        animation: alert-zoom-in 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes alert-zoom-in {
        from { transform: scale(0.7); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .call-alert-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 2.2rem;
        margin: 0 auto 1.5rem auto;
        position: relative;
        z-index: 10;
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
    }

    .pulse-ring {
        position: absolute;
        top: 50%; left: 50%;
        width: 100px; height: 100px;
        margin-top: -50px; margin-left: -50px;
        border-radius: 50%;
        border: 2px solid #28a745;
        opacity: 0;
        animation: dashboard-ring-pulse 2s infinite;
        pointer-events: none;
        z-index: 1;
    }

    @keyframes dashboard-ring-pulse {
        0% {
            transform: scale(0.9);
            opacity: 0.8;
        }
        100% {
            transform: scale(1.4);
            opacity: 0;
        }
    }

    .call-alert-card h3 {
        font-size: 1.5rem;
        color: #333;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .patient-name-label {
        font-size: 1.4rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 0.2rem;
    }

    .patient-phone-label {
        font-size: 1.05rem;
        color: #666;
        margin-bottom: 2rem;
    }

    .alert-action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .btn-alert-accept, .btn-alert-reject {
        border: none;
        padding: 0.8rem 1.8rem;
        border-radius: 30px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        color: white;
    }

    .btn-alert-accept {
        background: linear-gradient(135deg, #28a745, #20c997);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2);
    }

    .btn-alert-accept:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    }

    .btn-alert-reject {
        background: linear-gradient(135deg, #dc3545, #ff4d4d);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.2);
    }

    .btn-alert-reject:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
    }

    .animate-pulse {
        animation: dashboard-icon-pulse 1s infinite alternate;
    }

    @keyframes dashboard-icon-pulse {
        from { transform: scale(1); }
        to { transform: scale(1.15); }
    }
    </style>

    <script>
    let currentCallId = 0;
    let dashboardAudioCtx = null;
    let dashboardRingInterval = null;

    function startDashboardRinging() {
        try {
            window.AudioContext = window.AudioContext || window.webkitAudioContext;
            dashboardAudioCtx = new AudioContext();
            
            function playRing() {
                if (!dashboardAudioCtx || dashboardAudioCtx.state === 'suspended') return;
                // standard UK/India double ring
                playTone(400, 450, 0.4, 0);
                playTone(400, 450, 0.4, 0.6);
            }
            
            function playTone(f1, f2, duration, delay) {
                let osc1 = dashboardAudioCtx.createOscillator();
                let osc2 = dashboardAudioCtx.createOscillator();
                let gainNode = dashboardAudioCtx.createGain();
                osc1.frequency.value = f1;
                osc2.frequency.value = f2;
                gainNode.gain.setValueAtTime(0, dashboardAudioCtx.currentTime + delay);
                gainNode.gain.linearRampToValueAtTime(0.15, dashboardAudioCtx.currentTime + delay + 0.05);
                gainNode.gain.setValueAtTime(0.15, dashboardAudioCtx.currentTime + delay + duration - 0.05);
                gainNode.gain.linearRampToValueAtTime(0, dashboardAudioCtx.currentTime + delay + duration);
                osc1.connect(gainNode);
                osc2.connect(gainNode);
                gainNode.connect(dashboardAudioCtx.destination);
                osc1.start(dashboardAudioCtx.currentTime + delay);
                osc2.start(dashboardAudioCtx.currentTime + delay);
                osc1.stop(dashboardAudioCtx.currentTime + delay + duration);
                osc2.stop(dashboardAudioCtx.currentTime + delay + duration);
            }
            
            playRing();
            dashboardRingInterval = setInterval(playRing, 3000);
        } catch(e) {
            console.log("Audio contexts blocked or not supported:", e);
        }
    }

    function stopDashboardRinging() {
        if (dashboardRingInterval) {
            clearInterval(dashboardRingInterval);
            dashboardRingInterval = null;
        }
        if (dashboardAudioCtx) {
            dashboardAudioCtx.close();
            dashboardAudioCtx = null;
        }
    }

    // User click handler to enable audio context (browsers require interaction)
    document.addEventListener('click', function initDashboardAudio() {
        try {
            let dummyCtx = new (window.AudioContext || window.webkitAudioContext)();
            let osc = dummyCtx.createOscillator();
            osc.connect(dummyCtx.destination);
            osc.start(0);
            osc.stop(0.1);
            document.removeEventListener('click', initDashboardAudio);
        } catch(e){}
    });

    // Polling for incoming calls
    setInterval(function() {
        if (currentCallId > 0) {
            // Check if current call is still ringing
            fetch('check-incoming-calls.php')
                .then(res => res.json())
                .then(data => {
                    if (!data.incoming || data.call_id != currentCallId) {
                        hideCallAlert();
                    }
                })
                .catch(err => console.error(err));
            return;
        }

        fetch('check-incoming-calls.php')
            .then(res => res.json())
            .then(data => {
                if (data.incoming) {
                    currentCallId = data.call_id;
                    document.getElementById('alert-patient-name').innerText = data.patient_name;
                    document.getElementById('alert-patient-phone').innerText = data.patient_phone;
                    document.getElementById('video-call-alert').style.display = 'flex';
                    startDashboardRinging();
                }
            })
            .catch(err => console.error("Error polling incoming calls:", err));
    }, 2500);

    function respondCall(status) {
        if (currentCallId === 0) return;
        
        stopDashboardRinging();
        const callId = currentCallId;
        currentCallId = 0;
        
        fetch('update-call-status.php?call_id=' + callId + '&status=' + status)
            .then(res => res.json())
            .then(data => {
                hideCallAlert();
                if (status === 'accepted') {
                    window.location.href = '../video-room.php?call_id=' + callId + '&role=doctor';
                }
            })
            .catch(err => {
                console.error("Error updating call status:", err);
                hideCallAlert();
            });
    }

    function hideCallAlert() {
        currentCallId = 0;
        document.getElementById('video-call-alert').style.display = 'none';
        stopDashboardRinging();
    }
    </script>

</body>
</html>