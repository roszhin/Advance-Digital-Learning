<?php
/**
 * Database Migrations
 * Auto-creates required tables if they don't exist.
 * Called from header.php on every page load (uses fast SHOW TABLES check).
 */

function runMigrations($conn) {
    // Check if course_reviews table exists with the CORRECT schema
    $result = $conn->query("SHOW TABLES LIKE 'course_reviews'");
    if ($result->rowCount() === 0) {
        $conn->exec("
            CREATE TABLE course_reviews (
                review_id INT AUTO_INCREMENT PRIMARY KEY,
                course_id INT NOT NULL,
                student_id INT NOT NULL,
                faculty_id INT DEFAULT NULL,
                rating INT NOT NULL,
                experience ENUM('Excellent','Very Good','Good','Average','Poor') NOT NULL,
                liked_most TEXT NOT NULL,
                learning_difficulty TEXT NOT NULL,
                improvement_areas JSON NOT NULL,
                recommendation ENUM('Yes','Maybe','No') NOT NULL DEFAULT 'Maybe',
                additional_feedback TEXT,
                review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
                FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE SET NULL,
                UNIQUE KEY unique_review (student_id, course_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    } else {
        // Check if schema has been updated (check for 'experience' column)
        $cols = $conn->query("SHOW COLUMNS FROM course_reviews LIKE 'experience'");
        if ($cols->rowCount() === 0) {
            // Old schema detected, recreate table
            $conn->exec("DROP TABLE course_reviews");
            $conn->exec("
                CREATE TABLE course_reviews (
                    review_id INT AUTO_INCREMENT PRIMARY KEY,
                    course_id INT NOT NULL,
                    student_id INT NOT NULL,
                    faculty_id INT DEFAULT NULL,
                    rating INT NOT NULL,
                    experience ENUM('Excellent','Very Good','Good','Average','Poor') NOT NULL,
                    liked_most TEXT NOT NULL,
                    learning_difficulty TEXT NOT NULL,
                    improvement_areas JSON NOT NULL,
                    recommendation ENUM('Yes','Maybe','No') NOT NULL DEFAULT 'Maybe',
                    additional_feedback TEXT,
                    review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
                    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
                    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE SET NULL,
                    UNIQUE KEY unique_review (student_id, course_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }
    }

    // 1. student_learning_sessions (Track login sessions and engagement)
    $res = $conn->query("SHOW TABLES LIKE 'student_learning_sessions'");
    if ($res->rowCount() === 0) {
        $conn->exec("
            CREATE TABLE student_learning_sessions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                login_time DATETIME NOT NULL,
                last_activity DATETIME NOT NULL,
                duration_seconds INT DEFAULT 0,
                active_period ENUM('Morning', 'Afternoon', 'Evening', 'Night'),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    // 2. student_module_progress (Track time spent per module)
    $res = $conn->query("SHOW TABLES LIKE 'student_module_progress'");
    if ($res->rowCount() === 0) {
        $conn->exec("
            CREATE TABLE student_module_progress (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                course_id INT NOT NULL,
                module_type ENUM('video', 'quiz') NOT NULL,
                module_id INT NOT NULL,
                start_time DATETIME NOT NULL,
                end_time DATETIME NULL,
                duration_seconds INT DEFAULT 0,
                FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    // 3. student_video_tracking (Track detailed video engagement)
    $res = $conn->query("SHOW TABLES LIKE 'student_video_tracking'");
    if ($res->rowCount() === 0) {
        $conn->exec("
            CREATE TABLE student_video_tracking (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                video_id INT NOT NULL,
                course_id INT NOT NULL,
                pause_count INT DEFAULT 0,
                replay_count INT DEFAULT 0,
                skip_count INT DEFAULT 0,
                watch_percentage FLOAT DEFAULT 0,
                started_at DATETIME NOT NULL,
                completed_at DATETIME NULL,
                FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE,
                FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    // 4. student_quiz_analytics (Track detailed quiz behaviour)
    $res = $conn->query("SHOW TABLES LIKE 'student_quiz_analytics'");
    if ($res->rowCount() === 0) {
        $conn->exec("
            CREATE TABLE student_quiz_analytics (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                quiz_id INT NOT NULL,
                course_id INT NOT NULL,
                attempt_number INT NOT NULL DEFAULT 1,
                score_percentage FLOAT NOT NULL,
                time_taken_seconds INT NOT NULL,
                questions_correct INT NOT NULL,
                questions_wrong INT NOT NULL,
                questions_skipped INT NOT NULL DEFAULT 0,
                is_passed BOOLEAN DEFAULT FALSE,
                attempt_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
                FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    // 5. User Theme Column & System Appearance Settings
    $col_check = $conn->query("SHOW COLUMNS FROM users LIKE 'theme'");
    if ($col_check->rowCount() === 0) {
        $conn->exec("ALTER TABLE users ADD COLUMN theme VARCHAR(20) DEFAULT 'system'");
    }

    $conn->exec("
        INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES 
        ('allow_theme_selection', '1'),
        ('allow_dark_mode', '1'),
        ('default_theme', 'system')
    ");
}
