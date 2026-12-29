<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT cert.*, c.title, c.thumbnail FROM certificates cert JOIN courses c ON cert.course_id = c.id WHERE cert.student_id = ? ORDER BY cert.id DESC");
$stmt->execute([$student_id]);
$certificates = $stmt->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Certificates</h2>
    </div>

    <div class="row g-4">
        <?php foreach($certificates as $cert): ?>
        <div class="col-md-4" data-aos="fade-up">
            <div class="glass-card text-center p-4 h-100 d-flex flex-column justify-content-center">
                <i class="fas fa-award text-warning mb-3" style="font-size: 4rem;"></i>
                <h5><?= htmlspecialchars($cert['title']) ?></h5>
                <p class="text-muted small">Issued: <?= date('d M Y', strtotime($cert['issue_date'])) ?></p>
                <p class="text-muted small">ID: <?= htmlspecialchars($cert['certificate_number']) ?></p>
                <div class="mt-3">
                    <a href="generate_certificate.php?course_id=<?= $cert['course_id'] ?>" target="_blank" class="btn btn-primary-animated w-100"><i class="fas fa-download"></i> Download PDF</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if(empty($certificates)): ?>
            <div class="col-12"><div class="alert alert-info">You haven't earned any certificates yet. Complete a course to earn one!</div></div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
