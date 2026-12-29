<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../admin/includes/ai_analyzer.php';

$faculty_id = $_SESSION['user_id'];

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Filters
$filter_course = isset($_GET['course_id']) ? (int)$_GET['course_id'] : '';
$filter_rating = isset($_GET['rating']) ? (int)$_GET['rating'] : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Generate AI Analysis (passing faculty_id to restrict analysis)
$ai_analysis = analyzeReviews($conn, ['faculty_id' => $faculty_id, 'course_id' => $filter_course]);

// Fetch faculty courses for filter
$courses = $conn->prepare("SELECT id, title FROM courses WHERE faculty_id = ?");
$courses->execute([$faculty_id]);
$courses = $courses->fetchAll();

// Build Base Query for Reviews
$where = ["c.faculty_id = ?"];
$params = [$faculty_id];

if ($filter_course) {
    $where[] = "r.course_id = ?";
    $params[] = $filter_course;
}
if ($filter_rating) {
    $where[] = "r.rating = ?";
    $params[] = $filter_rating;
}

$whereClause = 'WHERE ' . implode(' AND ', $where);

$orderClause = "ORDER BY r.review_date DESC";
if ($sort_by == 'oldest') $orderClause = "ORDER BY r.review_date ASC";
if ($sort_by == 'highest') $orderClause = "ORDER BY r.rating DESC";
if ($sort_by == 'lowest') $orderClause = "ORDER BY r.rating ASC";

// Count total
$count_sql = "SELECT COUNT(*) FROM course_reviews r JOIN courses c ON r.course_id = c.id $whereClause";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->execute($params);
$total_reviews = $count_stmt->fetchColumn();
$total_pages = ceil($total_reviews / $limit);

// Fetch paginated reviews
$sql = "SELECT r.*, c.title as course_title, u.name as student_name, u.profile_pic 
        FROM course_reviews r 
        JOIN courses c ON r.course_id = c.id 
        JOIN users u ON r.student_id = u.id 
        $whereClause $orderClause 
        LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();

/**
 * Safely parse improvement areas from any storage format (JSON, serialized, CSV, single string)
 */
