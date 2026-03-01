<?php

namespace App\Contracts;

interface AuditLogRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get paginated logs
     *
     * @param int $perPage
     * @return mixed
     */
    public function getPaginated(int $perPage = 15);

    /**
     * Log an action
     *
     * @param string $action
     * @param string|null $modelType
     * @param int|null $modelId
     * @param array|null $changes
     * @return void
     */
    public function log(string $action, ?string $modelType = null, ?int $modelId = null, ?array $changes = null): void;

    /**
     * Get logs by user
     *
     * @param int $userId
     * @param int $perPage
     * @return mixed
     */
    public function getByUser(int $userId, int $perPage = 15);

    /**
     * Get logs by action
     *
     * @param string $action
     * @param int $perPage
     * @return mixed
     */
    public function getByAction(string $action, int $perPage = 15);
}
