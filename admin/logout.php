<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_role']);
session_destroy();

session_start();
setFlash('success', 'You have been logged out.');
header('Location: ' . BASE_URL . '/admin/login.php');
exit();
