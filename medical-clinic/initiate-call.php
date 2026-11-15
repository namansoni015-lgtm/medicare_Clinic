<?php
session_start();
$pageTitle = "Direct Video Call - MediCare Clinic";
include 'includes/header.php';
require_once 'includes/sms-helper.php';

// Fetch doctor details
$doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;
if ($doctor_id <= 0 && isset($_GET['call_id'])) {
    // Try to get doctor_id from call if in ringing step
    $call_id = intval($_GET['call_id']);
    $stmt = $pdo->prepare("SELECT doctor_id FROM video_calls WHERE id = ?");
    $stmt->execute([$call_id]);
    $call = $stmt->fetch();
    if ($call) {
        $doctor_id = $call['doctor_id'];
    }
}

if ($doctor_id <= 0) {
    echo "<script>window.location.href = 'doctors.php';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    echo "<div class='container' style='padding: 5rem 0; text-align: center;'><h2>Doctor not found!</h2><a href='doctors.php' class='btn'>Back to Doctors</a></div>";
    include 'includes/footer.php';
    exit;
}

$step = isset($_GET['step']) ? $_GET['step'] : 'input';
$call_id = isset($_GET['call_id']) ? intval($_GET['call_id']) : 0;

// Handle Form Submission to initiate call
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['initiate'])) {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $patient_phone = trim($_POST['patient_phone'] ?? '');
    
    if (!empty($patient_name) && !empty($patient_phone)) {
        // Generate secure random room name
        $room_name = 'MediCare_Room_' . bin2hex(random_bytes(8));
        
        // Insert into database
        $insertStmt = $pdo->prepare("INSERT INTO video_calls (doctor_id, patient_name, patient_phone, room_name, status, created_at, updated_at) VALUES (?, ?, ?, ?, 'ringing', NOW(), NOW())");
        $insertStmt->execute([$doctor_id, $patient_name, $patient_phone, $room_name]);
        $new_call_id = $pdo->lastInsertId();
        
        // Generate mobile doctor link
        $smsLink = APP_BASE_URL . "/doctor/handle-sms-call.php?call_id=" . $new_call_id;
        $smsMessage = "MediCare Alert: Patient " . $patient_name . " is requesting an instant video call. Tap to join immediately: " . $smsLink;
        
        // Trigger SMS (handles simulation automatically)
        $smsResult = SMSHelper::sendSMS($doctor['phone'], $smsMessage);
        
        // Redirect to Ringing Step
        echo "<script>window.location.href = 'initiate-call.php?doctor_id=" . $doctor_id . "&call_id=" . $new_call_id . "&step=ringing';</script>";
        exit;
    } else {
        $error = "Please fill in all fields to start the call.";
    }
}
?>

<style>
.call-container {
    max-width: 600px;
    margin: 6rem auto 3rem auto;
    padding: 2.5rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    text-align: center;
    border: 1px solid rgba(0, 123, 255, 0.05);
}

.call-title {
    font-size: 1.8rem;
    color: #333;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.call-subtitle {
    color: #666;
    font-size: 1rem;
    margin-bottom: 2rem;
}

.doctor-avatar-box {
    position: relative;
    width: 150px;
    height: 150px;
    margin: 0 auto 1.5rem auto;
}

.doctor-avatar-box img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #28a745;
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.2);
}

/* Pulsing waves for ringing animation */
.ringing-wave {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    border-radius: 50%;
    border: 2px solid #28a745;
    opacity: 0;
    animation: ring-pulse 2s infinite;
    pointer-events: none;
}

.ringing-wave:nth-child(2) {
    animation-delay: 0.6s;
}

.ringing-wave:nth-child(3) {
    animation-delay: 1.2s;
}

@keyframes ring-pulse {
    0% {
        transform: scale(0.95);
        opacity: 0.8;
    }
    100% {
        transform: scale(1.4);
        opacity: 0;
    }
}

.call-form-group {
    text-align: left;
    margin-bottom: 1.5rem;
}

.call-form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #495057;
}

.call-form-group input {
    width: 100%;
    padding: 0.85rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 1rem;
    font-family: inherit;
    transition: all 0.3s;
}

.call-form-group input:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.1);
}

.btn-call-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 1rem;
    border: none;
    border-radius: 30px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
}

.btn-start-call {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2);
}

.btn-start-call:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
}

.btn-hangup-call {
    background: linear-gradient(135deg, #dc3545, #bd2130);
    color: white;
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.2);
    margin-top: 1rem;
}

.btn-hangup-call:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
}

/* SMS Simulation box */
.sms-sim-card {
    max-width: 600px;
    margin: 2rem auto;
    background: #1e1e24;
    color: #00ff66;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    font-family: 'Courier New', Courier, monospace;
    text-align: left;
    border-left: 5px solid #28a745;
}

.sms-sim-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding-bottom: 0.5rem;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: #aaa;
    font-family: sans-serif;
}

