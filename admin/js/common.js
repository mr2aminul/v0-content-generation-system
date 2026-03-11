/**
 * Common Admin JavaScript
 */

// API Helper
async function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };

    if (data) {
        options.body = JSON.stringify(data);
    }

    const response = await fetch(endpoint, options);
    return response.json();
}

// Show alert
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.admin-main') || document.body;
    container.insertBefore(alertDiv, container.firstChild);

    setTimeout(() => alertDiv.remove(), 5000);
}

// Confirm dialog
function confirmAction(message) {
    return confirm(message);
}

// Format date
function formatDate(dateString, format = 'short') {
    const date = new Date(dateString);
    
    if (format === 'short') {
        return date.toLocaleDateString();
    } else if (format === 'full') {
        return date.toLocaleString();
    }
    
    return date.toString();
}

// Truncate string
function truncateString(string, length = 50) {
    if (string.length <= length) {
        return string;
    }
    return string.substring(0, length) + '...';
}

// Copy to clipboard
async function copyToClipboard(text) {
    try {
        await navigator.clipboard.writeText(text);
        showAlert('Copied to clipboard', 'success');
    } catch (err) {
        console.error('Failed to copy:', err);
    }
}

// Local storage helpers
const Storage = {
    set: (key, value) => localStorage.setItem(key, JSON.stringify(value)),
    get: (key) => {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    },
    remove: (key) => localStorage.removeItem(key),
    clear: () => localStorage.clear()
};

// Initialize page
document.addEventListener('DOMContentLoaded', () => {
    // Activate current page link
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-menu-item a').forEach(link => {
        if (link.href === currentPath || link.pathname === currentPath) {
            link.classList.add('active');
        }
    });
});
