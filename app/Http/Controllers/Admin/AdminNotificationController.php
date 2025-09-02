<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin Notification Controller
 *
 * Handles all admin notification operations using the existing
 * notification system where user_id is null for admin notifications.
 *
 * @package App\Http\Controllers\Admin
 * @author TechExcepted
 * @since 1.0.0
 */
class AdminNotificationController extends Controller
{
    /**
     * @var NotificationService $notificationService
     */
    private NotificationService $notificationService;

    /**
     * Constructor
     *
     * Initializes the AdminNotificationController with required dependencies.
     *
     * @param NotificationService $notificationService Service for notification operations
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of admin notifications
     *
     * Shows all notifications for administrators
     * with pagination and filtering options.
     * Handles both full page requests and AJAX requests.
     *
     * @param Request $request
     * @return View|string The notifications index view or HTML fragment
     */
    public function index(Request $request): View|string
    {
        $perPage = $request->get('per_page', 10);

        $notifications = $this->notificationService->getAdminNotificationsPaginated(null, $perPage);

        // If AJAX request, return only the notifications HTML
        if ($request->ajax()) {
            return view('admin.notifications.partials.notifications-list', compact('notifications'))->render();
        }

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Get unread notifications count for AJAX requests
     *
     * Returns the count of unread notifications for
     * administrators.
     *
     * @return JsonResponse JSON response with unread count
     */
    public function getUnreadCount(): JsonResponse
    {
        $unreadCount = $this->notificationService->getUnreadAdminNotificationsCount();

        return $this->returnJsonResponse('Unread count fetched successfully', [
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Get recent notifications for AJAX requests
     *
     * Returns recent notifications for administrators
     * with a configurable limit.
     *
     * @param Request $request
     * @return JsonResponse JSON response with recent notifications
     */
    public function getRecentNotifications(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 5);
        $unreadOnly = $request->get('unread_only', false);

        if ($unreadOnly) {
            $notifications = $this->notificationService->getRecentUnreadAdminNotifications($limit);
        } else {
            $notifications = $this->notificationService->getRecentAdminNotifications($limit);
        }

        $html = view('admin.layouts.partials.notification-dropdown-item', compact('notifications'))->render();

        return $this->returnJsonResponse(
            'Recent notifications fetched successfully',
            [
                'html' => $html,
            ]
        );
    }

    /**
     * Mark a specific notification as read
     *
     * Marks the specified notification as read for
     * administrators.
     *
     * @param int $id Notification ID
     * @return JsonResponse JSON response indicating success/failure
     */
    public function markAsRead(int $id): JsonResponse
    {
        $success = $this->notificationService->markAdminNotificationAsRead($id);

        if ($success) {
            return $this->returnJsonResponse('Notification marked as read successfully.');
        }

        return $this->returnJsonResponse('Failed to mark notification as read.', [], false, 400);
    }

    /**
     * Mark all notifications as read for administrators
     *
     * Marks all unread notifications as read for
     * administrators.
     *
     * @return JsonResponse JSON response indicating success/failure
     */
    public function markAllAsRead(): JsonResponse
    {
        $updatedCount = $this->notificationService->markAllAdminNotificationsAsRead();

        return $this->returnJsonResponse("Marked {$updatedCount} notifications as read.", [
            'updated_count' => $updatedCount,
        ]);
    }



    /**
     * Delete a specific notification
     *
     * Deletes the specified notification for
     * administrators.
     *
     * @param int $id Notification ID
     * @return JsonResponse JSON response indicating success/failure
     */
    public function delete(int $id): JsonResponse
    {
        $success = $this->notificationService->deleteAdminNotification($id);

        if ($success) {
            return $this->returnJsonResponse('Notification deleted successfully.');
        }

        return $this->returnJsonResponse('Failed to delete notification.', [], false, 400);
    }
}
