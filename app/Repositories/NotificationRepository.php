<?php

namespace App\Repositories;

use App\Contracts\NotificationRepositoryInterface;
use App\Models\Notification;

class NotificationRepository extends BaseRepository implements NotificationRepositoryInterface
{
    public function __construct(Notification $model)
    {
        parent::__construct($model);
    }

    public function getPaginated(int $perPage = 15, ?string $search = null, ?string $type = null)
    {
        $query = $this->model->query();

        if ($search) {
            $query->search($search);
        }

        if ($type) {
            $query->byType($type);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getActive(int $perPage = 15)
    {
        return $this->model->active()
            ->orderBy('published_at', 'desc')
            ->paginate($perPage);
    }

    public function getPublished(int $perPage = 15)
    {
        return $this->model->published()
            ->orderBy('published_at', 'desc')
            ->paginate($perPage);
    }

    public function publish(int $id): bool
    {
        $notification = $this->findOrFail($id);
        return $notification->publish();
    }

    public function unpublish(int $id): bool
    {
        $notification = $this->findOrFail($id);
        return $notification->unpublish();
    }
}
