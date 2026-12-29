<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';
echo "VIDEOS\n";
print_r($conn->query("SHOW COLUMNS FROM videos")->fetchAll(PDO::FETCH_ASSOC));
echo "\nQUESTIONS\n";
print_r($conn->query("SHOW COLUMNS FROM questions")->fetchAll(PDO::FETCH_ASSOC));
