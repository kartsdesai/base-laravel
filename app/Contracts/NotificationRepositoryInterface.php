<?php

namespace App\Contracts;

interface NotificationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get paginated notifications
     *
     * @param int $perPage
     * @param string|null $search
     * @param string|null $type
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null, ?string $type = null);

    /**
     * Get active notifications
     *
     * @param int $perPage
     * @return mixed
     */
    public function getActive(int $perPage = 15);

    /**
     * Get published notifications
     *
     * @param int $perPage
     * @return mixed
     */
    public function getPublished(int $perPage = 15);

    /**
     * Publish a notification
     *
     * @param int $id
     * @return bool
     */
    public function publish(int $id): bool;

    /**
     * Unpublish a notification
     *
     * @param int $id
     * @return bool
     */
    public function unpublish(int $id): bool;
}
