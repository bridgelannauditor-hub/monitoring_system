$(document).ready(function() {
    // Load notifications
    loadNotifications();
    
    // Auto-refresh notifications every 30 seconds
    setInterval(loadNotifications, 30000);
    
    // Initialize DataTables
    if ($.fn.DataTable) {
        $('.datatable').DataTable({
            pageLength: 25,
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search..."
            }
        });
    }
    
    // Form validation
    $('form').on('submit', function(e) {
        let isValid = true;
        $(this).find('[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
});

function loadNotifications() {
    $.get('../api/notifications.php', function(data) {
        if (data.notifications) {
            let html = '';
            if (data.notifications.length === 0) {
                html = '<div class="text-center text-muted p-3">No notifications</div>';
            } else {
                data.notifications.forEach(function(notif) {
                    html += `
                        <div class="notification-item ${!notif.is_read ? 'unread' : ''}" onclick="markAsRead(${notif.notif_id})">
                            <strong>${notif.title}</strong><br>
                            <small>${notif.message}</small><br>
                            <small class="text-muted">${formatDate(notif.created_at)}</small>
                        </div>
                    `;
                });
            }
            $('#notificationsList').html(html);
            
            // Update badge
            if (data.unread_count > 0) {
                $('.fa-bell').next('.badge').remove();
                $('.fa-bell').parent().append(`<span class="badge bg-danger">${data.unread_count}</span>`);
            }
        }
    });
}

function markAsRead(notifId) {
    $.post('../api/notifications.php', { mark_read: notifId }, function() {
        loadNotifications();
    });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    
    if (diff < 3600000) {
        return Math.floor(diff / 60000) + ' minutes ago';
    } else if (diff < 86400000) {
        return Math.floor(diff / 3600000) + ' hours ago';
    } else {
        return date.toLocaleDateString();
    }
}

// Mobile sidebar toggle
$('#sidebarToggle').on('click', function() {
    $('.sidebar').toggleClass('show');
});