<div class="notification-dropdown" style="position:relative;">
    <button id="notification-bell" style="background:none;border:none;cursor:pointer;padding:8px;border-radius:50%;position:relative;">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        <span id="unread-count" style="position:absolute;top:-5px;right:-5px;background:#dc2626;color:white;font-size:12px;border-radius:50%;width:18px;height:18px;display:none;align-items:center;justify-content:center;"></span>
    </button>
    <div id="notification-dropdown" style="display:none;position:absolute;top:40px;right:0;background:white;border:1px solid #e5e7eb;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);width:300px;max-width:90vw;max-height:400px;overflow-y:auto;z-index:1000;">
        <div style="padding:12px;border-bottom:1px solid #e5e7eb;font-weight:600;">التنبيهات</div>
        <div id="notification-list" style="padding:8px;max-height:300px;overflow-y:auto;"></div>
        <div style="padding:8px;border-top:1px solid #e5e7eb;text-align:center;">
            <button id="mark-all-read" style="background:none;border:none;color:#4338ca;cursor:pointer;font-size:14px;">تعليم الكل كمقروء</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notificationBell = document.getElementById('notification-bell');
    const notificationDropdown = document.getElementById('notification-dropdown');
    const notificationList = document.getElementById('notification-list');
    const unreadCount = document.getElementById('unread-count');
    const markAllRead = document.getElementById('mark-all-read');

    // Toggle notification dropdown
    notificationBell.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationDropdown.style.display = notificationDropdown.style.display === 'block' ? 'none' : 'block';
        if (notificationDropdown.style.display === 'block') {
            loadNotifications();
        }
        
        // Adjust position to prevent overflow
        if (notificationDropdown.style.display === 'block') {
            adjustDropdownPosition();
        }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!notificationBell.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.style.display = 'none';
        }
    });

    // Adjust dropdown position to prevent overflow
    function adjustDropdownPosition() {
        const rect = notificationDropdown.getBoundingClientRect();
        const viewportWidth = window.innerWidth;
        
        // If dropdown overflows to the left, adjust its position
        if (rect.left < 0) {
            notificationDropdown.style.left = '0';
            notificationDropdown.style.right = 'auto';
        }
        
        // If dropdown overflows to the right, adjust its position
        if (rect.right > viewportWidth) {
            notificationDropdown.style.left = 'auto';
            notificationDropdown.style.right = '0';
        }
        
        // Ensure dropdown doesn't exceed viewport width
        if (rect.width > viewportWidth * 0.9) {
            notificationDropdown.style.width = viewportWidth * 0.9 + 'px';
        }
    }

    // Load notifications
    function loadNotifications() {
        fetch('/api/v1/alerts', {
            credentials: 'include'
        })
            .then(response => response.json())
            .then(alerts => {
                notificationList.innerHTML = '';
                if (alerts.length === 0) {
                    notificationList.innerHTML = '<div style="padding:12px;text-align:center;color:#6b7280;">لا توجد تنبيهات</div>';
                } else {
                    alerts.forEach(alert => {
                        const alertElement = document.createElement('div');
                        alertElement.style.padding = '12px';
                        alertElement.style.borderBottom = '1px solid #e5e7eb';
                        alertElement.innerHTML = `
                            <div style="font-weight:600;">${alert.title ?? alert.message}</div>
                            <div style="font-size:12px;color:#6b7280;margin-top:4px;">${new Date(alert.created_at).toLocaleString('ar-SA')}</div>
                        `;
                        notificationList.appendChild(alertElement);
                    });
                }
            })
            .catch(error => console.error('Error loading notifications:', error));
    }

    // Update unread count
    function updateUnreadCount() {
        fetch('/api/v1/alerts/unread-count', {
            credentials: 'include'
        })
            .then(response => response.json())
            .then(data => {
                if (data.count > 0) {
                    unreadCount.textContent = data.count;
                    unreadCount.style.display = 'flex';
                } else {
                    unreadCount.style.display = 'none';
                }
            })
            .catch(error => console.error('Error updating unread count:', error));
    }

    // Mark all as read
    markAllRead.addEventListener('click', function() {
        fetch('/api/v1/alerts/mark-all-read', {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            credentials: 'include'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateUnreadCount();
                loadNotifications();
            }
        })
        .catch(error => console.error('Error marking all as read:', error));
    });

    // Initialize
    updateUnreadCount();
    setInterval(updateUnreadCount, 30000); // Update every 30 seconds
    
    // Adjust position on window resize
    window.addEventListener('resize', function() {
        if (notificationDropdown.style.display === 'block') {
            adjustDropdownPosition();
        }
    });
});
</script>