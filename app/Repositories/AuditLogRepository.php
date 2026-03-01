<?php

namespace App\Repositories;

use App\Contracts\AuditLogRepositoryInterface;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuditLogRepository extends BaseRepository implements AuditLogRepositoryInterface
{
    public function __construct(AuditLog $model)
    {
        parent::__construct($model);
    }

    public function getPaginated(int $perPage = 15)
    {
        return $this->model->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function log(string $action, ?string $modelType = null, ?int $modelId = null, ?array $changes = null): void
    {
        $this->model->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'changes' => $changes,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    public function getByUser(int $userId, int $perPage = 15)
    {
        return $this->model->byUser($userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getByAction(string $action, int $perPage = 15)
    {
        return $this->model->byAction($action)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
