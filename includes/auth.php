<?php
/**
 * Session & Role-Based Access Control
 * Two separate session identities:
 *   - Customer: $_SESSION['user_id'], $_SESSION['user_name']
 *   - Admin/Super Admin: $_SESSION['admin_id'], $_SESSION['admin_role']
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------- CUSTOMER ----------
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to continue.');
        redirect(BASE_URL . '/auth/login.php');
    }
}

// ---------- ADMIN / SUPER ADMIN ----------
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function isSuperAdmin() {
    return isAdminLoggedIn() && $_SESSION['admin_role'] === 'superadmin';
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        setFlash('error', 'Please login as admin to continue.');
        redirect(BASE_URL . '/admin/login.php');
    }
}

function requireSuperAdmin() {
    requireAdmin();
    if (!isSuperAdmin()) {
        setFlash('error', 'You do not have permission to access that page.');
        redirect(BASE_URL . '/admin/dashboard.php');
    }
}
