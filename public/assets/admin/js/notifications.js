'use strict';

// Global notification functions
window.markAsRead = function (notificationId) {
    const route = `/admin/notifications/${notificationId}/mark-read`;
    const formData = new FormData();

    sendRequest(route, 'POST', formData).then((response) => {
        if (response.success) {
            // Handle dropdown notifications
            const $dropdownNotification = $(`#notifications-list [data-notification-id="${notificationId}"]`);
            if ($dropdownNotification.length) {
                $dropdownNotification.fadeOut(300, function () {
                    $(this).remove();

                    // Check if there are any notifications left
                    const remainingNotifications = $('#notifications-list .dropdown-notifications-item').length;
                    if (remainingNotifications === 0) {
                        $('#notifications-list').html('<li class="list-group-item text-center py-3"><div class="text-muted">No unread notifications</div></li>');
                    }
                });
            }

            // Handle index page notifications
            const $indexNotification = $(`.notification-item[data-notification-id="${notificationId}"]`);
            if ($indexNotification.length) {
                $indexNotification.addClass('opacity-75 border-success').removeClass('border-warning');

                $indexNotification.find('.mark-read-btn').remove();

                $indexNotification.find('.badge')
                    .html('<i class="ti ti-check-circle ti-xs me-1"></i>Read')
                    .removeClass('bg-label-warning')
                    .addClass('bg-label-success');

                $indexNotification.find('h6')
                    .removeClass('text-dark')
                    .addClass('text-muted');

                $indexNotification.find('.avatar-initial')
                    .removeClass('bg-label-warning')
                    .addClass('bg-label-success');

                // Add read info
                const $metaSection = $indexNotification.find('.d-flex.justify-content-between.align-items-center');
                if ($metaSection.length) {
                    $metaSection.append('<small class="text-success fw-medium"><i class="ti ti-check ti-xs me-1"></i>Read just now</small>');
                }
            }

            // Reload unread count
            if (typeof window.loadUnreadCount === 'function') {
                window.loadUnreadCount();
            }


        }
    });
}

window.markAllAsRead = function () {
    const route = '/admin/notifications/mark-all-read';
    const formData = new FormData();

    sendRequest(route, 'POST', formData).then(async (response) => {
        if (response.success) {
            // Handle dropdown notifications
            const $dropdownNotifications = $('#notifications-list .dropdown-notifications-item');
            if ($dropdownNotifications.length > 0) {
                $dropdownNotifications.fadeOut(300, function () {
                    // After all notifications are faded out, show the empty message
                    if ($('#notifications-list .dropdown-notifications-item').length === 0) {
                        $('#notifications-list').html('<li class="list-group-item text-center py-3"><div class="text-muted">No unread notifications</div></li>');
                    }
                });
            }

            // Handle index page notifications
            const $indexNotifications = $('.notification-item');
            if ($indexNotifications.length > 0) {
                $indexNotifications.each(function () {
                    const $item = $(this);
                    $item.addClass('opacity-75');
                    $item.find('.mark-read-btn').remove();
                    $item.find('.badge')
                        .text('Read')
                        .removeClass('bg-label-warning')
                        .addClass('bg-label-success');
                });
            }

            // Show success message with SweetAlert if on index page
            if (document.getElementById('notifications-container')) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    customClass: {
                        confirmButton: 'btn btn-success waves-effect waves-light'
                    },
                    buttonsStyling: false
                });
            }

            // Reload unread count
            await window.loadUnreadCount();
        }
    });
}

// Global function for deleting notification
window.deleteNotification = function (notificationId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to recover this notification!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        customClass: {
            confirmButton: 'btn btn-primary me-3 waves-effect waves-light',
            cancelButton: 'btn btn-label-secondary waves-effect waves-light'
        },
        buttonsStyling: false
    }).then(function (result) {
        if (result.value) {
            const route = `/admin/notifications/${notificationId}/delete`;
            const formData = new FormData();

            sendRequest(route, 'POST', formData).then((response) => {
                if (response.success) {
                    // Remove the notification item
                    const $notificationItem = $(`[data-notification-id="${notificationId}"]`);
                    if ($notificationItem.length) {
                        $notificationItem.fadeOut(300, function () {
                            $(this).remove();
                        });
                    }

                    // Show success message with SweetAlert
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: response.message,
                        customClass: {
                            confirmButton: 'btn btn-success waves-effect waves-light'
                        },
                        buttonsStyling: false
                    });



                    // Reload unread count
                    if (typeof window.loadUnreadCount === 'function') {
                        window.loadUnreadCount();
                    }
                }
            });
        }
    });
}

// Notification dropdown functionality
$(document).ready(function () {
    const notificationDropdown = document.querySelector('.dropdown-notifications');
    const notificationsList = document.getElementById('notifications-list');
    const notificationBadge = document.getElementById('notification-badge');

    if (notificationDropdown && notificationsList && notificationBadge) {
        // Make loadUnreadCount globally accessible
        window.loadUnreadCount = function () {
            const route = '/admin/notifications/unread-count';

            sendRequest(route, 'GET').then((response) => {
                if (response.success) {
                    const count = response.unread_count;
                    // Show red dot instead of number
                    notificationBadge.textContent = '';
                    notificationBadge.style.display = count > 0 ? 'inline' : 'none';
                }
            });
        }

        // Load unread count
        window.loadUnreadCount();

        // Load notifications when dropdown is shown
        notificationDropdown.addEventListener('show.bs.dropdown', function () {
            loadRecentNotifications();
        });

        // Mark all as read functionality is handled in the index page section

        function loadRecentNotifications() {
            const route = '/admin/notifications/recent?limit=5&unread_only=1';

            sendRequest(route, 'GET').then((response) => {
                if (response.success) {
                    displayNotifications(response.html);
                }
            }).catch(() => {
                notificationsList.innerHTML = '<li class="list-group-item text-center py-3"><div class="text-muted">Error loading notifications</div></li>';
            });
        }

        function displayNotifications(html) {
            notificationsList.innerHTML = html;
        }

        // Auto-refresh notifications every 30 seconds
        setInterval(window.loadUnreadCount, 30000);
    }
});

// Notifications Index Page Functionality
$(document).ready(function () {
    // Check if we're on the notifications index page
    if (document.getElementById('notifications-container')) {
        // routes
        const MARK_READ_ROUTE = '/admin/notifications/_ID_/mark-read';
        const MARK_ALL_READ_ROUTE = '/admin/notifications/mark-all-read';
        const DELETE_ROUTE = '/admin/notifications/_ID_/delete';

        // elements
        const MARK_READ_BUTTON = '.mark-read-btn';
        const DELETE_BUTTON = '.delete-notification-btn';
        const MARK_ALL_READ_BUTTON = '.mark-all-read-btn';
        const NOTIFICATIONS_CONTAINER = '#notifications-container';

        // Check if the button exists before binding the event
        $(document).on('click', MARK_ALL_READ_BUTTON, function () {
            markAllAsRead();
        });

        // Event delegation for mark as read buttons
        $(document).on('click', MARK_READ_BUTTON, function (e) {
            e.preventDefault();
            e.stopPropagation();

            const notificationId = $(this).data('notification-id');
            if (notificationId) {
                markAsRead(notificationId);
            }
        });

        // Event delegation for delete buttons
        $(document).on('click', DELETE_BUTTON, function (e) {
            e.preventDefault();
            e.stopPropagation();

            const notificationId = $(this).data('notification-id');
            if (notificationId) {
                deleteNotification(notificationId);
            }
        });


    }
});
