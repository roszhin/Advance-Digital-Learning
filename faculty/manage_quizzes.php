<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$video_id = isset($_GET['video_id']) ? (int)$_GET['video_id'] : 0;
$faculty_id = $_SESSION['user_id'];

// Verify video belongs to a course owned by the faculty
$stmt = $conn->prepare("SELECT v.*, c.title as course_title, c.id as course_id FROM videos v JOIN courses c ON v.course_id = c.id WHERE v.id = ? AND c.faculty_id = ?");
$stmt->execute([$video_id, $faculty_id]);
$video = $stmt->fetch();

if (!$video) {
    redirect('manage_courses.php');
}

// Check if quiz exists for this video
$stmt = $conn->prepare("SELECT id FROM quizzes WHERE video_id = ?");
$stmt->execute([$video_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    $conn->prepare("INSERT INTO quizzes (video_id) VALUES (?)")->execute([$video_id]);
    $quiz_id = $conn->lastInsertId();
} else {
    $quiz_id = $quiz['id'];
}

// Handle Add Question
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_question') {
    $q_text = $_POST['question_text'];
    $opt_a = $_POST['option_a'];
    $opt_b = $_POST['option_b'];
    $opt_c = $_POST['option_c'];
    $opt_d = $_POST['option_d'];
    $correct = $_POST['correct_option'];
    $marks = (int)$_POST['marks'];
    
    // Prevent duplicate questions in same quiz
    $check = $conn->prepare("SELECT id FROM questions WHERE quiz_id = ? AND question_text = ?");
    $check->execute([$quiz_id, $q_text]);
    if ($check->fetch()) {
        $error = "This question already exists in the quiz.";
    } else {
        $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, marks) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$quiz_id, $q_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct, $marks]);
        redirect("manage_quizzes.php?video_id=$video_id");
    }
}

// Handle Edit Question
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit_question') {
    $q_id = (int)$_POST['question_id'];
    $q_text = $_POST['question_text'];
    $opt_a = $_POST['option_a'];
    $opt_b = $_POST['option_b'];
    $opt_c = $_POST['option_c'];
    $opt_d = $_POST['option_d'];
    $correct = $_POST['correct_option'];
    $marks = (int)$_POST['marks'];
    
    $check = $conn->prepare("SELECT id FROM questions WHERE quiz_id = ? AND question_text = ? AND id != ?");
    $check->execute([$quiz_id, $q_text, $q_id]);
    if ($check->fetch()) {
        $error = "Another question with this text already exists.";
    } else {
        $stmt = $conn->prepare("UPDATE questions SET question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_option=?, marks=? WHERE id=? AND quiz_id=?");
        $stmt->execute([$q_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct, $marks, $q_id, $quiz_id]);
        redirect("manage_quizzes.php?video_id=$video_id");
    }
}

// Handle Delete Question
if (isset($_GET['delete_q'])) {
    $q_id = (int)$_GET['delete_q'];
    $conn->prepare("DELETE FROM questions WHERE id = ? AND quiz_id = ?")->execute([$q_id, $quiz_id]);
    redirect("manage_quizzes.php?video_id=$video_id");
}

