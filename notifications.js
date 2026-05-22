/**
 * Notification System - Shared JS
 * Used by both client (index.php) and admin (admin.php)
 */

(function () {
    const POLL_INTERVAL = 30000; // 30 seconds
    const TOAST_DURATION = 4500;
    let lastUnreadCount = -1;
    let lastNotifIds = new Set();

    // ---- Init ----
    document.addEventListener('DOMContentLoaded', function () {
        setupBellToggle();
        setupOverlay();
        setupMarkAll();
        fetchNotifications(true);
        setInterval(function () { fetchNotifications(false); }, POLL_INTERVAL);
    });

    // ---- Bell Toggle ----
    function setupBellToggle() {
        var bell = document.getElementById('notif-bell');
        if (!bell) return;
        bell.addEventListener('click', function (e) {
            e.stopPropagation();
            var dropdown = document.getElementById('notif-dropdown');
            var overlay = document.getElementById('notif-overlay');
            var isOpen = dropdown.classList.contains('open');
            if (isOpen) {
                dropdown.classList.remove('open');
                overlay.classList.remove('active');
            } else {
                dropdown.classList.add('open');
                overlay.classList.add('active');
            }
        });
    }

    // ---- Click outside to close ----
    function setupOverlay() {
        var overlay = document.getElementById('notif-overlay');
        if (!overlay) return;
        overlay.addEventListener('click', function () {
            document.getElementById('notif-dropdown').classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    // ---- Mark All Read ----
    function setupMarkAll() {
        var btn = document.getElementById('notif-mark-all');
        if (!btn) return;
        btn.addEventListener('click', function () {
            fetch('actions/notifications.php?action=mark_all_read', { method: 'POST' })
                .then(function (r) { return r.json(); })
                .then(function () {
                    var items = document.querySelectorAll('.notif-item.unread');
                    items.forEach(function (item) { item.classList.remove('unread'); });
                    updateBadge(0);
                });
        });
    }

    // ---- Fetch Notifications ----
    function fetchNotifications(isInitial) {
        fetch('actions/notifications.php?action=fetch')
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) return;
                renderNotifications(data.notifications);
                updateBadge(data.unread_count);

                // Show toasts for NEW unread notifications (not on initial load)
                if (!isInitial && data.notifications) {
                    data.notifications.forEach(function (n) {
                        if (!n.is_read && !lastNotifIds.has(n.notif_id)) {
                            showToast(n.icon, n.title, n.message);
                        }
                    });
                }

                // Update known IDs
                lastNotifIds = new Set();
                if (data.notifications) {
                    data.notifications.forEach(function (n) {
                        lastNotifIds.add(n.notif_id);
                    });
                }

                // Show toasts on first load for recent unread (max 2)
                if (isInitial && data.notifications) {
                    var unread = data.notifications.filter(function (n) { return !parseInt(n.is_read); });
                    var recent = unread.slice(0, 2);
                    recent.forEach(function (n, i) {
                        setTimeout(function () {
                            showToast(n.icon, n.title, n.message);
                        }, 600 + (i * 800));
                    });
                }
            })
            .catch(function () { });
    }

    // ---- Render Dropdown ----
    function renderNotifications(notifications) {
        var list = document.getElementById('notif-list');
        if (!list) return;

        if (!notifications || notifications.length === 0) {
            list.innerHTML =
                '<div class="notif-empty">' +
                '<span class="notif-empty-icon">🔔</span>' +
                '<span class="notif-empty-text">Aucune notification</span>' +
                '</div>';
            return;
        }

        var html = '';
        notifications.forEach(function (n) {
            var isUnread = !parseInt(n.is_read);
            var timeAgo = getTimeAgo(n.created_at);
            html +=
                '<div class="notif-item ' + (isUnread ? 'unread' : '') + '" data-id="' + n.notif_id + '" onclick="markNotifRead(this, ' + n.notif_id + ')">' +
                '<div class="notif-icon">' + (n.icon || '🔔') + '</div>' +
                '<div class="notif-content">' +
                '<div class="notif-title">' + escapeHtml(n.title) + '</div>' +
                '<div class="notif-message">' + escapeHtml(n.message || '') + '</div>' +
                '<div class="notif-time">' + timeAgo + '</div>' +
                '</div>' +
                '</div>';
        });
        list.innerHTML = html;
    }

    // ---- Update Badge ----
    function updateBadge(count) {
        var badge = document.getElementById('notif-badge');
        if (!badge) return;
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.classList.add('visible');
            if (count !== lastUnreadCount && lastUnreadCount !== -1) {
                badge.classList.add('pulse');
            }
        } else {
            badge.classList.remove('visible', 'pulse');
        }
        lastUnreadCount = count;
    }

    // ---- Mark Single Read ----
    window.markNotifRead = function (el, id) {
        if (!el.classList.contains('unread')) return;
        el.classList.remove('unread');
        fetch('actions/notifications.php?action=mark_read&id=' + id, { method: 'POST' })
            .then(function (r) { return r.json(); })
            .then(function () {
                var badge = document.getElementById('notif-badge');
                if (badge) {
                    var current = parseInt(badge.textContent) || 0;
                    updateBadge(Math.max(0, current - 1));
                }
            });
    };

    // ---- Toast System ----
    function showToast(icon, title, message, type) {
        var container = document.getElementById('toast-container');
        if (!container) return;

        var toast = document.createElement('div');
        toast.className = 'toast' + (type ? ' toast-' + type : '');
        toast.innerHTML =
            '<span class="toast-icon">' + (icon || '🔔') + '</span>' +
            '<div class="toast-body">' +
            '<div class="toast-title">' + escapeHtml(title) + '</div>' +
            '<div class="toast-message">' + escapeHtml(message || '') + '</div>' +
            '</div>' +
            '<button class="toast-close" onclick="this.parentElement.classList.add(\'toast-exit\'); setTimeout(function(){this.remove()}.bind(this.parentElement), 300)">×</button>' +
            '<div class="toast-progress"></div>';

        container.appendChild(toast);

        // Auto-dismiss
        setTimeout(function () {
            if (toast.parentElement) {
                toast.classList.add('toast-exit');
                setTimeout(function () { toast.remove(); }, 300);
            }
        }, TOAST_DURATION);
    }

    // ---- Helpers ----
    function escapeHtml(str) {
        if (!str) return '';
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function getTimeAgo(dateStr) {
        if (!dateStr) return '';
        var now = new Date();
        var date = new Date(dateStr);
        var diff = Math.floor((now - date) / 1000);

        if (diff < 60) return "À l'instant";
        if (diff < 3600) return Math.floor(diff / 60) + ' min';
        if (diff < 86400) return Math.floor(diff / 3600) + ' h';
        if (diff < 604800) return Math.floor(diff / 86400) + ' j';
        return Math.floor(diff / 604800) + ' sem';
    }
})();
