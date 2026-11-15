<?php
include 'config/database.php';

// Secure ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch doctor info
$stmt = $pdo->prepare("SELECT * FROM doctors WHERE id=?");
$stmt->execute([$id]);
$doctor = $stmt->fetch();

// Handle review form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $rating = $_POST['rating'] ?? '';
    $comment = $_POST['comment'] ?? '';

    if ($name && $rating && $comment && $rating >= 1 && $rating <= 5) {
        $stmt = $pdo->prepare("INSERT INTO reviews (doctor_id, name, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$id, $name, $rating, $comment]);

        header("Location: doctor-profile.php?id=" . $id);
        exit;
    } else {
        $error = "Please fill all fields correctly.";
    }
}

// Fetch reviews
$reviewStmt = $pdo->prepare("SELECT * FROM reviews WHERE doctor_id=? ORDER BY created_at DESC");
$reviewStmt->execute([$id]);
$reviews = $reviewStmt->fetchAll();

$pageTitle = htmlspecialchars($doctor['name'] ?? 'Doctor Profile') . " - MediCare Clinic";
include 'includes/header.php';
?>

<style>
.profile-section {
    padding: 5rem 0;
    background: #f5f9ff;
    margin-top: 50px;
}

.profile-card-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 3rem;
    align-items: start;
}

.doctor-info-card {
    background: white;
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
    text-align: center;
    border: 1px solid rgba(0, 123, 255, 0.05);
}

.doctor-info-card img {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    object-fit: cover;
    border: 6px solid #007bff;
    margin-bottom: 1.5rem;
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.15);
}

.doctor-info-card h2 {
    color: #333;
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.doctor-info-card .doc-specialty {
    color: #ff4d4d;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.doctor-details-list {
    text-align: left;
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
}

.doctor-details-list p {
    margin-bottom: 0.8rem;
    color: #555;
    font-size: 1rem;
    display: flex;
    justify-content: space-between;
    border-bottom: 1px dashed #e9ecef;
    padding-bottom: 0.5rem;
}

.doctor-details-list p:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.doctor-details-list strong {
    color: #333;
}

.btn-book-doc {
    display: block;
    width: 100%;
    background: linear-gradient(135deg, #007bff, #00c6ff);
    color: white;
    padding: 1rem;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.2);
}

.btn-book-doc:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
}

.reviews-container {
    background: white;
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(0, 123, 255, 0.05);
}

.reviews-container h3 {
    font-size: 1.6rem;
    color: #333;
    margin-bottom: 1.5rem;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 0.5rem;
}

.review-card {
    padding: 1.5rem;
    border-bottom: 1px solid #f0f0f0;
}

.review-card:last-child {
    border-bottom: none;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.review-author {
    font-weight: 600;
    color: #333;
    font-size: 1.1rem;
}

.review-stars {
    color: #ffcc00;
}

.review-comment {
    color: #666;
    line-height: 1.6;
}

.review-date {
    font-size: 0.85rem;
    color: #999;
    margin-top: 0.5rem;
}

.review-form-box {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2.5rem;
}

.review-form-box h4 {
    font-size: 1.3rem;
    color: #333;
    margin-bottom: 1.2rem;
}

.review-form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1rem;
}

.review-form-box input,
.review-form-box select,
.review-form-box textarea {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-family: inherit;
    font-size: 0.95rem;
    transition: all 0.3s;
    background: white;
}

.review-form-box input:focus,
.review-form-box select:focus,
.review-form-box textarea:focus {
    border-color: #007bff;
    outline: none;
}

.btn-submit-review {
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
    color: white;
    padding: 0.8rem 2rem;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-submit-review:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 75, 43, 0.3);
}

.btn-video-call {
    display: block;
    width: 100%;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    padding: 1rem;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2);
    margin-top: 1rem;
    position: relative;
    overflow: hidden;
}

.btn-video-call:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
}