// Get Questions
$questions = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$questions->execute([$quiz_id]);
$questions = $questions->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Quiz: <?= htmlspecialchars($video['title']) ?></h2>
        <div>
            <a href="manage_videos.php?course_id=<?= $video['course_id'] ?>" class="btn btn-outline-secondary me-2"><i class="fas fa-arrow-left"></i> Back to Videos</a>
            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addQuestionModal"><i class="fas fa-plus"></i> Add Question</button>
        </div>
    </div>

    <div class="glass-card p-4">
        <h4>Questions (<?= count($questions) ?>)</h4>
        <hr class="border-secondary opacity-25">
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if(empty($questions)): ?>
            <div class="alert alert-info border-0 shadow-sm text-center py-4">
                <i class="fas fa-question-circle fa-3x mb-3 opacity-50"></i>
                <h5>No questions added to this quiz yet.</h5>
                <p class="mb-0 text-muted">Click 'Add Question' above to get started.</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach($questions as $index => $q): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 12px; background: #fff;">
                        <div class="card-header bg-light border-bottom-0 d-flex justify-content-between align-items-center py-3 rounded-top" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                            <div>
                                <span class="badge bg-purple-primary fs-6 me-2">Q<?= $index + 1 ?></span>
                                <span class="badge bg-secondary"><?= $q['marks'] ?> Marks</span>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editQuestion(<?= htmlspecialchars(json_encode($q)) ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <a href="?video_id=<?= $video_id ?>&delete_q=<?= $q['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete question?');"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                        <div class="card-body p-4 bg-white rounded-bottom">
                            <p class="fw-bold mb-4 text-dark fs-5"><?= nl2br(htmlspecialchars($q['question_text'])) ?></p>
                            <div class="d-flex flex-column gap-2">
                                <div class="p-2 border rounded <?= $q['correct_option']=='A'?'border-success bg-success bg-opacity-10 text-success fw-bold':'text-secondary' ?>">
                                    <span class="me-2 badge <?= $q['correct_option']=='A'?'bg-success':'bg-light text-dark border' ?>">A</span> <?= htmlspecialchars($q['option_a']) ?>
                                </div>
                                <div class="p-2 border rounded <?= $q['correct_option']=='B'?'border-success bg-success bg-opacity-10 text-success fw-bold':'text-secondary' ?>">
                                    <span class="me-2 badge <?= $q['correct_option']=='B'?'bg-success':'bg-light text-dark border' ?>">B</span> <?= htmlspecialchars($q['option_b']) ?>
                                </div>
                                <div class="p-2 border rounded <?= $q['correct_option']=='C'?'border-success bg-success bg-opacity-10 text-success fw-bold':'text-secondary' ?>">
                                    <span class="me-2 badge <?= $q['correct_option']=='C'?'bg-success':'bg-light text-dark border' ?>">C</span> <?= htmlspecialchars($q['option_c']) ?>
                                </div>
                                <div class="p-2 border rounded <?= $q['correct_option']=='D'?'border-success bg-success bg-opacity-10 text-success fw-bold':'text-secondary' ?>">
                                    <span class="me-2 badge <?= $q['correct_option']=='D'?'bg-success':'bg-light text-dark border' ?>">D</span> <?= htmlspecialchars($q['option_d']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content glass-card">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title">Add Multiple Choice Question</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add_question">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Question Text</label>
                        <textarea name="question_text" class="form-control bg-light" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option A</label>
                            <input type="text" name="option_a" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option B</label>
                            <input type="text" name="option_b" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option C</label>
                            <input type="text" name="option_c" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option D</label>
                            <input type="text" name="option_d" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-secondary small fw-bold">Correct Option</label>
                            <select name="correct_option" class="form-select bg-light" required>
                                <option value="A">Option A</option>
                                <option value="B">Option B</option>
                                <option value="C">Option C</option>
                                <option value="D">Option D</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Marks</label>
                            <input type="number" name="marks" class="form-control bg-light" value="1" min="1" max="10" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Add Question</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Question Modal -->
<div class="modal fade" id="editQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content glass-card">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold">Edit Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="edit_question">
                    <input type="hidden" name="question_id" id="edit_question_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Question Text</label>
                        <textarea name="question_text" id="edit_question_text" class="form-control bg-light" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option A</label>
                            <input type="text" name="option_a" id="edit_option_a" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option B</label>
                            <input type="text" name="option_b" id="edit_option_b" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option C</label>
                            <input type="text" name="option_c" id="edit_option_c" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Option D</label>
                            <input type="text" name="option_d" id="edit_option_d" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-secondary small fw-bold">Correct Option</label>
                            <select name="correct_option" id="edit_correct_option" class="form-select bg-light" required>
                                <option value="A">Option A</option>
                                <option value="B">Option B</option>
                                <option value="C">Option C</option>
                                <option value="D">Option D</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Marks</label>
                            <input type="number" name="marks" id="edit_marks" class="form-control bg-light" min="1" max="10" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editQuestion(q) {
    document.getElementById('edit_question_id').value = q.id;
    document.getElementById('edit_question_text').value = q.question_text;
    document.getElementById('edit_option_a').value = q.option_a;
    document.getElementById('edit_option_b').value = q.option_b;
    document.getElementById('edit_option_c').value = q.option_c;
    document.getElementById('edit_option_d').value = q.option_d;
    document.getElementById('edit_correct_option').value = q.correct_option;
    document.getElementById('edit_marks').value = q.marks;
    
    var modal = new bootstrap.Modal(document.getElementById('editQuestionModal'));
    modal.show();
}
</script>

<style>
.bg-purple-primary { background-color: var(--purple-primary) !important; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