.sms-sim-body {
    background: #111;
    padding: 1rem;
    border-radius: 6px;
    font-size: 0.95rem;
    line-height: 1.5;
    word-break: break-all;
    margin-bottom: 1rem;
}

.btn-sim-join {
    display: inline-block;
    background: #28a745;
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 20px;
    font-family: sans-serif;
    font-weight: 600;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
    cursor: pointer;
}

.btn-sim-join:hover {
    background: #218838;
    transform: translateY(-1px);
}
</style>

<div class="container">
    <?php if ($step === 'input'): ?>
        <!-- STEP 1: Enter Patient Information -->
        <div class="call-container">
            <div class="doctor-avatar-box">
                <img src="image/<?php echo !empty($doctor['image']) ? htmlspecialchars($doctor['image']) : 'default.png'; ?>" alt="<?= htmlspecialchars($doctor['name']) ?>">
            </div>
            
            <h2 class="call-title">Call <?= htmlspecialchars($doctor['name']) ?></h2>
            <p class="call-subtitle"><?= htmlspecialchars($doctor['specialty']) ?> &bull; Timing: <?= htmlspecialchars($doctor['timing']) ?></p>

            <?php if (!empty($error)): ?>
                <div style="background: #ffebee; color: #c62828; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: left;">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="call-form-group">
                    <label for="patient_name">Your Name</label>
                    <input type="text" id="patient_name" name="patient_name" placeholder="Enter your full name" required>
                </div>
                
                <div class="call-form-group">
                    <label for="patient_phone">Your Contact Number</label>
                    <input type="tel" id="patient_phone" name="patient_phone" placeholder="e.g. +1234567890" required>
                </div>

                <button type="submit" name="initiate" class="btn-call-action btn-start-call">
                    <i class="fas fa-phone-alt"></i> Start Call Request
                </button>
            </form>
        </div>

    <?php elseif ($step === 'ringing' && $call_id > 0): ?>
        <!-- STEP 2: Ringing State -->
        <div class="call-container">
            <div class="doctor-avatar-box">
                <div class="ringing-wave"></div>
                <div class="ringing-wave"></div>
                <div class="ringing-wave"></div>
                <img src="image/<?php echo !empty($doctor['image']) ? htmlspecialchars($doctor['image']) : 'default.png'; ?>" alt="<?= htmlspecialchars($doctor['name']) ?>">
            </div>
            
            <h2 class="call-title" id="call-status-title">Calling <?= htmlspecialchars($doctor['name']) ?>...</h2>
            <p class="call-subtitle" id="call-status-desc">Please wait while the doctor receives the alert.</p>
            
            <div id="ringing-dots" style="margin-bottom: 2rem; color: #28a745; font-size: 2rem; font-weight: bold;">
                <span>&bull;</span><span>&bull;</span><span>&bull;</span>
            </div>

            <button onclick="hangupCall()" class="btn-call-action btn-hangup-call">
                <i class="fas fa-phone-slash"></i> Cancel Call
            </button>
        </div>

        <!-- SMS Simulation overlay (if active) -->
        <?php if (defined('SMS_SIMULATION_MODE') && SMS_SIMULATION_MODE): 
            $simLink = APP_BASE_URL . "/doctor/handle-sms-call.php?call_id=" . $call_id;
        ?>
            <div class="sms-sim-card">
                <div class="sms-sim-header">
                    <span>📡 LOCAL SMS SIMULATION GATEWAY</span>
                    <span>LOG: sms_logs.txt</span>
                </div>
                <p style="margin-bottom: 0.5rem; font-weight: bold; color: #aaa;">Simulated SMS Sent to Doctor (<?= htmlspecialchars($doctor['phone']) ?>):</p>
                <div class="sms-sim-body">
                    MediCare Alert: Patient is requesting an instant video call. Tap to join: <br>
                    <span style="color: #ff9900; font-weight: bold;"><?= htmlspecialchars($simLink) ?></span>
                </div>
                <div style="text-align: right;">
                    <a href="<?= htmlspecialchars($simLink) ?>" target="_blank" class="btn-sim-join">
                        <i class="fas fa-external-link-alt"></i> Answer Call as Doctor (Open in New Tab)
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Script for Ringing Audio and AJAX status checking -->
        <script>
        // Synthesizing ringing tone using Web Audio API (to avoid loading large files)
        let audioCtx = null;
        let ringInterval = null;

        function startRingingSound() {
            try {
                window.AudioContext = window.AudioContext || window.webkitAudioContext;
                audioCtx = new AudioContext();
                
                function playRingCycle() {
                    if (!audioCtx || audioCtx.state === 'suspended') return;
                    
                    // Ringtone pattern: 2 pulses of sound (0.4s on, 0.2s off, 0.4s on), then 2s silence
                    playTone(400, 450, 0.4, 0);
                    playTone(400, 450, 0.4, 0.6);
                }
                
                function playTone(f1, f2, duration, delay) {
                    let osc1 = audioCtx.createOscillator();
                    let osc2 = audioCtx.createOscillator();
                    let gainNode = audioCtx.createGain();
                    
                    osc1.frequency.value = f1;
                    osc2.frequency.value = f2;
                    
                    gainNode.gain.setValueAtTime(0, audioCtx.currentTime + delay);
                    gainNode.gain.linearRampToValueAtTime(0.1, audioCtx.currentTime + delay + 0.05);
                    gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime + delay + duration - 0.05);
                    gainNode.gain.linearRampToValueAtTime(0, audioCtx.currentTime + delay + duration);
                    
                    osc1.connect(gainNode);
                    osc2.connect(gainNode);
                    gainNode.connect(audioCtx.destination);
                    
                    osc1.start(audioCtx.currentTime + delay);
                    osc2.start(audioCtx.currentTime + delay);
                    
                    osc1.stop(audioCtx.currentTime + delay + duration);
                    osc2.stop(audioCtx.currentTime + delay + duration);
                }
                
                // Play first ring cycle
                playRingCycle();
                // Repeat ring cycle every 3.5 seconds
                ringInterval = setInterval(playRingCycle, 3500);
            } catch (e) {
                console.log("Web Audio API not supported or user interaction required:", e);
            }
        }

        // Initialize audio on first user click if needed (browsers block auto-audio)
        document.addEventListener('click', function initAudio() {
            if (!audioCtx) {
                startRingingSound();
                document.removeEventListener('click', initAudio);
            }
        });

        // Auto-start sound if context can be initialized
        setTimeout(startRingingSound, 500);

        // Polling call status
        const callId = <?= $call_id ?>;
        const statusPoll = setInterval(function() {
            fetch('call-status-check.php?call_id=' + callId)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'accepted') {
                        clearInterval(statusPoll);
                        clearInterval(ringInterval);
                        if (audioCtx) audioCtx.close();
                        
                        document.getElementById('call-status-title').innerText = "Call Connected!";
                        document.getElementById('call-status-desc').innerText = "Redirecting to video room...";
                        document.getElementById('ringing-dots').style.color = "#28a745";
                        
                        setTimeout(function() {
                            window.location.href = 'video-room.php?call_id=' + callId + '&role=patient';
                        }, 1000);
                    } else if (data.status === 'rejected') {
                        clearInterval(statusPoll);
                        clearInterval(ringInterval);
                        if (audioCtx) audioCtx.close();
                        
                        document.getElementById('call-status-title').innerText = "Call Declined";
                        document.getElementById('call-status-desc').innerText = "The doctor is currently busy or declined the call.";
                        document.getElementById('ringing-dots').innerHTML = '<i class="fas fa-phone-slash" style="color: #dc3545;"></i>';
                        document.querySelector('.btn-hangup-call').innerText = "Go Back";
                        document.querySelector('.btn-hangup-call').className = "btn-call-action btn-start-call";
                        document.querySelector('.btn-start-call').setAttribute('onclick', "window.location.href='doctor-profile.php?id=<?= $doctor_id ?>'");
                    } else if (data.status === 'ended') {
                        clearInterval(statusPoll);
                        clearInterval(ringInterval);
                        if (audioCtx) audioCtx.close();
                        
                        document.getElementById('call-status-title').innerText = "Call Ended";
                        document.getElementById('call-status-desc').innerText = "The request has timed out or was closed.";
                        document.getElementById('ringing-dots').innerHTML = '<i class="fas fa-clock" style="color: #6c757d;"></i>';
                        document.querySelector('.btn-hangup-call').innerText = "Go Back";
                        document.querySelector('.btn-hangup-call').className = "btn-call-action btn-start-call";
                        document.querySelector('.btn-start-call').setAttribute('onclick', "window.location.href='doctor-profile.php?id=<?= $doctor_id ?>'");
                    }
                })
                .catch(err => console.error("Error checking call status:", err));
        }, 2000);

        function hangupCall() {
            clearInterval(statusPoll);
            clearInterval(ringInterval);
            if (audioCtx) audioCtx.close();
            
            fetch('doctor/update-call-status.php?call_id=' + callId + '&status=ended')
                .then(() => {
                    window.location.href = 'doctor-profile.php?id=<?= $doctor_id ?>';
                })
                .catch(() => {
                    window.location.href = 'doctor-profile.php?id=<?= $doctor_id ?>';
                });
        }
        
        // Ringing animation dots
        let dotCount = 0;
        setInterval(function() {
            const dots = document.getElementById('ringing-dots');
            if (dots && dots.children.length === 3) {
                dotCount = (dotCount + 1) % 4;
                for(let i=0; i<3; i++) {
                    dots.children[i].style.opacity = (i < dotCount) ? "1" : "0.2";
                }
            }
        }, 500);
        </script>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
