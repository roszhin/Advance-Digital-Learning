<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];
$quiz_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get Quiz and Video Details
$stmt = $conn->prepare("
    SELECT q.*, v.id as video_id, v.title as video_title, v.course_id 
    FROM quizzes q JOIN videos v ON q.video_id = v.id 
    WHERE q.id = ?
");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) redirect('dashboard.php');

// Verify video is completed
$check_vp = $conn->prepare("SELECT is_completed FROM video_progress vp JOIN enrollments e ON vp.enrollment_id = e.id WHERE e.student_id = ? AND vp.video_id = ?");
$check_vp->execute([$student_id, $quiz['video_id']]);
$vp = $check_vp->fetch();
if (!$vp || !$vp['is_completed']) {
    echo "<script>alert('You must complete the video first.'); window.location.href='course_details.php?id={$quiz['course_id']}';</script>";
    exit();
}

// Get Questions
$stmt = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY RAND()");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();

if (empty($questions)) {
    echo "<script>alert('No questions available for this quiz yet.'); window.location.href='course_details.php?id={$quiz['course_id']}';</script>";
    exit();
}

// Process Submission
$quiz_feedback = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_quiz'])) {
    $correct_answers = 0;
    $total_questions = count($questions);
    
    $time_taken = isset($_POST['time_taken']) ? (int)$_POST['time_taken'] : 0;
    $skipped_questions = 0;
    
    foreach ($questions as $q) {
        $q_id = $q['id'];
        if (!isset($_POST["q_$q_id"])) {
            $skipped_questions++;
        } else {
            $selected = $_POST["q_$q_id"];
            if ($selected === $q['correct_option']) {
                $correct_answers++;
            }
        }
    }
    
    $wrong_answers = $total_questions - $correct_answers - $skipped_questions;
    $percentage = ($correct_answers / $total_questions) * 100;
    $is_passed = ($percentage >= 60) ? 1 : 0;
    
    $stmt = $conn->prepare("INSERT INTO quiz_results (student_id, quiz_id, total_questions, correct_answers, wrong_answers, score_percentage, is_passed) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$student_id, $quiz_id, $total_questions, $correct_answers, $wrong_answers, $percentage, $is_passed]);
    
    // Behavioural Analytics: track quiz details
    // Find attempt number
    $att = $conn->prepare("SELECT COUNT(*) FROM student_quiz_analytics WHERE student_id = ? AND quiz_id = ?");
    $att->execute([$student_id, $quiz_id]);
    $attempt_number = $att->fetchColumn() + 1;
    
    $trk = $conn->prepare("INSERT INTO student_quiz_analytics (student_id, quiz_id, course_id, attempt_number, score_percentage, time_taken_seconds, questions_correct, questions_wrong, questions_skipped, is_passed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $trk->execute([$student_id, $quiz_id, $quiz['course_id'], $attempt_number, $percentage, $time_taken, $correct_answers, $wrong_answers, $skipped_questions, $is_passed]);
    
    // Check if all course quizzes are now passed (for redirect logic)
    $all_quizzes_passed = false;
    if ($is_passed) {
        $cid = $quiz['course_id'];
        
        // Count total quizzes in course
        $tq = $conn->prepare("SELECT COUNT(*) FROM quizzes q JOIN videos v ON q.video_id = v.id WHERE v.course_id = ?");
        $tq->execute([$cid]);
        $total_course_quizzes = $tq->fetchColumn();
        
        // Count passed quizzes by this student
        $pq = $conn->prepare("SELECT COUNT(DISTINCT qr.quiz_id) FROM quiz_results qr JOIN quizzes q ON qr.quiz_id = q.id JOIN videos v ON q.video_id = v.id WHERE v.course_id = ? AND qr.student_id = ? AND qr.is_passed = 1");
        $pq->execute([$cid, $student_id]);
        $passed_course_quizzes = $pq->fetchColumn();
        
        // Check if all videos are completed too
        $tv = $conn->prepare("SELECT COUNT(*) FROM videos WHERE course_id = ?");
        $tv->execute([$cid]);
        $total_videos = $tv->fetchColumn();
        
        $cv = $conn->prepare("SELECT COUNT(*) FROM video_progress vp JOIN enrollments e ON vp.enrollment_id = e.id WHERE e.student_id = ? AND e.course_id = ? AND vp.is_completed = 1");
        $cv->execute([$student_id, $cid]);
        $completed_videos = $cv->fetchColumn();
        
        // Check if review already exists
        $rv = $conn->prepare("SELECT review_id FROM course_reviews WHERE student_id = ? AND course_id = ?");
        $rv->execute([$student_id, $cid]);
        $has_review = $rv->fetch();
        
        if ($passed_course_quizzes >= $total_course_quizzes && $completed_videos >= $total_videos && !$has_review) {
            $all_quizzes_passed = true;
        }
    }
    
    $quiz_feedback = [
        'percentage' => round($percentage, 2),
        'is_passed' => $is_passed,
        'course_id' => $quiz['course_id'],
        'all_quizzes_passed' => $all_quizzes_passed
    ];
}
?>

<div class="container py-5">
    <div class="glass-card p-5 max-w-800 mx-auto" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-warning"><i class="fas fa-question-circle"></i> Quiz: <?= htmlspecialchars($quiz['video_title']) ?></h2>
            <div class="text-end">
                <span class="badge bg-danger fs-5" id="timer">--:--</span>
            </div>
        </div>
        
        <div class="alert alert-info">
            <strong>Rules:</strong> You must score at least 60% to pass and unlock the next video. The quiz will auto-submit when the timer ends.
        </div>

        <form method="POST" action="" id="quizForm">
            <input type="hidden" name="submit_quiz" value="1">
            <input type="hidden" name="time_taken" id="timeTakenInput" value="0">
            
            <?php foreach($questions as $index => $q): 
                // Randomize options
                $options = [
                    'A' => $q['option_a'],
                    'B' => $q['option_b'],
                    'C' => $q['option_c'],
                    'D' => $q['option_d']
                ];
                $keys = array_keys($options);
                shuffle($keys);
            ?>
                <div class="card bg-transparent border-secondary mb-4">
                    <div class="card-header border-secondary fw-bold" style="color: var(--text-color);">
                        <?= $index + 1 ?>. <?= nl2br(htmlspecialchars($q['question_text'])) ?>
                    </div>
                    <div class="card-body">
                        <?php foreach($keys as $key): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="q_<?= $q['id'] ?>" id="q_<?= $q['id'] ?>_<?= $key ?>" value="<?= $key ?>">
                                <label class="form-check-label" style="cursor: pointer; color: var(--text-color);" for="q_<?= $q['id'] ?>_<?= $key ?>">
                                    <?= htmlspecialchars($options[$key]) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <button type="button" class="btn btn-primary-animated w-100 py-3 fs-5 mt-3" onclick="confirmSubmit()">Submit Quiz</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
let timeLeft = <?= count($questions) * 60 ?>;

$(document).ready(function() {
    <?php if ($quiz_feedback): ?>
        <?php if ($quiz_feedback['is_passed']): ?>
            <?php if ($quiz_feedback['all_quizzes_passed']): ?>
            Swal.fire({
                title: '🎉 All Quizzes Passed!',
                html: 'You scored <strong><?= $quiz_feedback['percentage'] ?>%</strong>!<br><br>Please submit a quick course review to complete the course and receive your certificate.',
                icon: 'success',
                confirmButtonText: 'Write Review',
                confirmButtonColor: '#6D5EF6',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'course_review.php?course_id=<?= $quiz_feedback['course_id'] ?>';
                }
            });
            <?php else: ?>
            Swal.fire({
                title: 'Congratulations!',
                text: 'You passed the quiz with <?= $quiz_feedback['percentage'] ?>%!',
                icon: 'success',
                confirmButtonText: 'Continue Course',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'course_details.php?id=<?= $quiz_feedback['course_id'] ?>';
                }
            });
            <?php endif; ?>
        <?php else: ?>
            Swal.fire({
                title: 'Keep Trying!',
                text: 'You scored <?= $quiz_feedback['percentage'] ?>%. You need at least 60% to pass.',
                icon: 'error',
                confirmButtonText: 'Try Again',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'take_quiz.php?id=<?= $quiz_id ?>';
                }
            });
        <?php endif; ?>
    <?php endif; ?>

    // Module Progress Tracking
    $.post('/Advanced-Digital-Learning/api/track_module.php', {
        course_id: <?= $quiz['course_id'] ?>,
        module_type: 'quiz',
        module_id: <?= $quiz_id ?>,
        action: 'start'
    });
    
    setInterval(function() {
        $.post('/Advanced-Digital-Learning/api/track_module.php', {
            course_id: <?= $quiz['course_id'] ?>,
            module_type: 'quiz',
            module_id: <?= $quiz_id ?>,
            action: 'ping'
        });
    }, 10000);
    
    // 1 minute per question timer
    let timerId = setInterval(updateTimer, 1000);
    
    function updateTimer() {
        if (timeLeft <= 0) {
            clearInterval(timerId);
            Swal.fire({
                title: 'Time is up!',
                text: 'Submitting your quiz...',
                icon: 'warning',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                let totalTime = <?= count($questions) * 60 ?>;
                document.getElementById('timeTakenInput').value = totalTime - timeLeft;
                document.getElementById('quizForm').submit();
            });
        } else {
            let m = Math.floor(timeLeft / 60);
            let s = timeLeft % 60;
            document.getElementById('timer').innerText = (m < 10 ? "0"+m : m) + ":" + (s < 10 ? "0"+s : s);
            timeLeft--;
        }
    }
});

function confirmSubmit() {
    Swal.fire({
        title: 'Submit Quiz?',
        text: "Are you sure you want to submit your answers?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: 'var(--primary-color)',
        cancelButtonColor: 'var(--danger-color)',
        confirmButtonText: 'Yes, submit it!'
    }).then((result) => {
        if (result.isConfirmed) {
            let totalTime = <?= count($questions) * 60 ?>;
            document.getElementById('timeTakenInput').value = totalTime - timeLeft;
            document.getElementById('quizForm').submit();
        }
    });
}
</script>
