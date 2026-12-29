<?php
/**
 * Mandatory Course Review Page
 * 
 * Students must submit this review after passing all quizzes
 * before the course can be marked as completed and a certificate issued.
 * This data feeds into the Learning Effectiveness Analytics module.
 */
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// Verify enrollment and get course + faculty info
$stmt = $conn->prepare("
    SELECT e.id as enrollment_id, e.status, c.title as course_title, c.id as course_id, 
           c.faculty_id, u.name as faculty_name 
    FROM enrollments e 
    JOIN courses c ON e.course_id = c.id 
    JOIN users u ON c.faculty_id = u.id
    WHERE e.student_id = ? AND e.course_id = ?
");
$stmt->execute([$student_id, $course_id]);
$enrollment = $stmt->fetch();

if (!$enrollment) {
    echo "<script>alert('Invalid course.'); window.location.href='dashboard.php';</script>";
    exit;
}

$faculty_id = $enrollment['faculty_id'];

// Check if review already submitted
$stmt = $conn->prepare("SELECT review_id FROM course_reviews WHERE student_id = ? AND course_id = ?");
$stmt->execute([$student_id, $course_id]);
if ($stmt->fetch()) {
    header("Location: course_details.php?id=$course_id&reviewed=1");
    exit;
}

// Verify all quizzes are passed
$tq = $conn->prepare("SELECT COUNT(*) FROM quizzes q JOIN videos v ON q.video_id = v.id WHERE v.course_id = ?");
$tq->execute([$course_id]);
$total = $tq->fetchColumn();

$pq = $conn->prepare("SELECT COUNT(DISTINCT qr.quiz_id) FROM quiz_results qr JOIN quizzes q ON qr.quiz_id = q.id JOIN videos v ON q.video_id = v.id WHERE v.course_id = ? AND qr.student_id = ? AND qr.is_passed = 1");
$pq->execute([$course_id, $student_id]);
$passed = $pq->fetchColumn();

if ($passed < $total || $total == 0) {
    echo "<script>alert('You must pass all quizzes before reviewing.'); window.location.href='course_details.php?id=$course_id';</script>";
    exit;
}

// Handle Form Submission
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $rating         = (int)($_POST['rating'] ?? 0);
    $experience     = $_POST['experience'] ?? '';
    $liked_most     = trim($_POST['liked_most'] ?? '');
    $difficulty     = trim($_POST['learning_difficulty'] ?? '');
    $areas          = $_POST['improvement_areas'] ?? [];
    $recommendation = $_POST['recommendation'] ?? '';
    $additional     = trim($_POST['additional_feedback'] ?? '');

    $valid_experiences = ['Excellent', 'Very Good', 'Good', 'Average', 'Poor'];
    $valid_recommendations = ['Yes', 'Maybe', 'No'];

    // Server-side validation
    if ($rating < 1 || $rating > 5) {
        $error = 'Please select a rating (1-5 stars).';
    } elseif (!in_array($experience, $valid_experiences)) {
        $error = 'Please select your learning experience.';
    } elseif (empty($liked_most)) {
        $error = 'Please tell us what helped you learn the most.';
    } elseif (empty($difficulty)) {
        $error = 'Please tell us what made learning difficult.';
    } elseif (empty($areas)) {
        $error = 'Please select at least one area for improvement.';
    } elseif (!in_array($recommendation, $valid_recommendations)) {
        $error = 'Please select whether you would recommend this course.';
    } else {
        $valid_areas = [
            'Course Content', 'Teaching Method', 'Examples', 'Projects', 'Assignments',
            'Quiz Difficulty', 'Video Quality', 'Audio Quality', 'Course Duration', 'Notes',
            'Website Interface', 'Technical Problems', 'Need More Practical Sessions',
            'Need More Real-world Examples', 'Other'
        ];
        $areas = array_values(array_intersect($areas, $valid_areas));

        if (empty($areas)) {
            $error = 'Please select at least one valid improvement area.';
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO course_reviews (course_id, student_id, faculty_id, rating, experience, liked_most, learning_difficulty, improvement_areas, recommendation, additional_feedback) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $course_id, $student_id, $faculty_id, $rating, $experience,
                    $liked_most, $difficulty, json_encode($areas), $recommendation, $additional
                ]);
                $review_id = (int)$conn->lastInsertId();

                // Mark course as completed
                $enr_upd = $conn->prepare("UPDATE enrollments SET status = 'completed', completed_at = NOW() WHERE student_id = ? AND course_id = ? AND status = 'enrolled'");
                $enr_upd->execute([$student_id, $course_id]);

                // Send email notifications to faculty if enabled in their settings
                require_once __DIR__ . '/../config/notifications.php';
                if ($enr_upd->rowCount() > 0) {
                    notifyFacultyCourseCompleted($conn, $student_id, $course_id);
                }
                notifyFacultyReviewPosted($conn, $review_id);

                $success = true;
            } catch (PDOException $e) {
                $error = ($e->getCode() == 23000) ? 'You have already submitted a review for this course.' : 'An error occurred. Please try again.';
            }
        }
    }
}