if (!function_exists('parseImprovementAreas')) {
    function parseImprovementAreas($raw): array {
        if ($raw === null || $raw === '') return [];
        if (is_array($raw)) return array_values(array_filter(array_map('trim', $raw)));

        $trimmed = trim((string)$raw);
        if ($trimmed === '' || $trimmed === '[]' || $trimmed === '{}' || strtolower($trimmed) === 'null') {
            return [];
        }

        // Try JSON decode
        if ((strpos($trimmed, '[') === 0 && substr($trimmed, -1) === ']') || 
            (strpos($trimmed, '{') === 0 && substr($trimmed, -1) === '}')) {
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                $cleaned = [];
                foreach ($decoded as $item) {
                    if (is_string($item) && trim($item) !== '') {
                        $cleaned[] = trim($item);
                    } elseif (is_numeric($item)) {
                        $cleaned[] = (string)$item;
                    }
                }
                return $cleaned;
            }
        }

        // Try PHP serialize
        if (strpos($trimmed, 'a:') === 0 || strpos($trimmed, 's:') === 0) {
            $unserialized = @unserialize($trimmed);
            if (is_array($unserialized)) {
                return array_values(array_filter(array_map('trim', $unserialized)));
            }
        }

        // Try comma-separated
        if (strpos($trimmed, ',') !== false) {
            $parts = explode(',', $trimmed);
            return array_values(array_filter(array_map('trim', $parts)));
        }

        return [$trimmed];
    }
}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<style>
.bg-purple-primary { background-color: var(--purple-primary, #6D5EF6) !important; }
.text-purple-primary { color: var(--purple-primary, #6D5EF6) !important; }
.ai-summary-card { border-left: 4px solid var(--purple-primary, #6D5EF6); }
.star-filled { color: #F59E0B; }
.star-empty { color: #CBD5E1; }

/* Feedback Table Styling */
.feedback-table-wrapper {
    overflow-x: auto;
    border-radius: 16px;
}
.feedback-table {
    table-layout: fixed;
    width: 100%;
    min-width: 980px;
}
.feedback-table th,
.feedback-table td {
    padding: 16px 18px;
    vertical-align: middle !important;
}
.feedback-chip {
    display: inline-block;
    background-color: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 50rem;
    padding: 3px 10px;
    font-size: 0.75rem;
    font-weight: 500;
    line-height: 1.25;
    white-space: nowrap;
}
.feedback-chips-container {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
}
</style>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Student Feedback & Reviews</h2>
            <p class="text-secondary small">Analyze AI-summarized feedback for your courses.</p>
        </div>
    </div>

    <!-- AI Summary Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm ai-summary-card" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-purple-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 45px; height: 45px;">
                            <i class="fas fa-brain fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">AI Feedback Summary</h5>
                            <small class="text-secondary">Synthesized from <?= $ai_analysis['total_reviews'] ?> reviews across your courses.</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 text-center border-end">
                            <h1 class="fw-bold text-dark mb-0"><?= number_format($ai_analysis['effectiveness_score'] ?? 0, 1) ?></h1>
                            <div class="mb-2">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= round(($ai_analysis['effectiveness_score'] ?? 0) / 20) ? 'star-filled' : 'star-empty' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="badge bg-light text-secondary border">Effectiveness Score</span>
                        </div>
                        <div class="col-md-9 pl-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold text-success"><i class="fas fa-thumbs-up me-2"></i> Top Appreciated</h6>
                                    <ul class="text-secondary small mb-0 ps-3">
                                        <?php if (!empty($ai_analysis['top_appreciated'])): ?>
                                            <?php foreach(array_slice($ai_analysis['top_appreciated'], 0, 3) as $item): ?>
                                                <li><?= htmlspecialchars($item['name']) ?> <span class="text-muted">(<?= $item['count'] ?>)</span></li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li>No positive patterns detected yet.</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold text-danger"><i class="fas fa-exclamation-circle me-2"></i> Common Complaints</h6>
                                    <ul class="text-secondary small mb-0 ps-3">
                                        <?php if (!empty($ai_analysis['top_problems'])): ?>
                                            <?php foreach(array_slice($ai_analysis['top_problems'], 0, 3) as $item): ?>
                                                <li><?= htmlspecialchars($item['name']) ?> <span class="text-muted">(<?= $item['count'] ?>)</span></li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li>No complaint patterns detected.</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                                <div class="col-12 mt-2">
                                    <h6 class="fw-bold text-info"><i class="fas fa-lightbulb me-2"></i> Top Requested Improvements</h6>
                                    <div class="bg-white p-3 rounded border">
                                        <?php foreach(array_slice($ai_analysis['requested_improvements'], 0, 2) as $imp): ?>
                                            <p class="small mb-1"><i class="fas fa-arrow-right text-purple-primary me-2"></i> <?= htmlspecialchars($imp) ?></p>
                                        <?php endforeach; ?>
                                        <?php if(empty($ai_analysis['requested_improvements'])) echo "<p class='small text-muted mb-0'>No improvement requests detected.</p>"; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Course</label>
                    <select name="course_id" class="form-select bg-light border-0">
                        <option value="">All My Courses</option>
                        <?php foreach($courses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $filter_course == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-secondary">Rating</label>
                    <select name="rating" class="form-select bg-light border-0">
                        <option value="">All Ratings</option>
                        <option value="5" <?= $filter_rating == 5 ? 'selected' : '' ?>>5 Stars</option>
                        <option value="4" <?= $filter_rating == 4 ? 'selected' : '' ?>>4 Stars</option>
                        <option value="3" <?= $filter_rating == 3 ? 'selected' : '' ?>>3 Stars</option>
                        <option value="2" <?= $filter_rating == 2 ? 'selected' : '' ?>>2 Stars</option>
                        <option value="1" <?= $filter_rating == 1 ? 'selected' : '' ?>>1 Star</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Sort By</label>
                    <select name="sort" class="form-select bg-light border-0">
                        <option value="newest" <?= $sort_by == 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="oldest" <?= $sort_by == 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                        <option value="highest" <?= $sort_by == 'highest' ? 'selected' : '' ?>>Highest Rating</option>
                        <option value="lowest" <?= $sort_by == 'lowest' ? 'selected' : '' ?>>Lowest Rating</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i> Apply</button>
                    <a href="feedback.php" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-0">
            <div class="feedback-table-wrapper">
                <table class="table table-hover align-middle mb-0 feedback-table">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 border-0" style="width: 16%;">Student</th>
                            <th class="border-0" style="width: 20%;">Course</th>
                            <th class="border-0" style="width: 15%;">Rating</th>
                            <th class="border-0" style="width: 20%;">Feedback</th>
                            <th class="border-0" style="width: 19%;">Improvements</th>
                            <th class="pe-4 border-0 text-end" style="width: 10%;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($reviews)): ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">No reviews match your filters.</td></tr>
                        <?php else: ?>
                            <?php foreach($reviews as $r): 
                                $improvements = parseImprovementAreas($r['improvement_areas'] ?? null);

                                // Determine primary written feedback
                                $feedback_text = '';
                                if (!empty(trim($r['learning_difficulty'] ?? ''))) {
                                    $feedback_text = trim($r['learning_difficulty']);
                                } elseif (!empty(trim($r['additional_feedback'] ?? ''))) {
                                    $feedback_text = trim($r['additional_feedback']);
                                } elseif (!empty(trim($r['liked_most'] ?? ''))) {
                                    $feedback_text = trim($r['liked_most']);
                                }

                                $is_long = mb_strlen($feedback_text) > 80;
                                $display_feedback = $is_long ? mb_substr($feedback_text, 0, 75) . '...' : $feedback_text;
                                $has_details_modal = $is_long || !empty(trim($r['additional_feedback'] ?? '')) || !empty(trim($r['liked_most'] ?? ''));
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($r['profile_pic'] ?? 'default-avatar.png') ?>" 
                                             class="rounded-circle me-3 flex-shrink-0" 
                                             width="44" height="44" 
                                             style="width: 44px; height: 44px; object-fit: cover;" 
                                             onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                                        <div style="min-width: 0;">
                                            <h6 class="mb-0 fw-bold text-dark text-nowrap"><?= htmlspecialchars($r['student_name']) ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="small fw-bold text-secondary d-inline-block" style="line-height: 1.4; word-break: break-word;">
                                        <?= htmlspecialchars($r['course_title']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if((int)($r['rating'] ?? 0) > 0): ?>
                                        <div class="d-flex align-items-center text-nowrap mb-1">
                                            <div class="me-2" style="color: #F59E0B; font-size: 0.85rem; letter-spacing: 1px;">
                                                <?php for($i=1; $i<=5; $i++): ?>
                                                    <i class="fas fa-star <?= $i <= (int)$r['rating'] ? 'star-filled' : 'star-empty' ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="small fw-bold text-dark"><?= (int)$r['rating'] ?> / 5</span>
                                        </div>
                                        <?php if (!empty($r['experience'])): ?>
                                            <span class="badge bg-light text-secondary border px-2 py-0" style="font-size: 0.72rem;"><?= htmlspecialchars($r['experience']) ?></span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small fst-italic">Not rated</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($feedback_text)): ?>
                                        <div class="small text-dark" style="line-height: 1.4;">
                                            <span class="fst-italic text-secondary">&ldquo;<?= htmlspecialchars($display_feedback) ?>&rdquo;</span>
                                            <?php if ($has_details_modal): ?>
                                                <button type="button" 
                                                        class="btn btn-link btn-sm p-0 text-purple-primary text-decoration-none fw-semibold small ms-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#reviewModal<?= (int)$r['review_id'] ?>"
                                                        style="font-size: 0.78rem;">
                                                    View More
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small fst-italic">No written feedback</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($improvements)): ?>
                                        <div class="feedback-chips-container">
                                            <?php foreach($improvements as $imp): ?>
                                                <span class="feedback-chip">
                                                    <?= htmlspecialchars($imp) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small fst-italic">No specific improvements</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-end text-nowrap">
                                    <span class="small text-secondary fw-semibold"><?= date('d M Y', strtotime($r['review_date'])) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
        <div class="card-footer bg-white border-top-0 pt-3 pb-4">
            <nav>
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page-1 ?>&course_id=<?= $filter_course ?>&rating=<?= $filter_rating ?>&sort=<?= $sort_by ?>">Previous</a>
                    </li>
                    <?php for($i=1; $i<=$total_pages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&course_id=<?= $filter_course ?>&rating=<?= $filter_rating ?>&sort=<?= $sort_by ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page+1 ?>&course_id=<?= $filter_course ?>&rating=<?= $filter_rating ?>&sort=<?= $sort_by ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if(!empty($reviews)): ?>
    <?php foreach($reviews as $r): 
        $improvements = parseImprovementAreas($r['improvement_areas'] ?? null);
    ?>
    <!-- Review Detail Modal -->
    <div class="modal fade" id="reviewModal<?= (int)$r['review_id'] ?>" tabindex="-1" aria-labelledby="reviewModalLabel<?= (int)$r['review_id'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="reviewModalLabel<?= (int)$r['review_id'] ?>">Student Feedback Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <img src="/Advanced-Digital-Learning/uploads/profile/<?= htmlspecialchars($r['profile_pic'] ?? 'default-avatar.png') ?>" 
                             class="rounded-circle me-3 flex-shrink-0" 
                             width="48" height="48" 
                             style="width: 48px; height: 48px; object-fit: cover;" 
                             onerror="this.src='/Advanced-Digital-Learning/assets/images/default-avatar.png'">
                        <div>
                            <h6 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($r['student_name']) ?></h6>
                            <span class="small text-secondary fw-semibold"><?= htmlspecialchars($r['course_title']) ?></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase d-block mb-1">Rating & Experience</label>
                        <div class="d-flex align-items-center">
                            <div class="me-2" style="color: #F59E0B; font-size: 0.95rem;">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= (int)$r['rating'] ? 'star-filled' : 'star-empty' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="fw-bold me-2"><?= (int)$r['rating'] ?> / 5</span>
                            <?php if (!empty($r['experience'])): ?>
                                <span class="badge bg-light text-secondary border px-2 py-1"><?= htmlspecialchars($r['experience']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($r['liked_most'])): ?>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase d-block mb-1">What Helped The Most</label>
                        <div class="p-2 bg-light rounded text-dark small">
                            <?= nl2br(htmlspecialchars($r['liked_most'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($r['learning_difficulty'])): ?>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase d-block mb-1">What Made Learning Difficult</label>
                        <div class="p-2 bg-light rounded text-dark small">
                            <?= nl2br(htmlspecialchars($r['learning_difficulty'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($r['additional_feedback'])): ?>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase d-block mb-1">Additional Comments</label>
                        <div class="p-2 bg-light rounded text-dark small">
                            <?= nl2br(htmlspecialchars($r['additional_feedback'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($improvements)): ?>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase d-block mb-1">Suggested Improvements</label>
                        <div class="feedback-chips-container">
                            <?php foreach($improvements as $imp): ?>
                                <span class="feedback-chip"><?= htmlspecialchars($imp) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="pt-2 border-top text-muted small d-flex justify-content-between align-items-center">
                        <span>Submitted on: <?= date('d M Y, h:i A', strtotime($r['review_date'])) ?></span>
                        <?php if (!empty($r['recommendation'])): ?>
                            <span>Recommend: <strong class="text-dark"><?= htmlspecialchars($r['recommendation']) ?></strong></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
