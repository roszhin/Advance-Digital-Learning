<?php
require_once __DIR__ . '/../config/session.php';
requireRole('student');
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/database.php';

$student_id = $_SESSION['user_id'];
$video_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch system settings
$settings_stmt = $conn->query("SELECT setting_key, setting_value FROM system_settings");
$settings = [];
while ($row = $settings_stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$allow_skip = isset($settings['allow_video_skip']) && $settings['allow_video_skip'] == '1';
$allow_speed = isset($settings['allow_playback_speed']) && $settings['allow_playback_speed'] == '1';
$min_watch = isset($settings['min_watch_percentage']) ? (int)$settings['min_watch_percentage'] : 95;

// Fetch video
$stmt = $conn->prepare("SELECT v.*, c.title as course_title, p.last_position, p.is_completed, p.id as vp_id 
                       FROM videos v 
                       JOIN courses c ON v.course_id = c.id 
                       LEFT JOIN video_progress p ON v.id = p.video_id AND p.student_id = ?
                       WHERE v.id = ?");
$stmt->execute([$student_id, $video_id]);
$video = $stmt->fetch();

if (!$video) {
    redirect('dashboard.php');
}

// Fetch Alternate Qualities
$q_stmt = $conn->prepare("SELECT quality, file_path FROM video_sources WHERE video_id = ?");
$q_stmt->execute([$video_id]);
$qualities = $q_stmt->fetchAll(PDO::FETCH_ASSOC);
$video_sources = [];
$video_sources['auto'] = '/Advanced-Digital-Learning/uploads/videos/' . $video['file_path'];
foreach ($qualities as $q) {
    $video_sources[$q['quality']] = '/Advanced-Digital-Learning/uploads/videos/' . $q['file_path'];
}

// Fetch Subtitles
$sub_stmt = $conn->prepare("SELECT language, file_path FROM video_subtitles WHERE video_id = ?");
$sub_stmt->execute([$video_id]);
$subtitles = $sub_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Notes
$note_stmt = $conn->prepare("SELECT * FROM student_video_notes WHERE video_id = ? AND student_id = ? ORDER BY timestamp_seconds ASC");
$note_stmt->execute([$video_id, $student_id]);
$notes = $note_stmt->fetchAll();

// Fetch Bookmarks
$bk_stmt = $conn->prepare("SELECT * FROM student_video_bookmarks WHERE video_id = ? AND student_id = ? ORDER BY timestamp_seconds ASC");
$bk_stmt->execute([$video_id, $student_id]);
$bookmarks = $bk_stmt->fetchAll();

// Fetch Enrollment ID
$enr_stmt = $conn->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
$enr_stmt->execute([$student_id, $video['course_id']]);
$enrollment = $enr_stmt->fetch();

if (!$enrollment) {
    redirect('catalog.php'); // Not enrolled
}
$enrollment_id = $enrollment['id'];

// Progress Init
if (!$video['vp_id']) {
    $insert = $conn->prepare("INSERT INTO video_progress (student_id, video_id, enrollment_id) VALUES (?, ?, ?)");
    $insert->execute([$student_id, $video_id, $enrollment_id]);
    $video['last_position'] = 0;
    $video['is_completed'] = 0;
    $video['vp_id'] = $conn->lastInsertId();
}

// AJAX Progress Handler
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_progress'])) {
    $current_time = (float)$_POST['current_time'];
    $duration = (float)$_POST['duration'];
    $is_completed = (int)$video['is_completed'];
    
    if ($duration > 0) {
        $percent = ($current_time / $duration) * 100;
        if ($percent >= $min_watch) {
            $is_completed = 1;
        }
        
        // Force completion if 'ended' was true
        if (isset($_POST['is_ended']) && $_POST['is_ended'] === '1') {
            $is_completed = 1;
            $percent = 100;
        }
        
        if ($is_completed || $current_time > $video['last_position']) {
            $stmt = $conn->prepare("UPDATE video_progress SET last_position = ?, is_completed = ?, progress_percent = ? WHERE id = ?");
            $stmt->execute([$current_time, $is_completed, $percent, $video['vp_id']]);
        }
    }
    exit();
}

$video_file_path = __DIR__ . '/../uploads/videos/' . $video['file_path'];
$video_exists = !empty($video['file_path']) && file_exists($video_file_path) && is_file($video_file_path);
?>

<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<style>
/* Premium Player Variables */
:root {
    --player-purple: var(--purple-primary, #6D5EF6);
    --control-bg: rgba(0, 0, 0, 0.75);
    --overlay-bg: rgba(0, 0, 0, 0.85);
}

.theater-mode {
    position: fixed !important;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 1050;
    background: #000;
    padding: 0;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}
.theater-mode .player-wrapper {
    width: 100%;
    max-height: 100vh;
    border-radius: 0 !important;
}

.player-wrapper {
    position: relative;
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    aspect-ratio: 16/9;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}

#customPlayer {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* Big Play Overlay */
.big-play-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: rgba(0,0,0,0.4);
    cursor: pointer;
    z-index: 10;
    transition: opacity 0.3s;
}
.big-play-btn {
    width: 80px; height: 80px;
    background: var(--player-purple);
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 30px;
    color: white;
    box-shadow: 0 0 20px rgba(109, 94, 246, 0.6);
    transition: transform 0.2s;
}
.big-play-overlay:hover .big-play-btn { transform: scale(1.1); }

/* Custom Controls */
.custom-controls {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.9));
    padding: 20px 20px 10px 20px;
    transition: opacity 0.3s ease-in-out;
    opacity: 0;
    z-index: 20;
}