// Improvement area options
$area_options = [
    ['label' => 'Course Content',              'icon' => 'fa-book'],
    ['label' => 'Teaching Method',             'icon' => 'fa-chalkboard-teacher'],
    ['label' => 'Examples',                    'icon' => 'fa-lightbulb'],
    ['label' => 'Projects',                    'icon' => 'fa-project-diagram'],
    ['label' => 'Assignments',                 'icon' => 'fa-tasks'],
    ['label' => 'Quiz Difficulty',             'icon' => 'fa-question-circle'],
    ['label' => 'Video Quality',               'icon' => 'fa-video'],
    ['label' => 'Audio Quality',               'icon' => 'fa-volume-up'],
    ['label' => 'Course Duration',             'icon' => 'fa-clock'],
    ['label' => 'Notes',                       'icon' => 'fa-sticky-note'],
    ['label' => 'Website Interface',           'icon' => 'fa-desktop'],
    ['label' => 'Technical Problems',          'icon' => 'fa-bug'],
    ['label' => 'Need More Practical Sessions','icon' => 'fa-laptop-code'],
    ['label' => 'Need More Real-world Examples','icon' => 'fa-globe'],
    ['label' => 'Other',                       'icon' => 'fa-ellipsis-h'],
];
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">

<?php if ($success): ?>
    <!-- ── Success State ── -->
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center py-5" data-aos="zoom-in">
            <div class="card border-0 shadow-sm p-5" style="border-radius: 20px;">
                <div class="mb-4">
                    <div style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#10b981,#34d399);margin:0 auto;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-check fa-3x text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-2">Review Submitted!</h2>
                <p class="text-secondary mb-4">Thank you for your valuable feedback. Your course is now marked as <strong>completed</strong>.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="course_details.php?id=<?= $course_id ?>" class="btn btn-primary px-4 py-2"><i class="fas fa-book me-2"></i>View Course</a>
                    <a href="generate_certificate.php?course_id=<?= $course_id ?>" class="btn btn-warning px-4 py-2"><i class="fas fa-certificate me-2"></i>Download Certificate</a>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- ── Review Form ── -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1"><i class="fas fa-clipboard-check me-2" style="color:#6D5EF6;"></i>Course Review</h3>
            <p class="text-secondary mb-0">Share your learning experience for <strong><?= htmlspecialchars($enrollment['course_title']) ?></strong> by <?= htmlspecialchars($enrollment['faculty_name']) ?></p>
        </div>
        <span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="fas fa-exclamation-triangle me-1"></i> Required to Complete</span>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger rounded-3 border-0 bg-danger bg-opacity-10 text-danger">
            <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" id="reviewForm" class="row g-4">
        <input type="hidden" name="submit_review" value="1">

        <!-- ── SECTION 1: Star Rating ── -->
        <div class="col-lg-6" data-aos="fade-up">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1"><i class="fas fa-star text-warning me-2"></i>Overall Course Rating <span class="text-danger">*</span></h5>
                    <p class="text-secondary small mb-3">How would you rate this course overall?</p>
                    <div class="text-center py-3">
                        <div class="d-inline-flex gap-2" id="starRating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="far fa-star star-icon" data-value="<?= $i ?>" style="font-size:2.5rem;cursor:pointer;color:#D1D5DB;transition:all 0.2s;"></i>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" value="0">
                        <p class="mt-2 mb-0 text-secondary small" id="ratingLabel">Click to rate</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── SECTION 2: Learning Experience ── -->
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card border-0 shadow-sm h-100" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1"><i class="fas fa-graduation-cap me-2" style="color:#6D5EF6;"></i>Overall Learning Experience <span class="text-danger">*</span></h5>
                    <p class="text-secondary small mb-3">How was your learning journey?</p>
                    <select name="experience" class="form-select form-select-lg" required style="border-radius:12px;border-color:#E5E7EB;">
                        <option value="" disabled selected>Select experience...</option>
                        <option value="Excellent">🌟 Excellent</option>
                        <option value="Very Good">😊 Very Good</option>
                        <option value="Good">🙂 Good</option>
                        <option value="Average">😐 Average</option>
                        <option value="Poor">😞 Poor</option>
                    </select>
                    
                    <h5 class="fw-bold mb-1 mt-4"><i class="fas fa-thumbs-up me-2 text-success"></i>Recommend this course? <span class="text-danger">*</span></h5>
                    <div class="d-flex gap-2 mt-2">
                        <?php foreach (['Yes' => 'success', 'Maybe' => 'warning', 'No' => 'danger'] as $val => $color): ?>
                            <label class="flex-fill">
                                <input type="radio" name="recommendation" value="<?= $val ?>" class="btn-check" required>
                                <span class="btn btn-outline-<?= $color ?> w-100 py-2"><?= $val ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── SECTION 3: What helped you learn the most? ── -->
        <div class="col-12" data-aos="fade-up">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1"><i class="fas fa-heart text-danger me-2"></i>What helped you learn the most? <span class="text-danger">*</span></h5>
                    <p class="text-secondary small mb-3">Share the aspects that made learning effective for you</p>
                    <div class="d-flex flex-wrap gap-2 mb-3" id="likeChips">
                        <?php foreach (['Teaching Style','Examples','Projects','Assignments','Videos','Notes','Interaction','Clear Explanation'] as $opt): ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary like-chip" style="border-radius:20px;" data-text="<?= $opt ?>"><?= $opt ?></button>
                        <?php endforeach; ?>
                    </div>
                    <textarea name="liked_most" class="form-control" rows="4" required placeholder="Describe what helped you learn effectively..." style="border-radius:12px;border-color:#E5E7EB;" id="likedMostField"></textarea>
                </div>
            </div>
        </div>

        <!-- ── SECTION 4: What made learning difficult? ── -->
        <div class="col-12" data-aos="fade-up">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1"><i class="fas fa-exclamation-circle text-warning me-2"></i>What made learning difficult? <span class="text-danger">*</span></h5>
                    <p class="text-secondary small mb-3">Help us understand the challenges you faced</p>
                    <textarea name="learning_difficulty" class="form-control" rows="4" required placeholder="Describe any difficulties or challenges you encountered during learning..." style="border-radius:12px;border-color:#E5E7EB;"></textarea>
                </div>
            </div>
        </div>

        <!-- ── SECTION 5: Areas for improvement ── -->
        <div class="col-12" data-aos="fade-up">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1"><i class="fas fa-tools me-2" style="color:#6D5EF6;"></i>Which areas should be improved? <span class="text-danger">*</span></h5>
                    <p class="text-secondary small mb-3">Select all that apply</p>
                    <div class="row g-2">
                        <?php foreach ($area_options as $area): ?>
                            <div class="col-lg-3 col-md-4 col-6">
                                <label class="area-label d-flex align-items-center p-3 rounded-3 border" style="cursor:pointer;transition:all 0.2s;border-color:#E5E7EB !important;">
                                    <input type="checkbox" name="improvement_areas[]" value="<?= htmlspecialchars($area['label']) ?>" class="form-check-input me-2 mt-0 area-check">
                                    <span class="small"><i class="fas <?= $area['icon'] ?> me-1 text-secondary"></i><?= htmlspecialchars($area['label']) ?></span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div id="areaError" class="text-danger small mt-2 d-none"><i class="fas fa-exclamation-circle me-1"></i>Please select at least one area.</div>
                </div>
            </div>
        </div>

        <!-- ── SECTION 6: Additional Suggestions ── -->
        <div class="col-12" data-aos="fade-up">
            <div class="card border-0 shadow-sm" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1"><i class="fas fa-comment-dots me-2" style="color:#6D5EF6;"></i>Additional Suggestions</h5>
                    <p class="text-secondary small mb-3">Any other thoughts or recommendations? (Optional)</p>
                    <textarea name="additional_feedback" class="form-control" rows="3" placeholder="Share any additional suggestions..." style="border-radius:12px;border-color:#E5E7EB;"></textarea>
                </div>
            </div>
        </div>

        <!-- ── Submit Button ── -->
        <div class="col-12" data-aos="fade-up">
            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-5" id="submitBtn" style="border-radius:14px;">
                <i class="fas fa-paper-plane me-2"></i>Submit Review & Complete Course
            </button>
            <p class="text-center text-secondary small mt-2">
                <i class="fas fa-lock me-1"></i>Your review is mandatory to complete this course and receive your certificate.
            </p>
        </div>
    </form>
