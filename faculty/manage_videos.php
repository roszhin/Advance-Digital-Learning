<?php
require_once __DIR__ . '/../config/session.php';
requireRole('faculty');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/video_helper.php';

$faculty_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// Verify course belongs to faculty
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ? AND faculty_id = ?");
$stmt->execute([$course_id, $faculty_id]);
$course = $stmt->fetch();

if (!$course) {
    redirect('manage_courses.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    // ADD OR EDIT VIDEO
    if ($_POST['action'] == 'add_video' || $_POST['action'] == 'edit_video') {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $video_order = (int)($_POST['video_order'] ?? 1);
        
        $file_path = '';
        $video_type = 'local';
        
        // Primary Video Upload (Auto quality)
        if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] == 0) {
            $ext = strtolower(pathinfo($_FILES['video_file']['name'], PATHINFO_EXTENSION));
            $allowed = ['mp4', 'webm', 'ogg'];
            if (in_array($ext, $allowed)) {
                $file_path = time() . '_' . rand(1000,9999) . '.' . $ext;
                move_uploaded_file($_FILES['video_file']['tmp_name'], "../uploads/videos/" . $file_path);
            } else {
                $error = "Invalid file type for primary video. Allowed: MP4, WebM, OGG.";
            }
        } else {
            if ($_POST['action'] == 'edit_video') {
                $file_path = $_POST['existing_file_path'];
            } else {
                $error = "Please select a primary video file to upload.";
            }
        }

        // Handle Thumbnail
        $thumbnail = $_POST['existing_thumbnail'] ?? null;
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
            $ext = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $thumbnail = 'thumb_' . time() . '_' . rand(100,999) . '.' . $ext;
                move_uploaded_file($_FILES['thumbnail']['tmp_name'], "../uploads/videos/" . $thumbnail);
            }
        }

        if (empty($error)) {
            // Extract actual duration for local video files
            $duration = 0;
            if ($video_type === 'local' || (!empty($file_path) && !preg_match('/^https?:\/\//i', $file_path))) {
                $actualDur = getVideoActualDuration(__DIR__ . '/../uploads/videos/' . $file_path);
                if ($actualDur !== null && $actualDur > 0) {
                    $duration = $actualDur;
                }
            }
            $video_id = null;
            
            if ($_POST['action'] == 'add_video') {
                $stmt = $conn->prepare("INSERT INTO videos (course_id, title, description, duration, file_path, video_order, video_type, thumbnail) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$course_id, $title, $description, $duration, $file_path, $video_order, $video_type, $thumbnail]);
                $video_id = $conn->lastInsertId();
                $success = "Video added successfully.";
            } else {
                $video_id = (int)$_POST['video_id'];
                if ($duration > 0) {
                    $stmt = $conn->prepare("UPDATE videos SET title=?, description=?, file_path=?, video_order=?, video_type=?, thumbnail=?, duration=? WHERE id=? AND course_id=?");
                    $stmt->execute([$title, $description, $file_path, $video_order, $video_type, $thumbnail, $duration, $video_id, $course_id]);
                } else {
                    $stmt = $conn->prepare("UPDATE videos SET title=?, description=?, file_path=?, video_order=?, video_type=?, thumbnail=? WHERE id=? AND course_id=?");
                    $stmt->execute([$title, $description, $file_path, $video_order, $video_type, $thumbnail, $video_id, $course_id]);
                }
                $success = "Video updated successfully.";
            }

            // Process Alternate Qualities (1080p, 720p, 480p, 360p)
            if ($video_id) {
                $qualities = ['1080p', '720p', '480p', '360p'];
                foreach ($qualities as $q) {
                    if (isset($_FILES["video_$q"]) && $_FILES["video_$q"]['error'] == 0) {
                        $ext = strtolower(pathinfo($_FILES["video_$q"]['name'], PATHINFO_EXTENSION));
                        if (in_array($ext, ['mp4', 'webm', 'ogg'])) {
                            $q_path = time() . '_' . rand(1000,9999) . "_$q." . $ext;
                            move_uploaded_file($_FILES["video_$q"]['tmp_name'], "../uploads/videos/" . $q_path);
                            
                            // Check if this quality already exists for this video
                            $check = $conn->prepare("SELECT id FROM video_sources WHERE video_id = ? AND quality = ?");
                            $check->execute([$video_id, $q]);
                            if ($check->fetch()) {
                                $stmt = $conn->prepare("UPDATE video_sources SET file_path = ? WHERE video_id = ? AND quality = ?");
                                $stmt->execute([$q_path, $video_id, $q]);
                            } else {
                                $stmt = $conn->prepare("INSERT INTO video_sources (video_id, quality, file_path) VALUES (?, ?, ?)");
                                $stmt->execute([$video_id, $q, $q_path]);
                            }
                        }
                    }
                }
                
                // Process Subtitles (VTT only)
                $langs = ['English', 'Tamil'];
                foreach ($langs as $l) {
                    $input_name = 'sub_' . strtolower($l);
                    if (isset($_FILES[$input_name]) && $_FILES[$input_name]['error'] == 0) {
                        $ext = strtolower(pathinfo($_FILES[$input_name]['name'], PATHINFO_EXTENSION));
                        if ($ext === 'vtt') {
                            $sub_path = 'sub_' . time() . '_' . rand(1000,9999) . '_' . strtolower($l) . '.vtt';
                            move_uploaded_file($_FILES[$input_name]['tmp_name'], "../uploads/videos/" . $sub_path);
                            
                            $check = $conn->prepare("SELECT id FROM video_subtitles WHERE video_id = ? AND language = ?");
                            $check->execute([$video_id, $l]);
                            if ($check->fetch()) {
                                $stmt = $conn->prepare("UPDATE video_subtitles SET file_path = ? WHERE video_id = ? AND language = ?");
                                $stmt->execute([$sub_path, $video_id, $l]);
                            } else {
                                $stmt = $conn->prepare("INSERT INTO video_subtitles (video_id, language, file_path) VALUES (?, ?, ?)");
                                $stmt->execute([$video_id, $l, $sub_path]);
                            }
                        }
                    }
                }
            }
        }
    } 
    // DELETE VIDEO
    elseif ($_POST['action'] == 'delete_video') {
        $video_id = (int)$_POST['video_id'];
        $conn->prepare("DELETE FROM videos WHERE id = ? AND course_id = ?")->execute([$video_id, $course_id]);
        $success = "Video deleted successfully.";
    }
}