.player-wrapper:hover .custom-controls,
.player-wrapper.force-controls .custom-controls {
    opacity: 1;
}

/* Progress Bar */
.progress-container {
    height: 6px;
    background: rgba(255,255,255,0.3);
    border-radius: 3px;
    cursor: pointer;
    position: relative;
    margin-bottom: 15px;
    transition: height 0.2s;
}
.progress-container:hover { height: 8px; }

.progress-buffered {
    position: absolute; top: 0; left: 0; height: 100%;
    background: rgba(255,255,255,0.5);
    border-radius: 3px;
}
.progress-filled {
    position: absolute; top: 0; left: 0; height: 100%;
    background: var(--player-purple);
    border-radius: 3px;
}
.progress-thumb {
    position: absolute; top: 50%;
    transform: translate(-50%, -50%) scale(0);
    width: 14px; height: 14px;
    background: white;
    border-radius: 50%;
    box-shadow: 0 0 5px rgba(0,0,0,0.5);
    transition: transform 0.1s;
}
.progress-container:hover .progress-thumb { transform: translate(-50%, -50%) scale(1); }

/* Control Buttons */
.ctrl-btn {
    background: none; border: none;
    color: white; font-size: 18px;
    padding: 5px 10px; cursor: pointer;
    transition: color 0.2s;
    display: flex; align-items: center; justify-content: center;
}
.ctrl-btn:hover { color: var(--player-purple); }

.time-display {
    color: white; font-size: 14px; font-weight: 500;
    font-family: 'Roboto', sans-serif; margin-left: 10px;
}

/* Dropdowns (Speed/Quality) */
.player-dropdown {
    position: relative;
    display: inline-block;
}
.player-dropdown-menu {
    position: absolute;
    bottom: 100%; left: 50%;
    transform: translateX(-50%);
    background: var(--control-bg);
    border-radius: 8px;
    padding: 8px 0;
    margin-bottom: 10px;
    display: none;
    min-width: 120px;
    backdrop-filter: blur(10px);
}
.player-dropdown:hover .player-dropdown-menu { display: block; }
.player-dropdown-item {
    color: white; padding: 6px 15px; font-size: 13px; cursor: pointer;
    transition: background 0.2s;
}
.player-dropdown-item:hover, .player-dropdown-item.active {
    background: rgba(255,255,255,0.2);
    color: var(--player-purple); font-weight: bold;
}

/* Volume Slider */
.volume-slider {
    width: 0; opacity: 0; transition: width 0.2s, opacity 0.2s;
    -webkit-appearance: none; background: rgba(255,255,255,0.3);
    height: 4px; border-radius: 2px; outline: none; margin-left: 10px;
}
.volume-container:hover .volume-slider { width: 80px; opacity: 1; }
.volume-slider::-webkit-slider-thumb {
    -webkit-appearance: none; width: 12px; height: 12px;
    border-radius: 50%; background: white; cursor: pointer;
}

/* Center Overlays */
.center-overlay {
    position: absolute; top: 0; left: 0; right: 0; bottom: 0;
    background: var(--overlay-bg); z-index: 30;
    display: flex; flex-direction: column; justify-content: center; align-items: center;
    color: white; backdrop-filter: blur(5px);
}
.spinner {
    width: 50px; height: 50px;
    border: 4px solid rgba(255,255,255,0.3);
    border-top: 4px solid var(--player-purple);
    border-radius: 50%; animation: spin 1s linear infinite;
}
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

