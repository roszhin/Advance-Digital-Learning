<?php
/**
 * Superhero Demo Content Generator
 * Populates 20 courses, 100 videos, 100 quizzes, and 1000 questions.
 */
require_once __DIR__ . '/../config/database.php';

echo "Starting content generation...\n";

// 1. Ensure faculty exists
$faculty_id = 3; // Prof. Dummy from previous DB dump

// 2. Ensure Category exists
$cat_name = "Superhero Tech";
$cat = $conn->prepare("SELECT id FROM categories WHERE name = ?");
$cat->execute([$cat_name]);
$category = $cat->fetch();

if (!$category) {
    $conn->prepare("INSERT INTO categories (name) VALUES (?)")->execute([$cat_name]);
    $category_id = $conn->lastInsertId();
} else {
    $category_id = $category['id'];
}

$themes = [
    "Advanced Web Swinging Physics", "Billionaire Tech Engineering", "Kryptonian Energy Systems",
    "Amazonian Combat Strategy", "Wakandan Vibranium Application", "Asgardian Astrophysics",
    "Bat-Gadget Prototyping", "Gamma Radiation Safety", "Sorcerer Supreme Mysticism",
    "Speed Force Mechanics", "Atlantean Marine Biology", "Green Lantern Ring Constructs",
    "Stark Industries AI Integration", "X-Gene Mutation Analysis", "S.H.I.E.L.D Espionage Tactics",
    "Quantum Realm Navigation", "Symbiote Bonding Biology", "Pym Particle Scaling",
    "Cyborg Neural Networking", "Cosmic Cube Energy Dynamics"
];

$conn->beginTransaction();

try {
    foreach ($themes as $i => $title) {
        echo "Generating Course: $title\n";
        
        // INSERT COURSE
        $stmt = $conn->prepare("INSERT INTO courses (title, description, category_id, faculty_id, difficulty, thumbnail) VALUES (?, ?, ?, ?, ?, ?)");
        $desc = "Dive deep into the mechanics of $title. This course covers everything from basic principles to advanced combat-ready applications. Perfect for aspiring heroes.";
        $stmt->execute([
            $title, 
            $desc, 
            $category_id, 
            $faculty_id, 
            ['Beginner','Intermediate','Advanced'][array_rand(['Beginner','Intermediate','Advanced'])], 
            'default-course.jpg'
        ]);
        $course_id = $conn->lastInsertId();
        
        // INSERT 5 VIDEOS
        for ($v = 1; $v <= 5; $v++) {
            $v_stmt = $conn->prepare("INSERT INTO videos (course_id, title, description, duration, file_path, video_order) VALUES (?, ?, ?, ?, ?, ?)");
            $v_title = "Module $v: Fundamentals of $title";
            $v_desc = "Learn the essential theories and practical applications for Module $v.";
            $v_stmt->execute([
                $course_id,
                $v_title,
                $v_desc,
                rand(300, 1200),
                'dummy.mp4',
                $v
            ]);
            $video_id = $conn->lastInsertId();
            
            // INSERT QUIZ
            $conn->prepare("INSERT INTO quizzes (video_id) VALUES (?)")->execute([$video_id]);
            $quiz_id = $conn->lastInsertId();
            
            // INSERT 10 QUESTIONS
            for ($q = 1; $q <= 10; $q++) {
                $q_stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, difficulty, explanation, marks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $options = ['A', 'B', 'C', 'D'];
                $correct = $options[array_rand($options)];
                
                $q_stmt->execute([
                    $quiz_id,
                    "Question $q: What is the primary focus of $v_title?",
                    "Option A for Q$q",
                    "Option B for Q$q",
                    "Option C for Q$q",
                    "Option D for Q$q",
                    $correct,
                    ['Easy','Medium','Hard'][array_rand(['Easy','Medium','Hard'])],
                    "Because it is the foundation of $title.",
                    1
                ]);
            }
        }
    }
    $conn->commit();
    echo "SUCCESS: 20 Courses, 100 Videos, 100 Quizzes, and 1000 Questions generated successfully!\n";
} catch (Exception $e) {
    $conn->rollBack();
    echo "FAILED: " . $e->getMessage() . "\n";
}
