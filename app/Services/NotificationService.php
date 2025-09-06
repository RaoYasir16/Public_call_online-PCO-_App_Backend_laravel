<?php

namespace App\Services;

use App\Jobs\GenerateNotification;
use App\Repositories\NotificationRepository;

class NotificationService extends BaseService
{
    /**
     * Constructor
     *
     * @param NotificationRepository $baseRepository
     */
    public function __construct(NotificationRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }

    /**
     * Create admin notification (user_id will be null)
     *
     * @param string $title
     * @param string $description
     * @return void
     */
    public function createAdminNotification(string $title, string $description): void
    {
        GenerateNotification::dispatch(
            $title,
            $description,
            null // null means it's for admins
        );
    }

    /**
     * Create user notification
     *
     * @param string $title
     * @param string $description
     * @param int $userId
     * @return void
     */
    public function createUserNotification(string $title, string $description, int $userId): void
    {
        GenerateNotification::dispatch(
            $title,
            $description,
            $userId
        );
    }

    /**
     * Get unread admin notifications count
     *
     * @return int
     */
    public function getUnreadAdminNotificationsCount(): int
    {
        return $this->allWhere([
            ['user_id', '=', null],
            ['status', '=', 0]
        ])->count();
    }

    /**
     * Get recent admin notifications
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentAdminNotifications(int $limit = 10)
    {
        return $this->orderBy('created_at', 'DESC', [
            ['user_id', '=', null]
        ], $limit);
    }

    /**
     * Get recent unread admin notifications
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentUnreadAdminNotifications(int $limit = 10)
    {
        return $this->orderBy('created_at', 'DESC', [
            ['user_id', '=', null],
            ['status', '=', 0]
        ], $limit);
    }

    /**
     * Mark admin notification as read
     *
     * @param int $notificationId
     * @return bool
     */
    public function markAdminNotificationAsRead(int $notificationId): bool
    {
        $notification = $this->firstWhere([
            ['id', '=', $notificationId],
            ['user_id', '=', null]
        ]);

        if ($notification) {
            $this->update($notificationId, ['status' => 1]);
            return true;
        }

        return false;
    }

    /**
     * Mark all admin notifications as read
     *
     * @return int
     */
    public function markAllAdminNotificationsAsRead(): int
    {
        return $this->updateWhere([
            ['user_id', '=', null],
            ['status', '=', 0]
        ], ['status' => 1]);
    }



    /**
     * Get admin notifications by status with pagination
     *
     * @param int|null $status
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAdminNotificationsPaginated(?int $status = null, int $perPage = 10)
    {
        $conditions = [['user_id', '=', null]];

        if (null !== $status) {
            $conditions[] = ['status', '=', $status];
        }

        return $this->allPaginated($perPage, $conditions);
    }

    /**
     * Delete admin notification
     *
     * @param int $notificationId
     * @return bool
     */
    public function deleteAdminNotification(int $notificationId): bool
    {
        $notification = $this->firstWhere([
            ['id', '=', $notificationId],
            ['user_id', '=', null]
        ]);

        if ($notification) {
            return $this->delete($notificationId);
        }

        return false;
    }
}