.btn-video-call::after {
    content: '';
    position: absolute;
    top: -2px; left: -2px; right: -2px; bottom: -2px;
    border-radius: 30px;
    border: 2px solid #20c997;
    animation: pulse-green 1.5s infinite;
    opacity: 0;
    pointer-events: none;
}

@keyframes pulse-green {
    0% {
        transform: scale(1);
        opacity: 0.8;
    }
    100% {
        transform: scale(1.08);
        opacity: 0;
    }
}

@media (max-width: 768px) {
    .profile-card-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<section class="profile-section">
    <div class="container">
        <div class="profile-card-grid">
            
            <!-- Left Panel: Doctor Info -->
            <div class="doctor-info-card">
                <img src="image/<?php echo !empty($doctor['image']) ? htmlspecialchars($doctor['image']) : 'default.png'; ?>" alt="<?= htmlspecialchars($doctor['name']) ?>">
                <h2><?= htmlspecialchars($doctor['name']) ?></h2>
                <div class="doc-specialty"><?= htmlspecialchars($doctor['specialty']) ?></div>
                
                <div class="doctor-details-list">
                    <p><strong>Experience:</strong> <span><?= htmlspecialchars($doctor['experience']) ?> Years</span></p>
                    <p><strong>Consultation Fee:</strong> <span>$<?= htmlspecialchars($doctor['fees']) ?></span></p>
                    <p><strong>Timing:</strong> <span><?= htmlspecialchars($doctor['timing']) ?></span></p>
                    <p><strong>Phone:</strong> <span><?= htmlspecialchars($doctor['phone']) ?></span></p>
                </div>
                
                <a href="appointments.php?doctor_id=<?= $doctor['id'] ?>" class="btn-book-doc">
                    <i class="fas fa-calendar-alt"></i> Book Appointment
                </a>
                
                <a href="initiate-call.php?doctor_id=<?= $doctor['id'] ?>" class="btn-video-call">
                    <i class="fas fa-video"></i> Direct Video Call
                </a>
            </div>

            <!-- Right Panel: Reviews & Leave Review -->
            <div class="reviews-container">
                
                <!-- Review Form -->
                <div class="review-form-box">
                    <h4><i class="fas fa-edit"></i> Leave a Patient Review</h4>
                    <?php if (!empty($error)): ?>
                        <div style="background: #ffebee; color: #c62828; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="review-form-grid">
                            <div>
                                <input type="text" name="name" placeholder="Your Full Name" required>
                            </div>
                            <div>
                                <select name="rating" required>
                                    <option value="">Rating (1-5)</option>
                                    <option value="5">5 Stars (Excellent)</option>
                                    <option value="4">4 Stars (Good)</option>
                                    <option value="3">3 Stars (Average)</option>
                                    <option value="2">2 Stars (Poor)</option>
                                    <option value="1">1 Star (Very Poor)</option>
                                </select>
                            </div>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <textarea name="comment" placeholder="Write your treatment experience here..." rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn-submit-review">Submit Review</button>
                    </form>
                </div>

                <!-- Reviews List -->
                <h3><i class="fas fa-comments"></i> Patient Reviews</h3>
                <?php if ($reviews): ?>
                    <?php foreach ($reviews as $rev): ?>
                        <div class="review-card">
                            <div class="review-header">
                                <span class="review-author"><?= htmlspecialchars($rev['name']) ?></span>
                                <span class="review-stars">
                                    <?php 
                                    $stars = intval($rev['rating']);
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $stars) {
                                            echo '<i class="fas fa-star"></i>';
                                        } else {
                                            echo '<i class="far fa-star"></i>';
                                        }
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="review-comment">
                                <?= nl2br(htmlspecialchars($rev['comment'])) ?>
                            </div>
                            <div class="review-date">
                                <i class="far fa-clock"></i> <?= date('M j, Y, g:i A', strtotime($rev['created_at'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #888; text-align: center; padding: 2rem 0;">No reviews yet for <?= htmlspecialchars($doctor['name']) ?>. Be the first to review!</p>
                <?php endif; ?>

            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>