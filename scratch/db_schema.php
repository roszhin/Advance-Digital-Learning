<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';
$tables = ['quiz_results', 'course_reviews'];
foreach($tables as $t) {
    echo "TABLE: $t\n";
    $stmt = $conn->query("SHOW COLUMNS FROM $t");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "\n";
}
