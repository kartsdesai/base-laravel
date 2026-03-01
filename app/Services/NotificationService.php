<?php

namespace App\Services;

use App\Contracts\NotificationRepositoryInterface;

class NotificationService
{
    public function __construct(
        private NotificationRepositoryInterface $notificationRepository
    ) {}

    /**
     * Create notification
     *
     * @param array $data
     * @return \App\Models\Notification
     */
    public function create(array $data)
    {
        return $this->notificationRepository->create([
            'title' => $data['title'],
            'message' => $data['message'],
            'type' => $data['type'] ?? 'info',
            'status' => $data['status'] ?? 'inactive',
            'published_at' => $data['published_at'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Update notification
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        return $this->notificationRepository->update($id, $data);
    }

    /**
     * Get paginated notifications
     *
     * @param int $perPage
     * @param string|null $search
     * @param string|null $type
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null, ?string $type = null)
    {
        return $this->notificationRepository->getPaginated($perPage, $search, $type);
    }

    /**
     * Get active notifications
     *
     * @param int $perPage
     * @return mixed
     */
    public function getActive(int $perPage = 15)
    {
        return $this->notificationRepository->getActive($perPage);
    }

    /**
     * Get published notifications for frontend
     *
     * @param int $perPage
     * @return mixed
     */
    public function getPublished(int $perPage = 15)
    {
        return $this->notificationRepository->getPublished($perPage);
    }

    /**
     * Publish notification
     *
     * @param int $id
     * @return bool
     */
    public function publish(int $id): bool
    {
        return $this->notificationRepository->publish($id);
    }

    /**
     * Unpublish notification
     *
     * @param int $id
     * @return bool
     */
    public function unpublish(int $id): bool
    {
        return $this->notificationRepository->unpublish($id);
    }

    /**
     * Delete notification
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->notificationRepository->delete($id);
    }
}
