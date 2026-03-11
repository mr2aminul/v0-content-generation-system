<?php
/**
 * Admin Sidebar Layout
 */

$currentPage = getCurrentPage();
?>
<aside class="admin-sidebar">
    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="<?php echo ADMIN_URL; ?>" class="<?php echo $currentPage === '' || $currentPage === 'index.php' ? 'active' : ''; ?>">
                <span class="sidebar-menu-icon">📊</span>
                Dashboard
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?php echo ADMIN_URL; ?>/templates" class="<?php echo $currentPage === 'templates' ? 'active' : ''; ?>">
                <span class="sidebar-menu-icon">📋</span>
                Templates
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?php echo ADMIN_URL; ?>/categories" class="<?php echo $currentPage === 'categories' ? 'active' : ''; ?>">
                <span class="sidebar-menu-icon">📂</span>
                Categories
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="<?php echo ADMIN_URL; ?>/fields-editor" class="<?php echo $currentPage === 'fields-editor' ? 'active' : ''; ?>">
                <span class="sidebar-menu-icon">🎯</span>
                Field Editor
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="#" class="">
                <span class="sidebar-menu-icon">📊</span>
                Analytics
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="#" class="">
                <span class="sidebar-menu-icon">⚙️</span>
                Settings
            </a>
        </li>
    </ul>
</aside>
