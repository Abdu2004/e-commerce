<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
session_destroy();

session_start();
setFlash('success', 'You have been logged out.');
header('Location: ' . BASE_URL . '/auth/login.php');
exit();