<?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
.star-icon:hover, .star-icon.hovered { color: #FBBF24 !important; transform: scale(1.15); }
.star-icon.selected { color: #FBBF24 !important; }
.like-chip.active { background: #6D5EF6 !important; border-color: #6D5EF6 !important; color: #fff !important; }
.area-label:hover { border-color: #6D5EF6 !important; background: #F8F7FF; }
.area-label:has(:checked) { border-color: #6D5EF6 !important; background: #F0EDFF; }
.area-check:checked { background-color: #6D5EF6; border-color: #6D5EF6; }
.btn-check:checked + .btn-outline-success { background: #10b981; color: #fff; border-color: #10b981; }
.btn-check:checked + .btn-outline-warning { background: #f59e0b; color: #fff; border-color: #f59e0b; }
.btn-check:checked + .btn-outline-danger { background: #ef4444; color: #fff; border-color: #ef4444; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ── Star Rating ──
    const stars = document.querySelectorAll('.star-icon');
    const ratingInput = document.getElementById('ratingInput');
    const ratingLabel = document.getElementById('ratingLabel');
    const labels = ['', 'Poor', 'Below Average', 'Average', 'Good', 'Excellent'];

    stars.forEach(star => {
        star.addEventListener('mouseenter', function() {
            const val = parseInt(this.dataset.value);
            stars.forEach(s => { const sv = parseInt(s.dataset.value); s.classList.toggle('hovered', sv <= val); s.className = s.className.replace(/\bfa[rs]\b/, sv <= val ? 'fas' : (s.classList.contains('selected') ? 'fas' : 'far')); });
        });
        star.addEventListener('click', function() {
            const val = parseInt(this.dataset.value);
            ratingInput.value = val;
            stars.forEach(s => { const sv = parseInt(s.dataset.value); s.classList.remove('hovered'); s.classList.toggle('selected', sv <= val); s.className = s.className.replace(/\bfa[rs]\b/, sv <= val ? 'fas' : 'far'); });
            ratingLabel.textContent = labels[val] + ' (' + val + '/5)';
            ratingLabel.style.color = '#6D5EF6';
        });
    });
    document.querySelector('#starRating').addEventListener('mouseleave', function() {
        const cur = parseInt(ratingInput.value);
        stars.forEach(s => { const sv = parseInt(s.dataset.value); s.classList.remove('hovered'); s.className = s.className.replace(/\bfa[rs]\b/, sv <= cur ? 'fas' : 'far'); });
    });

    // ── Like Chips ──
    document.querySelectorAll('.like-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            this.classList.toggle('active');
            const field = document.getElementById('likedMostField');
            const activeChips = [...document.querySelectorAll('.like-chip.active')].map(c => c.dataset.text);
            const manual = field.value.split('\n').filter(l => !['Teaching Style','Examples','Projects','Assignments','Videos','Notes','Interaction','Clear Explanation'].includes(l.trim())).join('\n').trim();
            field.value = (activeChips.join(', ') + (manual ? '\n' + manual : '')).trim();
        });
    });

    // ── Form Validation ──
    document.getElementById('reviewForm').addEventListener('submit', function(e) {
        let valid = true;
        if (parseInt(ratingInput.value) < 1) { ratingLabel.textContent = '⚠ Please select a rating!'; ratingLabel.style.color = '#EF4444'; valid = false; }
        const areaErr = document.getElementById('areaError');
        if (document.querySelectorAll('.area-check:checked').length === 0) { areaErr.classList.remove('d-none'); valid = false; } else { areaErr.classList.add('d-none'); }
        if (!valid) { e.preventDefault(); window.scrollTo({top:0, behavior:'smooth'}); }
    });

    // ── Warn before leaving ──
    let dirty = false;
    document.getElementById('reviewForm').addEventListener('input', () => dirty = true);
    document.getElementById('reviewForm').addEventListener('change', () => dirty = true);
    window.addEventListener('beforeunload', function(e) { if (dirty) { e.preventDefault(); e.returnValue = 'You haven\'t submitted your review yet. Your course will not be marked as complete.'; } });
    document.getElementById('reviewForm').addEventListener('submit', () => dirty = false);
});
</script>