/* Sidebar Tabs */
.lms-sidebar-card { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
.nav-pills .nav-link { color: #6c757d; border-radius: 8px; font-weight: 600; }
.nav-pills .nav-link.active { background-color: var(--purple-primary); color: white; }
.note-item, .bookmark-item { border-left: 4px solid var(--purple-primary); background: #f8f9fa; cursor: pointer; transition: transform 0.2s; }
.note-item:hover, .bookmark-item:hover { transform: translateX(5px); background: #e9ecef; }
</style>

<div class="main-content" id="mainLayout">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0"><?= htmlspecialchars($video['title']) ?></h2>
        <a href="course_details.php?id=<?= $video['course_id'] ?>" class="btn btn-outline-secondary rounded-pill"><i class="fas fa-arrow-left"></i> Back to Course</a>
    </div>

    <div class="row">
        <!-- Player Column -->
        <div class="col-lg-8 mb-4">
            <?php if ($video_exists): ?>
                <div class="player-wrapper force-controls" id="playerWrapper">
                    
                    <!-- Smart Resume Overlay -->
                    <?php if (!$video['is_completed'] && $video['last_position'] > 10): ?>
                    <div class="center-overlay" id="resumeOverlay">
                        <h4 class="fw-bold mb-2">Resume Playback</h4>
                        <p class="mb-4 text-light">Continue watching from <strong><span id="resumeTimeDisplay"></span></strong>?</p>
                        <div class="d-flex gap-3">
                            <button class="btn btn-primary fw-bold px-4 rounded-pill" onclick="handleResume(true)"><i class="fas fa-play me-2"></i> Continue</button>
                            <button class="btn btn-outline-light fw-bold px-4 rounded-pill" onclick="handleResume(false)"><i class="fas fa-redo me-2"></i> Restart</button>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Completion Overlay -->
                    <div class="center-overlay" id="completionOverlay" style="display:none;">
                        <i class="fas fa-check-circle text-success mb-3" style="font-size: 4rem;"></i>
                        <h3 class="fw-bold text-white mb-2">Lesson Completed!</h3>
                        <p class="text-light mb-4">Great job! You have successfully completed this module.</p>
                        <div class="d-flex gap-3">
                            <button class="btn btn-outline-light rounded-pill" onclick="replayCompleted()"><i class="fas fa-redo me-2"></i> Replay Lesson</button>
                            <?php
                            $q = $conn->prepare("SELECT id FROM quizzes WHERE video_id = ?");
                            $q->execute([$video_id]);
                            $quiz = $q->fetch();
                            if ($quiz):
                            ?>
                                <a href="take_quiz.php?id=<?= $quiz['id'] ?>" class="btn btn-warning text-dark fw-bold rounded-pill px-4"><i class="fas fa-question-circle me-2"></i> Take Quiz</a>
                            <?php else: ?>
                                <a href="course_details.php?id=<?= $video['course_id'] ?>" class="btn btn-success fw-bold rounded-pill px-4"><i class="fas fa-step-forward me-2"></i> Next Lesson</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Loading Spinner -->
                    <div class="center-overlay" id="loadingOverlay" style="background: rgba(0,0,0,0.5); display:none; z-index:15;">
                        <div class="spinner"></div>
                    </div>

                    <!-- Big Play Button -->
                    <div class="big-play-overlay" id="bigPlayBtn">
                        <div class="big-play-btn"><i class="fas fa-play" style="margin-left: 5px;"></i></div>
                    </div>

                    <video id="customPlayer" playsinline oncontextmenu="return false;">
                        <source src="<?= $video_sources['auto'] ?>" type="video/mp4" id="videoSource">
                        <?php foreach($subtitles as $sub): ?>
                            <track label="<?= htmlspecialchars($sub['language']) ?>" kind="subtitles" srclang="<?= strtolower(substr($sub['language'],0,2)) ?>" src="/Advanced-Digital-Learning/uploads/videos/<?= $sub['file_path'] ?>">
                        <?php endforeach; ?>
                        Your browser does not support HTML5 video.
                    </video>

                    <!-- Bottom Controls -->
                    <div class="custom-controls" id="customControls">
                        <!-- Progress Bar -->
                        <div class="progress-container" id="progressContainer">
                            <div class="progress-buffered" id="progressBuffered"></div>
                            <div class="progress-filled" id="progressFilled"></div>
                            <div class="progress-thumb" id="progressThumb"></div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <!-- Left Controls -->
                            <div class="d-flex align-items-center">
                                <button class="ctrl-btn" id="playPauseBtn"><i class="fas fa-play"></i></button>
                                <button class="ctrl-btn" id="rewindBtn" title="Rewind 10s"><i class="fas fa-undo-alt"></i></button>
                                <button class="ctrl-btn" id="forwardBtn" title="Forward 10s"><i class="fas fa-redo-alt"></i></button>
                                
                                <div class="d-flex align-items-center volume-container ms-2">
                                    <button class="ctrl-btn" id="muteBtn"><i class="fas fa-volume-up"></i></button>
                                    <input type="range" class="volume-slider" id="volumeSlider" min="0" max="1" step="0.05" value="1">
                                </div>
                                
                                <span class="time-display">
                                    <span id="currentTime">00:00</span> / <span id="totalTime">00:00</span>
                                </span>
                            </div>

                            <!-- Right Controls -->
                            <div class="d-flex align-items-center gap-2">
                                <!-- Speed -->
                                <?php if($allow_speed): ?>
                                <div class="player-dropdown">
                                    <button class="ctrl-btn fw-bold" style="font-size: 14px;" id="speedIndicator">1x</button>
                                    <div class="player-dropdown-menu">
                                        <div class="player-dropdown-item speed-opt" data-speed="0.5">0.5x</div>
                                        <div class="player-dropdown-item speed-opt" data-speed="0.75">0.75x</div>
                                        <div class="player-dropdown-item speed-opt active" data-speed="1">Normal</div>
                                        <div class="player-dropdown-item speed-opt" data-speed="1.25">1.25x</div>
                                        <div class="player-dropdown-item speed-opt" data-speed="1.5">1.5x</div>
                                        <div class="player-dropdown-item speed-opt" data-speed="1.75">1.75x</div>
                                        <div class="player-dropdown-item speed-opt" data-speed="2">2x</div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <!-- Quality -->
                                <?php if(count($video_sources) > 1): ?>
                                <div class="player-dropdown">
                                    <button class="ctrl-btn" title="Quality"><i class="fas fa-cog"></i></button>
                                    <div class="player-dropdown-menu">
                                        <?php foreach($video_sources as $label => $src): ?>
                                            <div class="player-dropdown-item quality-opt <?= $label=='auto'?'active':'' ?>" data-quality="<?= $label ?>" data-src="<?= $src ?>">
                                                <?= ucfirst($label) ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <!-- Subtitles -->
                                <?php if(!empty($subtitles)): ?>
                                <div class="player-dropdown">
                                    <button class="ctrl-btn" title="Subtitles/CC"><i class="fas fa-closed-captioning"></i></button>
                                    <div class="player-dropdown-menu">
                                        <div class="player-dropdown-item cc-opt active" data-track="-1">Off</div>
                                        <?php foreach($subtitles as $index => $sub): ?>
                                            <div class="player-dropdown-item cc-opt" data-track="<?= $index ?>"><?= htmlspecialchars($sub['language']) ?></div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <!-- View Modes -->
                                <button class="ctrl-btn" id="pipBtn" title="Picture in Picture"><i class="fas fa-external-link-alt"></i></button>
                                <button class="ctrl-btn" id="theaterBtn" title="Theater Mode"><i class="fas fa-tv"></i></button>
                                <button class="ctrl-btn" id="fullscreenBtn" title="Fullscreen"><i class="fas fa-expand"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5 class="fw-bold">Description</h5>
                    <p class="text-secondary"><?= nl2br(htmlspecialchars($video['description'])) ?></p>
                </div>
            <?php else: ?>
                <div class="alert alert-danger text-center p-5 mb-0 rounded shadow-sm border-0 glass-card">
                    <i class="fas fa-video-slash fa-4x mb-3 text-danger opacity-75"></i>
                    <h4 class="fw-bold mb-2">This lesson video is currently unavailable.</h4>
                    <p class="mb-0 text-muted">The video file for this module could not be found. Please contact support.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- LMS Sidebar (Notes & Bookmarks) -->
        <div class="col-lg-4">
            <div class="lms-sidebar-card p-3 h-100 border">
                <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#notes-tab"><i class="fas fa-sticky-note me-1"></i> Notes</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#bookmarks-tab"><i class="fas fa-bookmark me-1"></i> Bookmarks</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- Notes Tab -->
                    <div class="tab-pane fade show active" id="notes-tab">
                        <div class="d-flex mb-3">
                            <input type="text" id="noteText" class="form-control form-control-sm me-2" placeholder="Write a note at current time...">
                            <button class="btn btn-sm btn-primary fw-bold" onclick="addNote()"><i class="fas fa-plus"></i></button>
                        </div>
                        <div id="notesList" style="max-height: 400px; overflow-y: auto;">
                            <?php if(empty($notes)): ?>
                                <p class="text-muted small text-center mt-4" id="noNotesMsg">No notes yet.</p>
                            <?php else: ?>
                                <?php foreach($notes as $n): ?>
                                    <div class="note-item p-2 mb-2 rounded d-flex justify-content-between align-items-start" id="note-<?= $n['id'] ?>">
                                        <div onclick="seekTo(<?= $n['timestamp_seconds'] ?>)">
                                            <span class="badge bg-purple-primary mb-1"><?= gmdate("H:i:s", $n['timestamp_seconds']) ?></span>
                                            <p class="mb-0 small fw-bold text-dark"><?= htmlspecialchars($n['note_text']) ?></p>
                                        </div>
                                        <button class="btn btn-sm text-danger border-0 p-0" onclick="deleteNote(<?= $n['id'] ?>)"><i class="fas fa-times"></i></button>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Bookmarks Tab -->
                    <div class="tab-pane fade" id="bookmarks-tab">
                        <button class="btn btn-outline-primary w-100 fw-bold mb-3" onclick="addBookmark()"><i class="fas fa-bookmark me-2"></i> Bookmark Current Time</button>
                        <div id="bookmarksList" style="max-height: 400px; overflow-y: auto;">
                            <?php if(empty($bookmarks)): ?>
                                <p class="text-muted small text-center mt-4" id="noBkMsg">No bookmarks yet.</p>
                            <?php else: ?>
                                <?php foreach($bookmarks as $b): ?>
                                    <div class="bookmark-item p-2 mb-2 rounded d-flex justify-content-between align-items-center" id="bk-<?= $b['id'] ?>">
                                        <div onclick="seekTo(<?= $b['timestamp_seconds'] ?>)" class="fw-bold text-dark">
                                            <i class="fas fa-play-circle text-purple-primary me-2"></i> Jump to <?= gmdate("H:i:s", $b['timestamp_seconds']) ?>
                                        </div>
                                        <button class="btn btn-sm text-danger border-0 p-0" onclick="deleteBookmark(<?= $b['id'] ?>)"><i class="fas fa-times"></i></button>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
<?php if ($video_exists): ?>

// Format Time helper
function formatTime(seconds) {
    if (isNaN(seconds)) return "00:00";
    let h = Math.floor(seconds / 3600);
    let m = Math.floor((seconds % 3600) / 60);
    let s = Math.floor(seconds % 60);
    if (h > 0) {
        return h + ":" + (m < 10 ? "0" : "") + m + ":" + (s < 10 ? "0" : "") + s;
    }
    return (m < 10 ? "0" : "") + m + ":" + (s < 10 ? "0" : "") + s;
}

// Variables
const video = document.getElementById('customPlayer');
const wrapper = document.getElementById('playerWrapper');
const playPauseBtn = document.getElementById('playPauseBtn');
const bigPlayBtn = document.getElementById('bigPlayBtn');
const progressContainer = document.getElementById('progressContainer');
const progressFilled = document.getElementById('progressFilled');
const progressBuffered = document.getElementById('progressBuffered');
const progressThumb = document.getElementById('progressThumb');
const volumeSlider = document.getElementById('volumeSlider');
const muteBtn = document.getElementById('muteBtn');
const currentTimeEl = document.getElementById('currentTime');
const totalTimeEl = document.getElementById('totalTime');
const loadingOverlay = document.getElementById('loadingOverlay');

let maxPlayedTime = <?= (float)$video['last_position'] ?>;
let isCompleted = <?= $video['is_completed'] ? 'true' : 'false' ?>;
const allowSkip = <?= $allow_skip ? 'true' : 'false' ?>;
const minWatch = <?= $min_watch ?>;
let hasShownSkipWarning = false;
let controlsTimeout;

// Initialization
document.addEventListener('DOMContentLoaded', () => {
    // Hide native subtitles visually since we want them, but let browser render them natively.
    // Actually HTML5 tracks render automatically when showing. We just enable/disable the mode.
    for (let i = 0; i < video.textTracks.length; i++) {
        video.textTracks[i].mode = 'hidden';
    }

    <?php if (!$video['is_completed'] && $video['last_position'] > 10): ?>
        document.getElementById('resumeTimeDisplay').innerText = formatTime(maxPlayedTime);
    <?php else: ?>
        // Start normally
        wrapper.classList.remove('force-controls');
        video.currentTime = maxPlayedTime;
    <?php endif; ?>
});

// Smart Resume Logic
function handleResume(continuePlay) {
    document.getElementById('resumeOverlay').style.display = 'none';
    wrapper.classList.remove('force-controls');
    if (continuePlay) {
        video.currentTime = maxPlayedTime;
    } else {
        video.currentTime = 0;
        maxPlayedTime = 0;
    }
    togglePlay();
}

function replayCompleted() {
    document.getElementById('completionOverlay').style.display = 'none';
    video.currentTime = 0;
    togglePlay();
}

// Controls visibility
function resetControlsTimeout() {
    wrapper.classList.add('force-controls');
    clearTimeout(controlsTimeout);
    if (!video.paused) {
        controlsTimeout = setTimeout(() => {
            wrapper.classList.remove('force-controls');
        }, 3000);
    }
}
wrapper.addEventListener('mousemove', resetControlsTimeout);
wrapper.addEventListener('mouseleave', () => {
    if (!video.paused) wrapper.classList.remove('force-controls');
});

// Play/Pause
function togglePlay() {
    if (video.paused) {
        video.play();
    } else {
        video.pause();
    }
}
playPauseBtn.addEventListener('click', togglePlay);
bigPlayBtn.addEventListener('click', togglePlay);
video.addEventListener('click', togglePlay);

video.addEventListener('play', () => {
    playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
    bigPlayBtn.style.opacity = '0';
    setTimeout(() => bigPlayBtn.style.display = 'none', 300);
    resetControlsTimeout();
});

video.addEventListener('pause', () => {
    playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
    bigPlayBtn.style.display = 'flex';
    setTimeout(() => bigPlayBtn.style.opacity = '1', 10);
    wrapper.classList.add('force-controls');
    
    // Save state
    saveProgressToDB();
});

// Loading / Buffering
video.addEventListener('waiting', () => loadingOverlay.style.display = 'flex');
video.addEventListener('playing', () => loadingOverlay.style.display = 'none');
video.addEventListener('canplay', () => loadingOverlay.style.display = 'none');

// Time Update & Progress
video.addEventListener('loadedmetadata', () => {
    totalTimeEl.innerText = formatTime(video.duration);
});

let lastSavedRealTime = 0;

video.addEventListener('timeupdate', () => {
    if (isNaN(video.duration)) return;
    
    const percent = (video.currentTime / video.duration) * 100;
    progressFilled.style.width = `${percent}%`;
    progressThumb.style.left = `${percent}%`;
    currentTimeEl.innerText = formatTime(video.currentTime);
    
    // Buffer logic
    if (video.buffered.length > 0) {
        const bufferedEnd = video.buffered.end(video.buffered.length - 1);
        const bufferPercent = (bufferedEnd / video.duration) * 100;
        progressBuffered.style.width = `${bufferPercent}%`;
    }

    // Skip tracking & completion logic
    if (!isCompleted) {
        // Enforce skip prevention natively during timeupdate if jumping occurs
        if (!allowSkip && video.currentTime > maxPlayedTime + 1 && !video.seeking) {
             // In case browser bypasses seeking event
             video.currentTime = maxPlayedTime;
        } else {
             maxPlayedTime = Math.max(maxPlayedTime, video.currentTime);
        }

        // Completion Overlay (95%)
        if (percent >= minWatch) {
            isCompleted = true;
            video.pause();
            saveProgressToDB();
            document.getElementById('completionOverlay').style.display = 'flex';
        }

        // Throttle Save DB to every 5 seconds using real time
        const now = Date.now();
        if (now - lastSavedRealTime > 5000) {
            saveProgressToDB();
            lastSavedRealTime = now;
        }
    }
});

video.addEventListener('ended', () => {
    if (!isCompleted) {
        isCompleted = true;
        saveProgressToDB(true); // Pass true to force ended logic
        document.getElementById('completionOverlay').style.display = 'flex';
    }
});

// Seek Bar Interaction
function scrub(e) {
    const scrubTime = (e.offsetX / progressContainer.offsetWidth) * video.duration;
    if (!isCompleted && !allowSkip && scrubTime > maxPlayedTime) {
        showSkipWarning();
        return;
    }
    video.currentTime = scrubTime;
}
let mousedown = false;
progressContainer.addEventListener('click', scrub);
progressContainer.addEventListener('mousemove', (e) => mousedown && scrub(e));
progressContainer.addEventListener('mousedown', () => mousedown = true);
document.addEventListener('mouseup', () => mousedown = false);

// Prevent Seeking via native events if allowed
video.addEventListener('seeking', () => {
    if (!isCompleted && !allowSkip && video.currentTime > maxPlayedTime + 1) {
        video.currentTime = maxPlayedTime;
        showSkipWarning();
    }
});

function showSkipWarning() {
    if (!hasShownSkipWarning) {
        Swal.fire({
            title: 'Skipping Disabled',
            text: 'Please watch the lesson sequentially.',
            icon: 'warning', toast: true, position: 'bottom-end',
            showConfirmButton: false, timer: 3000
        });
        hasShownSkipWarning = true;
        setTimeout(() => hasShownSkipWarning = false, 5000);
    }
}

function saveProgressToDB(isEnded = false) {
    if (video.duration > 0) {
        $.post('watch_video.php?id=<?= $video_id ?>', {
            update_progress: 1,
            current_time: video.currentTime,
            duration: video.duration,
            is_ended: isEnded ? 1 : 0
        });
    }
}

// Forward / Backward 10s
document.getElementById('forwardBtn').addEventListener('click', () => seekRelative(10));
document.getElementById('rewindBtn').addEventListener('click', () => seekRelative(-10));

function seekRelative(sec) {
    let newTime = video.currentTime + sec;
    if (newTime < 0) newTime = 0;
    if (!isCompleted && !allowSkip && newTime > maxPlayedTime) {
        newTime = maxPlayedTime;
        showSkipWarning();
    }
    video.currentTime = newTime;
}

// Volume & Mute
function updateVolume() {
    video.volume = volumeSlider.value;
    if (video.volume === 0) {
        muteBtn.innerHTML = '<i class="fas fa-volume-mute"></i>';
    } else if (video.volume < 0.5) {
        muteBtn.innerHTML = '<i class="fas fa-volume-down"></i>';
    } else {
        muteBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
    }
}
volumeSlider.addEventListener('input', updateVolume);
muteBtn.addEventListener('click', () => {
    if (video.volume > 0) {
        video.dataset.vol = video.volume;
        video.volume = 0;
        volumeSlider.value = 0;
    } else {
        video.volume = video.dataset.vol || 1;
        volumeSlider.value = video.volume;
    }
    updateVolume();
});

// View Modes (Fullscreen, Theater, PiP)
document.getElementById('fullscreenBtn').addEventListener('click', () => {
    if (!document.fullscreenElement) wrapper.requestFullscreen();
    else document.exitFullscreen();
});

document.getElementById('theaterBtn').addEventListener('click', () => {
    wrapper.classList.toggle('theater-mode');
});

document.getElementById('pipBtn').addEventListener('click', async () => {
    if (document.pictureInPictureElement) await document.exitPictureInPicture();
    else if (document.pictureInPictureEnabled) await video.requestPictureInPicture();
});

// Playback Speed
document.querySelectorAll('.speed-opt').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.speed-opt').forEach(o => o.classList.remove('active'));
        this.classList.add('active');
        let speed = parseFloat(this.dataset.speed);
        video.playbackRate = speed;
        document.getElementById('speedIndicator').innerText = speed + 'x';
    });
});

