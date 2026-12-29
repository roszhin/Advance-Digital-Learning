<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';

// A pool of reliable, public domain / CC0 MP4 video URLs
$video_pool = [
    'https://www.w3schools.com/html/mov_bbb.mp4',
    'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4',
    'https://media.w3.org/2010/05/sintel/trailer.mp4',
    'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/720/Big_Buck_Bunny_720_10s_1MB.mp4',
    'https://test-videos.co.uk/vids/sintel/mp4/h264/720/Sintel_720_10s_1MB.mp4',
    'https://test-videos.co.uk/vids/tears_of_steel/mp4/h264/720/Tears_of_Steel_720_10s_1MB.mp4',
    'https://test-videos.co.uk/vids/jellyfish/mp4/h264/720/Jellyfish_720_10s_1MB.mp4',
    'https://test-videos.co.uk/vids/bigbuckbunny/mp4/h264/360/Big_Buck_Bunny_360_10s_1MB.mp4',
    'https://test-videos.co.uk/vids/sintel/mp4/h264/360/Sintel_360_10s_1MB.mp4'
];

$courses = $conn->query("SELECT id FROM courses")->fetchAll(PDO::FETCH_ASSOC);

$updated_count = 0;

foreach ($courses as $course) {
    // Get all videos for this course
    $stmt = $conn->prepare("SELECT id FROM videos WHERE course_id = ? ORDER BY video_order ASC");
    $stmt->execute([$course['id']]);
    $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Shuffle the pool for variety in this specific course
    $shuffled_pool = $video_pool;
    shuffle($shuffled_pool);
    
    foreach ($videos as $index => $video) {
        // Pick a URL from the shuffled pool
        // If there are more videos than pool items, it loops back around
        $url = $shuffled_pool[$index % count($shuffled_pool)];
        
        $update_stmt = $conn->prepare("UPDATE videos SET file_path = ? WHERE id = ?");
        $update_stmt->execute([$url, $video['id']]);
        
        $updated_count++;
    }
}

echo "Successfully updated $updated_count video modules with unique cloud URLs.\n";
