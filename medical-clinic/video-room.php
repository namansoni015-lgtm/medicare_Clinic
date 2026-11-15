<?php
session_start();
include 'config/database.php';

$call_id = isset($_GET['call_id']) ? intval($_GET['call_id']) : 0;
$role = isset($_GET['role']) ? $_GET['role'] : '';

if ($call_id <= 0 || !in_array($role, ['doctor', 'patient'])) {
    die("<div style='font-family: sans-serif; text-align: center; padding: 3rem; color: red;'><h2>Access Denied</h2><p>Invalid room parameters.</p></div>");
}

// Fetch call details
$stmt = $pdo->prepare("SELECT * FROM video_calls WHERE id = ?");
$stmt->execute([$call_id]);
$call = $stmt->fetch();

if (!$call) {
    die("<div style='font-family: sans-serif; text-align: center; padding: 3rem; color: red;'><h2>Room Not Found</h2><p>The requested video room does not exist.</p></div>");
}

// Security: If doctor role, verify session
if ($role === 'doctor') {
    if (!isset($_SESSION['doctor_id']) || $_SESSION['doctor_id'] != $call['doctor_id']) {
        die("<div style='font-family: sans-serif; text-align: center; padding: 3rem; color: red;'><h2>Unauthorized</h2><p>Please log in to your doctor account to join this call.</p></div>");
    }
}

// Fetch doctor details
$docStmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
$docStmt->execute([$call['doctor_id']]);
$doctor = $docStmt->fetch();