// Quality Switching
document.querySelectorAll('.quality-opt').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.quality-opt').forEach(o => o.classList.remove('active'));
        this.classList.add('active');
        
        let newSrc = this.dataset.src;
        let cTime = video.currentTime;
        let isPaused = video.paused;
        
        video.src = newSrc;
        video.load();
        video.currentTime = cTime;
        if (!isPaused) video.play();
    });
});

// Subtitles Switching
document.querySelectorAll('.cc-opt').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.cc-opt').forEach(o => o.classList.remove('active'));
        this.classList.add('active');
        
        let trackIdx = parseInt(this.dataset.track);
        // Reset all
        for (let i = 0; i < video.textTracks.length; i++) {
            video.textTracks[i].mode = 'hidden';
        }
        // Enable selected
        if (trackIdx >= 0) {
            video.textTracks[trackIdx].mode = 'showing';
        }
    });
});

// Keyboard Shortcuts
window.addEventListener('keydown', function(e) {
    if (document.activeElement.tagName === 'INPUT' || document.activeElement.tagName === 'TEXTAREA') return;
    
    switch(e.code) {
        case 'Space': e.preventDefault(); togglePlay(); break;
        case 'ArrowRight': e.preventDefault(); seekRelative(10); break;
        case 'ArrowLeft': e.preventDefault(); seekRelative(-10); break;
        case 'ArrowUp': 
            e.preventDefault(); 
            volumeSlider.value = Math.min(1, parseFloat(volumeSlider.value) + 0.1); 
            updateVolume(); 
            break;
        case 'ArrowDown': 
            e.preventDefault(); 
            volumeSlider.value = Math.max(0, parseFloat(volumeSlider.value) - 0.1); 
            updateVolume(); 
            break;
        case 'KeyF': e.preventDefault(); 
            if (!document.fullscreenElement) wrapper.requestFullscreen();
            else document.exitFullscreen();
            break;
        case 'KeyM': e.preventDefault(); muteBtn.click(); break;
    }
});

