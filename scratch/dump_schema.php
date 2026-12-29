<?php
require 'c:/xampp/htdocs/Advanced-Digital-Learning/config/database.php';
$schema = [];
$tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    $columns = $conn->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
    $schema[$table] = $columns;
}
file_put_contents('c:/xampp/htdocs/Advanced-Digital-Learning/scratch/schema_dump.json', json_encode($schema, JSON_PRETTY_PRINT));
echo "Schema dumped successfully.";
?>
