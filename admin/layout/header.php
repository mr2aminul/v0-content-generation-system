<?php
/**
 * Admin Header Layout
 */
?>
<header class="admin-header">
    <div class="header-brand"><?php echo APP_NAME; ?></div>
    <div class="header-user">
        <span class="header-user-name">Admin</span>
        <a href="<?php echo BASE_URL; ?>/admin/logout" class="logout-btn">Logout</a>
    </div>
</header>