// Global API Helper for Notes/Bookmarks
function postAPI(action, time, text = '') {
    return $.post('/Advanced-Digital-Learning/api/notes_bookmarks.php', {
        action: action, video_id: <?= $video_id ?>, time: Math.floor(time), text: text
    }, null, 'json');
}

// Global seek function used by notes/bookmarks
window.seekTo = function(time) {
    if (!isCompleted && !allowSkip && time > maxPlayedTime) {
        showSkipWarning();
        return;
    }
    video.currentTime = time;
    if (video.paused) togglePlay();
}

// Notes Logic
window.addNote = function() {
    let txt = document.getElementById('noteText').value;
    if (!txt.trim()) return;
    let time = video.currentTime;
    
    postAPI('add_note', time, txt).done(res => {
        if(res.success) {
            document.getElementById('noteText').value = '';
            document.getElementById('noNotesMsg')?.remove();
            let html = `
                <div class="note-item p-2 mb-2 rounded d-flex justify-content-between align-items-start" id="note-${res.id}">
                    <div onclick="seekTo(${Math.floor(time)})">
                        <span class="badge bg-purple-primary mb-1">${formatTime(time)}</span>
                        <p class="mb-0 small fw-bold text-dark">${$('<div>').text(txt).html()}</p>
                    </div>
                    <button class="btn btn-sm text-danger border-0 p-0" onclick="deleteNote(${res.id})"><i class="fas fa-times"></i></button>
                </div>`;
            $('#notesList').append(html);
        }
    });
}
window.deleteNote = function(id) {
    if(confirm('Delete this note?')) {
        postAPI('delete_note', 0).done(res => {
            if(res.success) $('#note-' + id).remove();
        });
        // API requires full params due to strict post logic, fixing call
        $.post('/Advanced-Digital-Learning/api/notes_bookmarks.php', { action: 'delete_note', id: id, video_id: <?= $video_id ?> }, function(res) {
            if(res.success) $('#note-' + id).remove();
        }, 'json');
    }
}

// Bookmarks Logic
window.addBookmark = function() {
    let time = video.currentTime;
    postAPI('add_bookmark', time).done(res => {
        if(res.success) {
            document.getElementById('noBkMsg')?.remove();
            let html = `
                <div class="bookmark-item p-2 mb-2 rounded d-flex justify-content-between align-items-center" id="bk-${res.id}">
                    <div onclick="seekTo(${Math.floor(time)})" class="fw-bold text-dark">
                        <i class="fas fa-play-circle text-purple-primary me-2"></i> Jump to ${formatTime(time)}
                    </div>
                    <button class="btn btn-sm text-danger border-0 p-0" onclick="deleteBookmark(${res.id})"><i class="fas fa-times"></i></button>
                </div>`;
            $('#bookmarksList').append(html);
        }
    });
}
window.deleteBookmark = function(id) {
    if(confirm('Delete bookmark?')) {
        $.post('/Advanced-Digital-Learning/api/notes_bookmarks.php', { action: 'delete_bookmark', id: id, video_id: <?= $video_id ?> }, function(res) {
            if(res.success) $('#bk-' + id).remove();
        }, 'json');
    }
}

<?php endif; ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
