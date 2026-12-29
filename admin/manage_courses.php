<?php
require_once __DIR__ . '/../config/session.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/video_helper.php';

$error = '';
$success = '';

// Handle Actions (Course Delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'delete') {
        $conn->query("DELETE FROM courses WHERE id=$id");
    }
    redirect('manage_courses.php');
}

// Handle POST actions for videos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    // ADD OR EDIT VIDEO
    if ($_POST['action'] == 'add_video' || $_POST['action'] == 'edit_video') {
        $course_id = (int)$_POST['course_id'];
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $video_order = (int)($_POST['video_order'] ?? 1);
        
        $file_path = '';
        $video_type = 'local';
        
        // Primary Video Upload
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
        $course_id = (int)$_POST['course_id'];
        $conn->prepare("DELETE FROM videos WHERE id = ? AND course_id = ?")->execute([$video_id, $course_id]);
        $success = "Video deleted successfully.";
    }
}

// Fetch all courses
$courses = $conn->query("SELECT c.*, u.name as faculty_name, cat.name as category_name FROM courses c LEFT JOIN users u ON c.faculty_id = u.id LEFT JOIN categories cat ON c.category_id = cat.id ORDER BY c.id DESC")->fetchAll();

// Fetch all videos grouped by course_id for JS modal rendering
$all_videos_stmt = $conn->query("SELECT * FROM videos ORDER BY video_order ASC");
$all_videos = $all_videos_stmt->fetchAll(PDO::FETCH_ASSOC);
$videosByCourse = [];
foreach ($all_videos as $v) {
    $videosByCourse[$v['course_id']][] = $v;
}
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Courses</h2>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger shadow-sm border-0"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success shadow-sm border-0"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="glass-card p-4">
        <div class="table-responsive">
            <table class="table table-hover table-borderless align-middle" id="coursesTable">
                <thead class="table-dark">
                    <tr>
                        <th>Thumbnail</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Faculty</th>
                        <th>Difficulty</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $c): ?>
                    <tr>
                        <td>
                            <img src="/Advanced-Digital-Learning/uploads/course_thumbnail/<?= htmlspecialchars($c['thumbnail'] ?? 'default-course.jpg') ?>" width="60" class="rounded" onerror="this.onerror=null; this.src='/Advanced-Digital-Learning/assets/images/default-course.jpg';">
                        </td>
                        <td><?= htmlspecialchars($c['title']) ?></td>
                        <td><?= htmlspecialchars($c['category_name']) ?></td>
                        <td><?= htmlspecialchars($c['faculty_name']) ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($c['difficulty']) ?></span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="view_course.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-primary" title="Overview"><i class="fas fa-eye"></i></a>
                                <a href="edit_course.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning" title="Edit Metadata"><i class="fas fa-edit"></i></a>
                                <button type="button" class="btn btn-sm btn-info text-white" title="Manage Videos" onclick="openVideosListModal(<?= $c['id'] ?>, '<?= addslashes(htmlspecialchars($c['title'])) ?>')"><i class="fas fa-video"></i></button>
                                <a href="?action=delete&id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this course and all its contents?')" title="Delete"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Videos List Modal -->
<div class="modal fade" id="videosListModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content glass-card border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0 rounded-top align-items-center">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Course Modules / Videos</h5>
                    <small class="text-secondary" id="videosListCourseTitle">Course Name</small>
                </div>
                <div>
                    <button class="btn btn-primary btn-sm me-2 fw-bold shadow-sm" onclick="openAddVideoModal()"><i class="fas fa-plus"></i> Add Video</button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-4 bg-white" id="videosListContainer">
                <!-- Videos will be injected here via JS -->
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content glass-card border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0 rounded-top">
                <h5 class="modal-title fw-bold" id="videoModalTitle">Add Course Video</h5>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm me-2 shadow-sm" onclick="backToVideoList()"><i class="fas fa-arrow-left"></i> Back to List</button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-4 bg-white">
                <form method="POST" action="" enctype="multipart/form-data" id="videoForm">
                    <input type="hidden" name="action" id="videoFormAction" value="add_video">
                    <input type="hidden" name="course_id" id="edit_course_id" value="">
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
                            <input type="number" name="video_order" id="video_order" class="form-control bg-light" required>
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
                                <small class="text-muted mt-1 d-block">Required for new videos. Leave empty to keep existing.</small>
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

<!-- Admin Video Preview Modal -->
<div class="modal fade" id="previewVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg bg-dark text-white">
            <div class="modal-header border-bottom border-secondary">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="previewVideoTitle">Preview Video</h5>
                    <small class="text-info" id="previewVideoModule">Module</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black position-relative" id="previewVideoContainer">
                <!-- Video will be injected here -->
            </div>
            <div class="modal-footer border-top border-secondary bg-dark p-2">
                <button type="button" class="btn btn-secondary btn-sm" onclick="backToVideoListFromPreview()"><i class="fas fa-arrow-left"></i> Back to List</button>
            </div>
        </div>
    </div>
</div>

<script>
// JSON payload of all videos grouped by course
const courseVideosData = <?= json_encode($videosByCourse, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
let currentActiveCourseId = null;
let activeVideoModalInst = null;
let activeListModalInst = null;
let activePreviewModalInst = null;

$(document).ready(function() {
    $('#coursesTable').DataTable();
    activeListModalInst = new bootstrap.Modal(document.getElementById('videosListModal'));
    activeVideoModalInst = new bootstrap.Modal(document.getElementById('videoModal'));
    activePreviewModalInst = new bootstrap.Modal(document.getElementById('previewVideoModal'));
    
    // Stop video when preview modal is closed
    document.getElementById('previewVideoModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('previewVideoContainer').innerHTML = '';
    });
});