$videos = $conn->prepare("SELECT * FROM videos WHERE course_id = ? ORDER BY video_order ASC");
$videos->execute([$course_id]);
$videos = $videos->fetchAll();
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Manage Videos: <?= htmlspecialchars($course['title']) ?></h2>
            <p class="text-secondary mb-0">Upload local videos, alternate resolutions, and VTT subtitles.</p>
        </div>
        <div>
            <a href="manage_courses.php" class="btn btn-outline-secondary me-2"><i class="fas fa-arrow-left"></i> Back</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#videoModal" onclick="openAddVideoModal()"><i class="fas fa-plus"></i> Add Video</button>
        </div>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger shadow-sm border-0"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success shadow-sm border-0"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="glass-card p-4">
        <?php if(empty($videos)): ?>
            <div class="text-center py-5">
                <i class="fas fa-video fa-3x text-secondary opacity-50 mb-3"></i>
                <h5 class="text-secondary">No videos added yet</h5>
                <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#videoModal" onclick="openAddVideoModal()"><i class="fas fa-plus"></i> Add First Video</button>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle" style="min-width: 900px;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 8%;">Module</th>
                            <th style="width: 25%;">Title</th>
                            <th style="width: 15%;">Source</th>
                            <th style="width: 20%;">Quiz details</th>
                            <th style="width: 32%;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($videos as $v): 
                            resolveAndSyncVideoDuration($conn, $v);
                        ?>
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-purple-primary fs-6 d-inline-block py-2 px-3 rounded-pill shadow-sm">
                                    Mod <?= htmlspecialchars($v['video_order']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.4;" title="<?= htmlspecialchars($v['title']) ?>">
                                    <?= htmlspecialchars($v['title']) ?>
                                </div>
                                <?php
                                $qs = $conn->prepare("SELECT quality FROM video_sources WHERE video_id = ?");
                                $qs->execute([$v['id']]);
                                $quals = $qs->fetchAll(PDO::FETCH_COLUMN);
                                ?>
                                <div class="mt-1">
                                    <span class="badge bg-secondary" style="font-size: 0.65rem;">Auto</span>
                                    <?php foreach($quals as $q) echo '<span class="badge bg-secondary ms-1" style="font-size: 0.65rem;">'.$q.'</span>'; ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded p-2 me-2 text-primary">
                                        <i class="fas fa-file-video fa-lg"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold small text-dark d-block"><?= $v['video_type'] === 'external' ? 'External' : ($v['video_type'] === 'youtube' ? 'YouTube' : 'Local File') ?></span>
                                        <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;"><i class="fas fa-clock me-1 text-primary"></i> <?= htmlspecialchars(formatVideoDuration($v['duration'])) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php
                                $quiz_check = $conn->prepare("SELECT q.id, COUNT(qs.id) as q_count FROM quizzes q LEFT JOIN questions qs ON q.id = qs.quiz_id WHERE q.video_id = ? GROUP BY q.id");
                                $quiz_check->execute([$v['id']]);
                                $quiz = $quiz_check->fetch();
                                ?>
                                <?php if($quiz): ?>
                                    <div class="small text-secondary mb-1">
                                        <i class="fas fa-list-ol me-1"></i> <?= $quiz['q_count'] ?> Questions
                                        <span class="ms-2"><i class="fas fa-check-circle text-success me-1"></i> 80% Pass</span>
                                    </div>
                                    <a href="manage_quizzes.php?video_id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-success w-100"><i class="fas fa-edit me-1"></i> Edit Quiz</a>
                                <?php else: ?>
                                    <div class="small text-muted mb-1"><i class="fas fa-exclamation-circle me-1"></i> No quiz added</div>
                                    <a href="manage_quizzes.php?video_id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-warning w-100"><i class="fas fa-plus me-1"></i> Create Quiz</a>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <button type="button" class="btn btn-light text-primary border shadow-sm" title="Edit Video" onclick="openEditVideoModal(<?= htmlspecialchars(json_encode($v)) ?>)" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-play"></i>
                                    </button>
                                    <button type="button" class="btn btn-light text-info border shadow-sm" title="Edit Video" onclick="openEditVideoModal(<?= htmlspecialchars(json_encode($v)) ?>)" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" class="d-inline m-0" onsubmit="return confirm('Delete this video? This action cannot be undone.');">
                                        <input type="hidden" name="action" value="delete_video">
                                        <input type="hidden" name="video_id" value="<?= $v['id'] ?>">
                                        <button type="submit" class="btn btn-light text-danger border shadow-sm" title="Delete Video" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content glass-card border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0 rounded-top">
                <h5 class="modal-title fw-bold" id="videoModalTitle">Add Course Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="" enctype="multipart/form-data" id="videoForm">
                    <input type="hidden" name="action" id="videoFormAction" value="add_video">
                    <input type="hidden" name="video_id" id="video_id" value="">
                    <input type="hidden" name="existing_file_path" id="existing_file_path" value="">
                    <input type="hidden" name="existing_thumbnail" id="existing_thumbnail" value="">

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-secondary small fw-bold">Video Title</label>
                            <input type="text" name="title" id="video_title" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Module Number</label>
                            <input type="number" name="video_order" id="video_order" class="form-control bg-light" value="<?= count($videos) + 1 ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Description</label>
                        <textarea name="description" id="video_description" class="form-control bg-light" rows="2"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 border-end pe-4">
                            <h6 class="fw-bold mb-3 text-purple-primary"><i class="fas fa-film me-2"></i> Video Files (MP4, WebM, OGG)</h6>
                            <div class="mb-3 p-3 bg-light rounded border">
                                <label class="form-label text-dark small fw-bold">Primary Video (Auto / Highest Quality)</label>
                                <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/ogg">
                                <small class="text-muted mt-1 d-block">Required for new videos.</small>
                            </div>
                            
                            <p class="text-secondary small fw-bold mb-2">Alternate Qualities (Optional)</p>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-secondary text-white fw-bold" style="width: 70px;">1080p</span>
                                    <input type="file" name="video_1080p" class="form-control" accept="video/mp4,video/webm,video/ogg">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-secondary text-white fw-bold" style="width: 70px;">720p</span>
                                    <input type="file" name="video_720p" class="form-control" accept="video/mp4,video/webm,video/ogg">
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-secondary text-white fw-bold" style="width: 70px;">480p</span>
                                    <input type="file" name="video_480p" class="form-control" accept="video/mp4,video/webm,video/ogg">
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-secondary text-white fw-bold" style="width: 70px;">360p</span>
                                    <input type="file" name="video_360p" class="form-control" accept="video/mp4,video/webm,video/ogg">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 ps-4">
                            <h6 class="fw-bold mb-3 text-purple-primary"><i class="fas fa-closed-captioning me-2"></i> Subtitles & Media</h6>
                            
                            <p class="text-secondary small fw-bold mb-2">Subtitles (.vtt files only)</p>
                            <div class="mb-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-dark text-white fw-bold" style="width: 80px;">English</span>
                                    <input type="file" name="sub_english" class="form-control" accept=".vtt">
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-dark text-white fw-bold" style="width: 80px;">Tamil</span>
                                    <input type="file" name="sub_tamil" class="form-control" accept=".vtt">
                                </div>
                            </div>
                            
                            <hr class="opacity-25">
                            
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold">Custom Thumbnail (Optional)</label>
                                <input type="file" name="thumbnail" class="form-control bg-light" accept="image/jpeg,image/png,image/webp">
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2" id="videoSubmitBtn">Upload Premium Video</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openAddVideoModal() {
    document.getElementById('videoForm').reset();
    document.getElementById('videoModalTitle').innerText = 'Add Premium Video';
    document.getElementById('videoFormAction').value = 'add_video';
    document.getElementById('videoSubmitBtn').innerText = 'Upload Video';
    document.getElementById('video_order').value = '<?= count($videos) + 1 ?>';
}

function openEditVideoModal(v) {
    document.getElementById('videoForm').reset();
    document.getElementById('videoModalTitle').innerText = 'Edit Premium Video';
    document.getElementById('videoFormAction').value = 'edit_video';
    document.getElementById('videoSubmitBtn').innerText = 'Save Changes';
    
    document.getElementById('video_id').value = v.id;
    document.getElementById('video_title').value = v.title;
    document.getElementById('video_description').value = v.description;
    document.getElementById('video_order').value = v.video_order;
    document.getElementById('existing_file_path').value = v.file_path;
    document.getElementById('existing_thumbnail').value = v.thumbnail;
    
    new bootstrap.Modal(document.getElementById('videoModal')).show();
}
</script>

<style>
.bg-purple-primary { background-color: var(--purple-primary) !important; }
.text-purple-primary { color: var(--purple-primary) !important; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
