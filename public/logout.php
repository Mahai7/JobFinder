<?php
require_once '../includes/config.php';
require_once '../includes/Auth.php';

$auth = new Auth();
$auth->logout();

// Redirect to home page
header('Location: index.php');
exit();