// Render the Videos List for a selected course
function openVideosListModal(courseId, courseTitle) {
    currentActiveCourseId = courseId;
    document.getElementById('videosListCourseTitle').innerText = courseTitle;
    
    let html = '';
    const videos = courseVideosData[courseId] || [];
    
    if(videos.length === 0) {
        html = `
            <div class="text-center py-5">
                <i class="fas fa-video fa-3x text-secondary opacity-50 mb-3"></i>
                <h5 class="text-secondary">No videos added yet</h5>
                <button class="btn btn-primary mt-3" onclick="openAddVideoModal()"><i class="fas fa-plus"></i> Add First Video</button>
            </div>
        `;
    } else {
        videos.sort((a, b) => parseInt(a.video_order) - parseInt(b.video_order));
        
        videos.forEach(v => {
            html += `
            <div class="card border mb-3 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="badge bg-purple-primary fs-6 mb-2 rounded-pill shadow-sm">Mod ${v.video_order}</span>
                        <h6 class="fw-bold mb-1">${escapeHtml(v.title)}</h6>
                        <small class="text-muted d-block mt-1"><i class="fas fa-file-video text-primary"></i> Local Video | ${v.file_path}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-light text-primary border shadow-sm" title="Preview Video" onclick="openPreviewVideoModal(${v.id})" style="width: 40px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fas fa-play"></i>
                        </button>
                        <button type="button" class="btn btn-light text-info border shadow-sm" title="Edit Video" onclick="openEditVideoModal(${v.id})" style="width: 40px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" class="d-inline m-0" onsubmit="return confirm('Delete this video? This action cannot be undone.');">
                            <input type="hidden" name="action" value="delete_video">
                            <input type="hidden" name="video_id" value="${v.id}">
                            <input type="hidden" name="course_id" value="${courseId}">
                            <button type="submit" class="btn btn-light text-danger border shadow-sm" title="Delete Video" style="width: 40px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            `;
        });
    }
    
    document.getElementById('videosListContainer').innerHTML = html;
    
    // Ensure edit modal is closed
    $('#videoModal').modal('hide');
    // Show list modal
    $('#videosListModal').modal('show');
}

function openAddVideoModal() {
    document.getElementById('videoForm').reset();
    document.getElementById('videoModalTitle').innerText = 'Add Premium Video';
    document.getElementById('videoFormAction').value = 'add_video';
    document.getElementById('videoSubmitBtn').innerText = 'Upload Video';
    document.getElementById('edit_course_id').value = currentActiveCourseId;
    
    const count = (courseVideosData[currentActiveCourseId] || []).length;
    document.getElementById('video_order').value = count + 1;
    
    $('#videosListModal').modal('hide');
    $('#videoModal').modal('show');
}

function openEditVideoModal(videoId) {
    const videos = courseVideosData[currentActiveCourseId] || [];
    const v = videos.find(vid => vid.id == videoId);
    if(!v) return;

    document.getElementById('videoForm').reset();
    document.getElementById('videoModalTitle').innerText = 'Edit Premium Video';
    document.getElementById('videoFormAction').value = 'edit_video';
    document.getElementById('videoSubmitBtn').innerText = 'Save Changes';
    
    document.getElementById('edit_course_id').value = currentActiveCourseId;
    document.getElementById('video_id').value = v.id;
    document.getElementById('video_title').value = v.title;
    document.getElementById('video_description').value = v.description;
    document.getElementById('video_order').value = v.video_order;
    document.getElementById('existing_file_path').value = v.file_path;
    document.getElementById('existing_thumbnail').value = v.thumbnail;
    
    $('#videosListModal').modal('hide');
    $('#videoModal').modal('show');
}

function backToVideoList() {
    $('#videoModal').modal('hide');
    $('#videosListModal').modal('show');
}

function openPreviewVideoModal(videoId) {
    const videos = courseVideosData[currentActiveCourseId] || [];
    const v = videos.find(vid => vid.id == videoId);
    if(!v) return;

    document.getElementById('previewVideoTitle').innerText = v.title;
    document.getElementById('previewVideoModule').innerText = 'Module ' + v.video_order;
    
    const videoUrl = "/Advanced-Digital-Learning/uploads/videos/" + v.file_path;
    
    document.getElementById('previewVideoContainer').innerHTML = `
        <video controls class="w-100" style="max-height: 70vh; outline: none; background: #000;" autoplay>
            <source src="${videoUrl}" type="video/mp4">
            Your browser does not support HTML5 video.
        </video>
    `;

    $('#videosListModal').modal('hide');
    $('#previewVideoModal').modal('show');
}

function backToVideoListFromPreview() {
    $('#previewVideoModal').modal('hide');
    $('#videosListModal').modal('show');
}

function escapeHtml(unsafe) {
    if(!unsafe) return '';
    return unsafe
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/"/g, "&quot;")
         .replace(/'/g, "&#039;");
}
</script>

<style>
.bg-purple-primary { background-color: var(--purple-primary) !important; }
.text-purple-primary { color: var(--purple-primary) !important; }
/* Ensures the backdrop switches smoothly without glitching */
.modal-backdrop { z-index: 1040 !important; }
.modal { z-index: 1050 !important; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
