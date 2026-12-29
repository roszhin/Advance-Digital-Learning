<?php
require_once __DIR__ . '/config/session.php';
session_destroy();
redirect('/Advanced-Digital-Learning/login.php');
?>
