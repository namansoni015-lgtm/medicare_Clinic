<?php 
include 'config/database.php'; 
include 'includes/header.php'; 
$pageTitle = 'Book Appointment';

$message = '';
if ($_POST) {
    // 🔹 Check if the same appointment already exists
    $check = $pdo->prepare("SELECT * FROM appointments WHERE patient_name=? AND doctor_id=? AND date=? AND time=?");
    $check->execute([$_POST['patient_name'], $_POST['doctor_id'], $_POST['date'], $_POST['time']]);

    if($check->rowCount() == 0){
        // 🔹 Insert appointment only if no duplicate
        $stmt = $pdo->prepare("INSERT INTO appointments (patient_name, phone, email, doctor_id, date, time) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$_POST['patient_name'], $_POST['phone'], $_POST['email'], $_POST['doctor_id'], $_POST['date'], $_POST['time']])) {
            $message = '<div style="background: #4ecdc4; color: white; padding: 2rem; border-radius: 15px; text-align: center;">✅ Appointment booked successfully!</div>';
        }
    } else {
        // 🔹 Duplicate found
        $message = '<div style="background: #ff6b6b; color: white; padding: 2rem; border-radius: 15px; text-align: center;">⚠️ You already have an appointment at this time!</div>';
    }
}
?>

<section style="margin-top: 80px; padding: 5rem 0;">
    <div class="container">
        <h2 class="section-title" style="text-align: center;">Book Appointment</h2>
        <?= $message ?>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;">
            <form method="POST" style="background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Patient Name *</label>
                        <input type="text" name="patient_name" required style="width: 100%; padding: 1rem; border: 2px solid #e9ecef; border-radius: 10px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Phone *</label>
                        <input type="tel" name="phone" required style="width: 100%; padding: 1rem; border: 2px solid #e9ecef; border-radius: 10px;">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email</label>
                        <input type="email" name="email" style="width: 100%; padding: 1rem; border: 2px solid #e9ecef; border-radius: 10px;">
                    </div>
                    <div>
                        <?php
                        $selected_doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;
                        $doctors = $pdo->query("SELECT id, name FROM doctors")->fetchAll();
                        ?>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Doctor</label>
                        <select name="doctor_id" style="width: 100%; padding: 1rem; border: 2px solid #e9ecef; border-radius: 10px;">
                            <option value="">Select Doctor</option>
                            <?php foreach($doctors as $doc): ?>
                            <option value="<?= $doc['id'] ?>" <?= ($doc['id'] == $selected_doctor_id) ? 'selected' : '' ?>><?= $doc['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Date *</label>
                        <input type="date" name="date" required style="width: 100%; padding: 1rem; border: 2px solid #e9ecef; border-radius: 10px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Time *</label>
                        <input type="time" name="time" required style="width: 100%; padding: 1rem; border: 2px solid #e9ecef; border-radius: 10px;">
                    </div>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; padding: 1.2rem; font-size: 1.2rem;">Book Appointment</button>
            </form>
            
            <div style="background: #f8f9fa; padding: 3rem; border-radius: 20px;">
                <h3 style="color: #333; margin-bottom: 1rem;">📋 Recent Appointments</h3>
                <?php
                // 🔹 Fetch recent appointments (latest 5)
                $stmt = $pdo->query("SELECT a.*, d.name as doctor_name FROM appointments a LEFT JOIN doctors d ON a.doctor_id=d.id ORDER BY a.created_at DESC LIMIT 5");
                while($appt = $stmt->fetch()):
                ?>
                <div style="display: flex; justify-content: space-between; padding: 1rem; background: white; margin-bottom: 1rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    <div>
                        <strong><?= htmlspecialchars($appt['patient_name']) ?></strong><br>
                        <small><?= date('M j, Y', strtotime($appt['date'])) ?> - <?= date('g:i A', strtotime($appt['time'])) ?></small>
                    </div>
                    <div style="text-align: right;">
                        <?= $appt['doctor_name'] ? $appt['doctor_name'] : 'Any Doctor' ?><br>
                        <span style="color: <?= $appt['status']=='Confirmed' ? '#4ecdc4' : ($appt['status']=='Completed' ? '#28a745' : '#ff6b6b') ?>; font-weight: 600;"><?= $appt['status'] ?></span>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>