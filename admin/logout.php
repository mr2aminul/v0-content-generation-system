<?php
/**
 * Admin Logout
 */

Security::logActivity('admin_logout', []);
session_destroy();
redirect(BASE_URL . '/admin/login');
?>