$displayName = ($role === 'doctor') ? "Dr. " . $doctor['name'] : $call['patient_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Room - MediCare Clinic</title>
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
            background: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
        }

        /* ===== SIDEBAR ===== */
        .room-sidebar {
            width: 320px;
            background: #1e293b;
            border-right: 1px solid rgba(255,255,255,0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2rem;
            z-index: 10;
            box-shadow: 5px 0 25px rgba(0,0,0,0.2);
        }

        .brand-section h2 {
            font-size: 1.3rem;
            color: #38bdf8;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 2rem;
        }

        .session-info-card {
            background: #0f172a;
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .session-info-card h4 {
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .avatar-box {
            text-align: center;
            margin-bottom: 1rem;
        }

        .avatar-box img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #38bdf8;
            box-shadow: 0 4px 15px rgba(56, 189, 248, 0.2);
        }

        .avatar-box .doc-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 0.5rem;
            color: #f1f5f9;
        }

        .avatar-box .doc-spec {
            font-size: 0.85rem;
            color: #38bdf8;
        }

        .patient-details {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .patient-details p {
            font-size: 0.9rem;
            color: #cbd5e1;
            margin-bottom: 0.4rem;
        }

        .patient-details strong {
            color: #f8fafc;
        }

        .connection-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .connection-badge .dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse-dot 1.5s infinite alternate;
        }

        @keyframes pulse-dot {
            from { opacity: 0.3; }
            to { opacity: 1; }
        }

        .timer-box {
            font-size: 1.6rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 1.5rem;
            font-family: monospace;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .timer-box i {
            color: #64748b;
            font-size: 1.2rem;
        }

        .btn-hangup {
            width: 100%;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 0.9rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-hangup:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }

        /* ===== MAIN VIDEO AREA ===== */
        .video-main {
            flex-grow: 1;
            height: 100vh;
            background: #020617;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        #meet {
            width: 100%;
            height: 100%;
        }

        .fallback-loader {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            pointer-events: none;
            color: #64748b;
        }

        .fallback-loader i {
            font-size: 3rem;
            color: #38bdf8;
            margin-bottom: 1rem;
            animation: spin 1.5s infinite linear;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .room-sidebar {
                width: 100%;
                height: auto;
                padding: 1rem;
                border-right: none;
                border-bottom: 1px solid rgba(255,255,255,0.08);
            }
            .brand-section h2 { margin-bottom: 1rem; }
            .session-info-card { display: none; }
            .video-main {
                height: calc(100vh - 150px);
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="room-sidebar">
        <div>
            <div class="brand-section">
                <h2><i class="fas fa-heartbeat"></i> MediCare Consultation</h2>
            </div>
            
            <div class="connection-badge">
                <span class="dot"></span> Live Consultation
            </div>
            
            <div class="timer-box">
                <i class="far fa-clock"></i> <span id="call-timer">00:00</span>
            </div>

            <div class="session-info-card">
                <h4>Doctor Profile</h4>
                <div class="avatar-box">
                    <img src="image/<?php echo !empty($doctor['image']) ? htmlspecialchars($doctor['image']) : 'default.png'; ?>" alt="<?= htmlspecialchars($doctor['name']) ?>">
                    <div class="doc-name"><?= htmlspecialchars($doctor['name']) ?></div>
                    <div class="doc-spec"><?= htmlspecialchars($doctor['specialty']) ?></div>
                </div>
                
                <div class="patient-details">
                    <h4>Patient Details</h4>
                    <p><strong>Name:</strong> <?= htmlspecialchars($call['patient_name']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($call['patient_phone']) ?></p>
                </div>
            </div>
        </div>

        <div>
            <button onclick="hangupSession()" class="btn-hangup">
                <i class="fas fa-phone-slash"></i> End Consultation
            </button>
        </div>
    </div>

    <!-- MAIN VIDEO CONTAINER -->
    <div class="video-main">
        <div class="fallback-loader" id="jitsi-loader">
            <i class="fas fa-spinner"></i>
            <h3>Connecting WebRTC Video Room...</h3>
            <p>Please allow microphone and camera access if prompted.</p>
        </div>
        <div id="meet"></div>
    </div>

    <!-- Jitsi Meet API -->
    <script src="https://meet.jit.si/external_api.js"></script>
    <script>
        // Setup Call Timer
        let seconds = 0;
        const timerElement = document.getElementById('call-timer');
        const timerInterval = setInterval(function() {
            seconds++;
            let mins = Math.floor(seconds / 60);
            let secs = seconds % 60;
            timerElement.innerText = 
                (mins < 10 ? "0" + mins : mins) + ":" + 
                (secs < 10 ? "0" + secs : secs);
        }, 1000);

        const callId = <?= $call_id ?>;
        const role = '<?= $role ?>';
        const doctorId = <?= $doctor['id'] ?>;
        const roomName = '<?= $call['room_name'] ?>';
        const displayName = '<?= htmlspecialchars($displayName, ENT_QUOTES) ?>';
        
        let apiInstance = null;

        // Initialize Jitsi Meet
        window.addEventListener('load', function() {
            setTimeout(function() {
                try {
                    const domain = 'meet.jit.si';
                    const options = {
                        roomName: roomName,
                        width: '100%',
                        height: '100%',
                        parentNode: document.querySelector('#meet'),
                        userInfo: {
                            displayName: displayName
                        },
                        configOverwrite: {
                            startWithAudioMuted: false,
                            startWithVideoMuted: false,
                            prejoinPageEnabled: false,
                            enableWelcomePage: false
                        },
                        interfaceConfigOverwrite: {
                            SHOW_JITSI_WATERMARK: false,
                            SHOW_WATERMARK_FOR_GUESTS: false,
                            TOOLBAR_BUTTONS: [
                                'microphone', 'camera', 'closedcaptions', 'desktop', 'fullscreen',
                                'fodeviceselection', 'hangup', 'profile', 'chat', 'settings', 
                                'videoquality', 'filmstrip', 'tileview', 'videobackgroundblur'
                            ]
                        }
                    };

                    apiInstance = new JitsiMeetExternalAPI(domain, options);
                    
                    // Hide Loader once conference is loaded
                    apiInstance.addEventListener('videoConferenceJoined', function() {
                        const loader = document.getElementById('jitsi-loader');
                        if (loader) loader.style.display = 'none';
                    });

                    // Listen for Hangup event in Jitsi
                    apiInstance.addEventListener('videoConferenceLeft', function() {
                        handleHangupRedirect();
                    });
                    
                    // Fail-safe check: periodic query to verify if call has been ended by the other side
                    setInterval(function() {
                        fetch('call-status-check.php?call_id=' + callId)
                            .then(res => res.json())
                            .then(data => {
                                if (data.status === 'ended') {
                                    handleHangupRedirect();
                                }
                            })
                            .catch(err => console.log(err));
                    }, 5000);

                } catch (e) {
                    console.error("Could not load Jitsi Meet External API:", e);
                    document.getElementById('jitsi-loader').innerHTML = '<i class="fas fa-exclamation-triangle" style="color: #ef4444; animation: none;"></i><h3>Failed to Load Video Room</h3><p>Ensure you have a working internet connection and reload the page.</p>';
                }
            }, 100);
        });

        function hangupSession() {
            if (apiInstance) {
                try {
                    apiInstance.executeCommand('hangup');
                } catch(e) {}
            }
            handleHangupRedirect();
        }

        function handleHangupRedirect() {
            clearInterval(timerInterval);
            
            // Mark call as ended in DB
            fetch('doctor/update-call-status.php?call_id=' + callId + '&status=ended')
                .then(() => {
                    redirectUser();
                })
                .catch(() => {
                    redirectUser();
                });
        }

        function redirectUser() {
            if (role === 'doctor') {
                window.location.href = 'doctor/dashboard.php';
            } else {
                window.location.href = 'doctor-profile.php?id=' + doctorId;
            }
        }
    </script>
</body>
</html>
